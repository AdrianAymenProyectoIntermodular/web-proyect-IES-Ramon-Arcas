import { screen } from '@testing-library/react';
import { describe, expect, it } from 'vitest';
import { axeViolations } from '../test/axe';
import { CONFIG_FIXTURE, mockApi, renderRoute, type MockReply } from '../test/utils';

/**
 * Revisión WCAG 2.1 A/AA automatizada (axe-core) de las páginas principales.
 * Cubre estructura, nombres accesibles, formularios y ARIA; el contraste se
 * verificó a mano sobre los tokens (texto oscuro sobre naranja, enlaces #8d6102).
 */
const CONFIG: Record<string, MockReply> = { '/api/v1/configuracion': { body: { data: CONFIG_FIXTURE } } };
const h1 = (name: string | RegExp) => screen.findByRole('heading', { level: 1, name });

describe('Accesibilidad (axe-core, WCAG 2.1 A/AA)', () => {
  it('Contacto', async () => {
    mockApi(CONFIG);
    const { container } = renderRoute('/contacto');
    await h1('Contacto');
    await screen.findByRole('button', { name: 'Enviar mensaje' });
    expect(await axeViolations(container)).toEqual([]);
  });

  it('Programas por categoría', async () => {
    mockApi({
      ...CONFIG,
      '/api/v1/programas': {
        body: {
          data: [
            { id: 1, slug: 'erasmus-plus', categoria: 'educativo', titulo_es: 'Erasmus+', titulo_en: null, descripcion_es: 'Movilidad.', descripcion_en: null, documento_id: null, imagen_id: null, orden: 1, departamentos: [] },
            { id: 2, slug: 'plan-igualdad', categoria: 'plan_centro', titulo_es: 'Plan de igualdad', titulo_en: null, descripcion_es: 'Igualdad.', descripcion_en: null, documento_id: null, imagen_id: null, orden: 2, departamentos: [] },
          ],
          meta: { page: 1, limit: 50, total: 2 },
        },
      },
    });
    const { container } = renderRoute('/programas');
    await screen.findByRole('link', { name: /Plan de igualdad/ });
    expect(await axeViolations(container)).toEqual([]);
  });

  it('Noticias (listado)', async () => {
    mockApi({
      ...CONFIG,
      '/api/v1/noticias': {
        body: {
          data: [{ id: 1, slug: 'jornada', titulo_es: 'Jornada de puertas abiertas', titulo_en: null, resumen_es: 'Visita el centro.', resumen_en: null, cuerpo_es: 'x', categoria: 'institucional', publicado_en: '2026-11-20 10:00:00', destacado: 0 }],
          meta: { page: 1, limit: 6, total: 1 },
        },
      },
    });
    const { container } = renderRoute('/noticias');
    await screen.findByRole('link', { name: /Jornada de puertas abiertas/ });
    expect(await axeViolations(container)).toEqual([]);
  });

  it('Ficha de ESO con plan de estudios', async () => {
    mockApi({
      ...CONFIG,
      '/api/v1/ensenanzas/eso': { body: { data: { id: 1, slug: 'eso', tipo: 'eso', familia: null, titulo_es: 'Educación Secundaria Obligatoria', titulo_en: null, requisitos_es: null, requisitos_en: null, duracion_es: '4 cursos', duracion_en: null, salidas_es: null, salidas_en: null, orden: 1 } } },
      '/api/v1/ensenanzas/eso/materias': {
        body: {
          data: [
            { id: 1, curso: '1ESO', tipo: 'comun', grupo_es: 'Materias comunes', grupo_en: null, grupo_periodos: 27, grupo_elegir: null, nombre_es: 'Geografía e Historia', nombre_en: null, periodos: 3, orden: 1 },
            { id: 2, curso: '4ESO', tipo: 'opcion', grupo_es: 'Tres materias a elegir', grupo_en: null, grupo_periodos: 9, grupo_elegir: 3, nombre_es: 'Latín', nombre_en: null, periodos: 3, orden: 2 },
          ],
        },
      },
      '/api/v1/ensenanzas/eso/modulos': { body: { data: [] } },
      '/api/v1/documentos': { body: { data: [], meta: { page: 1, limit: 50, total: 0 } } },
    });
    const { container } = renderRoute('/ensenanzas/eso');
    await screen.findByRole('heading', { level: 2, name: 'Plan de estudios' });
    expect(await axeViolations(container)).toEqual([]);
  });

  it('Acceso al panel', async () => {
    mockApi({ ...CONFIG, '/api/v1/admin/me': { status: 401, body: { error: { code: 'unauthenticated', message: 'x' } } } });
    const { container } = renderRoute('/admin/login');
    await h1('Acceso al panel');
    expect(await axeViolations(container)).toEqual([]);
  });
});
