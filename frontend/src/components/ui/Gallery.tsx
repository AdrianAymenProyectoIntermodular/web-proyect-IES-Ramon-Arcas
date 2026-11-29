import type { Foto } from '../../lib/images';
import { Figure } from './Figure';
import styles from './Figure.module.css';

/** Rejilla de fotografías con su pie; en móvil pasa a una columna. */
export function Gallery({ title, fotos }: { title: string; fotos: readonly Foto[] }) {
  const id = `galeria-${title.toLowerCase().replace(/[^a-z0-9]+/g, '-')}`;
  return (
    <section aria-labelledby={id} className={styles.gallery}>
      <h2 id={id}>{title}</h2>
      <div className={styles.galleryGrid}>
        {fotos.map((foto) => (
          <Figure key={foto.src} {...foto} />
        ))}
      </div>
    </section>
  );
}
