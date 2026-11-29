# Créditos de las imágenes

Reglas del proyecto para las fotos:
- Solo **instalaciones del centro, sin personas**. Si aparece alguien, la foto se recorta.
- Se guardan **sin metadatos** (EXIF/GPS).
- Solo con licencia libre o aportadas por el equipo con permiso.
- No se copian fotos de prensa, blogs ni directorios.

| Fichero | Contenido | Autoría / licencia | Tratamiento |
|---|---|---|---|
| `portada-fachada.jpg` | Fachada actual (avenida Juan Carlos I) con el relieve de Fisac | ⚠️ **Provisional: no es del equipo.** Imagen de internet de autoría desconocida, sin licencia verificada | Recortada la acera (aparecían peatones); 516×266 px. **Sustituir por una foto propia (o con permiso del centro) antes de publicar la web** |
| `historia-placa-fisac.jpg` | Placa del XXV aniversario (mayo de 2015) dedicada a Miguel Fisac | Foto del equipo del proyecto | Reducida a 960 px de ancho, sin metadatos |
| `instalaciones-atrio.jpg` | Atrio central con pasarelas | Foto del equipo del proyecto | Reducida a 960 px de ancho, sin metadatos |
| `instalaciones-patio.jpg` | Patio arbolado | Foto del equipo del proyecto | Reducida a 960 px de ancho, sin metadatos |
| `instalaciones-pistas.jpg` | Pistas deportivas | Foto del equipo del proyecto | Recortada la parte superior (había alumnado en la pista roja y operarios en la obra); 1280 px |
| `historia-fachada-fisac-2012.jpg` | Fachada del antiguo edificio de Fisac tras el terremoto (6-4-2012) | Raqui93, [CC BY-SA 3.0](https://creativecommons.org/licenses/by-sa/3.0/deed.es), [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:IES_Ram%C3%B3n_Arcas.JPG) | Reducida a 1280 px de ancho |

## Foto de portada

La portada usa las claves públicas `portada_imagen` (URL) y `portada_imagen_alt` (texto alternativo) de `configuracion`. El seed las rellena con `portada-fachada.jpg`.

Para cambiarla, en el panel o con `PATCH /api/v1/admin/configuracion` como admin, pon otra ruta propia (`/img/...` o `/storage/uploads/...`) o una URL `https://`. Si la clave queda vacía, se muestra el sol del logo.
