import { useState, type FormEvent } from 'react';
import { getDepartamentos } from '../../api/endpoints';
import { AsyncState } from '../../components/ui/AsyncState';
import { useApi } from '../../hooks/useApi';
import { useDocumentTitle } from '../../hooks/useDocumentTitle';
import { toDbDateTime } from '../../lib/dates';
import { PROGRAMA_CATEGORIAS, programaCategoriaLabel } from '../../lib/labels';
import { slugify } from '../../lib/slug';
import {
  archiveAdminPrograma,
  createAdminPrograma,
  getAdminProgramaDepartamentos,
  listAdminDocumentos,
  listAdminProgramas,
  patchAdminPrograma,
  putAdminProgramaDepartamentos,
  type AdminPrograma,
  type ProgramaInput,
} from '../api/admin';
import { useAdminAction } from '../hooks/useAdminAction';
import styles from '../admin.module.css';

interface FormState {
  id: number | null;
  slug: string;
  titulo: string;
  descripcion: string;
  categoria: string;
  documentoId: string;
  estado: string;
  orden: string;
  publicadoEn: string | null;
  departamentos: number[];
}

const EMPTY_FORM: FormState = {
  id: null,
  slug: '',
  titulo: '',
  descripcion: '',
  categoria: 'educativo',
  documentoId: '',
  estado: 'borrador',
  orden: '0',
  publicadoEn: null,
  departamentos: [],
};

const statusClass = (estado: string): string =>
  estado === 'publicado'
    ? `${styles.status} ${styles.statusPublicado}`
    : estado === 'archivado'
      ? `${styles.status} ${styles.statusArchivado}`
      : `${styles.status} ${styles.statusBorrador}`;

