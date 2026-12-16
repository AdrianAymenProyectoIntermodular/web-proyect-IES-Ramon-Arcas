# Proyecto intermodular — contexto de la web pública

Extracto de la memoria técnica del Proyecto Intermodular DAW (curso 2026/2027) **solo para el Proyecto 2: web pública del centro**. La intranet docente es un producto hermano con repositorio, base de datos y sesión propios; aquí solo se documenta lo necesario para no mezclarlos.

## Qué pide la memoria para la web

| Apartado | Requisito | Dónde se cumple |
|---|---|---|
| §6.2 Mapa del sitio | Inicio, Organización, Familias, Enseñanzas, Programas, Secretaría, Noticias, Contacto | Menú `principal` del seed (`App\Seed\DemoContent::menuPrincipal()`) y `frontend/src/lib/navigation.ts` |
| §6.3 Modelo | Menú separado del contenido, documentos reutilizables, personas + órganos + pertenencias | [modelo-datos.md](modelo-datos.md) |
| §6.3 Solicitudes | `solicitudes_secretaria` con el patrón de estado de la intranet | Migración `002`, `POST /solicitudes-secretaria`, bandeja en `/admin/solicitudes` |
| §6.4 Stack | Backend PHP sin framework + MariaDB, frontend TypeScript, backoffice de contenidos | `backend/` (PHP 8.3), `frontend/` (React + Vite + TS), panel `/admin` (noticias, programas, documentos, solicitudes) |
| §6.4 SEO y accesibilidad | URLs amigables, `sitemap.xml`, WCAG | Rutas por slug, `GET /sitemap.xml` desde la BD, `robots.txt`, auditoría axe-core 2.1 A/AA en Vitest |
| §7 Independencia | Sin BD ni sesión compartidas con la intranet; solo un enlace | Clave pública `intranet_url` en `configuracion` (botón «Acceso intranet») |
| §3.2 Datos | Sin datos personales reales, credenciales ni claves en el repo; licencia libre recomendada (MIT); commits con sentido | Personas ficticias, correos `.example`, secretos solo en `.env`, [LICENSE](../LICENSE) MIT |
| §8.2 Entrega | README con instrucciones y capturas, repositorio público, memoria de módulo | README raíz con capturas ([docs/capturas](capturas/)), `frontend/README.md`, [memoria-modulos.md](memoria-modulos.md) |

