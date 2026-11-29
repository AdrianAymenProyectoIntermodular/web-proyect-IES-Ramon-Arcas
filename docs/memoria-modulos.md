# Memoria de módulos implementados (E3–E4 y cierre de la fase 2)

Rama: `Aymen-modulos-frontend`. Implementa las secciones públicas restantes y el panel mínimo de administración.

## 1. Módulos públicos

| Sección | Ruta | Recursos API |
|---|---|---|
| Noticias (listado paginado) | `/noticias` | `GET /noticias?page&limit&sort=publicado_en&direction=desc` |
| Noticia (detalle) | `/noticias/:slug` | `GET /noticias/{slug}` |
| ESO / Bachillerato | `/ensenanzas/eso`, `/ensenanzas/bachillerato` | `GET /ensenanzas/{slug}`, `/ensenanzas/{slug}/modulos`, `/documentos?ensenanza_id` |
| Formación Profesional | `/ensenanzas/fp` | `GET /ensenanzas?tipo=fp` |
| Ciclo FP | `/ensenanzas/:slug` | Igual que ESO |
| Materias optativas | `/ensenanzas/optativas` | `GET /materias-optativas`, `/ofertas-optativas`, `/ensenanzas` |
| Programas (hub) | `/programas` | `GET /programas?limit=50` |
| Programa | `/programas/:slug` | `GET /programas/{slug}` |
| Documentos institucionales | `/organizacion/documentos` | `GET /documentos`, `/enlaces`, `/categorias-documentos` |
| Horarios / Calendario | `/organizacion/horarios`, `/organizacion/calendario` | `GET /paginas/{slug}` + panel de documentos |
| Documentos familias | `/familias/documentos` | Igual, categorías `familias`, enlaces `plataformas` + `familias` |
| Páginas editoriales | `/familias/*`, `/secretaria/*` | `GET /paginas/{slug}` + panel opcional de documentos/enlaces |

`PENDING_SECTIONS` queda vacío: todos los enlaces del menú resuelven a una ruta real.

## 2. Panel de administración

Rutas fuera del layout público (`/admin`):

- `/admin/login`: login con CSRF previo (`GET /admin/csrf`, `POST /admin/login`).
- `/admin/noticias`: listar, crear (slug generado del título), editar, publicar/despublicar y archivar.
- `/admin/documentos`: listar, subir PDF (`POST /admin/archivos`), crear documento por categoría, editar y archivar.

La sesión se guarda en cookie httpOnly; el token CSRF vive en memoria (`AdminSessionContext`). Los componentes usan `apiPatch`, `apiPut`, `apiDelete` y `apiUpload` añadidos a `frontend/src/api/client.ts`.

## 3. Contenido de demostración (seed)

`backend/database/seed/DemoContent.php` incorpora:

- 12 noticias con fechas relativas para que el listado pagine.
- ESO, Bachillerato y 4 ciclos de FP con módulos profesionales. En el cierre de la fase 2 se ajustan a la oferta real del centro: FP Básica de Informática y Comunicaciones, Gestión Administrativa, Administración y Finanzas y DAW, todos con sus módulos oficiales con código.
- 6 materias optativas y 10 ofertas por enseñanza/nivel/curso.
- 10 programas (rango 8–12) repartidos entre `educativo`, `plan_centro`, `actividad` y `otro`, con departamentos vinculados. En el cierre de la fase 2 se amplían a 23 para cumplir «más de veinte planes y programas» (§6.2), y el test pasa a exigir más de 20.
- 8 páginas editoriales, 6 documentos reutilizables y 8 enlaces externos (9 páginas y 7 documentos tras la fase 2: *Equipos docentes* y el proyecto Erasmus+).
- 6 PDFs mínimos en `backend/database/seed-files/` que el seed copia a `storage/uploads`.

El seed es idempotente (upsert por clave natural) y todo el contenido ficticio usa `@iesramonarcas.example`.

## 4. Tests

