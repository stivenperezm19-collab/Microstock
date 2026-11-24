<?php
/*
 * ============================================================================
 * CONTROLADOR: DashboardController
 * ============================================================================
 * Vista central de mando y analítica operativa del Complejo de Laboratorios:
 * - KPIs en tiempo real de inventario, préstamos, alertas y muestras.
 * - Alertas críticas visibles (préstamos vencidos, alertas rojas de mantenimiento).
 * - Accesos rápidos y flujo de trabajo contextualizado por rol.
 * ============================================================================
 */

class DashboardController
{
    private PDO $db;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
    }

    public function index(): void
    {
        requiereAutenticacion();

        // 1. KPIs de Inventario y Equipos
        $stmtInv = $this->db->query("SELECT 
            COUNT(*) AS total,
            COALESCE(SUM(CASE WHEN estado_operativo = 'DISPONIBLE' THEN 1 ELSE 0 END), 0) AS disponibles,
            COALESCE(SUM(CASE WHEN estado_operativo = 'PRESTADO' THEN 1 ELSE 0 END), 0) AS prestados,
            COALESCE(SUM(CASE WHEN estado_operativo = 'EN_MANTENIMIENTO' THEN 1 ELSE 0 END), 0) AS en_mantenimiento
        FROM elementos_inventario WHERE activo = 1");
        $kpiInv = $stmtInv->fetch() ?: ['total' => 0, 'disponibles' => 0, 'prestados' => 0, 'en_mantenimiento' => 0];

        // 2. KPIs de Préstamos y Vencimientos
        $stmtPrest = $this->db->query("SELECT 
            COUNT(*) AS activos,
            COALESCE(SUM(CASE WHEN fecha_compromiso_devolucion < NOW() THEN 1 ELSE 0 END), 0) AS vencidos
        FROM prestamos_equipos WHERE estado_prestamo = 'ACTIVO'");
        $kpiPrest = $stmtPrest->fetch() ?: ['activos' => 0, 'vencidos' => 0];

        // 3. KPIs de Mantenimientos y Alertas Rojas
        $stmtMant = $this->db->query("SELECT 
            COUNT(*) AS pendientes,
            COALESCE(SUM(CASE WHEN alerta_activa = 1 THEN 1 ELSE 0 END), 0) AS alertas_rojas
        FROM mantenimientos_equipos WHERE estado_mantenimiento IN ('PROGRAMADO', 'PROXIMO_A_VENCER', 'VENCIDO')");
        $kpiMant = $stmtMant->fetch() ?: ['pendientes' => 0, 'alertas_rojas' => 0];

        // 4. KPIs de Laboratorio de Aguas
        $stmtAgua = $this->db->query("SELECT 
            (SELECT COUNT(*) FROM muestreos_cadena_custodia WHERE MONTH(fecha_muestreo) = MONTH(CURRENT_DATE)) AS tomas_mes,
            (SELECT COUNT(*) FROM reportes_agua WHERE MONTH(fecha_reporte) = MONTH(CURRENT_DATE)) AS reportes_mes,
            (SELECT COUNT(*) FROM reportes_agua ra WHERE ra.incluye_microbiologico = 1 AND (SELECT COUNT(*) FROM resultados_agua r WHERE r.id_muestreo = ra.id_muestreo AND r.etapa_captura = 'MICROBIOLOGICO_48H') = 0) AS pendientes_48h");
        $kpiAgua = $stmtAgua->fetch() ?: ['tomas_mes' => 0, 'reportes_mes' => 0, 'pendientes_48h' => 0];

        // 5. KPIs de Alimentos
        $stmtAlim = $this->db->query("SELECT 
            (SELECT COUNT(*) FROM muestras_alimentos WHERE MONTH(fecha_recepcion) = MONTH(CURRENT_DATE)) AS muestras_mes,
            (SELECT COUNT(*) FROM muestras_alimentos WHERE concepto_aptitud = 'PENDIENTE') AS pendientes_evaluacion");
        $kpiAlim = $stmtAlim->fetch() ?: ['muestras_mes' => 0, 'pendientes_evaluacion' => 0];

        // 6. Solicitudes de Edición pendientes
        $pendientesEdicion = (int)$this->db->query("SELECT COUNT(*) FROM solicitudes_edicion_resultados WHERE estado_solicitud = 'PENDIENTE'")->fetchColumn();

        // 7. Préstamos activos recientes (últimos 5)
        $stmtPrestRecientes = $this->db->query("SELECT p.*, e.nombre_elemento, e.codigo_placa_sena,
                                                       u.nombre_completo AS prestatario_nombre
                                                FROM prestamos_equipos p
                                                INNER JOIN elementos_inventario e ON p.id_elemento = e.id_elemento
                                                INNER JOIN usuarios u ON p.id_usuario_solicitante = u.id_usuario
                                                WHERE p.estado_prestamo = 'ACTIVO'
                                                ORDER BY p.fecha_compromiso_devolucion ASC
                                                LIMIT 5");
        $prestamosRecientes = $stmtPrestRecientes->fetchAll();

        // 8. Últimos reportes de agua y alimentos emitidos
        $stmtUltimosReportes = $this->db->query("SELECT 'AGUA' AS tipo, ra.id_reporte_agua AS id, 
                                                       ra.fecha_reporte AS fecha, ra.concepto_aptitud,
                                                       ec.nombre_empresa AS cliente, pt.nombre_punto AS detalle
                                                FROM reportes_agua ra
                                                INNER JOIN empresas_clientes ec ON ra.id_empresa = ec.id_empresa
                                                INNER JOIN muestreos_cadena_custodia mc ON ra.id_muestreo = mc.id_muestreo
                                                INNER JOIN puntos_toma pt ON mc.id_punto_toma = pt.id_punto_toma
                                                UNION ALL
                                                SELECT 'ALIMENTO' AS tipo, ma.id_muestra_alimento AS id,
                                                       ma.fecha_analisis AS fecha, ma.concepto_aptitud,
                                                       ec.nombre_empresa AS cliente, p.nombre_producto AS detalle
                                                FROM muestras_alimentos ma
                                                INNER JOIN empresas_clientes ec ON ma.id_empresa = ec.id_empresa
                                                INNER JOIN productos p ON ma.id_producto = p.id_producto
                                                ORDER BY fecha DESC
                                                LIMIT 5");
        $ultimosReportes = $stmtUltimosReportes->fetchAll();

        // 9. Actividad reciente consolidada para el Panel de Control
        $actividadReciente = [];

        // A. Ingresos recientes de equipos
        try {
            $stmtIngresos = $this->db->query("SELECT nombre_elemento, creado_en FROM elementos_inventario WHERE activo = 1 ORDER BY creado_en DESC LIMIT 2");
            while ($ing = $stmtIngresos->fetch()) {
                $actividadReciente[] = [
                    'timestamp' => strtotime($ing['creado_en']),
                    'fecha'     => date('d/m/Y - H:i', strtotime($ing['creado_en'])),
                    'tipo'      => 'Ingreso de Equipo',
                    'icono'     => 'bi-box-arrow-in-down text-success',
                    'detalle'   => $ing['nombre_elemento'],
                    'estado'    => 'Completado',
                    'badge'     => 'badge-pill-success'
                ];
            }
        } catch (\Throwable $e) {}

        // B. Reportes de agua y alimentos
        foreach ($ultimosReportes as $ur) {
            $esAgua = ($ur['tipo'] === 'AGUA');
            $estadoTxt = ($ur['concepto_aptitud'] === 'APTA') ? 'Completado' : (($ur['concepto_aptitud'] === 'NO_APTA') ? 'No Apto' : 'En proceso');
            $estadoBadge = ($ur['concepto_aptitud'] === 'APTA') ? 'badge-pill-success' : (($ur['concepto_aptitud'] === 'NO_APTA') ? 'badge-pill-danger' : 'badge-pill-process');
            $actividadReciente[] = [
                'timestamp' => strtotime($ur['fecha']),
                'fecha'     => date('d/m/Y - H:i', strtotime($ur['fecha'])),
                'tipo'      => $esAgua ? 'Reporte de Agua' : 'Análisis Alimento',
                'icono'     => $esAgua ? 'bi-droplet-fill text-info' : 'bi-egg-fried text-success',
                'detalle'   => $ur['detalle'] . ' (' . $ur['cliente'] . ')',
                'estado'    => $estadoTxt,
                'badge'     => $estadoBadge
            ];
        }

        // C. Mantenimientos
        try {
            $stmtMants = $this->db->query("SELECT m.*, e.nombre_elemento FROM mantenimientos_equipos m JOIN elementos_inventario e ON m.id_elemento = e.id_elemento ORDER BY m.fecha_programada DESC LIMIT 2");
            while ($mt = $stmtMants->fetch()) {
                $actividadReciente[] = [
                    'timestamp' => strtotime($mt['fecha_programada']),
                    'fecha'     => date('d/m/Y - H:i', strtotime($mt['fecha_programada'])),
                    'tipo'      => 'Mantenimiento',
                    'icono'     => 'bi-tools text-warning',
                    'detalle'   => $mt['nombre_elemento'],
                    'estado'    => ($mt['estado_mantenimiento'] === 'REALIZADO') ? 'Completado' : 'Programado',
                    'badge'     => ($mt['estado_mantenimiento'] === 'REALIZADO') ? 'badge-pill-success' : 'badge-pill-warning'
                ];
            }
        } catch (\Throwable $e) {}

        // D. Préstamos
        try {
            $stmtPrestamos = $this->db->query("SELECT p.*, e.nombre_elemento FROM prestamos_equipos p JOIN elementos_inventario e ON p.id_elemento = e.id_elemento ORDER BY p.id_prestamo DESC LIMIT 2");
            while ($pr = $stmtPrestamos->fetch()) {
                $estado = ($pr['estado_prestamo'] === 'DEVUELTO') ? 'Entregado' : 'En proceso';
                $badge = ($pr['estado_prestamo'] === 'DEVUELTO') ? 'badge-pill-success' : 'badge-pill-process';
                $actividadReciente[] = [
                    'timestamp' => strtotime($pr['fecha_prestamo'] ?? date('Y-m-d H:i')),
                    'fecha'     => date('d/m/Y - H:i', strtotime($pr['fecha_prestamo'] ?? date('Y-m-d H:i'))),
                    'tipo'      => 'Préstamo de Equipo',
                    'icono'     => 'bi-arrow-left-right text-success',
                    'detalle'   => $pr['nombre_elemento'],
                    'estado'    => $estado,
                    'badge'     => $badge
                ];
            }
        } catch (\Throwable $e) {}

        // Ordenar por fecha descendente
        usort($actividadReciente, fn($a, $b) => ($b['timestamp'] ?? 0) <=> ($a['timestamp'] ?? 0));
        $actividadReciente = array_slice($actividadReciente, 0, 5);

        $controladorSlug = 'dashboard';
        require_once __DIR__ . '/../views/dashboard/index.php';
    }
}
