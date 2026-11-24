<?php
/*
 * ============================================================================
 * VISTA: INICIO DE SESIÓN / PORTAL INDEX — MICROSTOC CEFA
 * ============================================================================
 * Réplica exacta 1:1 del diseño institucional aprobado.
 * Split-screen: Hero corporativo SENA (izq.) + Tarjeta flotante de acceso (der.)
 * ============================================================================
 */
$tituloPagina = 'Iniciar Sesión';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($tituloPagina) ?> — MicroStoc CEFA</title>
    <link rel="icon" type="image/png" href="<?= asset('images/logo_microbiologia.png') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= asset('css/styles.css') ?>?v=<?= time() ?>">
</head>
<body class="login-page-body">

<div class="login-page-wrapper">
    <!-- CONTENIDO CENTRAL: HERO IZQUIERDA + TARJETA FLOTANTE DERECHA -->
    <main class="login-content-area">
        <div class="container-fluid px-3 px-md-5">
            <div class="row align-items-center justify-content-between g-4">
                
                <!-- COLUMNA IZQUIERDA: HERO Y PRESENTACIÓN DEL SISTEMA -->
                <div class="col-lg-7 col-xl-7 login-hero-col">
                    <div class="login-hero-container ps-xl-4">
                        
                        <!-- Marca Oficial MicroStoc CEFA -->
                        <div class="login-brand-badge">
                            <img src="<?= asset('images/logo_microbiologia.png') ?>?v=<?= time() ?>" alt="MicroStoc" class="login-brand-icon">
                            <div class="login-brand-titles">
                                <div class="login-brand-name">Micro<span>Stoc</span></div>
                                <div class="login-brand-sub">CEFA</div>
                            </div>
                        </div>

                        <!-- Título Principal y Subtítulo -->
                        <div class="mb-4">
                            <h1 class="login-hero-headline">
                                Sistema Integral de<br>
                                <span class="text-accent">Gestión de Laboratorio</span>
                            </h1>
                            <p class="login-hero-lead">
                                Control, análisis y trazabilidad en un solo lugar.
                            </p>
                        </div>

                        <!-- 4 Pilares de Funcionalidad -->
                        <div class="login-pillars-row">
                            <div class="pillar-item">
                                <div class="pillar-icon"><i class="bi bi-box"></i></div>
                                <div class="pillar-label">Inventario<br>y Equipos</div>
                            </div>
                            <div class="pillar-divider"></div>
                            <div class="pillar-item">
                                <div class="pillar-icon"><i class="bi bi-droplet"></i></div>
                                <div class="pillar-label">Análisis<br>de Agua</div>
                            </div>
                            <div class="pillar-divider"></div>
                            <div class="pillar-item">
                                <div class="pillar-icon"><i class="bi bi-apple"></i></div>
                                <div class="pillar-label">Análisis de<br>Alimentos</div>
                            </div>
                            <div class="pillar-divider"></div>
                            <div class="pillar-item">
                                <div class="pillar-icon"><i class="bi bi-folder2"></i></div>
                                <div class="pillar-label">Gestión<br>Documental</div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- COLUMNA DERECHA: TARJETA FLOTANTE DE INICIO DE SESIÓN -->
                <div class="col-lg-5 col-xl-5 d-flex justify-content-center justify-content-lg-end login-card-col">
                    <div class="login-card-floating pe-xl-2">
                        
                        <!-- Icono y Bienvenida de la Tarjeta -->
                        <div class="text-center mb-3">
                            <img src="<?= asset('images/logo_microbiologia.png') ?>?v=<?= time() ?>" alt="MicroStoc" class="login-card-top-symbol">
                            <h2 class="login-card-title">Bienvenido a <span class="text-sena">MicroStoc</span></h2>
                            <p class="login-card-sub">Inicia sesión para continuar</p>
                        </div>

                        <!-- Mensajes Flash de Alerta -->
                        <?php $flash = getFlash(); ?>
                        <?php if ($flash): ?>
                        <div class="alert alert-<?= esc($flash['tipo']) ?> py-2 px-3 small rounded-3 mb-3 border-0 d-flex align-items-center gap-2" role="alert">
                            <i class="bi bi-<?= $flash['tipo'] === 'danger' ? 'exclamation-circle-fill' : 'info-circle-fill' ?>"></i>
                            <span><?= esc($flash['mensaje']) ?></span>
                        </div>
                        <?php endif; ?>

                        <!-- Formulario de Acceso -->
                        <form method="POST" action="<?= BASE_URL ?>/auth/login" id="formLogin" novalidate>
                            <?= campoCSRF() ?>

                            <!-- Campo Correo Institucional o Documento -->
                            <div class="mb-3">
                                <div class="login-field-wrap">
                                    <span class="login-field-icon"><i class="bi bi-person"></i></span>
                                    <input type="text"
                                           class="form-control login-field-input"
                                           id="identificador"
                                           name="identificador"
                                           value="<?= old('identificador') ?>"
                                           placeholder="Correo institucional"
                                           required
                                           autofocus>
                                </div>
                                <div class="invalid-feedback ps-2">Ingrese su correo institucional o documento de identidad.</div>
                            </div>

                            <!-- Campo Contraseña -->
                            <div class="mb-3">
                                <div class="login-field-wrap">
                                    <span class="login-field-icon"><i class="bi bi-lock"></i></span>
                                    <input type="password"
                                           class="form-control login-field-input"
                                           id="contrasena"
                                           name="contrasena"
                                           placeholder="Contraseña"
                                           required>
                                    <button class="login-toggle-eye" type="button" id="togglePassword" tabindex="-1" aria-label="Mostrar contraseña">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback ps-2">Ingrese su contraseña.</div>
                            </div>

                            <!-- Opciones: Recordar sesión y Olvidaste tu contraseña -->
                            <div class="login-options-row">
                                <div class="login-checkbox-wrap">
                                    <input class="login-checkbox" type="checkbox" name="recordar" id="recordar" checked>
                                    <label class="login-checkbox-label" for="recordar">Recordar sesión</label>
                                </div>
                                <a href="#modalOlvido" data-bs-toggle="modal" class="login-forgot-link">¿Olvidaste tu contraseña?</a>
                            </div>

                            <!-- Botón Iniciar Sesión -->
                            <button type="submit" class="btn btn-login-cta w-100 mb-3">
                                <i class="bi bi-box-arrow-in-right"></i> Iniciar sesión
                            </button>

                            <!-- Divisor SENA -->
                            <div class="login-sena-divider">
                                <span>SENA</span>
                            </div>

                            <!-- Credenciales Rápidas para Evaluación -->
                            <div class="text-center mt-2">
                                <button type="button" class="btn btn-link btn-sm text-muted text-decoration-none py-0" data-bs-toggle="collapse" data-bs-target="#credencialesDemo" aria-expanded="false">
                                    <small class="text-secondary"><i class="bi bi-shield-lock me-1"></i> Credenciales de prueba</small>
                                </button>
                                <div class="collapse mt-2 text-start" id="credencialesDemo">
                                    <div class="p-2 px-3 bg-light rounded-3 border small">
                                        <div class="mb-1"><strong>Admin:</strong> <code>admin@sena.edu.co</code> (o doc: <code>1000000001</code>)</div>
                                        <div><strong>Contraseña:</strong> <code>Admin123*</code></div>
                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- BARRA INFERIOR OSCURA OFICIAL SENA -->
    <footer class="login-bottom-bar">
        <div class="login-bottom-left">
            <div class="login-sena-symbol-mini">
                <img src="<?= asset('images/logo_sena_white.svg') ?>" alt="SENA" width="28" height="28">
            </div>
            <div class="login-bottom-text">
                SENA — Centro de Formación Agroindustrial La Angostura &nbsp;|&nbsp; Campoalegre, Huila
            </div>
        </div>
        <div class="login-bottom-right">
            <i class="bi bi-shield-check"></i>
            <span>Sistema seguro</span>
        </div>
    </footer>
