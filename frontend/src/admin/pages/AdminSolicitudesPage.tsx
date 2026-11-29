import { useState } from 'react';
import { AsyncState } from '../../components/ui/AsyncState';
import { useApi } from '../../hooks/useApi';
import { useDocumentTitle } from '../../hooks/useDocumentTitle';
import { formatLongDate } from '../../lib/dates';
import { SOLICITUD_TIPO_LABELS } from '../../lib/labels';
import { isSolicitudTipo } from '../../lib/solicitudValidation';
import { listAdminSolicitudes, patchAdminSolicitud, type AdminSolicitud, type SolicitudEstado } from '../api/admin';
import { useAdminAction } from '../hooks/useAdminAction';
import styles from '../admin.module.css';

const ESTADOS: { value: SolicitudEstado; label: string }[] = [
  { value: 'pendiente', label: 'Pendiente' },
  { value: 'en_curso', label: 'En curso' },
  { value: 'finalizado', label: 'Finalizado' },
];

const FRANJAS: Record<string, string> = { manana: 'mañana', tarde: 'tarde' };

const estadoClass = (estado: SolicitudEstado): string =>
  estado === 'finalizado'
    ? `${styles.status} ${styles.statusPublicado}`
    : estado === 'en_curso'
      ? `${styles.status} ${styles.statusBorrador}`
      : `${styles.status} ${styles.statusArchivado}`;

const tipoLabel = (tipo: string) => (isSolicitudTipo(tipo) ? SOLICITUD_TIPO_LABELS[tipo] : tipo);

/** Bandeja de secretaría: cita previa y trámites (pendiente → en curso → finalizado). */
export function AdminSolicitudesPage() {
  useDocumentTitle('Solicitudes · Panel');
  const [filtro, setFiltro] = useState<SolicitudEstado | ''>('pendiente');
  const [reload, setReload] = useState(0);
  const state = useApi((signal) => listAdminSolicitudes(filtro, signal), [filtro, reload]);
  const [notas, setNotas] = useState<Record<number, string>>({});
  const { run, message, saving } = useAdminAction('No se pudo actualizar la solicitud. Inténtalo de nuevo.');

  const cambiarEstado = async (solicitud: AdminSolicitud, estado: SolicitudEstado) => {
    const ok = await run(
      (token) => patchAdminSolicitud(solicitud.id, { estado }, token),
      `Solicitud de ${solicitud.nombre}: ${ESTADOS.find((e) => e.value === estado)?.label.toLowerCase()}.`,
    );
    if (ok) setReload((v) => v + 1);
  };

  const guardarNotas = async (solicitud: AdminSolicitud) => {
    const texto = notas[solicitud.id] ?? solicitud.notas_internas ?? '';
    const ok = await run(
      (token) => patchAdminSolicitud(solicitud.id, { notas_internas: texto.trim() || null }, token),
      'Notas guardadas.',
    );
    if (ok) setReload((v) => v + 1);
  };

  return (
    <>
      <h1 className={styles.heading}>Solicitudes de secretaría</h1>

      {message && (
        <p
          className={`${styles.message} ${message.type === 'ok' ? styles.messageOk : styles.messageError}`}
          role={message.type === 'error' ? 'alert' : 'status'}
        >
          {message.text}
        </p>
      )}

      <section className={styles.panel} aria-labelledby="solicitudes-listado">
        <h2 id="solicitudes-listado">Cita previa y trámites</h2>
        <div className={styles.field}>
          <label className={styles.label} htmlFor="solicitudes-filtro">
            Mostrar
          </label>
          <select
            id="solicitudes-filtro"
            className={styles.select}
            value={filtro}
            onChange={(e) => setFiltro(e.target.value as SolicitudEstado | '')}
          >
            {ESTADOS.map((e) => (
              <option key={e.value} value={e.value}>
                {e.label}
              </option>
            ))}
            <option value="">Todas</option>
          </select>
        </div>

        <AsyncState state={state} loadingLabel="Cargando solicitudes…" errorMessage="No se pudieron cargar las solicitudes.">
          {(result) =>
            result.data.length === 0 ? (
              <p className={styles.empty}>No hay solicitudes en este estado.</p>
            ) : (
              <ul className={styles.cardList}>
                {result.data.map((s) => (
                  <li key={s.id} className={styles.requestCard}>
                    <div className={styles.requestHead}>
                      <h3>
                        {tipoLabel(s.tipo)} · {s.nombre}
                      </h3>
                      <span className={estadoClass(s.estado)}>{ESTADOS.find((e) => e.value === s.estado)?.label}</span>
                    </div>
                    <p className={styles.hint}>
                      Recibida el {formatLongDate(s.created_at)} · <a href={`mailto:${s.email}`}>{s.email}</a>
                      {s.telefono && <> · {s.telefono}</>}
                      {s.fecha_preferida && (
                        <>
                          {' '}
                          · Prefiere el {formatLongDate(`${s.fecha_preferida} 00:00:00`)}
                          {s.franja && ` por la ${FRANJAS[s.franja] ?? s.franja}`}
                        </>
                      )}
                    </p>
                    <p>{s.mensaje}</p>
                    <div className={styles.field}>
                      <label className={styles.label} htmlFor={`notas-${s.id}`}>
                        Notas internas
                      </label>
                      <textarea
                        id={`notas-${s.id}`}
                        className={styles.textarea}
                        rows={2}
                        value={notas[s.id] ?? s.notas_internas ?? ''}
                        onChange={(e) => setNotas({ ...notas, [s.id]: e.target.value })}
                      />
                    </div>
                    <div className={styles.rowActions}>
                      <button type="button" className={styles.linkButton} onClick={() => void guardarNotas(s)} disabled={saving}>
                        Guardar notas
                      </button>
                      {ESTADOS.filter((e) => e.value !== s.estado).map((e) => (
                        <button
                          key={e.value}
                          type="button"
                          className={styles.linkButton}
                          onClick={() => void cambiarEstado(s, e.value)}
                          disabled={saving}
                        >
                          Marcar {e.label.toLowerCase()}
                        </button>
                      ))}
                    </div>
                  </li>
                ))}
              </ul>
            )
          }
        </AsyncState>
      </section>
    </>
  );
}
