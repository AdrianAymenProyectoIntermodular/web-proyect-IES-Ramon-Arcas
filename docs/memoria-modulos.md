# Memoria de módulos implementados (E3–E4 y cierre de la fase 2)

Rama: `Aymen-modulos-frontend`. Implementa las secciones públicas restantes y el panel mínimo de administración.

## 1. Módulos públicos

| Sección | Ruta | Recursos API |
|---|---|---|
| Noticias (listado paginado) | `/noticias` | `GET /noticias?page&limit&sort=publicado_en&direction=desc` |
| Noticia (detalle) | `/noticias/:slug` | `GET /noticias/{slug}` |
| ESO / Bachillerato | `/ensenanzas/eso`, `/ensenanzas/bachillerato` | `GET /ensenanzas/{slug}`, `/ensenanzas/{slug}/materias`, `/ensenanzas/{slug}/modulos`, `/documentos?ensenanza_id` |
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
- `/admin/contactos` (Buzón, `admin` y `secretaria`): mensajes del formulario de contacto (consultas, sugerencias, quejas y El rincón de pensar) con filtros por tipo y estado, paginados de 20 en 20, con el mensaje completo y cambio de estado pendiente → en curso → finalizado (`PATCH /admin/contactos/{id}` con CSRF).

La sesión se guarda en cookie httpOnly; el token CSRF vive en memoria (`AdminSessionContext`). Los componentes usan `apiPatch`, `apiPut`, `apiDelete` y `apiUpload` añadidos a `frontend/src/api/client.ts`.

## 3. Contenido de demostración (seed)

`backend/database/seed/DemoContent.php` incorpora:

- 12 noticias con fechas relativas para que el listado pagine.
- ESO, Bachillerato y 4 ciclos de FP con módulos profesionales. En el cierre de la fase 2 se ajustan a la oferta real del centro: Grado Básico de Informática y Comunicaciones, Gestión Administrativa, Administración y Finanzas y DAW. En T0-4 sus módulos, horas y modalidad se contrastan con fuentes oficiales de la Región de Murcia (§9.2).
- Materias optativas y ofertas por enseñanza/nivel/curso. T0-8 sustituyó las 6 optativas y 10 ofertas iniciales por las 29 optativas reales derivadas del plan de estudios (las seis inventadas quedan archivadas); ver §9.3.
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
| Oferta de FP real del centro | Retirados los ciclos de demostración que el centro no imparte (SMR e Instalaciones Eléctricas y Automáticas) y el departamento de Electricidad: el seed los **archiva** en bases de datos existentes (`DemoContent::retirados()`), no los borra. Nuevo Grado Básico en Informática y Comunicaciones (módulos revisados en T0-4, §9.2) | `DemoContent::ensenanzas()`, `bin/seed.php` |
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
| 0614 | Despliegue de aplicaciones web | Nginx *same-origin* (SPA, API y uploads), Dockerfile, `.env` por entorno, CI con stack completo, notas de producción; entornos de desarrollo, pruebas y producción en §9.1.3 (sin despliegue continuo) |
| 0615 | Diseño de interfaces web | Identidad corporativa con tokens, diseño responsive, accesibilidad WCAG 2.1 AA (axe-core, foco visible, contraste) |
| 0616 | Proyecto de desarrollo de aplicaciones web | Este proyecto intermodular: análisis, diseño, implementación, pruebas y documentación; uso de la Inteligencia Artificial en §9.1.2 |
| — | IPE: Itinerario personal para la empleabilidad I y II (sustituye a FOL y EIE en la nueva FP) | Prevención de riesgos ergonómicos en el puesto de desarrollo (§9.1.1), organización del trabajo en pareja, reparto por módulos, RGPD (consentimiento, datos ficticios, sin Google Fonts) |

#### 9.1.1 IPE: prevención de riesgos ergonómicos en el puesto de desarrollo

El trabajo del proyecto es trabajo con pantallas de visualización de datos durante sesiones largas (programar, revisar diferencias, probar la web en escritorio y en móvil). Es el caso que regula el **Real Decreto 488/1997** (equipos con pantallas de visualización), y sus riesgos principales son tres: posturales, visuales y de fatiga mental.

