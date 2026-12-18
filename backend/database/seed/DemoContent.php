<?php

declare(strict_types=1);

namespace App\Seed;

use App\Support\Slug;
use DateTimeImmutable;

/**
 * Contenido de demostración del seed de desarrollo.
 *
 * Todas las personas son ficticias (memoria §3.2: sin datos personales reales).
 * La historia del centro es la única información real; sus fuentes están en
 * docs/proyecto-intermodular.md.
 */
final class DemoContent
{
    /** @return list<array{slug:string,nombre_es:string,nombre_en:string,presentacion_es:string,contacto_publico:string,orden:int}> */
    public static function departamentos(): array
    {
        $rows = [
            ['matematicas', 'Matemáticas', 'Mathematics', 'Fomentamos el razonamiento lógico y la resolución de problemas con proyectos de estadística aplicada y olimpiadas matemáticas.'],
            ['lengua', 'Lengua Castellana y Literatura', 'Spanish Language and Literature', 'Trabajamos la comprensión lectora, la expresión oral y escrita y el gusto por la lectura a través del club de lectura del centro.'],
            ['ingles', 'Inglés', 'English', 'Coordinamos la sección bilingüe y los intercambios con centros europeos dentro del programa Erasmus+.'],
            ['frances', 'Francés', 'French', 'Ofrecemos francés como segunda lengua extranjera y preparamos al alumnado para las certificaciones DELF.'],
            ['geografia-historia', 'Geografía e Historia', 'Geography and History', 'Acercamos el patrimonio de Lorca al aula con salidas de campo y proyectos de memoria histórica local.'],
            ['biologia-geologia', 'Biología y Geología', 'Biology and Geology', 'Desarrollamos prácticas de laboratorio, el huerto escolar y actividades de educación ambiental.'],
            ['fisica-quimica', 'Física y Química', 'Physics and Chemistry', 'Impulsamos la ciencia experimental con talleres de laboratorio y participación en ferias científicas.'],
            ['tecnologia', 'Tecnología', 'Technology', 'Diseñamos y construimos proyectos de robótica, impresión 3D y programación de dispositivos.'],
            ['educacion-fisica', 'Educación Física', 'Physical Education', 'Promovemos hábitos de vida saludable, deporte escolar y actividades en el medio natural.'],
            ['musica', 'Música', 'Music', 'Organizamos el coro del centro, conciertos de fin de trimestre y talleres de producción musical.'],
            ['dibujo', 'Dibujo y Artes Plásticas', 'Art and Design', 'Trabajamos la expresión artística, el diseño gráfico y la fotografía con exposiciones abiertas a las familias.'],
            ['filosofia', 'Filosofía', 'Philosophy', 'Fomentamos el pensamiento crítico con debates, dilemas éticos y la participación en olimpiadas de filosofía.'],
            ['economia', 'Economía', 'Economics', 'Acercamos la empresa y el emprendimiento al alumnado de Bachillerato y FP con simulaciones y visitas.'],
            ['informatica', 'Informática y Comunicaciones', 'Computing and Communications', 'Impartimos los ciclos de la familia profesional de Informática, incluido Desarrollo de Aplicaciones Web.'],
            ['orientacion', 'Orientación', 'Guidance', 'Acompañamos al alumnado y a las familias en la orientación académica, profesional y personal.'],
        ];

        $out = [];
        foreach ($rows as $i => [$slug, $es, $en, $presentacion]) {
            $out[] = [
                'slug' => $slug,
                'nombre_es' => $es,
                'nombre_en' => $en,
                'presentacion_es' => $presentacion,
                'contacto_publico' => $slug . '@iesramonarcas.example',
                'orden' => $i + 1,
            ];
        }
        return $out;
    }

    /** @return list<array{id:int,nombre:string,biografia_es:string}> */
    public static function personas(): array
    {
        $nombres = [
            'Lucía Montoya Ferrer', 'Andrés Salcedo Ibarra', 'Marina Quiles Robles', 'Tomás Escribano Lledó',
            'Elena Vidal Carrasco', 'Javier Olmedo Prieto', 'Carmen Ballester Núñez', 'Raúl Herranz Molina',
            'Sofía Tárraga Bernal', 'Diego Navarro Aledo', 'Paula Cerezo Galindo', 'Hugo Montesinos Ruiz',
            'Irene Lozano Peñalver', 'Marcos Arnau Celdrán', 'Nuria Cárceles Ortín', 'Pablo Segura Abellán',
            'Alba Espinosa Mula', 'Adrián Gimeno Sáez', 'Clara Belmonte Reina', 'Óscar Valera Torrente',
        ];

        $out = [];
        foreach ($nombres as $i => $nombre) {
            $out[] = [
                'id' => $i + 1,
                'nombre' => $nombre,
                'biografia_es' => 'Docente del IES Ramón Arcas Meca (perfil ficticio de demostración).',
            ];
        }
        return $out;
    }

    /**
     * Jefatura y profesorado de cada departamento (persona_departamento).
     *
     * @return list<array{persona_id:int,departamento_slug:string,cargo_es:string,orden:int}>
     */
    public static function pertenencias(): array
    {
        $personas = self::personas();
        $total = count($personas);
        $out = [];
        foreach (self::departamentos() as $i => $dep) {
            $jefe = $personas[$i % $total]['id'];
            $docente = $personas[($i + 7) % $total]['id'];
            $out[] = ['persona_id' => $jefe, 'departamento_slug' => $dep['slug'], 'cargo_es' => 'Jefatura de departamento', 'orden' => 1];
            if ($docente !== $jefe) {
                $out[] = ['persona_id' => $docente, 'departamento_slug' => $dep['slug'], 'cargo_es' => 'Profesorado', 'orden' => 2];
            }
        }
        return $out;
    }

    /** @return list<array{slug:string,tipo:string,nombre_es:string,nombre_en:string,descripcion_es:string,orden:int}> */
    public static function organos(): array
    {
        return [
            ['slug' => 'equipo-directivo', 'tipo' => 'equipo_directivo', 'nombre_es' => 'Equipo directivo', 'nombre_en' => 'Management team', 'descripcion_es' => 'Dirige y coordina la vida del centro.', 'orden' => 1],
            ['slug' => 'consejo-escolar', 'tipo' => 'consejo_escolar', 'nombre_es' => 'Consejo escolar', 'nombre_en' => 'School council', 'descripcion_es' => 'Órgano colegiado de participación de toda la comunidad educativa.', 'orden' => 2],
            ['slug' => 'claustro', 'tipo' => 'claustro', 'nombre_es' => 'Claustro', 'nombre_en' => 'Teaching staff', 'descripcion_es' => 'Órgano de participación del profesorado en el gobierno del centro.', 'orden' => 3],
            ['slug' => 'ccp', 'tipo' => 'ccp', 'nombre_es' => 'Comisión de coordinación pedagógica', 'nombre_en' => 'Pedagogical coordination committee', 'descripcion_es' => 'Coordina las programaciones didácticas de los departamentos.', 'orden' => 4],
        ];
    }

    /** @return list<array{organo_slug:string,persona_id:int,cargo_es:string,orden:int}> */
    public static function miembros(): array
    {
        $directivo = [
            [1, 'Dirección'], [2, 'Jefatura de estudios'], [3, 'Jefatura de estudios adjunta'], [4, 'Secretaría'],
        ];
        $consejo = [
            [1, 'Presidencia'], [4, 'Secretaría'], [5, 'Representante del profesorado'], [6, 'Representante del profesorado'],
            [9, 'Representante de las familias'], [10, 'Representante del alumnado'],
        ];

        $out = [];
        foreach ($directivo as $i => [$id, $cargo]) {
            $out[] = ['organo_slug' => 'equipo-directivo', 'persona_id' => $id, 'cargo_es' => $cargo, 'orden' => $i + 1];
        }
        foreach ($consejo as $i => [$id, $cargo]) {
            $out[] = ['organo_slug' => 'consejo-escolar', 'persona_id' => $id, 'cargo_es' => $cargo, 'orden' => $i + 1];
        }
        foreach (self::personas() as $i => $p) {
            $out[] = ['organo_slug' => 'claustro', 'persona_id' => $p['id'], 'cargo_es' => 'Profesorado', 'orden' => $i + 1];
        }
        foreach (self::pertenencias() as $i => $p) {
            if ($p['cargo_es'] === 'Jefatura de departamento') {
                $out[] = ['organo_slug' => 'ccp', 'persona_id' => $p['persona_id'], 'cargo_es' => 'Jefatura de departamento', 'orden' => $i + 1];
            }
        }
        return $out;
    }

    /**
     * Eventos con fecha relativa a $now para que el panel de portada siempre tenga próximos eventos.
     * El último está en el pasado a propósito: comprueba el filtro `desde`.
     *
     * @return list<array{slug:string,titulo_es:string,tipo:string,descripcion_es:string,inicio:string,fin:string,lugar:string,destinatarios:string}>
     */
    public static function eventos(DateTimeImmutable $now): array
    {
        $base = $now->setTime(0, 0);
        $rows = [
            ['jornada-puertas-abiertas', 'Jornada de puertas abiertas', 'institucional', 'Visita guiada por las instalaciones y presentación de la oferta educativa para familias.', 5, '17:00', '19:30', 'Salón de actos', 'Familias'],
            ['feria-ciencia', 'Feria de la Ciencia', 'actividad', 'El alumnado de ESO y Bachillerato presenta sus experimentos al resto del centro.', 9, '09:30', '13:30', 'Patio central', 'Comunidad educativa'],
            ['charla-fp-dual', 'Charla: FP y empresa', 'orientacion', 'Empresas de Lorca explican la Formación en Empresas a los ciclos formativos.', 14, '11:00', '12:30', 'Aula magna', 'Alumnado de FP'],
            ['concierto-navidad', 'Concierto de invierno', 'cultural', 'El coro y la orquesta del centro ofrecen su concierto de fin de trimestre.', 21, '18:30', '20:00', 'Salón de actos', 'Familias'],
            ['ruta-patrimonio', 'Ruta por el patrimonio de Lorca', 'excursion', 'Salida didáctica al casco histórico y al Castillo de Lorca.', 28, '08:30', '14:00', 'Casco histórico de Lorca', '2.º ESO'],
            ['hackathon-daw', 'Hackathon DAW', 'actividad', 'Maratón de desarrollo web por equipos del ciclo de Desarrollo de Aplicaciones Web.', 35, '09:00', '14:30', 'Aulas de informática', 'Alumnado de DAW'],
            ['sesion-evaluacion', 'Entrega de notas de la evaluación', 'institucional', 'Las tutorías atienden a las familias tras la sesión de evaluación.', 42, '16:30', '19:00', 'Aulas de tutoría', 'Familias'],
            ['jornadas-acogida', 'Jornadas de acogida', 'institucional', 'Bienvenida al alumnado de nuevo ingreso.', -10, '09:00', '12:00', 'Patio central', 'Alumnado de nuevo ingreso'],
        ];

        $out = [];
        foreach ($rows as [$slug, $titulo, $tipo, $desc, $offset, $desde, $hasta, $lugar, $dest]) {
            $day = $base->modify(sprintf('%+d days', $offset));
            $out[] = [
                'slug' => $slug,
                'titulo_es' => $titulo,
                'tipo' => $tipo,
                'descripcion_es' => $desc,
                'inicio' => $day->format('Y-m-d') . ' ' . $desde . ':00',
                'fin' => $day->format('Y-m-d') . ' ' . $hasta . ':00',
                'lugar' => $lugar,
                'destinatarios' => $dest,
            ];
        }
        return $out;
    }