- PHPUnit: `backend/tests/Seed/DemoContentTest.php` ampliado (programas 8–12, slugs únicos, enums, límites de columnas, referencias cruzadas, PDFs válidos, menú intacto frente a `menu-principal.json`).
- Vitest: `frontend/src/pages/modules.test.tsx` y `frontend/src/admin/admin.test.tsx` cubren carga, vacío, error, 404, paginación, enlaces y panel admin (login, redirección, CSRF 403).

Verificación ejecutada: `npm test` (237 tests), `npm run lint`, `npm run typecheck`, `npm run build`, `vendor/bin/phpunit` (45 tests).

## 5. Demo local

```powershell
Copy-Item .env.example .env
docker compose up -d --build
docker compose exec php composer install
docker compose exec php php bin/migrate.php
docker compose exec php php bin/seed.php
cd frontend; npm install; npm run dev
```

Abrir `http://localhost:5173`. Requiere Docker Desktop (WSL2).

## 6. Capturas

Tomadas con el seed sobre el stack Docker (`http://localhost:8088`), escritorio 1280×800 y móvil 390×844. Están en [docs/capturas/](capturas/) y se regeneran con `node docs/capturas/capturar.mjs` (ver [capturas/README.md](capturas/README.md)).

## 7. Cierre de la fase 2 (rama `Adrian-entrega-fase2`)

Cambios **aditivos** sobre la reorganización de Aymen (`backend/`, `frontend/`, `infra/`): no se modifica la migración 001 ni se reescriben sus páginas.

| Hueco detectado frente a la memoria | Solución | Dónde |
|---|---|---|
| §6.3 `solicitudes_secretaria` con patrón de estados | Tabla propia, `POST /solicitudes-secretaria` (rate limit), bandeja `GET/PATCH /admin/solicitudes-secretaria` (admin y secretaría) | Migración `002`, `SolicitudesController`, `/secretaria/cita-previa`, `/admin/solicitudes` |
| §6.3 documento reutilizable también en programas | `programas.documento_ref_id` → `documentos` (categoría `programa`); la ficha pública ofrece la descarga si el documento está publicado | Migración `002`, `ProgramasController`, `ProgramaPage` |
| §6.4 backoffice de noticias, documentos **y programas** | CRUD de programas con categoría, documento y departamentos N:M | `/admin/programas` |
| §6.4 `sitemap.xml` | Generado desde la BD: rutas del menú + fichas publicadas; `robots.txt` lo anuncia | `SitemapController`, `infra/nginx/default.conf` |
| §6.4 WCAG | Auditoría axe-core (WCAG 2.1 A/AA) en Vitest de las páginas públicas y del panel; contraste revisado sobre los tokens | `frontend/src/test/axe.ts`, `a11y.test.tsx` |
| §6.2 Familias · Equipos docentes | Página editorial + entrada de menú (seed, fixture compartido y menú de respaldo) | `DemoContent::paginas()`, `navigation.ts` |
| §6.2 Familias · Buzón de quejas y sugerencias y El rincón de pensar | Menú renombrado; página `rincon-de-pensar` con el formulario de contacto (tipo `rincon_pensar`) | `/familias/rincon-de-pensar` |
| §6.2 Inicio · imagen destacada | Foto de la fachada actual en la portada, configurable con `portada_imagen` y `portada_imagen_alt`. Historia muestra la placa del XXV aniversario y la foto libre del antiguo edificio (Wikimedia, CC BY-SA 3.0, con atribución). Quiénes somos tiene una galería de instalaciones. Todas las fotos van sin personas (recortadas si aparecía alguien) y sin metadatos | `HomePage.tsx`, `Figure.tsx`, `Gallery.tsx`, `public/img/CREDITOS.md` |
| §6.2 Inicio · logos de programas y sellos | Sellos con pictograma propio y enlace a su ficha: Erasmus+, eTwinning, Bachillerato Internacional, Plan Digital y FP (los logos oficiales son marcas registradas) | `SealIcon.tsx`, programas `etwinning` y `bachillerato-internacional` |
| Oferta de FP real del centro | Retirados los ciclos de demostración que el centro no imparte (SMR e Instalaciones Eléctricas y Automáticas) y el departamento de Electricidad: el seed los **archiva** en bases de datos existentes (`DemoContent::retirados()`), no los borra. Nueva FP Básica en Informática y Comunicaciones con sus módulos oficiales (RD 127/2014) | `DemoContent::ensenanzas()`, `bin/seed.php` |
| Programas: rediseño | Un carrusel por categoría (educativos, planes de centro, actividades) en movimiento continuo y lento (9 s por tarjeta): 1.º y 3.º hacia la izquierda, 2.º hacia la derecha. Pausa con botón, ratón o foco (WCAG 2.2.2); cada programa solo se anuncia una vez (las copias del bucle van con `aria-hidden` + `inert`); con *reducir movimiento*, cinta estática desplazable | `ProgramCarousel.tsx` |
| Identidad | Color de acento ámbar `#F7A903` con variantes que cumplen WCAG AA (enlaces `#8d6102`, 5,5:1) | `styles/tokens.css` |
| §8.2 README con capturas, licencia | Capturas enlazadas, `LICENSE` MIT | `README.md`, `LICENSE` |
| AGENTS.md regla 8 (401/403 y visibilidad) | Tests de integración contra Nginx → PHP → MariaDB y job de CI con `docker compose` | `backend/tests/Integration`, `.github/workflows/ci.yml` |
| AGENTS.md regla 4 (OpenAPI al día) | Test de contrato: cada ruta está en `openapi.yaml` y viceversa (133 operaciones) | `backend/tests/Contract` |

