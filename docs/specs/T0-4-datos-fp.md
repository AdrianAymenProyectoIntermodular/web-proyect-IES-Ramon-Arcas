# T0-4 — Datos de FP verificados (oferta, modalidad, cursos y horas)

| Campo | Valor |
|---|---|
| Tarea | T0-4 (cierre formal de la Fase 2) |
| Responsable | Adrián |
| Estado de la spec | Implementada (17-12-2026); criterio aprobado en el plan del 16-12-2026, datos pendientes del visto bueno de Adrián |
| Requisitos de origen | `docs/seguimiento.md` (criterio de T0-4), `docs/memoria-modulos.md` §9.2 («Pendiente de verificar») |

## 1. Problema

El seed (`DemoContent::ensenanzas()` y `DemoContent::modulos()`) publica los cuatro ciclos de FP del centro con los **planes LOE anteriores** (horas del currículo estatal, módulos FOL, EIE y FCT). Desde el curso 2024/2025 la Región de Murcia aplica la nueva ordenación de la FP (Ley Orgánica 3/2022, RD 659/2023): cambian módulos, horas y su reparto por curso. La memoria (§9.2) deja estos datos como «pendiente de verificar».

## 2. Objetivo

Que cada dato de FP del seed y de la memoria esté contrastado con una fuente oficial de la Región de Murcia, o marcado como no verificable.

## 3. Fuentes oficiales consultadas (17-12-2026)

| Id | Fuente | Qué aporta |
|---|---|---|
| F1 | Portal de oferta de FP de la Región de Murcia, ficha del centro 30011697, «Oferta Formativa (Curso 26/27)»: <https://llegarasalto.com/ofertafp/centro/30011697> y fichas de cada ciclo (`/ofertafp/oferta/12342001`, `12142101`, `12242102`, `12242003`) | Oferta, grado, familia, modalidad, turno y duración (2.000 h) de los cuatro ciclos; plan de estudios (curso, h/semana y horas) de GEA y del Grado Básico |
| F2 | Orden de 21-09-2026 de la Consejería de Educación y FP (BORM n.º 222, 25-09-2026, NPE A-250926-4592), currículos de grado superior. Anexo III (AyF) y Anexo XLV (DAW), apartado A «Secuenciación, temporalización y distribución horaria». Efectos académicos desde 2024/2025 | Módulos, códigos, horas y curso de AyF y DAW |
| F3 | Resolución de 5-7-2024 de la DG de FP (BORM n.º 170, 23-07-2024), instrucciones de grado medio y superior | Códigos de los módulos comunes de grado medio (0156, 1664, 1708, 1709, 1710); formación en empresa del régimen general = 25 % (500 h) |

Resultado de la oferta (F1): el centro imparte exactamente los cuatro ciclos del seed, todos en **modalidad presencial**: Grado Básico en Informática y Comunicaciones (turno único), CFGM Gestión Administrativa, CFGS Administración y Finanzas y CFGS Desarrollo de Aplicaciones Web (turno de mañana). Ninguna ficha indica oferta a distancia ni régimen intensivo.

## 4. Requisitos

- **RF-1** `ensenanzas()`: se mantienen los cuatro slugs de FP (las URL `/ensenanzas/<slug>` no cambian). El título de `fp-basica-informatica-comunicaciones` pasa a «Grado Básico en Informática y Comunicaciones» (denominación LOMLOE; F1 lo llama «Profesional Básico»). `duracion_es` de los cuatro: `2 cursos (2.000 horas), presencial`; en inglés `2 years (2,000 hours), on-site`.
- **RF-2** `modulos()`: cada ciclo lista sus módulos según §5, ordenados por curso (1.º primero) y, dentro del curso, en el orden de la tabla oficial. `horas` = horas anuales de la tabla oficial.
- **RF-3** `nombre_es` empieza por el código oficial seguido de un espacio (`0485 Programación`) **solo si el código consta en F2 o F3** (o es un módulo de grado medio/básico con el mismo nombre que en su título). Los módulos sin código verificado (Optativa, Proyecto intermodular de GEA, Inglés profesional II de GEA, módulos LOMLOE del Grado Básico) van sin código. El código `M179` (propio de la Región) se admite.
- **RF-4** La tutoría del Grado Básico no es un módulo profesional: no se siembra; se menciona en la memoria.
- **RF-5** La formación en empresa no es un módulo: ya no se siembran FCT (0451, 0619, 0660, 3032), FOL (0449, 0617, 0658) ni EIE (0618, 0659), sustituidos por Itinerario personal para la empleabilidad I y II.
- **RF-6** `docs/memoria-modulos.md` §9.2: tablas con curso y horas de §5, fuentes F1–F3, y la lista «Pendiente de verificar» reducida a lo que de verdad no se pudo verificar (§7).
- **RNF-1** Sin cambios de esquema ni de API: la tabla `modulos` no tiene columna de curso; el curso se refleja en el orden y en la memoria.

## 5. Datos (transcritos de las fuentes)

