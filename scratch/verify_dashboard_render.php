<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

session_start();
$_SESSION['usuario_id'] = 1;
$_SESSION['nombre_completo'] = 'María Goretti Ramírez';
$_SESSION['nombre_rol'] = 'Coordinador de Calidad';
$_SESSION['correo'] = 'coordinador@cefa.edu.co';
$_SESSION['permisos'] = [
    ['modulo_funcional' => 'SEGURIDAD', 'puede_ver' => 1, 'puede_crear' => 1, 'puede_editar' => 1, 'puede_eliminar' => 1],
    ['modulo_funcional' => 'PARAMETRIZACION', 'puede_ver' => 1, 'puede_crear' => 1, 'puede_editar' => 1, 'puede_eliminar' => 1],
    ['modulo_funcional' => 'INVENTARIO', 'puede_ver' => 1, 'puede_crear' => 1, 'puede_editar' => 1, 'puede_eliminar' => 1],
    ['modulo_funcional' => 'CADENA_CUSTODIA', 'puede_ver' => 1, 'puede_crear' => 1, 'puede_editar' => 1, 'puede_eliminar' => 1],
    ['modulo_funcional' => 'REPORTES_AGUA', 'puede_ver' => 1, 'puede_crear' => 1, 'puede_editar' => 1, 'puede_eliminar' => 1],
    ['modulo_funcional' => 'ALIMENTOS', 'puede_ver' => 1, 'puede_crear' => 1, 'puede_editar' => 1, 'puede_eliminar' => 1],
    ['modulo_funcional' => 'SOLICITUDES_EDICION', 'puede_ver' => 1, 'puede_crear' => 1, 'puede_editar' => 1, 'puede_eliminar' => 1],
    ['modulo_funcional' => 'DASHBOARD_DOCUMENTAL', 'puede_ver' => 1, 'puede_crear' => 1, 'puede_editar' => 1, 'puede_eliminar' => 1],
];

if (!defined('BASE_URL')) {
    define('BASE_URL', '/microstoc');
}

ob_start();
require_once __DIR__ . '/../controllers/DashboardController.php';
$dash = new DashboardController($pdo);
$dash->index();
$html = ob_get_clean();

echo "Dashboard rendered size: " . strlen($html) . " bytes\n";
echo "Contains styles.css link: " . (strpos($html, '/microstoc/css/styles.css') !== false ? 'YES' : 'NO') . "\n";
echo "Contains app.js link: " . (strpos($html, '/microstoc/js/app.js') !== false ? 'YES' : 'NO') . "\n";
echo "Contains app-sidebar: " . (strpos($html, 'app-sidebar') !== false ? 'YES' : 'NO') . "\n";
echo "Contains app-topbar: " . (strpos($html, 'app-topbar') !== false ? 'YES' : 'NO') . "\n";
echo "Contains María Goretti Ramírez: " . (strpos($html, 'María Goretti Ramírez') !== false ? 'YES' : 'NO') . "\n";
