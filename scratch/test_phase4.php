<?php
/*
 * ============================================================================
 * TEST INTEGRAL FASE 4: Dashboard Documental y Solicitudes de Edición
 * ============================================================================
 * Verifica HU-19, HU-13, RF-24 y HU-29 (100% de escenarios y restricciones).
 * ============================================================================
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../models/SolicitudEdicion.php';
require_once __DIR__ . '/../models/DashboardDocumental.php';
require_once __DIR__ . '/../models/CadenaCustodia.php';
require_once __DIR__ . '/../models/ReporteAgua.php';
require_once __DIR__ . '/../models/MuestraAlimento.php';
require_once __DIR__ . '/../models/Parametrizacion.php';

if (!defined('BASE_URL')) {
    define('BASE_URL', '/microstoc/public');
}

echo "====================================================================\n";
echo "PRUEBAS DE INTEGRACIÓN: FASE 4 (DASHBOARD DOCUMENTAL Y EDICIÓN)\n";
echo "====================================================================\n";

$solModelo   = new SolicitudEdicion($pdo);
$dashModelo  = new DashboardDocumental($pdo);
$cadModelo   = new CadenaCustodia($pdo);
$aguaModelo  = new ReporteAgua($pdo);
$alimModelo  = new MuestraAlimento($pdo);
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
    // Obtener usuarios clave: analista, administrador, auditor, inventario
    $idAnalista = (int)$pdo->query("SELECT id_usuario FROM usuarios WHERE correo_electronico = 'analista@sena.edu.co'")->fetchColumn();
    $idAdmin    = (int)$pdo->query("SELECT id_usuario FROM usuarios WHERE correo_electronico = 'admin@sena.edu.co'")->fetchColumn();
    $idAuditor  = (int)$pdo->query("SELECT id_usuario FROM usuarios WHERE correo_electronico = 'auditor@sena.edu.co'")->fetchColumn();
    $idInvent   = (int)$pdo->query("SELECT id_usuario FROM usuarios WHERE correo_electronico = 'inventario@sena.edu.co'")->fetchColumn();

    // ------------------------------------------------------------------------
    // PREPARACIÓN: Crear datos de prueba (Muestreo agua y Muestra alimento)
    // ------------------------------------------------------------------------
    $idPunto = (int)$pdo->query("SELECT id_punto_toma FROM puntos_toma LIMIT 1")->fetchColumn();
    $idEmpresa = (int)$pdo->query("SELECT id_empresa FROM empresas_clientes LIMIT 1")->fetchColumn();
    $idProducto = (int)$pdo->query("SELECT id_producto FROM productos LIMIT 1")->fetchColumn();

    $paramsAgua = $paramModelo->listarParametrosNormativos('AGUA');
    $idParamPH = 0;
    foreach ($paramsAgua as $p) {
        if (str_contains($p['nombre_parametro'], 'pH')) $idParamPH = $p['id_parametro_normativo'];
    }

    // Registrar toma in situ con pH erróneo inicial (ej: 5.0, que incumple norma 6.5 - 9.0)
    $idMuestreo = $cadModelo->registrarTomaInSitu([
        'id_punto_toma'          => $idPunto,
        'fecha_muestreo'         => date('Y-m-d'),
        'hora_muestreo'          => '09:00:00',
        'temperatura_ambiente_c' => 25.0,
        'olor_detectado'         => 0,
        'aplica_fq'              => 1,
        'aplica_mb'              => 0,
    ], [
        [
            'id_parametro_normativo' => $idParamPH,
            'id_metodo'              => 1,
            'valor_numerico'         => 5.0, // INCUMPLE
            'valor_minimo'           => 6.5,
            'valor_maximo'           => 9.0
        ]
    ], $idAnalista);

    // Crear reporte de agua
    $idReporteAgua = $aguaModelo->crearReporte([
        'id_muestreo'           => $idMuestreo,
        'id_empresa'            => $idEmpresa,
        'incluye_fisicoquimico' => 1,
        'incluye_microbiologico'=> 0,
    ], $idAnalista);

    // Obtener id del resultado_agua insertado
    $stmtResAgua = $pdo->prepare("SELECT id_resultado_agua, resultado_numerico, cumple_norma FROM resultados_agua WHERE id_muestreo = :id LIMIT 1");
    $stmtResAgua->execute([':id' => $idMuestreo]);
    $resAguaInicial = $stmtResAgua->fetch();
    $idResultadoAgua = (int)$resAguaInicial['id_resultado_agua'];

    // ------------------------------------------------------------------------
    // TEST 1: Radicación de Solicitud de Edición de Agua (HU-29, Escenario 1)
    // ------------------------------------------------------------------------
    $idSolAgua = $solModelo->solicitarEdicionAgua(
        $idResultadoAgua,
        '7.20', // Valor nuevo propuesto (dentro de norma)
        'Error tipográfico al digitar lectura de bitácora física (era 7.20 y se digitó 5.0)',
        $idAnalista
    );

    $solAgua = $solModelo->buscarPorId($idSolAgua);
    assertTest(
        "HU-29 Escenario 1: Solicitud de edición de resultado de agua radicada en estado PENDIENTE",
        $idSolAgua > 0 && $solAgua['estado_solicitud'] === 'PENDIENTE' && $solAgua['valor_anterior'] == '5' && $solAgua['valor_nuevo_propuesto'] === '7.20',
        "Estado: " . ($solAgua['estado_solicitud'] ?? 'nulo')
    );

    // ------------------------------------------------------------------------
    // TEST 2: Contador de Solicitudes Pendientes para Badge de Navegación
    // ------------------------------------------------------------------------
    $totalPendientes = $solModelo->contarPendientes();
    assertTest(
        "HU-29: Contador de solicitudes pendientes reporta al menos 1 solicitud activa",
        $totalPendientes >= 1,
        "Total pendientes: {$totalPendientes}"
    );

    // ------------------------------------------------------------------------
    // TEST 3: Aprobación por Autorizador y Recálculo Normativo (HU-29, Escenario 2)
    // ------------------------------------------------------------------------
    $resAprob = $solModelo->resolver(
        $idSolAgua,
        'APROBADA',
        $idAdmin,
        'Verificado en bitácora de campo. Corrección autorizada.'
    );

    // Verificar que el resultado de agua se actualizó a 7.20 y ahora cumple norma
    $stmtVerif = $pdo->prepare("SELECT resultado_numerico, cumple_norma FROM resultados_agua WHERE id_resultado_agua = :id");
    $stmtVerif->execute([':id' => $idResultadoAgua]);
    $resActualizado = $stmtVerif->fetch();

    $solResuelta = $solModelo->buscarPorId($idSolAgua);

    assertTest(
        "HU-29 Escenario 2: Aprobación actualiza valor_numerico, evalúa cumple_norma=1 y marca solicitud APROBADA",
        $resAprob && $resActualizado['resultado_numerico'] == 7.20 && $resActualizado['cumple_norma'] == 1 && $solResuelta['estado_solicitud'] === 'APROBADA',
        "Resultado actual: {$resActualizado['resultado_numerico']}, Cumple: {$resActualizado['cumple_norma']}"
    );

    // ------------------------------------------------------------------------
    // TEST 4: Rechazo de Solicitud de Edición (HU-29, Escenario 3)
    // ------------------------------------------------------------------------
    // Crear solicitud 2 para probar rechazo
    $idSolRechazo = $solModelo->solicitarEdicionAgua(
        $idResultadoAgua,
        '8.80',
        'Ajuste secundario no fundamentado',
        $idAnalista
    );

    $solModelo->resolver(
        $idSolRechazo,
        'RECHAZADA',
        $idAdmin,
        'No se justifica el cambio. Se rechaza.'
    );

    $solRechazada = $solModelo->buscarPorId($idSolRechazo);
    // El valor debe seguir siendo 7.20
    $stmtVerif2 = $pdo->prepare("SELECT resultado_numerico FROM resultados_agua WHERE id_resultado_agua = :id");
    $stmtVerif2->execute([':id' => $idResultadoAgua]);
    $resTrasRechazo = $stmtVerif2->fetchColumn();

    assertTest(
        "HU-29 Escenario 3: Rechazo mantiene valor anterior intacto y marca solicitud RECHAZADA",
        $solRechazada['estado_solicitud'] === 'RECHAZADA' && $resTrasRechazo == 7.20,
        "Estado: {$solRechazada['estado_solicitud']}, Valor: {$resTrasRechazo}"
    );

    // ------------------------------------------------------------------------
    // TEST 5: Indicadores Globales de Dashboard Documental (HU-19, RF-24)
    // ------------------------------------------------------------------------
    $stats = $dashModelo->obtenerEstadisticas();
    assertTest(
        "HU-19 Escenario 1: Dashboard Documental consolida estadísticas globales",
        isset($stats['total_documentos']) && isset($stats['agua_total']) && isset($stats['alim_total']) && $stats['total_documentos'] > 0,
        "Total documentos calculados: " . ($stats['total_documentos'] ?? 0)
    );

    // ------------------------------------------------------------------------
    // TEST 6: Listado Unificado y Filtros en Dashboard Documental (HU-19)
    // ------------------------------------------------------------------------
    $docsTodos = $dashModelo->listarDocumentos();
    $docsAgua  = $dashModelo->listarDocumentos(['categoria' => 'AGUA']);
    $docsCust  = $dashModelo->listarDocumentos(['categoria' => 'CUSTODIA']);

    assertTest(
        "HU-19 Escenarios 2 y 3: Listado documental unificado genera enlaces PDF y códigos oficiales",
        count($docsTodos) >= 1 && count($docsAgua) >= 1 && isset($docsAgua[0]['enlace_pdf']),
        "Docs totales: " . count($docsTodos) . ", Docs agua: " . count($docsAgua)
    );

    // ------------------------------------------------------------------------
    // TEST 7: Segregación Ética RBAC — Gestor de Inventario Bloqueado (HU-13)
    // ------------------------------------------------------------------------
    $stmtPermisoInv = $pdo->prepare("SELECT puede_ver, puede_crear, puede_editar, puede_eliminar 
                                     FROM permisos_rol pr
                                     INNER JOIN usuarios u ON pr.id_rol = u.id_rol
                                     WHERE u.id_usuario = :id AND pr.modulo_funcional = 'DASHBOARD_DOCUMENTAL'");
    $stmtPermisoInv->execute([':id' => $idInvent]);
    $permisoInv = $stmtPermisoInv->fetch();

    assertTest(
        "Segregación Ética: Gestor de Inventario tiene acceso DENEGADO (puede_ver=0) en DASHBOARD_DOCUMENTAL",
        $permisoInv && $permisoInv['puede_ver'] == 0 && $permisoInv['puede_crear'] == 0,
        "Puede ver: " . ($permisoInv['puede_ver'] ?? 'nulo')
    );

    // ------------------------------------------------------------------------
    // TEST 8: Auditor Externo — Acceso de Solo Lectura (HU-13)
    // ------------------------------------------------------------------------
    $stmtPermisoAud = $pdo->prepare("SELECT puede_ver, puede_crear, puede_editar, puede_eliminar 
                                     FROM permisos_rol pr
                                     INNER JOIN usuarios u ON pr.id_rol = u.id_rol
                                     WHERE u.id_usuario = :id AND pr.modulo_funcional = 'DASHBOARD_DOCUMENTAL'");
    $stmtPermisoAud->execute([':id' => $idAuditor]);
    $permisoAud = $stmtPermisoAud->fetch();

    assertTest(
        "HU-13: Auditor Externo tiene SOLO LECTURA (puede_ver=1, puede_crear=0, puede_editar=0)",
        $permisoAud && $permisoAud['puede_ver'] == 1 && $permisoAud['puede_crear'] == 0 && $permisoAud['puede_editar'] == 0,
        "Permisos auditor: Ver=" . ($permisoAud['puede_ver'] ?? '0') . " Crear=" . ($permisoAud['puede_crear'] ?? '0')
    );

    // ------------------------------------------------------------------------
    // TEST 9: Renderizado de Vistas de Fase 4 (Sin errores ni advertencias)
    // ------------------------------------------------------------------------
    $_SESSION['usuario_id'] = $idAdmin;
    $_SESSION['usuario_nombre'] = 'Admin Test';
    $_SESSION['nombre_completo'] = 'Admin Test Completo';
    $_SESSION['nombre_rol'] = 'Administrador';
    $_SESSION['rol_nombre'] = 'Administrador';

    // 1. Dashboard Documental
    $estadisticas = $stats;
    $documentos = $docsTodos;
    ob_start();
    require __DIR__ . '/../views/dashboard_documental/index.php';
    $htmlDash = ob_get_clean();

    // 2. Solicitudes Index
    $solicitudes = $solModelo->listar();
    ob_start();
    require __DIR__ . '/../views/solicitudes_edicion/index.php';
    $htmlSolIndex = ob_get_clean();

    // 3. Solicitudes Crear
    $tipo = 'AGUA';
    $idResultado = $idResultadoAgua;
    $infoResultado = null;
    ob_start();
    require __DIR__ . '/../views/solicitudes_edicion/crear.php';
    $htmlSolCrear = ob_get_clean();

    assertTest(
        "Vistas Fase 4: Dashboard Documental y Solicitudes de Edición renderizan limpiamente",
        str_contains($htmlDash, 'Dashboard Documental') && str_contains($htmlSolIndex, 'Solicitudes de Edición') && str_contains($htmlSolCrear, 'Solicitud de Modificación'),
        "Longitudes HTML: Dash=" . strlen($htmlDash) . ", Sol=" . strlen($htmlSolIndex)
    );

    // ------------------------------------------------------------------------
    // Limpieza de datos de prueba de Fase 4
    // ------------------------------------------------------------------------
    $pdo->prepare("DELETE FROM solicitudes_edicion_resultados WHERE id_solicitud_edicion IN (:s1, :s2)")->execute([
        ':s1' => $idSolAgua,
        ':s2' => $idSolRechazo
    ]);
    $pdo->prepare("DELETE FROM resultados_agua WHERE id_muestreo = :id")->execute([':id' => $idMuestreo]);
    $pdo->prepare("DELETE FROM reportes_agua WHERE id_reporte_agua = :id")->execute([':id' => $idReporteAgua]);
    $pdo->prepare("DELETE FROM muestreos_cadena_custodia WHERE id_muestreo = :id")->execute([':id' => $idMuestreo]);

} catch (Throwable $e) {
    echo "\n[ERROR CRÍTICO EN TEST FASE 4]: " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n";
}

echo "====================================================================\n";
echo "RESULTADO FINAL FASE 4: {$passedCount} de {$testCount} PRUEBAS SUPERADAS\n";
echo "====================================================================\n";
