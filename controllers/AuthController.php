<?php
/*
 * ============================================================================
 * CONTROLADOR: AuthController (HU-01)
 * ============================================================================
 * Gestión de autenticación, verificación de credenciales, rotación semestral,
 * carga de matriz RBAC en sesión y cierre seguro.
 * ============================================================================
 */

require_once __DIR__ . '/../models/Usuario.php';

class AuthController
{
    private PDO $db;
    private Usuario $usuarioModelo;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
        $this->usuarioModelo = new Usuario($conexion);
    }

    /**
     * Muestra el formulario o procesa el inicio de sesión.
     * Escenarios de HU-01:
     * 1. Acceso válido y segregación por rol.
     * 2. Credenciales incorrectas (mensaje genérico).
     * 3. Campos vacíos (validación cliente y servidor).
     * 4. Cuenta inactiva por rotación semestral.
     */
    public function login(): void
    {
        // Si ya está autenticado, redirigir al dashboard
        if (estaAutenticado()) {
            redireccionar('/dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF()) {
                setFlash('danger', 'Error de validación del formulario (CSRF). Intente nuevamente.');
                redireccionar('/auth/login');
            }

            $identificador = trim($_POST['identificador'] ?? '');
            $contrasena    = $_POST['contrasena'] ?? '';

            // Escenario 3: Campos obligatorios vacíos
            if (empty($identificador) || empty($contrasena)) {
                guardarOld(['identificador' => $identificador]);
                setFlash('danger', 'Por favor diligencie todos los campos requeridos.');
                redireccionar('/auth/login');
            }

            $usuario = $this->usuarioModelo->buscarPorIdentificador($identificador);

            // Escenario 2: Credenciales incorrectas
            if (!$usuario || !$this->usuarioModelo->verificarContrasena($contrasena, $usuario['contrasena_hash'], (int)$usuario['id_usuario'])) {
                guardarOld(['identificador' => $identificador]);
                setFlash('danger', 'Credenciales incorrectas. Verifique sus datos.');
                redireccionar('/auth/login');
            }

            // Escenario 4: Cuenta inactiva por rotación semestral
            if (empty($usuario['activo'])) {
                setFlash('warning', 'Su cuenta está inactiva debido al cierre de periodo o rotación. Comuníquese con la Instructora Líder / Administradora.');
                redireccionar('/auth/login');
            }

            // Verificar si el periodo de vigencia expiró
            if (!empty($usuario['fecha_fin_periodo']) && $usuario['fecha_fin_periodo'] < date('Y-m-d')) {
                // Desactivar automáticamente si expiró
                $this->usuarioModelo->cambiarEstado((int)$usuario['id_usuario'], false);
                setFlash('warning', 'Su periodo de acceso ha expirado. Comuníquese con la Instructora Líder / Administradora.');
                redireccionar('/auth/login');
            }

            // Escenario 1: Acceso válido — cargar sesión y permisos RBAC
            session_regenerate_id(true);

            $_SESSION['usuario_id']       = (int)$usuario['id_usuario'];
            $_SESSION['id_rol']           = (int)$usuario['id_rol'];
            $_SESSION['nombre_rol']       = $usuario['nombre_rol'];
            $_SESSION['nombre_completo']  = $usuario['nombre_completo'];
            $_SESSION['documento']        = $usuario['documento_identidad'];
            $_SESSION['correo']           = $usuario['correo_electronico'];
            $_SESSION['cargo']            = $usuario['titulo_cargo'];
            $_SESSION['permisos']         = $this->usuarioModelo->obtenerPermisosRol((int)$usuario['id_rol']);

            limpiarOld();
            setFlash('success', 'Bienvenido(a), ' . $usuario['nombre_completo'] . ' (' . $usuario['nombre_rol'] . ')');
            redireccionar('/dashboard');
        }

        require_once __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Cierra la sesión activa de forma segura y redirige al login.
     */
    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy();
        session_start();
        setFlash('info', 'Sesión cerrada correctamente.');
        redireccionar('/auth/login');
    }
}
