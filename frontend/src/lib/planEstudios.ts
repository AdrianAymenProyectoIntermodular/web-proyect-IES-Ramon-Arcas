import type { MateriaPlan } from '../api/types';

export interface GrupoPlan {
  grupo_es: string;
  grupo_en: string | null;
  tipo: MateriaPlan['tipo'];
  periodos: number;
  elegir: number | null;
  materias: MateriaPlan[];
}

export interface CursoPlan {
  curso: string;
  grupos: GrupoPlan[];
}

/** '1ESO' → '1.º ESO', '2BACH' → '2.º Bachillerato'; un valor desconocido se devuelve tal cual. */
export function etiquetaCurso(curso: string): string {
  const match = /^([1-4])(ESO|BACH)$/.exec(curso);
  if (!match) return curso;
  return `${match[1]}.º ${match[2] === 'ESO' ? 'ESO' : 'Bachillerato'}`;
}

/** Agrupa por curso y grupo conservando el orden de llegada. */
export function agruparPlan(materias: MateriaPlan[]): CursoPlan[] {
  const cursos: CursoPlan[] = [];
  for (const materia of materias) {
    let curso = cursos.find((c) => c.curso === materia.curso);
    if (!curso) {
      curso = { curso: materia.curso, grupos: [] };
      cursos.push(curso);
    }
    let grupo = curso.grupos.find((g) => g.grupo_es === materia.grupo_es);
    if (!grupo) {
      grupo = {
        grupo_es: materia.grupo_es,
        grupo_en: materia.grupo_en,
        tipo: materia.tipo,
        periodos: materia.grupo_periodos,
        elegir: materia.grupo_elegir,
        materias: [],
      };
      curso.grupos.push(grupo);
    }
    grupo.materias.push(materia);
  }
  return cursos;
}
