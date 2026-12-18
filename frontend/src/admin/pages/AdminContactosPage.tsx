import { useState } from 'react';
import { CONTACTO_TIPOS, type ContactoTipo } from '../../api/types';
import { AsyncState } from '../../components/ui/AsyncState';
import { useApi } from '../../hooks/useApi';
import { useDocumentTitle } from '../../hooks/useDocumentTitle';
import { formatLongDate } from '../../lib/dates';
import { CONTACTO_TIPO_LABELS } from '../../lib/labels';
import {
  BUZON_POR_PAGINA,
  listAdminContactos,
  patchAdminContacto,
  type AdminContacto,
  type ContactoEstado,
} from '../api/admin';
import { useAdminAction } from '../hooks/useAdminAction';
import styles from '../admin.module.css';

const ESTADOS: { value: ContactoEstado; label: string }[] = [
  { value: 'pendiente', label: 'Pendiente' },
  { value: 'en_curso', label: 'En curso' },
  { value: 'finalizado', label: 'Finalizado' },
];

const estadoLabel = (estado: ContactoEstado) => ESTADOS.find((e) => e.value === estado)?.label ?? estado;

const estadoClass = (estado: ContactoEstado): string =>
  estado === 'finalizado'
    ? `${styles.status} ${styles.statusPublicado}`
    : estado === 'en_curso'
      ? `${styles.status} ${styles.statusBorrador}`
      : `${styles.status} ${styles.statusArchivado}`;

const tipoLabel = (tipo: string) => CONTACTO_TIPO_LABELS[tipo as ContactoTipo] ?? tipo;

/**
 * Buzón del formulario de contacto (consultas, sugerencias, quejas y El rincón de pensar) para
 * administración y secretaría (`Rbac`: recurso `contactos`). La API solo permite cambiar el estado:
 * pendiente → en curso → finalizado, como la bandeja de solicitudes.
 */
export function AdminContactosPage() {
  useDocumentTitle('Buzón · Panel');
  const [estado, setEstado] = useState<ContactoEstado | ''>('pendiente');
  const [tipo, setTipo] = useState<ContactoTipo | ''>('');
  const [page, setPage] = useState(1);
  const [reload, setReload] = useState(0);
  const state = useApi((signal) => listAdminContactos({ estado, tipo, page }, signal), [estado, tipo, page, reload]);
  const { run, message, saving } = useAdminAction('No se pudo actualizar el mensaje. Inténtalo de nuevo.');

  const cambiarEstado = async (contacto: AdminContacto, nuevo: ContactoEstado) => {
    const ok = await run(
      (token) => patchAdminContacto(contacto.id, nuevo, token),
      `Mensaje de ${contacto.nombre}: ${estadoLabel(nuevo).toLowerCase()}.`,
    );
    if (ok) setReload((v) => v + 1);
  };

  return (
    <>
      <h1 className={styles.heading}>Buzón de contacto</h1>

      {message && (
        <p
          className={`${styles.message} ${message.type === 'ok' ? styles.messageOk : styles.messageError}`}
          role={message.type === 'error' ? 'alert' : 'status'}
        >
          {message.text}
        </p>
      )}

      <section className={styles.panel} aria-labelledby="buzon-listado">
        <h2 id="buzon-listado">Consultas, sugerencias y quejas</h2>
        <div className={styles.filters}>
          <div className={styles.field}>
            <label className={styles.label} htmlFor="buzon-estado">
              Estado
            </label>
            <select
              id="buzon-estado"
              className={styles.select}
              value={estado}
              onChange={(e) => {
                setEstado(e.target.value as ContactoEstado | '');
                setPage(1);
              }}
            >
              {ESTADOS.map((e) => (
                <option key={e.value} value={e.value}>
                  {e.label}
                </option>
              ))}
              <option value="">Todos</option>
            </select>
          </div>
          <div className={styles.field}>
            <label className={styles.label} htmlFor="buzon-tipo">
              Tipo
            </label>
            <select
              id="buzon-tipo"
              className={styles.select}
              value={tipo}
              onChange={(e) => {
                setTipo(e.target.value as ContactoTipo | '');
                setPage(1);
              }}
            >
              <option value="">Todos</option>
              {CONTACTO_TIPOS.map((t) => (
                <option key={t} value={t}>
                  {CONTACTO_TIPO_LABELS[t]}
                </option>
              ))}
            </select>
          </div>
        </div>

        <AsyncState state={state} loadingLabel="Cargando mensajes…" errorMessage="No se pudieron cargar los mensajes del buzón.">
          {(result) => {
            const paginas = Math.max(1, Math.ceil(result.meta.total / BUZON_POR_PAGINA));
            return result.data.length === 0 ? (
              <p className={styles.empty}>No hay mensajes con estos filtros.</p>
            ) : (
              <>
                <p className={styles.hint} aria-live="polite">
                  {result.meta.total} {result.meta.total === 1 ? 'mensaje' : 'mensajes'}
                </p>
                <ul className={styles.cardList}>
                  {result.data.map((c) => (
                    <li key={c.id} className={styles.requestCard}>
                      <div className={styles.requestHead}>
                        <h3>
                          {tipoLabel(c.tipo)} · {c.nombre}
                        </h3>
                        <span className={estadoClass(c.estado)}>{estadoLabel(c.estado)}</span>
                      </div>
                      <p className={styles.hint}>
                        Recibido el {formatLongDate(c.created_at)} · <a href={`mailto:${c.email}`}>{c.email}</a>
                      </p>
                      <p className={styles.mensaje}>{c.mensaje}</p>
                      <div className={styles.rowActions}>
                        {ESTADOS.filter((e) => e.value !== c.estado).map((e) => (
                          <button
                            key={e.value}
                            type="button"
                            className={styles.linkButton}
                            onClick={() => void cambiarEstado(c, e.value)}
                            disabled={saving}
                          >
                            Marcar {e.label.toLowerCase()}
                          </button>
                        ))}
                      </div>
                    </li>
                  ))}
                </ul>
                {paginas > 1 && (
                  <nav className={styles.pager} aria-label="Páginas del buzón">
                    <button type="button" className={styles.linkButton} onClick={() => setPage(page - 1)} disabled={page <= 1}>
                      Anterior
                    </button>
                    <span>
                      Página {page} de {paginas}
                    </span>
                    <button
                      type="button"
                      className={styles.linkButton}
                      onClick={() => setPage(page + 1)}
                      disabled={page >= paginas}
                    >
                      Siguiente
                    </button>
                  </nav>
                )}
              </>
            );
          }}
        </AsyncState>
      </section>
    </>
  );
}
