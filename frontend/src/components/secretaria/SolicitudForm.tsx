import { useId, useState, type ChangeEvent, type FormEvent } from 'react';
import { ApiError } from '../../api/client';
import { postSolicitud } from '../../api/endpoints';
import type { SolicitudInput } from '../../api/types';
import { CONTACT_LIMITS } from '../../lib/contactValidation';
import { SOLICITUD_TIPO_LABELS } from '../../lib/labels';
import { todayIso, validateSolicitud, type SolicitudErrors } from '../../lib/solicitudValidation';
// Mismo aspecto que el formulario de contacto: no se crean estilos de marca paralelos.
import styles from '../contact/ContactForm.module.css';

type Status = 'idle' | 'sending' | 'sent' | 'error';

const EMPTY: SolicitudInput = {
  tipo: 'cita_previa',
  nombre: '',
  email: '',
  telefono: '',
  fecha_preferida: '',
  franja: '',
  mensaje: '',
  consentimiento_privacidad: false,
};

/** Formulario de cita previa y trámites (`POST /solicitudes-secretaria`). */
export function SolicitudForm() {
  const id = useId();
  const [values, setValues] = useState<SolicitudInput>(EMPTY);
  const [errors, setErrors] = useState<SolicitudErrors>({});
  const [status, setStatus] = useState<Status>('idle');
  const [serverMessage, setServerMessage] = useState('');

  const update =
    (field: keyof SolicitudInput) => (event: ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>) => {
      const target = event.target;
      const value = target instanceof HTMLInputElement && target.type === 'checkbox' ? target.checked : target.value;
      setValues((v) => ({ ...v, [field]: value }));
      if (errors[field]) setErrors((e) => ({ ...e, [field]: undefined }));
    };

  const onSubmit = async (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    const clientErrors = validateSolicitud(values);
    setErrors(clientErrors);
    if (Object.keys(clientErrors).length > 0) {
      const first = Object.keys(clientErrors)[0];
      event.currentTarget.querySelector<HTMLElement>(`[name="${first}"]`)?.focus();
      return;
    }

    setStatus('sending');
    setServerMessage('');
    try {
      await postSolicitud({
        ...values,
        nombre: values.nombre.trim(),
        email: values.email.trim(),
        telefono: values.telefono.trim(),
        mensaje: values.mensaje.trim(),
      });
      setStatus('sent');
      setValues(EMPTY);
    } catch (error) {
      setStatus('error');
      if (error instanceof ApiError && error.code === 'validation_error') {
        setErrors(error.fields as SolicitudErrors);
        setServerMessage('Revisa los campos marcados.');
      } else if (error instanceof ApiError && error.status === 429) {
        setServerMessage('Has enviado demasiadas solicitudes. Espera unos minutos e inténtalo de nuevo.');
      } else {
        setServerMessage('No hemos podido registrar tu solicitud. Inténtalo más tarde o llama a secretaría.');
      }
    }
  };

  if (status === 'sent') {
    return (
      <div className={styles.success} role="status">
        <h2>¡Solicitud registrada!</h2>
        <p>Secretaría revisará tu solicitud y te confirmará la cita o el trámite por correo electrónico.</p>
        <button type="button" className="button button--outline" onClick={() => setStatus('idle')}>
          Enviar otra solicitud
        </button>
      </div>
    );
  }

  const fieldProps = (field: keyof SolicitudInput) => ({
    id: `${id}-${field}`,
    name: field,
    'aria-invalid': errors[field] ? true : undefined,
    'aria-describedby': errors[field] ? `${id}-${field}-error` : undefined,
  });

  const fieldError = (field: keyof SolicitudInput) =>
    errors[field] ? (
      <span id={`${id}-${field}-error`} className={styles.error}>
        {errors[field]}
      </span>
    ) : null;

  return (
    <form
      className={styles.form}
      onSubmit={onSubmit}
      noValidate
      aria-labelledby={`${id}-titulo`}
      aria-describedby={serverMessage ? `${id}-server` : undefined}
    >
      <h2 id={`${id}-titulo`}>Solicitar cita o trámite</h2>
      {serverMessage && (
        <p id={`${id}-server`} className={styles.serverError} role="alert">
          {serverMessage}
        </p>
      )}

      <div className={styles.field}>
        <label htmlFor={`${id}-tipo`}>Trámite</label>
        <select {...fieldProps('tipo')} value={values.tipo} onChange={update('tipo')}>
          {Object.entries(SOLICITUD_TIPO_LABELS).map(([value, label]) => (
            <option key={value} value={value}>
              {label}
            </option>
          ))}
        </select>
        {fieldError('tipo')}
      </div>

      <div className={styles.row}>
        <div className={styles.field}>
          <label htmlFor={`${id}-nombre`}>Nombre y apellidos</label>
          <input {...fieldProps('nombre')} type="text" autoComplete="name" maxLength={CONTACT_LIMITS.nombre} value={values.nombre} onChange={update('nombre')} />
          {fieldError('nombre')}
        </div>
        <div className={styles.field}>
          <label htmlFor={`${id}-email`}>Correo electrónico</label>
          <input {...fieldProps('email')} type="email" autoComplete="email" value={values.email} onChange={update('email')} />
          {fieldError('email')}
        </div>
      </div>

      <div className={styles.row}>
        <div className={styles.field}>
          <label htmlFor={`${id}-telefono`}>Teléfono (opcional)</label>
          <input {...fieldProps('telefono')} type="tel" autoComplete="tel" maxLength={30} value={values.telefono} onChange={update('telefono')} />
          {fieldError('telefono')}
        </div>
        <div className={styles.field}>
          <label htmlFor={`${id}-fecha_preferida`}>Fecha preferida (opcional)</label>
          <input {...fieldProps('fecha_preferida')} type="date" min={todayIso()} value={values.fecha_preferida} onChange={update('fecha_preferida')} />
          {fieldError('fecha_preferida')}
        </div>
      </div>

      <div className={styles.field}>
        <label htmlFor={`${id}-franja`}>Franja horaria (opcional)</label>
        <select {...fieldProps('franja')} value={values.franja} onChange={update('franja')}>
          <option value="">Sin preferencia</option>
          <option value="manana">Mañana</option>
          <option value="tarde">Tarde</option>
        </select>
        {fieldError('franja')}
      </div>

      <div className={styles.field}>
        <label htmlFor={`${id}-mensaje`}>Motivo de la solicitud</label>
        <textarea {...fieldProps('mensaje')} rows={5} maxLength={CONTACT_LIMITS.mensaje} value={values.mensaje} onChange={update('mensaje')} />
        {fieldError('mensaje')}
      </div>

      <div className={styles.checkbox}>
        <input {...fieldProps('consentimiento_privacidad')} type="checkbox" checked={values.consentimiento_privacidad} onChange={update('consentimiento_privacidad')} />
        <label htmlFor={`${id}-consentimiento_privacidad`}>
          Acepto que secretaría trate mis datos solo para gestionar esta solicitud.
        </label>
        {fieldError('consentimiento_privacidad')}
      </div>

      <button type="submit" className="button" disabled={status === 'sending'}>
        {status === 'sending' ? 'Enviando…' : 'Enviar solicitud'}
      </button>
    </form>
  );
}
