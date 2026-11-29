import { getProgramas } from '../../api/endpoints';
import { ProgramCarousel } from '../../components/programas/ProgramCarousel';
import { AsyncState, EmptyState } from '../../components/ui/AsyncState';
import { PageHeader } from '../../components/ui/PageHeader';
import { useApi } from '../../hooks/useApi';
import { PROGRAMA_CATEGORIAS } from '../../lib/labels';
import styles from '../../styles/catalog.module.css';

/** Hub de programas: un carrusel por categoría, alternando el sentido (izquierda, derecha, izquierda…). */
export function ProgramasPage() {
  const state = useApi((signal) => getProgramas(50, signal), []);

  return (
    <>
      <PageHeader title="Programas" eyebrow="Centro">
        <p className={styles.lead}>
          Proyectos educativos, planes de centro y actividades que dan forma a la vida del instituto.
        </p>
      </PageHeader>
      <section className="section">
        <div className="container">
          <AsyncState state={state} loadingLabel="Cargando programas…">
            {(result) => {
              if (result.data.length === 0) {
                return <EmptyState message="Todavía no hay programas publicados." />;
              }
              const grupos = PROGRAMA_CATEGORIAS.map((categoria) => ({
                ...categoria,
                programas: result.data.filter((p) => p.categoria === categoria.value),
              })).filter((grupo) => grupo.programas.length > 0);

              return grupos.map((grupo, i) => (
                <ProgramCarousel
                  key={grupo.value}
                  id={`programas-${grupo.value}`}
                  title={grupo.label}
                  programas={grupo.programas}
                  direction={i % 2 === 0 ? 'left' : 'right'}
                />
              ));
            }}
          </AsyncState>
        </div>
      </section>
    </>
  );
}