Además, el panel muestra a cada rol solo sus secciones y lo lleva a la primera tras el login (antes secretaría entraba a Noticias y recibía 403).

## 8. Justificación de las decisiones de diseño

- **Menú ≠ contenido.** La jerarquía vive en `menu_items.padre_id` y las páginas son contenido plano por bloques. Reordenar el menú no toca el contenido, y una página puede enlazarse desde varios sitios. Cumple la separación de §6.3 aunque el `padre_id` no esté en `paginas`.
- **Documento único reutilizable.** `archivos` guarda el fichero y `documentos` sus metadatos (categoría, curso, enseñanza, estado). Institucional, familias, secretaría y ahora programas usan la misma entidad y la misma subida. En programas se añadió `documento_ref_id` en lugar de cambiar `documento_id`, para no romper datos ni el contrato existente.
- **Personas + órganos + pertenencias** en lugar de `personas.tipo`. Una docente puede estar en el claustro, en el consejo escolar y en un departamento, con un cargo distinto en cada uno. Con un campo `tipo` habría que duplicar la ficha o perder información, lo que rompería la 3FN.
- **`solicitudes_secretaria` separada de `contactos`.** Las dos comparten el ciclo pendiente → en curso → finalizado (el patrón de la intranet), pero una cita guarda fecha, franja, teléfono, notas internas y quién la atendió. Además solo la ven secretaría y admin, mientras que el buzón de quejas y sugerencias tiene otro uso.
- **Público solo ve lo publicado.** Todos los endpoints públicos usan `PublishedScope`, y un borrador devuelve el mismo 404 que un recurso inexistente para no filtrar su existencia. El sitemap aplica el mismo filtro.
- **Seguridad en el servidor.** RBAC con denegación por defecto (`Rbac`), CSRF en cada escritura, rate limit en login y formularios públicos, y `ORDER BY` solo con whitelist (`Sort`). El panel oculta enlaces por comodidad, pero no autoriza.
- **Independencia de la intranet (§7).** Repositorio, base de datos, sesión y login propios. El único puente es la clave pública `intranet_url` del botón «Acceso intranet».
- **Ubicación: Lorca, no Totana.** Los logos, la web oficial y las fuentes históricas sitúan el centro en Lorca, y se corrigió en todo el proyecto (ver [proyecto-intermodular.md](proyecto-intermodular.md)).

## 9. Módulos profesionales aplicados

### 9.1 CFGS Desarrollo de Aplicaciones Web (RD 686/2010)

