# Web pública — IES Ramón Arcas Meca

Web informativa del centro (Lorca, Murcia): API REST en PHP + frontend React/TypeScript. Independiente de la intranet: otra base de datos, otra sesión y otro login. El único enlace entre ambos es la URL configurable `intranet_url`.

- **1ª entrega (tag `Entrega1`):** contrato OpenAPI + API REST operativa + documentación de diseño.
- **2ª entrega:** frontend público en `frontend/` (identidad visual, menú responsive, Inicio con agenda, departamentos, historia, órganos de gobierno y contacto) + seed de demostración + tests.
- **3ª/4ª entrega (E3–E4):** secciones públicas restantes (Noticias, Enseñanzas, Programas, Familias, Secretaría, documentos) y panel admin mínimo. Detalle en [docs/memoria-modulos.md](docs/memoria-modulos.md).
- **Cierre de la entrega (fase 2):** cita previa y trámites con bandeja de secretaría (`solicitudes_secretaria`), `sitemap.xml`, documento reutilizable en programas, CRUD de programas en el panel, *Equipos docentes*, ciclo de Administración y Finanzas con módulos oficiales, tests de integración contra el stack real, revisión WCAG con axe-core, capturas y licencia MIT.
- Roadmap y reparto: [docs/fases.md](docs/fases.md) y [docs/proyecto-intermodular.md](docs/proyecto-intermodular.md).

Los datos de personas y eventos del seed son **ficticios**; la historia del centro es real y sus fuentes están citadas.