### 5.1 DAW — F2, Anexo XLV (total 2.000 h; 30 h/semana por curso)

| Orden | Código | Módulo | Inglés | Curso | Horas |
|---|---|---|---|---|---|
| 1 | 0373 | Lenguajes de marcas y sistemas de gestión de información | Markup languages and information management systems | 1.º | 135 |
| 2 | 0483 | Sistemas informáticos | Computer systems | 1.º | 175 |
| 3 | 0484 | Bases de datos | Databases | 1.º | 175 |
| 4 | 0485 | Programación | Programming | 1.º | 240 |
| 5 | 0487 | Entornos de desarrollo | Development environments | 1.º | 105 |
| 6 | 1709 | Itinerario personal para la empleabilidad I | Personal employability pathway I | 1.º | 90 |
| 7 | 1665 | Digitalización aplicada a los sectores productivos (GS) | Digitalisation applied to productive sectors | 1.º | 30 |
| 8 | 0179 | Inglés profesional (GS) | Professional English | 1.º | 70 |
| 9 | 0612 | Desarrollo web en entorno cliente | Client-side web development | 2.º | 195 |
| 10 | 0613 | Desarrollo web en entorno servidor | Server-side web development | 2.º | 250 |
| 11 | 0614 | Despliegue de aplicaciones web | Web application deployment | 2.º | 130 |
| 12 | 0615 | Diseño de interfaces web | Web interface design | 2.º | 195 |
| 13 | — | Optativa | Elective module | 2.º | 80 |
| 14 | 1708 | Sostenibilidad aplicada al sistema productivo | Sustainability applied to the production system | 2.º | 30 |
| 15 | 1710 | Itinerario personal para la empleabilidad II | Personal employability pathway II | 2.º | 50 |
| 16 | 0616 | Proyecto intermodular de desarrollo de aplicaciones web | Intermodular web application development project | 2.º | 50 |

### 5.2 Administración y Finanzas — F2, Anexo III (total 2.000 h)

| Orden | Código | Módulo | Inglés | Curso | Horas |
|---|---|---|---|---|---|
| 1 | 0647 | Gestión de la documentación jurídica y empresarial | Legal and business documentation management | 1.º | 110 |
| 2 | 0648 | Recursos humanos y responsabilidad social corporativa | Human resources and corporate social responsibility | 1.º | 75 |
| 3 | 0649 | Ofimática y proceso de la información | Office software and information processing | 1.º | 245 |
| 4 | 0650 | Proceso integral de la actividad comercial | Integrated commercial activity process | 1.º | 210 |
| 5 | 0651 | Comunicación y atención al cliente | Communication and customer service | 1.º | 180 |
| 6 | 1709 | Itinerario personal para la empleabilidad I | Personal employability pathway I | 1.º | 90 |
| 7 | 1665 | Digitalización aplicada a los sectores productivos (GS) | Digitalisation applied to productive sectors | 1.º | 30 |
| 8 | 0179 | Inglés profesional (GS) | Professional English | 1.º | 70 |
| 9 | 0652 | Gestión de recursos humanos | Human resources management | 2.º | 100 |
| 10 | 0653 | Gestión financiera | Financial management | 2.º | 165 |
| 11 | 0654 | Contabilidad y fiscalidad | Accounting and taxation | 2.º | 195 |
| 12 | 0655 | Gestión logística y comercial | Logistics and commercial management | 2.º | 130 |
| 13 | 0656 | Simulación empresarial | Business simulation | 2.º | 130 |
| 14 | — | Optativa | Elective module | 2.º | 80 |
| 15 | 1710 | Itinerario personal para la empleabilidad II | Personal employability pathway II | 2.º | 50 |
| 16 | 1708 | Sostenibilidad aplicada al sistema productivo | Sustainability applied to the production system | 2.º | 30 |
| 17 | M179 | Inglés profesional II (GS) | Professional English II | 2.º | 60 |
| 18 | 0657 | Proyecto intermodular de administración y finanzas | Intermodular administration and finance project | 2.º | 50 |

### 5.3 Gestión Administrativa — F1, ficha 12142101 (total 2.000 h); códigos de 0437–0448 del RD 1631/2009 y de los comunes de F3