| Código | Módulo | Aplicación en este proyecto |
|---|---|---|
| 0483 | Sistemas informáticos | Docker Compose (Nginx, PHP-FPM, MariaDB), volúmenes, puertos y redes; entorno en Windows/WSL2 |
| 0484 | Bases de datos | Modelo relacional en 3FN, claves foráneas, N:M (`programa_departamento`, `persona_departamento`), migraciones versionadas, índices |
| 0485 | Programación | PHP 8.3 orientado a objetos (controladores, traits, *value objects*), TypeScript estricto, tests unitarios |
| 0373 | Lenguajes de marcas y sistemas de gestión de información | HTML semántico, JSON (contrato), XML (`sitemap.xml`), YAML (OpenAPI), Markdown sin HTML crudo |
| 0487 | Entornos de desarrollo | Git con ramas por implementación, Composer, npm, ESLint, PHPUnit, Vitest, CI en GitHub Actions |
| 0612 | Desarrollo web en entorno cliente | SPA React + TypeScript, router, carga diferida, formularios con validación de cortesía, consumo de la API REST |
| 0613 | Desarrollo web en entorno servidor | API REST sin framework: router, middleware (auth, CSRF, RBAC), sesiones, subida de ficheros, rate limit, PDO |
| 0614 | Despliegue de aplicaciones web | Nginx *same-origin* (SPA, API y uploads), Dockerfile, `.env` por entorno, CI con stack completo, notas de producción |
| 0615 | Diseño de interfaces web | Identidad corporativa con tokens, diseño responsive, accesibilidad WCAG 2.1 AA (axe-core, foco visible, contraste) |
| 0616 | Proyecto de desarrollo de aplicaciones web | Este proyecto intermodular: análisis, diseño, implementación, pruebas y documentación |
| 0617 / 0618 | FOL / Empresa e iniciativa emprendedora | Organización del trabajo en pareja, reparto por módulos, RGPD (consentimiento, datos ficticios, sin Google Fonts) |

### 9.2 Ciclos de la familia de Administración y Gestión del centro

El IES Ramón Arcas Meca imparte la **FP Básica en Informática y Comunicaciones**, el **CFGM Gestión Administrativa**, el **CFGS Administración y Finanzas** y el **CFGS DAW** (confirmado por el equipo; los directorios Educaweb y Emagister coinciden en los tres últimos). No imparte SMR ni Instalaciones Eléctricas y Automáticas, que estaban en el seed de demostración y se han retirado. La web publica sus fichas (`/ensenanzas/gestion-administrativa`, `/ensenanzas/administracion-finanzas`) con los módulos oficiales del real decreto de cada título. Además, el módulo de Secretaría (cita previa, trámites, bandeja con estados) reproduce procesos que se estudian en esos ciclos.

**FP Básica en Informática y Comunicaciones (RD 127/2014; horas según la ficha oficial de Castilla y León)**

| Código | Módulo | Curso |
|---|---|---|
| 3009 | Ciencias aplicadas I | 1.º |
| 3011 | Comunicación y sociedad I | 1.º |
| 3015 | Equipos eléctricos y electrónicos | 1.º |
| 3029 | Montaje y mantenimiento de sistemas y componentes informáticos | 1.º |
| 3012 | Comunicación y sociedad II | 2.º |
| 3016 | Instalación y mantenimiento de redes para transmisión de datos | 2.º |
| 3019 | Ciencias aplicadas II | 2.º |
| 3030 | Operaciones auxiliares para la configuración y la explotación | 2.º |
| 3032 | Formación en centros de trabajo | 2.º |

**CFGS Administración y Finanzas (RD 1584/2011)**

