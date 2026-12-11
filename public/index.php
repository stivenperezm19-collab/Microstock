<?php
/*
 * ============================================================================
 * FRONT CONTROLLER (ENRUTADOR CENTRAL) — MICROSTOC CEFA
 * ============================================================================
 * Punto único de entrada del sistema.
 * Todas las peticiones HTTP pasan por aquí gracias al .htaccess.
 *
 * URL:  /controlador/accion/param1/param2
 * Ej:   /usuarios/editar/5  →  UsuarioController::editar(5)
 * ============================================================================
 */

// ─── 1. INICIALIZACIÓN ─────────────────────────────────────────────────────

session_start();

// Cargar configuración y helpers
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

// Auto-detectar la URL base del proyecto (compatible con virtual hosts y subdirectorios)
$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$baseUrl = preg_replace('#/public$#', '', $baseUrl);
define('BASE_URL', $baseUrl);

// ─── 2. PARSEO DE URL ──────────────────────────────────────────────────────

$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
if ($url === '') {
    // Wasmer/PHPix no siempre aplica .htaccess ni define ?url=... para rutas limpias.
    $rutaSolicitada = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if (BASE_URL !== '' && strpos($rutaSolicitada, BASE_URL . '/') === 0) {
        $rutaSolicitada = substr($rutaSolicitada, strlen(BASE_URL));
    }
    $url = trim($rutaSolicitada, '/');
}
$url = filter_var($url, FILTER_SANITIZE_URL);
$segmentos = $url ? explode('/', $url) : [];

// Extraer controlador, acción y parámetros
$controladorSlug = !empty($segmentos[0]) ? strtolower($segmentos[0]) : 'dashboard';
$accionSlug      = !empty($segmentos[1]) ? strtolower($segmentos[1]) : 'index';
$parametros      = array_slice($segmentos, 2);

// Convertir kebab-case a camelCase para el nombre del método
$accion = lcfirst(str_replace(' ', '', ucwords(str_replace('-', ' ', $accionSlug))));

// ─── 3. REGISTRO DE CONTROLADORES ──────────────────────────────────────────
// Mapa: slug URL → nombre de clase del controlador

$mapaControladores = [
    'auth'            => 'AuthController',
    'dashboard'       => 'DashboardController',
    'usuarios'        => 'UsuarioController',
    'laboratorios'    => 'LaboratorioController',
    'fuentes-toma'    => 'FuenteTomaController',
    'catalogos'       => 'CatalogoController',
    'parametrizacion' => 'ParametrizacionController',
    'inventario'      => 'InventarioController',
    'prestamos'       => 'PrestamoController',
    'mantenimientos'  => 'MantenimientoController',
    'trazabilidad'    => 'TrazabilidadController',
    'cadena-custodia'      => 'CadenaCustodiaController',
    'reportes-agua'        => 'ReporteAguaController',
    'alimentos'            => 'AlimentoController',
    'solicitudes-edicion'  => 'SolicitudEdicionController',
    'dashboard-documental' => 'DashboardDocumentalController',
];

// ─── 4. PROTECCIÓN DE RUTAS ─────────────────────────────────────────────────
// Rutas públicas (no requieren autenticación)
$rutasPublicas = ['auth'];

if (!in_array($controladorSlug, $rutasPublicas) && !estaAutenticado()) {
    redireccionar('/auth/login');
}

// ─── 5. DESPACHO (ROUTING) ──────────────────────────────────────────────────

if (!isset($mapaControladores[$controladorSlug])) {
    http_response_code(404);
    require_once __DIR__ . '/../views/errors/404.php';
    exit;
}

$claseControlador  = $mapaControladores[$controladorSlug];
$archivoControlador = __DIR__ . '/../controllers/' . $claseControlador . '.php';

if (!file_exists($archivoControlador)) {
    http_response_code(404);
    require_once __DIR__ . '/../views/errors/404.php';
    exit;
}

require_once $archivoControlador;
$controlador = new $claseControlador($pdo);

if (!method_exists($controlador, $accion)) {
    http_response_code(404);
    require_once __DIR__ . '/../views/errors/404.php';
    exit;
}

// Ejecutar la acción con los parámetros de la URL
call_user_func_array([$controlador, $accion], $parametros);
