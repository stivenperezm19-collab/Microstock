<?php
/*
 * ============================================================================
 * CONEXIÓN A LA BASE DE DATOS (PDO) — MICROSTOC CEFA
 * ============================================================================
 * Motor: MySQL 8.0+ (InnoDB / utf8mb4)
 * Seguridad: Sentencias preparadas nativas (ATTR_EMULATE_PREPARES = false)
 * Norma: Este archivo es el ÚNICO punto de acceso a la base de datos.
 * ============================================================================
 */

$host     = '127.0.0.1';
$db       = 'microstoc_cefa';
$user     = 'root';
$password = '';               // Laragon: contraseña vacía por defecto
$port     = 3306;
$charset  = 'utf8mb4';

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
    die('Error crítico de conexión: ' . $e->getMessage());
}