    /** @return array{slug:string,titulo_es:string,titulo_en:string,bloques:list<string>} */
    public static function historia(): array
    {
        return [
            'slug' => 'historia',
            'titulo_es' => 'Historia del centro',
            'titulo_en' => 'Our history',
            'bloques' => [
                "## De la Escuela Elemental de Trabajo a la Maestría Industrial\n\n"
                . "En 1933 se crea en Lorca la **Escuela Elemental de Trabajo**, con estudios de Electricidad y Mecánica, "
                . "Industria de la Madera, Albañilería y Construcción, Tipografía e Industria del Vestido.\n\n"
                . "En 1956 la escuela se traslada a su edificio definitivo, proyectado por el arquitecto **Miguel Fisac**, "
                . "como **Escuela de Maestría Industrial**. Se convirtió en un centro de referencia de la Formación Profesional "
                . "no solo para la Región de Murcia, sino también para Almería y Granada.",

                "## Nace el IES Ramón Arcas Meca\n\n"
                . "A finales de los años ochenta el Instituto de Formación Profesional se traslada al barrio de San Antonio "
                . "(hoy IES San Juan Bosco). En 1990 el edificio de Fisac pasa a acoger un centro de nueva creación: "
                . "el **Instituto de Educación Secundaria Ramón Arcas Meca**.",

                "## El terremoto de 2011 y el nuevo edificio\n\n"
                . "Los terremotos del **11 de mayo de 2011** dañaron gravemente el edificio, que tuvo que ser demolido. "
                . "En su lugar se levantó un nuevo edificio, cuyo exterior evoca al original y en el que se conserva "
                . "el gran mural de piedra de la antigua puerta principal.\n\n"
                . "En 2015 el centro celebró su **XXV aniversario** con exposiciones y conferencias sobre su historia "
                . "y la arquitectura de Miguel Fisac.",
            ],
        ];
    }

    /**
     * Árbol del menú principal (memoria §6.2). Las URLs son rutas del front.
     *
     * @return list<array{titulo_es:string,titulo_en:string,url:string,children?:list<array{titulo_es:string,titulo_en:string,url:string}>}>
     */
    public static function menuPrincipal(): array
    {
        $item = static fn (string $es, string $en, string $url): array => ['titulo_es' => $es, 'titulo_en' => $en, 'url' => $url];

        return [
            $item('Inicio', 'Home', '/'),
            $item('Organización', 'Organisation', '/organizacion') + ['children' => [
                $item('Quiénes somos', 'About us', '/organizacion/quienes-somos'),
                $item('Historia', 'History', '/organizacion/historia'),
                $item('Equipo directivo', 'Management team', '/organizacion/organos/equipo-directivo'),
                $item('Consejo escolar', 'School council', '/organizacion/organos/consejo-escolar'),
                $item('Claustro', 'Teaching staff', '/organizacion/organos/claustro'),
                $item('Comisión de coordinación pedagógica', 'Pedagogical committee', '/organizacion/organos/ccp'),
                $item('Departamentos', 'Departments', '/organizacion/departamentos'),
                $item('Documentos institucionales', 'Institutional documents', '/organizacion/documentos'),
                $item('Horarios', 'Timetables', '/organizacion/horarios'),
                $item('Calendario escolar', 'School calendar', '/organizacion/calendario'),
            ]],
            $item('Familias', 'Families', '/familias') + ['children' => [
                $item('Documentos y enlaces', 'Documents and links', '/familias/documentos'),
                $item('Criterios de evaluación', 'Assessment criteria', '/familias/criterios-evaluacion'),
                $item('Equipos docentes', 'Teaching teams', '/familias/equipos-docentes'),
                $item('Atención a familias', 'Family support', '/familias/atencion'),
                $item('Tutoriales de plataformas', 'Platform tutorials', '/familias/tutoriales'),
                $item('Guía de convivencia', 'Coexistence guide', '/familias/convivencia'),
                $item('Buzón de quejas y sugerencias', 'Complaints and suggestions box', '/contacto?tipo=sugerencia'),
                $item('El rincón de pensar', 'Thinking corner', '/familias/rincon-de-pensar'),
            ]],
            $item('Enseñanzas', 'Studies', '/ensenanzas') + ['children' => [
                $item('ESO', 'Secondary education', '/ensenanzas/eso'),
                $item('Bachillerato', 'Baccalaureate', '/ensenanzas/bachillerato'),
                $item('Formación Profesional', 'Vocational training', '/ensenanzas/fp'),
                $item('Materias optativas', 'Electives', '/ensenanzas/optativas'),
            ]],
            $item('Secretaría', 'Secretary', '/secretaria') + ['children' => [
                $item('Cita previa', 'Appointments', '/secretaria/cita-previa'),
                $item('Trámites administrativos', 'Procedures', '/secretaria/tramites'),
            ]],
            $item('Programas', 'Programmes', '/programas'),
            $item('Noticias', 'News', '/noticias') + ['children' => [
                $item('Actualidad', 'Latest news', '/noticias'),
                $item('Agenda de eventos', 'Events', '/eventos'),
            ]],
            $item('Contacto', 'Contact', '/contacto'),
        ];
    }

    // --- E3: enseñanzas, optativas y programas ---

    /**
     * Oferta educativa. Los ciclos de FP son filas propias (tipo fp) para que
     * /ensenanzas/fp pueda listarlos y cada ciclo tenga su ficha.
     *
     * @return list<array{slug:string,tipo:string,familia:string|null,titulo_es:string,titulo_en:string,requisitos_es:string,requisitos_en:string,duracion_es:string,duracion_en:string,salidas_es:string,salidas_en:string,orden:int}>
     */
    public static function ensenanzas(): array
    {
        return [
            [
                'slug' => 'eso',
                'tipo' => 'eso',
                'familia' => null,
                'titulo_es' => 'Educación Secundaria Obligatoria',
                'titulo_en' => 'Compulsory Secondary Education',
                'requisitos_es' => 'Haber finalizado la Educación Primaria. La etapa es obligatoria y gratuita entre los 12 y los 16 años.',
                'requisitos_en' => 'Completion of primary education. Compulsory and free between the ages of 12 and 16.',
                'duracion_es' => '4 cursos, presencial',
                'duracion_en' => '4 years, on-site',
                'salidas_es' => 'Bachillerato, ciclos de Formación Profesional de grado medio o incorporación al mundo laboral.',
                'salidas_en' => 'Baccalaureate, intermediate vocational training or employment.',
                'orden' => 1,
            ],
            [
                'slug' => 'bachillerato',
                'tipo' => 'bachillerato',
                'familia' => null,
                'titulo_es' => 'Bachillerato',
                'titulo_en' => 'Baccalaureate',
                'requisitos_es' => 'Título de Graduado en Educación Secundaria Obligatoria. El centro imparte las modalidades de Ciencias y Tecnología y de Humanidades y Ciencias Sociales; las de Artes y General se cursan en otros institutos de Lorca.',
                'requisitos_en' => 'Compulsory Secondary Education certificate. The school offers the Science and Technology and the Humanities and Social Sciences tracks; the Arts and General tracks are taught at other secondary schools in Lorca.',
                'duracion_es' => '2 cursos, presencial',
                'duracion_en' => '2 years, on-site',
                'salidas_es' => 'Estudios universitarios, ciclos de Formación Profesional de grado superior o mundo laboral.',
                'salidas_en' => 'University studies, advanced vocational training or employment.',
                'orden' => 2,
            ],
            [
                'slug' => 'bachillerato-ciencias-tecnologia',
                'tipo' => 'bachillerato',
                'familia' => null,
                'titulo_es' => 'Bachillerato de Ciencias y Tecnología',
                'titulo_en' => 'Baccalaureate in Science and Technology',
                'requisitos_es' => 'Título de Graduado en Educación Secundaria Obligatoria.',
                'requisitos_en' => 'Compulsory Secondary Education certificate.',
                'duracion_es' => '2 cursos, presencial',
                'duracion_en' => '2 years, on-site',
                'salidas_es' => 'Grados universitarios de ciencias, ciencias de la salud e ingeniería y arquitectura, y ciclos de Formación Profesional de grado superior.',
                'salidas_en' => 'University degrees in science, health sciences, engineering and architecture, and advanced vocational training.',
                'orden' => 3,
            ],
            [
                'slug' => 'bachillerato-humanidades-ciencias-sociales',
                'tipo' => 'bachillerato',
                'familia' => null,
                'titulo_es' => 'Bachillerato de Humanidades y Ciencias Sociales',
                'titulo_en' => 'Baccalaureate in Humanities and Social Sciences',
                'requisitos_es' => 'Título de Graduado en Educación Secundaria Obligatoria.',
                'requisitos_en' => 'Compulsory Secondary Education certificate.',
                'duracion_es' => '2 cursos, presencial',
                'duracion_en' => '2 years, on-site',
                'salidas_es' => 'Grados universitarios de artes y humanidades y de ciencias sociales y jurídicas, y ciclos de Formación Profesional de grado superior.',
                'salidas_en' => 'University degrees in arts and humanities and in social and legal sciences, and advanced vocational training.',
                'orden' => 4,
            ],
            [
                'slug' => 'fp-basica-informatica-comunicaciones',
                'tipo' => 'fp',
                'familia' => 'Informática y Comunicaciones',
                'titulo_es' => 'Grado Básico en Informática y Comunicaciones',
                'titulo_en' => 'Basic Vocational Training in IT and Communications',
                'requisitos_es' => 'Tener entre 15 y 17 años, haber cursado 3º de ESO (o excepcionalmente 2º) y contar con la propuesta del equipo docente.',
                'requisitos_en' => 'Aged 15 to 17, having completed year 3 of ESO (or exceptionally year 2) and recommended by the teaching team.',
                'duracion_es' => '2 cursos (2.000 horas), presencial',
                'duracion_en' => '2 years (2,000 hours), on-site',
                'salidas_es' => 'Montaje y mantenimiento de equipos y redes, operaciones auxiliares informáticas y acceso a ciclos de grado medio.',
                'salidas_en' => 'Computer and network assembly and maintenance, IT support tasks and access to intermediate vocational training.',
                'orden' => 5,
            ],
            [
                'slug' => 'desarrollo-aplicaciones-web',
                'tipo' => 'fp',
                'familia' => 'Informática y Comunicaciones',
                'titulo_es' => 'Desarrollo de Aplicaciones Web',
                'titulo_en' => 'Web Application Development',
                'requisitos_es' => 'Título de Bachillerato, de Técnico o de Técnico Superior, o prueba de acceso a ciclos formativos.',
                'requisitos_en' => 'Baccalaureate, technician or advanced technician certificate, or vocational access exam.',
                'duracion_es' => '2 cursos (2.000 horas), presencial',
                'duracion_en' => '2 years (2,000 hours), on-site',
                'salidas_es' => 'Desarrollo web frontend y backend, administración de sistemas y despliegue de aplicaciones.',
                'salidas_en' => 'Frontend and backend web development, systems administration and application deployment.',
                'orden' => 6,
            ],
            [
                'slug' => 'gestion-administrativa',
                'tipo' => 'fp',
                'familia' => 'Administración y Gestión',
                'titulo_es' => 'Gestión Administrativa',
                'titulo_en' => 'Administrative Management',
                'requisitos_es' => 'Título de Graduado en Educación Secundaria Obligatoria o prueba de acceso.',
                'requisitos_en' => 'Compulsory Secondary Education certificate or access exam.',
                'duracion_es' => '2 cursos (2.000 horas), presencial',
                'duracion_en' => '2 years (2,000 hours), on-site',
                'salidas_es' => 'Gestión administrativa en empresas, asesorías y administraciones públicas.',
                'salidas_en' => 'Administrative management in companies, consultancies and public administrations.',
                'orden' => 7,
            ],
            [
                'slug' => 'administracion-finanzas',
                'tipo' => 'fp',
                'familia' => 'Administración y Gestión',
                'titulo_es' => 'Administración y Finanzas',
                'titulo_en' => 'Administration and Finance',
                'requisitos_es' => 'Título de Bachillerato, de Técnico o de Técnico Superior, o prueba de acceso a ciclos formativos de grado superior.',
                'requisitos_en' => 'Baccalaureate, technician or advanced technician certificate, or advanced vocational access exam.',
                'duracion_es' => '2 cursos (2.000 horas), presencial',
                'duracion_en' => '2 years (2,000 hours), on-site',
                'salidas_es' => 'Administración, contabilidad, finanzas y recursos humanos en empresas, asesorías, entidades financieras y administraciones públicas.',
                'salidas_en' => 'Administration, accounting, finance and human resources in companies, consultancies, banks and public administrations.',
                'orden' => 8,
            ],
        ];
    }

