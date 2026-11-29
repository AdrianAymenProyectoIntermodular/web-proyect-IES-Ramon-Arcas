import { screen, waitFor } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { describe, expect, it } from 'vitest';
import { axeViolations } from '../test/axe';
import { CONFIG_FIXTURE, mockApi, renderRoute, type MockReply } from '../test/utils';

const CONFIG: Record<string, MockReply> = { '/api/v1/configuracion': { body: { data: CONFIG_FIXTURE } } };
const h1 = (name: string | RegExp) => screen.findByRole('heading', { level: 1, name });

const paginaCita = {
  '/api/v1/paginas/cita-previa': {
    body: {
      data: {
        id: 3,
        slug: 'cita-previa',
        titulo_es: 'Cita previa',
        titulo_en: null,
        bloques: [{ id: 1, tipo: 'texto', orden: 1, contenido: { markdown_es: '## Cómo solicitar cita\n\nTexto.' } }],
      },
    },
  },
  '/api/v1/documentos': { body: { data: [], meta: { page: 1, limit: 24, total: 0 } } },
  '/api/v1/enlaces': { body: { data: [] } },
  '/api/v1/categorias-documentos': { body: { data: [] } },
} satisfies Record<string, MockReply>;

describe('Secretaría · cita previa', () => {
  it('muestra el formulario bajo el contenido editorial', async () => {
    mockApi({ ...CONFIG, ...paginaCita });
    renderRoute('/secretaria/cita-previa');
    expect(await h1('Cita previa')).toBeInTheDocument();
    expect(await screen.findByRole('form', { name: 'Solicitar cita o trámite' })).toBeInTheDocument();
    expect(screen.getByLabelText('Trámite')).toHaveValue('cita_previa');
  });

  it('valida en cliente sin llamar a la API y enfoca el primer error', async () => {
    const user = userEvent.setup();
    const api = mockApi({ ...CONFIG, ...paginaCita });
    renderRoute('/secretaria/cita-previa');
    await user.click(await screen.findByRole('button', { name: 'Enviar solicitud' }));
    expect(screen.getByLabelText('Nombre y apellidos')).toHaveFocus();
    expect(screen.getByLabelText('Nombre y apellidos')).toHaveAttribute('aria-invalid', 'true');
    expect(api.calls().some((c) => c.startsWith('/api/v1/solicitudes-secretaria'))).toBe(false);
  });

  it('envía la solicitud y muestra el acuse', async () => {
    const user = userEvent.setup();
    let enviado: Record<string, unknown> | null = null;
    mockApi({
      ...CONFIG,
      ...paginaCita,
      'POST /api/v1/solicitudes-secretaria': (_url, init) => {
        enviado = JSON.parse(String(init?.body)) as Record<string, unknown>;
        return { status: 201, body: { id: 7, recibido: true } };
      },
    });
    renderRoute('/secretaria/cita-previa');
    await user.selectOptions(await screen.findByLabelText('Trámite'), 'certificado');
    await user.type(screen.getByLabelText('Nombre y apellidos'), '  Lucía Navarro ');
    await user.type(screen.getByLabelText('Correo electrónico'), 'lucia@correo.example');
    await user.type(screen.getByLabelText('Motivo de la solicitud'), 'Certificado de notas');
    await user.click(screen.getByLabelText(/Acepto que secretaría trate mis datos/));
    await user.click(screen.getByRole('button', { name: 'Enviar solicitud' }));

    expect(await screen.findByRole('status')).toHaveTextContent('¡Solicitud registrada!');
    expect(enviado).toMatchObject({ tipo: 'certificado', nombre: 'Lucía Navarro', consentimiento_privacidad: true });
  });

  it('muestra los errores de campo que devuelve el servidor', async () => {
    const user = userEvent.setup();
    mockApi({
      ...CONFIG,
      ...paginaCita,
      'POST /api/v1/solicitudes-secretaria': {
        status: 422,
        body: { error: { code: 'validation_error', message: 'Datos no validos', fields: { email: 'Email no valido' } } },
      },
    });
    renderRoute('/secretaria/cita-previa');
    await user.type(await screen.findByLabelText('Nombre y apellidos'), 'Ana');
    await user.type(screen.getByLabelText('Correo electrónico'), 'ana@correo.example');
    await user.type(screen.getByLabelText('Motivo de la solicitud'), 'Matrícula');
    await user.click(screen.getByLabelText(/Acepto que secretaría trate mis datos/));
    await user.click(screen.getByRole('button', { name: 'Enviar solicitud' }));
    expect(await screen.findByRole('alert')).toHaveTextContent('Revisa los campos marcados.');
    expect(screen.getByText('Email no valido')).toBeInTheDocument();
  });

  it('no tiene infracciones WCAG A/AA detectables', async () => {
    mockApi({ ...CONFIG, ...paginaCita });
    const { container } = renderRoute('/secretaria/cita-previa');
    await screen.findByRole('form', { name: 'Solicitar cita o trámite' });
    expect(await axeViolations(container)).toEqual([]);
  });
});

describe('Familias · equipos docentes', () => {
  it('se sirve como página editorial', async () => {
    mockApi({
      ...CONFIG,
      '/api/v1/paginas/equipos-docentes': {
        body: {
          data: {
            id: 9,
            slug: 'equipos-docentes',
            titulo_es: 'Equipos docentes',
            titulo_en: null,
            bloques: [{ id: 1, tipo: 'texto', orden: 1, contenido: { markdown_es: '## Qué es el equipo docente\n\nTexto.' } }],
          },
        },
      },
    });
    renderRoute('/familias/equipos-docentes');
    expect(await h1('Equipos docentes')).toBeInTheDocument();
    expect(await screen.findByRole('heading', { level: 2, name: 'Qué es el equipo docente' })).toBeInTheDocument();
  });
});

describe('Programa · documento adjunto', () => {
  const programa = {
    id: 1,
    slug: 'erasmus-plus',
    categoria: 'educativo',
    titulo_es: 'Erasmus+',
    titulo_en: null,
    descripcion_es: 'Movilidad europea.',
    descripcion_en: null,
    documento_id: null,
    documento_ref_id: 7,
    imagen_id: null,
    orden: 1,
    departamentos: [],
  };

  it('ofrece la descarga cuando hay documento publicado', async () => {
    mockApi({
      ...CONFIG,
      '/api/v1/programas/erasmus-plus': {
        body: {
          data: {
            ...programa,
            documento: { id: 7, titulo_es: 'Proyecto Erasmus+ 2026/2027', titulo_en: null, url_descarga: '/storage/uploads/seed-proyecto-erasmus.pdf', archivo_mime: 'application/pdf' },
          },
        },
      },
    });
    renderRoute('/programas/erasmus-plus');
    const link = await screen.findByRole('link', { name: /Proyecto Erasmus\+ 2026\/2027/ });
    expect(link).toHaveAttribute('href', '/storage/uploads/seed-proyecto-erasmus.pdf');
  });

  it('no muestra la sección si no hay documento', async () => {
    mockApi({ ...CONFIG, '/api/v1/programas/erasmus-plus': { body: { data: { ...programa, documento: null } } } });
    renderRoute('/programas/erasmus-plus');
    expect(await h1('Erasmus+')).toBeInTheDocument();
    await waitFor(() => expect(screen.queryByRole('heading', { name: 'Documentación del programa' })).not.toBeInTheDocument());
  });
});
