<?php
require_once __DIR__ . '/../config/database.php';

echo "=== VERIFICACIÓN DE CONEXIÓN A BASE DE DATOS ===\n";
echo "Host: " . $host . "\n";
echo "Puerto: " . $port . "\n";
echo "Base de datos: " . $db . "\n";
echo "Usuario MySQL: " . $user . "\n";

try {
    $version = $pdo->query('SELECT VERSION() as v')->fetch()['v'];
    echo "Estado de conexión: ¡CONECTADO CON ÉXITO!\n";
    echo "Versión MySQL: " . $version . "\n\n";
} catch (Exception $e) {
    die("ERROR de conexión: " . $e->getMessage() . "\n");
}

echo "=== USUARIOS REGISTRADOS EN 'usuarios' ===\n";
$stmt = $pdo->query('
    SELECT u.id_usuario, u.nombre_completo, u.correo_electronico, u.documento_identidad, 
           u.activo, u.fecha_inicio_periodo, u.fecha_fin_periodo, u.contrasena_hash,
           r.nombre_rol
    FROM usuarios u
    JOIN roles r ON u.id_rol = r.id_rol
');

$passwordsToTest = ['Admin123*', 'Cefa2026*', '123456', 'password', 'admin', 'Cefa2024*'];

while ($row = $stmt->fetch()) {
    echo "--------------------------------------------------------\n";
    echo "ID: " . $row['id_usuario'] . " | Rol: " . $row['nombre_rol'] . "\n";
    echo "Nombre: " . $row['nombre_completo'] . "\n";
    echo "Correo: " . $row['correo_electronico'] . "\n";
    echo "Documento: " . $row['documento_identidad'] . "\n";
    echo "Activo: " . ($row['activo'] ? 'SÍ (1)' : 'NO (0)') . "\n";
    echo "Periodo: " . $row['fecha_inicio_periodo'] . " hasta " . $row['fecha_fin_periodo'] . "\n";
    
    // Probar contraseñas conocidas
    $matched = 'NINGUNA de las probadas';
    foreach ($passwordsToTest as $p) {
        if (password_verify($p, $row['contrasena_hash'])) {
            $matched = "'{$p}'";
            break;
        }
    }
    echo "Contraseña descifrada: " . $matched . "\n";
    echo "Hash completo en BD: " . $row['contrasena_hash'] . "\n";
}
