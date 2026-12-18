import type { AdminRole } from './api/admin';

export interface AdminSection {
  to: string;
  label: string;
  roles: readonly AdminRole[];
}

/**
 * Secciones del panel y roles que las ven. Copia de `App\Auth\Rbac` solo para
 * no enseñar enlaces que darían 403: la autorización real está en el servidor.
 */
export const ADMIN_SECTIONS: readonly AdminSection[] = [
  { to: '/admin/noticias', label: 'Noticias', roles: ['admin', 'editor'] },
  { to: '/admin/programas', label: 'Programas', roles: ['admin', 'editor'] },
  { to: '/admin/documentos', label: 'Documentos', roles: ['admin', 'editor', 'secretaria'] },
  { to: '/admin/solicitudes', label: 'Solicitudes', roles: ['admin', 'secretaria'] },
  { to: '/admin/contactos', label: 'Buzón', roles: ['admin', 'secretaria'] },
];

export const sectionsFor = (rol: AdminRole): AdminSection[] => ADMIN_SECTIONS.filter((s) => s.roles.includes(rol));

/** Primera sección accesible: destino tras el login. */
export const adminHome = (rol: AdminRole): string => sectionsFor(rol)[0]?.to ?? '/admin/login';
