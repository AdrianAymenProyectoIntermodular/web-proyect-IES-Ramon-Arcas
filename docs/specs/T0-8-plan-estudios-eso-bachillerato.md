# T0-8 — Plan de estudios de ESO y Bachillerato

| Campo | Valor |
|---|---|
| Tarea | T0-8 (cierre de la Fase 2; ampliación pedida por Adrián el 17-12-2026) |
| Responsable | Adrián |
| Estado de la spec | Implementada (17-12-2026) |
| Relacionada | [T0-4](T0-4-datos-fp.md) (mismos criterios de fuentes oficiales para la FP) |

## 1. Problema

Las fichas `/ensenanzas/eso` y `/ensenanzas/bachillerato` solo muestran requisitos, duración y salidas. No dicen qué materias se estudian en cada curso, ni cuáles son comunes y cuáles optativas, ni qué modalidades de Bachillerato imparte el centro. Las optativas del seed (Robótica, Astronomía, Teatro, Fotografía, Ajedrez, Cultura científica) son inventadas y no existen en el currículo de la Región de Murcia.

## 2. Objetivo

Publicar el plan de estudios oficial: ESO de 1.º a 4.º y las dos modalidades de Bachillerato que imparte el centro, con sus materias comunes, de modalidad u opción y optativas, y los periodos semanales. Sustituir las optativas inventadas por las reales.

## 3. Fuentes (consultadas el 17-12-2026)

