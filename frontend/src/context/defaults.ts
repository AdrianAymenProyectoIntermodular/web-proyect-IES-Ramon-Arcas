import type { Configuracion } from '../api/types';
import { FOTO_PORTADA_FACHADA } from '../lib/images';

/** Valores mostrados mientras carga o si la API no responde: la web nunca queda sin cabecera ni pie. */
export const DEFAULT_CONFIG: Configuracion = {
  nombre_centro: 'IES Ramón Arcas Meca',
  localizacion: 'Lorca, Murcia',
  portada_imagen: FOTO_PORTADA_FACHADA.src,
  portada_imagen_alt: FOTO_PORTADA_FACHADA.alt,
};
