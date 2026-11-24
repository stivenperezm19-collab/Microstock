<?php
/*
 * ============================================================================
 * CONTROLADOR: TrazabilidadController (HU-10, RF-15)
 * ============================================================================
 * Bitácora auditable e inmutable.
 * Acceso de solo lectura para Administrador, Gestor de Inventario y Auditor Externo.
 * ============================================================================
 */

require_once __DIR__ . '/../models/Trazabilidad.php';
require_once __DIR__ . '/../models/ElementoInventario.php';

class TrazabilidadController
{
    private PDO $db;
    private Trazabilidad $modelo;
    private ElementoInventario $elementoModelo;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
        $this->modelo = new Trazabilidad($conexion);
        $this->elementoModelo = new ElementoInventario($conexion);
    }

    public function index(): void
    {
        requierePermiso('INVENTARIO', 'puede_ver');

        $idElemento = !empty($_GET['id_elemento']) ? (int)$_GET['id_elemento'] : null;

        if ($idElemento) {
            $elemento = $this->elementoModelo->obtenerFichaTecnica($idElemento);
            $filtros = [
                'tipo_operacion' => trim($_GET['tipo_operacion'] ?? ''),
                'fecha_desde'    => trim($_GET['fecha_desde'] ?? ''),
                'fecha_hasta'    => trim($_GET['fecha_hasta'] ?? ''),
            ];
            $eventos = $this->modelo->listarPorElemento($idElemento, $filtros);
        } else {
            $elemento = null;
            $eventos  = $this->modelo->listarGeneral(150);
        }

        $controladorSlug = 'trazabilidad';
        require_once __DIR__ . '/../views/trazabilidad/index.php';
    }
}
