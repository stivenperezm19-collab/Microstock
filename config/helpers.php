<?php
/*
 * ============================================================================
 * FUNCIONES AUXILIARES GLOBALES — MICROSTOC CEFA
 * ============================================================================
 * Helpers de sesión, CSRF, permisos, mensajes flash y redirecciones.
 * Se carga una sola vez desde public/index.php.
 * ============================================================================
 */

// Zona horaria institucional Colombia (SENA CEFA, Huila)
date_default_timezone_set('America/Bogota');

// ─── CSRF ────────────────────────────────────────────────────────────────────

/**
 * Genera un token CSRF y lo almacena en sesión.
 */
function generarTokenCSRF(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Devuelve un campo hidden HTML con el token CSRF listo para insertar en formularios.
 */
function campoCSRF(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(generarTokenCSRF()) . '">';
}

/**
 * Valida que el token enviado coincida con el de la sesión.
 */
function validarCSRF(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    if (empty($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        return false;
    }
    // Regenerar token tras validación exitosa
    unset($_SESSION['csrf_token']);
    return true;
}

// ─── SESIÓN Y AUTENTICACIÓN ─────────────────────────────────────────────────

/**
 * Verifica si el usuario tiene sesión activa.
 */
function estaAutenticado(): bool
{
    return isset($_SESSION['usuario_id']);
}

/**
 * Verifica si el usuario tiene permiso para un módulo y acción específicos.
 *
 * @param string $modulo  Módulo funcional (ej. 'SEGURIDAD', 'INVENTARIO').
 * @param string $accion  Campo de permiso (ej. 'puede_ver', 'puede_crear').
 */
function tienePermiso(string $modulo, string $accion = 'puede_ver'): bool
{
    if (!isset($_SESSION['permisos']) || !is_array($_SESSION['permisos'])) {
        return false;
    }
    foreach ($_SESSION['permisos'] as $permiso) {
        if ($permiso['modulo_funcional'] === $modulo) {
            return !empty($permiso[$accion]);
        }
    }
    return false;
}

/**
 * Verifica si el usuario actual en sesión tiene un rol específico.
 *
 * @param string $nombreRol Nombre del rol (ej. 'Auditor Externo', 'Administrador').
 */
function esRol(string $nombreRol): bool
{
    return isset($_SESSION['nombre_rol']) && $_SESSION['nombre_rol'] === $nombreRol;
}

/**
 * Exige autenticación; redirige al login si no hay sesión.
 */
function requiereAutenticacion(): void
{
    if (!estaAutenticado()) {
        redireccionar('/auth/login');
    }
}

/**
 * Exige un permiso específico; muestra 403 si no lo tiene.
 */
function requierePermiso(string $modulo, string $accion = 'puede_ver'): void
{
    if (!tienePermiso($modulo, $accion)) {
        http_response_code(403);
        require_once __DIR__ . '/../views/errors/403.php';
        exit;
    }
}

// ─── MENSAJES FLASH ─────────────────────────────────────────────────────────

/**
 * Almacena un mensaje flash en sesión para mostrarlo tras una redirección.
 *
 * @param string $tipo    Tipo Bootstrap: 'success', 'danger', 'warning', 'info'.
 * @param string $mensaje Texto del mensaje.
 */
function setFlash(string $tipo, string $mensaje): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

/**
 * Recupera y elimina el mensaje flash de la sesión.
 */
function getFlash(): ?array
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// ─── REDIRECCIONES Y RECURSOS ESTÁTICOS ──────────────────────────────────────

/**
 * Redirige a una ruta interna del sistema.
 */
function redireccionar(string $ruta): void
{
    header('Location: ' . BASE_URL . $ruta);
    exit;
}

/**
 * Genera la URL para un recurso estático (CSS, JS, imágenes).
 * Compatible con servidores locales (Laragon, XAMPP) y entornos de producción.
 *
 * @param string $ruta Ruta relativa del recurso (ej. 'css/styles.css')
 */
function asset(string $ruta): string
{
    return BASE_URL . '/' . ltrim($ruta, '/');
}

// ─── SANITIZACIÓN ───────────────────────────────────────────────────────────

/**
 * Escapa una cadena para salida segura en HTML (prevención XSS).
 */
function esc(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

/**
 * Obtiene un valor anterior de un formulario (para repoblar tras error).
 */
function old(string $campo, string $default = ''): string
{
    return esc($_SESSION['old'][$campo] ?? $default);
}

/**
 * Guarda los datos del formulario en sesión para repoblar tras error.
 */
function guardarOld(array $datos): void
{
    $_SESSION['old'] = $datos;
}

/**
 * Limpia los datos old de la sesión.
 */
function limpiarOld(): void
{
    unset($_SESSION['old']);
}
