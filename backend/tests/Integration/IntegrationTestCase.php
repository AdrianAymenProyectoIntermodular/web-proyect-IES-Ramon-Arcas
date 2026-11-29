<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Config;
use App\Database;
use PHPUnit\Framework\TestCase;

/**
 * Base de los tests de integración: requieren el stack levantado
 * (`docker compose up`, migrate + seed) y se ejecutan dentro del contenedor php:
 *   docker compose exec php vendor/bin/phpunit --group integration
 * Si la API no responde se marcan como skipped (CI unitario sin Docker).
 */
abstract class IntegrationTestCase extends TestCase
{
    private static ?bool $available = null;

    /** @var array<string,array{email:string,password:string}> */
    private static array $users = [];

    protected static function baseUrl(): string
    {
        return rtrim((string) (getenv('API_BASE_URL') ?: 'http://nginx'), '/');
    }

    protected function setUp(): void
    {
        if (self::$available === null) {
            try {
                $res = (new HttpClient(self::baseUrl()))->get('/api/v1/health');
                self::$available = $res['status'] === 200;
            } catch (\Throwable) {
                self::$available = false;
            }
            if (self::$available) {
                // El rate limit es por IP y todos los tests salen de la misma
                Database::pdo()->exec('DELETE FROM rate_limits');
            }
        }
        if (!self::$available) {
            $this->markTestSkipped('API no disponible en ' . self::baseUrl() . ' (levanta Docker)');
        }
    }

    protected function anon(): HttpClient
    {
        return new HttpClient(self::baseUrl());
    }

    protected function as(string $rol): HttpClient
    {
        $client = new HttpClient(self::baseUrl());
        if ($rol === 'admin') {
            $res = $client->login((string) Config::get('ADMIN_EMAIL'), (string) Config::get('ADMIN_PASSWORD'));
        } else {
            $u = self::user($rol);
            $res = $client->login($u['email'], $u['password']);
        }
        $this->assertSame(200, $res['status'], "login como $rol: " . $res['body']);
        return $client;
    }

    /** Crea (una vez por ejecución) un usuario del rol vía API de admin. */
    private static function user(string $rol): array
    {
        if (!isset(self::$users[$rol])) {
            $admin = new HttpClient(self::baseUrl());
            $admin->login((string) Config::get('ADMIN_EMAIL'), (string) Config::get('ADMIN_PASSWORD'));
            $email = sprintf('test-%s-%s@iesramonarcas.example', $rol, bin2hex(random_bytes(4)));
            $password = 'Test_' . bin2hex(random_bytes(8));
            $res = $admin->request('POST', '/api/v1/admin/usuarios', [
                'email' => $email, 'nombre' => "Test $rol", 'rol' => $rol, 'password' => $password,
            ]);
            if ($res['status'] !== 201) {
                throw new \RuntimeException("No se pudo crear usuario $rol: " . $res['body']);
            }
            self::$users[$rol] = ['email' => $email, 'password' => $password];
        }
        return self::$users[$rol];
    }

    protected static function uniqueSlug(string $prefix): string
    {
        return $prefix . '-test-' . bin2hex(random_bytes(4));
    }
}