| Orden | Código | Módulo | Inglés | Curso | Horas |
|---|---|---|---|---|---|
| 1 | 0437 | Comunicación empresarial y atención al cliente | Business communication and customer service | 1.º | 135 |
| 2 | 0438 | Operaciones administrativas de compra-venta | Purchase and sale administrative operations | 1.º | 175 |
| 3 | 0439 | Empresa y Administración | Business and public administration | 1.º | 105 |
| 4 | 0440 | Tratamiento informático de la información | Computer information processing | 1.º | 280 |
| 5 | 0441 | Técnica contable | Accounting techniques | 1.º | 135 |
| 6 | 1709 | Itinerario personal para la empleabilidad I | Personal employability pathway I | 1.º | 90 |
| 7 | 1664 | Digitalización aplicada a los sectores productivos (GM) | Digitalisation applied to productive sectors | 1.º | 30 |
| 8 | 0156 | Inglés profesional (GM) | Professional English | 1.º | 70 |
| 9 | 0442 | Operaciones administrativas de recursos humanos | Human resources administrative operations | 2.º | 165 |
| 10 | 0443 | Tratamiento de la documentación contable | Accounting documentation processing | 2.º | 165 |
| 11 | 0446 | Empresa en el aula | Classroom company | 2.º | 215 |
| 12 | 0448 | Operaciones auxiliares de gestión de tesorería | Treasury management support operations | 2.º | 165 |
| 13 | — | Inglés profesional II (GM) | Professional English II | 2.º | 60 |
| 14 | — | Optativa | Elective module | 2.º | 80 |
| 15 | 1710 | Itinerario personal para la empleabilidad II | Personal employability pathway II | 2.º | 50 |
| 16 | 1708 | Sostenibilidad aplicada al sistema productivo | Sustainability applied to the production system | 2.º | 30 |
| 17 | — | Proyecto intermodular de gestión administrativa | Intermodular administrative management project | 2.º | 50 |

### 5.4 Grado Básico en Informática y Comunicaciones — F1, ficha 12342001 (total 2.000 h, incluidas 60 h de tutoría)

Códigos de los módulos con el mismo nombre que en el RD 127/2014; los renombrados o nuevos de la LOMLOE van sin código.

| Orden | Código | Módulo | Inglés | Curso | Horas |
|---|---|---|---|---|---|
| 1 | 3009 | Ciencias aplicadas I | Applied sciences I | 1.º | 140 |
| 2 | — | Comunicación y ciencias sociales I | Communication and social sciences I | 1.º | 140 |
| 3 | 3029 | Montaje y mantenimiento de sistemas y componentes informáticos | Assembly and maintenance of computer systems and components | 1.º | 320 |
| 4 | 3030 | Operaciones auxiliares para la configuración y la explotación | Auxiliary configuration and operation tasks | 1.º | 315 |
| 5 | — | Itinerario personal para la empleabilidad | Personal employability pathway | 1.º | 55 |
| 6 | 3019 | Ciencias aplicadas II | Applied sciences II | 2.º | 130 |
| 7 | — | Comunicación y ciencias sociales II | Communication and social sciences II | 2.º | 130 |
| 8 | 3015 | Equipos eléctricos y electrónicos | Electrical and electronic equipment | 2.º | 360 |
| 9 | 3016 | Instalación y mantenimiento de redes para transmisión de datos | Installation and maintenance of data networks | 2.º | 300 |
| 10 | — | Proyecto intermodular de aprendizaje colaborativo | Collaborative learning intermodular project | 2.º | 50 |

Comprobaciones aritméticas: DAW, AyF y GEA suman 2.000 h; el Grado Básico suma 1.940 h + 60 h de tutoría = 2.000 h. Las h/semana de cada curso suman 30 en las cuatro tablas oficiales.

## 6. Pruebas (`backend/tests/Seed/DemoContentTest.php`)

- `testModulosDeFpSumanLaDuracionOficial`: DAW, AyF y GEA suman 2.000 h; el Grado Básico, 1.940 h.
- `testCiclosAdministracionUseOfficialModuleCodes` (ajustado): en GEA, AyF y DAW, todo módulo empieza por código (`/^(\d{4}|M\d{3}) \S/`) salvo los de la lista de §5 sin código; siguen `0441 Técnica contable` y `0654 Contabilidad y fiscalidad`.
- `testFpSinModulosDelPlanAnterior`: ningún módulo de FP empieza por 0449, 0451, 0617, 0618, 0619, 0658, 0659, 0660 ni 3032, ni se llama «Formación en centros de trabajo».
- `testOfertaFpEsLaDelCentro` (ajustado): mismos cuatro slugs; los códigos del Grado Básico son `3009, 3029, 3030, 3019, 3015, 3016` en ese orden.
- `testFpEsPresencial`: `duracion_es` de los cuatro ciclos contiene «presencial».
- Suite completa: `docker compose exec php vendor/bin/phpunit` en verde.

## 7. Queda sin verificar (se dice en la memoria)

- Códigos oficiales de Optativa, Inglés profesional II (GM), Proyecto intermodular de GEA y los módulos LOMLOE del Grado Básico.
- La norma regional del currículo del Grado Básico adaptado: F1 sigue enlazando el Decreto 12/2015 aunque su plan de estudios ya es el LOMLOE.
- Qué módulo optativo ofrece el centro en cada ciclo (lo aprueba el claustro; no es público).

## 8. Diseño técnico

- Archivos: `backend/database/seed/DemoContent.php` (`ensenanzas()`, `modulos()`), `backend/tests/Seed/DemoContentTest.php`, `docs/memoria-modulos.md` §9.2 (y la línea 39 y la fila de la tabla de §86 si citan «FP Básica»), `docs/seguimiento.md`.
- `bin/seed.php` ya borra y reinserta los módulos de las enseñanzas existentes: no cambia.
- Orden: tests primero (fallan), datos después, memoria al final.
