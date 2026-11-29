import styles from './Figure.module.css';

export interface FigureCredit {
  author: string;
  license: string;
  licenseUrl: string;
  sourceUrl: string;
}

interface FigureProps {
  src: string;
  alt: string;
  width: number;
  height: number;
  caption: string;
  /** Atribución obligatoria para imágenes con licencia libre (p. ej. CC BY-SA). */
  credit?: FigureCredit;
  priority?: boolean;
}

/** Imagen con pie y atribución; dimensiones explícitas para no desplazar el contenido al cargar. */
export function Figure({ src, alt, width, height, caption, credit, priority = false }: FigureProps) {
  return (
    <figure className={styles.figure}>
      <img
        className={styles.image}
        src={src}
        alt={alt}
        width={width}
        height={height}
        loading={priority ? 'eager' : 'lazy'}
        decoding="async"
      />
      <figcaption className={styles.caption}>
        {caption}
        {credit && (
          <span className={styles.credit}>
            {' '}
            Foto: <a href={credit.sourceUrl}>{credit.author}</a> (
            <a href={credit.licenseUrl} rel="license">
              {credit.license}
            </a>
            ).
          </span>
        )}
      </figcaption>
    </figure>
  );
}
