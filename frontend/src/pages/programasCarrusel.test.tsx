import { screen, within } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { describe, expect, it } from 'vitest';
import { axeViolations } from '../test/axe';
import { CONFIG_FIXTURE, mockApi, renderRoute, type MockReply } from '../test/utils';

const programa = (id: number, slug: string, categoria: string, titulo: string) => ({
  id,
  slug,
  categoria,
  titulo_es: titulo,
  titulo_en: null,
  descripcion_es: `Descripción de ${titulo}.`,
  descripcion_en: null,
  documento_id: null,
  imagen_id: null,
  orden: id,
  departamentos: [],
});

const PROGRAMAS = [
  programa(1, 'erasmus-plus', 'educativo', 'Erasmus+'),
  programa(2, 'etwinning', 'educativo', 'eTwinning'),
  programa(3, 'plan-igualdad', 'plan_centro', 'Plan de igualdad'),
  programa(4, 'bienestar-emocional', 'plan_centro', 'Bienestar emocional'),
  programa(5, 'radio-escolar', 'actividad', 'Radio escolar'),
];

const api: Record<string, MockReply> = {
  '/api/v1/configuracion': { body: { data: CONFIG_FIXTURE } },
  '/api/v1/programas': { body: { data: PROGRAMAS, meta: { page: 1, limit: 50, total: PROGRAMAS.length } } },
};

const carrusel = async (nombre: string) =>
  (await screen.findByRole('heading', { level: 2, name: nombre })).closest('section')!;

describe('Programas · carruseles por categoría', () => {
  it('muestra un carrusel por categoría alternando el sentido', async () => {
    mockApi(api);
    renderRoute('/programas');
    const titulos = ['Programas educativos', 'Planes de centro', 'Actividades'];
    const sentidos = [];
    for (const t of titulos) {
      const track = (await carrusel(t)).querySelector('[style*="--duracion"]')!;
      sentidos.push(track.className.includes('toRight') ? 'derecha' : 'izquierda');
    }
    expect(sentidos).toEqual(['izquierda', 'derecha', 'izquierda']);
  });

  it('cada programa es accesible una sola vez aunque la cinta se repita', async () => {
    mockApi(api);
    renderRoute('/programas');
    const educativos = await carrusel('Programas educativos');
    expect(within(educativos).getAllByRole('link', { name: /Erasmus\+/ })).toHaveLength(1);
    expect(within(educativos).getByRole('link', { name: /Erasmus\+/ })).toHaveAttribute('href', '/programas/erasmus-plus');
    // Copias visuales para el bucle continuo, ocultas a lectores y teclado
    const copias = educativos.querySelectorAll('li[data-copia]');
    expect(copias.length).toBeGreaterThan(0);
    copias.forEach((li) => expect(li).toHaveAttribute('aria-hidden', 'true'));
  });

  it('va lento: la duración crece con el número de tarjetas (9 s por tarjeta, mínimo 6)', async () => {
    mockApi(api);
    renderRoute('/programas');
    const track = (await carrusel('Actividades')).querySelector<HTMLElement>('[style*="--duracion"]')!;
    expect(track.style.getPropertyValue('--duracion')).toBe('54s');
  });

  it('se puede pausar y reanudar (WCAG 2.2.2)', async () => {
    const user = userEvent.setup();
    mockApi(api);
    renderRoute('/programas');
    const planes = await carrusel('Planes de centro');
    const boton = within(planes).getByRole('button', { name: /Pausar el carrusel de planes de centro/ });
    await user.click(boton);
    expect(boton).toHaveAccessibleName('Reanudar el carrusel de planes de centro');
    await user.click(boton);
    expect(boton).toHaveAccessibleName('Pausar el carrusel de planes de centro');
    await user.click(boton);
    expect(planes.querySelector('[data-paused]')).not.toBeNull();
  });

  it('no tiene infracciones WCAG A/AA detectables', async () => {
    mockApi(api);
    const { container } = renderRoute('/programas');
    await carrusel('Actividades');
    expect(await axeViolations(container)).toEqual([]);
  });
});
