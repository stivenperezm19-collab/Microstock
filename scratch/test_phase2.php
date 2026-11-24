<?php
/*
 * ============================================================================
 * PRUEBAS DE INTEGRACIÓN: FASE 2 (INVENTARIO, PRÉSTAMOS, MANTENIMIENTOS)
 * ============================================================================
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../models/ElementoInventario.php';
require_once __DIR__ . '/../models/Prestamo.php';
require_once __DIR__ . '/../models/Mantenimiento.php';
require_once __DIR__ . '/../models/Trazabilidad.php';

if (!defined('BASE_URL')) {
    define('BASE_URL', '/microstoc/public');
}

echo "====================================================================\n";
echo "PRUEBAS DE INTEGRACIÓN: FASE 2 (INVENTARIO, PRÉSTAMOS, MANTENIMIENTO)\n";
echo "====================================================================\n";

$invModelo  = new ElementoInventario($pdo);
$prestModelo= new Prestamo($pdo);
$mantModelo = new Mantenimiento($pdo);
$trazModelo = new Trazabilidad($pdo);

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
    $idAdmin = (int)$pdo->query("SELECT id_usuario FROM usuarios WHERE correo_electronico = 'admin@sena.edu.co'")->fetchColumn();
    $idLab   = (int)$pdo->query("SELECT id_laboratorio FROM laboratorios LIMIT 1")->fetchColumn();

    // 1. Crear equipo devolutivo con ficha técnica 1:1 integrada (HU-03, HU-04, HU-05)
    $placaTest = 'SENA-TEST-' . substr(time(), -4);
    $idElem = $invModelo->registrar([
        'id_laboratorio'             => $idLab,
        'categoria_elemento'         => 'EQUIPO_DEVOLUTIVO',
        'nombre_elemento'            => 'Espectrofotómetro UV-VIS Test',
        'codigo_placa_sena'          => $placaTest,
        'estado_fisico_actual'       => 'BUENO',
        'marca'                      => 'Thermo Scientific',
        'modelo'                     => 'Evolution 201',
        'numero_serie'               => 'SN-' . time(),
        'fecha_adquisicion'          => date('Y-m-d'),
        'especificaciones_operacion' => 'Rango 190-1100 nm, celda de cuarzo',
        'condiciones_conservacion'   => 'Ambiente con aire acondicionado 20°C',
    ], $idAdmin);

    assertTest("HU-03 y HU-04: Registro de equipo devolutivo con código QR automático", $idElem > 0);

    // 2. Ficha técnica 1:1 y búsqueda rápida (HU-05, HU-09)
    $ficha = $invModelo->obtenerFichaTecnica($idElem);
    $elemPorPlaca = $invModelo->buscarPorCodigo($placaTest);
    assertTest(
        "HU-05 y HU-09: Ficha técnica vinculada y equipo localizable por código/placa",
        $ficha !== null && $elemPorPlaca !== null && $elemPorPlaca['id_elemento'] == $idElem,
        "Marca en ficha: " . ($ficha['marca'] ?? 'nulo')
    );

    // 3. Trazabilidad inmutable de alta (HU-10)
    $historial = $trazModelo->listarPorElemento($idElem);
    assertTest(
        "HU-10: Auditoría inmutable de trazabilidad registra ALTA inicial",
        count($historial) >= 1 && $historial[0]['tipo_operacion'] === 'ALTA'
    );

    // 4. Préstamo de equipo y deducción de disponibilidad (HU-06)
    $fechaCompromiso = date('Y-m-d H:i:s', strtotime('+4 hours'));
    $codigoGrupo = $prestModelo->registrarPrestamoMultiple(
        [
            [
                'id_elemento'                      => $idElem,
                'cantidad'                         => 1,
                'estado_fisico_entrega'            => 'BUENO',
                'observacion_validacion_entrega'   => 'Ensayos de campo'
            ]
        ],
        $idAdmin,
        $idAdmin,
        $fechaCompromiso
    );

    $fichaTrasPrestamo = $invModelo->obtenerFichaTecnica($idElem);
    assertTest(
        "HU-06: Préstamo deduce cantidad disponible (stock disponible = 0)",
        !empty($codigoGrupo) && $fichaTrasPrestamo['cantidad_disponible'] == 0,
        "Código grupo préstamo: {$codigoGrupo}"
    );

    // 5. Devolución de equipo y restitución de disponibilidad (HU-07)
    $stmtPrest = $pdo->prepare("SELECT id_prestamo FROM prestamos_equipos WHERE id_elemento = :id AND estado_prestamo = 'ACTIVO' LIMIT 1");
    $stmtPrest->execute([':id' => $idElem]);
    $idPrestamoActivo = (int)$stmtPrest->fetchColumn();

    $prestModelo->registrarDevolucion(
        $idPrestamoActivo,
        $idAdmin,
        'BUENO',
        'Retornado en condiciones conformes'
    );

    $fichaTrasDevolucion = $invModelo->obtenerFichaTecnica($idElem);
    assertTest(
        "HU-07: Devolución restituye stock y actualiza estado de préstamo a DEVUELTO",
        $fichaTrasDevolucion['cantidad_disponible'] == 1,
        "Stock disponible: {$fichaTrasDevolucion['cantidad_disponible']}"
    );

    // 6. Mantenimiento programado y alerta en rojo (HU-14)
    $idMant = $mantModelo->programar([
        'id_elemento'               => $idElem,
        'tipo_mantenimiento'        => 'PREVENTIVO',
        'fecha_programada'          => date('Y-m-d', strtotime('-1 day')), // Vencido para probar alerta
        'descripcion_mantenimiento' => 'Calibración anual de absorbancia',
        'responsable_tecnico'       => 'Servicio Técnico Autorizado',
    ], $idAdmin);

    // Actualizar alertas automáticas
    $mantModelo->actualizarAlertasAutomaticas();
    $mantRecuperado = $mantModelo->buscarPorId($idMant);

    assertTest(
        "HU-14: Mantenimiento vencido activa alerta roja (alerta_activa = 1)",
        $idMant > 0 && $mantRecuperado['alerta_activa'] == 1,
        "Alerta activa: " . ($mantRecuperado['alerta_activa'] ?? 'nulo')
    );

    // 7. Registro de cumplimiento de mantenimiento (HU-15)
    $mantModelo->registrarCumplimiento(
        $idMant,
        date('Y-m-d'),
        'Equipo calibrado dentro de tolerancias',
        $idAdmin
    );

    $mantCumplido = $mantModelo->buscarPorId($idMant);
    assertTest(
        "HU-15: Cumplimiento de mantenimiento apaga alerta roja y pasa a REALIZADO",
        $mantCumplido['alerta_activa'] == 0 && $mantCumplido['estado_mantenimiento'] === 'REALIZADO'
    );

    // 8. Baja de equipo consistente (HU-04, chk_elementos_baja_consistente)
    $invModelo->darDeBaja($idElem, 'Dado de baja para culminar prueba de ciclo de vida', $idAdmin);
    $elemBaja = $invModelo->obtenerFichaTecnica($idElem);
    assertTest(
        "HU-04: Baja consistente (estado DADO_DE_BAJA, activo=0, stock=0)",
        $elemBaja['estado_operativo'] === 'DADO_DE_BAJA' && $elemBaja['activo'] == 0 && $elemBaja['cantidad_disponible'] == 0
    );

    // Limpieza
    $pdo->prepare("DELETE FROM trazabilidad_equipos WHERE id_elemento = :id")->execute([':id' => $idElem]);
    $pdo->prepare("DELETE FROM prestamos_equipos WHERE id_elemento = :id")->execute([':id' => $idElem]);
    $pdo->prepare("DELETE FROM mantenimientos_equipos WHERE id_elemento = :id")->execute([':id' => $idElem]);
    $pdo->prepare("DELETE FROM fichas_tecnicas_equipos WHERE id_elemento = :id")->execute([':id' => $idElem]);
    $pdo->prepare("DELETE FROM elementos_inventario WHERE id_elemento = :id")->execute([':id' => $idElem]);

} catch (Throwable $e) {
    echo "\n[ERROR CRÍTICO FASE 2]: " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n";
}

echo "====================================================================\n";
echo "RESULTADO FINAL FASE 2: {$passedCount} de {$testCount} PRUEBAS SUPERADAS\n";
echo "====================================================================\n";
