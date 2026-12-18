import { apiDelete, apiGet, apiPatch, apiPost, apiPut, apiUpload } from '../../api/client';
import type { ContactoTipo, Paginated } from '../../api/types';

export type AdminRole = 'admin' | 'editor' | 'secretaria';

export interface AdminUser {
  id: number;
  email: string;
  nombre: string;
  rol: AdminRole;
}

export interface AdminSession {
  user: AdminUser;
  csrf_token: string;
}

export interface AdminNoticia {
  id: number;
  slug: string;
  titulo_es: string;
  titulo_en: string | null;
  resumen_es: string | null;
  cuerpo_es: string;
  categoria: string | null;
  estado: string;
  publicado_en: string | null;
  destacado: number | boolean;
}

export interface AdminDocumento {
  id: number;
  titulo_es: string;
  titulo_en: string | null;
  descripcion_es: string | null;
  categoria_id: number;
  archivo_id: number;
  estado: string;
  publicado_en: string | null;
}

export interface AdminCategoriaDocumento {
  id: number;
  slug: string;
  nombre_es: string;
  nombre_en: string | null;
  orden: number;
}

const csrf = (token: string) => ({ 'X-CSRF-Token': token });

export const getAdminCsrf = () => apiGet<{ csrf_token: string }>('/admin/csrf');

export const adminLogin = (email: string, password: string, token: string) =>
  apiPost<AdminSession>('/admin/login', { email, password }, { headers: csrf(token) });

export const adminLogout = (token: string) => apiPost<void>('/admin/logout', {}, { headers: csrf(token) });

export const getAdminMe = (signal?: AbortSignal) => apiGet<AdminSession>('/admin/me', undefined, signal);

// --- Noticias ---

export const listAdminNoticias = (signal?: AbortSignal) =>
  apiGet<Paginated<AdminNoticia>>(
    '/admin/noticias',
    { limit: 50, sort: 'id', direction: 'desc' },
    signal,
  );

export interface NoticiaInput {
  slug: string;
  titulo_es: string;
  resumen_es: string | null;
  cuerpo_es: string;
  categoria: string | null;
  estado: string;
  publicado_en: string | null;
}

export const createAdminNoticia = (input: NoticiaInput, token: string) =>
  apiPost<{ id: number }>('/admin/noticias', input, { headers: csrf(token) });

export const patchAdminNoticia = (id: number, input: Partial<NoticiaInput>, token: string) =>
  apiPatch<{ ok: true }>(`/admin/noticias/${id}`, input, { headers: csrf(token) });

export const archiveAdminNoticia = (id: number, token: string) =>
  apiDelete<void>(`/admin/noticias/${id}`, { headers: csrf(token) });

// --- Documentos ---

export const listAdminDocumentos = (signal?: AbortSignal) =>
  apiGet<Paginated<AdminDocumento>>(
    '/admin/documentos',
    { limit: 50, sort: 'id', direction: 'desc' },
    signal,
  );

export const listAdminCategoriasDocumentos = (signal?: AbortSignal) =>
  apiGet<{ data: AdminCategoriaDocumento[] }>('/admin/categorias-documentos', undefined, signal);

export interface DocumentoInput {
  titulo_es: string;
  descripcion_es: string | null;
  categoria_id: number;
  archivo_id?: number;
  estado: string;
  publicado_en: string | null;
}

export const createAdminDocumento = (input: DocumentoInput, token: string) =>
  apiPost<{ id: number }>('/admin/documentos', input, { headers: csrf(token) });

export const patchAdminDocumento = (id: number, input: Partial<DocumentoInput>, token: string) =>
  apiPatch<{ ok: true }>(`/admin/documentos/${id}`, input, { headers: csrf(token) });

export const archiveAdminDocumento = (id: number, token: string) =>
  apiDelete<void>(`/admin/documentos/${id}`, { headers: csrf(token) });

/** Sube el archivo y devuelve su id para asociarlo a un documento. */
export const uploadAdminArchivo = (file: File, token: string) => {
  const form = new FormData();
  form.append('file', file);
  return apiUpload<{ id: number; ruta: string; url: string }>('/admin/archivos', form, {
    headers: csrf(token),
  });
};

