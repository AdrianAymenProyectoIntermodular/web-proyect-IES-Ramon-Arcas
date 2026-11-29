import { describe, expect, it } from 'vitest';
import type { SolicitudInput } from '../api/types';
import { isSolicitudTipo, todayIso, validateSolicitud } from './solicitudValidation';

const valid: SolicitudInput = {
  tipo: 'cita_previa',
  nombre: 'Lucía Navarro',
  email: 'lucia@correo.example',
  telefono: '',
  fecha_preferida: '',
  franja: '',
  mensaje: 'Entregar documentación de matrícula',
  consentimiento_privacidad: true,
};

describe('validateSolicitud', () => {
  it('acepta un envío mínimo válido (opcionales vacíos)', () => {
    expect(validateSolicitud(valid, '2026-11-29')).toEqual({});
  });

  it('exige nombre, mensaje y consentimiento', () => {
    const errors = validateSolicitud({ ...valid, nombre: ' ', mensaje: '', consentimiento_privacidad: false }, '2026-11-29');
    expect(Object.keys(errors).sort()).toEqual(['consentimiento_privacidad', 'mensaje', 'nombre']);
  });

  it('rechaza fechas pasadas y acepta hoy', () => {
    expect(validateSolicitud({ ...valid, fecha_preferida: '2026-11-28' }, '2026-11-29')).toHaveProperty('fecha_preferida');
    expect(validateSolicitud({ ...valid, fecha_preferida: '2026-11-29' }, '2026-11-29')).toEqual({});
  });

  it.each(['abc', '12', '600-000-000-000-000-000-000-000-0'])('rechaza el teléfono "%s"', (telefono) => {
    expect(validateSolicitud({ ...valid, telefono }, '2026-11-29')).toHaveProperty('telefono');
  });

  it('acepta teléfonos con prefijo y espacios', () => {
    expect(validateSolicitud({ ...valid, telefono: '+34 968 000 000' }, '2026-11-29')).toEqual({});
  });

  it('solo admite los tipos del contrato', () => {
    expect(isSolicitudTipo('certificado')).toBe(true);
    expect(isSolicitudTipo('inventado')).toBe(false);
  });

  it('formatea la fecha local de hoy', () => {
    expect(todayIso(new Date(2026, 0, 5))).toBe('2026-01-05');
  });
});
