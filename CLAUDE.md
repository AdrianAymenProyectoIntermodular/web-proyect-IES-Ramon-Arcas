# CLAUDE.md — Web pública

Normas del repositorio, fases y punto actual (léelo al empezar):

@AGENTS.md

## Contexto del equipo

- Proyecto de **Adrián** (usuario principal de las sesiones) y **Aymen**. El reparto aprobado está en [docs/seguimiento.md](docs/seguimiento.md): la IA trabaja por defecto en tareas de Adrián y **no implementa tareas de Aymen** sin petición explícita.
- La intranet es otro repositorio independiente (no compartir BD, sesión ni login).

## Estado y forma de trabajar

1. Estado de las tareas: [docs/seguimiento.md](docs/seguimiento.md). Fases y punto actual: `AGENTS.md`.
2. Desarrollo **SDD**: spec en `docs/specs/<ID>-<nombre>.md` (requisitos, contratos, criterios de aceptación, pruebas y diseño técnico) antes de programar. Cambios de requisitos → primero la spec.
3. Una tarea solo pasa a `COMPLETADA` con PHPUnit (incluida integración), Vitest, lint, typecheck y build en verde según lo que toque; registrar las pruebas en el seguimiento.
4. No hacer commits ni push sin que Adrián lo pida.