| Código | Módulo | Relación con la web |
|---|---|---|
| 0647 | Gestión de la documentación jurídica y empresarial | Documentos institucionales categorizados y versionados por curso |
| 0648 | Recursos humanos y responsabilidad social corporativa | Órganos, cargos y pertenencias del personal |
| 0649 | Ofimática y proceso de la información | Subida y descarga de documentos (PDF) desde el panel |
| 0650 | Proceso integral de la actividad comercial | — |
| 0651 | Comunicación y atención al cliente | Cita previa, buzón de consultas, quejas y sugerencias, acuse de recibo |
| 0179 | Inglés | Contenido bilingüe `*_es` / `*_en` |
| 0652 | Gestión de recursos humanos | — |
| 0653 | Gestión financiera | — |
| 0654 | Contabilidad y fiscalidad | — |
| 0655 | Gestión logística y comercial | — |
| 0656 | Simulación empresarial | — |
| 0657 | Proyecto de administración y finanzas | — |
| 0658 | Formación y orientación laboral | — |
| 0659 | Empresa e iniciativa emprendedora | — |
| 0660 | Formación en centros de trabajo | — |

**CFGM Gestión Administrativa (RD 1631/2009)**

| Código | Módulo | Relación con la web |
|---|---|---|
| 0437 | Comunicación empresarial y atención al cliente | Cita previa y bandeja de secretaría (estados, notas internas) |
| 0438 | Operaciones administrativas de compra-venta | — |
| 0439 | Empresa y Administración | Trámites administrativos (matrícula, certificados, títulos) |
| 0440 | Tratamiento informático de la información | Gestión documental del panel |
| 0441 | Técnica contable | — |
| 0442 | Operaciones administrativas de recursos humanos | — |
| 0443 | Tratamiento de la documentación contable | — |
| 0444 | Inglés | Contenido bilingüe |
| 0446 | Empresa en el aula | — |
| 0448 | Operaciones auxiliares de gestión de tesorería | — |
| 0449 | Formación y orientación laboral | — |
| 0451 | Formación en centros de trabajo | — |

**Pendiente de verificar antes de citar en la memoria final:**
- La oferta y la modalidad (presencial, distancia o dual) de cada ciclo en la web oficial del centro o en educarm.
- El curso (1º o 2º) de cada módulo según las órdenes de currículo de la Región de Murcia.
- Las horas del seed: son orientativas, tomadas del currículo estatal, no del BORM.
- Si las adaptaciones a la Ley Orgánica 3/2022 (RD 499/2024 para GEA, RD 405/2023 para informática) han cambiado las listas de módulos (p. ej. Digitalización, Sostenibilidad, Itinerario personal para la empleabilidad o Proyecto intermodular).

Fuentes consultadas:
- [RD 1584/2011 (AyF)](https://www.boe.es/buscar/act.php?id=BOE-A-2011-19533)
- [RD 1631/2009 (GEA)](https://www.boe.es/eli/es/rd/2009/10/30/1631)
- [RD 686/2010 (DAW)](https://www.boe.es/eli/es/rd/2010/05/20/686)
- [RD 499/2024](https://www.boe.es/diario_boe/txt.php?id=BOE-A-2024-10684)
- [RD 127/2014 (FP Básica)](https://www.boe.es/eli/es/rd/2014/02/28/127/con/20230722)
- [Ficha del título básico en Informática y Comunicaciones (Junta de Castilla y León)](https://www.educa.jcyl.es/fp/en/catalogo-ciclos-fp-basica/informatica-comunicaciones.files/1298048-IFC01B.pdf)
- [Educaweb: ciclos del centro](https://www.educaweb.com/notas-corte/ciclos-formativos-grado-superior/murcia/?c=17483)
- [Emagister: IES Ramón Arcas Meca](https://www.emagister.com/cursos-ies-ramon-arcas-meca-cen-133178.htm)

## 10. Verificación de la entrega

Ejecutada sobre la rama `Adrian-entrega-fase2` con Docker:

- `docker compose exec php php bin/migrate.php` aplica `002_entrega_fase2.sql` sobre una base de datos existente sin tocar la 001.
- `docker compose exec php vendor/bin/phpunit --fail-on-skipped`: **66 tests**, de ellos 14 de integración contra el stack real.
- `npm run lint`, `npm run typecheck`, `npm test` (**266 tests**, incluida la auditoría axe-core) y `npm run build` sin errores.
- Prueba manual en el navegador: una cita previa enviada desde `/secretaria/cita-previa` queda en `solicitudes_secretaria` como `pendiente`.
