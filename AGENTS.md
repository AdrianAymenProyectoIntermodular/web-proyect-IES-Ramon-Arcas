# AGENTS.md — Web pública IES Ramón Arcas

Normas breves para agentes y desarrolladores. Detalle en `docs/`.

## Qué es este proyecto

Sitio **público** del centro (familias, alumnado, comunidad). API REST JSON bajo `/api/v1` + panel admin de contenidos.

**No es la intranet.** Repositorio, base de datos, sesión y autenticación propios. Único puente: clave pública `intranet_url` en configuración.

## Stack

- PHP 8.3 sin framework (Composer + PSR-4 + PHPUnit)
- MariaDB 11.4 LTS
- Docker: Nginx (same-origin) + PHP-FPM + MariaDB
- Estructura: `backend/` (PHP, `openapi.yaml`, Dockerfile), `frontend/` (React; panel admin en `src/admin/`), `shared/` (fixtures comunes), `infra/` (Nginx). Ningún archivo de una parte dentro de la otra; lo común va en `shared/` o `infra/`
- OpenAPI: `backend/openapi.yaml` (solo operaciones implementadas)
- Frontend en `frontend/`: React 19 + TypeScript strict + Vite + React Router, `motion` para animaciones, Vitest + Testing Library. Nginx sirve `frontend/dist` en `/`

## Contexto del proyecto intermodular

Memoria (Proyecto 2), entregas E1–E4, reparto con el compañero, fuentes de la historia: [docs/proyecto-intermodular.md](docs/proyecto-intermodular.md).

- El centro está en **Lorca** (Murcia), no en Totana.
- Personas, eventos y fichas de departamentos son **ficticios**; solo la historia del centro es real.
- Identidad: blanco + ámbar `#F7A903`; texto sobre ámbar en `#1a1a1a` y enlaces de marca en `#8d6102` (contraste WCAG AA). Logos en `frontend/public/brand/`.
- Tokens en `frontend/src/styles/tokens.css`; reutilizar los componentes de `frontend/src/components/` antes de crear otros.

## Fases del proyecto: punto actual y qué falta

**Léelo al empezar cualquier conversación.** Esta sección dice en qué fase está la web, qué falta para cerrarla y por dónde seguir. Es la fuente de verdad del estado; el detalle está en [docs/fases.md](docs/fases.md) y [docs/proyecto-intermodular.md](docs/proyecto-intermodular.md).

### Punto actual (revisado el 16-12-2026 sobre `main` `a2c1310`)

- **Fase en curso: entre la Fase 2 (cerrada) y la Fase 3 (sin definir).**
- **Contenido de la web exigido por la memoria (§6 y §7):** todo hecho.
- **Qué falta:**
  1. Puntos del procedimiento global marcados ❌ o ⚠️ (abajo): queda comprobar a mano el enlace del Anexo. La memoria de módulo ya justifica el uso de la IA, la prevención de riesgos ergonómicos (IPE) y los entornos de despliegue (T0-3).
  2. Definir con el equipo el contenido de las Fases 3 y 4 de la web.
- **Por dónde seguir:** cerrar los puntos pendientes del procedimiento global. **No empezar trabajo de la Fase 3 sin que el usuario defina su alcance:** preguntar, no inventar.
- **Estado tarea a tarea, responsables (Adrián / Aymen) y specs SDD:** [docs/seguimiento.md](docs/seguimiento.md) (plan aprobado el 16-12-2026). Esta sección resume las fases; el seguimiento lleva el detalle.

### Fases de la web

La memoria solo reparte por fases el contenido de la intranet (§5.14). Por acuerdo del equipo, la web usa las **mismas cuatro fases y las mismas fechas de entrega**, con el contenido equivalente:

| Fase | Contenido en la web | Estado | Cierre |
|---|---|---|---|
| **1 — Cimientos** | Modelo de datos (3FN, migración `001`), Docker, API REST `/api/v1` + OpenAPI, login del panel + CSRF + RBAC, documentación de diseño | Hecha | tag `Entrega1` |
| **2 — Núcleo funcional** | Todo §6.2 (secciones), §6.3 (modelo), §6.4 (backoffice, SEO, WCAG) y el enlace del §7; detalle en las tablas de abajo | Hecha | tag `Entrega2` (merge de `Adrian-entrega-fase2`) |
| **3** | **PENDIENTE DE DEFINIR** por el equipo | — | tag `Entrega3` |
| **4** | **PENDIENTE DE DEFINIR**. En la intranet incluye la «documentación técnica final»; probablemente la web también | — | tag `Entrega4` |

