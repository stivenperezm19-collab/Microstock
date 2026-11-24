<?php
/*
 * ============================================================================
 * SUITE GLOBAL DE PRUEBAS END-TO-END — MICROSTOC CEFA
 * ============================================================================
 * Ejecuta y consolida la verificación de las 4 Fases del Sistema:
 * - Fase 1: Arquitectura Base, Auth, RBAC, Catálogos y Parametrización
 * - Fase 2: Inventario, QR, Fichas Técnicas, Préstamos, Mantenimientos y Trazabilidad
 * - Fase 3: Cadena de Custodia, Reportes de Agua (LCB-AP-003) y Alimentos (LCB-AMA-001)
 * - Fase 4: Dashboard Documental, Auditoría Externa y Solicitudes de Edición
 * ============================================================================
 */

echo "====================================================================\n";
echo "      MICROSTOC CEFA — SUITE GLOBAL DE PRUEBAS DEL SISTEMA          \n";
echo "====================================================================\n\n";

$scripts = [
    'Fase 1' => __DIR__ . '/test_phase1.php',
    'Fase 2' => __DIR__ . '/test_phase2.php',
    'Fase 3' => __DIR__ . '/test_phase3.php',
    'Fase 4' => __DIR__ . '/test_phase4.php',
];

$allPassed = true;

foreach ($scripts as $fase => $script) {
    echo ">>> EJECUTANDO {$fase}...\n";
    passthru("php " . escapeshellarg($script), $returnCode);
    if ($returnCode !== 0) {
        $allPassed = false;
        echo "\n[ALERTA] {$fase} finalizó con errores.\n\n";
    } else {
        echo "\n[OK] {$fase} completada con éxito.\n\n";
    }
}

echo "====================================================================\n";
if ($allPassed) {
    echo "       ¡ÉXITO TOTAL! TODAS LAS FASES FUNCIONAN AL 100%               \n";
} else {
    echo "       SE ENCONTRARON FALLOS EN ALGUNAS FASES                        \n";
}
echo "====================================================================\n";
