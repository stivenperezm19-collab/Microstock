<?php
/*
 * ============================================================================
 * CONTROLADOR: ParametrizacionController (HU-25)
 * ============================================================================
 * Parametrización de resoluciones, parámetros y valores de referencia con historial.
 * ============================================================================
 */

require_once __DIR__ . '/../models/Parametrizacion.php';
require_once __DIR__ . '/../models/Catalogo.php';

class ParametrizacionController
{
    private PDO $db;
    private Parametrizacion $modelo;
    private Catalogo $catalogoModelo;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
        $this->modelo = new Parametrizacion($conexion);
        $this->catalogoModelo = new Catalogo($conexion);
    }

    public function index(): void
    {
        requierePermiso('PARAMETRIZACION', 'puede_ver');

        $normas     = $this->modelo->listarNormas();
        $unidades   = $this->modelo->listarUnidades();
        $metodos    = $this->modelo->listarMetodos();
        $parametros = $this->modelo->listarParametrosNormativos();
        $tipos      = $this->catalogoModelo->listarTiposProducto();

        $controladorSlug = 'parametrizacion';
        require_once __DIR__ . '/../views/parametrizacion/index.php';
    }

    public function guardarParametro(): void
    {
        requierePermiso('PARAMETRIZACION', 'puede_crear');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && validarCSRF()) {
            $datos = [
                'id_norma'               => $_POST['id_norma'] ?? '',
                'id_unidad'              => $_POST['id_unidad'] ?? '',
                'id_metodo_defecto'      => $_POST['id_metodo_defecto'] ?? '',
                'id_tipo_producto'       => $_POST['id_tipo_producto'] ?? '',
                'ambito_aplicacion'      => $_POST['ambito_aplicacion'] ?? 'AGUA',
                'nombre_parametro'       => trim($_POST['nombre_parametro'] ?? ''),
                'tipo_analisis'          => $_POST['tipo_analisis'] ?? 'FISICOQUIMICO',
                'valor_minimo'           => trim($_POST['valor_minimo'] ?? ''),
                'valor_maximo'           => trim($_POST['valor_maximo'] ?? ''),
                'valor_referencia_texto' => trim($_POST['valor_referencia_texto'] ?? ''),
                'fecha_inicio_vigencia'  => trim($_POST['fecha_inicio_vigencia'] ?? date('Y-m-d')),
            ];

            // Escenario 4: Validación de coherencia en rangos normativos
            if ($datos['valor_minimo'] !== '' && $datos['valor_maximo'] !== '') {
                if ((float)$datos['valor_minimo'] > (float)$datos['valor_maximo']) {
                    setFlash('danger', 'Error de consistencia: el valor mínimo no puede ser mayor que el valor máximo.');
                    redireccionar('/parametrizacion');
                }
            }

            if (empty($datos['nombre_parametro']) || empty($datos['valor_referencia_texto'])) {
                setFlash('danger', 'El nombre del parámetro y el texto de referencia normativo son obligatorios.');
                redireccionar('/parametrizacion');
            }

            try {
                $this->modelo->crearParametroNormativo($datos);
                setFlash('success', 'Parámetro normativo configurado exitosamente.');
            } catch (Throwable $e) {
                setFlash('danger', 'Error al guardar parámetro: ' . $e->getMessage());
            }
        }

        redireccionar('/parametrizacion');
    }

    public function inactivarVigencia(int $idParametro = 0): void
    {
        requierePermiso('PARAMETRIZACION', 'puede_editar');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && validarCSRF()) {
            $this->modelo->inactivarVigenciaParametro($idParametro);
            setFlash('info', 'Parámetro normativo finalizado en su vigencia. Su histórico permanece protegido.');
        }

        redireccionar('/parametrizacion');
    }
}
