# Plan de estudios de ESO y Bachillerato (T0-8): plan de implementación

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** publicar en la web el plan de estudios oficial de ESO (1.º–4.º) y de las dos modalidades de Bachillerato del centro, con materias comunes, de modalidad u opción y optativas, y sustituir las optativas inventadas por las reales.

**Architecture:** una tabla nueva `materias_plan` (migración aditiva 003) que el seed rellena desde `DemoContent::planEstudios()`, la única fuente de los datos. Esa misma función alimenta el catálogo de optativas existente (`materias_optativas` / `ofertas_optativas`). Un endpoint público de solo lectura, `GET /ensenanzas/{slug}/materias`, y un componente `PlanEstudios` en la ficha de enseñanza.

**Tech Stack:** PHP 8.3 sin framework + MariaDB + PHPUnit · React + TypeScript + Vite + Vitest/Testing Library. Sin dependencias nuevas.

**Spec:** [T0-8](../specs/T0-8-plan-estudios-eso-bachillerato.md). Datos exactos en su §5–§6; esta spec manda sobre el plan.

**Responsable:** Adrián. **Rama:** `Adrian-plan-estudios`, creada desde `Adrian-datos-fp` (T0-4) cuando Adrián dé el visto bueno. **Sin commits ni push** salvo petición expresa de Adrián: cada tarea se cierra con la revisión del diff por el orquestador (Opus); implementan subagentes Sonnet.

## Global Constraints

- Ninguna dependencia nueva. Migraciones solo aditivas (`003_plan_estudios.sql`); no se toca `001` ni `002`.
- Toda ruta nueva va en `backend/openapi.yaml` (lo comprueba `OpenApiRoutesTest`).
- Datos solo de la spec §5–§6; ningún nombre, periodo ni texto inventado. Si algo no cuadra, se para y se pregunta.
- `orden` de `ensenanzas` consecutivo desde 1 (test existente).
- Frontend: textos en castellano; `pick()` para es/en; sin `dangerouslySetInnerHTML`.
- Verificación: `docker compose exec -T php vendor/bin/phpunit`, `docker compose exec -T php vendor/bin/phpunit --group integration --fail-on-skipped`, y en `frontend/`: `npm test`, `npm run lint`, `npm run typecheck`, `npm run build`.

## Review Focus

1. **Base de datos existente con datos antiguos:** tras `migrate.php` + `seed.php`, las seis optativas inventadas no se ven en `/ensenanzas/optativas` y no quedan ofertas huérfanas del curso 2. Lo cubre un test de integración en la Tarea 2.
2. **Seed ejecutado dos veces:** mismo número de filas en `materias_plan` y en ofertas. Comprobación SQL en la Tarea 1, paso 6.
3. **Ficha de FP sin regresión:** sigue mostrando «Módulos profesionales» y no «Plan de estudios». Test Vitest en la Tarea 3.
4. **Grupos de elección mal rotulados:** «elige N» solo aparece cuando `grupo_elegir` no es NULL; el grupo de optativas de Bachillerato muestra su regla en el rótulo. Test Vitest en la Tarea 3.
5. **Modalidad archivada o inexistente:** `/materias` da 404 y la portada de Bachillerato no la enlaza. Test de integración en la Tarea 2.

---

### Task 1: Migración, datos del plan y seed

**Files:**
- Create: `backend/database/migrations/003_plan_estudios.sql`
- Modify: `backend/database/seed/DemoContent.php`, `backend/bin/seed.php`, `backend/tests/Seed/DemoContentTest.php`

**Interfaces:**
- Produces:
  - Tabla `materias_plan` con las columnas de la spec RF-2.
  - `DemoContent::planEstudios(): list<array{ensenanza_slug:string, curso:string, grupos:list<array{tipo:string, grupo_es:string, grupo_en:string, periodos:int, elegir:int|null, materias:list<array{nombre_es:string, nombre_en:string, periodos:int}>}>}>`.
  - `DemoContent::materiasOptativas()` y `ofertasOptativas()` con la misma firma que hoy, pero derivadas de `planEstudios()` (spec RF-5).
  - `DemoContent::retirados()` gana la clave `materias_optativas` con `['robotica', 'astronomia', 'teatro', 'fotografia', 'ajedrez', 'cultura-cientifica']`.

