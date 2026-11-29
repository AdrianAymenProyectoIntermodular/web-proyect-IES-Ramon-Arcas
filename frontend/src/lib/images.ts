import type { FigureCredit } from '../components/ui/Figure';

/**
 * Fotografías del centro usadas en la web. Solo instalaciones, sin personas, y
 * solo con licencia libre o con permiso expreso (registro en public/img/CREDITOS.md).
 */
export const FOTO_FACHADA_FISAC_2012 = {
  src: '/img/historia-fachada-fisac-2012.jpg',
  width: 1280,
  height: 850,
  alt: 'Fachada de ladrillo del antiguo edificio de Miguel Fisac, apuntalada y con las ventanas tapiadas tras el terremoto de 2011.',
  caption: 'Fachada del antiguo edificio de Fisac en abril de 2012, tras el terremoto y antes de su demolición.',
  credit: {
    author: 'Raqui93 / Wikimedia Commons',
    license: 'CC BY-SA 3.0',
    licenseUrl: 'https://creativecommons.org/licenses/by-sa/3.0/deed.es',
    sourceUrl: 'https://commons.wikimedia.org/wiki/File:IES_Ram%C3%B3n_Arcas.JPG',
  } satisfies FigureCredit,
} as const;