La memoria (§5.14) solo reparte por fases el contenido de la **intranet**. Por acuerdo del equipo, la web usa las mismas cuatro fases y fechas, con el contenido equivalente (Fase 1 = cimientos, Fase 2 = núcleo funcional, Fases 3–4 pendientes de definir). Estado y procedimiento: [AGENTS.md](../AGENTS.md#fases-del-proyecto-punto-actual-y-qué-falta) y [fases.md](fases.md). Las entregas E1–E4 de abajo son subdivisiones internas de las Fases 1 y 2.

## Procedimiento global de cada fase

Resumen de los apartados de la memoria que se aplican a **todas** las fases, en los dos proyectos. El estado de cada punto está en [AGENTS.md](../AGENTS.md#procedimiento-global-de-cada-fase-memoria-32-4-y-8).

### §3.1 Trabajo en parejas

Cada pareja analiza y diseña su módulo antes de programar (modelo de datos, casos de uso, diagrama de flujo cuando aplique), lo desarrolla siguiendo la arquitectura común, lo documenta en el README y lo integra con el resto.

### §3.2 Requisitos del repositorio público (GitHub o GitLab)

1. Nombre descriptivo, coherente con el contenido.
2. `README.md` en la raíz: descripción, tecnologías, instalación y ejecución en local, capturas o GIFs si es posible.
3. Historial de commits significativo y descriptivo (nada de un único «subida final»).
4. Licencia explícita (MIT o similar, salvo indicación del profesorado).
5. Sin credenciales, claves de API ni datos personales reales; variables en `.env`, nunca en el repositorio.

Los enlaces a los repositorios se recogen en la tabla del **Anexo** de la memoria **antes de la entrega final de cada fase**.

### §4 Módulos del ciclo que hay que justificar en la memoria de módulo

| Módulo | Qué debe reflejarse (en la web) |
|---|---|
| Bases de Datos | Modelo relacional: tablas, claves foráneas, normalización en MySQL/MariaDB |
| Programación | Lógica de negocio (en la web: estados de solicitudes, validación, RBAC) |
| LMSGI | Maquetación HTML/CSS; datos en JSON/XML |
| Entornos de Desarrollo | Git, IDE, dependencias (Composer/npm), contenedores |
| Sistemas Informáticos | Instalación y configuración de MariaDB; permisos de sistema y de usuarios |
| DWEC | Consumo de la API REST, componentes reactivos (en la web: React + TypeScript) |
| DWES | Backend PHP de la web |
| DIW | Diseño responsive, accesibilidad, sistema de diseño corporativo coherente entre ambos proyectos |
| Despliegue | Docker/docker-compose, entornos de desarrollo/pruebas/producción, repositorio público, CI/CD |
| FOL | Organización del trabajo en pareja, reparto y gestión del tiempo, prevención de riesgos ergonómicos |
| Proyecto Intermodular | Integración de los entregables, coordinación entre parejas, memoria final y **uso de la Inteligencia Artificial** |

### §8.1 Checklist antes de programar

- ¿Está definido el modelo de datos del módulo antes de escribir código?
- ¿Se sabe qué módulos dependen del propio y de cuáles depende?
- ¿Se reutilizan los patrones de la memoria (en la web: documento reutilizable, patrón de estados, roles) en lugar de reinventarlos?
- ¿Están los parámetros configurables (umbrales, textos) fuera del código?
- ¿Se sabe en qué fase entra el módulo y qué debe estar terminado antes de empezar?

### §8.2 Requisitos formales de cada entrega

1. Código en repositorio público que cumpla el §3.2.
2. `README.md` completo, con instalación y ejecución en local.
3. Enlace al repositorio en la tabla del Anexo.
4. Memoria de módulo breve (**máx. 15 páginas**) que justifique las decisiones de diseño y los módulos del ciclo aplicados (tabla del §4). En este repositorio: [memoria-modulos.md](memoria-modulos.md).

## Entregas de la web

| Entrega | Contenido | Estado |
|---|---|---|
| **E1** | Docker, migraciones, API REST `/api/v1`, OpenAPI, auth admin + CSRF + RBAC | Hecha (tag `Entrega1`) |
| **E2** | Frontend `frontend/`: identidad visual, menú con desplegables + hamburguesa, Inicio con agenda de eventos, Departamentos (rejilla + ficha), Historia real, Quiénes somos, órganos, Contacto (`POST /contacto`), seed de demostración, Nginx sirviendo el SPA, tests PHPUnit + Vitest | Hecha |
| **E3** | Enseñanzas (ESO, Bachillerato, FP, optativas), Programas por categoría, Familias, documentos institucionales, horarios y calendario | Hecha (Aymen) |
| **E4** | Noticias (listado + detalle), Secretaría, panel admin (login CSRF + CRUD), `sitemap.xml`, revisión WCAG, capturas en README | Hecha (Aymen: módulos; Adrián: sitemap, WCAG, capturas) |
| **Cierre fase 2** | Solicitudes de secretaría, CRUD de programas, documento reutilizable en programas, Equipos docentes, ciclo AyF, tests de integración, LICENSE | Hecha (Adrián, rama `Adrian-entrega-fase2`) |

## Decisiones del frontend (E2)

- **Stack:** React 19 + TypeScript (strict) + Vite + React Router; animaciones con `motion` respetando `prefers-reduced-motion`; Markdown con `react-markdown` sin HTML crudo.
- **Identidad:** blanco + ámbar `#F7A903` (el tono del sol del logo; hasta la fase 2 era el naranja `#ff6900`), estilo Material (elevaciones, radios, foco visible). El texto sobre ámbar es oscuro (`#1a1a1a`, 8.8:1) y los enlaces de marca usan `#8d6102` (5.5:1): blanco sobre `#F7A903` no cumple WCAG AA (2.0:1).
- **Logos** (`frontend/public/brand/`): `logo-horizontal.png` en cabecera de escritorio, `logo-icon.png` en móvil y favicon, `logo-stacked.png` en el pie.
- **Sin Google Fonts** (RGPD): pila de fuentes del sistema.
- **Animaciones** inspiradas en [um.es](https://www.um.es/): títulos con tipografía cinética por palabras, aparición al hacer scroll, sol del logo que gira con el scroll, tarjetas que se rellenan del color de marca.
- **Datos:** todo sale de la API pública. Si `GET /menus/principal` falla, el menú usa `FALLBACK_NAVIGATION`, que un fixture compartido (`shared/fixtures/menu-principal.json`) mantiene idéntico al seed en PHPUnit y Vitest.
- **Rutas pendientes:** cada sección del menú aún sin implementar está en `PENDING_SECTIONS` (`frontend/src/routes.tsx`) y muestra «en preparación», así ningún enlace del menú da 404.

## Ubicación: Lorca

Los logos, la web oficial y las fuentes históricas sitúan el centro en **Lorca** (Avenida Juan Carlos I). La memoria §6.2 y la primera versión del seed decían Totana: se ha corregido a Lorca en seed, README y frontend.

## Historia del centro (contenido real)

La página `historia` es el único contenido real del seed; todo lo demás (personas, eventos, presentaciones de departamentos) es ficticio. Hitos y fuentes:

- 1933: se crea la Escuela Elemental de Trabajo de Lorca (Electricidad y Mecánica, Madera, Albañilería y Construcción, Tipografía, Vestido).
- 1956: traslado al edificio de Miguel Fisac (con Daniel Carbonell) como Escuela de Maestría Industrial, referencia de FP para Murcia, Almería y Granada.
- Finales de los 80: la FP se traslada al barrio de San Antonio (hoy IES San Juan Bosco). 1990: nace en el edificio de Fisac el IES Ramón Arcas Meca.
- 11 de mayo de 2011: los terremotos dañan el edificio, que se demuele; el nuevo edificio evoca el original y conserva el mural de piedra de la entrada.
- 2015: XXV aniversario, con exposiciones y conferencias sobre el centro y Fisac.

Fuentes:
- [IES San Juan Bosco — Historia del centro](https://www.iessanjuanbosco.es/index.php/centro/historia-del-centro)
- [Alberca nº 14 — «Miguel Fisac y su arquitectura en la Región de Murcia»](http://www.amigosdelmuseoarqueologicodelorca.com/alberca/pdf/alberca14/16_14.pdf)
- [La Verdad (2014) — «El IES Ramón Arcas repasa los 58 años del viejo edificio»](https://www.laverdad.es/murcia/lorca/201410/30/ramon-arcas-repasa-anos-20141030013037-v.html)
- [La Verdad (2011) — «La fachada principal del IES Ramón Arcas será demolida»](https://www.laverdad.es/murcia/v/20110908/lorca/fachada-principal-ramon-arcas-20110908.html)
- [Mi Periódico Digital (2020) — «Los primeros centros de FP en la Región de Murcia»](https://www.miperiodicodigital.com/2020/grupos/palomamensajeradigital-230/los-primeros-centros-fp-region-murcia-3522.html)

## Reparto del trabajo (E3–E4)

Cada integrante trabaja en ramas `<Nombre>-<implementacion>` y solo integra en `main` con el módulo terminado y los tests en verde.

| Módulo | Recursos API | Responsable |
|---|---|---|
| Layout, identidad, Inicio, eventos, departamentos, historia, órganos, contacto | `configuracion`, `menus`, `eventos`, `departamentos`, `organos`, `paginas`, `contacto` | Adrián (E2) |
| Noticias: listado paginado + detalle | `noticias` | Compañero |
| Enseñanzas: ESO, Bachillerato, FP, optativas | `ensenanzas`, `materias-optativas`, `ofertas-optativas` | Compañero |
| Programas: hub por categoría + ficha (y seed de programas) | `programas` | Compañero |
| Familias y Secretaría: páginas y documentos | `paginas`, `documentos`, `enlaces` | Compañero |
| Panel admin mínimo: login CSRF + CRUD de noticias y documentos | `/admin/*` | Compañero |
| Memoria del módulo y capturas del README | — | Compañero |
| Accesibilidad WCAG, SEO (`sitemap.xml`), pulido de animaciones | — | Adrián |

Contrato común:
- Reutilizar tokens (`frontend/src/styles/tokens.css`) y componentes (`PageHeader`, `AsyncState`, `Reveal`, `PersonList`…); no crear estilos de marca paralelos.
- Al implementar una sección: quitarla de `PENDING_SECTIONS` y añadir su ruta en `frontend/src/routes.tsx` (página diferida en `frontend/src/pages/lazyPages.ts`).
- Si un endpoint cambia, actualizar `backend/openapi.yaml` en el mismo commit.
- No tocar `App\Auth` ni RBAC sin acordarlo.
- **Tests obligatorios** con cada implementación (ver [AGENTS.md](../AGENTS.md)).
