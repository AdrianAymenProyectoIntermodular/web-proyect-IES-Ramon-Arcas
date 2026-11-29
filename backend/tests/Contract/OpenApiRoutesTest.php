<?php

declare(strict_types=1);

namespace Tests\Contract;

use PHPUnit\Framework\TestCase;

/**
 * AGENTS.md regla 4: cada ruta implementada debe estar en openapi.yaml y
 * el contrato no debe anunciar rutas que no existen.
 */
final class OpenApiRoutesTest extends TestCase
{
    /** @return list<string> "METHOD /path" registradas en routes/api.php */
    private static function routes(): array
    {
        $src = (string) file_get_contents(dirname(__DIR__, 2) . '/routes/api.php');
        $out = [];
        // Rutas directas: $router->get('/api/v1/...', ...)
        preg_match_all("/\\\$router->(get|post|patch|put|delete)\\('([^']+)'/", $src, $m, PREG_SET_ORDER);
        foreach ($m as [, $method, $path]) {
            $out[] = strtoupper($method) . ' ' . $path;
        }
        // Rutas del helper $crud('/api/v1/admin/x', ...)
        preg_match_all("/\\\$crud\\('([^']+)'/", $src, $m2);
        foreach ($m2[1] as $base) {
            foreach (['GET ' . $base, 'POST ' . $base, 'GET ' . $base . '/{id}', 'PATCH ' . $base . '/{id}', 'DELETE ' . $base . '/{id}'] as $r) {
                $out[] = $r;
            }
        }
        sort($out);
        return array_values(array_unique($out));
    }

    /** @return list<string> "METHOD /path" declaradas en openapi.yaml */
    private static function documented(): array
    {
        $lines = file(dirname(__DIR__, 2) . '/openapi.yaml', FILE_IGNORE_NEW_LINES) ?: [];
        $out = [];
        $path = null;
        foreach ($lines as $line) {
            if (preg_match('#^  (/\S*):\s*$#', $line, $p)) {
                $path = $p[1];
                continue;
            }
            if (preg_match('/^\S/', $line)) {
                $path = null;
            }
            if ($path !== null && preg_match('/^    (get|post|patch|put|delete):\s*$/', $line, $mm)) {
                $out[] = strtoupper($mm[1]) . ' ' . $path;
            }
        }
        sort($out);
        return array_values(array_unique($out));
    }

    public function testEveryRouteIsDocumented(): void
    {
        $missing = array_values(array_diff(self::routes(), self::documented()));
        $this->assertSame([], $missing, 'Rutas sin documentar en openapi.yaml');
    }

    public function testNoDocumentedRouteIsMissing(): void
    {
        $extra = array_values(array_diff(self::documented(), self::routes()));
        $this->assertSame([], $extra, 'openapi.yaml anuncia rutas no implementadas');
    }
}
