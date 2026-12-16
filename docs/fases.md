# Fases y roadmap

## Fases del proyecto intermodular

La memoria (§5.14) solo reparte por fases el contenido de la intranet. Por acuerdo del equipo, la web sigue las **mismas cuatro fases y fechas de entrega**, con el contenido equivalente. El punto actual, el procedimiento de cada fase y lo que falta están en [AGENTS.md](../AGENTS.md#fases-del-proyecto-punto-actual-y-qué-falta); el resumen de los apartados globales de la memoria, en [proyecto-intermodular.md](proyecto-intermodular.md#procedimiento-global-de-cada-fase).

| Fase | Contenido en la web | Hitos / entregas internas | Estado |
|---|---|---|---|
| 1 — Cimientos | Modelo de datos, Docker, API + OpenAPI, auth del panel + CSRF + RBAC, documentación | H1–H5 API, E1 | Hecha (tag `Entrega1`) |
| 2 — Núcleo funcional | Secciones §6.2, modelo §6.3, backoffice/SEO/WCAG §6.4, enlace a la intranet §7 | H5 front–H7, E2–E4, cierre fase 2 | Hecha (tag `Entrega2`) |
| 3 | PENDIENTE DE DEFINIR | — | — |
| 4 | PENDIENTE DE DEFINIR (previsiblemente con la documentación técnica final, como en la intranet) | — | — |

Cada fase se cierra con el procedimiento de la memoria §8.2 (ver AGENTS.md), todos los tests en verde y un tag `EntregaN` sobre `main`.

## Hitos de implementación

| Hito | Contenido | Estado |
|---|---|---|
| H1 | Docker, migraciones, router, health, OpenAPI base, docs | Hecho |
| H2 | Auth, CSRF, RBAC, usuarios, rate limit | Hecho |
| H3 | Archivos, documentos, páginas, menús, noticias (recorrido API) | Hecho |
| H4 | Enseñanzas, optativas, departamentos, personas/órganos, programas | Hecho |
| H5 API | Eventos, avisos, servicios, contactos, OpenAPI completo | Hecho |
| H5 front | Scaffold React + Vite + TypeScript del sitio público, servido por Nginx | Hecho (E2) |
| H6 front | Secciones restantes del sitio público y panel admin | Hecho (E3–E4) |
| H7 | Solicitudes de secretaría, `sitemap.xml`, documento en programas, CRUD de programas, tests de integración, WCAG, capturas | Hecho (cierre fase 2) |

## Entregas de la web pública

Detalle y reparto en [proyecto-intermodular.md](proyecto-intermodular.md).

| Entrega | Contenido | Estado |
|---|---|---|
| E1 | API H1–H5 + OpenAPI + documentación (tag `Entrega1`) | Hecha |
| E2 | Frontend: identidad, menú responsive, Inicio + eventos, departamentos, historia, órganos, contacto; seed de demostración; tests PHPUnit + Vitest | Hecha |
| E3 | Enseñanzas, Programas, Familias, documentos, horarios y calendario | Hecha |
| E4 | Noticias, Secretaría, panel admin, revisión WCAG, capturas | Hecha |
| Cierre fase 2 | Cita previa + bandeja de secretaría, `sitemap.xml`, CRUD de programas, Equipos docentes, ciclo AyF, tests de integración, axe-core, capturas, LICENSE | Hecha (rama `Adrian-entrega-fase2`) |

Cada entrega interna se cierra con todos los tests en verde. Los tags `EntregaN` van por **fase**, no por entrega interna: `Entrega1` = Fase 1 (E1), `Entrega2` = Fase 2 (E2–E4 + cierre).

## Fuera de v1 (no van en `backend/openapi.yaml` paths)

- Preinscripciones / admisión tramitada
- Agenda de huecos de cita previa (hoy la solicitud indica fecha y franja preferidas y secretaría confirma por correo)
- Búsqueda global
- Galerías dedicadas
- Export iCalendar
- Auditoría avanzada consultable
- FAQ como recurso propio

Cuando se necesiten, se documentan aquí y luego se añaden al OpenAPI **al implementarlos**.
