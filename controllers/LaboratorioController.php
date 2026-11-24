<?php
/*
 * ============================================================================
 * CONTROLADOR: LaboratorioController (HU-21)
 * ============================================================================
 * CRUD de los ambientes de formación del Complejo de Ciencias Básicas.
 * ============================================================================
 */

require_once __DIR__ . '/../models/Laboratorio.php';
require_once __DIR__ . '/../models/Usuario.php';

class LaboratorioController
{
    private PDO $db;
    private Laboratorio $laboratorioModelo;
    private Usuario $usuarioModelo;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
        $this->laboratorioModelo = new Laboratorio($conexion);
        $this->usuarioModelo = new Usuario($conexion);
    }

    public function index(): void
    {
        requierePermiso('INVENTARIO', 'puede_ver');

        $laboratorios = $this->laboratorioModelo->listarTodos();
        $controladorSlug = 'laboratorios';
        require_once __DIR__ . '/../views/laboratorios/index.php';
    }

    public function crear(): void
    {
        requierePermiso('INVENTARIO', 'puede_crear');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF()) {
                setFlash('danger', 'Error de validación del formulario (CSRF).');
                redireccionar('/laboratorios/crear');
            }

            $datos = [
                'nombre_laboratorio'     => trim($_POST['nombre_laboratorio'] ?? ''),
                'descripcion_ambiente'   => trim($_POST['descripcion_ambiente'] ?? ''),
                'id_usuario_responsable' => trim($_POST['id_usuario_responsable'] ?? ''),
            ];

            if (empty($datos['nombre_laboratorio']) || empty($datos['id_usuario_responsable'])) {
                guardarOld($datos);
                setFlash('danger', 'El nombre del laboratorio y el usuario responsable son obligatorios.');
                redireccionar('/laboratorios/crear');
            }

            // Escenario 2: Nombre duplicado
            if ($this->laboratorioModelo->existeNombre($datos['nombre_laboratorio'])) {
                guardarOld($datos);
                setFlash('danger', 'Ya existe un laboratorio registrado con ese nombre.');
                redireccionar('/laboratorios/crear');
            }

            try {
                $this->laboratorioModelo->crear($datos);
                limpiarOld();
                setFlash('success', 'Laboratorio / ambiente de formación registrado exitosamente.');
                redireccionar('/laboratorios');
            } catch (Throwable $e) {
                guardarOld($datos);
                setFlash('danger', 'Error al registrar el laboratorio: ' . $e->getMessage());
                redireccionar('/laboratorios/crear');
            }
        }

        $usuarios = $this->usuarioModelo->listarTodos(['estado' => 1]);
        $controladorSlug = 'laboratorios';
        require_once __DIR__ . '/../views/laboratorios/crear.php';
    }

    public function editar(int $idLaboratorio = 0): void
    {
        requierePermiso('INVENTARIO', 'puede_editar');

        $laboratorio = $this->laboratorioModelo->buscarPorId($idLaboratorio);
        if (!$laboratorio) {
            setFlash('danger', 'El laboratorio solicitado no existe.');
            redireccionar('/laboratorios');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF()) {
                setFlash('danger', 'Error de validación del formulario (CSRF).');
                redireccionar("/laboratorios/editar/{$idLaboratorio}");
            }

            $datos = [
                'nombre_laboratorio'     => trim($_POST['nombre_laboratorio'] ?? ''),
                'descripcion_ambiente'   => trim($_POST['descripcion_ambiente'] ?? ''),
                'id_usuario_responsable' => trim($_POST['id_usuario_responsable'] ?? ''),
            ];

            if (empty($datos['nombre_laboratorio']) || empty($datos['id_usuario_responsable'])) {
                setFlash('danger', 'El nombre del laboratorio y el usuario responsable son obligatorios.');
                redireccionar("/laboratorios/editar/{$idLaboratorio}");
            }

            if ($this->laboratorioModelo->existeNombre($datos['nombre_laboratorio'], $idLaboratorio)) {
                setFlash('danger', 'Ya existe otro laboratorio registrado con ese nombre.');
                redireccionar("/laboratorios/editar/{$idLaboratorio}");
            }

            try {
                $this->laboratorioModelo->actualizar($idLaboratorio, $datos);
                setFlash('success', 'Laboratorio actualizado correctamente.');
                redireccionar('/laboratorios');
            } catch (Throwable $e) {
                setFlash('danger', 'Error al actualizar el laboratorio: ' . $e->getMessage());
                redireccionar("/laboratorios/editar/{$idLaboratorio}");
            }
        }

        $usuarios = $this->usuarioModelo->listarTodos(['estado' => 1]);
        $controladorSlug = 'laboratorios';
        require_once __DIR__ . '/../views/laboratorios/editar.php';
    }

    public function eliminar(int $idLaboratorio = 0): void
    {
        requierePermiso('INVENTARIO', 'puede_eliminar');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarCSRF()) {
            setFlash('danger', 'Operación no válida.');
            redireccionar('/laboratorios');
        }

        // Escenario 4: Protección contra eliminación con inventario asociado
        if ($this->laboratorioModelo->tieneElementosAsociados($idLaboratorio)) {
            setFlash('danger', 'No es posible eliminar el laboratorio porque tiene equipos o materiales de inventario vinculados.');
            redireccionar('/laboratorios');
        }

        $this->laboratorioModelo->desactivar($idLaboratorio);
        setFlash('success', 'Laboratorio desactivado correctamente.');
        redireccionar('/laboratorios');
    }
}
