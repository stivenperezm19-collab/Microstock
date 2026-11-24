<?php
/*
 * ============================================================================
 * CONTROLADOR: UsuarioController (HU-17)
 * ============================================================================
 * Administración de cuentas de usuario, asignación de roles, verificación
 * de duplicados y rotación semestral (activación/desactivación sin perder historial).
 * ============================================================================
 */

require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Rol.php';

class UsuarioController
{
    private PDO $db;
    private Usuario $usuarioModelo;
    private Rol $rolModelo;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
        $this->usuarioModelo = new Usuario($conexion);
        $this->rolModelo = new Rol($conexion);
    }

    /**
     * Listado general de usuarios con filtros (HU-17).
     */
    public function index(): void
    {
        requierePermiso('SEGURIDAD', 'puede_ver');

        $filtros = [
            'buscar' => trim($_GET['buscar'] ?? ''),
            'rol'    => trim($_GET['rol'] ?? ''),
            'estado' => trim($_GET['estado'] ?? ''),
        ];

        $usuarios = $this->usuarioModelo->listarTodos($filtros);
        $roles    = $this->rolModelo->listarTodos();
        $controladorSlug = 'usuarios';

        require_once __DIR__ . '/../views/usuarios/index.php';
    }

    /**
     * Formulario y procesamiento de nuevo usuario (HU-17, Escenarios 1 y 2).
     */
    public function crear(): void
    {
        requierePermiso('SEGURIDAD', 'puede_crear');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF()) {
                setFlash('danger', 'Error de validación del formulario (CSRF).');
                redireccionar('/usuarios/crear');
            }

            $datos = [
                'id_rol'               => trim($_POST['id_rol'] ?? ''),
                'nombre_completo'      => trim($_POST['nombre_completo'] ?? ''),
                'documento_identidad'  => trim($_POST['documento_identidad'] ?? ''),
                'correo_electronico'   => trim($_POST['correo_electronico'] ?? ''),
                'contrasena'           => $_POST['contrasena'] ?? '',
                'titulo_cargo'         => trim($_POST['titulo_cargo'] ?? ''),
                'fecha_inicio_periodo' => trim($_POST['fecha_inicio_periodo'] ?? ''),
                'fecha_fin_periodo'    => trim($_POST['fecha_fin_periodo'] ?? ''),
            ];

            // Validar campos obligatorios
            if (empty($datos['id_rol']) || empty($datos['nombre_completo']) ||
                empty($datos['documento_identidad']) || empty($datos['correo_electronico']) ||
                empty($datos['contrasena'])) {
                guardarOld($datos);
                setFlash('danger', 'Todos los campos marcados con (*) son obligatorios.');
                redireccionar('/usuarios/crear');
            }

            // Validar formato de correo
            if (!filter_var($datos['correo_electronico'], FILTER_VALIDATE_EMAIL)) {
                guardarOld($datos);
                setFlash('danger', 'El formato del correo electrónico es inválido.');
                redireccionar('/usuarios/crear');
            }

            // Escenario 2: Validación de documento o correo duplicado
            $errorDuplicado = $this->usuarioModelo->existeDuplicado($datos['documento_identidad'], $datos['correo_electronico']);
            if ($errorDuplicado) {
                guardarOld($datos);
                setFlash('danger', $errorDuplicado);
                redireccionar('/usuarios/crear');
            }

            // Validar coherencia de fechas de periodo
            if (!empty($datos['fecha_fin_periodo']) && $datos['fecha_fin_periodo'] < $datos['fecha_inicio_periodo']) {
                guardarOld($datos);
                setFlash('danger', 'La fecha de fin de periodo no puede ser anterior a la fecha de inicio.');
                redireccionar('/usuarios/crear');
            }

            try {
                $this->usuarioModelo->crear($datos);
                limpiarOld();
                setFlash('success', 'Usuario creado exitosamente con sus permisos asignados.');
                redireccionar('/usuarios');
            } catch (Throwable $e) {
                guardarOld($datos);
                setFlash('danger', 'Error al crear el usuario: ' . $e->getMessage());
                redireccionar('/usuarios/crear');
            }
        }

        $roles = $this->rolModelo->listarTodos();
        $controladorSlug = 'usuarios';
        require_once __DIR__ . '/../views/usuarios/crear.php';
    }

    /**
     * Formulario y procesamiento de edición de usuario.
     */
    public function editar(int $idUsuario = 0): void
    {
        requierePermiso('SEGURIDAD', 'puede_editar');

        $usuario = $this->usuarioModelo->buscarPorId($idUsuario);
        if (!$usuario) {
            setFlash('danger', 'El usuario solicitado no existe.');
            redireccionar('/usuarios');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF()) {
                setFlash('danger', 'Error de validación del formulario (CSRF).');
                redireccionar("/usuarios/editar/{$idUsuario}");
            }

            $datos = [
                'id_rol'               => trim($_POST['id_rol'] ?? ''),
                'nombre_completo'      => trim($_POST['nombre_completo'] ?? ''),
                'documento_identidad'  => trim($_POST['documento_identidad'] ?? ''),
                'correo_electronico'   => trim($_POST['correo_electronico'] ?? ''),
                'contrasena'           => $_POST['contrasena'] ?? '', // Opcional en edición
                'titulo_cargo'         => trim($_POST['titulo_cargo'] ?? ''),
                'fecha_inicio_periodo' => trim($_POST['fecha_inicio_periodo'] ?? ''),
                'fecha_fin_periodo'    => trim($_POST['fecha_fin_periodo'] ?? ''),
            ];

            if (empty($datos['id_rol']) || empty($datos['nombre_completo']) ||
                empty($datos['documento_identidad']) || empty($datos['correo_electronico'])) {
                setFlash('danger', 'Todos los campos marcados con (*) son obligatorios.');
                redireccionar("/usuarios/editar/{$idUsuario}");
            }

            // Validar duplicados excluyendo el usuario actual
            $errorDuplicado = $this->usuarioModelo->existeDuplicado($datos['documento_identidad'], $datos['correo_electronico'], $idUsuario);
            if ($errorDuplicado) {
                setFlash('danger', $errorDuplicado);
                redireccionar("/usuarios/editar/{$idUsuario}");
            }

            // Validar coherencia de fechas
            if (!empty($datos['fecha_fin_periodo']) && $datos['fecha_fin_periodo'] < $datos['fecha_inicio_periodo']) {
                setFlash('danger', 'La fecha de fin de periodo no puede ser anterior a la fecha de inicio.');
                redireccionar("/usuarios/editar/{$idUsuario}");
            }

            try {
                $this->usuarioModelo->actualizar($idUsuario, $datos);
                setFlash('success', 'Usuario actualizado correctamente.');
                redireccionar('/usuarios');
            } catch (Throwable $e) {
                setFlash('danger', 'Error al actualizar el usuario: ' . $e->getMessage());
                redireccionar("/usuarios/editar/{$idUsuario}");
            }
        }

        $roles = $this->rolModelo->listarTodos();
        $controladorSlug = 'usuarios';
        require_once __DIR__ . '/../views/usuarios/editar.php';
    }

    /**
     * Inactiva o reactiva un usuario por rotación semestral (HU-17, Escenario 3).
     */
    public function cambiarEstado(int $idUsuario = 0): void
    {
        requierePermiso('SEGURIDAD', 'puede_editar');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarCSRF()) {
            setFlash('danger', 'Acción no permitida.');
            redireccionar('/usuarios');
        }

        // Evitar que el usuario en sesión se inactive a sí mismo
        if ($idUsuario === (int)$_SESSION['usuario_id']) {
            setFlash('warning', 'No puede desactivar su propia cuenta en sesión.');
            redireccionar('/usuarios');
        }

        $usuario = $this->usuarioModelo->buscarPorId($idUsuario);
        if (!$usuario) {
            setFlash('danger', 'El usuario especificado no existe.');
            redireccionar('/usuarios');
        }

        $nuevoEstado = empty($usuario['activo']);
        $this->usuarioModelo->cambiarEstado($idUsuario, $nuevoEstado);

        $accionTxt = $nuevoEstado ? 'reactivada' : 'inactivada por rotación semestral';
        setFlash('success', "La cuenta de {$usuario['nombre_completo']} ha sido {$accionTxt} manteniendo su historial intacto.");
        redireccionar('/usuarios');
    }
}