| Id | Fuente | Qué aporta |
|---|---|---|
| E1 | Decreto 235/2022, de 7 de diciembre, currículo de la ESO en la Región de Murcia (BORM n.º 283, 9-12-2022): <https://www.borm.es/services/anuncio/ano/2022/numero/6346/pdf?id=813663>. Arts. 11 y 13 y Anexo I (4.º ESO) | Materias por curso y periodos de 4.º |
| E2 | Decreto 158/2024, de 1 de agosto, que modifica el anterior (BORM n.º 181, 5-08-2024): <https://www.borm.es/borm/documento?obj=anu&id=829230>. Art. 11.6 y Anexo I (1.º–3.º) | Periodos de 1.º–3.º y la optativa de 3.º «La Constitución Española y la Unión Europea» |
| B1 | Decreto 251/2022, de 22 de diciembre, currículo de Bachillerato en la Región de Murcia (BORM n.º 296, 24-12-2022): <https://www.borm.es/services/anuncio/ano/2022/numero/6755/pdf?id=814198>. Anexo I | Materias y periodos de 1.º y 2.º por modalidad. No se ha encontrado ninguna modificación posterior |
| C1 | Web de orientación del centro: [ESO](https://sites.google.com/iesramonarcas.es/orientacion/eso) y [Bachillerato](https://sites.google.com/prod/iesramonarcas.es/orientacion/bachillerato) | El centro imparte **Ciencias y Tecnología** y **Humanidades y Ciencias Sociales** («se oferta de manera completa en nuestro centro»). Artes y General se cursan en otros institutos de Lorca. La segunda lengua extranjera es el francés. Las optativas que lista coinciden con las de E1, E2 y B1 |

## 4. Requisitos

- **RF-1** `ensenanzas`: se mantienen `eso` y `bachillerato` (rutas fijas en `routes.tsx`). Se añaden `bachillerato-ciencias-tecnologia` y `bachillerato-humanidades-ciencias-sociales` (`tipo = 'bachillerato'`). `orden` sigue siendo consecutivo: eso 1, bachillerato 2, las dos modalidades 3 y 4, y la FP de 5 a 8, en el orden actual. Textos de §6.
- **RF-2** Nueva tabla `materias_plan` (migración aditiva `003_plan_estudios.sql`):

  | Columna | Tipo | Notas |
  |---|---|---|
  | `id` | INT UNSIGNED PK AI | |
  | `ensenanza_id` | INT UNSIGNED NOT NULL | FK → `ensenanzas(id)` ON DELETE CASCADE |
  | `curso` | VARCHAR(10) NOT NULL | `1ESO` … `4ESO`, `1BACH`, `2BACH` |
  | `tipo` | ENUM('comun','modalidad','opcion','optativa','tutoria') NOT NULL | |
  | `grupo_es` / `grupo_en` | VARCHAR(160) NOT NULL / NULL | Rótulo del grupo («Materias comunes», «Tres materias a elegir»…) |
  | `grupo_periodos` | TINYINT UNSIGNED NOT NULL | Periodos semanales que suma el grupo |
  | `grupo_elegir` | TINYINT UNSIGNED NULL | Cuántas materias del grupo se eligen; NULL = todas o regla del rótulo |
  | `nombre_es` / `nombre_en` | VARCHAR(200) NOT NULL / NULL | |
  | `periodos` | TINYINT UNSIGNED NULL | Periodos semanales de la materia |
  | `orden` | INT NOT NULL | Orden dentro de la enseñanza (curso → grupo → materia) |

  Índice `(ensenanza_id, curso, orden)`.
- **RF-3** `GET /api/v1/ensenanzas/{slug}/materias` (público, enseñanza publicada; 404 si no existe o no está publicada) → `{"data": [{id, curso, tipo, grupo_es, grupo_en, grupo_periodos, grupo_elegir, nombre_es, nombre_en, periodos, orden}]}` ordenado por `orden`. Router fino en `EnsenanzasController::publicMaterias`, mismo patrón que `publicModulos`. Documentado en `backend/openapi.yaml` (lo exige `OpenApiRoutesTest`).
- **RF-4** `DemoContent::planEstudios()` es la **única fuente** de §5: lista de `{ensenanza_slug, curso, grupos: [{tipo, grupo_es, grupo_en, periodos, elegir, materias: [{nombre_es, nombre_en, periodos}]}]}`. `bin/seed.php` borra y reinserta `materias_plan` de las enseñanzas del seed (igual que `modulos`).
- **RF-5** Optativas reales: `DemoContent::materiasOptativas()` y `ofertasOptativas()` **se derivan** de `planEstudios()`: todas las materias de `tipo = 'optativa'` salvo «Otra materia de modalidad», con `slug = Slug::from(nombre_es)` (único), descripciones `null`, y oferta en `eso` (niveles `3ESO`, `4ESO`) o `bachillerato` (`1BACH`, `2BACH`; una sola oferta para las dos modalidades). Las seis optativas inventadas pasan a `retirados()['materias_optativas']` y el seed las **archiva**. Antes de insertar las ofertas del curso 2, el seed borra las ofertas de ese curso (son datos del seed).
- **RF-6** Ficha de enseñanza (`EnsenanzaPage`): si hay materias, sección «Plan de estudios» con un bloque por curso («1.º ESO»…, «1.º Bachillerato», «2.º Bachillerato»); dentro, un subbloque por grupo con su rótulo, «elige N» cuando `grupo_elegir` no es NULL y «N periodos semanales»; cada materia con sus periodos. La sección «Módulos profesionales» de la FP no cambia.
- **RF-7** Ficha `/ensenanzas/bachillerato`: sección «Modalidades en el centro» con enlaces a las dos modalidades (`getEnsenanzas('bachillerato')` sin la propia).
- **RF-8** Menú: bajo «Bachillerato» no se añaden entradas (las modalidades se alcanzan desde la ficha).
- **RNF-1** Sin dependencias nuevas. Sin panel de edición de `materias_plan` (se gestiona desde el seed; el panel queda para W3-02, bloqueada).
- **RNF-2** Accesibilidad: encabezados jerárquicos (h2 «Plan de estudios», h3 curso, h4 grupo), listas reales, sin depender del color.

## 5. Datos (transcritos de E1, E2 y B1)

Periodos semanales. «SLE» = Segunda Lengua Extranjera (Francés en el centro, C1).

### 5.1 ESO — 1.º, 2.º y 3.º (E1 art. 11; E2 Anexo I). Total 30 por curso

| Grupo (tipo · elegir · periodos) | 1.º | 2.º | 3.º |
|---|---|---|---|
| Materias comunes (comun · — · 27/27/27) | Biología y Geología 3 · Educación Física 2 · Educación Plástica, Visual y Audiovisual 2 · Geografía e Historia 3 · Lengua Castellana y Literatura 4 · Lengua Extranjera (Inglés) 4 · Matemáticas 4 · Tecnología y Digitalización 3 · Religión / Atención Educativa 2 | Educación en Valores Cívicos y Éticos 1 · Educación Física 2 · Educación Plástica, Visual y Audiovisual 2 · Física y Química 3 · Geografía e Historia 3 · Lengua Castellana y Literatura 4 · Lengua Extranjera (Inglés) 4 · Matemáticas 4 · Música 2 · Religión / Atención Educativa 2 | Biología y Geología 3 · Educación Física 2 · Física y Química 2 · Geografía e Historia 3 · Lengua Castellana y Literatura 4 · Lengua Extranjera (Inglés) 4 · Matemáticas 4 · Música 2 · Tecnología y Digitalización 2 · Religión / Atención Educativa 1 |
| «Segunda lengua extranjera o refuerzo» (comun · 1 · 2) — solo 1.º y 2.º | SLE (Francés) 2 · Refuerzo de la Competencia en Comunicación Lingüística 2 | ídem | — |
| «Una materia optativa a elegir» (optativa · 1 · 2) — solo 3.º | — | — | Artes Escénicas y Danza · Comunicación Audiovisual · Cultura Clásica · Digitalización Creativa · Emprendimiento Personal y Social · La Constitución Española y la Unión Europea · SLE (Francés); 2 cada una |
| Tutoría (tutoria · — · 1) | Tutoría 1 | Tutoría 1 | Tutoría 1 |

Rótulo del grupo de refuerzo: indicar en `grupo_es` «Segunda lengua extranjera o, a propuesta del equipo docente, refuerzo».

### 5.2 ESO — 4.º (E1 art. 13 y Anexo I). Total 30

| Grupo (tipo · elegir · periodos) | Materias (periodos) |
|---|---|
| Materias comunes (comun · — · 14) | Educación Física 2 · Geografía e Historia 3 · Lengua Castellana y Literatura 4 · Lengua Extranjera (Inglés) 4 · Religión / Atención Educativa 1 |
| Matemáticas (comun · 1 · 4) | Matemáticas A 4 · Matemáticas B 4 |
| Tres materias a elegir (opcion · 3 · 9) | Biología y Geología · Digitalización · Economía y Emprendimiento · Expresión Artística · Física y Química · Formación y Orientación Personal y Profesional · Latín · Música · SLE (Francés) · Tecnología; 3 cada una |
| Proyecto de investigación (optativa · 1 · 2) | Creaciones Audiovisuales y Plásticas · Creaciones Escénico-Musicales · Educación Financiera y Consumo Responsable · El Mundo Clásico: Lenguaje, Historia y Patrimonio · Filosofía, Retórica y Argumentación · Investigación Científica e Innovación Tecnológica; 2 cada una |
| Tutoría (tutoria · — · 1) | Tutoría 1 |

### 5.3 Bachillerato — comunes y optativas (B1 Anexo I). Iguales en las dos modalidades. Total 31 por curso

| Grupo (tipo · elegir · periodos) | 1.º | 2.º |
|---|---|---|
| Materias comunes (comun · — · 15) | Educación Física 2 · Filosofía 3 · Lengua Castellana y Literatura I 5 · Lengua Extranjera I (Inglés) 4 · Religión / Atención Educativa 1 | Historia de España 4 · Historia de la Filosofía 3 · Lengua Castellana y Literatura II 3 · Lengua Extranjera II (Inglés) 4 · Religión / Atención Educativa 1 |
| «Optativas: una de 4 periodos o dos de 2» (optativa · — · 4) | 4 periodos: SLE I (Francés), Otra materia de modalidad. 2 periodos: Anatomía Aplicada, Digitalización y Ofimática, Finanzas Responsables, Herencia y Mitología Clásicas, Música, Espectáculo y Comunicación | 4 periodos: Fundamentos de Administración y Gestión, Otra materia de modalidad, SLE II (Francés). 2 periodos: Digitalización y Programación, Electrotecnia, Imagen Digital, Imagen y Sonido, Nuevos Medios Audiovisuales, Pervivencia Clásica y Mitología, Producción e Interpretación Musical, Psicología |

### 5.4 Bachillerato — materias de modalidad (B1 Anexo I)

| Modalidad · curso | Una obligatoria (modalidad · 1 · 4) | Dos a elegir (modalidad · 2 · 8), 4 cada una |
|---|---|---|
| Ciencias y Tecnología · 1.º | Matemáticas I | Biología, Geología y Ciencias Ambientales · Dibujo Técnico I · Física y Química · Tecnología e Ingeniería I |
| Ciencias y Tecnología · 2.º | Matemáticas II · Matemáticas Aplicadas a las Ciencias Sociales II | Biología · Dibujo Técnico II · Física · Geología y Ciencias Ambientales · Química · Tecnología e Ingeniería II |
| Humanidades y CC. SS. · 1.º | Latín I · Matemáticas Aplicadas a las Ciencias Sociales I | Economía · Griego I · Historia del Mundo Contemporáneo · Latín I · Literatura Universal · Matemáticas Aplicadas a las Ciencias Sociales I |
| Humanidades y CC. SS. · 2.º | Latín II · Matemáticas Aplicadas a las Ciencias Sociales II | Empresa y Diseño de Modelos de Negocio · Geografía · Griego II · Historia del Arte · Latín II · Matemáticas Aplicadas a las Ciencias Sociales II |

En Ciencias y Tecnología 1.º el grupo obligatorio tiene una sola materia (`grupo_elegir = 1`). La materia elegida como obligatoria no puede repetirse entre las «dos a elegir»: rótulo del grupo «Dos materias a elegir (distintas de la obligatoria)».

### 5.5 Nombres en inglés

El implementador traduce con el vocabulario de esta lista y mantiene el mismo término en todas las apariciones: Biology and Geology · Civic and Ethical Values · Physical Education · Visual and Audiovisual Arts · Physics and Chemistry · Geography and History · Spanish Language and Literature · Foreign Language (English) · Mathematics · Music · Religion / Alternative Studies · Second Foreign Language (French) · Linguistic Communication Support · Technology and Digitalisation · Tutorial · Performing Arts and Dance · Audiovisual Communication · Classical Culture · Creative Digitalisation · Personal and Social Entrepreneurship · The Spanish Constitution and the European Union · Mathematics A/B · Digitalisation · Economics and Entrepreneurship · Artistic Expression · Personal and Career Guidance · Latin · Technology · Research Project (grupo) · Audiovisual and Visual Arts Creation · Stage and Music Creation · Financial Education and Responsible Consumption · The Classical World: Language, History and Heritage · Philosophy, Rhetoric and Argumentation · Scientific Research and Technological Innovation · Philosophy · History of Spain · History of Philosophy · Applied Anatomy · Digitalisation and Office Software · Responsible Finance · Classical Heritage and Mythology · Music, Performance and Communication · Fundamentals of Administration and Management · Digitalisation and Programming · Electrical Engineering · Digital Imaging · Image and Sound · New Audiovisual Media · Classical Legacy and Mythology · Music Production and Performance · Psychology · Another subject from the track · Biology, Geology and Environmental Sciences · Technical Drawing I/II · Technology and Engineering I/II · Biology · Physics · Geology and Environmental Sciences · Chemistry · Mathematics Applied to Social Sciences I/II · Economics · Greek I/II · Contemporary World History · World Literature · Business and Business Model Design · Geography · Art History. Los números romanos se conservan (Latin I).

## 6. Textos de las enseñanzas

| slug | titulo_es / titulo_en | requisitos_es | duracion_es / duracion_en | salidas_es |
|---|---|---|---|---|
| `eso` | sin cambios | sin cambios | `4 cursos, presencial` / `4 years, on-site` | sin cambios |
| `bachillerato` | sin cambios | «Título de Graduado en Educación Secundaria Obligatoria. El centro imparte las modalidades de Ciencias y Tecnología y de Humanidades y Ciencias Sociales; las de Artes y General se cursan en otros institutos de Lorca.» | `2 cursos, presencial` / `2 years, on-site` | sin cambios |
| `bachillerato-ciencias-tecnologia` | Bachillerato de Ciencias y Tecnología / Baccalaureate in Science and Technology | «Título de Graduado en Educación Secundaria Obligatoria.» | `2 cursos, presencial` / `2 years, on-site` | «Grados universitarios de ciencias, ciencias de la salud e ingeniería y arquitectura, y ciclos de Formación Profesional de grado superior.» |
| `bachillerato-humanidades-ciencias-sociales` | Bachillerato de Humanidades y Ciencias Sociales / Baccalaureate in Humanities and Social Sciences | «Título de Graduado en Educación Secundaria Obligatoria.» | `2 cursos, presencial` / `2 years, on-site` | «Grados universitarios de artes y humanidades y de ciencias sociales y jurídicas, y ciclos de Formación Profesional de grado superior.» |

Los textos en inglés de las dos modalidades: traducción directa de los anteriores.

## 7. Casos límite

| Caso | Comportamiento |
|---|---|
| Enseñanza sin materias (FP) | `GET …/materias` → `{"data": []}`; la ficha no muestra «Plan de estudios» |
| Slug inexistente o archivado | 404 `not_found` |
| BD existente con las optativas inventadas | el seed las archiva y borra sus ofertas del curso 2; dejan de verse en `/ensenanzas/optativas` |
| Ejecutar el seed dos veces | mismo resultado (idempotente) |
| Migración 003 sobre BD existente | solo crea la tabla; `bin/migrate.php` no la reaplica |

## 8. Pruebas

- **Seed** (`DemoContentTest`):
  - `testPlanEstudiosSumaLosPeriodosOficiales`: por enseñanza y curso, la suma de `periodos` de los grupos es 30 en ESO y 31 en Bachillerato.
  - `testGruposConEleccionCuadran`: en todo grupo con `elegir` y materias de igual periodo, `elegir × periodo = periodos del grupo`; en grupos sin `elegir` de tipo `comun` o `tutoria`, la suma de sus materias es igual a los periodos del grupo.
  - `testPlanEstudiosCubreCursosYModalidades`: `eso` tiene `1ESO…4ESO`; las dos modalidades tienen `1BACH` y `2BACH`; `bachillerato` (portada) no tiene materias.
  - `testOptativasDerivadasDelPlan`: `materiasOptativas()` no contiene ninguno de los seis slugs inventados, todos sus slugs son únicos y válidos, y cada oferta apunta a `eso` o `bachillerato` con nivel `3ESO`, `4ESO`, `1BACH` o `2BACH`; incluye `la-constitucion-espanola-y-la-union-europea`.
  - Ajuste de los tests de orden y de oferta que dependían de las optativas o de los `orden` antiguos.
- **Contrato**: `OpenApiRoutesTest` en verde con la ruta nueva.
- **Integración** (`FlujosPublicosTest`, grupo `integration`): `GET /api/v1/ensenanzas/eso/materias` → 200 con al menos 40 filas, la primera de curso `1ESO`; `GET /api/v1/ensenanzas/no-existe/materias` → 404.
- **Frontend** (Vitest, `modules.test.tsx`): la ficha de ESO muestra los h3 «1.º ESO»…«4.º ESO», el grupo «Tres materias a elegir» con «elige 3» y una materia con «3 periodos»; la ficha de `bachillerato` enlaza a las dos modalidades; una ficha de FP sigue mostrando «Módulos profesionales» y no «Plan de estudios». `a11y.test.tsx` sin violaciones en la ficha de ESO.
- **Suite**: `docker compose exec -T php vendor/bin/phpunit`, `--group integration`, y en `frontend`: `npm test`, `npm run lint`, `npm run typecheck`, `npm run build`.

## 9. Fuera de alcance / no verificable

- Qué optativas abre el centro cada curso (depende de la matrícula y no es público): la web publica las que el currículo obliga o permite y el centro lista en C1.
- Programa bilingüe (SELE) y programa PHI con el Conservatorio: el centro los describe en C1, pero no se modelan aquí (propuesta para otra tarea).
- Programa de diversificación curricular (3.º y 4.º ESO): no se modela.
- Edición de `materias_plan` desde el panel (W3-02).

## 10. Diseño técnico

| Archivo | Cambio |
|---|---|
| `backend/database/migrations/003_plan_estudios.sql` | Nuevo: tabla `materias_plan` |
| `backend/database/seed/DemoContent.php` | `ensenanzas()` (RF-1, §6), `planEstudios()` (§5), `materiasOptativas()`/`ofertasOptativas()` derivadas (RF-5), `retirados()['materias_optativas']` |
| `backend/bin/seed.php` | Inserción de `materias_plan`; archivado de optativas retiradas; borrado de ofertas del curso 2 antes de insertar |
| `backend/src/Controllers/EnsenanzasController.php`, `backend/routes/api.php`, `backend/openapi.yaml` | `publicMaterias` y su ruta |
| `frontend/src/api/types.ts`, `frontend/src/api/endpoints.ts` | Tipo `MateriaPlan` y `getMaterias(slug)` |
| `frontend/src/pages/ensenanzas/EnsenanzaPage.tsx` (+ `PlanEstudios.tsx` nuevo) | RF-6, RF-7 |
| `frontend/src/lib/` (o junto a la página) | `agruparPlan(materias)` puro y `etiquetaCurso('1ESO') → '1.º ESO'` |
| Tests | §8 |
| `docs/memoria-modulos.md`, `docs/modelo-datos.md`, `docs/seguimiento.md` | Sección de ESO y Bachillerato con fuentes; tabla nueva; tarea T0-8 |

Orden: migración y seed con sus tests → API y contrato → front → docs.
