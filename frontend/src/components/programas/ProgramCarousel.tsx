import { useState, type CSSProperties } from 'react';
import { Link } from 'react-router';
import type { Programa } from '../../api/types';
import { pick } from '../../lib/i18n';
import styles from './ProgramCarousel.module.css';

interface ProgramCarouselProps {
  id: string;
  title: string;
  programas: readonly Programa[];
  direction: 'left' | 'right';
}

/** Segundos que tarda cada tarjeta en recorrer su ancho: lento para poder leerla. */
const SEGUNDOS_POR_TARJETA = 9;
/** Mínimo de tarjetas por vuelta para que la cinta no deje huecos en pantallas anchas. */
const MIN_TARJETAS = 6;

/**
 * Cinta continua de programas. La lista se repite para que el bucle no tenga
 * saltos; la copia es solo visual (aria-hidden + inert), así los lectores de
 * pantalla y el teclado recorren cada programa una vez.
 * WCAG 2.2.2: se detiene al pasar el ratón o el foco y con el botón Pausar;
 * con `prefers-reduced-motion` no se mueve y se desplaza a mano.
 */
export function ProgramCarousel({ id, title, programas, direction }: ProgramCarouselProps) {
  const [paused, setPaused] = useState(false);
  const repeticiones = Math.max(1, Math.ceil(MIN_TARJETAS / programas.length));
  const vuelta = Array.from({ length: repeticiones }, () => programas).flat();
  const duracion = vuelta.length * SEGUNDOS_POR_TARJETA;

  const tarjeta = (programa: Programa, key: string, copia: boolean) => (
    <li
      key={key}
      className={styles.item}
      data-copia={copia || undefined}
      aria-hidden={copia || undefined}
      inert={copia || undefined}
    >
      <Link
        to={`/programas/${encodeURIComponent(programa.slug)}`}
        className={styles.card}
        tabIndex={copia ? -1 : undefined}
      >
        <h3 className={styles.cardTitle}>{pick(programa, 'titulo')}</h3>
        {programa.descripcion_es && <p className={styles.cardText}>{programa.descripcion_es}</p>}
        <span className={styles.more}>Ver programa →</span>
      </Link>
    </li>
  );

  return (
    <section className={styles.carousel} aria-labelledby={id}>
      <div className={styles.head}>
        <h2 id={id} className={styles.title}>
          {title}
        </h2>
        <button
          type="button"
          className={styles.toggle}
          data-paused={paused || undefined}
          // Empieza por el texto visible (WCAG 2.5.3) y dice qué carrusel controla
          aria-label={`${paused ? 'Reanudar' : 'Pausar'} el carrusel de ${title.toLowerCase()}`}
          onClick={() => setPaused((p) => !p)}
        >
          {paused ? 'Reanudar' : 'Pausar'}
        </button>
      </div>
      <div className={styles.viewport} data-paused={paused || undefined}>
        <div
          className={`${styles.track} ${direction === 'right' ? styles.toRight : styles.toLeft}`}
          style={{ '--duracion': `${duracion}s` } as CSSProperties}
        >
          {/* Dos mitades idénticas: el desplazamiento del -50 % encaja sin salto.
              Solo la primera aparición de cada programa es accesible. */}
          {[0, 1].map((mitad) => (
            <ul key={mitad} className={styles.list}>
              {vuelta.map((p, i) => tarjeta(p, `${mitad}-${i}`, mitad === 1 || i >= programas.length))}
            </ul>
          ))}
        </div>
      </div>
    </section>
  );
}
