import { screen, within } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { describe, expect, it } from 'vitest';
import { axeViolations } from '../test/axe';
import { CONFIG_FIXTURE, mockApi, renderRoute, type MockReply } from '../test/utils';
import { adminHome, sectionsFor } from './sections';

const CONFIG: Record<string, MockReply> = { '/api/v1/configuracion': { body: { data: CONFIG_FIXTURE } } };
const me = (rol: string): MockReply => ({
  body: { user: { id: 1, email: `${rol}@x`, nombre: `Usuario ${rol}`, rol }, csrf_token: 'csrf-1' },
});
const h1 = (name: string | RegExp) => screen.findByRole('heading', { level: 1, name });
const empty = { body: { data: [], meta: { page: 1, limit: 100, total: 0 } } };

describe('Secciones del panel por rol', () => {
  it('coinciden con la matriz RBAC del servidor', () => {
    expect(sectionsFor('editor').map((s) => s.label)).toEqual(['Noticias', 'Programas', 'Documentos']);
    expect(sectionsFor('secretaria').map((s) => s.label)).toEqual(['Documentos', 'Solicitudes', 'Buzón']);
    expect(sectionsFor('admin')).toHaveLength(5);
  });

  it('secretaría entra por documentos, no por noticias (403)', () => {
    expect(adminHome('secretaria')).toBe('/admin/documentos');
    expect(adminHome('editor')).toBe('/admin/noticias');
  });

  it('la navegación de secretaría no enseña noticias ni programas', async () => {
    mockApi({ ...CONFIG, '/api/v1/admin/me': me('secretaria'), '/api/v1/admin/solicitudes-secretaria': empty });
    renderRoute('/admin/solicitudes');
    await h1('Solicitudes de secretaría');
    const nav = screen.getByRole('navigation', { name: 'Panel de administración' });
    expect(within(nav).queryByRole('link', { name: 'Noticias' })).not.toBeInTheDocument();
    expect(within(nav).queryByRole('link', { name: 'Programas' })).not.toBeInTheDocument();
    expect(within(nav).getByRole('link', { name: 'Solicitudes' })).toBeInTheDocument();
  });
});

describe('Panel · programas', () => {
  const programas = {
    body: {
      data: [{ id: 3, slug: 'erasmus-plus', categoria: 'educativo', titulo_es: 'Erasmus+', titulo_en: null, descripcion_es: 'Movilidad', documento_ref_id: 7, estado: 'publicado', publicado_en: '2026-11-01 10:00:00', orden: 1 }],
      meta: { page: 1, limit: 100, total: 1 },
    },
  };
  const base = {
    ...CONFIG,
    '/api/v1/admin/me': me('editor'),
    '/api/v1/admin/programas': programas,
    '/api/v1/departamentos': { body: { data: [{ id: 2, slug: 'ingles', nombre_es: 'Inglés', nombre_en: null }, { id: 4, slug: 'frances', nombre_es: 'Francés', nombre_en: null }] } },
    '/api/v1/admin/documentos': { body: { data: [{ id: 7, titulo_es: 'Proyecto Erasmus+ 2026/2027', titulo_en: null, descripcion_es: null, categoria_id: 5, archivo_id: 1, estado: 'publicado', publicado_en: null }], meta: { page: 1, limit: 50, total: 1 } } },
  } satisfies Record<string, MockReply>;

  it('crea un programa y sincroniza sus departamentos', async () => {
    const user = userEvent.setup();
    const bodies: Record<string, unknown> = {};
    mockApi({
      ...base,
      'POST /api/v1/admin/programas': (_u, init) => {
        bodies.post = JSON.parse(String(init?.body));
        return { status: 201, body: { id: 11 } };
      },
      'PUT /api/v1/admin/programas/11/departamentos': (_u, init) => {
        bodies.put = JSON.parse(String(init?.body));
        return { body: { ok: true } };
      },
    });
    renderRoute('/admin/programas');
    expect(await h1('Programas')).toBeInTheDocument();
    expect(await screen.findByRole('button', { name: /Editar\s+Erasmus\+/ })).toBeInTheDocument();

    await user.type(screen.getByLabelText('Título'), 'Plan de igualdad');
    await user.selectOptions(screen.getByLabelText('Categoría'), 'plan_centro');
    await user.selectOptions(screen.getByLabelText('Documento adjunto'), '7');
    await user.click(await screen.findByRole('checkbox', { name: 'Francés' }));
    await user.click(screen.getByRole('button', { name: 'Crear programa' }));

    expect(await screen.findByRole('status')).toHaveTextContent('Programa creado.');
    expect(bodies.post).toMatchObject({ slug: 'plan-de-igualdad', categoria: 'plan_centro', documento_ref_id: 7, estado: 'borrador' });
    expect(bodies.put).toEqual({ departamento_ids: [4] });
  });

  it('al editar carga los departamentos vinculados', async () => {
    const user = userEvent.setup();
    mockApi({ ...base, '/api/v1/admin/programas/3/departamentos': { body: { data: [2] } } });
    renderRoute('/admin/programas');
    await user.click(await screen.findByRole('button', { name: /Editar\s+Erasmus\+/ }));
    expect(await screen.findByRole('heading', { level: 2, name: 'Editar programa' })).toBeInTheDocument();
    expect(screen.getByRole('checkbox', { name: 'Inglés' })).toBeChecked();
    expect(screen.getByRole('checkbox', { name: 'Francés' })).not.toBeChecked();
    expect(screen.getByLabelText('Documento adjunto')).toHaveValue('7');
  });

  it('no tiene infracciones WCAG A/AA detectables', async () => {
    mockApi(base);
    const { container } = renderRoute('/admin/programas');
    await screen.findByRole('button', { name: /Editar\s+Erasmus\+/ });
    await screen.findByRole('checkbox', { name: 'Inglés' });
    expect(await axeViolations(container)).toEqual([]);
  });
});

