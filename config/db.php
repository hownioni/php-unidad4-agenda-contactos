<?php
/*
 * db.php
 * Conexión a MySQL/MariaDB con PDO. Las credenciales se leen de
 * config/credenciales.php, que no se sube al repositorio
 * (ver config/credenciales.ejemplo.php).
 *
 * Al terminar, la variable $pdo queda lista para usarse en la página que incluye este archivo.
 */

$archivoCredenciales = __DIR__ . '/credenciales.php';
if (!is_file($archivoCredenciales)) {
    error_log('[agenda] Falta el archivo config/credenciales.php');
    errorFatal('El sistema no está configurado todavía.');
}
$cfg = require $archivoCredenciales;

$dsn = sprintf(
    'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
    $cfg['host'],
    $cfg['puerto'],
    $cfg['base']
);

$opciones = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // los errores lanzan PDOException
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // filas como arreglos asociativos
    PDO::ATTR_EMULATE_PREPARES   => false,                  // sentencias preparadas reales en MySQL
];

try {
    $pdo = new PDO($dsn, $cfg['usuario'], $cfg['clave'], $opciones);

    // Usa en MySQL la misma zona horaria que PHP para que las fechas guardadas coincidan.
    $pdo->exec("SET time_zone = '" . date('P') . "'");

    // Crea la tabla la primera vez que se ejecuta el sistema (misma definición que database.sql).
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS contactos (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );
} catch (PDOException $ex) {
    // El detalle técnico va al log del servidor; al usuario solo se le muestra un mensaje genérico.
    error_log('[agenda] Error de conexión: ' . $ex->getMessage());
    errorFatal('No fue posible conectar con la base de datos. Intenta más tarde.');
}

unset($cfg, $dsn, $opciones, $archivoCredenciales);
