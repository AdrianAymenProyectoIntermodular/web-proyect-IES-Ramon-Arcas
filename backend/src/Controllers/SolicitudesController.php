<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Auth\SessionAuth;
use App\Database;
use App\Http\Request;
use App\Http\Response;
use App\Support\InvalidSortException;
use App\Support\Pagination;
use App\Support\RateLimiter;
use App\Support\Sort;
use PDO;

/**
 * Solicitudes de secretaría (cita previa y trámites).
 * Público solo crea; listar y tramitar es de secretaría/admin (RBAC en rutas).
 */
final class SolicitudesController
{
    public const TIPOS = ['cita_previa', 'matricula', 'certificado', 'titulo', 'otro'];
    public const ESTADOS = ['pendiente', 'en_curso', 'finalizado'];
    private const FRANJAS = ['manana', 'tarde'];

    /** Acuse mínimo: no devolver los datos enviados. */
    public function store(Request $request, array $params): Response
    {
        if (!RateLimiter::hit('solicitud:' . $request->ip, 5, 600)) {
            return Response::error('rate_limited', 'Demasiados envios', 429);
        }

        $nombre = trim((string) $request->input('nombre', ''));
        $email = trim((string) $request->input('email', ''));
        $telefono = trim((string) $request->input('telefono', ''));
        $tipo = (string) $request->input('tipo', '');
        $fecha = trim((string) $request->input('fecha_preferida', ''));
        $franja = (string) $request->input('franja', '');
        $mensaje = trim((string) $request->input('mensaje', ''));
        $consent = (bool) $request->input('consentimiento_privacidad', false);

        $fields = [];
        if ($nombre === '' || mb_strlen($nombre) > 160) {
            $fields['nombre'] = 'Requerido (max 160)';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
            $fields['email'] = 'Email no valido';
        }
        if ($telefono !== '' && !preg_match('/^[0-9 +()-]{6,30}$/', $telefono)) {
            $fields['telefono'] = 'Telefono no valido';
        }
        if (!in_array($tipo, self::TIPOS, true)) {
            $fields['tipo'] = 'Tipo no permitido';
        }
        if ($fecha !== '') {
            $d = \DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
            if (!$d || $d->format('Y-m-d') !== $fecha) {
                $fields['fecha_preferida'] = 'Fecha no valida (AAAA-MM-DD)';
            } elseif ($d < new \DateTimeImmutable('today')) {
                $fields['fecha_preferida'] = 'La fecha no puede ser pasada';
            }
        }
        if ($franja !== '' && !in_array($franja, self::FRANJAS, true)) {
            $fields['franja'] = 'Franja no permitida';
        }
        if ($mensaje === '' || mb_strlen($mensaje) > 5000) {
            $fields['mensaje'] = 'Requerido (max 5000)';
        }
        if (!$consent) {
            $fields['consentimiento_privacidad'] = 'Debes aceptar el aviso de privacidad';
        }
        if ($fields !== []) {
            return Response::error('validation_error', 'Datos no validos', 422, $fields);
        }

        $pdo = Database::pdo();
        $pdo->prepare(
            'INSERT INTO solicitudes_secretaria
                (tipo, nombre, email, telefono, fecha_preferida, franja, mensaje, consentimiento_privacidad, estado)
             VALUES (?, ?, ?, ?, ?, ?, ?, 1, \'pendiente\')'
        )->execute([
            $tipo, $nombre, $email,
            $telefono === '' ? null : $telefono,
            $fecha === '' ? null : $fecha,
            $franja === '' ? null : $franja,
            $mensaje,
        ]);

        return Response::json(['id' => (int) $pdo->lastInsertId(), 'recibido' => true], 201);
    }

    public function adminIndex(Request $request, array $params): Response
    {
        try {
            $sort = Sort::fromRequest($request, ['id', 'created_at', 'fecha_preferida', 'estado', 'tipo'], 'id', 'desc');
        } catch (InvalidSortException $e) {
            return Sort::toResponse($e);
        }
        $pg = Pagination::fromRequest($request);
        $where = '1=1';
        $bind = [];
        $estado = $request->query('estado');
        if (is_string($estado) && $estado !== '') {
            $where .= ' AND estado = ?';
            $bind[] = $estado;
        }
        $tipo = $request->query('tipo');
        if (is_string($tipo) && $tipo !== '') {
            $where .= ' AND tipo = ?';
            $bind[] = $tipo;
        }

        $pdo = Database::pdo();
        $c = $pdo->prepare("SELECT COUNT(*) FROM solicitudes_secretaria WHERE $where");
        $c->execute($bind);
        $total = (int) $c->fetchColumn();

        $stmt = $pdo->prepare(
            "SELECT * FROM solicitudes_secretaria WHERE $where
             ORDER BY {$sort['column']} {$sort['direction']} LIMIT ? OFFSET ?"
        );
        $i = 1;
        foreach ($bind as $v) {
            $stmt->bindValue($i++, $v);
        }
        $stmt->bindValue($i++, $pg->limit, PDO::PARAM_INT);
        $stmt->bindValue($i++, $pg->offset, PDO::PARAM_INT);
        $stmt->execute();
        return Response::json($pg->envelope($stmt->fetchAll(), $total));
    }

    /** Tramitación: estado y/o notas internas. Registra quién la atendió. */
    public function adminPatch(Request $request, array $params): Response
    {
        $id = (int) $params['id'];
        $sets = [];
        $vals = [];
        $fields = [];

        if (array_key_exists('estado', $request->body)) {
            $estado = (string) $request->body['estado'];
            if (!in_array($estado, self::ESTADOS, true)) {
                $fields['estado'] = 'Valor no permitido';
            } else {
                $sets[] = 'estado = ?';
                $vals[] = $estado;
            }
        }
        if (array_key_exists('notas_internas', $request->body)) {
            $notas = trim((string) $request->body['notas_internas']);
            if (mb_strlen($notas) > 5000) {
                $fields['notas_internas'] = 'Max 5000';
            } else {
                $sets[] = 'notas_internas = ?';
                $vals[] = $notas === '' ? null : $notas;
            }
        }
        if ($fields !== []) {
            return Response::error('validation_error', 'Datos no validos', 422, $fields);
        }
        if ($sets === []) {
            return Response::error('validation_error', 'Sin campos', 422);
        }

        $pdo = Database::pdo();
        $exists = $pdo->prepare('SELECT 1 FROM solicitudes_secretaria WHERE id = ?');
        $exists->execute([$id]);
        if (!$exists->fetch()) {
            return Response::error('not_found', 'No encontrado', 404);
        }

        $sets[] = 'atendido_por = ?';
        $vals[] = SessionAuth::user()['id'] ?? null;
        $vals[] = $id;
        $pdo->prepare('UPDATE solicitudes_secretaria SET ' . implode(', ', $sets) . ' WHERE id = ?')->execute($vals);
        return Response::json(['ok' => true]);
    }
}