| Riesgo | Origen en este proyecto | Medida preventiva |
|---|---|---|
| Postural (cuello, espalda, muñecas) | Muchas horas sentado ante el portátil, consultando a la vez código, navegador y terminal | Pantalla a la altura de los ojos y a un brazo de distancia (monitor externo o elevador del portátil), silla regulable con apoyo lumbar, pies apoyados, antebrazos apoyados y muñecas rectas; teclado y ratón externos con el portátil |
| Visual (fatiga ocular, sequedad, cefalea) | Lectura continua de código y de capturas, comprobaciones de contraste y del diseño en móvil | Regla 20-20-20 (cada 20 minutos, mirar 20 segundos a unos 6 metros), parpadeo consciente, brillo de pantalla igual al del entorno, tema claro u oscuro según la luz y tamaño de letra cómodo en el editor |
| Iluminación y reflejos | Trabajo en el aula, en casa y a distintas horas | Pantalla perpendicular a las ventanas, luz ambiente sin deslumbramientos ni reflejos y sin trabajar a oscuras con la pantalla como única fuente de luz |
| Fatiga mental y estrés | Fechas de entrega, depuración de errores y revisión de código generado | Pausas breves y frecuentes (unos 10 minutos por cada hora de pantalla, mejor varias cortas que una larga), tareas pequeñas con un criterio de terminado claro (ramas y specs por tarea) y reparto equilibrado del trabajo en pareja |

#### 9.1.2 Uso de la Inteligencia Artificial

La IA se ha usado como **asistente de desarrollo**, no como autora: cada cambio lo propone, lo revisa y lo aprueba una persona del equipo antes de integrarlo. Es el mismo uso que declara el apartado 5.1 de la memoria del proyecto.

| Herramienta | Uso |
|---|---|
| Cursor, después Claude Code | Entorno de trabajo con IA integrada: lectura del repositorio, cambios en ficheros, ejecución de tests y de comandos |
| Claude Opus 5.5 | Análisis del estado del proyecto, redacción de specs y planes, revisión de código y de seguridad |
| Claude Sonnet 5.5 | Implementación de tareas ya especificadas y aprobadas |
| ChatGPT | Redacción y mejora de prompts |
| ElevenLabs | Voces de los vídeos de presentación |

Cómo se controla lo que genera la IA:

- **Desarrollo guiado por especificaciones (SDD).** Antes de programar, cada tarea tiene su spec en `docs/specs/` con requisitos, contratos y criterios de aceptación. Si cambia un requisito, se cambia primero la spec.
- **Modo plan.** La IA presenta un plan y la persona responsable lo aprueba o lo corrige antes de que se escriba código.
- **Tests obligatorios.** Ninguna tarea se da por terminada sin PHPUnit, Vitest, lint, typecheck y build en verde; la CI los repite en cada PR.
- **Revisión en pareja.** Cada tarea va en su rama y entra en `main` por PR revisado por el otro miembro del equipo.
- **Fuentes y datos.** Los datos reales (oferta de FP, historia del centro) se contrastan con fuentes oficiales citadas (§9.2); los datos de personas son ficticios. No se introducen datos personales reales en las herramientas.

#### 9.1.3 Entornos de desarrollo, pruebas y producción

| Entorno | Cómo es | Configuración |
|---|---|---|
| Desarrollo | Docker Compose en el equipo de cada persona: Nginx *same-origin*, PHP-FPM 8.3 y MariaDB 11.4, con el código montado como volumen. Frontend con `npm run dev` (proxy de `/api` a Nginx) o compilado y servido por Nginx en `http://localhost:8088` | `.env` local a partir de `.env.example` (nunca en el repositorio), migraciones y seed de demostración con datos ficticios |
| Pruebas | GitHub Actions en cada push y PR, con tres trabajos: backend (PHPUnit unitario y de contrato), frontend (lint, typecheck, Vitest con axe-core y build) e integración (el stack completo con `docker compose`, migraciones, seed y PHPUnit de integración contra Nginx, PHP y MariaDB reales) | `.env` generado en la CI a partir de `.env.example`; los fallos bloquean la integración en `main` |
| Producción | Mismo stack (Nginx + PHP-FPM + MariaDB) en un servidor del centro o un hosting compatible, siguiendo las notas de producción del README | `SESSION_SECURE=true` tras HTTPS, `ADMIN_PASSWORD` rotada, sin seed de desarrollo, `TRUSTED_PROXIES` si hay balanceador, `APP_URL` real (para `sitemap.xml`) y copias de seguridad de MariaDB y de `backend/storage/uploads` |

**No hay despliegue continuo (CD).** La CI (integración continua) comprueba cada cambio, pero el paso a producción es manual: se descarga la versión etiquetada (`EntregaN`) en el servidor, se reconstruyen los contenedores y se ejecutan las migraciones. Automatizarlo no tiene sentido mientras el centro no disponga de un servidor de producción definido.

### 9.2 Ciclos de la familia de Administración y Gestión del centro

