<?php $tituloPagina = 'Laboratorios'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-cefa-primary mb-0">
            <i class="bi bi-building"></i> Laboratorios — Complejo de Ciencias Básicas
        </h2>
        <p class="text-muted mb-0">HU-21 · Ambientes de formación para inventario, prácticas y análisis</p>
    </div>
    <?php if (tienePermiso('INVENTARIO', 'puede_crear')): ?>
    <a href="<?= BASE_URL ?>/laboratorios/crear" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Nuevo Laboratorio
    </a>
    <?php endif; ?>
</div>

<div class="row g-4">
    <?php if (empty($laboratorios)): ?>
    <div class="col-12">
        <div class="alert alert-info text-center py-4">
            <i class="bi bi-info-circle fs-3 d-block mb-2"></i>
            No hay laboratorios registrados actualmente.
        </div>
    </div>
    <?php else: ?>
        <?php foreach ($laboratorios as $lab): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-3 bg-cefa-primary bg-opacity-10 p-2 me-3">
                            <i class="bi bi-building-gear fs-4 text-cefa-primary"></i>
                        </div>
                        <div>
                            <h5 class="card-title fw-bold text-cefa-primary mb-0">
                                <?= esc($lab['nombre_laboratorio']) ?>
                            </h5>
                            <span class="badge bg-secondary small">
                                <i class="bi bi-box-seam"></i> <?= $lab['total_elementos'] ?> elementos
                            </span>
                        </div>
                    </div>

                    <p class="card-text text-muted small mb-3">
                        <?= esc($lab['descripcion_ambiente'] ?? 'Sin descripción registrada.') ?>
                    </p>

                    <div class="border-top pt-2 small">
                        <div class="text-muted">
                            <i class="bi bi-person-badge"></i> <strong>Responsable:</strong>
                        </div>
                        <div><?= esc($lab['responsable_nombre']) ?></div>
                    </div>
                </div>

                <div class="card-footer bg-transparent border-0 d-flex justify-content-end gap-2 pb-3">
                    <?php if (tienePermiso('INVENTARIO', 'puede_editar')): ?>
                    <a href="<?= BASE_URL ?>/laboratorios/editar/<?= $lab['id_laboratorio'] ?>"
                       class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-pencil"></i> Editar
                    </a>
                    <?php endif; ?>

                    <?php if (tienePermiso('INVENTARIO', 'puede_eliminar')): ?>
                    <form method="POST" action="<?= BASE_URL ?>/laboratorios/eliminar/<?= $lab['id_laboratorio'] ?>"
                          onsubmit="return confirm('¿Está seguro de desactivar este laboratorio?')">
                        <?= campoCSRF() ?>
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