// --- Programas ---

export interface AdminPrograma {
  id: number;
  slug: string;
  categoria: string;
  titulo_es: string;
  titulo_en: string | null;
  descripcion_es: string | null;
  documento_ref_id: number | null;
  estado: string;
  publicado_en: string | null;
  orden: number;
}

export interface ProgramaInput {
  slug: string;
  categoria: string;
  titulo_es: string;
  descripcion_es: string | null;
  documento_ref_id: number | null;
  estado: string;
  publicado_en: string | null;
  orden: number;
}

export const listAdminProgramas = (signal?: AbortSignal) =>
  apiGet<Paginated<AdminPrograma>>('/admin/programas', { limit: 100, sort: 'orden', direction: 'asc' }, signal);

export const createAdminPrograma = (input: ProgramaInput, token: string) =>
  apiPost<{ id: number }>('/admin/programas', input, { headers: csrf(token) });

export const patchAdminPrograma = (id: number, input: Partial<ProgramaInput>, token: string) =>
  apiPatch<{ ok: true }>(`/admin/programas/${id}`, input, { headers: csrf(token) });

export const archiveAdminPrograma = (id: number, token: string) =>
  apiDelete<void>(`/admin/programas/${id}`, { headers: csrf(token) });

export const getAdminProgramaDepartamentos = (id: number, signal?: AbortSignal) =>
  apiGet<{ data: number[] }>(`/admin/programas/${id}/departamentos`, undefined, signal);

/** Sustituye la relación N:M programa ↔ departamentos. */
export const putAdminProgramaDepartamentos = (id: number, departamentoIds: number[], token: string) =>
  apiPut<{ ok: true }>(`/admin/programas/${id}/departamentos`, { departamento_ids: departamentoIds }, { headers: csrf(token) });

// --- Solicitudes de secretaría ---

export type SolicitudEstado = 'pendiente' | 'en_curso' | 'finalizado';

export interface AdminSolicitud {
  id: number;
  tipo: string;
  nombre: string;
  email: string;
  telefono: string | null;
  fecha_preferida: string | null;
  franja: string | null;
  mensaje: string;
  estado: SolicitudEstado;
  notas_internas: string | null;
  created_at: string;
}

export const listAdminSolicitudes = (estado: SolicitudEstado | '', signal?: AbortSignal) =>
  apiGet<Paginated<AdminSolicitud>>(
    '/admin/solicitudes-secretaria',
    { limit: 100, sort: 'created_at', direction: 'desc', estado: estado || undefined },
    signal,
  );

export const patchAdminSolicitud = (
  id: number,
  input: { estado?: SolicitudEstado; notas_internas?: string | null },
  token: string,
) => apiPatch<{ ok: true }>(`/admin/solicitudes-secretaria/${id}`, input, { headers: csrf(token) });

// --- Buzón de contacto (consultas, sugerencias, quejas y El rincón de pensar) ---

export type ContactoEstado = SolicitudEstado;

export interface AdminContacto {
  id: number;
  nombre: string;
  email: string;
  tipo: ContactoTipo;
  mensaje: string;
  estado: ContactoEstado;
  created_at: string;
}

export const BUZON_POR_PAGINA = 20;

export const listAdminContactos = (
  filtros: { estado: ContactoEstado | ''; tipo: ContactoTipo | ''; page: number },
  signal?: AbortSignal,
) =>
  apiGet<Paginated<AdminContacto>>(
    '/admin/contactos',
    { estado: filtros.estado || undefined, tipo: filtros.tipo || undefined, page: filtros.page, limit: BUZON_POR_PAGINA },
    signal,
  );

/** La API solo permite cambiar el estado (ContactoEstadoPatch). */
export const patchAdminContacto = (id: number, estado: ContactoEstado, token: string) =>
  apiPatch<{ ok: true }>(`/admin/contactos/${id}`, { estado }, { headers: csrf(token) });