El IES Ramón Arcas Meca imparte el **Grado Básico en Informática y Comunicaciones**, el **CFGM Gestión Administrativa**, el **CFGS Administración y Finanzas** y el **CFGS DAW** (confirmado por el equipo; los directorios Educaweb y Emagister coinciden en los tres últimos). No imparte SMR ni Instalaciones Eléctricas y Automáticas, que estaban en el seed de demostración y se han retirado. La web publica sus fichas (`/ensenanzas/gestion-administrativa`, `/ensenanzas/administracion-finanzas`) con los módulos, cursos y horas de la ordenación vigente en la Región de Murcia (F1–F3). Además, el módulo de Secretaría (cita previa, trámites, bandeja con estados) reproduce procesos que se estudian en esos ciclos.

**Grado Básico en Informática y Comunicaciones** (2.000 h: 1.940 h de módulos y 60 h de tutoría; la tutoría no es un módulo profesional y no se siembra). Los módulos sin código son los renombrados o nuevos de la LOMLOE.

| Código | Módulo | Curso | Horas |
|---|---|---|---|
| 3009 | Ciencias aplicadas I | 1.º | 140 |
| — | Comunicación y ciencias sociales I | 1.º | 140 |
| 3029 | Montaje y mantenimiento de sistemas y componentes informáticos | 1.º | 320 |
| 3030 | Operaciones auxiliares para la configuración y la explotación | 1.º | 315 |
| — | Itinerario personal para la empleabilidad | 1.º | 55 |
| 3019 | Ciencias aplicadas II | 2.º | 130 |
| — | Comunicación y ciencias sociales II | 2.º | 130 |
| 3015 | Equipos eléctricos y electrónicos | 2.º | 360 |
| 3016 | Instalación y mantenimiento de redes para transmisión de datos | 2.º | 300 |
| — | Proyecto intermodular de aprendizaje colaborativo | 2.º | 50 |

**CFGM Gestión Administrativa** (RD 1631/2009 y ordenación vigente; 2.000 h)

| Código | Módulo | Curso | Horas | Relación con la web |
|---|---|---|---|---|
| 0437 | Comunicación empresarial y atención al cliente | 1.º | 135 | Cita previa y bandeja de secretaría (estados, notas internas) |
| 0438 | Operaciones administrativas de compra-venta | 1.º | 175 | — |
| 0439 | Empresa y Administración | 1.º | 105 | Trámites administrativos (matrícula, certificados, títulos) |
| 0440 | Tratamiento informático de la información | 1.º | 280 | Gestión documental del panel |
| 0441 | Técnica contable | 1.º | 135 | — |
| 1709 | Itinerario personal para la empleabilidad I | 1.º | 90 | — |
| 1664 | Digitalización aplicada a los sectores productivos (GM) | 1.º | 30 | — |
| 0156 | Inglés profesional (GM) | 1.º | 70 | Contenido bilingüe `*_es` / `*_en` |
| 0442 | Operaciones administrativas de recursos humanos | 2.º | 165 | — |
| 0443 | Tratamiento de la documentación contable | 2.º | 165 | — |
| 0446 | Empresa en el aula | 2.º | 215 | — |
| 0448 | Operaciones auxiliares de gestión de tesorería | 2.º | 165 | — |
| — | Inglés profesional II (GM) | 2.º | 60 | — |
| — | Optativa | 2.º | 80 | — |
| 1710 | Itinerario personal para la empleabilidad II | 2.º | 50 | — |
| 1708 | Sostenibilidad aplicada al sistema productivo | 2.º | 30 | — |
| — | Proyecto intermodular de gestión administrativa | 2.º | 50 | — |

**CFGS Administración y Finanzas** (RD 1584/2011 y Orden de 21-09-2026, Anexo III; 2.000 h)

