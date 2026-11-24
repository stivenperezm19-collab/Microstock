<?php
/*
 * ============================================================================
 * CONTROLADOR: CatalogoController (HU-24)
 * ============================================================================
 * Gestión de programas de formación, fichas, empresas/clientes y productos.
 * ============================================================================
 */

require_once __DIR__ . '/../models/Catalogo.php';

class CatalogoController
{
    private PDO $db;
    private Catalogo $modelo;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
        $this->modelo = new Catalogo($conexion);
    }

    public function index(): void
    {
        requierePermiso('PARAMETRIZACION', 'puede_ver');

        $tab = $_GET['tab'] ?? 'programas';

        $programas = $this->modelo->listarProgramas();
        $fichas    = $this->modelo->listarFichas();
        $empresas  = $this->modelo->listarEmpresas();
        $tipos     = $this->modelo->listarTiposProducto();
        $productos = $this->modelo->listarProductos();

        $controladorSlug = 'catalogos';
        require_once __DIR__ . '/../views/catalogos/index.php';
    }

    public function guardarPrograma(): void
    {
        requierePermiso('PARAMETRIZACION', 'puede_crear');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && validarCSRF()) {
            $nombre = trim($_POST['nombre_programa'] ?? '');
            if (!empty($nombre)) {
                try {
                    $this->modelo->crearPrograma($nombre);
                    setFlash('success', 'Programa de formación registrado.');
                } catch (Throwable $e) {
                    setFlash('danger', 'Error al registrar programa (posible duplicado).');
                }
            }
        }
        redireccionar('/catalogos?tab=programas');
    }

    public function guardarFicha(): void
    {
        requierePermiso('PARAMETRIZACION', 'puede_crear');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && validarCSRF()) {
            $idProg = (int)($_POST['id_programa'] ?? 0);
            $numero = trim($_POST['numero_ficha'] ?? '');
            if ($idProg > 0 && !empty($numero)) {
                try {
                    $this->modelo->crearFicha($idProg, $numero);
                    setFlash('success', 'Ficha de formación registrada.');
                } catch (Throwable $e) {
                    setFlash('danger', 'Error al registrar ficha (posible duplicado).');
                }
            }
        }
        redireccionar('/catalogos?tab=programas');
    }

    public function guardarEmpresa(): void
    {
        requierePermiso('PARAMETRIZACION', 'puede_crear');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && validarCSRF()) {
            $datos = [
                'nombre_empresa' => trim($_POST['nombre_empresa'] ?? ''),
                'nit'            => trim($_POST['nit'] ?? ''),
                'municipio'      => trim($_POST['municipio'] ?? ''),
                'direccion'      => trim($_POST['direccion'] ?? ''),
                'es_interno_cefa'=> !empty($_POST['es_interno_cefa']) ? 1 : 0,
            ];

            if (!empty($datos['nombre_empresa']) && !empty($datos['nit']) && !empty($datos['municipio'])) {
                if ($this->modelo->existeNit($datos['nit'])) {
                    setFlash('danger', 'El NIT ingresado ya se encuentra registrado.');
                } else {
                    $this->modelo->crearEmpresa($datos);
                    setFlash('success', 'Cliente / Empresa registrada exitosamente.');
                }
            }
        }
        redireccionar('/catalogos?tab=empresas');
    }

    public function guardarProducto(): void
    {
        requierePermiso('PARAMETRIZACION', 'puede_crear');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && validarCSRF()) {
            $idTipo = (int)($_POST['id_tipo_producto'] ?? 0);
            $nombre = trim($_POST['nombre_producto'] ?? '');
            if ($idTipo > 0 && !empty($nombre)) {
                try {
                    $this->modelo->crearProducto($idTipo, $nombre);
                    setFlash('success', 'Producto alimenticio registrado.');
                } catch (Throwable $e) {
                    setFlash('danger', 'Error al registrar producto (posible duplicado).');
                }
            }
        }
        redireccionar('/catalogos?tab=productos');
    }
}
