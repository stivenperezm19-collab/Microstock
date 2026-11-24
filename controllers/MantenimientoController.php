<?php
/*
 * ============================================================================
 * CONTROLADOR: MantenimientoController (HU-14, HU-15)
 * ============================================================================
 * Centro de gestión de mantenimientos:
 * - HU-14: Indicadores y panel de alertas en color rojo (vencidos, próximos, en curso).
 * - HU-15: Programación de mantenimientos y registro de cumplimiento con cierre de alerta.
 * ============================================================================
 */

require_once __DIR__ . '/../models/Mantenimiento.php';
require_once __DIR__ . '/../models/ElementoInventario.php';

class MantenimientoController
{
    private PDO $db;
    private Mantenimiento $modelo;
    private ElementoInventario $elementoModelo;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
        $this->modelo = new Mantenimiento($conexion);
        $this->elementoModelo = new ElementoInventario($conexion);
    }

    public function index(): void
    {
        requierePermiso('MANTENIMIENTOS', 'puede_ver');

        $filtros = [
            'alerta_roja_solamente' => !empty($_GET['alertas_rojas']) ? 1 : 0,
            'estado'                => trim($_GET['estado'] ?? ''),
            'id_laboratorio'        => trim($_GET['id_laboratorio'] ?? ''),
        ];

        $mantenimientos = $this->modelo->listar($filtros);
        $alertasRojas   = $this->modelo->listarAlertasRojas();
        $controladorSlug = 'mantenimientos';

        require_once __DIR__ . '/../views/mantenimientos/index.php';
    }

    public function programar(?int $idElemento = null): void
    {
        requierePermiso('MANTENIMIENTOS', 'puede_crear');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF()) {
                setFlash('danger', 'Error de validación del formulario (CSRF).');
                redireccionar('/mantenimientos/programar');
            }

            $datos = [
                'id_elemento'               => (int)($_POST['id_elemento'] ?? 0),
                'tipo_mantenimiento'        => trim($_POST['tipo_mantenimiento'] ?? 'PREVENTIVO'),
                'fecha_programada'          => trim($_POST['fecha_programada'] ?? ''),
                'descripcion_mantenimiento' => trim($_POST['descripcion_mantenimiento'] ?? ''),
                'responsable_tecnico'       => trim($_POST['responsable_tecnico'] ?? ''),
            ];

            if ($datos['id_elemento'] <= 0 || empty($datos['fecha_programada']) || empty($datos['descripcion_mantenimiento'])) {
                setFlash('danger', 'Equipo, fecha programada y descripción técnica son obligatorios.');
                redireccionar('/mantenimientos/programar');
            }

            try {
                $this->modelo->programar($datos, (int)$_SESSION['usuario_id']);
                setFlash('success', 'Mantenimiento programado exitosamente y registrado en trazabilidad.');
                redireccionar('/mantenimientos');
            } catch (Throwable $e) {
                setFlash('danger', $e->getMessage());
                redireccionar('/mantenimientos/programar');
            }
        }

        // Elementos activos disponibles o en mantenimiento
        $elementos = $this->elementoModelo->listar(['activo' => 1]);
        $elementoPreseleccionado = $idElemento ? $this->elementoModelo->obtenerFichaTecnica($idElemento) : null;
        $controladorSlug = 'mantenimientos';

        require_once __DIR__ . '/../views/mantenimientos/programar.php';
    }

    public function cumplimiento(int $idMantenimiento = 0): void
    {
        requierePermiso('MANTENIMIENTOS', 'puede_editar');

        $mantenimiento = $this->modelo->buscarPorId($idMantenimiento);
        if (!$mantenimiento) {
            setFlash('danger', 'Mantenimiento no encontrado.');
            redireccionar('/mantenimientos');
        }

        if ($mantenimiento['estado_mantenimiento'] === 'REALIZADO') {
            setFlash('info', 'Este mantenimiento ya fue registrado como realizado.');
            redireccionar('/mantenimientos');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF()) {
                setFlash('danger', 'Error CSRF.');
                redireccionar("/mantenimientos/cumplimiento/{$idMantenimiento}");
            }

            $fechaRealizacion    = trim($_POST['fecha_realizacion'] ?? date('Y-m-d'));
            $observacionesCierre = trim($_POST['observaciones_cierre'] ?? '');

            if (empty($fechaRealizacion) || empty($observacionesCierre)) {
                setFlash('danger', 'La fecha de realización y las observaciones del servicio técnico son obligatorias.');
                redireccionar("/mantenimientos/cumplimiento/{$idMantenimiento}");
            }

            try {
                $this->modelo->registrarCumplimiento(
                    $idMantenimiento,
                    $fechaRealizacion,
                    $observacionesCierre,
                    (int)$_SESSION['usuario_id']
                );

                setFlash('success', 'Mantenimiento cerrado como REALIZADO. Alerta roja desactivada.');
                redireccionar('/mantenimientos');
            } catch (Throwable $e) {
                setFlash('danger', $e->getMessage());
                redireccionar("/mantenimientos/cumplimiento/{$idMantenimiento}");
            }
        }

        $controladorSlug = 'mantenimientos';
        require_once __DIR__ . '/../views/mantenimientos/cumplimiento.php';
    }
}