| Código | Módulo | Curso | Horas | Relación con la web |
|---|---|---|---|---|
| 0647 | Gestión de la documentación jurídica y empresarial | 1.º | 110 | Documentos institucionales categorizados y versionados por curso |
| 0648 | Recursos humanos y responsabilidad social corporativa | 1.º | 75 | Órganos, cargos y pertenencias del personal |
| 0649 | Ofimática y proceso de la información | 1.º | 245 | Subida y descarga de documentos (PDF) desde el panel |
| 0650 | Proceso integral de la actividad comercial | 1.º | 210 | — |
| 0651 | Comunicación y atención al cliente | 1.º | 180 | Cita previa, buzón de consultas, quejas y sugerencias, acuse de recibo |
| 1709 | Itinerario personal para la empleabilidad I | 1.º | 90 | — |
| 1665 | Digitalización aplicada a los sectores productivos (GS) | 1.º | 30 | — |
| 0179 | Inglés profesional (GS) | 1.º | 70 | Contenido bilingüe `*_es` / `*_en` |
| 0652 | Gestión de recursos humanos | 2.º | 100 | — |
| 0653 | Gestión financiera | 2.º | 165 | — |
| 0654 | Contabilidad y fiscalidad | 2.º | 195 | — |
| 0655 | Gestión logística y comercial | 2.º | 130 | — |
| 0656 | Simulación empresarial | 2.º | 130 | — |
| — | Optativa | 2.º | 80 | — |
| 1710 | Itinerario personal para la empleabilidad II | 2.º | 50 | — |
| 1708 | Sostenibilidad aplicada al sistema productivo | 2.º | 30 | — |
| M179 | Inglés profesional II (GS) | 2.º | 60 | — |
| 0657 | Proyecto intermodular de administración y finanzas | 2.º | 50 | — |

**CFGS Desarrollo de Aplicaciones Web** (Orden de 21-09-2026, Anexo XLV; 2.000 h). La relación con el proyecto está en §9.1, que cita los módulos del plan que cursa el alumnado autor.

| Código | Módulo | Curso | Horas |
|---|---|---|---|
| 0373 | Lenguajes de marcas y sistemas de gestión de información | 1.º | 135 |
| 0483 | Sistemas informáticos | 1.º | 175 |
| 0484 | Bases de datos | 1.º | 175 |
| 0485 | Programación | 1.º | 240 |
| 0487 | Entornos de desarrollo | 1.º | 105 |
| 1709 | Itinerario personal para la empleabilidad I | 1.º | 90 |
| 1665 | Digitalización aplicada a los sectores productivos (GS) | 1.º | 30 |
| 0179 | Inglés profesional (GS) | 1.º | 70 |
| 0612 | Desarrollo web en entorno cliente | 2.º | 195 |
| 0613 | Desarrollo web en entorno servidor | 2.º | 250 |
| 0614 | Despliegue de aplicaciones web | 2.º | 130 |
| 0615 | Diseño de interfaces web | 2.º | 195 |
| — | Optativa | 2.º | 80 |
| 1708 | Sostenibilidad aplicada al sistema productivo | 2.º | 30 |
| 1710 | Itinerario personal para la empleabilidad II | 2.º | 50 |
| 0616 | Proyecto intermodular de desarrollo de aplicaciones web | 2.º | 50 |

La formación en empresa (25 % del ciclo en el régimen general, 500 h) ya no es un módulo profesional: por eso el seed no incluye FCT, y FOL y EIE han sido sustituidas por Itinerario personal para la empleabilidad I y II.

**Pendiente de verificar antes de citar en la memoria final:**
- Códigos oficiales de Optativa, Inglés profesional II (GM), Proyecto intermodular de GEA y los módulos LOMLOE del Grado Básico.
- La norma regional del currículo del Grado Básico adaptado: F1 sigue enlazando el Decreto 12/2015 aunque su plan de estudios ya es el LOMLOE.
- Qué módulo optativo ofrece el centro en cada ciclo (lo aprueba el claustro; no es público).

Verificado el 17-12-2026: el centro imparte exactamente estos cuatro ciclos, todos en modalidad **presencial** (turno único el Grado Básico, turno de mañana el resto); ninguna ficha indica oferta a distancia ni régimen intensivo.

