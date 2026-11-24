<?php
/*
 * ============================================================================
 * CONTROLADOR: CadenaCustodiaController (HU-16, HU-27)
 * ============================================================================
 * Registro individual de tomas in situ y consolidación diaria:
 * - Automatización de radicación continua, fecha, hora y usuario en sesión.
 * - Validación estrictamente numérica de parámetros cuantitativos.
 * - Exclusión definitiva de Caudal, GYA y Metales pesados.
 * - Consolidación en formato institucional descargable / imprimible.
 * ============================================================================
 */

require_once __DIR__ . '/../models/CadenaCustodia.php';
require_once __DIR__ . '/../models/FuenteToma.php';
require_once __DIR__ . '/../models/Parametrizacion.php';

class CadenaCustodiaController
{
    private PDO $db;
    private CadenaCustodia $modelo;
    private FuenteToma $fuenteModelo;
    private Parametrizacion $paramModelo;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
        $this->modelo = new CadenaCustodia($conexion);
        $this->fuenteModelo = new FuenteToma($conexion);
        $this->paramModelo = new Parametrizacion($conexion);
    }

    public function index(): void
    {
        requierePermiso('CADENA_CUSTODIA', 'puede_ver');

        $filtros = [
            'fecha'        => trim($_GET['fecha'] ?? ''),
            'id_punto_toma'=> trim($_GET['id_punto_toma'] ?? ''),
        ];

        $tomas       = $this->modelo->listar($filtros);
        $fuentes     = $this->fuenteModelo->listarTodas();
        $controladorSlug = 'cadena-custodia';

        require_once __DIR__ . '/../views/cadena_custodia/index.php';
    }

    public function crear(): void
    {
        requierePermiso('CADENA_CUSTODIA', 'puede_crear');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF()) {
                setFlash('danger', 'Error de validación del formulario (CSRF).');
                redireccionar('/cadena-custodia/crear');
            }

            $datosToma = [
                'id_punto_toma'          => (int)($_POST['id_punto_toma'] ?? 0),
                'temperatura_ambiente_c' => trim($_POST['temperatura_ambiente_c'] ?? ''),
                'olor_detectado'         => !empty($_POST['olor_detectado']) ? 1 : 0,
                'aplica_fq'              => !empty($_POST['aplica_fq']) ? 1 : 0,
                'aplica_mb'              => !empty($_POST['aplica_mb']) ? 1 : 0,
                'tipo_muestra'           => trim($_POST['tipo_muestra'] ?? 'PUNTUAL'),
                'metodo_muestreo'        => trim($_POST['metodo_muestreo'] ?? 'MANUAL'),
                'observaciones_campo'    => trim($_POST['observaciones_campo'] ?? ''),
            ];

            // Validar numéricamente temperatura ambiente (HU-16, Escenario 2)
            if (!is_numeric($datosToma['temperatura_ambiente_c'])) {
                setFlash('danger', 'La temperatura ambiente debe ser un valor numérico decimal en °C (ej: 28.5). Registre las condiciones climáticas (Soleado, Nublado) en Observaciones de Campo.');
                redireccionar('/cadena-custodia/crear');
            }

            // Mapeo de parámetros cuantitativos in situ
            $parametrosEnviados = $_POST['param'] ?? [];
            $listaParametros = [];

            foreach ($parametrosEnviados as $idParam => $info) {
                $val = trim($info['valor'] ?? '');
                if ($val !== '') {
                    // Validar estrictamente que sea numérico
                    if (!is_numeric($val)) {
                        setFlash('danger', "El valor del parámetro '{$info['nombre']}' debe ser estrictamente numérico.");
                        redireccionar('/cadena-custodia/crear');
                    }

                    $listaParametros[] = [
                        'id_parametro_normativo' => (int)$idParam,
                        'id_metodo'              => (int)($info['id_metodo'] ?? 1),
                        'valor_numerico'         => (float)$val,
                        'valor_minimo'           => $info['min'] !== '' ? (float)$info['min'] : null,
                        'valor_maximo'           => $info['max'] !== '' ? (float)$info['max'] : null,
                    ];
                }
            }

            try {
                $idNuevo = $this->modelo->registrarTomaInSitu($datosToma, $listaParametros, (int)$_SESSION['usuario_id']);
                setFlash('success', 'Toma in situ registrada exitosamente con consecutivo continuo asignado.');
                redireccionar('/cadena-custodia');
            } catch (Throwable $e) {
                setFlash('danger', 'Error al registrar toma in situ: ' . $e->getMessage());
                redireccionar('/cadena-custodia/crear');
            }
        }

        $siguienteRadicacion = $this->modelo->obtenerSiguienteRadicacion();
        $fuentes = $this->fuenteModelo->listarTodas();
        // Cargar puntos de la fuente Aljibe (por defecto) o todas
        $puntos = $this->fuenteModelo->listarPuntosPorFuente(1); // 1 = Aljibe
        $parametrosAgua = $this->paramModelo->listarParametrosNormativos('AGUA');
        $controladorSlug = 'cadena-custodia';

        require_once __DIR__ . '/../views/cadena_custodia/crear.php';
    }

    /**
     * Consolidación PDF diaria de Cadena de Custodia (HU-27, Escenario 1).
     */
    public function diariaPdf(): void
    {
        requierePermiso('CADENA_CUSTODIA', 'puede_ver');

        $fecha = trim($_GET['fecha'] ?? date('Y-m-d'));
        $tomas = $this->modelo->obtenerConsolidadoDiario($fecha);

        require_once __DIR__ . '/../views/cadena_custodia/diaria_pdf.php';
    }
}
