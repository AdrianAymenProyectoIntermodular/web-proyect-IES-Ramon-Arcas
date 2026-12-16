# Seguimiento del desarrollo — Web pública

Fuente de verdad del **estado de cada tarea** de este repositorio. Las fases y su contenido siguen en [AGENTS.md](../AGENTS.md#fases-del-proyecto-punto-actual-y-qué-falta) y [fases.md](fases.md); aquí se lleva el detalle de las tareas. Origen: plan aprobado el 16-12-2026 por Adrián y Aymen (copia local fuera del repo: `proyects/PLAN-analisis-y-reparto-2026-12-16.md`).

- **Estados:** `PENDIENTE` · `EN CURSO` · `COMPLETADA` (implementada, probada y verificada) · `BLOQUEADA` (con motivo).
- **Responsables:** Adrián (`adrirosel`) · Aymen. La IA trabaja por defecto en tareas de Adrián y no asume las de Aymen.
- **Specs SDD:** `docs/specs/<ID>-<nombre>.md`.
- **Cómo actualizar:** cambiar el estado en la tabla y añadir una línea al «Registro de sesiones» con las pruebas y su resultado. Si el código contradice este documento, manda el código.

**Última actualización:** 16-12-2026 · rama `Adrian-rate-limit-ip` (T0-5 hecha, sin commit: falta commit + PR a `main`) · próxima entrega comunicada: **22-12-2026** (contenido a confirmar).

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
| T0-3 | Memoria de módulo: FOL (riesgos ergonómicos), uso de la IA, entornos de despliegue (sin CD) | Aymen | PENDIENTE | — | 5 | — |
| T0-4 | Verificar oferta, modalidad, cursos y horas de la FP; corregir seed y memoria | Adrián | PENDIENTE | — | 4 | — |
| T0-5 | IP de cliente fiable para el rate limit (`TRUSTED_PROXIES`) | Adrián | COMPLETADA | — | 3 | [T0-5](specs/T0-5-ip-cliente-rate-limit.md) |
| T0-6 | Panel del buzón (`/admin/contactos`) | Aymen | PENDIENTE | — | 6 | — |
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