    /**
     * Contenido de demostración que estuvo en seeds anteriores y ya no
     * corresponde a la oferta real del centro: el seed lo archiva (no borra)
     * en bases de datos existentes.
     *
     * @return array{ensenanzas:list<string>,departamentos:list<string>,materias_optativas:list<string>}
     */
    public static function retirados(): array
    {
        return [
            'ensenanzas' => ['sistemas-microinformaticos-redes', 'instalaciones-electricas-automaticas'],
            'departamentos' => ['electricidad'],
            'materias_optativas' => ['robotica', 'astronomia', 'teatro', 'fotografia', 'ajedrez', 'cultura-cientifica'],
        ];
    }

    /**
     * Módulos de los ciclos de FP. ESO y Bachillerato se organizan por materias,
     * no por módulos profesionales.
     *
     * @return list<array{ensenanza_slug:string,nombre_es:string,nombre_en:string,horas:int,orden:int}>
     */
    public static function modulos(): array
    {
        return [
            ['ensenanza_slug' => 'fp-basica-informatica-comunicaciones', 'nombre_es' => '3009 Ciencias aplicadas I', 'nombre_en' => '3009 Applied sciences I', 'horas' => 140, 'orden' => 1],
            ['ensenanza_slug' => 'fp-basica-informatica-comunicaciones', 'nombre_es' => 'Comunicación y ciencias sociales I', 'nombre_en' => 'Communication and social sciences I', 'horas' => 140, 'orden' => 2],
            ['ensenanza_slug' => 'fp-basica-informatica-comunicaciones', 'nombre_es' => '3029 Montaje y mantenimiento de sistemas y componentes informáticos', 'nombre_en' => '3029 Assembly and maintenance of computer systems and components', 'horas' => 320, 'orden' => 3],
            ['ensenanza_slug' => 'fp-basica-informatica-comunicaciones', 'nombre_es' => '3030 Operaciones auxiliares para la configuración y la explotación', 'nombre_en' => '3030 Auxiliary configuration and operation tasks', 'horas' => 315, 'orden' => 4],
            ['ensenanza_slug' => 'fp-basica-informatica-comunicaciones', 'nombre_es' => 'Itinerario personal para la empleabilidad', 'nombre_en' => 'Personal employability pathway', 'horas' => 55, 'orden' => 5],
            ['ensenanza_slug' => 'fp-basica-informatica-comunicaciones', 'nombre_es' => '3019 Ciencias aplicadas II', 'nombre_en' => '3019 Applied sciences II', 'horas' => 130, 'orden' => 6],
            ['ensenanza_slug' => 'fp-basica-informatica-comunicaciones', 'nombre_es' => 'Comunicación y ciencias sociales II', 'nombre_en' => 'Communication and social sciences II', 'horas' => 130, 'orden' => 7],
            ['ensenanza_slug' => 'fp-basica-informatica-comunicaciones', 'nombre_es' => '3015 Equipos eléctricos y electrónicos', 'nombre_en' => '3015 Electrical and electronic equipment', 'horas' => 360, 'orden' => 8],
            ['ensenanza_slug' => 'fp-basica-informatica-comunicaciones', 'nombre_es' => '3016 Instalación y mantenimiento de redes para transmisión de datos', 'nombre_en' => '3016 Installation and maintenance of data networks', 'horas' => 300, 'orden' => 9],
            ['ensenanza_slug' => 'fp-basica-informatica-comunicaciones', 'nombre_es' => 'Proyecto intermodular de aprendizaje colaborativo', 'nombre_en' => 'Collaborative learning intermodular project', 'horas' => 50, 'orden' => 10],
            ['ensenanza_slug' => 'desarrollo-aplicaciones-web', 'nombre_es' => '0373 Lenguajes de marcas y sistemas de gestión de información', 'nombre_en' => '0373 Markup languages and information management systems', 'horas' => 135, 'orden' => 1],
            ['ensenanza_slug' => 'desarrollo-aplicaciones-web', 'nombre_es' => '0483 Sistemas informáticos', 'nombre_en' => '0483 Computer systems', 'horas' => 175, 'orden' => 2],
            ['ensenanza_slug' => 'desarrollo-aplicaciones-web', 'nombre_es' => '0484 Bases de datos', 'nombre_en' => '0484 Databases', 'horas' => 175, 'orden' => 3],
            ['ensenanza_slug' => 'desarrollo-aplicaciones-web', 'nombre_es' => '0485 Programación', 'nombre_en' => '0485 Programming', 'horas' => 240, 'orden' => 4],
            ['ensenanza_slug' => 'desarrollo-aplicaciones-web', 'nombre_es' => '0487 Entornos de desarrollo', 'nombre_en' => '0487 Development environments', 'horas' => 105, 'orden' => 5],
            ['ensenanza_slug' => 'desarrollo-aplicaciones-web', 'nombre_es' => '1709 Itinerario personal para la empleabilidad I', 'nombre_en' => '1709 Personal employability pathway I', 'horas' => 90, 'orden' => 6],
            ['ensenanza_slug' => 'desarrollo-aplicaciones-web', 'nombre_es' => '1665 Digitalización aplicada a los sectores productivos (GS)', 'nombre_en' => '1665 Digitalisation applied to productive sectors', 'horas' => 30, 'orden' => 7],
            ['ensenanza_slug' => 'desarrollo-aplicaciones-web', 'nombre_es' => '0179 Inglés profesional (GS)', 'nombre_en' => '0179 Professional English', 'horas' => 70, 'orden' => 8],
            ['ensenanza_slug' => 'desarrollo-aplicaciones-web', 'nombre_es' => '0612 Desarrollo web en entorno cliente', 'nombre_en' => '0612 Client-side web development', 'horas' => 195, 'orden' => 9],
            ['ensenanza_slug' => 'desarrollo-aplicaciones-web', 'nombre_es' => '0613 Desarrollo web en entorno servidor', 'nombre_en' => '0613 Server-side web development', 'horas' => 250, 'orden' => 10],
            ['ensenanza_slug' => 'desarrollo-aplicaciones-web', 'nombre_es' => '0614 Despliegue de aplicaciones web', 'nombre_en' => '0614 Web application deployment', 'horas' => 130, 'orden' => 11],
            ['ensenanza_slug' => 'desarrollo-aplicaciones-web', 'nombre_es' => '0615 Diseño de interfaces web', 'nombre_en' => '0615 Web interface design', 'horas' => 195, 'orden' => 12],
            ['ensenanza_slug' => 'desarrollo-aplicaciones-web', 'nombre_es' => 'Optativa', 'nombre_en' => 'Elective module', 'horas' => 80, 'orden' => 13],
            ['ensenanza_slug' => 'desarrollo-aplicaciones-web', 'nombre_es' => '1708 Sostenibilidad aplicada al sistema productivo', 'nombre_en' => '1708 Sustainability applied to the production system', 'horas' => 30, 'orden' => 14],
            ['ensenanza_slug' => 'desarrollo-aplicaciones-web', 'nombre_es' => '1710 Itinerario personal para la empleabilidad II', 'nombre_en' => '1710 Personal employability pathway II', 'horas' => 50, 'orden' => 15],
            ['ensenanza_slug' => 'desarrollo-aplicaciones-web', 'nombre_es' => '0616 Proyecto intermodular de desarrollo de aplicaciones web', 'nombre_en' => '0616 Intermodular web application development project', 'horas' => 50, 'orden' => 16],
            ['ensenanza_slug' => 'gestion-administrativa', 'nombre_es' => '0437 Comunicación empresarial y atención al cliente', 'nombre_en' => '0437 Business communication and customer service', 'horas' => 135, 'orden' => 1],
            ['ensenanza_slug' => 'gestion-administrativa', 'nombre_es' => '0438 Operaciones administrativas de compra-venta', 'nombre_en' => '0438 Purchase and sale administrative operations', 'horas' => 175, 'orden' => 2],
            ['ensenanza_slug' => 'gestion-administrativa', 'nombre_es' => '0439 Empresa y Administración', 'nombre_en' => '0439 Business and public administration', 'horas' => 105, 'orden' => 3],
            ['ensenanza_slug' => 'gestion-administrativa', 'nombre_es' => '0440 Tratamiento informático de la información', 'nombre_en' => '0440 Computer information processing', 'horas' => 280, 'orden' => 4],
            ['ensenanza_slug' => 'gestion-administrativa', 'nombre_es' => '0441 Técnica contable', 'nombre_en' => '0441 Accounting techniques', 'horas' => 135, 'orden' => 5],
            ['ensenanza_slug' => 'gestion-administrativa', 'nombre_es' => '1709 Itinerario personal para la empleabilidad I', 'nombre_en' => '1709 Personal employability pathway I', 'horas' => 90, 'orden' => 6],
            ['ensenanza_slug' => 'gestion-administrativa', 'nombre_es' => '1664 Digitalización aplicada a los sectores productivos (GM)', 'nombre_en' => '1664 Digitalisation applied to productive sectors', 'horas' => 30, 'orden' => 7],
            ['ensenanza_slug' => 'gestion-administrativa', 'nombre_es' => '0156 Inglés profesional (GM)', 'nombre_en' => '0156 Professional English', 'horas' => 70, 'orden' => 8],
            ['ensenanza_slug' => 'gestion-administrativa', 'nombre_es' => '0442 Operaciones administrativas de recursos humanos', 'nombre_en' => '0442 Human resources administrative operations', 'horas' => 165, 'orden' => 9],
            ['ensenanza_slug' => 'gestion-administrativa', 'nombre_es' => '0443 Tratamiento de la documentación contable', 'nombre_en' => '0443 Accounting documentation processing', 'horas' => 165, 'orden' => 10],
            ['ensenanza_slug' => 'gestion-administrativa', 'nombre_es' => '0446 Empresa en el aula', 'nombre_en' => '0446 Classroom company', 'horas' => 215, 'orden' => 11],
            ['ensenanza_slug' => 'gestion-administrativa', 'nombre_es' => '0448 Operaciones auxiliares de gestión de tesorería', 'nombre_en' => '0448 Treasury management support operations', 'horas' => 165, 'orden' => 12],
            ['ensenanza_slug' => 'gestion-administrativa', 'nombre_es' => 'Inglés profesional II (GM)', 'nombre_en' => 'Professional English II', 'horas' => 60, 'orden' => 13],
            ['ensenanza_slug' => 'gestion-administrativa', 'nombre_es' => 'Optativa', 'nombre_en' => 'Elective module', 'horas' => 80, 'orden' => 14],
            ['ensenanza_slug' => 'gestion-administrativa', 'nombre_es' => '1710 Itinerario personal para la empleabilidad II', 'nombre_en' => '1710 Personal employability pathway II', 'horas' => 50, 'orden' => 15],
            ['ensenanza_slug' => 'gestion-administrativa', 'nombre_es' => '1708 Sostenibilidad aplicada al sistema productivo', 'nombre_en' => '1708 Sustainability applied to the production system', 'horas' => 30, 'orden' => 16],
            ['ensenanza_slug' => 'gestion-administrativa', 'nombre_es' => 'Proyecto intermodular de gestión administrativa', 'nombre_en' => 'Intermodular administrative management project', 'horas' => 50, 'orden' => 17],
            ['ensenanza_slug' => 'administracion-finanzas', 'nombre_es' => '0647 Gestión de la documentación jurídica y empresarial', 'nombre_en' => '0647 Legal and business documentation management', 'horas' => 110, 'orden' => 1],
            ['ensenanza_slug' => 'administracion-finanzas', 'nombre_es' => '0648 Recursos humanos y responsabilidad social corporativa', 'nombre_en' => '0648 Human resources and corporate social responsibility', 'horas' => 75, 'orden' => 2],
            ['ensenanza_slug' => 'administracion-finanzas', 'nombre_es' => '0649 Ofimática y proceso de la información', 'nombre_en' => '0649 Office software and information processing', 'horas' => 245, 'orden' => 3],
            ['ensenanza_slug' => 'administracion-finanzas', 'nombre_es' => '0650 Proceso integral de la actividad comercial', 'nombre_en' => '0650 Integrated commercial activity process', 'horas' => 210, 'orden' => 4],
            ['ensenanza_slug' => 'administracion-finanzas', 'nombre_es' => '0651 Comunicación y atención al cliente', 'nombre_en' => '0651 Communication and customer service', 'horas' => 180, 'orden' => 5],
            ['ensenanza_slug' => 'administracion-finanzas', 'nombre_es' => '1709 Itinerario personal para la empleabilidad I', 'nombre_en' => '1709 Personal employability pathway I', 'horas' => 90, 'orden' => 6],
            ['ensenanza_slug' => 'administracion-finanzas', 'nombre_es' => '1665 Digitalización aplicada a los sectores productivos (GS)', 'nombre_en' => '1665 Digitalisation applied to productive sectors', 'horas' => 30, 'orden' => 7],
            ['ensenanza_slug' => 'administracion-finanzas', 'nombre_es' => '0179 Inglés profesional (GS)', 'nombre_en' => '0179 Professional English', 'horas' => 70, 'orden' => 8],
            ['ensenanza_slug' => 'administracion-finanzas', 'nombre_es' => '0652 Gestión de recursos humanos', 'nombre_en' => '0652 Human resources management', 'horas' => 100, 'orden' => 9],
            ['ensenanza_slug' => 'administracion-finanzas', 'nombre_es' => '0653 Gestión financiera', 'nombre_en' => '0653 Financial management', 'horas' => 165, 'orden' => 10],
            ['ensenanza_slug' => 'administracion-finanzas', 'nombre_es' => '0654 Contabilidad y fiscalidad', 'nombre_en' => '0654 Accounting and taxation', 'horas' => 195, 'orden' => 11],
            ['ensenanza_slug' => 'administracion-finanzas', 'nombre_es' => '0655 Gestión logística y comercial', 'nombre_en' => '0655 Logistics and commercial management', 'horas' => 130, 'orden' => 12],
            ['ensenanza_slug' => 'administracion-finanzas', 'nombre_es' => '0656 Simulación empresarial', 'nombre_en' => '0656 Business simulation', 'horas' => 130, 'orden' => 13],
            ['ensenanza_slug' => 'administracion-finanzas', 'nombre_es' => 'Optativa', 'nombre_en' => 'Elective module', 'horas' => 80, 'orden' => 14],
            ['ensenanza_slug' => 'administracion-finanzas', 'nombre_es' => '1710 Itinerario personal para la empleabilidad II', 'nombre_en' => '1710 Personal employability pathway II', 'horas' => 50, 'orden' => 15],
            ['ensenanza_slug' => 'administracion-finanzas', 'nombre_es' => '1708 Sostenibilidad aplicada al sistema productivo', 'nombre_en' => '1708 Sustainability applied to the production system', 'horas' => 30, 'orden' => 16],
            ['ensenanza_slug' => 'administracion-finanzas', 'nombre_es' => 'M179 Inglés profesional II (GS)', 'nombre_en' => 'M179 Professional English II', 'horas' => 60, 'orden' => 17],
            ['ensenanza_slug' => 'administracion-finanzas', 'nombre_es' => '0657 Proyecto intermodular de administración y finanzas', 'nombre_en' => '0657 Intermodular administration and finance project', 'horas' => 50, 'orden' => 18],
        ];
    }