</div>

<!-- Modal Recuperar Contraseña -->
<div class="modal fade" id="modalOlvido" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                    <i class="bi bi-key-fill text-success"></i> Recuperación de Acceso
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted small mb-3">
                    Por políticas de seguridad y control de calidad ISO 17025 del Complejo CEFA, el restablecimiento de contraseñas de analistas e instructores se realiza a través de la administración.
                </p>
                <div class="border rounded-3 p-3 bg-light mb-3">
                    <div class="small text-muted mb-1"><i class="bi bi-person me-1"></i> <strong>Instructora Líder / Administradora:</strong> María Goretti Ramírez</div>
                    <div class="small text-muted mb-1"><i class="bi bi-envelope me-1"></i> <strong>Correo:</strong> admin@sena.edu.co</div>
                    <div class="small text-muted"><i class="bi bi-geo-alt me-1"></i> <strong>Ubicación:</strong> Complejo Agroindustrial La Angostura (Campoalegre, Huila)</div>
                </div>
                <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Entendido</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Validación de campos vacíos en cliente (HU-01 Escenario 3)
document.getElementById('formLogin').addEventListener('submit', function(e) {
    this.classList.add('was-validated');
    if (!this.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
    }
});

// Toggle para mostrar/ocultar contraseña
document.getElementById('togglePassword').addEventListener('click', function() {
    const input = document.getElementById('contrasena');
    const icon = this.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
});
</script>
</body>
</html>