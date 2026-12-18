-- T0-8: plan de estudios de ESO y Bachillerato (materias por curso y grupo).
-- Migración aditiva: no modifica nada de 001 ni 002.

CREATE TABLE materias_plan (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ensenanza_id INT UNSIGNED NOT NULL,
    curso VARCHAR(10) NOT NULL,
    tipo ENUM('comun', 'modalidad', 'opcion', 'optativa', 'tutoria') NOT NULL,
    grupo_es VARCHAR(160) NOT NULL,
    grupo_en VARCHAR(160) NULL,
    grupo_periodos TINYINT UNSIGNED NOT NULL,
    grupo_elegir TINYINT UNSIGNED NULL,
    nombre_es VARCHAR(200) NOT NULL,
    nombre_en VARCHAR(200) NULL,
    periodos TINYINT UNSIGNED NULL,
    orden INT NOT NULL,
    INDEX idx_materias_plan_orden (ensenanza_id, curso, orden),
    CONSTRAINT fk_materias_plan_ensenanza FOREIGN KEY (ensenanza_id) REFERENCES ensenanzas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
