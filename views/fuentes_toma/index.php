<?php $tituloPagina = 'Fuentes de Captación'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php $activoTabConfig = 'fuentes'; require __DIR__ . '/../layouts/_tabs_configuracion.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-cefa-primary mb-0">
            <i class="bi bi-droplet"></i> Fuentes de Captación y Puntos de Toma
        </h2>
        <p class="text-muted mb-0">HU-23 · Fuentes de agua y administración de puntos para Cadena de Custodia</p>
    </div>
    <?php if (tienePermiso('PARAMETRIZACION', 'puede_crear')): ?>
    <a href="<?= BASE_URL ?>/fuentes-toma/crear" class="btn btn-info text-white">
        <i class="bi bi-plus-circle"></i> Nueva Fuente
    </a>
    <?php endif; ?>
</div>

<div class="row g-4">
    <?php foreach ($fuentes as $f): ?>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5 class="fw-bold text-cefa-primary mb-1">
                        <i class="bi bi-droplet-half text-info"></i> <?= esc($f['nombre_fuente']) ?>
                    </h5>
                    <span class="badge bg-info bg-opacity-25 text-info-emphasis">
                        <?= $f['total_puntos'] ?> puntos de toma
                    </span>
                </div>
                <p class="text-muted small mb-3">
                    <?= esc($f['descripcion'] ?? 'Sin descripción.') ?>
                </p>
            </div>
            <div class="card-footer bg-transparent border-0 d-flex justify-content-end pb-3">
                <a href="<?= BASE_URL ?>/fuentes-toma/puntos/<?= $f['id_fuente_toma'] ?>" class="btn btn-outline-info btn-sm">
                    <i class="bi bi-geo-alt"></i> Administrar Puntos de Toma
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