/** CRUD de programas: categoría, documento adjunto (entidad documentos) y departamentos N:M. */
export function AdminProgramasPage() {
  useDocumentTitle('Programas · Panel');
  const [reload, setReload] = useState(0);
  const programas = useApi((signal) => listAdminProgramas(signal), [reload]);
  const departamentos = useApi((signal) => getDepartamentos(signal), []);
  const documentos = useApi((signal) => listAdminDocumentos(signal), []);
  const [form, setForm] = useState<FormState>(EMPTY_FORM);
  const { run, message, setMessage, saving } = useAdminAction('No se pudo guardar el programa. Inténtalo de nuevo.');

  const edit = async (programa: AdminPrograma) => {
    setMessage(null);
    let deps: number[] = [];
    try {
      deps = (await getAdminProgramaDepartamentos(programa.id)).data;
    } catch {
      setMessage({ type: 'error', text: 'No se pudieron cargar los departamentos del programa.' });
    }
    setForm({
      id: programa.id,
      slug: programa.slug,
      titulo: programa.titulo_es,
      descripcion: programa.descripcion_es ?? '',
      categoria: programa.categoria,
      documentoId: programa.documento_ref_id === null ? '' : String(programa.documento_ref_id),
      estado: programa.estado,
      orden: String(programa.orden),
      publicadoEn: programa.publicado_en,
      departamentos: deps,
    });
  };

  const toggleDepartamento = (id: number) =>
    setForm((f) => ({
      ...f,
      departamentos: f.departamentos.includes(id) ? f.departamentos.filter((d) => d !== id) : [...f.departamentos, id],
    }));

  const onSubmit = async (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    const titulo = form.titulo.trim();
    if (titulo === '') {
      setMessage({ type: 'error', text: 'El título es obligatorio.' });
      return;
    }
    const payload: ProgramaInput = {
      slug: form.id === null ? slugify(titulo) || 'programa' : form.slug,
      categoria: form.categoria,
      titulo_es: titulo,
      descripcion_es: form.descripcion.trim() || null,
      documento_ref_id: form.documentoId === '' ? null : Number(form.documentoId),
      estado: form.estado,
      publicado_en: form.estado === 'publicado' ? (form.publicadoEn ?? toDbDateTime()) : null,
      orden: Number.parseInt(form.orden, 10) || 0,
    };
    const editingId = form.id;
    const ok = await run(async (token) => {
      const id = editingId === null ? (await createAdminPrograma(payload, token)).id : editingId;
      if (editingId !== null) await patchAdminPrograma(editingId, payload, token);
      await putAdminProgramaDepartamentos(id, form.departamentos, token);
    }, editingId === null ? 'Programa creado.' : 'Programa actualizado.');
    if (ok) {
      setForm(EMPTY_FORM);
      setReload((v) => v + 1);
    }
  };

  const archive = async (programa: AdminPrograma) => {
    if (await run((token) => archiveAdminPrograma(programa.id, token), 'Programa archivado.')) setReload((v) => v + 1);
  };

  return (
    <>
      <h1 className={styles.heading}>Programas</h1>

      {message && (
        <p
          className={`${styles.message} ${message.type === 'ok' ? styles.messageOk : styles.messageError}`}
          role={message.type === 'error' ? 'alert' : 'status'}
        >
          {message.text}
        </p>
      )}

      <section className={styles.panel} aria-labelledby="programas-listado">
        <h2 id="programas-listado">Planes y programas del centro</h2>
        <AsyncState state={programas} loadingLabel="Cargando programas…" errorMessage="No se pudieron cargar los programas.">
          {(result) =>
            result.data.length === 0 ? (
              <p className={styles.empty}>Todavía no hay programas. Crea el primero con el formulario.</p>
            ) : (
              <div className={styles.tableWrap}>
                <table className={styles.table}>
                  <caption className="visually-hidden">Listado de programas del panel</caption>
                  <thead>
                    <tr>
                      <th scope="col">Programa</th>
                      <th scope="col">Categoría</th>
                      <th scope="col">Estado</th>
                      <th scope="col">Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    {result.data.map((programa) => (
                      <tr key={programa.id}>
                        <td>
                          <strong>{programa.titulo_es}</strong>
                          <br />
                          <span className={styles.hint}>/programas/{programa.slug}</span>
                        </td>
                        <td>{programaCategoriaLabel(programa.categoria)}</td>
                        <td>
                          <span className={statusClass(programa.estado)}>{programa.estado}</span>
                        </td>
                        <td>
                          <div className={styles.rowActions}>
                            <button type="button" className={styles.linkButton} onClick={() => void edit(programa)}>
                              Editar <span className="visually-hidden">{programa.titulo_es}</span>
                            </button>
                            <button
                              type="button"
                              className={styles.linkButton}
                              onClick={() => void archive(programa)}
                              disabled={saving || programa.estado === 'archivado'}
                            >
                              Archivar <span className="visually-hidden">{programa.titulo_es}</span>
                            </button>
                          </div>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            )
          }
        </AsyncState>
      </section>

      <section className={styles.panel} aria-labelledby="programa-form">
        <h2 id="programa-form">{form.id === null ? 'Nuevo programa' : 'Editar programa'}</h2>
        <form className={styles.form} onSubmit={onSubmit} noValidate>
          <div className={styles.field}>
            <label className={styles.label} htmlFor="programa-titulo">
              Título
            </label>
            <input
              id="programa-titulo"
              className={styles.input}
              required
              value={form.titulo}
              onChange={(e) => setForm({ ...form, titulo: e.target.value })}
            />
          </div>
          <div className={styles.field}>
            <label className={styles.label} htmlFor="programa-categoria">
              Categoría
            </label>
            <select
              id="programa-categoria"
              className={styles.select}
              value={form.categoria}
              onChange={(e) => setForm({ ...form, categoria: e.target.value })}
            >
              {PROGRAMA_CATEGORIAS.map((c) => (
                <option key={c.value} value={c.value}>
                  {c.label}
                </option>
              ))}
            </select>
          </div>
          <div className={styles.field}>
            <label className={styles.label} htmlFor="programa-descripcion">
              Descripción
            </label>
            <textarea
              id="programa-descripcion"
              className={styles.textarea}
              value={form.descripcion}
              onChange={(e) => setForm({ ...form, descripcion: e.target.value })}
            />
          </div>
          <div className={styles.field}>
            <label className={styles.label} htmlFor="programa-documento">
              Documento adjunto
            </label>
            <select
              id="programa-documento"
              className={styles.select}
              value={form.documentoId}
              onChange={(e) => setForm({ ...form, documentoId: e.target.value })}
              aria-describedby="programa-documento-hint"
            >
              <option value="">Sin documento</option>
              {documentos.status === 'success' &&
                documentos.data.data.map((d) => (
                  <option key={d.id} value={d.id}>
                    {d.titulo_es}
                  </option>
                ))}
            </select>
            <p id="programa-documento-hint" className={styles.hint}>
              Se reutiliza un documento de la sección Documentos; solo se muestra en la web si está publicado.
            </p>
          </div>
          <fieldset className={styles.fieldset}>
            <legend className={styles.label}>Departamentos implicados</legend>
            {departamentos.status === 'success' ? (
              <div className={styles.checkGrid}>
                {departamentos.data.map((d) => (
                  <label key={d.id} className={styles.check}>
                    <input
                      type="checkbox"
                      checked={form.departamentos.includes(d.id)}
                      onChange={() => toggleDepartamento(d.id)}
                    />
                    {d.nombre_es}
                  </label>
                ))}
              </div>
            ) : (
              <p className={styles.hint}>Cargando departamentos…</p>
            )}
          </fieldset>
          <div className={styles.field}>
            <label className={styles.label} htmlFor="programa-orden">
              Orden
            </label>
            <input
              id="programa-orden"
              className={styles.input}
              type="number"
              min={0}
              value={form.orden}
              onChange={(e) => setForm({ ...form, orden: e.target.value })}
            />
          </div>
          <div className={styles.field}>
            <label className={styles.label} htmlFor="programa-estado">
              Estado
            </label>
            <select
              id="programa-estado"
              className={styles.select}
              value={form.estado}
              onChange={(e) => setForm({ ...form, estado: e.target.value })}
            >
              <option value="borrador">Borrador</option>
              <option value="publicado">Publicado</option>
            </select>
          </div>
          <div className={styles.actions}>
            <button className="button" type="submit" disabled={saving}>
              {saving ? 'Guardando…' : form.id === null ? 'Crear programa' : 'Guardar cambios'}
            </button>
            {form.id !== null && (
              <button className="button button--outline" type="button" onClick={() => setForm(EMPTY_FORM)} disabled={saving}>
                Cancelar edición
              </button>
            )}
          </div>
        </form>
      </section>
    </>
  );
}