- [ ] **Step 1: Tests que fallan** en `DemoContentTest.php` (spec §8, bloque Seed): `testPlanEstudiosSumaLosPeriodosOficiales` (30 en ESO, 31 en Bachillerato, por curso), `testGruposConEleccionCuadran`, `testPlanEstudiosCubreCursosYModalidades` (`eso` → `['1ESO','2ESO','3ESO','4ESO']`; cada modalidad → `['1BACH','2BACH']`; ninguna entrada para `bachillerato`), `testOptativasDerivadasDelPlan` (sin los seis slugs retirados; contiene `la-constitucion-espanola-y-la-union-europea` y `psicologia`; niveles solo `3ESO`, `4ESO`, `1BACH`, `2BACH`; no contiene «Otra materia de modalidad»). Ajustar `testEnsenanzasRespectSchemaAndOrder` si hace falta (los `orden` siguen siendo consecutivos) y comprobar en un test que existen los slugs `bachillerato-ciencias-tecnologia` y `bachillerato-humanidades-ciencias-sociales`.
- [ ] **Step 2: Ejecutar** `docker compose exec -T php vendor/bin/phpunit --filter DemoContentTest` → FAIL (métodos inexistentes).
- [ ] **Step 3: Migración 003** con la tabla de la spec RF-2 (InnoDB, utf8mb4_unicode_ci, FK en cascada, índice `(ensenanza_id, curso, orden)`).
- [ ] **Step 4: `DemoContent.php`.** `ensenanzas()` según la spec RF-1 y §6 (dos filas nuevas, `orden` 1–8, `duracion` de ESO y Bachillerato). `planEstudios()` transcribiendo §5.1–§5.4 con los nombres en inglés de §5.5. En Bachillerato, los grupos de comunes y optativas (§5.3) se repiten en las dos modalidades. Las funciones de optativas se derivan con `App\Support\Slug::from(nombre_es)`, con descripciones `null`.
- [ ] **Step 5: `seed.php`.** Tras los módulos: `DELETE FROM materias_plan WHERE ensenanza_id IN (…)` y la inserción aplanada, con `orden` incremental por enseñanza. Archivar `retirados()['materias_optativas']` con `$archivar`. `DELETE FROM ofertas_optativas WHERE curso_academico_id = 2` antes de insertar las ofertas. Las columnas de descripción admiten `null`.
- [ ] **Step 6: Verificar.**
  - `phpunit` completo en verde.
  - `docker compose exec -T php php bin/migrate.php` y luego dos veces `docker compose exec -T php php bin/seed.php`.
  - En SQL, `SELECT e.slug, m.curso, SUM(…)` agrupado por grupo: los totales son 30 o 31 por curso, y el número de filas no cambia entre la primera ejecución del seed y la segunda.

### Task 2: API pública `GET /api/v1/ensenanzas/{slug}/materias`

**Files:**
- Modify: `backend/src/Controllers/EnsenanzasController.php`, `backend/routes/api.php`, `backend/openapi.yaml`, `backend/tests/Integration/FlujosPublicosTest.php`

**Interfaces:**
- Consumes: tabla `materias_plan` (Tarea 1).
- Produces: `EnsenanzasController::publicMaterias(Request $request, array $params): Response` → `{"data": [{id, curso, tipo, grupo_es, grupo_en, grupo_periodos, grupo_elegir, nombre_es, nombre_en, periodos, orden}]}`, con los enteros como `int`.

- [ ] **Step 1: Tests de integración que fallan** (grupo `integration`):
  - `testMateriasDeEsoPublicas`: 200, al menos 40 filas, la primera con `curso === '1ESO'`, y existe una fila con `nombre_es === 'La Constitución Española y la Unión Europea'` y `tipo === 'optativa'`.
  - `testMateriasDeEnsenanzaInexistente404`: 404.
  - `testMateriasDeFpVacias`: `desarrollo-aplicaciones-web` → `data === []`.
  - `testOptativasInventadasNoSonPublicas`: `GET /api/v1/materias-optativas` no contiene `robotica` y sí `psicologia`.
- [ ] **Step 2: Ejecutar** `phpunit --group integration --filter Materias` → FAIL (404 de ruta).
- [ ] **Step 3: Implementar** `publicMaterias` con el mismo patrón que `publicModulos` (`PublishedScope`), la ruta en `api.php` junto a `/modulos` y la entrada en `openapi.yaml` con el esquema de respuesta.
- [ ] **Step 4: Verificar.** `phpunit` completo y `--group integration --fail-on-skipped` en verde, incluido `OpenApiRoutesTest`.

### Task 3: Ficha de enseñanza con «Plan de estudios» y modalidades

**Files:**
- Create: `frontend/src/pages/ensenanzas/PlanEstudios.tsx`, `frontend/src/lib/planEstudios.ts`
- Modify: `frontend/src/api/types.ts`, `frontend/src/api/endpoints.ts`, `frontend/src/pages/ensenanzas/EnsenanzaPage.tsx`, `frontend/src/styles/catalog.module.css` (solo si hace falta), `frontend/src/pages/modules.test.tsx`, `frontend/src/pages/a11y.test.tsx`

**Interfaces:**
- Consumes: `GET /ensenanzas/{slug}/materias` (Tarea 2); `getEnsenanzas('bachillerato', 50, signal)` (existente).
- Produces:
  - `interface MateriaPlan` (campos de la Tarea 2) y `getMaterias(slug: string, signal?: AbortSignal): Promise<MateriaPlan[]>`.
  - `etiquetaCurso(curso: string): string` (`'1ESO'` → `'1.º ESO'`, `'2BACH'` → `'2.º Bachillerato'`; un valor desconocido se devuelve tal cual).
  - `agruparPlan(materias: MateriaPlan[]): {curso: string; grupos: {grupo_es: string; grupo_en: string | null; tipo: MateriaPlan['tipo']; periodos: number; elegir: number | null; materias: MateriaPlan[]}[]}[]`, que conserva el orden de llegada.

