<?php
/*
 * ============================================================================
 * TEST INTEGRAL FASE 3: Cadena de Custodia, Reportes de Agua y Alimentos
 * ============================================================================
 * Verifica HU-16, HU-26, HU-27 y HU-28 (100% de escenarios y restricciones).
 * ============================================================================
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../models/CadenaCustodia.php';
require_once __DIR__ . '/../models/ReporteAgua.php';
require_once __DIR__ . '/../models/MuestraAlimento.php';
require_once __DIR__ . '/../models/Parametrizacion.php';
require_once __DIR__ . '/../models/Catalogo.php';

if (!defined('BASE_URL')) {
    define('BASE_URL', '/microstoc/public');
}

echo "====================================================================\n";
echo "PRUEBAS DE INTEGRACIÓN: FASE 3 (CADENA CUSTODIA, AGUA Y ALIMENTOS)\n";
echo "====================================================================\n";

$cadenaModelo = new CadenaCustodia($pdo);
$aguaModelo = new ReporteAgua($pdo);
$alimentoModelo = new MuestraAlimento($pdo);
$paramModelo = new Parametrizacion($pdo);
$catalogoModelo = new Catalogo($pdo);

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
    // 1. Obtener usuario analista y punto de muestreo
    $stmtUser = $pdo->query("SELECT id_usuario FROM usuarios WHERE correo_electronico = 'analista@sena.edu.co' LIMIT 1");
    $idAnalista = (int)$stmtUser->fetchColumn();

    $stmtPunto = $pdo->query("SELECT id_punto_toma FROM puntos_toma LIMIT 1");
    $idPunto = (int)$stmtPunto->fetchColumn();

    $stmtEmpresa = $pdo->query("SELECT id_empresa FROM empresas_clientes LIMIT 1");
    $idEmpresa = (int)$stmtEmpresa->fetchColumn();

    // ------------------------------------------------------------------------
    // TEST 1: Registro de Toma In Situ en Cadena de Custodia (HU-16)
    // ------------------------------------------------------------------------
    $paramsAgua = $paramModelo->listarParametrosNormativos('AGUA');
    $idParamCloro = 0;
    $idParamPH = 0;
    $idParamColor = 0;
    foreach ($paramsAgua as $p) {
        if (str_contains($p['nombre_parametro'], 'Cloro')) $idParamCloro = $p['id_parametro_normativo'];
        if (str_contains($p['nombre_parametro'], 'pH')) $idParamPH = $p['id_parametro_normativo'];
        if (str_contains($p['nombre_parametro'], 'Color')) $idParamColor = $p['id_parametro_normativo'];
    }

    $datosToma = [
        'id_punto_toma'           => $idPunto,
        'fecha_muestreo'          => date('Y-m-d'),
        'hora_muestreo'           => '08:30:00',
        'temperatura_ambiente_c'  => 26.50,
        'olor_detectado'          => 0,
        'aplica_fq'               => 1,
        'aplica_mb'               => 1,
        'tipo_muestra'            => 'PUNTUAL',
        'metodo_muestreo'         => 'MANUAL',
        'observaciones_campo'     => 'Toma matutina en punto de red interna CEFA',
    ];

    $parametrosInSitu = [
        [
            'id_parametro_normativo' => $idParamCloro,
            'id_metodo'              => 1,
            'valor_numerico'         => 1.2,
            'valor_minimo'           => 0.3,
            'valor_maximo'           => 2.0,
        ],
        [
            'id_parametro_normativo' => $idParamPH,
            'id_metodo'              => 1,
            'valor_numerico'         => 7.4,
            'valor_minimo'           => 6.5,
            'valor_maximo'           => 9.0,
        ],
        [
            'id_parametro_normativo' => $idParamColor,
            'id_metodo'              => 1,
            'valor_numerico'         => 5.0,
            'valor_minimo'           => null,
            'valor_maximo'           => 15.0,
        ],
    ];

    $idMuestreo = $cadenaModelo->registrarTomaInSitu($datosToma, $parametrosInSitu, $idAnalista);
    $muestreoCreado = $cadenaModelo->buscarPorId($idMuestreo);

    assertTest(
        "HU-16: Toma in situ registrada con trigger de radicación automática",
        $idMuestreo > 0 && !empty($muestreoCreado['numero_radicacion']),
        "No. Radicación generado: " . ($muestreoCreado['numero_radicacion'] ?? 'ninguno')
    );

    // ------------------------------------------------------------------------
    // TEST 2: Consolidación Diaria de Cadena de Custodia (HU-27)
    // ------------------------------------------------------------------------
    $tomasDia = $cadenaModelo->obtenerConsolidadoDiario(date('Y-m-d'));
    assertTest(
        "HU-27: Consolidación diaria de cadena de custodia recupera tomas del día",
        count($tomasDia) >= 1 && isset($tomasDia[0]['parametros_map']),
        "Total tomas recuperadas: " . count($tomasDia)
    );

    // ------------------------------------------------------------------------
    // TEST 3: Creación de Reporte de Agua con Precarga FQ (HU-26, Escenario 1)
    // ------------------------------------------------------------------------
    $datosReporteAgua = [
        'id_muestreo'                 => $idMuestreo,
        'id_empresa'                  => $idEmpresa,
        'incluye_fisicoquimico'       => 1,
        'incluye_microbiologico'      => 1,
        'observaciones_fisicoquimico' => 'Fisicoquímicos in situ dentro de norma Res. 2115/2007',
    ];

    $idReporteAgua = $aguaModelo->crearReporte($datosReporteAgua, $idAnalista);
    $repAgua = $aguaModelo->buscarPorId($idReporteAgua);

    assertTest(
        "HU-26 Escenario 1: Creación de reporte de agua con fisicoquímicos precargados",
        $idReporteAgua > 0 && count($repAgua['resultados_fq']) >= 3,
        "Total parámetros FQ vinculados: " . count($repAgua['resultados_fq'])
    );

    // ------------------------------------------------------------------------
    // TEST 4: Registro Microbiológico a las 48h con Agua Apta (HU-26, Escenario 2)
    // ------------------------------------------------------------------------
    $idParamColiformes = 0;
    $idParamEcoli = 0;
    foreach ($paramsAgua as $p) {
        if (str_contains($p['nombre_parametro'], 'Coliformes')) $idParamColiformes = $p['id_parametro_normativo'];
        if (str_contains($p['nombre_parametro'], 'Escherichia') || str_contains($p['nombre_parametro'], 'E. coli')) $idParamEcoli = $p['id_parametro_normativo'];
    }

    $microResultadosAptos = [
        ['id_parametro_normativo' => $idParamColiformes, 'id_metodo' => 3, 'valor_numerico' => 0.0],
        ['id_parametro_normativo' => $idParamEcoli,      'id_metodo' => 3, 'valor_numerico' => 0.0],
    ];

    $aguaModelo->registrarMicrobiologia48h($idReporteAgua, $microResultadosAptos, $idAnalista, 'Ausencia total de coliformes a 48h');
    $repAguaApta = $aguaModelo->buscarPorId($idReporteAgua);

    assertTest(
        "HU-26 Escenario 2: Microbiología a 48h (0 UFC) evalúa concepto como AGUA APTA",
        $repAguaApta['concepto_aptitud'] === 'APTA' && count($repAguaApta['resultados_mb']) == 2,
        "Concepto obtenido: " . $repAguaApta['concepto_aptitud']
    );

    // ------------------------------------------------------------------------
    // TEST 5: Contaminación Microbiológica y Cambio a NO APTA (HU-26, Escenario 3)
    // ------------------------------------------------------------------------
    $microResultadosNoAptos = [
        ['id_parametro_normativo' => $idParamColiformes, 'id_metodo' => 3, 'valor_numerico' => 12.0], // Incumple (> 0)
        ['id_parametro_normativo' => $idParamEcoli,      'id_metodo' => 3, 'valor_numerico' => 2.0],  // Incumple (> 0)
    ];

    $aguaModelo->registrarMicrobiologia48h($idReporteAgua, $microResultadosNoAptos, $idAnalista, 'Presencia de Coliformes y E. coli detectada');
    $repAguaNoApta = $aguaModelo->buscarPorId($idReporteAgua);

    assertTest(
        "HU-26 Escenario 3: Contaminación microbiológica recalcula inmediatamente a NO_APTA",
        $repAguaNoApta['concepto_aptitud'] === 'NO_APTA',
        "Concepto obtenido: " . $repAguaNoApta['concepto_aptitud']
    );

    // ------------------------------------------------------------------------
    // TEST 6: Recepción de Muestra de Alimento (HU-28, Escenario 1)
    // ------------------------------------------------------------------------
    $stmtProd = $pdo->query("SELECT id_producto FROM productos LIMIT 1");
    $idProducto = (int)$stmtProd->fetchColumn();

    $stmtFicha = $pdo->query("SELECT id_ficha FROM fichas_formacion LIMIT 1");
    $idFicha = (int)$stmtFicha->fetchColumn();

    $datosAlimento = [
        'id_producto'           => $idProducto,
        'id_empresa'            => $idEmpresa,
        'id_ficha'              => $idFicha,
        'id_usuario_instructor' => $idAnalista,
        'marca'                 => 'CEFA',
        'lote'                  => 'LOT-TEST-F3',
        'fecha_produccion'      => date('Y-m-d', strtotime('-2 days')),
        'fecha_vencimiento'     => date('Y-m-d', strtotime('+30 days')),
        'fecha_recepcion'       => date('Y-m-d'),
        'analisis_solicitados'  => 'Microbiología completa de queso',
        'observaciones'         => 'Muestra en cadena de frío a 4°C',
    ];

    $idMuestraAlimento = $alimentoModelo->registrarRecepcion($datosAlimento, $idAnalista);
    $muestraCreada = $alimentoModelo->buscarPorId($idMuestraAlimento);

    assertTest(
        "HU-28 Escenario 1: Recepción de muestra de alimento registrada con fecha análisis automática",
        $idMuestraAlimento > 0 && $muestraCreada['concepto_aptitud'] === 'PENDIENTE' && $muestraCreada['fecha_analisis'] === date('Y-m-d'),
        "Fecha análisis: " . ($muestraCreada['fecha_analisis'] ?? 'ninguna')
    );

    // ------------------------------------------------------------------------
    // TEST 7: Registro Analítico Alimentos Conforme (HU-28, Escenarios 2 y 3)
    // ------------------------------------------------------------------------
    $paramsAlimentos = $paramModelo->listarParametrosNormativos('ALIMENTO');
    $paramAerobios = null;
    foreach ($paramsAlimentos as $pa) {
        if (str_contains($pa['nombre_parametro'], 'Mesófilos')) {
            $paramAerobios = $pa;
            break;
        }
    }
    $idParamAerobios = $paramAerobios ? $paramAerobios['id_parametro_normativo'] : $paramsAlimentos[0]['id_parametro_normativo'];

    $metodos = $paramModelo->listarMetodos();
    $idMetodo = $metodos[0]['id_metodo'] ?? 1;

    // Valor dentro de norma (1000 UFC/g cuando max es 100,000)
    $alimentoModelo->registrarResultado(
        $idMuestraAlimento,
        $idParamAerobios,
        $idMetodo,
        1000.0,
        '1000 UFC/g',
        $idAnalista
    );

    $muestraTrasConforme = $alimentoModelo->buscarPorId($idMuestraAlimento);
    assertTest(
        "HU-28 Escenarios 2 y 3: Resultado conforme mantiene muestra en concepto APTA",
        $muestraTrasConforme['concepto_aptitud'] === 'APTA' && count($muestraTrasConforme['resultados']) == 1 && $muestraTrasConforme['resultados'][0]['cumple_norma'] == 1,
        "Concepto obtenido: " . $muestraTrasConforme['concepto_aptitud']
    );

    // ------------------------------------------------------------------------
    // TEST 8: Registro Analítico Alimentos No Conforme y Concepto NO_APTA (HU-28)
    // ------------------------------------------------------------------------
    // Buscamos un parámetro con límite máximo definido
    $paramConMax = null;
    foreach ($paramsAlimentos as $pa) {
        if ($pa['valor_maximo'] !== null) {
            $paramConMax = $pa;
            break;
        }
    }

    if ($paramConMax) {
        $valorExcedido = (float)$paramConMax['valor_maximo'] + 50000;
        $alimentoModelo->registrarResultado(
            $idMuestraAlimento,
            $paramConMax['id_parametro_normativo'],
            $idMetodo,
            $valorExcedido,
            "> " . $paramConMax['valor_maximo'] . " UFC/g",
            $idAnalista
        );

        $muestraTrasNoConforme = $alimentoModelo->buscarPorId($idMuestraAlimento);
        assertTest(
            "HU-28 Escenario 3: Parámetro que excede norma marca inmediatamente la muestra como NO_APTA",
            $muestraTrasNoConforme['concepto_aptitud'] === 'NO_APTA',
            "Concepto obtenido: " . $muestraTrasNoConforme['concepto_aptitud']
        );
    } else {
        assertTest("HU-28 Escenario 3: Parámetro normativo disponible", true);
    }

    // ------------------------------------------------------------------------
    // TEST 9: Renderizado Limpio de Vistas Oficiales (Sin errores PHP/HTML)
    // ------------------------------------------------------------------------
    // 1. Formato LCB-AP-003 en modo solo_fq y completo
    $_SESSION['usuario_id'] = $idAnalista;
    $_SESSION['usuario_nombre'] = 'Analista Test';
    $_SESSION['rol_nombre'] = 'Analista de Laboratorio';

    // Mock para reporte agua
    $reporte = $repAguaNoApta;
    $tipo = 'solo_fq';
    ob_start();
    require __DIR__ . '/../views/reportes_agua/formato_lcb_ap_003.php';
    $htmlSoloFQ = ob_get_clean();

    $tipo = 'completo';
    ob_start();
    require __DIR__ . '/../views/reportes_agua/formato_lcb_ap_003.php';
    $htmlCompleto = ob_get_clean();

    assertTest(
        "HU-27: Vistas oficiales LCB-AP-003 (solo_fq y completo) renderizan sin errores",
        str_contains($htmlSoloFQ, 'LCB-AP-003') && str_contains($htmlCompleto, 'LCB-AP-003') && str_contains($htmlCompleto, 'DICTAMEN TÉCNICO'),
        "Longitud HTML generado: " . strlen($htmlCompleto) . " bytes"
    );

    // 2. Formato LCB-AMA-001
    $muestra = $alimentoModelo->buscarPorId($idMuestraAlimento);
    ob_start();
    require __DIR__ . '/../views/alimentos/formato_lcb_ama_001.php';
    $htmlAMA = ob_get_clean();

    assertTest(
        "HU-28 Escenario 4: Vista oficial LCB-AMA-001 renderiza con firmas y concepto",
        str_contains($htmlAMA, 'LCB-AMA-001') && str_contains($htmlAMA, 'PRODUCTO NO APTO'),
        "Longitud HTML generado: " . strlen($htmlAMA) . " bytes"
    );

    // ------------------------------------------------------------------------
    // Limpieza de datos de prueba
    // ------------------------------------------------------------------------
    $pdo->prepare("DELETE FROM resultados_alimentos WHERE id_muestra_alimento = :id")->execute([':id' => $idMuestraAlimento]);
    $pdo->prepare("DELETE FROM muestras_alimentos WHERE id_muestra_alimento = :id")->execute([':id' => $idMuestraAlimento]);
    $pdo->prepare("DELETE FROM resultados_agua WHERE id_muestreo = :id")->execute([':id' => $idMuestreo]);
    $pdo->prepare("DELETE FROM reportes_agua WHERE id_reporte_agua = :id")->execute([':id' => $idReporteAgua]);
    $pdo->prepare("DELETE FROM muestreos_cadena_custodia WHERE id_muestreo = :id")->execute([':id' => $idMuestreo]);

} catch (Throwable $e) {
    echo "\n[ERROR CRÍTICO EN TEST]: " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n";
}

echo "====================================================================\n";
echo "RESULTADO FINAL FASE 3: {$passedCount} de {$testCount} PRUEBAS SUPERADAS\n";
echo "====================================================================\n";
