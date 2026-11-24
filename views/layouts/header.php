<?php
/*
 * ============================================================================
 * LAYOUT: ENCABEZADO Y SIDEBAR INSTITUCIONAL — MICROSTOCK CEFA
 * ============================================================================
 * Menú lateral compacto y elegante: sin listas interminables ni desplazamientos.
 * Estilo visual oficial SENA (Blanco / Verde #39A900) con submenús colapsables.
 * ============================================================================
 */
$tituloPagina = $tituloPagina ?? 'Panel de Control';
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($tituloPagina) ?> — MicroStock CEFA</title>
    <link rel="icon" type="image/png" href="<?= asset('images/logo_microbiologia.png') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= asset('css/styles.css') ?>?v=<?= time() ?>">
</head>
<body>

<?php if (estaAutenticado()): ?>
<div class="app-wrapper">

    <!-- SIDEBAR LATERAL COMPACTO (BLANCO / VERDE SENA) -->
    <aside class="app-sidebar" id="appSidebar">
        <!-- Encabezado de Marca SENA MicroStock CEFA -->
        <div class="app-sidebar-brand">
            <a href="<?= BASE_URL ?>/dashboard" class="d-block text-decoration-none text-center">
                <img src="<?= asset('images/logo_microbiologia.png') ?>?v=<?= time() ?>" alt="MicroStock CEFA" class="sidebar-brand-img mb-1">
                <div class="sidebar-brand-title">MicroStock</div>
                <div class="sidebar-brand-sub">CEFA</div>
            </a>
            <button class="btn-sidebar-close d-lg-none" id="sidebarCloseBtn" type="button" aria-label="Cerrar menú">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <!-- Menú de Navegación Compacto sin Largueros -->
        <nav class="app-sidebar-nav">
            <ul class="nav flex-column mb-1">
                <!-- 1. Panel de Control -->
                <li class="nav-item">
                    <a class="nav-link <?= ($controladorSlug ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= BASE_URL ?>/dashboard">
                        <span class="sidebar-icon-box"><i class="bi bi-house-door-fill"></i></span>
                        <span>Panel de Control</span>
                    </a>
                </li>

                <?php if (tienePermiso('INVENTARIO') || tienePermiso('PRESTAMOS') || tienePermiso('MANTENIMIENTOS')): ?>
                <!-- 2. Inventario & Equipos (Con submenú colapsable) -->
                <?php $inInvGroup = in_array($controladorSlug ?? '', ['inventario', 'prestamos', 'mantenimientos', 'trazabilidad']) && ($accionSlug ?? '') !== 'escanear'; ?>
                <li class="nav-item">
                    <a class="nav-link nav-collapse-trigger d-flex align-items-center justify-content-between <?= $inInvGroup ? 'active' : '' ?>" 
                       data-bs-toggle="collapse" href="#subInventario" role="button" aria-expanded="<?= $inInvGroup ? 'true' : 'false' ?>">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-box"></i>
                            <span>Inventario & Equipos</span>
                        </div>
                        <i class="bi bi-chevron-down nav-chevron"></i>
                    </a>
                    <div class="collapse <?= $inInvGroup ? 'show' : '' ?>" id="subInventario">
                        <ul class="nav flex-column nav-sublist">
                            <?php if (tienePermiso('INVENTARIO')): ?>
                            <li><a class="nav-sublink <?= ($controladorSlug ?? '') === 'inventario' && empty($accionSlug) ? 'active' : '' ?>" href="<?= BASE_URL ?>/inventario">Equipos & Stock</a></li>
                            <?php endif; ?>
                            <?php if (tienePermiso('PRESTAMOS')): ?>
                            <li><a class="nav-sublink <?= ($controladorSlug ?? '') === 'prestamos' ? 'active' : '' ?>" href="<?= BASE_URL ?>/prestamos">Préstamos</a></li>
                            <?php endif; ?>
                            <?php if (tienePermiso('MANTENIMIENTOS')): ?>
                            <li><a class="nav-sublink <?= ($controladorSlug ?? '') === 'mantenimientos' ? 'active' : '' ?>" href="<?= BASE_URL ?>/mantenimientos">Mantenimientos</a></li>
                            <?php endif; ?>
                            <?php if (tienePermiso('INVENTARIO')): ?>
                            <li><a class="nav-sublink <?= ($controladorSlug ?? '') === 'trazabilidad' ? 'active' : '' ?>" href="<?= BASE_URL ?>/trazabilidad">Trazabilidad</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </li>
                <?php endif; ?>

                <?php if (tienePermiso('DASHBOARD_DOCUMENTAL') || tienePermiso('REPORTES_AGUA') || tienePermiso('CADENA_CUSTODIA') || tienePermiso('SOLICITUDES_EDICION')): ?>
                <!-- 3. Reportes (Con submenú colapsable) -->
                <?php $inRepGroup = in_array($controladorSlug ?? '', ['dashboard-documental', 'reportes-agua', 'cadena-custodia', 'solicitudes-edicion']); ?>
                <li class="nav-item">
                    <a class="nav-link nav-collapse-trigger d-flex align-items-center justify-content-between <?= $inRepGroup ? 'active' : '' ?>" 
                       data-bs-toggle="collapse" href="#subReportes" role="button" aria-expanded="<?= $inRepGroup ? 'true' : 'false' ?>">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-bar-chart-line"></i>
                            <span>Reportes</span>
                        </div>
                        <i class="bi bi-chevron-down nav-chevron"></i>
                    </a>
                    <div class="collapse <?= $inRepGroup ? 'show' : '' ?>" id="subReportes">
                        <ul class="nav flex-column nav-sublist">
                            <?php if (tienePermiso('DASHBOARD_DOCUMENTAL')): ?>
                            <li><a class="nav-sublink <?= ($controladorSlug ?? '') === 'dashboard-documental' ? 'active' : '' ?>" href="<?= BASE_URL ?>/dashboard-documental">Repositorio General</a></li>
                            <?php endif; ?>
                            <?php if (tienePermiso('REPORTES_AGUA')): ?>
                            <li><a class="nav-sublink <?= ($controladorSlug ?? '') === 'reportes-agua' ? 'active' : '' ?>" href="<?= BASE_URL ?>/reportes-agua">Aguas (LCB-AP)</a></li>
                            <?php endif; ?>
                            <?php if (tienePermiso('CADENA_CUSTODIA')): ?>
                            <li><a class="nav-sublink <?= ($controladorSlug ?? '') === 'cadena-custodia' ? 'active' : '' ?>" href="<?= BASE_URL ?>/cadena-custodia">Cadena de Custodia</a></li>
                            <?php endif; ?>
                            <?php if (tienePermiso('SOLICITUDES_EDICION')): ?>
                            <li><a class="nav-sublink <?= ($controladorSlug ?? '') === 'solicitudes-edicion' ? 'active' : '' ?>" href="<?= BASE_URL ?>/solicitudes-edicion">Solicitudes Edición</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </li>
                <?php endif; ?>

                <?php if (tienePermiso('INVENTARIO')): ?>
                <!-- 4. Laboratorios -->
                <li class="nav-item">
                    <a class="nav-link <?= ($controladorSlug ?? '') === 'laboratorios' ? 'active' : '' ?>" href="<?= BASE_URL ?>/laboratorios">
                        <i class="bi bi-building"></i>
                        <span>Laboratorios</span>
                    </a>
                </li>

                <!-- 5. Escanear QR -->
                <li class="nav-item">
                    <a class="nav-link <?= ($controladorSlug ?? '') === 'inventario' && ($accionSlug ?? '') === 'escanear' ? 'active' : '' ?>" href="<?= BASE_URL ?>/inventario/escanear">
                        <i class="bi bi-qr-code-scan"></i>
                        <span>Escanear QR</span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if (tienePermiso('ALIMENTOS')): ?>
                <!-- 6. Alimentos -->
                <li class="nav-item">
                    <a class="nav-link <?= ($controladorSlug ?? '') === 'alimentos' ? 'active' : '' ?>" href="<?= BASE_URL ?>/alimentos">
                        <i class="bi bi-egg-fried"></i>
                        <span>Alimentos</span>
                    </a>
                </li>
                <?php endif; ?>
            </ul>

            <!-- Separador visual fino -->
            <div class="sidebar-divider my-2"></div>

            <!-- Opciones Inferiores: Configuración y Ayuda -->
            <ul class="nav flex-column mb-2">
                <?php if (tienePermiso('PARAMETRIZACION')): ?>
                <!-- Configuración Documental (Catálogos, Fuentes y Normas) -->
                <?php $inConfDocGroup = in_array($controladorSlug ?? '', ['catalogos', 'parametrizacion', 'fuentes-toma']); ?>
                <li class="nav-item">
                    <a class="nav-link nav-collapse-trigger d-flex align-items-center justify-content-between <?= $inConfDocGroup ? 'active' : '' ?>" 
                       data-bs-toggle="collapse" href="#subConfigDoc" role="button" aria-expanded="<?= $inConfDocGroup ? 'true' : 'false' ?>">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-file-earmark-ruled"></i>
                            <span>Configuración Documental</span>
                        </div>
                        <i class="bi bi-chevron-down nav-chevron"></i>
                    </a>
                    <div class="collapse <?= $inConfDocGroup ? 'show' : '' ?>" id="subConfigDoc">
                        <ul class="nav flex-column nav-sublist">
                            <li><a class="nav-sublink <?= ($controladorSlug ?? '') === 'catalogos' ? 'active' : '' ?>" href="<?= BASE_URL ?>/catalogos">Catálogos</a></li>
                            <li><a class="nav-sublink <?= ($controladorSlug ?? '') === 'fuentes-toma' ? 'active' : '' ?>" href="<?= BASE_URL ?>/fuentes-toma">Fuentes de Toma</a></li>
                            <li><a class="nav-sublink <?= ($controladorSlug ?? '') === 'parametrizacion' ? 'active' : '' ?>" href="<?= BASE_URL ?>/parametrizacion">Normas & Parámetros</a></li>
                        </ul>
                    </div>
                </li>
                <?php endif; ?>

                <?php if (tienePermiso('SEGURIDAD')): ?>
                <!-- Seguridad y Usuarios -->
                <li class="nav-item">
                    <a class="nav-link <?= ($controladorSlug ?? '') === 'usuarios' ? 'active' : '' ?>" href="<?= BASE_URL ?>/usuarios">
                        <i class="bi bi-shield-lock"></i>
                        <span>Usuarios & Roles</span>
                    </a>
                </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link" href="#modalAyuda" data-bs-toggle="modal">
                        <i class="bi bi-question-circle"></i>
                        <span>Ayuda</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Ondas Curvas Vectoriales Oficiales SENA CEFA (SVG Puro Sin Foto/Imagen) -->
        <div class="sidebar-wave-container" aria-hidden="true">
            <svg viewBox="0 0 260 160" fill="none" xmlns="http://www.w3.org/2000/svg" class="sidebar-wave-svg" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="sbWaveGrad1" x1="0%" y1="100%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#E8F5E3" stop-opacity="0.85"/>
                        <stop offset="100%" stop-color="#C8E6C9" stop-opacity="0.7"/>
                    </linearGradient>
                    <linearGradient id="sbWaveGrad2" x1="0%" y1="100%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#C8E6C9" stop-opacity="0.75"/>
                        <stop offset="100%" stop-color="#A5D6A7" stop-opacity="0.8"/>
                    </linearGradient>
                    <linearGradient id="sbWaveGrad3" x1="0%" y1="100%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#A5D6A7" stop-opacity="0.7"/>
                        <stop offset="100%" stop-color="#66BB6A" stop-opacity="0.85"/>
                    </linearGradient>
                    <linearGradient id="sbWaveGrad4" x1="0%" y1="100%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#66BB6A" stop-opacity="0.8"/>
                        <stop offset="100%" stop-color="#39A900" stop-opacity="0.95"/>
                    </linearGradient>
                </defs>
                <!-- Capa 1: Curva de fondo suave -->
                <path d="M 0 160 L 0 120 C 50 95, 125 112, 175 68 C 215 35, 240 18, 260 8 L 260 160 Z" fill="url(#sbWaveGrad1)"/>
                <!-- Capa 2: Curva intermedia -->
                <path d="M 0 160 L 0 142 C 60 128, 115 132, 160 102 C 205 72, 235 50, 260 38 L 260 160 Z" fill="url(#sbWaveGrad2)"/>
                <!-- Capa 3: Curva verde acento -->
                <path d="M 0 160 L 35 160 C 80 160, 135 145, 178 122 C 218 98, 242 82, 260 74 L 260 160 Z" fill="url(#sbWaveGrad3)"/>
                <!-- Capa 4: Vértice verde corporativo SENA -->
                <path d="M 95 160 C 140 160, 185 146, 218 128 C 238 116, 252 106, 260 98 L 260 160 Z" fill="url(#sbWaveGrad4)"/>
            </svg>
        </div>
    </aside>

    <!-- Overlay para dispositivos móviles -->
    <div class="sidebar-backdrop d-lg-none" id="sidebarBackdrop"></div>

    <!-- CONTENEDOR PRINCIPAL DERECHO -->
    <div class="app-main-wrapper">

        <!-- Barra Superior (Topbar) Limpia (Exacta a la Maqueta) -->
        <header class="app-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn-topbar-toggle d-lg-none" id="sidebarOpenBtn" type="button" aria-label="Abrir menú">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="topbar-title">
                    <?= esc($tituloPagina) ?>
                </h1>
            </div>

            <div class="d-flex align-items-center">
                <!-- Fecha del Sistema -->
                <div class="topbar-date d-none d-sm-inline-flex me-2">
                    <i class="bi bi-calendar3"></i>
                    <span><?= date('d/m/Y') ?></span>
                </div>

                <div class="topbar-divider d-none d-sm-block"></div>

                <!-- Dropdown de Usuario con Avatar Circular Verde -->
                <div class="dropdown ms-1">
                    <button class="btn-topbar-user dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="topbar-user-avatar">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <span class="topbar-user-name d-none d-md-inline">
                            <?= esc($_SESSION['nombre_completo'] ?? 'Usuario') ?>
                        </span>
                        <i class="bi bi-chevron-down text-muted fs-8"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                        <li class="dropdown-header py-2">
                            <div class="fw-bold text-dark"><?= esc($_SESSION['nombre_completo'] ?? '') ?></div>
                            <small class="text-muted d-block"><?= esc($_SESSION['correo'] ?? '') ?></small>
                            <span class="badge bg-cefa-light text-success mt-1"><?= esc($_SESSION['nombre_rol'] ?? '') ?></span>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <?php if (tienePermiso('SEGURIDAD')): ?>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2" href="<?= BASE_URL ?>/usuarios">
                                <i class="bi bi-people text-muted"></i> Usuarios & Roles
                            </a>
                        </li>
                        <?php endif; ?>
                        <li>
                            <a class="dropdown-item text-danger d-flex align-items-center gap-2" href="<?= BASE_URL ?>/auth/logout">
                                <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Área de Contenido de Vistas -->
        <main class="app-main-content">

            <?php if ($flash): ?>
            <div class="alert alert-<?= esc($flash['tipo']) ?> alert-dismissible fade show shadow-sm border-0 mb-3" role="alert">
                <i class="bi bi-<?= $flash['tipo'] === 'success' ? 'check-circle-fill' : ($flash['tipo'] === 'danger' ? 'exclamation-triangle-fill' : 'info-circle-fill') ?> me-2"></i>
                <?= esc($flash['mensaje']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

<?php endif; ?>
