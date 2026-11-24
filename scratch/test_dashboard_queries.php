<?php
require_once __DIR__ . '/../config/database.php';

// 1. Inventario KPIs
$stmtInv = $pdo->query("SELECT 
    COUNT(*) AS total,
    SUM(CASE WHEN estado_operativo = 'DISPONIBLE' THEN 1 ELSE 0 END) AS disponibles,
    SUM(CASE WHEN estado_operativo = 'PRESTADO' THEN 1 ELSE 0 END) AS prestados,
    SUM(CASE WHEN estado_operativo = 'EN_MANTENIMIENTO' THEN 1 ELSE 0 END) AS en_mantenimiento
FROM elementos_inventario WHERE activo = 1");
$kpiInv = $stmtInv->fetch();

// 2. Préstamos KPIs
$stmtPrest = $pdo->query("SELECT 
    COUNT(*) AS activos,
    SUM(CASE WHEN fecha_compromiso_devolucion < NOW() THEN 1 ELSE 0 END) AS vencidos
FROM prestamos_equipos WHERE estado_prestamo = 'ACTIVO'");
$kpiPrest = $stmtPrest->fetch();

// 3. Mantenimientos KPIs
$stmtMant = $pdo->query("SELECT 
    COUNT(*) AS pendientes,
    SUM(CASE WHEN alerta_activa = 1 THEN 1 ELSE 0 END) AS alertas_rojas
FROM mantenimientos_equipos WHERE estado_mantenimiento IN ('PROGRAMADO', 'PROXIMO_A_VENCER', 'VENCIDO')");
$kpiMant = $stmtMant->fetch();

// 4. Laboratorio de Aguas
$stmtAgua = $pdo->query("SELECT 
    (SELECT COUNT(*) FROM muestreos_cadena_custodia WHERE MONTH(fecha_muestreo) = MONTH(CURRENT_DATE)) AS tomas_mes,
    (SELECT COUNT(*) FROM reportes_agua WHERE MONTH(fecha_reporte) = MONTH(CURRENT_DATE)) AS reportes_mes,
    (SELECT COUNT(*) FROM reportes_agua ra WHERE ra.incluye_microbiologico = 1 AND (SELECT COUNT(*) FROM resultados_agua r WHERE r.id_muestreo = ra.id_muestreo AND r.etapa_captura = 'MICROBIOLOGICO_48H') = 0) AS pendientes_48h");
$kpiAgua = $stmtAgua->fetch();

// 5. Alimentos
$stmtAlim = $pdo->query("SELECT 
    (SELECT COUNT(*) FROM muestras_alimentos WHERE MONTH(fecha_recepcion) = MONTH(CURRENT_DATE)) AS muestras_mes,
    (SELECT COUNT(*) FROM muestras_alimentos WHERE concepto_aptitud = 'PENDIENTE') AS pendientes_evaluacion");
$kpiAlim = $stmtAlim->fetch();

// 6. Solicitudes de Edición pendientes
$pendientesEdicion = (int)$pdo->query("SELECT COUNT(*) FROM solicitudes_edicion_resultados WHERE estado_solicitud = 'PENDIENTE'")->fetchColumn();

// 7. Última trazabilidad
$stmtTraz = $pdo->query("SELECT t.*, e.nombre_elemento, u.nombre_completo AS usuario_nombre
                         FROM trazabilidad_equipos t
                         INNER JOIN elementos_inventario e ON t.id_elemento = e.id_elemento
                         INNER JOIN usuarios u ON t.id_usuario_ejecutor = u.id_usuario
                         ORDER BY t.fecha_hora_operacion DESC LIMIT 5");
$ultimosMovimientos = $stmtTraz->fetchAll();

echo "KPIs exitosos:\n";
echo "Inventario: Total={$kpiInv['total']}, Disp={$kpiInv['disponibles']}, Prest={$kpiInv['prestados']}\n";
echo "Préstamos: Activos={$kpiPrest['activos']}, Vencidos={$kpiPrest['vencidos']}\n";
echo "Mantenimientos: Alertas Rojas={$kpiMant['alertas_rojas']}\n";
echo "Agua: Tomas Mes={$kpiAgua['tomas_mes']}, Pendientes 48h={$kpiAgua['pendientes_48h']}\n";
echo "Alimentos: Muestras Mes={$kpiAlim['muestras_mes']}\n";
echo "Solicitudes Edición: {$pendientesEdicion}\n";
echo "Trazabilidad reciente: " . count($ultimosMovimientos) . " registros\n";
