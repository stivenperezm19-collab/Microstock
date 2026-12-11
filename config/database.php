
<?php
/*
 * ============================================================================
 * CONEXIÓN A LA BASE DE DATOS (PDO) — MICROSTOC CEFA
 * ============================================================================
 * Motor: MySQL 8.0+ (InnoDB / utf8mb4)
 * Entornos: Wasmer Hosting / Laragon
 * Seguridad: Sentencias preparadas nativas
 * Norma: Este archivo es el ÚNICO punto de acceso a la base de datos.
 * ============================================================================
 */

// Detectar configuración de Wasmer Hosting
if (getenv('DB_HOST') !== false) {

    $host     = getenv('DB_HOST');
    $db       = getenv('DB_NAME');
    $user     = getenv('DB_USERNAME');
    $password = getenv('DB_PASSWORD');
    $port     = getenv('DB_PORT');

} else {

    // Configuración local para Laragon
    $host     = '127.0.0.1';
    $db       = 'microstoc_cefa';
    $user     = 'root';
    $password = '';
    $port     = 3306;

}

$charset = 'utf8mb4';

$dsn = "mysql:host={$host};port={$port};dbname={$db};charset={$charset}";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {

    $pdo = new PDO($dsn, $user, $password, $options);

} catch (PDOException $e) {

    http_response_code(503);

    // Registrar el error sin exponer información sensible
    error_log('MICROSTOC CEFA: ' . $e->getMessage());

    die('Error crítico de conexión a la base de datos.');

}
