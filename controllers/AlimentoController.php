<?php
/*
 * ============================================================================
 * CONTROLADOR: AlimentoController (HU-28, RF-22)
 * ============================================================================
 * Recepción y análisis microbiológico de muestras de alimentos (LCB-AMA-001):
 * - Reglas exactas de fechas.
 * - Selección obligatoria de parámetros sin escritura libre.
 * - Validación contra normas de producto (Res. 1804/1986, Res. 12186).
 * - Generación de reporte PDF oficial.
 * ============================================================================
 */

require_once __DIR__ . '/../models/MuestraAlimento.php';
require_once __DIR__ . '/../models/Catalogo.php';
require_once __DIR__ . '/../models/Parametrizacion.php';
require_once __DIR__ . '/../models/Usuario.php';

class AlimentoController
{
    private PDO $db;
    private MuestraAlimento $modelo;
    private Catalogo $catalogoModelo;
    private Parametrizacion $paramModelo;
    private Usuario $usuarioModelo;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
        $this->modelo = new MuestraAlimento($conexion);
        $this->catalogoModelo = new Catalogo($conexion);
        $this->paramModelo = new Parametrizacion($conexion);
        $this->usuarioModelo = new Usuario($conexion);
    }

    public function index(): void
    {
        requierePermiso('ALIMENTOS', 'puede_ver');

        $filtros = [
            'concepto'    => trim($_GET['concepto'] ?? ''),
            'id_producto' => trim($_GET['id_producto'] ?? ''),
        ];

        $muestras  = $this->modelo->listar($filtros);
        $productos = $this->catalogoModelo->listarProductos();
        $controladorSlug = 'alimentos';

        require_once __DIR__ . '/../views/alimentos/index.php';
    }

    public function crear(): void
    {
        requierePermiso('ALIMENTOS', 'puede_crear');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF()) {
                setFlash('danger', 'Error de validación del formulario (CSRF).');
                redireccionar('/alimentos/crear');
            }

            $datos = [
                'id_producto'            => (int)($_POST['id_producto'] ?? 0),
                'id_empresa'             => (int)($_POST['id_empresa'] ?? 0),
                'id_ficha'               => !empty($_POST['id_ficha']) ? (int)$_POST['id_ficha'] : null,
                'id_usuario_instructor'  => !empty($_POST['id_usuario_instructor']) ? (int)$_POST['id_usuario_instructor'] : null,
                'marca'                  => trim($_POST['marca'] ?? 'CEFA'),
                'lote'                   => trim($_POST['lote'] ?? ''),
                'fecha_produccion'       => trim($_POST['fecha_produccion'] ?? ''),
                'fecha_vencimiento'      => trim($_POST['fecha_vencimiento'] ?? ''),
                'fecha_recepcion'        => trim($_POST['fecha_recepcion'] ?? date('Y-m-d')),
                'analisis_solicitados'   => trim($_POST['analisis_solicitados'] ?? 'Microbiología completa'),
                'observaciones'          => trim($_POST['observaciones'] ?? ''),
            ];

            if ($datos['id_producto'] <= 0 || $datos['id_empresa'] <= 0 || empty($datos['lote'])) {
                setFlash('danger', 'Producto, empresa y número de lote son obligatorios.');
                redireccionar('/alimentos/crear');
            }

            try {
                $idNuevo = $this->modelo->registrarRecepcion($datos, (int)$_SESSION['usuario_id']);
                setFlash('success', 'Muestra de alimento recibida exitosamente. Proceda a registrar los análisis.');
                redireccionar("/alimentos/resultados/{$idNuevo}");
            } catch (Throwable $e) {
                setFlash('danger', $e->getMessage());
                redireccionar('/alimentos/crear');
            }
        }

        $fichas      = $this->catalogoModelo->listarFichas();
        $productos   = $this->catalogoModelo->listarProductos();
        $empresas    = $this->catalogoModelo->listarEmpresas();
        $instructores= $this->usuarioModelo->listarTodos(['estado' => 1]);
        $controladorSlug = 'alimentos';

        require_once __DIR__ . '/../views/alimentos/crear.php';
    }

    public function resultados(int $idMuestra = 0): void
    {
        requierePermiso('ALIMENTOS', 'puede_editar');

        $muestra = $this->modelo->buscarPorId($idMuestra);
        if (!$muestra) {
            setFlash('danger', 'Muestra de alimento no encontrada.');
            redireccionar('/alimentos');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF()) {
                setFlash('danger', 'Error CSRF.');
                redireccionar("/alimentos/resultados/{$idMuestra}");
            }

            $idParametro = (int)($_POST['id_parametro_normativo'] ?? 0);
            $idMetodo    = (int)($_POST['id_metodo'] ?? 0);
            $valorNum    = trim($_POST['resultado_numerico'] ?? '');
            $valorTxt    = trim($_POST['resultado_texto'] ?? '');

            if ($idParametro <= 0 || $idMetodo <= 0 || empty($valorTxt)) {
                setFlash('danger', 'Parámetro, método y resultado son obligatorios.');
                redireccionar("/alimentos/resultados/{$idMuestra}");
            }

            try {
                $this->modelo->registrarResultado(
                    $idMuestra,
                    $idParametro,
                    $idMetodo,
                    $valorNum !== '' ? (float)$valorNum : null,
                    $valorTxt,
                    (int)$_SESSION['usuario_id']
                );

                setFlash('success', 'Resultado analítico registrado y evaluado normativamente.');
                redireccionar("/alimentos/resultados/{$idMuestra}");
            } catch (Throwable $e) {
                setFlash('danger', $e->getMessage());
                redireccionar("/alimentos/resultados/{$idMuestra}");
            }
        }

        // Parámetros normativos de alimentos
        $parametrosAlimentos = $this->paramModelo->listarParametrosNormativos('ALIMENTO');
        $metodos = $this->paramModelo->listarMetodos();
        $controladorSlug = 'alimentos';

        require_once __DIR__ . '/../views/alimentos/resultados.php';
    }

    /**
     * Reporte oficial LCB-AMA-001 (HU-28, Escenario 4).
     */
    public function verPdf(int $idMuestra = 0): void
    {
        requierePermiso('ALIMENTOS', 'puede_ver');

        $muestra = $this->modelo->buscarPorId($idMuestra);
        if (!$muestra) {
            setFlash('danger', 'Muestra no encontrada.');
            redireccionar('/alimentos');
        }

        require_once __DIR__ . '/../views/alimentos/formato_lcb_ama_001.php';
    }
}
