# Matriz de permisos

Denegación por defecto. Código: `App\Auth\Rbac`.

| Recurso | admin | editor | secretaria |
|---|---|---|---|
| usuarios | Sí | No | No |
| configuracion | Sí | No | No |
| paginas, menus, enlaces | Sí | Sí | No |
| noticias, eventos, cursos_academicos | Sí | Sí | No |
| ensenanzas, materias_optativas, ofertas_optativas | Sí | Sí | No |
| departamentos, personas, organos, programas, servicios | Sí | Sí | No |
| avisos | Sí | Sí | Sí |
| documentos, categorias_documentos, archivos | Sí | Sí | Sí |
| contactos | Sí | No | Sí |
| solicitudes_secretaria | Sí | No | Sí |

Lectura pública: sin sesión, solo contenido publicado/vigente. Escritura pública solo en `POST /contacto` y `POST /solicitudes-secretaria` (con rate limit por IP).

El panel (`frontend/src/admin/sections.ts`) solo enseña a cada rol las secciones que puede usar y lo lleva tras el login a la primera de ellas; es una copia de esta matriz para la interfaz, la autorización la sigue decidiendo el servidor. Los tests `backend/tests/Integration/PermisosTest.php` comprueban 401/403 por rol contra la API real.
