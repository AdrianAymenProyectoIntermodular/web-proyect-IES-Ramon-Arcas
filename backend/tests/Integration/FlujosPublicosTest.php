<?php

declare(strict_types=1);

namespace Tests\Integration;

use PHPUnit\Framework\Attributes\Group;

/**
 * Flujos extremo a extremo contra la BD real: lo que se gestiona en el panel
 * es lo que sirve la API pública (y por tanto el frontend).
 */
#[Group('integration')]
final class FlujosPublicosTest extends IntegrationTestCase
{
    public function testNoticiaBorradorNoEsVisibleYPublicadaSi(): void
    {
        $admin = $this->as('admin');
        $slug = self::uniqueSlug('noticia');
        $crear = $admin->request('POST', '/api/v1/admin/noticias', [
            'slug' => $slug, 'titulo_es' => 'Noticia de integración', 'cuerpo_es' => 'Cuerpo', 'estado' => 'borrador',
        ]);
        $this->assertSame(201, $crear['status'], $crear['body']);
        $id = $crear['json']['id'];

        // Borrador: mismo 404 que un slug inexistente (no filtra existencia)
        $borrador = $this->anon()->get("/api/v1/noticias/$slug");
        $inexistente = $this->anon()->get('/api/v1/noticias/no-existe-' . bin2hex(random_bytes(3)));
        $this->assertSame(404, $borrador['status']);
        $this->assertSame($inexistente['json'], $borrador['json']);

        $pub = $admin->request('PATCH', "/api/v1/admin/noticias/$id", ['estado' => 'publicado']);
        $this->assertSame(200, $pub['status']);
        $detalle = $this->anon()->get("/api/v1/noticias/$slug");
        $this->assertSame(200, $detalle['status']);
        $this->assertSame('Noticia de integración', $detalle['json']['data']['titulo_es']);
        $listado = $this->anon()->get('/api/v1/noticias?limit=50&sort=id&direction=desc');
        $this->assertContains($slug, array_column($listado['json']['data'], 'slug'));

        // Archivar la retira de la web pública
        $this->assertSame(204, $admin->request('DELETE', "/api/v1/admin/noticias/$id")['status']);
        $this->assertSame(404, $this->anon()->get("/api/v1/noticias/$slug")['status']);
    }

    public function testSolicitudSecretariaValidaYTramita(): void
    {
        $anon = $this->anon();
        $mal = $anon->request('POST', '/api/v1/solicitudes-secretaria', [
            'tipo' => 'inventado', 'nombre' => '', 'email' => 'no-email', 'mensaje' => '',
            'fecha_preferida' => '2000-01-01',
        ]);
        $this->assertSame(422, $mal['status']);
        foreach (['tipo', 'nombre', 'email', 'mensaje', 'fecha_preferida', 'consentimiento_privacidad'] as $campo) {
            $this->assertArrayHasKey($campo, $mal['json']['error']['fields']);
        }

        $ok = $anon->request('POST', '/api/v1/solicitudes-secretaria', [
            'tipo' => 'cita_previa', 'nombre' => 'Familia de prueba', 'email' => 'familia@correo.example',
            'fecha_preferida' => (new \DateTimeImmutable('+2 days'))->format('Y-m-d'), 'franja' => 'manana',
            'mensaje' => 'Cita para entregar documentación', 'consentimiento_privacidad' => true,
        ]);
        $this->assertSame(201, $ok['status'], $ok['body']);
        $this->assertSame(['id', 'recibido'], array_keys($ok['json']), 'acuse mínimo');
        $id = $ok['json']['id'];

        $sec = $this->as('secretaria');
        $lista = $sec->get('/api/v1/admin/solicitudes-secretaria?estado=pendiente&limit=100');
        $this->assertContains($id, array_column($lista['json']['data'], 'id'));

        $patch = $sec->request('PATCH', "/api/v1/admin/solicitudes-secretaria/$id", [
            'estado' => 'en_curso', 'notas_internas' => 'Cita confirmada por correo',
        ]);
        $this->assertSame(200, $patch['status']);
        $enCurso = $sec->get('/api/v1/admin/solicitudes-secretaria?estado=en_curso&limit=100');
        $fila = array_values(array_filter($enCurso['json']['data'], fn ($r) => $r['id'] === $id))[0];
        $this->assertSame('Cita confirmada por correo', $fila['notas_internas']);
        $this->assertNotNull($fila['atendido_por']);

        $this->assertSame(422, $sec->request('PATCH', "/api/v1/admin/solicitudes-secretaria/$id", ['estado' => 'x'])['status']);
        $this->assertSame(422, $sec->get('/api/v1/admin/solicitudes-secretaria?sort=mensaje')['status'], 'sort fuera de whitelist');
    }

