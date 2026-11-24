<?php
/*
 * ============================================================================
 * PRUEBAS DE INTEGRACIÓN: FASE 1 (SEGURIDAD, AUTH, RBAC Y CATÁLOGOS)
 * ============================================================================
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Rol.php';
require_once __DIR__ . '/../models/Laboratorio.php';
require_once __DIR__ . '/../models/FuenteToma.php';
require_once __DIR__ . '/../models/Catalogo.php';
require_once __DIR__ . '/../models/Parametrizacion.php';

if (!defined('BASE_URL')) {
    define('BASE_URL', '/microstoc/public');
}

echo "====================================================================\n";
echo "PRUEBAS DE INTEGRACIÓN: FASE 1 (SEGURIDAD, AUTH, RBAC Y CATÁLOGOS) \n";
echo "====================================================================\n";

$usuarioModelo = new Usuario($pdo);
$rolModelo = new Rol($pdo);
$labModelo = new Laboratorio($pdo);
$fuenteModelo = new FuenteToma($pdo);
$catModelo = new Catalogo($pdo);
$paramModelo = new Parametrizacion($pdo);

$testCount = 0;
$passedCount = 0;

function assertTest(string $desc, bool $condition, string $detail = '') {
    global $testCount, $passedCount;
    $testCount++;
    if ($condition) {
        $passedCount++;
        echo " [PASS] Test {$testCount}: {$desc}\n";
    } else {
        echo " [FAIL] Test {$testCount}: {$desc} - Detalle: {$detail}\n";
    }
}

try {
    // 1. Autenticación exitosa (verificación de hash bcrypt)
    $usuario = $usuarioModelo->buscarPorIdentificador('admin@sena.edu.co');
    $authOk = ($usuario && password_verify('Admin123*', $usuario['contrasena_hash']) && $usuario['activo']);
    assertTest(
        "HU-01: Autenticación exitosa con hash bcrypt y verificación de credenciales",
        $authOk,
        "Usuario: " . ($usuario['correo_electronico'] ?? 'no encontrado')
    );

    // 2. Autenticación fallida con credencial errónea
    $authFail = ($usuario && password_verify('WrongPass123*', $usuario['contrasena_hash']));
    assertTest(
        "HU-01: Autenticación rechazada ante contraseña incorrecta",
        !$authFail
    );

    // 3. Matriz RBAC
    $permisosAdmin = $usuarioModelo->obtenerPermisosRol((int)$usuario['id_rol']);
    assertTest(
        "Seguridad RBAC: Permisos de Administrador cargados correctamente (10 módulos)",
        count($permisosAdmin) >= 10
    );

    // 4. Catálogos cargados
    $labs = $labModelo->listarTodos();
    $fuentes = $fuenteModelo->listarTodas();
    $empresas = $catModelo->listarEmpresas();
    $productos = $catModelo->listarProductos();
    assertTest(
        "HU-21, HU-23, HU-24: Catálogos de laboratorios, fuentes, empresas y productos activos",
        count($labs) >= 1 && count($fuentes) >= 1 && count($empresas) >= 1 && count($productos) >= 1,
        "Labs: " . count($labs) . ", Fuentes: " . count($fuentes) . ", Productos: " . count($productos)
    );

    // 5. Parametrización normativa (Res. 2115 de 2007)
    $paramsAgua = $paramModelo->listarParametrosNormativos('AGUA');
    assertTest(
        "HU-25: Parámetros normativos de agua Res. 2115/2007 disponibles y vigentes",
        count($paramsAgua) >= 4
    );

} catch (Throwable $e) {
    echo "\n[ERROR CRÍTICO FASE 1]: " . $e->getMessage() . "\n";
}

echo "====================================================================\n";
echo "RESULTADO FINAL FASE 1: {$passedCount} de {$testCount} PRUEBAS SUPERADAS\n";
echo "====================================================================\n";