Fuentes consultadas:
- F1: [Portal de oferta de FP de la Región de Murcia, ficha del centro 30011697 (curso 26/27)](https://llegarasalto.com/ofertafp/centro/30011697) y fichas de cada ciclo (`/ofertafp/oferta/12342001`, `12142101`, `12242102`, `12242003`): oferta, modalidad, turno, duración y plan de estudios de GEA y del Grado Básico
- F2: [Orden de 21-09-2026 de la Consejería de Educación y FP (BORM n.º 222, 25-09-2026), currículos de grado superior, Anexos III (AyF) y XLV (DAW)](https://www.borm.es/services/anuncio/ano/2026/numero/4592/pdf?id=845274)
- F3: [Resolución de 5-7-2024 de la DG de FP (BORM n.º 170, 23-07-2024), instrucciones de grado medio y superior](https://www.borm.es/services/anuncio/ano/2024/numero/3802/pdf?id=828898)
- [RD 1584/2011 (AyF)](https://www.boe.es/buscar/act.php?id=BOE-A-2011-19533)
- [RD 1631/2009 (GEA)](https://www.boe.es/eli/es/rd/2009/10/30/1631)
- [RD 686/2010 (DAW)](https://www.boe.es/eli/es/rd/2010/05/20/686)
- [RD 499/2024](https://www.boe.es/diario_boe/txt.php?id=BOE-A-2024-10684)
- [RD 127/2014 (FP Básica, plan anterior)](https://www.boe.es/eli/es/rd/2014/02/28/127/con/20230722)
- [Ficha del título básico en Informática y Comunicaciones (Junta de Castilla y León)](https://www.educa.jcyl.es/fp/en/catalogo-ciclos-fp-basica/informatica-comunicaciones.files/1298048-IFC01B.pdf)
- [Educaweb: ciclos del centro](https://www.educaweb.com/notas-corte/ciclos-formativos-grado-superior/murcia/?c=17483)
- [Emagister: IES Ramón Arcas Meca](https://www.emagister.com/cursos-ies-ramon-arcas-meca-cen-133178.htm)

### 9.3 ESO y Bachillerato del centro

La ficha de ESO y las de las dos modalidades de Bachillerato que imparte el centro (**Ciencias y Tecnología** y **Humanidades y Ciencias Sociales**; las de Artes y General se cursan en otros institutos de Lorca) publican el plan de estudios oficial con la sección «Plan de estudios» (`GET /ensenanzas/{slug}/materias`, tabla `materias_plan`). Los datos salen de `DemoContent::planEstudios()` y las optativas del catálogo se derivan de ellos; las seis optativas inventadas del seed anterior (Robótica, Astronomía, Teatro, Fotografía, Ajedrez, Cultura científica) se han archivado.

Qué se publica:
- **ESO 1.º–3.º:** 30 periodos semanales por curso; materias comunes (27), segunda lengua extranjera (francés) o refuerzo en 1.º y 2.º, una optativa a elegir en 3.º (incluye «La Constitución Española y la Unión Europea») y tutoría.
- **ESO 4.º:** materias comunes (14), Matemáticas A o B, tres materias a elegir (9), un proyecto de investigación (2) y tutoría.
- **Bachillerato 1.º y 2.º, por modalidad:** 31 periodos semanales; materias comunes (15), materias de modalidad (una obligatoria y dos a elegir) y optativas (una de 4 periodos o dos de 2).

Fuentes consultadas el 17-12-2026:
- E1: [Decreto 235/2022, currículo de la ESO en la Región de Murcia (BORM n.º 283, 9-12-2022)](https://www.borm.es/services/anuncio/ano/2022/numero/6346/pdf?id=813663), arts. 11 y 13 y Anexo I (4.º)
- E2: [Decreto 158/2024, de modificación del anterior (BORM n.º 181, 5-08-2024)](https://www.borm.es/borm/documento?obj=anu&id=829230), art. 11.6 y Anexo I (1.º–3.º)
- B1: [Decreto 251/2022, currículo de Bachillerato en la Región de Murcia (BORM n.º 296, 24-12-2022)](https://www.borm.es/services/anuncio/ano/2022/numero/6755/pdf?id=814198), Anexo I; no se ha encontrado ninguna modificación posterior
- C1: web de orientación del centro, [ESO](https://sites.google.com/iesramonarcas.es/orientacion/eso) y [Bachillerato](https://sites.google.com/prod/iesramonarcas.es/orientacion/bachillerato): modalidades que imparte el centro, francés como segunda lengua y optativas

Fuera de alcance o no verificable (spec T0-8, §9):
- Qué optativas abre el centro cada curso (depende de la matrícula y no es público): se publican las que el currículo obliga o permite y el centro lista en C1.
- Programa bilingüe (SELE) y programa PHI con el Conservatorio: no se modelan aquí.
- Programa de diversificación curricular (3.º y 4.º de ESO): no se modela.
- Edición de `materias_plan` desde el panel (W3-02).

## 10. Verificación de la entrega

Ejecutada sobre la rama `Adrian-entrega-fase2` con Docker:

- `docker compose exec php php bin/migrate.php` aplica `002_entrega_fase2.sql` sobre una base de datos existente sin tocar la 001.
- `docker compose exec php vendor/bin/phpunit --fail-on-skipped`: **66 tests**, de ellos 14 de integración contra el stack real.
- `npm run lint`, `npm run typecheck`, `npm test` (**266 tests**, incluida la auditoría axe-core) y `npm run build` sin errores.
- Prueba manual en el navegador: una cita previa enviada desde `/secretaria/cita-previa` queda en `solicitudes_secretaria` como `pendiente`.
