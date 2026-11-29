<?php

declare(strict_types=1);

namespace Tests\Integration;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;

/** AGENTS.md regla 8: 401 sin sesión, 403 por rol y CSRF en escrituras. */
#[Group('integration')]
final class PermisosTest extends IntegrationTestCase
{
    /** @return array<string,array{string}> */
    public static function adminListados(): array
    {
        return [
            'noticias' => ['/api/v1/admin/noticias'],
            'programas' => ['/api/v1/admin/programas'],
            'documentos' => ['/api/v1/admin/documentos'],
            'contactos' => ['/api/v1/admin/contactos'],
            'solicitudes' => ['/api/v1/admin/solicitudes-secretaria'],
            'usuarios' => ['/api/v1/admin/usuarios'],
        ];
    }

    #[DataProvider('adminListados')]
    public function testSinSesionDevuelve401(string $path): void
    {
        $res = $this->anon()->get($path);
        $this->assertSame(401, $res['status']);
        $this->assertArrayHasKey('code', $res['json']['error'] ?? [], 'formato de error único');
    }

    public function testEditorNoVeSolicitudesNiContactos(): void
    {
        $editor = $this->as('editor');
        $this->assertSame(403, $editor->get('/api/v1/admin/solicitudes-secretaria')['status']);
        $this->assertSame(403, $editor->get('/api/v1/admin/contactos')['status']);
        $this->assertSame(403, $editor->get('/api/v1/admin/usuarios')['status']);
        $this->assertSame(200, $editor->get('/api/v1/admin/programas')['status']);
    }

    public function testSecretariaVeSolicitudesPeroNoProgramas(): void
    {
        $sec = $this->as('secretaria');
        $this->assertSame(200, $sec->get('/api/v1/admin/solicitudes-secretaria')['status']);
        $this->assertSame(200, $sec->get('/api/v1/admin/documentos')['status']);
        $this->assertSame(403, $sec->get('/api/v1/admin/programas')['status']);
        $this->assertSame(403, $sec->get('/api/v1/admin/noticias')['status']);
    }

    public function testEscrituraSinCsrfDevuelve403(): void
    {
        $admin = $this->as('admin');
        $res = $admin->request('POST', '/api/v1/admin/noticias', [
            'slug' => self::uniqueSlug('csrf'), 'titulo_es' => 'Sin CSRF', 'cuerpo_es' => 'x',
        ], withCsrf: false);
        $this->assertSame(403, $res['status']);
        $this->assertSame('csrf_invalid', $res['json']['error']['code'] ?? null);
    }

    public function testEditorNoPuedeTramitarSolicitudes(): void
    {
        $editor = $this->as('editor');
        $res = $editor->request('PATCH', '/api/v1/admin/solicitudes-secretaria/1', ['estado' => 'finalizado']);
        $this->assertSame(403, $res['status']);
    }
}