    /**
     * Plan de estudios oficial de ESO y de las dos modalidades de Bachillerato del
     * centro (spec T0-8 §5; fuentes: Decretos 235/2022, 158/2024 y 251/2022 de la
     * Región de Murcia). Única fuente de `materias_plan` y de las optativas.
     *
     * @return list<array{ensenanza_slug:string,curso:string,grupos:list<array{tipo:string,grupo_es:string,grupo_en:string,periodos:int,elegir:int|null,materias:list<array{nombre_es:string,nombre_en:string,periodos:int}>}>}>
     */
    public static function planEstudios(): array
    {
        $m = static fn (string $es, string $en, int $p): array => ['nombre_es' => $es, 'nombre_en' => $en, 'periodos' => $p];
        $g = static fn (string $tipo, string $es, string $en, int $periodos, ?int $elegir, array $materias): array => [
            'tipo' => $tipo, 'grupo_es' => $es, 'grupo_en' => $en, 'periodos' => $periodos,
            'elegir' => $elegir, 'materias' => $materias,
        ];

        $religion = static fn (int $p): array => $m('Religión / Atención Educativa', 'Religion / Alternative Studies', $p);
        $sle = static fn (string $rom, int $p): array => $m(
            'Segunda Lengua Extranjera' . ($rom !== '' ? " $rom" : '') . ' (Francés)',
            'Second Foreign Language' . ($rom !== '' ? " $rom" : '') . ' (French)',
            $p
        );
        $fisica = static fn (int $p): array => $m('Educación Física', 'Physical Education', $p);
        $plastica = static fn (int $p): array => $m('Educación Plástica, Visual y Audiovisual', 'Visual and Audiovisual Arts', $p);
        $geo = static fn (int $p): array => $m('Geografía e Historia', 'Geography and History', $p);
        $lengua = static fn (int $p): array => $m('Lengua Castellana y Literatura', 'Spanish Language and Literature', $p);
        $ingles = static fn (int $p): array => $m('Lengua Extranjera (Inglés)', 'Foreign Language (English)', $p);
        $mates = static fn (int $p): array => $m('Matemáticas', 'Mathematics', $p);
        $musica = static fn (int $p): array => $m('Música', 'Music', $p);
        $tecno = static fn (int $p): array => $m('Tecnología y Digitalización', 'Technology and Digitalisation', $p);
        $bio = static fn (int $p): array => $m('Biología y Geología', 'Biology and Geology', $p);
        $fyq = static fn (int $p): array => $m('Física y Química', 'Physics and Chemistry', $p);

        $comunes = static fn (array $materias): array => $g('comun', 'Materias comunes', 'Common subjects', 27, null, $materias);
        $refuerzo = $g(
            'comun',
            'Segunda lengua extranjera o, a propuesta del equipo docente, refuerzo',
            'Second foreign language or, as proposed by the teaching team, support',
            2,
            1,
            [
                $sle('', 2),
                $m('Refuerzo de la Competencia en Comunicación Lingüística', 'Linguistic Communication Support', 2),
            ]
        );
        $tutoria = $g('tutoria', 'Tutoría', 'Tutorial', 1, null, [$m('Tutoría', 'Tutorial', 1)]);

        $eso = [
            ['ensenanza_slug' => 'eso', 'curso' => '1ESO', 'grupos' => [
                $comunes([
                    $bio(3), $fisica(2), $plastica(2), $geo(3), $lengua(4), $ingles(4), $mates(4), $tecno(3), $religion(2),
                ]),
                $refuerzo,
                $tutoria,
            ]],
            ['ensenanza_slug' => 'eso', 'curso' => '2ESO', 'grupos' => [
                $comunes([
                    $m('Educación en Valores Cívicos y Éticos', 'Civic and Ethical Values', 1),
                    $fisica(2), $plastica(2), $fyq(3), $geo(3), $lengua(4), $ingles(4), $mates(4), $musica(2), $religion(2),
                ]),
                $refuerzo,
                $tutoria,
            ]],
            ['ensenanza_slug' => 'eso', 'curso' => '3ESO', 'grupos' => [
                $comunes([
                    $bio(3), $fisica(2), $fyq(2), $geo(3), $lengua(4), $ingles(4), $mates(4), $musica(2), $tecno(2), $religion(1),
                ]),
                $g('optativa', 'Una materia optativa a elegir', 'One elective subject to choose', 2, 1, [
                    $m('Artes Escénicas y Danza', 'Performing Arts and Dance', 2),
                    $m('Comunicación Audiovisual', 'Audiovisual Communication', 2),
                    $m('Cultura Clásica', 'Classical Culture', 2),
                    $m('Digitalización Creativa', 'Creative Digitalisation', 2),
                    $m('Emprendimiento Personal y Social', 'Personal and Social Entrepreneurship', 2),
                    $m('La Constitución Española y la Unión Europea', 'The Spanish Constitution and the European Union', 2),
                    $sle('', 2),
                ]),
                $tutoria,
            ]],
            ['ensenanza_slug' => 'eso', 'curso' => '4ESO', 'grupos' => [
                $g('comun', 'Materias comunes', 'Common subjects', 14, null, [
                    $fisica(2), $geo(3), $lengua(4), $ingles(4), $religion(1),
                ]),
                $g('comun', 'Matemáticas', 'Mathematics', 4, 1, [
                    $m('Matemáticas A', 'Mathematics A', 4),
                    $m('Matemáticas B', 'Mathematics B', 4),
                ]),
                $g('opcion', 'Tres materias a elegir', 'Three subjects to choose', 9, 3, [
                    $m('Biología y Geología', 'Biology and Geology', 3),
                    $m('Digitalización', 'Digitalisation', 3),
                    $m('Economía y Emprendimiento', 'Economics and Entrepreneurship', 3),
                    $m('Expresión Artística', 'Artistic Expression', 3),
                    $m('Física y Química', 'Physics and Chemistry', 3),
                    $m('Formación y Orientación Personal y Profesional', 'Personal and Career Guidance', 3),
                    $m('Latín', 'Latin', 3),
                    $m('Música', 'Music', 3),
                    $sle('', 3),
                    $m('Tecnología', 'Technology', 3),
                ]),
                $g('optativa', 'Proyecto de investigación', 'Research Project', 2, 1, [
                    $m('Creaciones Audiovisuales y Plásticas', 'Audiovisual and Visual Arts Creation', 2),
                    $m('Creaciones Escénico-Musicales', 'Stage and Music Creation', 2),
                    $m('Educación Financiera y Consumo Responsable', 'Financial Education and Responsible Consumption', 2),
                    $m('El Mundo Clásico: Lenguaje, Historia y Patrimonio', 'The Classical World: Language, History and Heritage', 2),
                    $m('Filosofía, Retórica y Argumentación', 'Philosophy, Rhetoric and Argumentation', 2),
                    $m('Investigación Científica e Innovación Tecnológica', 'Scientific Research and Technological Innovation', 2),
                ]),
                $tutoria,
            ]],
        ];

        $optativas1 = $g('optativa', 'Optativas: una de 4 periodos o dos de 2', 'Electives: one of 4 periods or two of 2', 4, null, [
            $sle('I', 4),
            $m('Otra materia de modalidad', 'Another subject from the track', 4),
            $m('Anatomía Aplicada', 'Applied Anatomy', 2),
            $m('Digitalización y Ofimática', 'Digitalisation and Office Software', 2),
            $m('Finanzas Responsables', 'Responsible Finance', 2),
            $m('Herencia y Mitología Clásicas', 'Classical Heritage and Mythology', 2),
            $m('Música, Espectáculo y Comunicación', 'Music, Performance and Communication', 2),
        ]);
        $optativas2 = $g('optativa', 'Optativas: una de 4 periodos o dos de 2', 'Electives: one of 4 periods or two of 2', 4, null, [
            $m('Fundamentos de Administración y Gestión', 'Fundamentals of Administration and Management', 4),
            $m('Otra materia de modalidad', 'Another subject from the track', 4),
            $sle('II', 4),
            $m('Digitalización y Programación', 'Digitalisation and Programming', 2),
            $m('Electrotecnia', 'Electrical Engineering', 2),
            $m('Imagen Digital', 'Digital Imaging', 2),
            $m('Imagen y Sonido', 'Image and Sound', 2),
            $m('Nuevos Medios Audiovisuales', 'New Audiovisual Media', 2),
            $m('Pervivencia Clásica y Mitología', 'Classical Legacy and Mythology', 2),
            $m('Producción e Interpretación Musical', 'Music Production and Performance', 2),
            $m('Psicología', 'Psychology', 2),
        ]);
        $comunes1 = $g('comun', 'Materias comunes', 'Common subjects', 15, null, [
            $fisica(2),
            $m('Filosofía', 'Philosophy', 3),
            $m('Lengua Castellana y Literatura I', 'Spanish Language and Literature I', 5),
            $m('Lengua Extranjera I (Inglés)', 'Foreign Language I (English)', 4),
            $religion(1),
        ]);
        $comunes2 = $g('comun', 'Materias comunes', 'Common subjects', 15, null, [
            $m('Historia de España', 'History of Spain', 4),
            $m('Historia de la Filosofía', 'History of Philosophy', 3),
            $m('Lengua Castellana y Literatura II', 'Spanish Language and Literature II', 3),
            $m('Lengua Extranjera II (Inglés)', 'Foreign Language II (English)', 4),
            $religion(1),
        ]);
        $obligatoria = static fn (array $materias): array => $g(
            'modalidad', 'Una materia obligatoria', 'One compulsory subject', 4, 1, $materias
        );
        $aElegir = static fn (array $materias): array => $g(
            'modalidad',
            'Dos materias a elegir (distintas de la obligatoria)',
            'Two subjects to choose (different from the compulsory one)',
            8,
            2,
            $materias
        );
        $mcs1 = $m('Matemáticas Aplicadas a las Ciencias Sociales I', 'Mathematics Applied to Social Sciences I', 4);
        $mcs2 = $m('Matemáticas Aplicadas a las Ciencias Sociales II', 'Mathematics Applied to Social Sciences II', 4);
        $latin1 = $m('Latín I', 'Latin I', 4);
        $latin2 = $m('Latín II', 'Latin II', 4);

        $ct = 'bachillerato-ciencias-tecnologia';
        $hcs = 'bachillerato-humanidades-ciencias-sociales';
        $bach = [
            ['ensenanza_slug' => $ct, 'curso' => '1BACH', 'grupos' => [
                $comunes1,
                $obligatoria([$m('Matemáticas I', 'Mathematics I', 4)]),
                $aElegir([
                    $m('Biología, Geología y Ciencias Ambientales', 'Biology, Geology and Environmental Sciences', 4),
                    $m('Dibujo Técnico I', 'Technical Drawing I', 4),
                    $m('Física y Química', 'Physics and Chemistry', 4),
                    $m('Tecnología e Ingeniería I', 'Technology and Engineering I', 4),
                ]),
                $optativas1,
            ]],
            ['ensenanza_slug' => $ct, 'curso' => '2BACH', 'grupos' => [
                $comunes2,
                $obligatoria([$m('Matemáticas II', 'Mathematics II', 4), $mcs2]),
                $aElegir([
                    $m('Biología', 'Biology', 4),
                    $m('Dibujo Técnico II', 'Technical Drawing II', 4),
                    $m('Física', 'Physics', 4),
                    $m('Geología y Ciencias Ambientales', 'Geology and Environmental Sciences', 4),
                    $m('Química', 'Chemistry', 4),
                    $m('Tecnología e Ingeniería II', 'Technology and Engineering II', 4),
                ]),
                $optativas2,
            ]],
            ['ensenanza_slug' => $hcs, 'curso' => '1BACH', 'grupos' => [
                $comunes1,
                $obligatoria([$latin1, $mcs1]),
                $aElegir([
                    $m('Economía', 'Economics', 4),
                    $m('Griego I', 'Greek I', 4),
                    $m('Historia del Mundo Contemporáneo', 'Contemporary World History', 4),
                    $latin1,
                    $m('Literatura Universal', 'World Literature', 4),
                    $mcs1,
                ]),
                $optativas1,
            ]],
            ['ensenanza_slug' => $hcs, 'curso' => '2BACH', 'grupos' => [
                $comunes2,
                $obligatoria([$latin2, $mcs2]),
                $aElegir([
                    $m('Empresa y Diseño de Modelos de Negocio', 'Business and Business Model Design', 4),
                    $m('Geografía', 'Geography', 4),
                    $m('Griego II', 'Greek II', 4),
                    $m('Historia del Arte', 'Art History', 4),
                    $latin2,
                    $mcs2,
                ]),
                $optativas2,
            ]],
        ];

        return [...$eso, ...$bach];
    }

