import type { MateriaPlan } from '../../api/types';
import { pick } from '../../lib/i18n';
import { agruparPlan, etiquetaCurso } from '../../lib/planEstudios';
import styles from '../../styles/catalog.module.css';

const periodos = (n: number) => `${n} ${n === 1 ? 'periodo' : 'periodos'}`;

export function PlanEstudios({ materias }: { materias: MateriaPlan[] }) {
  const cursos = agruparPlan(materias);
  return (
    <section aria-labelledby="plan-estudios">
      <h2 id="plan-estudios" className={styles.groupTitle}>
        Plan de estudios
      </h2>
      {cursos.map((curso) => (
        <section key={curso.curso} aria-labelledby={`plan-${curso.curso}`} className={styles.group}>
          <h3 id={`plan-${curso.curso}`}>{etiquetaCurso(curso.curso)}</h3>
          {curso.grupos.map((grupo) => (
            <div key={grupo.grupo_es}>
              <h4>{pick({ grupo_es: grupo.grupo_es, grupo_en: grupo.grupo_en }, 'grupo')}</h4>
              <p className={styles.meta}>
                {grupo.elegir !== null && <span>elige {grupo.elegir}</span>}
                {grupo.elegir !== null && ' · '}
                <span>{grupo.periodos} {grupo.periodos === 1 ? 'periodo semanal' : 'periodos semanales'}</span>
              </p>
              <ul className={styles.list}>
                {grupo.materias.map((materia) => (
                  <li key={materia.id} className={styles.listItem}>
                    <span>{pick(materia, 'nombre')}</span>
                    {materia.periodos !== null && (
                      <span className={styles.meta}>{periodos(materia.periodos)}</span>
                    )}
                  </li>
                ))}
              </ul>
            </div>
          ))}
        </section>
      ))}
    </section>
  );
}
