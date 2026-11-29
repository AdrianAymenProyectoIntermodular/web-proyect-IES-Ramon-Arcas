import type { FigureCredit } from '../components/ui/Figure';

/**
 * Fotografías del centro usadas en la web. Solo instalaciones, sin personas
 * (las fotos se recortan si aparece alguien) y sin metadatos; solo con licencia
 * libre o aportadas por el equipo del proyecto. Registro en public/img/CREDITOS.md.
 */
export interface Foto {
  src: string;
  width: number;
  height: number;
  alt: string;
  caption: string;
  credit?: FigureCredit;
}

/** PROVISIONAL: imagen de internet de autoría desconocida; sustituir por una foto propia (ver CREDITOS.md). */
export const FOTO_PORTADA_FACHADA = {
  src: '/img/portada-fachada.jpg',
  alt: 'Fachada de ladrillo rojo del edificio actual del IES Ramón Arcas Meca en la avenida Juan Carlos I, con el relieve escultórico conservado del edificio de Fisac.',
} as const;

export const FOTO_FACHADA_FISAC_2012: Foto = {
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
  },
};

export const FOTO_PLACA_FISAC: Foto = {
  src: '/img/historia-placa-fisac.jpg',
  width: 960,
  height: 1280,
  alt: 'Placa metálica sobre ladrillo con un grabado del antiguo edificio de Fisac y la dedicatoria «A Miguel Fisac, arquitecto, con el deseo, inalcanzable, de recomponer el espejo roto de su obra y de nuestra memoria».',
  caption: 'Placa del XXV aniversario (mayo de 2015) en la fachada del edificio actual, en memoria del edificio de Miguel Fisac.',
};

export const FOTOS_INSTALACIONES: readonly Foto[] = [
  {
    src: '/img/instalaciones-atrio.jpg',
    width: 960,
    height: 1280,
    alt: 'Atrio interior con pasarelas metálicas en dos plantas bajo una gran cubierta de estructura de acero.',
    caption: 'Atrio central con las pasarelas que comunican las aulas.',
  },
  {
    src: '/img/instalaciones-patio.jpg',
    width: 960,
    height: 1280,
    alt: 'Patio enlosado con árboles, bancos y aparcabicis visto desde un porche del edificio.',
    caption: 'Patio con zona arbolada y bancos.',
  },
  {
    src: '/img/instalaciones-pistas.jpg',
    width: 1280,
    height: 845,
    alt: 'Pista polideportiva con canastas y porterías vista desde la escalera exterior.',
    caption: 'Pistas deportivas desde la escalera exterior.',
  },
];
