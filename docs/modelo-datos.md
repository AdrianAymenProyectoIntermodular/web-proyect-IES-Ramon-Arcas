# Modelo de datos

Migraciones fuente de verdad: `backend/database/migrations/001_init_schema.sql`, `002_entrega_fase2.sql` y `003_plan_estudios.sql` (aditivas: no modifican nada de 001).

## Entidades clave

- **usuarios** — cuentas del backoffice (no alumnado).
- **configuracion** — clave/valor + `publica` (equivalente a `configuracion_centro` de la memoria orientativa).
- **menus / menu_items** — árbol de navegación (`menu_items.padre_id`).
- **paginas / pagina_bloques** — contenido por bloques tipados (sin jerarquía padre-hijo).
- **noticias, avisos, eventos** — comunicación.
- **ensenanzas / modulos** — oferta educativa.
- **materias_plan** — plan de estudios de ESO y Bachillerato: una fila por materia (`curso`, `tipo`, grupo con `grupo_periodos` y `grupo_elegir`, `periodos`); FK a `ensenanzas` con `ON DELETE CASCADE`; la rellena el seed desde `DemoContent::planEstudios()`.
- **materias_optativas / ofertas_optativas** — catálogo vs oferta por nivel y curso.
- **departamentos / personas / persona_departamento** — organización docente.
- **organos / organo_miembros** — equipo directivo, consejo, claustro, CCP…
- **programas / programa_departamento** — planes del centro; `documento_ref_id` → `documentos` (PDF adjunto reutilizable).
- **categorias_documentos / documentos / archivos** — descargas reutilizables.
- **servicios** — biblioteca, etc.
- **contactos** — buzón tipado: consulta, sugerencia, queja y «rincón de pensar».
- **solicitudes_secretaria** — cita previa y trámites (matrícula, certificado, título…), con fecha/franja preferida, notas internas y quién la atendió.
- **cursos_academicos, rate_limits, audit_log**.

## Correspondencia con la memoria orientativa (§6.3)

La memoria del proyecto intermodular propone entidades orientativas; el diseño final las cubre así:

| Memoria (orientativo) | Implementación | Motivo |
|---|---|---|
| `paginas` con `padre_id` | Jerarquía en `menu_items.padre_id`; `paginas` es contenido plano + bloques | Cumple «menú ≠ contenido»: la IA de navegación no se mezcla con el cuerpo editorial |
| `documentos` reutilizables | `archivos` (fichero único) + `documentos` (metadatos/categoría/vínculos) | Una subida sirve en varias secciones; categorías `institucional`, `familias`, `horarios`, `secretaria` y `programa` |
| `departamentos` N:M `programas` | `programa_departamento` | Relación explícita |
| `noticias` | `noticias` | Directo |
| `personas` (por tipo) | `personas` + `organos` / `organo_miembros` (cargo en el vínculo) | Una persona puede pertenecer a varios órganos sin duplicar ficha |
| `ensenanzas` / `materias_optativas` | `ensenanzas`, `materias_optativas`, `ofertas_optativas` | Materia de catálogo ≠ oferta por nivel/curso |
| `configuracion_centro` | `configuracion` (clave/valor, `publica`) | Incluye `intranet_url`, contacto, localización |
| `programas` con documento adjunto opcional | `programas.documento_ref_id` → `documentos` | El PDF de un programa es un documento más (categoría `programa`), no una subida aparte. `documento_id` → `archivos` se conserva por compatibilidad |
| `solicitudes_secretaria` | `solicitudes_secretaria` (`tipo` + `estado` pendiente/en_curso/finalizado + `notas_internas` + `atendido_por`) | Mismo patrón de estados que la intranet. Separada de `contactos` porque guarda datos distintos (fecha, franja, teléfono) y solo la ven secretaría y admin |

### Texto sugerido para la memoria de módulo

> El modelo de datos respeta los principios de la memoria orientativa (3FN, menú separado del contenido, documentos reutilizables, N:M programas–departamentos). La jerarquía de navegación vive en `menu_items.padre_id`, no en `paginas`, para no acoplar el árbol de menú al contenido editorial. La configuración del centro es una tabla clave/valor (`configuracion`) con clave pública `intranet_url` como único puente hacia la intranet. Las solicitudes de cita previa y trámites viven en `solicitudes_secretaria` con el mismo flujo de estado que la intranet (pendiente → en_curso → finalizado); el buzón de consultas, quejas y sugerencias usa `contactos` con ese mismo patrón.

## Normalización

Objetivo 3FN. Excepciones documentadas:

- `pagina_bloques.contenido_json`: estructura variable por `tipo` (texto/imagen/documentos/enlaces).
- `configuracion.valor`: texto libre tipado por convención de clave.

## Visibilidad en relaciones

Un listado público no debe devolver hijos en borrador (p. ej. documentos de una enseñanza solo si el documento está publicado).
