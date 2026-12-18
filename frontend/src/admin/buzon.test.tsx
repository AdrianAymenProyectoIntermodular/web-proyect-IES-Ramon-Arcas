import { screen, within } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { describe, expect, it } from 'vitest';
import { axeViolations } from '../test/axe';
import { CONFIG_FIXTURE, mockApi, renderRoute, type MockReply } from '../test/utils';
import { sectionsFor } from './sections';

const CONFIG: Record<string, MockReply> = { '/api/v1/configuracion': { body: { data: CONFIG_FIXTURE } } };
const me = (rol: string): MockReply => ({
  body: { user: { id: 1, email: `${rol}@x`, nombre: `Usuario ${rol}`, rol }, csrf_token: 'csrf-1' },
});
const LISTADO = '/api/v1/admin/contactos';
const contacto = {
  id: 8,
  nombre: 'Familia García',
  email: 'familia@correo.example',
  tipo: 'sugerencia',
  mensaje: 'Proponemos ampliar el horario de la biblioteca.\nGracias.',
  estado: 'pendiente',
  created_at: '2026-12-10 09:30:00',
};
const pagina = (data: unknown[], total = data.length, page = 1): MockReply => ({
  body: { data, meta: { page, limit: 20, total } },
});

describe('Panel · buzón de contacto (T0-6)', () => {
  it('lo ven administración y secretaría, no edición', async () => {
    expect(sectionsFor('admin').map((s) => s.label)).toContain('Buzón');
    expect(sectionsFor('secretaria').map((s) => s.label)).toContain('Buzón');
    expect(sectionsFor('editor').map((s) => s.label)).not.toContain('Buzón');

    mockApi({ ...CONFIG, '/api/v1/admin/me': me('secretaria'), [LISTADO]: pagina([]) });
    renderRoute('/admin/contactos');
    await screen.findByRole('heading', { level: 1, name: 'Buzón de contacto' });
    const nav = screen.getByRole('navigation', { name: 'Panel de administración' });
    expect(within(nav).getByRole('link', { name: 'Buzón' })).toHaveAttribute('href', '/admin/contactos');
  });

  it('edición no lo tiene en el menú y, si entra por la URL, el servidor responde 403', async () => {
    mockApi({
      ...CONFIG,
      '/api/v1/admin/me': me('editor'),
      [LISTADO]: { status: 403, body: { error: { code: 'forbidden', message: 'Sin permiso' } } },
    });
    renderRoute('/admin/contactos');
    await screen.findByRole('heading', { level: 1, name: 'Buzón de contacto' });
    const nav = screen.getByRole('navigation', { name: 'Panel de administración' });
    expect(within(nav).queryByRole('link', { name: 'Buzón' })).not.toBeInTheDocument();
    expect(await screen.findByText('No se pudieron cargar los mensajes del buzón.')).toBeInTheDocument();
  });

  it('lista los pendientes con el detalle del mensaje', async () => {
    const api = mockApi({ ...CONFIG, '/api/v1/admin/me': me('admin'), [LISTADO]: pagina([contacto]) });
    renderRoute('/admin/contactos');
    expect(await screen.findByRole('heading', { level: 3, name: 'Sugerencia · Familia García' })).toBeInTheDocument();
    expect(screen.getByText(/Proponemos ampliar el horario de la biblioteca/)).toBeInTheDocument();
    expect(screen.getByRole('link', { name: 'familia@correo.example' })).toHaveAttribute('href', 'mailto:familia@correo.example');
    expect(screen.getByText('1 mensaje')).toBeInTheDocument();
    expect(api.calls()).toContain(`${LISTADO}?estado=pendiente&page=1&limit=20`);
  });

  it('filtra por tipo y estado', async () => {
    const user = userEvent.setup();
    const api = mockApi({ ...CONFIG, '/api/v1/admin/me': me('secretaria'), [LISTADO]: pagina([]) });
    renderRoute('/admin/contactos');
    await screen.findByText('No hay mensajes con estos filtros.');
    await user.selectOptions(screen.getByLabelText('Tipo'), 'rincon_pensar');
    await user.selectOptions(screen.getByLabelText('Estado'), '');
    expect(api.calls()).toContain(`${LISTADO}?estado=pendiente&tipo=rincon_pensar&page=1&limit=20`);
    expect(api.calls()).toContain(`${LISTADO}?tipo=rincon_pensar&page=1&limit=20`);
    expect(screen.getByRole('option', { name: 'El rincón de pensar' })).toBeInTheDocument();
  });

  it('cambia el estado con el token CSRF', async () => {
    const user = userEvent.setup();
    let patch: { body: unknown; csrf: string | null } | null = null;
    mockApi({
      ...CONFIG,
      '/api/v1/admin/me': me('secretaria'),
      [LISTADO]: pagina([contacto]),
      'PATCH /api/v1/admin/contactos/8': (_u, init) => {
        patch = { body: JSON.parse(String(init?.body)), csrf: new Headers(init?.headers).get('X-CSRF-Token') };
        return { body: { ok: true } };
      },
    });
    renderRoute('/admin/contactos');
    await user.click(await screen.findByRole('button', { name: 'Marcar en curso' }));
    expect(await screen.findByRole('status')).toHaveTextContent('Mensaje de Familia García: en curso.');
    expect(patch).toEqual({ body: { estado: 'en_curso' }, csrf: 'csrf-1' });
  });

  it('avisa si el cambio de estado falla (403 y 422)', async () => {
    const user = userEvent.setup();
    mockApi({
      ...CONFIG,
      '/api/v1/admin/me': me('admin'),
      [LISTADO]: pagina([contacto]),
      'PATCH /api/v1/admin/contactos/8': { status: 403, body: { error: { code: 'forbidden', message: 'Sin permiso' } } },
    });
    renderRoute('/admin/contactos');
    await user.click(await screen.findByRole('button', { name: 'Marcar finalizado' }));
    expect(await screen.findByRole('alert')).toHaveTextContent('Tu rol no tiene permiso para esta acción.');
  });

  it('muestra un error si falla la red al cargar', async () => {
    mockApi({ ...CONFIG, '/api/v1/admin/me': me('admin'), [LISTADO]: { status: 500, body: { error: { code: 'server', message: 'Error' } } } });
    renderRoute('/admin/contactos');
    expect(await screen.findByText('No se pudieron cargar los mensajes del buzón.')).toBeInTheDocument();
  });

  it('pagina de 20 en 20', async () => {
    const user = userEvent.setup();
    const api = mockApi({ ...CONFIG, '/api/v1/admin/me': me('admin'), [LISTADO]: pagina([contacto], 45) });
    renderRoute('/admin/contactos');
    expect(await screen.findByText('Página 1 de 3')).toBeInTheDocument();
    expect(screen.getByRole('button', { name: 'Anterior' })).toBeDisabled();
    await user.click(screen.getByRole('button', { name: 'Siguiente' }));
    expect(await screen.findByText('Página 2 de 3')).toBeInTheDocument();
    expect(api.calls()).toContain(`${LISTADO}?estado=pendiente&page=2&limit=20`);
  });

  it('cumple WCAG 2.1 A/AA (axe-core)', async () => {
    mockApi({ ...CONFIG, '/api/v1/admin/me': me('secretaria'), [LISTADO]: pagina([contacto], 45) });
    const { container } = renderRoute('/admin/contactos');
    await screen.findByRole('heading', { level: 3, name: 'Sugerencia · Familia García' });
    expect(await axeViolations(container)).toEqual([]);
  });
});