    /**
     * Optativas reales: todas las materias `optativa` del plan salvo «Otra materia
     * de modalidad». Sin descripciones (el centro no las publica).
     *
     * @return list<array{slug:string,nombre_es:string,nombre_en:string,descripcion_es:null,descripcion_en:null}>
     */
    public static function materiasOptativas(): array
    {
        $materias = [];
        foreach (self::optativasDelPlan() as $o) {
            $materias[$o['slug']] ??= [
                'slug' => $o['slug'],
                'nombre_es' => $o['nombre_es'],
                'nombre_en' => $o['nombre_en'],
                'descripcion_es' => null,
                'descripcion_en' => null,
            ];
        }

        return array_values($materias);
    }

    /** @return list<array{materia_slug:string,ensenanza_slug:string,nivel:string}> */
    public static function ofertasOptativas(): array
    {
        $ofertas = [];
        foreach (self::optativasDelPlan() as $o) {
            $ensenanza = str_ends_with($o['curso'], 'BACH') ? 'bachillerato' : 'eso';
            $ofertas["{$o['slug']}:$ensenanza:{$o['curso']}"] = [
                'materia_slug' => $o['slug'],
                'ensenanza_slug' => $ensenanza,
                'nivel' => $o['curso'],
            ];
        }

        return array_values($ofertas);
    }

    /** @return list<array{slug:string,nombre_es:string,nombre_en:string,curso:string}> */
    private static function optativasDelPlan(): array
    {
        $out = [];
        foreach (self::planEstudios() as $entrada) {
            foreach ($entrada['grupos'] as $grupo) {
                if ($grupo['tipo'] !== 'optativa') {
                    continue;
                }
                foreach ($grupo['materias'] as $materia) {
                    if ($materia['nombre_es'] === 'Otra materia de modalidad') {
                        continue;
                    }
                    $out[] = [
                        'slug' => Slug::from($materia['nombre_es']),
                        'nombre_es' => $materia['nombre_es'],
                        'nombre_en' => $materia['nombre_en'],
                        'curso' => $entrada['curso'],
                    ];
                }
            }
        }

        return $out;
    }

