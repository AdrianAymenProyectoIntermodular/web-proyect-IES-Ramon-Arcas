-- Entrega fase 2: solicitudes de secretaría (§6.3) y documento reutilizable en programas.
-- Migración aditiva: no modifica nada de 001.

-- Cita previa y trámites. Mismo patrón de estados que `contactos` (y que la intranet):
-- pendiente → en_curso → finalizado. Los datos personales solo los ve secretaría/admin.
CREATE TABLE solicitudes_secretaria (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM('cita_previa', 'matricula', 'certificado', 'titulo', 'otro') NOT NULL,
    nombre VARCHAR(160) NOT NULL,
    email VARCHAR(190) NOT NULL,
    telefono VARCHAR(30) NULL,
    fecha_preferida DATE NULL,
    franja ENUM('manana', 'tarde') NULL,
    mensaje TEXT NOT NULL,
    consentimiento_privacidad TINYINT(1) NOT NULL,
    estado ENUM('pendiente', 'en_curso', 'finalizado') NOT NULL DEFAULT 'pendiente',
    notas_internas TEXT NULL,
    atendido_por INT UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_solicitudes_estado (estado, created_at),
    INDEX idx_solicitudes_tipo (tipo),
    CONSTRAINT fk_solicitudes_usuario FOREIGN KEY (atendido_por) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- El PDF de un programa pasa a ser un `documento` (entidad única reutilizable, §6.3).
-- `documento_id` (→ archivos) se conserva por compatibilidad con datos existentes.
ALTER TABLE programas
    ADD COLUMN documento_ref_id INT UNSIGNED NULL AFTER documento_id,
    ADD CONSTRAINT fk_programas_documento_ref FOREIGN KEY (documento_ref_id) REFERENCES documentos(id) ON DELETE SET NULL;
