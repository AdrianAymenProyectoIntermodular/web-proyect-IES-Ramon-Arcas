# Créditos de las imágenes

Regla del proyecto: solo fotografías de las **instalaciones del centro, sin personas**, y solo con licencia libre o con permiso expreso de su autor o del centro. No se copian fotos de prensa, blogs ni directorios.

| Fichero | Contenido | Autor | Licencia | Origen | Cambios |
|---|---|---|---|---|---|
| `historia-fachada-fisac-2012.jpg` | Fachada del antiguo edificio de Fisac tras el terremoto (6-4-2012) | Raqui93 | [CC BY-SA 3.0](https://creativecommons.org/licenses/by-sa/3.0/deed.es) | [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:IES_Ram%C3%B3n_Arcas.JPG) | Versión reducida a 1280 px de ancho |

## Foto de portada

La portada muestra una foto actual del centro si la clave pública `portada_imagen` de `configuracion` tiene una URL, con `portada_imagen_alt` como texto alternativo. Si está vacía, se muestra el sol del logo.

Para añadirla:

1. Haz una foto del edificio sin personas, o consigue una del centro con permiso.
2. Sube el fichero en el panel o ponlo en `frontend/public/img/`.
3. Actualiza las dos claves (`PATCH /api/v1/admin/configuracion` como admin).
4. Añade una fila en esta tabla.