    /**
     * Programas del centro agrupables por categoría (8–12 en el seed).
     *
     * @return list<array{slug:string,categoria:string,titulo_es:string,titulo_en:string,descripcion_es:string,descripcion_en:string,orden:int,departamentos:list<string>}>
     */
    public static function programas(): array
    {
        return [
            [
                'slug' => 'erasmus-plus',
                'categoria' => 'educativo',
                'titulo_es' => 'Erasmus+',
                'titulo_en' => 'Erasmus+',
                'descripcion_es' => 'Movilidad europea del alumnado y del profesorado con centros socios.',
                'descripcion_en' => 'European mobility for students and teachers with partner schools.',
                'orden' => 1,
                'departamentos' => ['ingles', 'frances'],
                // Documento adjunto (entidad `documentos`, categoría programa)
                'documento' => 'Proyecto Erasmus+ 2026/2027',
            ],
            [
                'slug' => 'etwinning',
                'categoria' => 'educativo',
                'titulo_es' => 'eTwinning',
                'titulo_en' => 'eTwinning',
                'descripcion_es' => 'Proyectos colaborativos en línea con centros educativos de otros países europeos.',
                'descripcion_en' => 'Online collaborative projects with schools in other European countries.',
                'orden' => 2,
                'departamentos' => ['ingles', 'tecnologia'],
            ],
            [
                'slug' => 'bachillerato-internacional',
                'categoria' => 'educativo',
                'titulo_es' => 'Bachillerato Internacional',
                'titulo_en' => 'International Baccalaureate',
                'descripcion_es' => 'Programa del Diploma con currículo internacional, evaluación externa y enfoque en la investigación y el pensamiento crítico.',
                'descripcion_en' => 'Diploma Programme with an international curriculum, external assessment and a focus on inquiry and critical thinking.',
                'orden' => 3,
                'departamentos' => ['filosofia', 'ingles'],
            ],
            [
                'slug' => 'seccion-bilingue',
                'categoria' => 'educativo',
                'titulo_es' => 'Sección bilingüe',
                'titulo_en' => 'Bilingual section',
                'descripcion_es' => 'Materias impartidas en inglés con auxiliares de conversación.',
                'descripcion_en' => 'Subjects taught in English with conversation assistants.',
                'orden' => 4,
                'departamentos' => ['ingles', 'geografia-historia'],
            ],
            [
                'slug' => 'fp-dual',
                'categoria' => 'educativo',
                'titulo_es' => 'Formación Profesional dual',
                'titulo_en' => 'Dual vocational training',
                'descripcion_es' => 'Formación en empresa alternada con la actividad en el aula.',
                'descripcion_en' => 'Company training alternating with classroom activity.',
                'orden' => 5,
                'departamentos' => ['informatica', 'economia'],
            ],
            [
                'slug' => 'plan-lector',
                'categoria' => 'plan_centro',
                'titulo_es' => 'Plan lector',
                'titulo_en' => 'Reading plan',
                'descripcion_es' => 'Club de lectura, apadrinamiento lector y dinamización de la biblioteca.',
                'descripcion_en' => 'Reading club, reading buddies and library activities.',
                'orden' => 6,
                'departamentos' => ['lengua'],
            ],
            [
                'slug' => 'plan-digital',
                'categoria' => 'plan_centro',
                'titulo_es' => 'Plan digital de centro',
                'titulo_en' => 'Digital school plan',
                'descripcion_es' => 'Competencia digital, uso seguro de la red y aula virtual.',
                'descripcion_en' => 'Digital competence, safe internet use and virtual classroom.',
                'orden' => 7,
                'departamentos' => ['informatica', 'tecnologia'],
            ],
            [
                'slug' => 'escuela-sostenible',
                'categoria' => 'plan_centro',
                'titulo_es' => 'Escuela sostenible',
                'titulo_en' => 'Sustainable school',
                'descripcion_es' => 'Reciclaje, eficiencia energética y movilidad sostenible.',
                'descripcion_en' => 'Recycling, energy efficiency and sustainable mobility.',
                'orden' => 8,
                'departamentos' => ['biologia-geologia', 'fisica-quimica'],
            ],
            [
                'slug' => 'convivencia-positiva',
                'categoria' => 'plan_centro',
                'titulo_es' => 'Convivencia positiva',
                'titulo_en' => 'Positive coexistence',
                'descripcion_es' => 'Mediación entre iguales, tutoría entre compañeros y aula de convivencia.',
                'descripcion_en' => 'Peer mediation, peer tutoring and coexistence classroom.',
                'orden' => 9,
                'departamentos' => ['orientacion', 'filosofia'],
            ],
            [
                'slug' => 'huerto-escolar',
                'categoria' => 'actividad',
                'titulo_es' => 'Huerto escolar',
                'titulo_en' => 'School garden',
                'descripcion_es' => 'Cultivo ecológico, compostaje y talleres con las familias.',
                'descripcion_en' => 'Organic growing, composting and workshops with families.',
                'orden' => 10,
                'departamentos' => ['biologia-geologia'],
            ],
            [
                'slug' => 'olimpiadas-cientificas',
                'categoria' => 'actividad',
                'titulo_es' => 'Olimpiadas científicas',
                'titulo_en' => 'Science olympiads',
                'descripcion_es' => 'Preparación y participación en olimpiadas de matemáticas, física y química.',
                'descripcion_en' => 'Preparation and participation in mathematics, physics and chemistry olympiads.',
                'orden' => 11,
                'departamentos' => ['matematicas', 'fisica-quimica'],
            ],
            [
                'slug' => 'radio-escolar',
                'categoria' => 'actividad',
                'titulo_es' => 'Radio escolar',
                'titulo_en' => 'School radio',
                'descripcion_es' => 'Podcast y programas en directo producidos por el alumnado.',
                'descripcion_en' => 'Podcasts and live shows produced by students.',
                'orden' => 12,
                'departamentos' => ['lengua', 'musica'],
            ],
            [
                'slug' => 'plan-igualdad',
                'categoria' => 'plan_centro',
                'titulo_es' => 'Plan de igualdad',
                'titulo_en' => 'Equality plan',
                'descripcion_es' => 'Coeducación, lenguaje inclusivo y prevención de la violencia de género en todas las etapas.',
                'descripcion_en' => 'Co-education, inclusive language and prevention of gender violence at every stage.',
                'orden' => 13,
                'departamentos' => ['orientacion', 'filosofia'],
            ],
            [
                'slug' => 'bienestar-emocional',
                'categoria' => 'plan_centro',
                'titulo_es' => 'Bienestar emocional',
                'titulo_en' => 'Emotional wellbeing',
                'descripcion_es' => 'Programa de educación emocional y detección temprana del malestar, con apoyo del departamento de orientación.',
                'descripcion_en' => 'Emotional education and early detection of distress, supported by the guidance department.',
                'orden' => 14,
                'departamentos' => ['orientacion'],
            ],
            [
                'slug' => 'atencion-diversidad',
                'categoria' => 'plan_centro',
                'titulo_es' => 'Plan de atención a la diversidad',
                'titulo_en' => 'Diversity support plan',
                'descripcion_es' => 'Medidas de apoyo, refuerzo y adaptación para que cada estudiante avance a su ritmo.',
                'descripcion_en' => 'Support, reinforcement and adaptation measures so each student progresses at their own pace.',
                'orden' => 15,
                'departamentos' => ['orientacion', 'lengua'],
            ],
            [
                'slug' => 'accion-tutorial',
                'categoria' => 'plan_centro',
                'titulo_es' => 'Plan de acción tutorial',
                'titulo_en' => 'Tutorial action plan',
                'descripcion_es' => 'Sesiones de tutoría, orientación académica y profesional y coordinación con las familias.',
                'descripcion_en' => 'Tutorial sessions, academic and career guidance and coordination with families.',
                'orden' => 16,
                'departamentos' => ['orientacion'],
            ],
            [
                'slug' => 'educacion-salud',
                'categoria' => 'plan_centro',
                'titulo_es' => 'Educación para la salud',
                'titulo_en' => 'Health education',
                'descripcion_es' => 'Hábitos saludables, prevención de adicciones y primeros auxilios en colaboración con el centro de salud.',
                'descripcion_en' => 'Healthy habits, addiction prevention and first aid together with the local health centre.',
                'orden' => 17,
                'departamentos' => ['biologia-geologia', 'educacion-fisica'],
            ],
            [
                'slug' => 'diversificacion-curricular',
                'categoria' => 'educativo',
                'titulo_es' => 'Programa de diversificación curricular',
                'titulo_en' => 'Curricular diversification programme',
                'descripcion_es' => 'Organización por ámbitos en 3º y 4º de ESO para alcanzar el título de Graduado en ESO.',
                'descripcion_en' => 'Subject areas in years 3 and 4 of ESO to obtain the secondary education certificate.',
                'orden' => 18,
                'departamentos' => ['lengua', 'matematicas'],
            ],
            [
                'slug' => 'aula-emprendimiento',
                'categoria' => 'educativo',
                'titulo_es' => 'Aula de emprendimiento',
                'titulo_en' => 'Entrepreneurship lab',
                'descripcion_es' => 'Proyectos de empresa simulada con el alumnado de Bachillerato y de los ciclos de Administración.',
                'descripcion_en' => 'Simulated company projects with Baccalaureate and Administration students.',
                'orden' => 19,
                'departamentos' => ['economia'],
            ],
            [
                'slug' => 'robotica-programacion',
                'categoria' => 'actividad',
                'titulo_es' => 'Robótica y programación',
                'titulo_en' => 'Robotics and coding',
                'descripcion_es' => 'Taller de robótica educativa, impresión 3D y participación en competiciones regionales.',
                'descripcion_en' => 'Educational robotics, 3D printing and regional competitions.',
                'orden' => 20,
                'departamentos' => ['tecnologia', 'informatica'],
            ],
            [
                'slug' => 'biblioteca-escolar',
                'categoria' => 'actividad',
                'titulo_es' => 'Biblioteca escolar',
                'titulo_en' => 'School library',
                'descripcion_es' => 'Club de lectura, préstamo, encuentros con autores y espacio de estudio en recreos.',
                'descripcion_en' => 'Reading club, lending, author visits and study space at break time.',
                'orden' => 21,
                'departamentos' => ['lengua'],
            ],
            [
                'slug' => 'deporte-escolar',
                'categoria' => 'actividad',
                'titulo_es' => 'Deporte escolar',
                'titulo_en' => 'School sport',
                'descripcion_es' => 'Ligas internas en los recreos y participación en los juegos deportivos escolares.',
                'descripcion_en' => 'In-school leagues at break time and participation in the school sports games.',
                'orden' => 22,
                'departamentos' => ['educacion-fisica'],
            ],
            [
                'slug' => 'teatro-escolar',
                'categoria' => 'actividad',
                'titulo_es' => 'Teatro escolar',
                'titulo_en' => 'School theatre',
                'descripcion_es' => 'Grupo de teatro que prepara un montaje anual y participa en certámenes de la Región.',
                'descripcion_en' => 'Drama group that stages an annual production and takes part in regional festivals.',
                'orden' => 23,
                'departamentos' => ['lengua', 'musica'],
            ],
        ];
    }

    // --- E4: noticias, páginas editoriales, documentos y enlaces ---