Las entregas internas E1–E4 de [docs/fases.md](docs/fases.md) son subdivisiones del trabajo de las Fases 1 y 2, no fases.

### Procedimiento global de cada fase (memoria §3.2, §4 y §8)

Se aplica a **todas** las fases, en la intranet y en la web. Texto resumido en [docs/proyecto-intermodular.md](docs/proyecto-intermodular.md#procedimiento-global-de-cada-fase).

**Al abrir una fase (§8.1, checklist antes de programar):**

1. Fijar en esta sección el contenido de la fase y un responsable por bloque.
2. Definir el modelo de datos del bloque antes de escribir código (migración nueva `00N_…sql`, nunca editar las anteriores).
3. Saber de qué bloques depende y cuáles dependen de él.
4. Reutilizar los patrones existentes (documento reutilizable, estados pendiente → en_curso → finalizado, RBAC) en lugar de reinventarlos.
5. Dejar los parámetros configurables (umbrales, textos, URLs) fuera del código: `configuracion` o `.env`.

**Durante la fase:** ramas `<Nombre>-<implementación>`, tests con cada cambio, OpenAPI al día (ver «Reglas al implementar» y «Flujo Git»).

**Al cerrar una fase (§8.2 y §3.2): estado a fecha de la Fase 2.** Antes del tag `EntregaN` hay que volver a comprobarlo todo:

| # | Requisito de cada entrega | Estado | Dónde |
|---|---|---|---|
| 1 | Código en repositorio público con nombre descriptivo | ✅ | GitHub `web-proyect-IES-Ramon-Arcas` |
| 2 | README con descripción, tecnologías, instalación y ejecución en local, capturas | ✅ | [README.md](README.md), `docs/capturas/` |
| 3 | Historial de commits descriptivo (nada de «subida final») | ✅ | `git log` |
| 4 | Licencia explícita (MIT recomendada) | ✅ | [LICENSE](LICENSE) |
| 5 | Sin credenciales, claves ni datos personales reales; `.env` fuera del repo | ✅ | `.gitignore`, `.env.example`, seed ficticio (`*.example`) |
| 6 | Enlace del repositorio en la tabla del Anexo de la memoria | ⚠️ Comprobar a mano (fuera del repo) | — |
| 7 | Memoria de módulo (máx. 15 páginas): decisiones de diseño + módulos del ciclo (§4) | ✅ Completa con los puntos del §4 (T0-3, 18-12-2026) | [docs/memoria-modulos.md](docs/memoria-modulos.md) |
| 8 | Todos los tests en verde (PHPUnit, Vitest, lint, typecheck, build, integración) | ✅ en `Entrega2` | CI `.github/workflows/ci.yml` |
| 9 | Esta sección y [docs/fases.md](docs/fases.md) actualizadas; merge a `main` + tag `EntregaN` | ✅ Fase 2 | — |

**Justificación de los módulos del ciclo (§4) en la memoria de módulo:**

| Módulo (§4) | Estado en [docs/memoria-modulos.md](docs/memoria-modulos.md) §9.1 |
|---|---|
| BD, Programación, LMSGI, Entornos, Sistemas, DWEC, DWES, DIW (diseño coherente con la intranet: los dos usan `#F7A903`) | ✅ |
| Despliegue: entornos de desarrollo / pruebas / producción y CI/CD | ✅ §9.1.3: desarrollo (Docker Compose), pruebas (GitHub Actions con el stack completo) y producción; se dice explícitamente que no hay CD |
| IPE (antes FOL): prevención de riesgos ergonómicos en el puesto de desarrollo | ✅ §9.1.1 (RD 488/1997: postura, vista, iluminación y pausas) |
| Proyecto Intermodular: **uso de la Inteligencia Artificial** | ✅ §9.1.2: herramientas, para qué se usan y cómo se revisa lo generado (SDD, modo plan, tests, revisión en pareja) |

### Cómo actualizar el estado

1. Contrastar con el código: `git log`, `git tag`, `frontend/src/routes.tsx` (incluido `PENDING_SECTIONS`), `backend/routes/api.php`, migraciones y tests. **Si el código contradice esta sección, manda el código:** avisar al usuario y corregir la sección.
2. Lo que falta de una fase son sus filas sin ✅ / «Hecho».
3. Al cerrar o abrir un requisito, actualizar esta sección y [docs/fases.md](docs/fases.md) **en el mismo commit**, junto con la fecha y el commit de «Punto actual».
4. Cuando el equipo defina una fase nueva, añadir aquí su tabla de contenido (como la de la Fase 2) antes de programar.

### Contenido de la Fase 2: requisitos de la memoria §6 y §7

#### §6.2 Mapa de secciones

| Bloque | Contenido exigido | Estado | Dónde |
|---|---|---|---|
| Inicio | Bienvenida con imagen destacada, nombre y localización del centro, logos de programas y sellos (Erasmus+, eTwinning, BI, FP…) | Hecho (sellos con pictograma propio; localización Lorca, la memoria dice Totana por error) | `pages/inicio/HomePage.tsx` |
| Organización | Quiénes somos, Equipo directivo, Consejo escolar, Claustro, Documentos institucionales, Comisión de coordinación pedagógica, Departamentos, Horarios, Calendario escolar | Hecho (+ Historia) | `/organizacion/*` |
| Familias | Documentos y enlaces, Criterios de evaluación y calificación, Equipos docentes, Atención a familias, Tutoriales de plataformas, Buzón de quejas y sugerencias, Guía de convivencia, El rincón de pensar | Hecho | `/familias/*`, `/contacto?tipo=sugerencia` |
| Enseñanzas | ESO, Bachillerato, Formación Profesional, Materias optativas | Hecho | `/ensenanzas/*` |
| Secretaría | Cita previa, trámites administrativos (matrícula, certificados…) | Hecho | `/secretaria/*` |
| Programas | Más de veinte planes y programas; se recomienda categorizarlos | Hecho (23 en el seed, carruseles por categoría) | `/programas`, `/programas/:slug` |
| Noticias | Blog de actualidad (eventos y novedades) | Hecho | `/noticias`, `/eventos` |
| Contacto | Datos de contacto del centro | Hecho | `/contacto` |

#### §6.3 Modelo de datos (orientativo; el diseño final es decisión de la pareja)

| Requisito / entidad | Estado | Implementación |
|---|---|---|
| 3FN mínima, menú separado del contenido | Hecho | Excepciones documentadas en [docs/modelo-datos.md](docs/modelo-datos.md) |
| Jerarquía con auto-referencia `padre_id` (la memoria la sitúa en `paginas`) | Hecho, con desviación justificada | `menu_items.padre_id`; `paginas` es contenido plano por bloques |
| Entidad única de documento descargable (institucional, familias, programa) | Hecho | `archivos` + `documentos` + `categorias_documentos` |
| `departamentos`, N:M con programas | Hecho | `departamentos`, `programa_departamento` |
| `programas` con categoría, descripción y documento opcional | Hecho | `programas.documento_ref_id` → `documentos` |
| `noticias` | Hecho | `noticias` |
| `personas` diferenciadas por campo `tipo` | Hecho, con desviación justificada | `personas` + `organos` + `organo_miembros` (cargo en el vínculo) |
| `ensenanzas` / `materias_optativas` | Hecho | + `ofertas_optativas` |
| `configuracion_centro` clave-valor | Hecho | `configuracion` |
| `solicitudes_secretaria` con el patrón de estados de la intranet | Hecho | pendiente → en_curso → finalizado (migración `002`) |

#### §6.4 Stack técnico y backoffice

| Requisito | Estado | Implementación |
|---|---|---|
| Backend PHP sin framework (nada de Laravel) | Hecho | `backend/`, PHP 8.3 |
| TypeScript en el frontend (se valora) | Hecho | `frontend/`, TS strict |
| MySQL/MariaDB con claves foráneas y N:M | Hecho | MariaDB 11.4 |
| Backoffice CRUD de noticias, documentos y programas sin tocar código | Hecho | `/admin/noticias`, `/admin/documentos`, `/admin/programas` (+ `/admin/solicitudes`) |
| URLs amigables | Hecho | Rutas por slug |
| `sitemap.xml` | Hecho | `SitemapController`, solo contenido publicado |
| Accesibilidad WCAG | Hecho | Auditoría axe-core 2.1 A/AA en Vitest |

#### §7 Relación con la intranet (invariantes permanentes)

| Requisito | Estado |
|---|---|
| Único punto de conexión: enlace «Acceso intranet» en la interfaz | Hecho (cabecera y pie, URL en `configuracion.intranet_url`) |
| Sin sesión ni token compartidos; cada sistema con su login | Hecho |
| Sin base de datos compartida, aunque convivan en el mismo servidor | Hecho |
| Si la web necesita contenido de la intranet, solo mediante una API puntual, nunca leyendo sus tablas | No aplica todavía; respetar si surge |

### Abierto, pero no bloquea ninguna fase

- Verificar datos de la oferta de FP antes de citarlos en la memoria final (modalidad, curso de cada módulo, horas, adaptaciones a la LO 3/2022): lista en [docs/memoria-modulos.md](docs/memoria-modulos.md), «Pendiente de verificar».
- Funcionalidades aplazadas (búsqueda global, agenda de huecos de cita previa, preinscripciones, etc.): [docs/fases.md](docs/fases.md), «Fuera de v1». No empezarlas sin que se pidan.

## Arranque rápido

Ver [README.md](README.md). Resumen: copiar `.env.example` → `.env`, `docker compose up -d --build`, `composer install`, `php bin/migrate.php`, `php bin/seed.php`. Frontend: `cd frontend && npm install && npm run dev`.

## Arquitectura

- Capas propias: Router, Request/Response, Auth/RBAC, PDO
- Menú ≠ contenido; archivos únicos; documentos reutilizables
- Públicos: solo `publicado` (+ vigencia). Mismo 404 si no existe o no está publicado
- Admin: sesión cookie + CSRF + roles (`admin` | `editor` | `secretaria`)
- i18n: columnas `*_es` / `*_en`; fallback a ES
- Personas + órganos + pertenencias (cargo en el vínculo); optativas = materia + oferta

Documentos: [docs/arquitectura.md](docs/arquitectura.md), [docs/modelo-datos.md](docs/modelo-datos.md), [docs/seguridad.md](docs/seguridad.md), [docs/permisos.md](docs/permisos.md), [docs/fases.md](docs/fases.md).

## Reglas al implementar

1. Autorización siempre en servidor (`App\Auth\Rbac`).
2. `ORDER BY` solo con whitelist (`App\Support\Sort`).
3. Errores: `{ "error": { "code", "message", "fields?" } }`.
4. Actualizar `backend/openapi.yaml` junto al código de cada endpoint.
5. No compartir BD/sesión con la intranet.
6. No añadir rutas “reserved” al OpenAPI; roadmap en `docs/fases.md`.
7. Comentarios: decisiones e invariantes, no narrar lo obvio.
8. Tests de permisos (401/403) y visibilidad pública en cada recurso sensible.
9. Secretos solo en `.env` (nunca en el repo).
10. **Toda implementación nueva incluye tests unitarios y se ejecutan antes de cada commit.** No se integra nada con tests en rojo.
11. Frontend: el contraste de color, la navegación con teclado y `prefers-reduced-motion` forman parte de la implementación, no de un repaso posterior.

## Tests (obligatorios)

| Parte | Dónde | Ejecutar |
|---|---|---|
| API PHP | `backend/tests/` (PHPUnit) | `docker compose exec php vendor/bin/phpunit` (o `cd backend; vendor/bin/phpunit`) |
| Frontend | `frontend/src/**/*.test.ts(x)` (Vitest + Testing Library) | `cd frontend; npm test` |
| Calidad front | — | `npm run lint`, `npm run typecheck`, `npm run build` |

Qué cubrir en cada implementación:
- Casos normales, límites y errores (404, 422, 429, fallo de red), no solo el camino feliz.
- API: permisos 401/403 y visibilidad pública (borradores y fuera de vigencia dan 404).
- Front: comportamiento visible para el usuario (roles y nombres accesibles, teclado, estados de carga/vacío/error). Simular la API con `mockApi()` y renderizar rutas con `renderRoute()` (`frontend/src/test/utils.tsx`); nunca llamar a la API real.
- Si se cambia el menú del seed, regenerar `shared/fixtures/menu-principal.json` con `php backend/bin/menu-fixture.php`: lo comparan PHPUnit y Vitest.

## Flujo Git

- Remoto: `https://github.com/AdrianAymenProyectoIntermodular/web-proyect-IES-Ramon-Arcas.git`
- **Ramas de trabajo:** `<Nombre>-<nombre-de-la-implementacion>` (ej. `Adrian-scaffold-frontend`, `Adrian-tests-visibilidad`); cada integrante usa su nombre.
- Resolver conflictos **en esa rama** antes de integrar.
- Integrar en `main` solo cuando la implementación esté terminada y estable.
- El commit inicial en `main` fue la excepción de arranque del repositorio; a partir de ahora no desarrollar directamente sobre `main`.

## Mapa sección web → recursos API

| Sección | Recursos |
|---|---|
| Inicio / contacto | `configuracion`, `avisos`, `noticias`, `POST /contacto` |
| Organización | `organos`, `personas`, `departamentos`, `paginas`, `documentos` |
| Familias | `documentos`, `enlaces`, `paginas`, `contacto` (tipos) |
| Enseñanzas | `ensenanzas`, `materias-optativas`, `ofertas-optativas` |
| Programas | `programas` (+ N:M departamentos) |
| Secretaría | `documentos` (categoría), `paginas`, `solicitudes-secretaria` (cita previa y trámites) |
| Noticias / calendario | `noticias`, `eventos`, `cursos-academicos` |
