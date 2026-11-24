<?php
/*
 * ============================================================================
 * CONTROLADOR: DashboardDocumentalController (HU-19, HU-13, RF-24)
 * ============================================================================
 * Consulta consolidada, repositorio documental e indicadores analíticos:
 * - Informes oficiales emitidos (LCB-AP-003, LCB-AMA-001, Actas Custodia).
 * - Acceso en modo solo lectura para Auditor Externo (HU-13).
 * - Bloqueo estricto por RBAC para roles no autorizados (Gestor de Inventario).
 * ============================================================================
 */

require_once __DIR__ . '/../models/DashboardDocumental.php';

class DashboardDocumentalController
{
    private PDO $db;
    private DashboardDocumental $modelo;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
        $this->modelo = new DashboardDocumental($conexion);
    }

    public function index(): void
    {
        requierePermiso('DASHBOARD_DOCUMENTAL', 'puede_ver');

        $filtros = [
            'categoria' => trim($_GET['categoria'] ?? ''),
            'anio'      => trim($_GET['anio'] ?? ''),
            'mes'       => trim($_GET['mes'] ?? ''),
            'busqueda'  => trim($_GET['busqueda'] ?? ''),
        ];

        $estadisticas = $this->modelo->obtenerEstadisticas();
        $documentos   = $this->modelo->listarDocumentos($filtros);
        $controladorSlug = 'dashboard-documental';

        require_once __DIR__ . '/../views/dashboard_documental/index.php';
    }
}