    /**
     * Noticias de demostración. Las fechas son relativas a $now para que el
     * listado público siempre tenga contenido vigente y pueda paginar.
     *
     * @return list<array{slug:string,titulo_es:string,titulo_en:string,resumen_es:string,resumen_en:string,cuerpo_es:string,categoria:string,destacado:int,publicado_en:string}>
     */
    public static function noticias(DateTimeImmutable $now): array
    {
        $base = $now->setTime(9, 0);
        $rows = [
            ['apertura-curso-2026-2027', 'Apertura del curso 2026/2027', 'Opening of the 2026/2027 school year',
                'El centro da la bienvenida a las familias y presenta las novedades del curso.',
                'The school welcomes families and presents the new school year.',
                "## Un curso con nuevos retos\n\nEl claustro ha preparado una programación que refuerza la lectura, la competencia digital y el acompañamiento tutorial.\n\nLas familias pueden consultar el calendario escolar y los horarios de atención en la secretaría del centro.",
                'institucional', 1, 2],
            ['jornada-puertas-abiertas', 'Jornada de puertas abiertas', 'Open day',
                'Visitas guiadas por las instalaciones y presentación de la oferta educativa.',
                'Guided tours and presentation of the educational offer.',
                "## Ven a conocernos\n\nLa jornada incluye visitas al laboratorio, los talleres de FP y la biblioteca, además de una charla informativa sobre el proceso de admisión.\n\nNo es necesario inscribirse previamente.",
                'institucional', 1, 5],
            ['feria-de-la-ciencia', 'Feria de la Ciencia', 'Science fair',
                'El alumnado de ESO y Bachillerato expone sus experimentos en el patio central.',
                'Secondary and baccalaureate students present their experiments in the central courtyard.',
                "## Ciencia hecha en el aula\n\nLos proyectos abordan la energía, el agua y la salud desde un enfoque práctico.\n\nEl jurado, formado por profesorado y familias, destacará las propuestas con mayor rigor y originalidad.",
                'academico', 0, 9],
            ['charla-fp-empresa', 'Charla sobre FP y empresa', 'Talk on vocational training and business',
                'Empresas de Lorca explican la formación en empresa a los ciclos formativos.',
                'Local companies explain in-company training to vocational students.',
                "## Puente entre el aula y la empresa\n\nLa sesión detalla cómo funciona la FP dual, qué perfiles demanda el tejido productivo de la comarca y cómo preparar una candidatura.\n\nAl finalizar habrá turno de preguntas.",
                'academico', 0, 14],
            ['concierto-de-invierno', 'Concierto de invierno', 'Winter concert',
                'El coro y la orquesta del centro ofrecen su concierto de fin de trimestre.',
                'The school choir and orchestra perform their end-of-term concert.',
                "## Música en el salón de actos\n\nEl programa combina piezas clásicas con arreglos de música popular.\n\nLa entrada es gratuita hasta completar aforo.",
                'cultural', 0, 20],
            ['ruta-por-el-patrimonio', 'Ruta por el patrimonio de Lorca', 'Lorca heritage route',
                'Salida didáctica al casco histórico y al castillo con el alumnado de 2.º de ESO.',
                'Educational trip to the historic centre and castle with 2nd year ESO students.',
                "## Historia a cielo abierto\n\nLa actividad recorre la judería, la colegiata de San Patricio y el castillo.\n\nEl alumnado prepara previamente un cuaderno de campo que completará durante la visita.",
                'academico', 0, 27],
            ['hackathon-daw', 'Hackathon de Desarrollo Web', 'Web development hackathon',
                'Maratón de desarrollo por equipos del ciclo de Desarrollo de Aplicaciones Web.',
                'Team development marathon for the Web Application Development course.',
                "## Cuarenta y ocho horas de código\n\nLos equipos parten de un reto propuesto por una empresa colaboradora y presentan su solución ante un jurado.\n\nSe valoran la accesibilidad, el rendimiento y la calidad del código.",
                'academico', 1, 35],
            ['entrega-de-notas', 'Entrega de notas de la evaluación', 'Report card day',
                'Las tutorías atienden a las familias tras la sesión de evaluación.',
                'Tutors meet families after the assessment session.',
                "## Acompañamiento a las familias\n\nAdemás de las calificaciones, las tutorías comparten orientaciones para el siguiente trimestre.\n\nSe recomienda solicitar cita previa si se necesita una entrevista más extensa.",
                'institucional', 0, 44],
            ['dia-de-la-paz', 'Día de la Paz', 'Peace day',
                'Actividades conjuntas de tutoría y un mural colaborativo en el patio.',
                'Joint tutor group activities and a collaborative mural in the courtyard.',
                "## Construir convivencia\n\nCada grupo aporta una pieza al mural con mensajes sobre el diálogo y la resolución pacífica de conflictos.\n\nLa jornada termina con la lectura de un manifiesto elaborado por el alumnado.",
                'cultural', 0, 55],
            ['torneo-de-debate', 'Torneo de debate', 'Debate tournament',
                'Equipos de Bachillerato defienden sus argumentos en el salón de actos.',
                'Baccalaureate teams defend their arguments in the assembly hall.',
                "## Pensamiento crítico en acción\n\nEl torneo sigue el formato de debate académico y aborda temas de actualidad.\n\nEl equipo ganador representará al centro en la fase comarcal.",
                'academico', 0, 70],
            ['semana-del-huerto', 'Semana del huerto escolar', 'School garden week',
                'Talleres de siembra, compostaje y cocina saludable con las familias.',
                'Sowing, composting and healthy cooking workshops with families.',
                "## Aprender con las manos\n\nEl huerto escolar cumple su tercer curso y este año incorpora un sistema de riego por goteo.\n\nLas familias pueden participar en los talleres de los sábados.",
                'cultural', 0, 90],
            ['reconocimiento-erasmus', 'Reconocimiento Erasmus+', 'Erasmus+ recognition',
                'El centro recibe un sello europeo por sus proyectos de movilidad.',
                'The school receives a European seal for its mobility projects.',
                "## Europa en el aula\n\nEl reconocimiento valora la calidad de los intercambios y su impacto en la comunidad educativa.\n\nDurante el acto se presentarán los resultados de los últimos proyectos.",
                'institucional', 0, 120],
        ];

        $out = [];
        foreach ($rows as [$slug, $titulo, $tituloEn, $resumen, $resumenEn, $cuerpo, $categoria, $destacado, $dias]) {
            $out[] = [
                'slug' => $slug,
                'titulo_es' => $titulo,
                'titulo_en' => $tituloEn,
                'resumen_es' => $resumen,
                'resumen_en' => $resumenEn,
                'cuerpo_es' => $cuerpo,
                'categoria' => $categoria,
                'destacado' => $destacado,
                'publicado_en' => $base->modify(sprintf('-%d days', $dias))->format('Y-m-d H:i:s'),
            ];
        }
        return $out;
    }

    /**
     * Páginas editoriales de Familias, Secretaría y Organización.
     *
     * @return list<array{slug:string,titulo_es:string,titulo_en:string,bloques:list<string>}>
     */
    public static function paginas(): array
    {
        return [
            [
                'slug' => 'horarios',
                'titulo_es' => 'Horarios',
                'titulo_en' => 'Timetables',
                'bloques' => [
                    "## Horario general del centro\n\nEl centro abre de **lunes a viernes de 8:00 a 14:30**. Las actividades extraescolares se desarrollan por la tarde según el calendario de cada departamento.",
                    "## Atención a familias\n\nLas tutorías se celebran los **martes de 16:30 a 18:30**. Se recomienda solicitar cita previa en secretaría para garantizar la disponibilidad del profesorado.",
                ],
            ],
            [
                'slug' => 'calendario',
                'titulo_es' => 'Calendario escolar',
                'titulo_en' => 'School calendar',
                'bloques' => [
                    "## Trimestres\n\nEl curso se organiza en tres trimestres. Las fechas de inicio y fin de cada uno se publican en la secretaría y en el tablón de anuncios.",
                    "## Días no lectivos\n\nLos festivos locales y autonómicos se recogen en el calendario oficial de la Consejería de Educación. El centro comunica cualquier cambio por los canales habituales.",
                ],
            ],
            [
                'slug' => 'criterios-evaluacion',
                'titulo_es' => 'Criterios de evaluación',
                'titulo_en' => 'Assessment criteria',
                'bloques' => [
                    "## Evaluación por competencias\n\nLos criterios de evaluación de cada materia se detallan en las programaciones didácticas de los departamentos, disponibles para las familias.",
                    "## Recuperaciones\n\nEl alumnado con materias pendientes dispone de un plan de recuperación con seguimiento tutorial. Las fechas se comunican al inicio de cada trimestre.",
                ],
            ],
            [
                'slug' => 'atencion',
                'titulo_es' => 'Atención a familias',
                'titulo_en' => 'Family support',
                'bloques' => [
                    "## Canales de atención\n\nLa secretaría atiende presencialmente en horario de mañana y por teléfono. El correo electrónico del centro es el canal preferente para consultas generales.",
                    "## Tutorías\n\nCada grupo tiene un tutor o tutora que acompaña al alumnado y a su familia durante el curso. La cita se solicita a través de la secretaría o del aula virtual.",
                ],
            ],
            [
                'slug' => 'tutoriales',
                'titulo_es' => 'Tutoriales de plataformas',
                'titulo_en' => 'Platform tutorials',
                'bloques' => [
                    "## Aula virtual\n\nEl aula virtual centraliza materiales, tareas y calificaciones. En el tutorial se explican el acceso, la entrega de tareas y la consulta de notas.",
                    "## Comunicación con el centro\n\nLas familias reciben las comunicaciones oficiales por la plataforma corporativa. Si tienes problemas de acceso, contacta con la secretaría.",
                ],
            ],
            [
                'slug' => 'equipos-docentes',
                'titulo_es' => 'Equipos docentes',
                'titulo_en' => 'Teaching teams',
                'bloques' => [
                    "## Qué es el equipo docente\n\nCada grupo tiene un equipo docente formado por todo el profesorado que le imparte clase, coordinado por el tutor o la tutora. Se reúne en las sesiones de evaluación y siempre que la marcha del grupo lo requiera.",
                    "## Cómo contactar\n\nLa composición de cada equipo se comunica a las familias al inicio de curso por la plataforma corporativa. Para hablar con un profesor o profesora concreto, solicita tutoría a través del tutor o tutora del grupo.",
                    "## Coordinación con las familias\n\nEl equipo docente acuerda las medidas de refuerzo y los planes de recuperación, y el tutor o la tutora informa a las familias tras cada evaluación.",
                ],
            ],
            [
                'slug' => 'rincon-de-pensar',
                'titulo_es' => 'El rincón de pensar',
                'titulo_en' => 'Thinking corner',
                'bloques' => [
                    "## Qué es\n\nEl rincón de pensar es un espacio para que alumnado y familias compartan reflexiones, inquietudes o propuestas sobre la convivencia en el centro, sin que tenga que ser una queja formal.",
                    "## Cómo funciona\n\nEscribe tu reflexión en el formulario de esta página. La recibe el equipo de convivencia, que la trata de forma confidencial y, si dejas tu correo, te responde.",
                    "## Confidencialidad\n\nTus datos solo se usan para responderte. Si se trata de una situación urgente o de acoso, comunícalo también al tutor o tutora o a jefatura de estudios.",
                ],
            ],
            [
                'slug' => 'convivencia',
                'titulo_es' => 'Guía de convivencia',
                'titulo_en' => 'Coexistence guide',
                'bloques' => [
                    "## Normas de convivencia\n\nEl plan de convivencia recoge los derechos y deberes de la comunidad educativa, así como las medidas preventivas y de mediación.",
                    "## Mediación entre iguales\n\nEl alumnado mediador recibe formación específica y participa en la resolución de conflictos de forma voluntaria y confidencial.",
                ],
            ],
            [
                'slug' => 'cita-previa',
                'titulo_es' => 'Cita previa',
                'titulo_en' => 'Appointments',
                'bloques' => [
                    "## Cómo solicitar cita\n\nRellena el formulario de esta página indicando el trámite y la fecha que prefieres: secretaría te confirmará la cita por correo electrónico. También puedes pedirla por teléfono o presencialmente. Para las tutorías, utiliza el aula virtual o contacta con el tutor o tutora.",
                    "## Documentación\n\nTrae el DNI o documento identificativo y, si procede, la documentación específica del trámite que vayas a realizar.",
                ],
            ],
            [
                'slug' => 'tramites',
                'titulo_es' => 'Trámites administrativos',
                'titulo_en' => 'Administrative procedures',
                'bloques' => [
                    "## Matrícula y traslados\n\nLa matrícula se formaliza en los plazos que publica la Consejería de Educación. Los traslados de expediente se solicitan en secretaría.",
                    "## Certificados y becas\n\nPuedes solicitar certificados de matrícula y de notas en secretaría. La tramitación de becas se realiza preferentemente por vía electrónica.",
                ],
            ],
        ];
    }