describe('Panel · solicitudes de secretaría', () => {
  const solicitud = {
    id: 5,
    tipo: 'cita_previa',
    nombre: 'Lucía Navarro',
    email: 'lucia@correo.example',
    telefono: '600 000 001',
    fecha_preferida: '2026-12-02',
    franja: 'manana',
    mensaje: 'Entregar documentación',
    estado: 'pendiente',
    notas_internas: null,
    created_at: '2026-11-29 09:00:00',
  };

  it('lista pendientes y cambia el estado', async () => {
    const user = userEvent.setup();
    let patch: unknown = null;
    const api = mockApi({
      ...CONFIG,
      '/api/v1/admin/me': me('secretaria'),
      '/api/v1/admin/solicitudes-secretaria': { body: { data: [solicitud], meta: { page: 1, limit: 100, total: 1 } } },
      'PATCH /api/v1/admin/solicitudes-secretaria/5': (_u, init) => {
        patch = JSON.parse(String(init?.body));
        return { body: { ok: true } };
      },
    });
    renderRoute('/admin/solicitudes');
    expect(await screen.findByRole('heading', { level: 3, name: 'Cita previa en secretaría · Lucía Navarro' })).toBeInTheDocument();
    expect(screen.getByText(/Prefiere el 2 de diciembre de 2026 por la mañana/)).toBeInTheDocument();
    expect(api.calls()).toContain('/api/v1/admin/solicitudes-secretaria?limit=100&sort=created_at&direction=desc&estado=pendiente');

    await user.click(screen.getByRole('button', { name: 'Marcar en curso' }));
    expect(await screen.findByRole('status')).toHaveTextContent('Solicitud de Lucía Navarro: en curso.');
    expect(patch).toEqual({ estado: 'en_curso' });
  });

  it('avisa si el rol no tiene permiso (403 sin CSRF caducado)', async () => {
    const user = userEvent.setup();
    mockApi({
      ...CONFIG,
      '/api/v1/admin/me': me('admin'),
      '/api/v1/admin/solicitudes-secretaria': { body: { data: [solicitud], meta: { page: 1, limit: 100, total: 1 } } },
      'PATCH /api/v1/admin/solicitudes-secretaria/5': { status: 403, body: { error: { code: 'forbidden', message: 'Sin permiso' } } },
    });
    renderRoute('/admin/solicitudes');
    await user.click(await screen.findByRole('button', { name: 'Marcar finalizado' }));
    expect(await screen.findByRole('alert')).toHaveTextContent('Tu rol no tiene permiso para esta acción.');
  });
});
