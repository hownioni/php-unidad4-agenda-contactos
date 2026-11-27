-- Estructura de la base de datos de la Agenda de Contactos.
-- config/db.php crea esta tabla automáticamente si no existe;
-- este archivo sirve para crearla manualmente (por ejemplo, desde phpMyAdmin).

CREATE TABLE IF NOT EXISTS contactos (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre         VARCHAR(60)  NOT NULL,
    apellido       VARCHAR(60)  NOT NULL,
    telefono       VARCHAR(20)  NOT NULL,
    foto           VARCHAR(255) NOT NULL,
    email          VARCHAR(120) NULL,
    direccion      VARCHAR(255) NULL,
    notas          TEXT         NULL,
    creado_en      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP    NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_nombre (nombre, apellido)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
