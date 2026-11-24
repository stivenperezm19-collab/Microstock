<?php
/*
 * ============================================================================
 * CONTROLADOR: ReporteAguaController (HU-26, HU-27)
 * ============================================================================
 * Consolidación oficial del informe de calidad del agua para consumo humano:
 * - Precarga de fisicoquímicos in situ.
 * - Registro microbiológico a las 48 horas (UFC/100 mL).
 * - Emisión flexible LCB-AP-003 (solo fisicoquímico o completo).
 * ============================================================================
 */

require_once __DIR__ . '/../models/ReporteAgua.php';
require_once __DIR__ . '/../models/CadenaCustodia.php';
require_once __DIR__ . '/../models/Catalogo.php';
require_once __DIR__ . '/../models/Parametrizacion.php';

class ReporteAguaController
{
    private PDO $db;
    private ReporteAgua $modelo;
    private CadenaCustodia $cadenaModelo;
    private Catalogo $catalogoModelo;
    private Parametrizacion $paramModelo;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
        $this->modelo = new ReporteAgua($conexion);
        $this->cadenaModelo = new CadenaCustodia($conexion);
        $this->catalogoModelo = new Catalogo($conexion);
        $this->paramModelo = new Parametrizacion($conexion);
    }

    public function index(): void
    {
        requierePermiso('REPORTES_AGUA', 'puede_ver');

        $filtros = [
            'concepto' => trim($_GET['concepto'] ?? ''),
            'mes'      => trim($_GET['mes'] ?? ''),
            'anio'     => trim($_GET['anio'] ?? ''),
        ];

        $reportes = $this->modelo->listar($filtros);
        $controladorSlug = 'reportes-agua';

        require_once __DIR__ . '/../views/reportes_agua/index.php';
    }

    public function crear(): void
    {
        requierePermiso('REPORTES_AGUA', 'puede_crear');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF()) {
                setFlash('danger', 'Error de validación del formulario (CSRF).');
                redireccionar('/reportes-agua/crear');
            }

            $datos = [
                'id_muestreo'                 => (int)($_POST['id_muestreo'] ?? 0),
                'id_empresa'                  => (int)($_POST['id_empresa'] ?? 0),
                'incluye_fisicoquimico'       => !empty($_POST['incluye_fisicoquimico']) ? 1 : 0,
                'incluye_microbiologico'      => !empty($_POST['incluye_microbiologico']) ? 1 : 0,
                'observaciones_fisicoquimico' => trim($_POST['observaciones_fisicoquimico'] ?? ''),
            ];

            if ($datos['id_muestreo'] <= 0 || $datos['id_empresa'] <= 0) {
                setFlash('danger', 'Debe seleccionar la toma de Cadena de Custodia y la Empresa/Cliente.');
                redireccionar('/reportes-agua/crear');
            }

            try {
                $idNuevo = $this->modelo->crearReporte($datos, (int)$_SESSION['usuario_id']);
                setFlash('success', 'Reporte consolidado de agua iniciado. Fisicoquímicos precargados exitosamente.');
                redireccionar("/reportes-agua/microbiologia/{$idNuevo}");
            } catch (Throwable $e) {
                setFlash('danger', $e->getMessage());
                redireccionar('/reportes-agua/crear');
            }
        }

        // Listar tomas in situ que aún no tengan reporte de agua
        $tomasDisponibles = $this->cadenaModelo->listar();
        $empresas = $this->catalogoModelo->listarEmpresas();
        $controladorSlug = 'reportes-agua';

        require_once __DIR__ . '/../views/reportes_agua/crear.php';
    }

    /**
     * Registro microbiológico tras 48 horas de incubación (HU-26, Escenarios 2 y 3).
     */
    public function microbiologia(int $idReporte = 0): void
    {
        requierePermiso('REPORTES_AGUA', 'puede_editar');

        $reporte = $this->modelo->buscarPorId($idReporte);
        if (!$reporte) {
            setFlash('danger', 'Reporte de agua no encontrado.');
            redireccionar('/reportes-agua');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF()) {
                setFlash('danger', 'Error CSRF.');
                redireccionar("/reportes-agua/microbiologia/{$idReporte}");
            }

            $microRaw = $_POST['micro'] ?? [];
            $obsMicro = trim($_POST['observaciones_microbiologico'] ?? '');

            $listaMicro = [];
            foreach ($microRaw as $idParam => $info) {
                $val = trim($info['valor'] ?? '');
                if ($val !== '') {
                    $listaMicro[] = [
                        'id_parametro_normativo' => (int)$idParam,
                        'id_metodo'              => (int)($info['id_metodo'] ?? 3), // 3 = Filtración por membrana
                        'valor_numerico'         => (float)$val,
                    ];
                }
            }

            try {
                $this->modelo->registrarMicrobiologia48h(
                    $idReporte,
                    $listaMicro,
                    (int)$_SESSION['usuario_id'],
                    $obsMicro
                );

                setFlash('success', 'Resultados microbiológicos guardados y concepto de aptitud recalculado bajo Res. 2115/2007.');
                redireccionar("/reportes-agua");
            } catch (Throwable $e) {
                setFlash('danger', 'Error al registrar microbiología: ' . $e->getMessage());
                redireccionar("/reportes-agua/microbiologia/{$idReporte}");
            }
        }

        // Parámetros microbiológicos de agua potable
        $parametrosMicro = array_filter(
            $this->paramModelo->listarParametrosNormativos('AGUA'),
            fn($p) => $p['tipo_analisis'] === 'MICROBIOLOGICO'
        );

        $controladorSlug = 'reportes-agua';
        require_once __DIR__ . '/../views/reportes_agua/microbiologia.php';
    }

    /**
     * Exportación / Visualización oficial de formato LCB-AP-003 en PDF/imprimible (HU-27).
     * @param int $idReporte
     * @param string $tipo 'solo_fq' o 'completo'
     */
    public function verPdf(int $idReporte = 0, string $tipo = 'completo'): void
    {
        requierePermiso('REPORTES_AGUA', 'puede_ver');

        $reporte = $this->modelo->buscarPorId($idReporte);
        if (!$reporte) {
            setFlash('danger', 'Reporte no encontrado.');
            redireccionar('/reportes-agua');
        }

        // Escenario 4: Bloqueo de exportación microbiológica incompleta
        if ($tipo === 'completo' && empty($reporte['resultados_mb'])) {
            setFlash('warning', 'No es posible emitir el reporte completo oficial porque aún no se han digitado los resultados microbiológicos de las 48 horas. Puede emitir el informe como «Solo Fisicoquímico».');
            redireccionar("/reportes-agua/microbiologia/{$idReporte}");
        }

        require_once __DIR__ . '/../views/reportes_agua/formato_lcb_ap_003.php';
    }
}