    public function testProgramaExponeDocumentoReutilizable(): void
    {
        $res = $this->anon()->get('/api/v1/programas/erasmus-plus');
        $this->assertSame(200, $res['status']);
        $doc = $res['json']['data']['documento'];
        $this->assertNotNull($doc, 'el seed vincula Erasmus+ con su documento');
        $this->assertStringStartsWith('/storage/uploads/', $doc['url_descarga']);
        $this->assertNotEmpty($res['json']['data']['departamentos']);
    }

    public function testMateriasDeEsoPublicas(): void
    {
        $res = $this->anon()->get('/api/v1/ensenanzas/eso/materias');
        $this->assertSame(200, $res['status']);
        $data = $res['json']['data'];
        $this->assertGreaterThanOrEqual(40, count($data));
        $this->assertSame('1ESO', $data[0]['curso']);
        $this->assertIsInt($data[0]['periodos']);
        $this->assertIsInt($data[0]['grupo_periodos']);
        $this->assertIsInt($data[0]['orden']);
        foreach ($data as $m) {
            $this->assertTrue($m['grupo_elegir'] === null || is_int($m['grupo_elegir']));
            $this->assertTrue($m['periodos'] === null || is_int($m['periodos']));
        }
        $hit = array_filter(
            $data,
            fn ($m) => $m['nombre_es'] === 'La Constitución Española y la Unión Europea' && $m['tipo'] === 'optativa'
        );
        $this->assertNotEmpty($hit);
    }

    public function testMateriasDeEnsenanzaInexistente404(): void
    {
        $res = $this->anon()->get('/api/v1/ensenanzas/no-existe-' . bin2hex(random_bytes(3)) . '/materias');
        $this->assertSame(404, $res['status']);
    }

    public function testMateriasDeFpVacias(): void
    {
        $res = $this->anon()->get('/api/v1/ensenanzas/desarrollo-aplicaciones-web/materias');
        $this->assertSame(200, $res['status']);
        $this->assertSame([], $res['json']['data']);
    }

    public function testOptativasInventadasNoSonPublicas(): void
    {
        $res = $this->anon()->get('/api/v1/materias-optativas');
        $this->assertSame(200, $res['status']);
        $slugs = array_column($res['json']['data'], 'slug');
        $this->assertNotContains('robotica', $slugs);
        $this->assertContains('psicologia', $slugs);
    }

    public function testSitemapSoloIncluyeContenidoPublicado(): void
    {
        $admin = $this->as('admin');
        $slug = self::uniqueSlug('borrador-sitemap');
        $admin->request('POST', '/api/v1/admin/noticias', [
            'slug' => $slug, 'titulo_es' => 'Borrador', 'cuerpo_es' => 'x', 'estado' => 'borrador',
        ]);

        $res = $this->anon()->get('/sitemap.xml');
        $this->assertSame(200, $res['status']);
        $this->assertStringContainsString('application/xml', $res['headers']['content-type'] ?? '');
        $xml = simplexml_load_string($res['body']);
        $this->assertNotFalse($xml, 'XML bien formado');
        $locs = [];
        foreach ($xml->url as $url) {
            $locs[] = (string) $url->loc;
        }
        $this->assertNotEmpty($locs);
        $joined = implode("\n", $locs);
        $this->assertStringContainsString('/programas/erasmus-plus', $joined);
        $this->assertStringContainsString('/familias/equipos-docentes', $joined);
        $this->assertStringNotContainsString($slug, $joined);
    }
}
