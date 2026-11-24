<?php
/*
 * ============================================================================
 * CONTROLADOR: SolicitudEdicionController (HU-29, RF-23)
 * ============================================================================
 * Gestión de solicitudes de corrección de datos analíticos:
 * - Solicitud motivada por parte de analistas de laboratorio.
 * - Tablero de revisión y autorización para Administrador / Firmante.
 * - Recálculo automático de normas y aptitud al aprobar.
 * ============================================================================
 */

require_once __DIR__ . '/../models/SolicitudEdicion.php';

class SolicitudEdicionController
{
    private PDO $db;
    private SolicitudEdicion $modelo;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
        $this->modelo = new SolicitudEdicion($conexion);
    }

    public function index(): void
    {
        requierePermiso('SOLICITUDES_EDICION', 'puede_ver');

        $filtros = [
            'estado' => trim($_GET['estado'] ?? ''),
            'tipo'   => trim($_GET['tipo'] ?? ''),
        ];

        $solicitudes = $this->modelo->listar($filtros);
        $totalPendientes = $this->modelo->contarPendientes();
        $controladorSlug = 'solicitudes-edicion';

        require_once __DIR__ . '/../views/solicitudes_edicion/index.php';
    }

    public function crear(): void
    {
        requierePermiso('SOLICITUDES_EDICION', 'puede_crear');

        $tipo = strtoupper(trim($_GET['tipo'] ?? 'AGUA'));
        $idResultado = (int)($_GET['id'] ?? 0);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF()) {
                setFlash('danger', 'Error de validación del formulario (CSRF).');
                redireccionar('/solicitudes-edicion');
            }

            $tipoPost     = strtoupper(trim($_POST['tipo_registro'] ?? ''));
            $idResPost    = (int)($_POST['id_resultado'] ?? 0);
            $valorNuevo   = trim($_POST['valor_nuevo_propuesto'] ?? '');
            $motivo       = trim($_POST['motivo_solicitud'] ?? '');

            if ($idResPost <= 0 || empty($valorNuevo) || empty($motivo)) {
                setFlash('danger', 'Todos los campos son obligatorios: resultado, valor nuevo y justificación técnica.');
                redireccionar("/solicitudes-edicion/crear?tipo={$tipoPost}&id={$idResPost}");
            }

            try {
                if ($tipoPost === 'AGUA') {
                    $this->modelo->solicitarEdicionAgua(
                        $idResPost,
                        $valorNuevo,
                        $motivo,
                        (int)$_SESSION['usuario_id']
                    );
                } else {
                    $this->modelo->solicitarEdicionAlimento(
                        $idResPost,
                        $valorNuevo,
                        $motivo,
                        (int)$_SESSION['usuario_id']
                    );
                }

                setFlash('success', 'Solicitud de edición radicada correctamente. Queda en estado PENDIENTE hasta la revisión del personal autorizado.');
                redireccionar('/solicitudes-edicion');

            } catch (Throwable $e) {
                setFlash('danger', 'Error al radicar solicitud: ' . $e->getMessage());
                redireccionar("/solicitudes-edicion/crear?tipo={$tipoPost}&id={$idResPost}");
            }
        }

        // Obtener datos del resultado a editar para precargar
        $infoResultado = null;
        if ($tipo === 'AGUA' && $idResultado > 0) {
            $stmt = $this->db->prepare("SELECT ra.*, pn.nombre_parametro, um.simbolo_unidad
                                        FROM resultados_agua ra
                                        INNER JOIN parametros_normativos pn ON ra.id_parametro_normativo = pn.id_parametro_normativo
                                        INNER JOIN unidades_medida um ON pn.id_unidad = um.id_unidad
                                        WHERE ra.id_resultado_agua = :id");
            $stmt->execute([':id' => $idResultado]);
            $infoResultado = $stmt->fetch();
        } elseif ($tipo === 'ALIMENTO' && $idResultado > 0) {
            $stmt = $this->db->prepare("SELECT ra.*, pn.nombre_parametro, um.simbolo_unidad
                                        FROM resultados_alimentos ra
                                        INNER JOIN parametros_normativos pn ON ra.id_parametro_normativo = pn.id_parametro_normativo
                                        INNER JOIN unidades_medida um ON pn.id_unidad = um.id_unidad
                                        WHERE ra.id_resultado_alimento = :id");
            $stmt->execute([':id' => $idResultado]);
            $infoResultado = $stmt->fetch();
        }

        $controladorSlug = 'solicitudes-edicion';
        require_once __DIR__ . '/../views/solicitudes_edicion/crear.php';
    }

    public function resolver(int $idSolicitud = 0): void
    {
        requierePermiso('SOLICITUDES_EDICION', 'puede_aprobar_firmar');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redireccionar('/solicitudes-edicion');
        }

        if (!validarCSRF()) {
            setFlash('danger', 'Error de seguridad CSRF.');
            redireccionar('/solicitudes-edicion');
        }

        $nuevoEstado = trim($_POST['nuevo_estado'] ?? '');
        $observacion = trim($_POST['observacion_autorizador'] ?? '');

        if (!in_array($nuevoEstado, ['APROBADA', 'RECHAZADA'])) {
            setFlash('danger', 'Estado de resolución inválido.');
            redireccionar('/solicitudes-edicion');
        }

        try {
            $this->modelo->resolver(
                $idSolicitud,
                $nuevoEstado,
                (int)$_SESSION['usuario_id'],
                $observacion
            );

            if ($nuevoEstado === 'APROBADA') {
                setFlash('success', "Solicitud #{$idSolicitud} APROBADA. El resultado ha sido actualizado y las normas recalculadas.");
            } else {
                setFlash('warning', "Solicitud #{$idSolicitud} RECHAZADA. Los datos originales se mantienen intactos.");
            }

        } catch (Throwable $e) {
            setFlash('danger', 'Error al resolver solicitud: ' . $e->getMessage());
        }

        redireccionar('/solicitudes-edicion');
    }
}
