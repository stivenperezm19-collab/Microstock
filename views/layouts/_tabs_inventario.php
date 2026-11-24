<?php
/*
 * Pestañas de Navegación del Hub de Activos & Equipos (SENA CEFA)
 */
$activoTab = $activoTab ?? 'inventario';
?>
<div class="cefa-nav-tabs">
    <a href="<?= BASE_URL ?>/inventario" class="cefa-tab-link <?= $activoTab === 'inventario' ? 'active' : '' ?>">
        <i class="bi bi-boxes"></i> Equipos & Stock
    </a>
    <a href="<?= BASE_URL ?>/prestamos" class="cefa-tab-link <?= $activoTab === 'prestamos' ? 'active' : '' ?>">
        <i class="bi bi-arrow-left-right"></i> Préstamos & Devoluciones
    </a>
    <a href="<?= BASE_URL ?>/mantenimientos" class="cefa-tab-link <?= $activoTab === 'mantenimientos' ? 'active' : '' ?>">
        <i class="bi bi-tools"></i> Mantenimientos & Calibración
    </a>
    <a href="<?= BASE_URL ?>/trazabilidad" class="cefa-tab-link <?= $activoTab === 'trazabilidad' ? 'active' : '' ?>">
        <i class="bi bi-clock-history"></i> Trazabilidad Legal
    </a>
</div>
