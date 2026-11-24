<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../controllers/DashboardController.php';

if (!defined('BASE_URL')) define('BASE_URL', '/microstoc/public');

$_SESSION['usuario_id'] = 1;
$_SESSION['nombre_completo'] = 'Administrador General';
$_SESSION['nombre_rol'] = 'Administrador';
$_SESSION['rol_nombre'] = 'Administrador';
$_SESSION['correo'] = 'admin@sena.edu.co';
$_SESSION['permisos'] = [
    ['modulo_funcional' => 'SEGURIDAD', 'puede_ver' => 1],
    ['modulo_funcional' => 'INVENTARIO', 'puede_ver' => 1, 'puede_crear' => 1],
    ['modulo_funcional' => 'PRESTAMOS', 'puede_ver' => 1, 'puede_crear' => 1],
    ['modulo_funcional' => 'MANTENIMIENTOS', 'puede_ver' => 1, 'puede_crear' => 1],
    ['modulo_funcional' => 'CADENA_CUSTODIA', 'puede_ver' => 1, 'puede_crear' => 1],
    ['modulo_funcional' => 'REPORTES_AGUA', 'puede_ver' => 1, 'puede_crear' => 1],
    ['modulo_funcional' => 'ALIMENTOS', 'puede_ver' => 1, 'puede_crear' => 1],
    ['modulo_funcional' => 'PARAMETRIZACION', 'puede_ver' => 1],
    ['modulo_funcional' => 'DASHBOARD_DOCUMENTAL', 'puede_ver' => 1],
    ['modulo_funcional' => 'SOLICITUDES_EDICION', 'puede_ver' => 1],
];

$ctl = new DashboardController($pdo);
ob_start();
$ctl->index();
$output = ob_get_clean();

if (str_contains($output, 'MicroStoc') && str_contains($output, 'Inventario Total') && str_contains($output, 'app-sidebar')) {
    echo "✔ Dashboard renderizado con éxito (Longitud: " . strlen($output) . " bytes)\n";
} else {
    echo "✘ Error en renderizado de Dashboard\n";
    exit(1);
}