Repositorio público: [AdrianAymenProyectoIntermodular/web-proyect-IES-Ramon-Arcas](https://github.com/AdrianAymenProyectoIntermodular/web-proyect-IES-Ramon-Arcas).

**La API no es un mock:** el frontend lee y escribe siempre a través de `/api/v1`, que Nginx entrega a `backend/public/index.php` → `Router` → controladores → PDO → MariaDB. Lo que se publica en el panel es lo que aparece en la web; los tests de integración (`backend/tests/Integration`) lo comprueban contra el stack real.

## Por qué esta arquitectura

- **API-first** bajo `/api/v1`: el contrato JSON permite después un front público, un panel admin o ambos sin rehacer el dominio.
- **PHP sin framework + Composer**: control del ciclo request→respuesta (router, auth, repositorios) sin acoplar a un MVC pesado; Composer aporta autoload y PHPUnit.
- **MariaDB 11.4 LTS**: rama con mantenimiento predecible y compatibilidad MySQL habitual en hosting.
- **Nginx same-origin** (`/` frontend, `/api`, uploads; futuro `/admin`): cookies de sesión y CSRF sin pelear con CORS multi-origen. Puerto host: **8088**.
- **React + TypeScript + Vite** en `frontend/`: tipado estricto contra el contrato de la API, páginas cargadas bajo demanda y tests con Vitest + Testing Library.
- **Menú separado del contenido**, **archivos únicos** y **documentos reutilizables**: evita duplicar subidas y permite nuevas secciones sin endpoints ad hoc.
- **Personas + órganos + pertenencias**: una persona puede ser docente y miembro del consejo con cargos distintos, sin duplicar fichas.
- **Materias optativas + ofertas**: la materia (“Robótica”) no se clona cada curso; la oferta fija enseñanza, nivel y curso académico.

## Correspondencia memoria → API

| Sección web (memoria §6.2) | Recursos API |
|---|---|
| Inicio / contacto | `configuracion`, `avisos`, `noticias`, `POST /contacto` |
| Organización | `organos`, `personas`, `departamentos`, `paginas`, `documentos`, `menus` |
| Familias | `documentos`, `enlaces`, `paginas`, `contacto` |
| Enseñanzas | `ensenanzas`, `materias-optativas`, `ofertas-optativas` |
| Programas | `programas` (+ N:M departamentos) |
| Secretaría | `documentos` (categoría), `paginas`, `POST /solicitudes-secretaria` (cita previa y trámites; bandeja admin/secretaría) |
| SEO | `GET /sitemap.xml` (generado desde la BD, solo contenido publicado) |
| Noticias / calendario | `noticias`, `eventos`, `cursos-academicos` |

Nombres orientativos de la memoria vs tablas reales: `configuracion_centro` → `configuracion`; `solicitudes_secretaria` existe como tabla propia (migración `002`), separada de `contactos` (buzón de consultas, quejas y sugerencias); jerarquía `padre_id` en `menu_items`, no en `paginas`. Detalle en [docs/modelo-datos.md](docs/modelo-datos.md).

## Requisitos

- Docker y Docker Compose
- Node.js 20.19+ (o 22.12+) y npm para el frontend
- (Opcional en host) PHP 8.3+ y Composer para tests locales

## Arranque

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec php composer install
docker compose exec php php bin/migrate.php
docker compose exec php php bin/seed.php
```

Nginx publica la API en `http://localhost:8088/api/v1`.

Si el puerto 3307 del host ya está ocupado por otra base de datos, arranca con otro: `DB_HOST_PORT=3317 docker compose up -d` (solo afecta al acceso desde el host; los contenedores usan la red interna).

### Frontend

```bash
cd frontend
npm install
npm run dev      # http://localhost:5173 (proxy de /api a http://localhost:8088)
npm run build    # genera frontend/dist, que Nginx sirve en http://localhost:8088/
```

Detalles en [frontend/README.md](frontend/README.md). Si la API está en otro puerto: `VITE_API_PROXY=http://localhost:9000 npm run dev`.

Comprobar la API:

```bash
curl -s http://localhost:8088/api/v1/health
curl -s http://localhost:8088/api/v1/configuracion
curl -s http://localhost:8088/api/v1/noticias
```

### Smoke por sección del mapa

```bash
# Inicio / config (incluye intranet_url)
curl -s http://localhost:8088/api/v1/configuracion
# Navegación (árbol §6.2)
curl -s http://localhost:8088/api/v1/menus/principal
# Organización
curl -s http://localhost:8088/api/v1/organos
curl -s http://localhost:8088/api/v1/departamentos
curl -s http://localhost:8088/api/v1/paginas/quienes-somos
# Familias
curl -s "http://localhost:8088/api/v1/documentos?categoria=familias"
curl -s "http://localhost:8088/api/v1/enlaces?grupo=plataformas"
# Enseñanzas / optativas
curl -s http://localhost:8088/api/v1/ensenanzas
curl -s http://localhost:8088/api/v1/materias-optativas
# Programas
curl -s http://localhost:8088/api/v1/programas
# Noticias / eventos
curl -s http://localhost:8088/api/v1/noticias
curl -s http://localhost:8088/api/v1/eventos
# Secretaría (categoría de documentos)
curl -s "http://localhost:8088/api/v1/documentos?categoria=secretaria"
# Cita previa (público; 201 con acuse mínimo, 422 con errores por campo)
curl -s -X POST http://localhost:8088/api/v1/solicitudes-secretaria -H "Content-Type: application/json" \
  -d "{\"tipo\":\"cita_previa\",\"nombre\":\"Familia\",\"email\":\"familia@correo.example\",\"mensaje\":\"Entregar documentación\",\"consentimiento_privacidad\":true}"
# SEO
curl -s http://localhost:8088/sitemap.xml
```

Credenciales admin del seed: las de `ADMIN_EMAIL` / `ADMIN_PASSWORD` en `.env` (solo desarrollo).

### Flujo de login (CSRF)

```bash
# 1) Obtener cookie + CSRF
curl -c cookies.txt -s http://localhost:8088/api/v1/admin/csrf
# 2) Login con header X-CSRF-Token
curl -b cookies.txt -c cookies.txt -s -X POST http://localhost:8088/api/v1/admin/login \
  -H "Content-Type: application/json" \
  -H "X-CSRF-Token: <token>" \
  -d "{\"email\":\"admin@iesramonarcas.local\",\"password\":\"ChangeMe_DevOnly_123!\"}"
```

## Estructura

```
backend/       API PHP: public/, src/, routes/, bin/, database/ (migraciones, seed, PDFs demo),
               tests/, storage/, openapi.yaml (contrato), Dockerfile, composer.json
frontend/      Web React + TypeScript + Vite: src/ (sitio público y src/admin/), public/brand/
shared/        Lo que comparten ambas partes: fixtures/menu-principal.json (PHPUnit + Vitest)
infra/         Infraestructura común: nginx/default.conf (sirve /, /api y /storage)
docs/          Arquitectura, seguridad, modelo, permisos, fases, proyecto intermodular
docker-compose.yml, .env.example   Orquestación local (Nginx + PHP-FPM + MariaDB)
```

Regla: cada archivo vive en la parte a la que pertenece. Lo que usan las dos partes va en `shared/` o `infra/`, nunca dentro de la otra.

Si vienes de la estructura antigua (`api/`, `web/`, `docker/`): [docs/guia-reorganizacion.md](docs/guia-reorganizacion.md).

## Documentación

| Documento | Contenido |
|---|---|
| [AGENTS.md](AGENTS.md) | Normas para agentes / convenciones |
| [backend/openapi.yaml](backend/openapi.yaml) | Endpoints, esquemas, errores |
| [docs/arquitectura.md](docs/arquitectura.md) | Capas y decisiones |
| [docs/seguridad.md](docs/seguridad.md) | Controles y checklist |
| [docs/modelo-datos.md](docs/modelo-datos.md) | Tablas, relaciones y mapa memoria↔API |
| [docs/permisos.md](docs/permisos.md) | Matriz RBAC |
| [docs/fases.md](docs/fases.md) | Hitos y roadmap (fuera de OpenAPI) |
| [docs/proyecto-intermodular.md](docs/proyecto-intermodular.md) | Memoria (Proyecto 2), entregas, reparto, fuentes de la historia |
| [docs/guia-reorganizacion.md](docs/guia-reorganizacion.md) | Cómo actualizar tu copia local tras la reorganización en `backend/` y `frontend/` |
| [docs/memoria-modulos.md](docs/memoria-modulos.md) | Módulos implementados en E3–E4, endpoints, seed, tests y demo |
| [backend/README.md](backend/README.md) | Cómo añadir un endpoint |
| [frontend/README.md](frontend/README.md) | Frontend: estructura, scripts y cómo añadir una sección |

## Tests

Cada implementación nueva debe llevar sus tests y ejecutarlos antes de hacer commit ([AGENTS.md](AGENTS.md)).

```bash
# API (PHPUnit): unitarios + contrato OpenAPI + integración contra Nginx/PHP/MariaDB
docker compose exec php vendor/bin/phpunit
# Solo integración (fallan en vez de saltarse si la API no responde)
docker compose exec php vendor/bin/phpunit --group integration --fail-on-skipped

# Frontend (Vitest + Testing Library), lint, tipos y build
cd frontend
npm test
npm run lint
npm run typecheck
npm run build
```

Qué cubre cada capa:

| Suite | Qué comprueba |
|---|---|
| `backend/tests/Auth`, `Support`, `Seed` | RBAC, whitelist de `ORDER BY`, slugs y coherencia del seed (menú, módulos oficiales, datos ficticios) |
| `backend/tests/Contract` | Cada ruta de `routes/api.php` está en `openapi.yaml` y viceversa |
| `backend/tests/Integration` | 401/403 por rol, CSRF, mismo 404 para borrador e inexistente, panel → API pública, cita previa, sitemap |
| `frontend/src/**/*.test.ts(x)` | Páginas, formularios, panel por rol y auditoría WCAG 2.1 A/AA con axe-core |

La CI de GitHub ejecuta las tres: backend, frontend e integración (con `docker compose`).

## Capturas

Generadas con datos del seed sobre `http://localhost:8088` (`node docs/capturas/capturar.mjs`). Todas en [docs/capturas](docs/capturas/).

| Inicio | Inicio (móvil) | Cita previa (móvil) |
|---|---|---|
| ![Inicio](docs/capturas/inicio.png) | ![Inicio en móvil](docs/capturas/inicio-movil.png) | ![Cita previa en móvil](docs/capturas/secretaria-cita-previa-movil.png) |

| Programa con documento | Ciclo de Administración y Finanzas | Formulario de cita previa |
|---|---|---|
| ![Ficha de programa](docs/capturas/programa-detalle.png) | ![Ciclo AyF](docs/capturas/ciclo-administracion-finanzas.png) | ![Formulario de cita previa](docs/capturas/secretaria-formulario.png) |

| Panel: programas | Panel: solicitudes de secretaría | Noticias |
|---|---|---|
| ![Panel de programas](docs/capturas/panel-programas.png) | ![Panel de solicitudes](docs/capturas/panel-solicitudes.png) | ![Noticias](docs/capturas/noticias-listado.png) |

| Sellos de la portada | Historia (foto libre con atribución) | El rincón de pensar |
|---|---|---|
| ![Sellos](docs/capturas/inicio-sellos.png) | ![Historia](docs/capturas/historia.png) | ![Rincón de pensar](docs/capturas/familias-rincon-de-pensar.png) |

| Quiénes somos: instalaciones | Programas: carruseles por categoría | Grado Básico de Informática |
|---|---|---|
| ![Galería de instalaciones](docs/capturas/quienes-somos-instalaciones.png) | ![Carruseles de programas](docs/capturas/programas.png) | ![Grado Básico](docs/capturas/ensenanzas-fp-basica.png) |

Fotografías: solo instalaciones, sin personas, y con licencia libre o permiso; créditos en [frontend/public/img/CREDITOS.md](frontend/public/img/CREDITOS.md).

## Git y ramas

Repositorio: [AdrianAymenProyectoIntermodular/web-proyect-IES-Ramon-Arcas](https://github.com/AdrianAymenProyectoIntermodular/web-proyect-IES-Ramon-Arcas).

- Cada implementación se desarrolla en una rama `<nombre-integrante>-<nombre-de-la-implementacion>`.
- Los conflictos se resuelven en esa rama.
- Solo se integra en `main` cuando el trabajo de la rama está terminado.

## Producción (notas)

- Comprobar versión PHP/MariaDB del hosting y documentar desviaciones respecto a Docker.
- `SESSION_SECURE=true` detrás de HTTPS; rotar `ADMIN_PASSWORD`; no usar el seed de desarrollo.
- Si hay un balanceador o CDN delante, declarar su IP o rango CIDR en `TRUSTED_PROXIES` (`.env`); si no, el rate limit vería siempre la IP del proxy. Vacío = se usa la IP de la conexión y se ignora `X-Forwarded-For`.
- Backups de MariaDB + volumen de `backend/storage/uploads`.
- `APP_URL` debe ser la URL pública real: se usa para las URLs absolutas de `sitemap.xml`.

## Licencia

[MIT](LICENSE) © 2026 Adrián Rosel Martínez y Aymen Hadane El Mouadan.