    /**
     * Archivos de ejemplo versionados en backend/database/seed-files. El seed los
     * copia a storage/uploads para que las descargas funcionen en local.
     *
     * @return array<string,array{fichero:string,nombre_original:string,mime:string,descripcion_es:string}>
     */
    public static function archivosDemo(): array
    {
        return [
            'calendario' => [
                'fichero' => 'calendario-escolar.pdf',
                'nombre_original' => 'calendario-escolar-2026-2027.pdf',
                'mime' => 'application/pdf',
                'descripcion_es' => 'Calendario escolar del curso 2026/2027.',
            ],
            'convivencia' => [
                'fichero' => 'plan-convivencia.pdf',
                'nombre_original' => 'plan-de-convivencia.pdf',
                'mime' => 'application/pdf',
                'descripcion_es' => 'Plan de convivencia del centro.',
            ],
            'matricula' => [
                'fichero' => 'solicitud-matricula.pdf',
                'nombre_original' => 'solicitud-de-matricula.pdf',
                'mime' => 'application/pdf',
                'descripcion_es' => 'Formulario de solicitud de matrícula.',
            ],
            'atencion' => [
                'fichero' => 'horario-atencion.pdf',
                'nombre_original' => 'horario-de-atencion-a-familias.pdf',
                'mime' => 'application/pdf',
                'descripcion_es' => 'Horario de atención a familias en secretaría.',
            ],
            'salida' => [
                'fichero' => 'autorizacion-salida.pdf',
                'nombre_original' => 'autorizacion-de-salida.pdf',
                'mime' => 'application/pdf',
                'descripcion_es' => 'Autorización para actividades fuera del centro.',
            ],
            'erasmus' => [
                'fichero' => 'proyecto-erasmus.pdf',
                'nombre_original' => 'proyecto-erasmus-2026-2027.pdf',
                'mime' => 'application/pdf',
                'descripcion_es' => 'Proyecto de movilidad Erasmus+ del curso 2026/2027.',
            ],
            'programacion' => [
                'fichero' => 'programacion-daw.pdf',
                'nombre_original' => 'programacion-didactica-daw.pdf',
                'mime' => 'application/pdf',
                'descripcion_es' => 'Programación didáctica del ciclo de Desarrollo de Aplicaciones Web.',
            ],
        ];
    }

    /**
     * Documentos publicados. `archivo` referencia una clave de archivosDemo().
     *
     * @return list<array{titulo_es:string,titulo_en:string,descripcion_es:string,descripcion_en:string,categoria_slug:string,archivo:string,ensenanza_slug:string|null}>
     */
    public static function documentos(): array
    {
        return [
            [
                'titulo_es' => 'Calendario escolar 2026/2027',
                'titulo_en' => 'School calendar 2026/2027',
                'descripcion_es' => 'Fechas de inicio y fin de trimestre, festivos y periodos de evaluación.',
                'descripcion_en' => 'Term start and end dates, holidays and assessment periods.',
                'categoria_slug' => 'institucional',
                'archivo' => 'calendario',
                'ensenanza_slug' => null,
            ],
            [
                'titulo_es' => 'Programación didáctica de DAW',
                'titulo_en' => 'DAW teaching programme',
                'descripcion_es' => 'Objetivos, contenidos y criterios de evaluación del ciclo.',
                'descripcion_en' => 'Objectives, contents and assessment criteria for the course.',
                'categoria_slug' => 'institucional',
                'archivo' => 'programacion',
                'ensenanza_slug' => 'desarrollo-aplicaciones-web',
            ],
            [
                'titulo_es' => 'Plan de convivencia',
                'titulo_en' => 'Coexistence plan',
                'descripcion_es' => 'Normas, medidas preventivas y protocolo de mediación.',
                'descripcion_en' => 'Rules, preventive measures and mediation protocol.',
                'categoria_slug' => 'familias',
                'archivo' => 'convivencia',
                'ensenanza_slug' => null,
            ],
            [
                'titulo_es' => 'Autorización de salida',
                'titulo_en' => 'Trip authorisation',
                'descripcion_es' => 'Formulario para autorizar actividades fuera del centro.',
                'descripcion_en' => 'Form to authorise activities outside the school.',
                'categoria_slug' => 'familias',
                'archivo' => 'salida',
                'ensenanza_slug' => null,
            ],
            [
                'titulo_es' => 'Horario de atención a familias',
                'titulo_en' => 'Family support timetable',
                'descripcion_es' => 'Días y horas de atención presencial en secretaría.',
                'descripcion_en' => 'Days and times for in-person support at the office.',
                'categoria_slug' => 'horarios',
                'archivo' => 'atencion',
                'ensenanza_slug' => null,
            ],
            [
                'titulo_es' => 'Proyecto Erasmus+ 2026/2027',
                'titulo_en' => 'Erasmus+ project 2026/2027',
                'descripcion_es' => 'Objetivos, centros socios y calendario de movilidades del programa.',
                'descripcion_en' => 'Objectives, partner schools and mobility calendar of the programme.',
                'categoria_slug' => 'programa',
                'archivo' => 'erasmus',
                'ensenanza_slug' => null,
            ],
            [
                'titulo_es' => 'Solicitud de matrícula',
                'titulo_en' => 'Enrolment application',
                'descripcion_es' => 'Formulario oficial para formalizar la matrícula.',
                'descripcion_en' => 'Official form to complete enrolment.',
                'categoria_slug' => 'secretaria',
                'archivo' => 'matricula',
                'ensenanza_slug' => null,
            ],
        ];
    }

    /** @return list<array{grupo:string,titulo_es:string,titulo_en:string,url:string,orden:int}> */
    public static function enlaces(): array
    {
        return [
            ['grupo' => 'plataformas', 'titulo_es' => 'Aula virtual', 'titulo_en' => 'Virtual classroom', 'url' => 'https://aula.iesramonarcas.example', 'orden' => 1],
            ['grupo' => 'plataformas', 'titulo_es' => 'Correo corporativo', 'titulo_en' => 'School email', 'url' => 'https://correo.iesramonarcas.example', 'orden' => 2],
            ['grupo' => 'plataformas', 'titulo_es' => 'PASEN', 'titulo_en' => 'PASEN', 'url' => 'https://pasen.iesramonarcas.example', 'orden' => 3],
            ['grupo' => 'familias', 'titulo_es' => 'AMPA del centro', 'titulo_en' => 'Parents association', 'url' => 'https://ampa.iesramonarcas.example', 'orden' => 1],
            ['grupo' => 'familias', 'titulo_es' => 'Consejería de Educación', 'titulo_en' => 'Regional education department', 'url' => 'https://educacion.murcia.example', 'orden' => 2],
            ['grupo' => 'secretaria', 'titulo_es' => 'Sede electrónica', 'titulo_en' => 'Electronic office', 'url' => 'https://sede.murcia.example', 'orden' => 1],
            ['grupo' => 'secretaria', 'titulo_es' => 'Becas y ayudas', 'titulo_en' => 'Grants and aid', 'url' => 'https://becas.educacion.example', 'orden' => 2],
            ['grupo' => 'institucional', 'titulo_es' => 'Portal de transparencia', 'titulo_en' => 'Transparency portal', 'url' => 'https://transparencia.murcia.example', 'orden' => 1],
        ];
    }

    /** @return list<array{slug:string,nombre_es:string,nombre_en:string,orden:int}> */
    public static function categoriasDocumentos(): array
    {
        return [
            ['slug' => 'institucional', 'nombre_es' => 'Documentos institucionales', 'nombre_en' => 'Institutional documents', 'orden' => 1],
            ['slug' => 'familias', 'nombre_es' => 'Documentos para familias', 'nombre_en' => 'Family documents', 'orden' => 2],
            ['slug' => 'horarios', 'nombre_es' => 'Horarios', 'nombre_en' => 'Timetables', 'orden' => 3],
            ['slug' => 'secretaria', 'nombre_es' => 'Secretaría', 'nombre_en' => 'Secretary', 'orden' => 4],
            ['slug' => 'programa', 'nombre_es' => 'Documentos de programas', 'nombre_en' => 'Programme documents', 'orden' => 5],
        ];
    }

    /**
     * Solicitudes de secretaría de ejemplo (personas y correos ficticios) para
     * que el panel de secretaría tenga datos en los tres estados.
     *
     * @return list<array{tipo:string,nombre:string,email:string,telefono:string|null,dias:int|null,franja:string|null,mensaje:string,estado:string}>
     */
    public static function solicitudesSecretaria(): array
    {
        return [
            ['tipo' => 'cita_previa', 'nombre' => 'Lucía Navarro Pérez', 'email' => 'lucia.navarro@correo.example', 'telefono' => '600 000 001', 'dias' => 3, 'franja' => 'manana', 'mensaje' => 'Necesito entregar la documentación de matrícula de 1º de Bachillerato.', 'estado' => 'pendiente'],
            ['tipo' => 'certificado', 'nombre' => 'Andrés Molina Ruiz', 'email' => 'andres.molina@correo.example', 'telefono' => null, 'dias' => null, 'franja' => null, 'mensaje' => 'Solicito un certificado de notas de 4º de ESO para una beca.', 'estado' => 'en_curso'],
            ['tipo' => 'titulo', 'nombre' => 'Carmen Sánchez López', 'email' => 'carmen.sanchez@correo.example', 'telefono' => '600 000 003', 'dias' => 7, 'franja' => 'tarde', 'mensaje' => 'Quiero recoger el título de Técnico en Gestión Administrativa.', 'estado' => 'finalizado'],
            ['tipo' => 'matricula', 'nombre' => 'Javier Romero Gil', 'email' => 'javier.romero@correo.example', 'telefono' => null, 'dias' => 5, 'franja' => 'manana', 'mensaje' => 'Duda sobre los plazos de matrícula en el ciclo de Administración y Finanzas.', 'estado' => 'pendiente'],
        ];
    }

    /** @return array<string,string> claves públicas de configuración */
    public static function configuracion(): array
    {
        return [
            'nombre_centro' => 'IES Ramón Arcas Meca',
            'localizacion' => 'Lorca, Murcia',
            'direccion' => 'Avenida Juan Carlos I, Lorca (Murcia)',
            'email_contacto' => 'info@iesramonarcas.example',
            'telefono' => '+34 968 000 000',
            'intranet_url' => 'https://intranet.ejemplo.local',
            'horario_general' => 'L-V 8:00-14:30',
            // Foto de portada (§6.2 imagen destacada): servida por el front desde public/img
            'portada_imagen' => '/img/portada-fachada.jpg',
            'portada_imagen_alt' => 'Fachada de ladrillo rojo del edificio actual del IES Ramón Arcas Meca en la avenida Juan Carlos I, con el relieve escultórico conservado del edificio de Fisac.',
        ];
    }
}
