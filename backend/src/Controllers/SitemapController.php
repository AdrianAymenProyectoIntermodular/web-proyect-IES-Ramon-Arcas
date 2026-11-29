<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config;
use App\Database;
use App\Http\Request;
use App\Http\Response;
use App\Support\PublishedScope;

/**
 * sitemap.xml generado desde la BD (§6.4 SEO).
 * Invariante: solo URLs públicas que el SPA resuelve y contenido visible
 * (mismo criterio que los endpoints públicos), nunca borradores.
 */
final class SitemapController
{
    public function __invoke(Request $request, array $params): Response
    {
        $base = rtrim((string) Config::get('APP_URL', 'http://localhost:8088'), '/');
        $pdo = Database::pdo();

        /** @var array<string, ?string> $urls ruta => lastmod */
        $urls = ['/' => null];

        // Rutas estáticas: las del menú principal (estructura ≠ contenido).
        $menu = $pdo->query(
            "SELECT mi.url FROM menu_items mi
             INNER JOIN menus m ON m.id = mi.menu_id
             WHERE m.clave = 'principal' AND mi.url IS NOT NULL
             ORDER BY mi.orden, mi.id"
        );
        foreach ($menu->fetchAll(\PDO::FETCH_COLUMN) as $url) {
            $path = (string) parse_url((string) $url, PHP_URL_PATH);
            if ($path !== '' && str_starts_with($path, '/')) {
                $urls[$path] ??= null;
            }
        }

        // Fichas de contenido: [prefijo de ruta del front, tabla, filtro de visibilidad]
        $fichas = [
            ['/noticias/', 'noticias', PublishedScope::sql(), true],
            ['/programas/', 'programas', PublishedScope::sql(), true],
            ['/ensenanzas/', 'ensenanzas', PublishedScope::sql(), true],
            ['/organizacion/departamentos/', 'departamentos', "estado = 'publicado'", true],
            ['/organizacion/organos/', 'organos', "estado = 'publicado'", false],
        ];
        foreach ($fichas as [$prefix, $table, $where, $hasUpdated]) {
            $cols = $hasUpdated ? 'slug, updated_at' : 'slug, NULL AS updated_at';
            foreach ($pdo->query("SELECT $cols FROM $table WHERE $where ORDER BY id")->fetchAll() as $row) {
                $lastmod = $row['updated_at'] ? substr((string) $row['updated_at'], 0, 10) : null;
                $urls[$prefix . $row['slug']] = $lastmod;
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $path => $lastmod) {
            $xml .= '  <url><loc>' . htmlspecialchars($base . $path, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc>';
            if ($lastmod !== null) {
                $xml .= '<lastmod>' . $lastmod . '</lastmod>';
            }
            $xml .= "</url>\n";
        }
        $xml .= "</urlset>\n";

        return Response::raw($xml, 'application/xml; charset=utf-8', 200, ['Cache-Control' => 'public, max-age=3600']);
    }
}
