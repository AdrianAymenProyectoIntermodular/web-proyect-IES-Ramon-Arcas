import { screen, within } from '@testing-library/react';
import { describe, expect, it } from 'vitest';
import { axeViolations } from '../test/axe';
import { CONFIG_FIXTURE, mockApi, renderRoute, type MockReply } from '../test/utils';

const eventos: Record<string, MockReply> = { '/api/v1/eventos': { body: { data: [], meta: { page: 1, limit: 4, total: 0 } } } };
const config = (extra: Record<string, string> = {}): Record<string, MockReply> => ({
  '/api/v1/configuracion': { body: { data: { ...CONFIG_FIXTURE, ...extra } } },
});
const h1 = (name: string | RegExp) => screen.findByRole('heading', { level: 1, name });

describe('Inicio · §6.2 imagen destacada y sellos', () => {
  it('muestra los sellos con enlace a su programa (incluido Bachillerato Internacional)', async () => {
    mockApi({ ...config(), ...eventos });
    renderRoute('/');
    const sellos = (await screen.findByRole('heading', { name: 'Programas y sellos del centro' })).closest('section')!;
    const links = within(sellos).getAllByRole('link').map((a) => [a.textContent, a.getAttribute('href')]);
    expect(links).toEqual([
      ['Erasmus+', '/programas/erasmus-plus'],
      ['eTwinning', '/programas/etwinning'],
      ['Bachillerato Internacional', '/programas/bachillerato-internacional'],
      ['Plan Digital', '/programas/plan-digital'],
      ['Formación Profesional', '/ensenanzas/fp'],
      ['Ver todos los programas →', '/programas'],
    ]);
  });

  it('usa la foto de portada configurada con su texto alternativo', async () => {
    mockApi({
      ...config({ portada_imagen: '/storage/uploads/portada.jpg', portada_imagen_alt: 'Patio principal del instituto' }),
      ...eventos,
    });
    renderRoute('/');
    const img = await screen.findByRole('img', { name: 'Patio principal del instituto' });
    expect(img).toHaveAttribute('src', '/storage/uploads/portada.jpg');
  });

  it.each(['javascript:alert(1)', 'http://inseguro.example/x.jpg', '//otro.example/x.jpg'])(
    'ignora una URL de portada no segura: %s',
    async (url) => {
      mockApi({ ...config({ portada_imagen: url, portada_imagen_alt: 'Foto' }), ...eventos });
      renderRoute('/');
      await h1('IES Ramón Arcas Meca');
      expect(screen.queryByRole('img', { name: 'Foto' })).not.toBeInTheDocument();
    },
  );

  it('no tiene infracciones WCAG A/AA detectables', async () => {
    mockApi({ ...config({ portada_imagen: '/img/portada.jpg', portada_imagen_alt: 'Fachada del instituto' }), ...eventos });
    const { container } = renderRoute('/');
    await screen.findByRole('img', { name: 'Fachada del instituto' });
    expect(await axeViolations(container)).toEqual([]);
  });
});

const pagina = (slug: string, titulo: string) => ({
  [`/api/v1/paginas/${slug}`]: {
    body: { data: { id: 1, slug, titulo_es: titulo, titulo_en: null, bloques: [{ id: 1, tipo: 'texto', orden: 1, contenido: { markdown_es: '## Qué es\n\nTexto.' } }] } },
  },
});

describe('Historia · foto del centro con atribución', () => {
  it('muestra la foto libre con autor y licencia', async () => {
    mockApi({ ...config(), ...pagina('historia', 'Historia') });
    renderRoute('/organizacion/historia');
    expect(await h1('Historia')).toBeInTheDocument();
    expect(await screen.findByRole('img', { name: /antiguo edificio de Miguel Fisac/ })).toHaveAttribute(
      'src',
      '/img/historia-fachada-fisac-2012.jpg',
    );
    expect(screen.getByRole('link', { name: 'CC BY-SA 3.0' })).toHaveAttribute('rel', 'license');
    expect(screen.getByRole('link', { name: /Raqui93/ })).toHaveAttribute(
      'href',
      'https://commons.wikimedia.org/wiki/File:IES_Ram%C3%B3n_Arcas.JPG',
    );
  });
});

describe('Familias · el rincón de pensar', () => {
  it('muestra la página y el formulario con el tipo rincón de pensar', async () => {
    mockApi({ ...config(), ...pagina('rincon-de-pensar', 'El rincón de pensar') });
    const { container } = renderRoute('/familias/rincon-de-pensar');
    expect(await h1('El rincón de pensar')).toBeInTheDocument();
    expect(await screen.findByLabelText('Tipo de mensaje')).toHaveValue('rincon_pensar');
    expect(await axeViolations(container)).toEqual([]);
  });

  it('el menú de Familias enlaza al buzón de quejas y sugerencias y al rincón de pensar', async () => {
    mockApi(config());
    renderRoute('/familias');
    expect(await screen.findAllByRole('link', { name: 'Buzón de quejas y sugerencias' })).not.toHaveLength(0);
    expect((await screen.findAllByRole('link', { name: 'El rincón de pensar' }))[0]).toHaveAttribute(
      'href',
      '/familias/rincon-de-pensar',
    );
  });
});

describe('Fotografías del centro', () => {
  it('la portada muestra la fachada actual por defecto', async () => {
    mockApi({ ...config(), ...eventos });
    renderRoute('/');
    expect(await screen.findByRole('img', { name: /Fachada de ladrillo rojo del edificio actual/ })).toHaveAttribute(
      'src',
      '/img/portada-fachada.jpg',
    );
  });

  it('Historia incluye la placa del XXV aniversario', async () => {
    mockApi({ ...config(), ...pagina('historia', 'Historia') });
    renderRoute('/organizacion/historia');
    expect(await screen.findByRole('img', { name: /Placa metálica/ })).toHaveAttribute('src', '/img/historia-placa-fisac.jpg');
    expect(screen.getByText(/Placa del XXV aniversario/)).toBeInTheDocument();
  });

  it('Quiénes somos muestra la galería de instalaciones con texto alternativo', async () => {
    mockApi({ ...config(), ...pagina('quienes-somos', 'Quiénes somos') });
    const { container } = renderRoute('/organizacion/quienes-somos');
    const galeria = (await screen.findByRole('heading', { level: 2, name: 'Nuestras instalaciones' })).closest('section')!;
    const imgs = within(galeria).getAllByRole('img');
    expect(imgs.map((i) => i.getAttribute('src'))).toEqual([
      '/img/instalaciones-atrio.jpg',
      '/img/instalaciones-patio.jpg',
      '/img/instalaciones-pistas.jpg',
    ]);
    imgs.forEach((img) => expect(img.getAttribute('alt')?.length).toBeGreaterThan(20));
    expect(await axeViolations(container)).toEqual([]);
  });
});
