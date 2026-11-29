# Capturas de pantalla

Generadas con el seed de demostración sobre el stack Docker (`http://localhost:8088`), en escritorio (1280×800) y móvil (390×844). Las que se enlazan desde el README raíz están marcadas.

| Fichero | Ruta |
|---|---|
| `inicio.png` (README), `inicio-movil.png` (README) | `/` |
| `noticias-listado.png` (README), `noticia-detalle.png` | `/noticias`, `/noticias/:slug` |
| `ensenanzas-eso.png`, `ensenanzas-fp.png`, `ensenanzas-fp-basica.png` | `/ensenanzas/eso`, `/ensenanzas/fp`, `/ensenanzas/fp-basica-informatica-comunicaciones` |
| `ciclo-administracion-finanzas.png` (README) | `/ensenanzas/administracion-finanzas` |
| `programas.png` (README, carruseles), `programa-detalle.png` (README) | `/programas`, `/programas/erasmus-plus` |
| `familias-documentos.png`, `familias-equipos-docentes.png`, `familias-rincon-de-pensar.png` (README) | `/familias/documentos`, `/familias/equipos-docentes`, `/familias/rincon-de-pensar` |
| `inicio-sellos.png` (README), `historia.png` (README), `quienes-somos-instalaciones.png` (README) | `/` (sellos), `/organizacion/historia`, `/organizacion/quienes-somos` |
| `secretaria-cita-previa.png`, `secretaria-formulario.png` (README), `secretaria-cita-previa-movil.png` (README) | `/secretaria/cita-previa` |
| `contacto.png` | `/contacto` |
| `panel-login.png`, `panel-noticias.png`, `panel-programas.png` (README), `panel-documentos.png`, `panel-solicitudes.png` (README) | `/admin/*` |

## Regenerarlas

Con el stack levantado, migrado y con seed, y el front compilado:

```powershell
cd frontend; npm run build; cd ..
node docs/capturas/capturar.mjs
```

El script usa Edge o Chrome en modo headless mediante el protocolo DevTools, sin dependencias. Inicia sesión en el panel con `ADMIN_EMAIL`/`ADMIN_PASSWORD` del `.env` local, que nunca se guardan en el repositorio. Opciones: `--base http://localhost:8088` y `--browser "ruta\al\navegador.exe"`.
