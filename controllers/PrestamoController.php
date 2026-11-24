<?php
/*
 * ============================================================================
 * CONTROLADOR: PrestamoController
 * ============================================================================
 * Historias de Usuario:
 * - HU-06: Préstamos individuales y múltiples de elementos disponibles
 * - HU-07: Devolución con captura de receptor y restauración de disponibilidad
 * - HU-08: Validación física obligatoria y comparación entrega vs devolución
 * - HU-18: Préstamos vencidos con cálculo de retraso
 * ============================================================================
 */

require_once __DIR__ . '/../models/Prestamo.php';
require_once __DIR__ . '/../models/ElementoInventario.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Laboratorio.php';

class PrestamoController
{
    private PDO $db;
    private Prestamo $modelo;
    private ElementoInventario $elementoModelo;
    private Usuario $usuarioModelo;
    private Laboratorio $laboratorioModelo;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
        $this->modelo = new Prestamo($conexion);
        $this->elementoModelo = new ElementoInventario($conexion);
        $this->usuarioModelo = new Usuario($conexion);
        $this->laboratorioModelo = new Laboratorio($conexion);
    }

    public function index(): void
    {
        requierePermiso('PRESTAMOS', 'puede_ver');

        $filtros = [
            'estado'         => trim($_GET['estado'] ?? ''),
            'id_laboratorio' => trim($_GET['id_laboratorio'] ?? ''),
        ];

        $prestamos    = $this->modelo->listar($filtros);
        $vencidos     = $this->modelo->listarVencidos();
        $laboratorios = $this->laboratorioModelo->listarTodos();
        $controladorSlug = 'prestamos';

        require_once __DIR__ . '/../views/prestamos/index.php';
    }

    public function vencidos(): void
    {
        requierePermiso('PRESTAMOS', 'puede_ver');

        $prestamosVencidos = $this->modelo->listarVencidos();
        $controladorSlug = 'prestamos';

        require_once __DIR__ . '/../views/prestamos/vencidos.php';
    }

    public function crear(): void
    {
        requierePermiso('PRESTAMOS', 'puede_crear');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF()) {
                setFlash('danger', 'Error de validación del formulario (CSRF).');
                redireccionar('/prestamos/crear');
            }

            $idSolicitante   = (int)($_POST['id_usuario_solicitante'] ?? 0);
            $fechaCompromiso = trim($_POST['fecha_compromiso_devolucion'] ?? '');
            $elementosRaw    = $_POST['elementos'] ?? [];

            if ($idSolicitante <= 0 || empty($fechaCompromiso)) {
                setFlash('danger', 'El solicitante y la fecha/hora compromiso de devolución son obligatorios.');
                redireccionar('/prestamos/crear');
            }

            // Validar que la fecha compromiso sea futura
            if ($fechaCompromiso < date('Y-m-d H:i')) {
                setFlash('danger', 'La fecha y hora compromiso de devolución debe ser posterior al momento actual.');
                redireccionar('/prestamos/crear');
            }

            $itemsParaPrestar = [];
            foreach ($elementosRaw as $idElem => $info) {
                if (!empty($info['seleccionado'])) {
                    $cant      = max(1, (int)($info['cantidad'] ?? 1));
                    $estadoFis = $info['estado_fisico'] ?? 'BUENO';
                    $obs       = trim($info['observacion'] ?? '');

                    // Validación obligatoria de estado físico (HU-08 Escenario 3)
                    if (in_array($estadoFis, ['REGULAR', 'MALO']) && empty($obs)) {
                        setFlash('danger', "Debe registrar la observación del estado físico para los elementos en estado {$estadoFis}.");
                        redireccionar('/prestamos/crear');
                    }

                    $itemsParaPrestar[] = [
                        'id_elemento'                    => (int)$idElem,
                        'cantidad'                       => $cant,
                        'estado_fisico_entrega'          => $estadoFis,
                        'observacion_validacion_entrega' => $obs,
                    ];
                }
            }

            if (empty($itemsParaPrestar)) {
                setFlash('danger', 'Debe seleccionar al menos un elemento disponible para prestar.');
                redireccionar('/prestamos/crear');
            }

            try {
                $grupo = $this->modelo->registrarPrestamoMultiple(
                    $itemsParaPrestar,
                    $idSolicitante,
                    (int)$_SESSION['usuario_id'],
                    $fechaCompromiso
                );

                setFlash('success', "Préstamo registrado exitosamente (Grupo: #{$grupo}). Disponibilidad descontada en inventario.");
                redireccionar('/prestamos');
            } catch (Throwable $e) {
                setFlash('danger', 'Error al procesar préstamo: ' . $e->getMessage());
                redireccionar('/prestamos/crear');
            }
        }

        // Listar usuarios activos y elementos disponibles con stock > 0
        $usuarios  = $this->usuarioModelo->listarTodos(['estado' => 1]);
        $elementos = $this->elementoModelo->listar([
            'estado_operativo' => 'DISPONIBLE',
            'activo'           => 1,
        ]);

        $controladorSlug = 'prestamos';
        require_once __DIR__ . '/../views/prestamos/crear.php';
    }

    public function devolucion(int $idPrestamo = 0): void
    {
        requierePermiso('PRESTAMOS', 'puede_editar');

        $prestamo = $this->modelo->buscarPorId($idPrestamo);
        if (!$prestamo) {
            setFlash('danger', 'Préstamo no encontrado.');
            redireccionar('/prestamos');
        }

        if ($prestamo['estado_prestamo'] !== 'ACTIVO') {
            setFlash('info', 'Este préstamo ya fue devuelto previamente.');
            redireccionar('/prestamos');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF()) {
                setFlash('danger', 'Error de validación del formulario (CSRF).');
                redireccionar("/prestamos/devolucion/{$idPrestamo}");
            }

            $estadoFisicoDevolucion = trim($_POST['estado_fisico_devolucion'] ?? '');
            $observacion            = trim($_POST['observacion_validacion_devolucion'] ?? '');

            try {
                $this->modelo->registrarDevolucion(
                    $idPrestamo,
                    (int)$_SESSION['usuario_id'],
                    $estadoFisicoDevolucion,
                    $observacion
                );

                setFlash('success', 'Devolución registrada correctamente. Disponibilidad restablecida en el laboratorio.');
                redireccionar('/prestamos');
            } catch (Throwable $e) {
                setFlash('danger', $e->getMessage());
                redireccionar("/prestamos/devolucion/{$idPrestamo}");
            }
        }

        $controladorSlug = 'prestamos';
        require_once __DIR__ . '/../views/prestamos/devolucion.php';
    }
}
