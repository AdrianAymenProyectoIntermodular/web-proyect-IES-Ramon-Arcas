import { useCallback, useState } from 'react';
import { ApiError } from '../../api/client';
import { useAdminSession } from '../context/AdminSessionContext';

export type AdminMessage = { type: 'ok' | 'error'; text: string } | null;

/**
 * Ejecuta una escritura del panel con el CSRF de la sesión y traduce los
 * errores del contrato (403 CSRF/rol, 422 validación, 0 red) a un mensaje.
 */
export function useAdminAction(fallbackError: string) {
  const { session, refreshCsrf } = useAdminSession();
  const [message, setMessage] = useState<AdminMessage>(null);
  const [saving, setSaving] = useState(false);

  const run = useCallback(
    async (action: (token: string) => Promise<unknown>, okText: string): Promise<boolean> => {
      if (!session) return false;
      setSaving(true);
      setMessage(null);
      try {
        await action(session.csrf_token);
        setMessage({ type: 'ok', text: okText });
        return true;
      } catch (error) {
        if (error instanceof ApiError && error.status === 403 && error.code === 'csrf_invalid') {
          await refreshCsrf().catch(() => undefined);
          setMessage({ type: 'error', text: 'El token de seguridad ha caducado. Vuelve a intentarlo.' });
        } else if (error instanceof ApiError && error.status === 403) {
          setMessage({ type: 'error', text: 'Tu rol no tiene permiso para esta acción.' });
        } else if (error instanceof ApiError && (error.status === 422 || error.status === 409)) {
          setMessage({ type: 'error', text: Object.values(error.fields)[0] ?? error.message });
        } else if (error instanceof ApiError && error.status === 0) {
          setMessage({ type: 'error', text: 'No se pudo conectar con el servidor.' });
        } else {
          setMessage({ type: 'error', text: fallbackError });
        }
        return false;
      } finally {
        setSaving(false);
      }
    },
    [session, refreshCsrf, fallbackError],
  );

  return { run, message, setMessage, saving };
}