- [ ] **Step 1: Tests Vitest que fallan** en `modules.test.tsx`, con `mockApi` de `/api/v1/ensenanzas/eso`, `/materias`, `/modulos` y `/documentos`:
  - `muestra el plan de estudios de la ESO por cursos`: h2 «Plan de estudios»; h3 «1.º ESO» y «4.º ESO»; h4 «Tres materias a elegir»; el texto «elige 3»; «9 periodos semanales»; una materia con «3 periodos».
  - `la portada de Bachillerato enlaza a sus modalidades`: enlaces «Bachillerato de Ciencias y Tecnología» → `/ensenanzas/bachillerato-ciencias-tecnologia` y «Bachillerato de Humanidades y Ciencias Sociales».
  - `una ficha de FP no muestra plan de estudios`: «Módulos profesionales» presente y «Plan de estudios» ausente.
  - `el grupo de optativas sin elección fija no muestra «elige»`.
  - En `a11y.test.tsx`, la ficha de ESO con materias sin violaciones de axe.
- [ ] **Step 2: Ejecutar** `npm test -- modules` → FAIL.
- [ ] **Step 3: Implementar** los tipos, el endpoint, `lib/planEstudios.ts`, `PlanEstudios.tsx` (h2/h3/h4, listas `ul`, periodos como texto) y la integración en `EnsenanzaPage`. Las materias se piden en el mismo `Promise.all` y la sección se muestra solo si hay materias. Si `ensenanza.slug === 'bachillerato'`, se añade la sección «Modalidades en el centro» con las enseñanzas de tipo `bachillerato` distintas de ella.
- [ ] **Step 4: Verificar.** `npm test`, `npm run lint`, `npm run typecheck` y `npm run build` en verde.

### Task 4: Documentación, seguimiento y cierre

**Files:**
- Modify: `docs/memoria-modulos.md` (nueva §9.3 «ESO y Bachillerato del centro» con las fuentes E1, E2, B1 y C1 y el alcance de §9 de la spec; fila de la tabla de rutas de la línea 11 con `/materias`), `docs/modelo-datos.md` (tabla `materias_plan`), `docs/seguimiento.md` (tarea T0-8 y registro), `docs/specs/T0-8-plan-estudios-eso-bachillerato.md` (estado), `../SEGUIMIENTO.md` (tablero maestro, fuera del repo)

- [ ] **Step 1: Docs.**
- [ ] **Step 2: Verificación completa** (Global Constraints) y `migrate.php` + `seed.php` sobre la BD de desarrollo.
- [ ] **Step 3: Comprobación en el navegador** (`http://localhost:5173`): `/ensenanzas/eso`, `/ensenanzas/bachillerato` y sus dos modalidades, `/ensenanzas/optativas` (sin optativas inventadas) y una ficha de FP. Captura de la ficha de ESO en `docs/capturas/` si Adrián lo quiere para el README.
- [ ] **Step 4: Revisión final de la rama** por un revisor Opus y registro en el seguimiento de los comandos y sus resultados. T0-8 → `COMPLETADA`.

---

## Orden global de ejecución (plan completo de aquí a la entrega del 22-12-2026)

| # | Repo | Plan · tarea | Qué | Depende de |
|---|---|---|---|---|
| 0 | web | — | Commit de T0-4 (`Adrian-datos-fp`), si Adrián lo pide, y creación de `Adrian-plan-estudios` | Visto bueno |
| 1 | web | este plan · Tarea 1 | Migración 003, `planEstudios()`, seed y tests | 0 |
| 2 | web | este plan · Tarea 2 | API `/materias` + contrato + integración | 1 |
| 3 | web | este plan · Tarea 3 | Ficha con plan de estudios y modalidades | 2 |
| 4 | web | este plan · Tarea 4 | Docs, verificación, navegador y revisión | 3 |
| 5 | intranet | [2026-12-17-fase4-push-rate-limit](../../../intranet-docente-IES-Ramon-Arcas/docs/plans/2026-12-17-fase4-push-rate-limit.md) · T1 | M-3: rate limit en login y subidas | specs M-3 aprobada; puede ir en paralelo con 1–4 (otro repositorio) |
| 6 | intranet | ídem · T2–T5 | I4-03: service worker, push en Perfil, bandeja y contador | spec F4-01 aprobada |
| 7 | intranet | ídem · T6 | Docs, verificación, comprobación manual y revisión | 5, 6 |

Fuera de este plan, y pendiente de terceros: integración del push con I4-01 (Aymen), I4-04/I4-05 (tras T0-7), I3-14b y las etiquetas `Entrega3` y `Entrega4`. Sin código: T0-7, M-16 y T0-2.
