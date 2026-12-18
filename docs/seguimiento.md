# Seguimiento del desarrollo — Web pública

Fuente de verdad del **estado de cada tarea** de este repositorio. Las fases y su contenido siguen en [AGENTS.md](../AGENTS.md#fases-del-proyecto-punto-actual-y-qué-falta) y [fases.md](fases.md); aquí se lleva el detalle de las tareas. Origen: plan aprobado el 16-12-2026 por Adrián y Aymen (copia local fuera del repo: `proyects/PLAN-analisis-y-reparto-2026-12-16.md`).

- **Estados:** `PENDIENTE` · `EN CURSO` · `COMPLETADA` (implementada, probada y verificada) · `BLOQUEADA` (con motivo).
- **Responsables:** Adrián (`adrirosel`) · Aymen. La IA trabaja por defecto en tareas de Adrián y no asume las de Aymen.
- **Specs SDD:** `docs/specs/<ID>-<nombre>.md`.
- **Cómo actualizar:** cambiar el estado en la tabla y añadir una línea al «Registro de sesiones» con las pruebas y su resultado. Si el código contradice este documento, manda el código.

**Última actualización:** 18-12-2026 · T0-5 en `main` (PR #2) · T0-4 y T0-8 en `main` (PR #3, mergeado el 18-12-2026) · próxima entrega comunicada: **22-12-2026**, entrega intermedia, no la final (contenido a confirmar).

## Fases

| Fase | Estado | Notas |
|---|---|---|
| 1 — Cimientos | COMPLETADA | tag `Entrega1` |
| 2 — Núcleo funcional | EN CURSO | Contenido de la memoria §6–§7 completo y etiquetado `Entrega2`; faltan los requisitos formales y defectos T0-3…T0-6 |
| 3 | BLOQUEADA | Alcance sin definir: decisión en T0-7. Propuesta provisional: W3-* |
| 4 | BLOQUEADA | Alcance sin definir: decisión en T0-7. Propuesta provisional: W4-* |

## Tablero de tareas

### Cierre de la Fase 2

| ID | Tarea | Resp. | Estado | Depende de | h | Spec |
|---|---|---|---|---|---|---|
| T0-3 | Memoria de módulo: IPE, antes FOL (riesgos ergonómicos), uso de la IA, entornos de despliegue (sin CD) | Aymen | COMPLETADA | — | 5 | — |
| T0-4 | Verificar oferta, modalidad, cursos y horas de la FP; corregir seed y memoria | Adrián | COMPLETADA | — | 4 | [T0-4](specs/T0-4-datos-fp.md) |
| T0-5 | IP de cliente fiable para el rate limit (`TRUSTED_PROXIES`) | Adrián | COMPLETADA | — | 3 | [T0-5](specs/T0-5-ip-cliente-rate-limit.md) |
| T0-6 | Panel del buzón (`/admin/contactos`) | Aymen | COMPLETADA | — | 6 | — |
| T0-8 | Plan de estudios de ESO (1.º–4.º) y de las modalidades de Bachillerato del centro; optativas reales | Adrián | COMPLETADA | T0-4 | 8 | [T0-8](specs/T0-8-plan-estudios-eso-bachillerato.md) · plan [2026-12-17](plans/2026-12-17-plan-estudios-eso-bachillerato.md) |
| T0-7 | Comprobar el Anexo + fijar alcance de Fases 3–4 + preguntas al profesorado (conjunta, compartida con la intranet) | Ambos | PENDIENTE | — | 2+2 | — |

### Fases 3–4 (propuesta provisional, pendiente de aprobar en T0-7)

| ID | Tarea | Resp. | Estado | h |
|---|---|---|---|---|
| W3-01 | Panel: eventos y avisos | Aymen | BLOQUEADA (T0-7) | 8 |
| W3-02 | Panel: páginas por bloques Markdown | Aymen | BLOQUEADA (T0-7) | 8 |
| W3-03 | Panel: personas, órganos y departamentos | Adrián | BLOQUEADA (T0-7) | 8 |
| W3-04 | Panel: usuarios y configuración | Adrián | BLOQUEADA (T0-7) | 6 |
| W3-05 | Auditoría de acciones del panel | Aymen | BLOQUEADA (T0-7) | 8 |
| W4-01 | Despliegue de producción | Adrián | BLOQUEADA (T0-7) | 6 |
| W4-02 | Documentación final | Ambos | BLOQUEADA (T0-7) | 3+3 |

### Mejoras recomendadas antes de entregar (opcionales)

| ID | Mejora | Resp. | Estado | h |
|---|---|---|---|---|
| M-1 | Abrir sesión solo cuando haga falta (sin cookie para visitantes anónimos) | Adrián | PENDIENTE | 2 |
| M-2 | Cabeceras de seguridad en Nginx (CSP, Referrer-Policy, HSTS en producción) | Adrián | PENDIENTE | 2 |

## Criterios de aceptación de las tareas sin spec

- **T0-3:** `docs/memoria-modulos.md` §9.1 cubre FOL con riesgos ergonómicos, uso de la IA y entornos (desarrollo, pruebas en CI, producción; sin CD); sigue en ≤ 15 páginas; tabla de `AGENTS.md` actualizada.
- **T0-4:** cada dato de FP del seed contrastado con educarm/BORM o marcado como no verificable; tests del seed en verde.
- **T0-6:** listado paginado con filtros por tipo y estado, detalle y cambio de estado; visible para `admin` y `secretaria`, oculto para `editor`; tests Vitest por rol.
- **T0-7:** decisiones apuntadas en `AGENTS.md` y `docs/fases.md`; estados de W3/W4 actualizados.

## Registro de sesiones

| Fecha | Quién | Qué se hizo | Pruebas | Resultado |
|---|---|---|---|---|
| 16-12-2026 | Adrián + IA | Plan aprobado; creado este seguimiento; spec T0-5 | — | — |
| 16-12-2026 | Adrián + IA (Sonnet implementa, Opus revisa) | T0-5: `Request::clientIp` + `Config::trustedProxies`, docs de `TRUSTED_PROXIES`; tests `Tests\Http\RequestClientIpTest` (11 casos de la spec §4) y `Tests\Integration\RateLimitTest` (6.º POST con X-Forwarded-For falso → 429). El test de integración usa curl directo porque `HttpClient` no admite cabeceras propias | `docker compose exec php vendor/bin/phpunit` · `--group integration --fail-on-skipped` | OK (81 tests, 1993 assertions) · OK (15 tests, 67 assertions). En CI, `RateLimitTest::tearDown` fallaba sin stack; corregido en `56c6dcd` (sin stack: 81 OK, 15 saltados) |
| 17-12-2026 | Adrián + IA (Opus investiga y revisa; Sonnet implementa) | **T0-4 completada:** oferta contrastada con el portal de FP de la Región de Murcia (curso 26/27: los 4 ciclos, presenciales) y planes de la nueva FP (LO 3/2022): BORM 25-09-2026 (AyF, DAW), Resolución BORM 23-07-2024 y fichas del portal (GEA, Grado Básico). `DemoContent::ensenanzas()/modulos()` con módulos, curso (por orden) y horas oficiales; sin FCT/FOL/EIE; «FP Básica» → «Grado Básico». Memoria §9.2 con tablas, fuentes y lo no verificable. Spec [T0-4](specs/T0-4-datos-fp.md). Comparación automática seed↔spec: 61/61 módulos idénticos. Queda la captura `docs/capturas/ensenanzas-fp-basica.png` con el título antiguo | `docker compose exec -T php vendor/bin/phpunit` · `php bin/seed.php` · consulta SQL de módulos y horas por ciclo | OK (84 tests, 2166 assertions) · seed OK · DAW 16/2000 h, AyF 18/2000 h, GEA 17/2000 h, Grado Básico 10/1940 h (+60 h tutoría) |
| 17-12-2026 | Adrián + IA (Opus orquesta y revisa; Sonnet implementa) | **T0-8 completada:** plan de estudios oficial de ESO (1.º–4.º) y de Bachillerato (Ciencias y Tecnología; Humanidades y Ciencias Sociales). Migración 003 `materias_plan`, `DemoContent::planEstudios()` como única fuente, `GET /ensenanzas/{slug}/materias`, componente `PlanEstudios` y enlaces de modalidades en la portada de Bachillerato. Optativas reales derivadas del plan; las seis inventadas archivadas. Grupo de 1 periodo en singular. Memoria §9.3, modelo de datos y spec actualizados | `php bin/migrate.php` · `php bin/seed.php` · `vendor/bin/phpunit` · `phpunit --group integration --fail-on-skipped` · `npm test` · `npm run lint` · `npm run typecheck` · `npm run build` | migrate OK (003 ya aplicada) · seed OK · 95 tests, 3414 assertions · integración 19 tests, 80 assertions · Vitest 288 passed · lint, typecheck y build sin errores |
| 18-12-2026 | Adrián + IA | Revisión de estado contra Git: PR #3 (`Adrian-plan-estudios`: T0-4 + T0-8) mergeado en `main` (`12cf508`). Comprobado en el código que T0-3 (sin FOL-ergonomía ni uso de la IA en `memoria-modulos.md`) y T0-6 (sin `/admin/contactos`) siguen pendientes. Aclarado que el 22-12 es entrega intermedia | `git log origin/main` · `gh pr list` | Seguimiento al día; sin cambios de código |
| 18-12-2026 | Aymen + IA (Opus) | **T0-3 completada:** `docs/memoria-modulos.md` §9.1 con IPE en lugar de FOL (Adrián, segundo mensaje del reparto) y tres apartados nuevos: §9.1.1 prevención de riesgos ergonómicos (RD 488/1997: postura, vista, iluminación, pausas y fatiga mental), §9.1.2 uso de la IA (herramientas, para qué y cómo se revisa lo generado, coherente con el 5.1 de la memoria) y §9.1.3 entornos de desarrollo, pruebas (CI con sus tres trabajos) y producción, diciendo explícitamente que no hay CD. Tabla del procedimiento global de `AGENTS.md` al día. Sin cambios de código | Revisión del texto contra la CI (`.github/workflows/ci.yml`) y las notas de producción del README · recuento de palabras | OK · 4.464 palabras (antes 3.603), dentro del límite de 15 páginas |
| 18-12-2026 | Aymen + IA (Opus) | **T0-6 completada:** pantalla del panel `/admin/contactos` (sección «Buzón», visible para `admin` y `secretaria`, oculta para `editor`, igual que `Rbac` `contactos`): filtros por tipo y estado, paginación de 20 en 20, detalle del mensaje y cambio de estado con CSRF; la API no cambia. Etiquetas de tipo compartidas con el formulario público (`CONTACTO_TIPO_LABELS`). Tests Vitest por rol, filtros, cambio de estado, errores 403/500, paginación y axe-core; se actualiza la matriz de secciones de `adminFase2.test.tsx`. Memoria de módulos §2 al día | `npm test` · `npm run lint` · `npm run typecheck` · `npm run build` · `docker compose exec php vendor/bin/phpunit` · navegador en `localhost:8088/admin/contactos` con un mensaje de prueba | 298 passed · sin errores · sin errores · OK · OK (95 tests, 3549 assertions) · OK |
