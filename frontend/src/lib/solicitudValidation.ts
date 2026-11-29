import { SOLICITUD_TIPOS, type SolicitudInput, type SolicitudTipo } from '../api/types';
import { CONTACT_LIMITS } from './contactValidation';

export type SolicitudErrors = Partial<Record<keyof SolicitudInput, string>>;

const EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
const TELEFONO = /^[0-9 +()-]{6,30}$/;
const FECHA = /^\d{4}-\d{2}-\d{2}$/;

export function isSolicitudTipo(value: string | null | undefined): value is SolicitudTipo {
  return typeof value === 'string' && (SOLICITUD_TIPOS as readonly string[]).includes(value);
}

/** Fecha local de hoy en formato AAAA-MM-DD (mínimo del selector de fecha). */
export function todayIso(now: Date = new Date()): string {
  const pad = (n: number) => String(n).padStart(2, '0');
  return `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`;
}

/** Validación de cortesía que replica `SolicitudesController::store`; el servidor es la autoridad. */
export function validateSolicitud(input: SolicitudInput, today: string = todayIso()): SolicitudErrors {
  const errors: SolicitudErrors = {};
  const nombre = input.nombre.trim();
  const mensaje = input.mensaje.trim();
  const telefono = input.telefono.trim();

  if (!isSolicitudTipo(input.tipo)) errors.tipo = 'Selecciona un trámite';

  if (nombre === '') errors.nombre = 'Indica tu nombre';
  else if (nombre.length > CONTACT_LIMITS.nombre) errors.nombre = `Máximo ${CONTACT_LIMITS.nombre} caracteres`;

  if (!EMAIL.test(input.email.trim())) errors.email = 'Introduce un correo electrónico válido';

  if (telefono !== '' && !TELEFONO.test(telefono)) errors.telefono = 'Introduce un teléfono válido';

  if (input.fecha_preferida !== '') {
    if (!FECHA.test(input.fecha_preferida)) errors.fecha_preferida = 'Fecha no válida';
    else if (input.fecha_preferida < today) errors.fecha_preferida = 'La fecha no puede ser pasada';
  }

  if (mensaje === '') errors.mensaje = 'Describe brevemente tu trámite';
  else if (mensaje.length > CONTACT_LIMITS.mensaje) errors.mensaje = `Máximo ${CONTACT_LIMITS.mensaje} caracteres`;

  if (!input.consentimiento_privacidad) errors.consentimiento_privacidad = 'Debes aceptar el aviso de privacidad';

  return errors;
}
