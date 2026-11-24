<?php
/*
 * Pestañas de Navegación: Configuración Documental (SENA CEFA)
 */
$activoTabConfig = $activoTabConfig ?? 'catalogos';
?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-cefa-light text-success px-2 py-1 fs-7">
            <i class="bi bi-file-earmark-ruled"></i> Configuración Documental
        </span>
        <span class="text-muted small">Parámetros maestros y normativos para emisión de actas e informes</span>
    </div>
    <div class="small">
        <a href="<?= BASE_URL ?>/dashboard-documental" class="text-decoration-none text-muted">
            <i class="bi bi-archive"></i> Ir al Repositorio Documental
        </a>
    </div>
</div>

<div class="cefa-nav-tabs mb-4">
    <a href="<?= BASE_URL ?>/catalogos" class="cefa-tab-link <?= $activoTabConfig === 'catalogos' ? 'active' : '' ?>">
        <i class="bi bi-collection"></i> Catálogos Maestros
    </a>
    <a href="<?= BASE_URL ?>/fuentes-toma" class="cefa-tab-link <?= $activoTabConfig === 'fuentes' ? 'active' : '' ?>">
        <i class="bi bi-geo-alt"></i> Fuentes & Puntos de Toma
    </a>
    <a href="<?= BASE_URL ?>/parametrizacion" class="cefa-tab-link <?= $activoTabConfig === 'parametrizacion' ? 'active' : '' ?>">
        <i class="bi bi-sliders"></i> Normas & Parámetros
    </a>
    <?php if (tienePermiso('SEGURIDAD')): ?>
    <a href="<?= BASE_URL ?>/usuarios" class="cefa-tab-link <?= $activoTabConfig === 'usuarios' ? 'active' : '' ?>">
        <i class="bi bi-shield-lock"></i> Seguridad (Usuarios & Roles)
    </a>
    <?php endif; ?>
</div>
