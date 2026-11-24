<?php $tituloPagina = 'Puntos de Toma — ' . $fuente['nombre_fuente']; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-cefa-primary mb-0">
            <i class="bi bi-geo-alt"></i> Puntos de Toma: <?= esc($fuente['nombre_fuente']) ?>
        </h2>
        <p class="text-muted mb-0">HU-23 · Puntos de muestreo dependientes para Cadena de Custodia</p>
    </div>
    <a href="<?= BASE_URL ?>/fuentes-toma" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Volver a Fuentes
    </a>
</div>

<div class="row g-4">

    <!-- Formulario para agregar punto -->
    <?php if (tienePermiso('PARAMETRIZACION', 'puede_crear')): ?>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 fw-semibold">
                <i class="bi bi-plus-circle text-info"></i> Agregar Punto de Toma
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/fuentes-toma/crear-punto/<?= $fuente['id_fuente_toma'] ?>" class="needs-validation" novalidate>
                    <?= campoCSRF() ?>

                    <div class="mb-3">
                        <label for="nombre_punto" class="form-label fw-semibold">Nombre del Punto <span class="text-danger">*</span></label>
                        <input type="text" name="nombre_punto" id="nombre_punto" class="form-control"
                               placeholder="Ej: Cocina, PTAT, Geomembranas..." required>
                        <div class="invalid-feedback">Ingrese el nombre del punto.</div>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="requiere_oxigeno_disuelto" id="requiere_oxigeno_disuelto" value="1">
                        <label class="form-check-label small" for="requiere_oxigeno_disuelto">
                            <strong>Requiere Oxígeno Disuelto (OD)</strong>
                            <div class="text-muted">Marcar para puntos de piscicultura/geomembranas</div>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-info text-white w-100">
                        <i class="bi bi-plus-lg"></i> Vincular Punto
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Listado de puntos -->
    <div class="<?= tienePermiso('PARAMETRIZACION', 'puede_crear') ? 'col-lg-8' : 'col-12' ?>">
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Punto de Toma</th>
                            <th class="text-center">Oxígeno Disuelto (OD)</th>
                            <th class="text-center">Muestreos Registrados</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($puntos)): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                No hay puntos registrados para esta fuente de captación.
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($puntos as $p): ?>
                            <tr>
                                <td class="fw-semibold">
                                    <i class="bi bi-geo-alt-fill text-info me-1"></i>
                                    <?= esc($p['nombre_punto']) ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($p['requiere_oxigeno_disuelto']): ?>
                                        <span class="badge bg-warning text-dark"><i class="bi bi-check-lg"></i> Requerido (mg/L)</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted">No aplica</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary"><?= $p['total_muestreos'] ?> tomas</span>
                                </td>
                                <td class="text-center">
                                    <?php if (tienePermiso('PARAMETRIZACION', 'puede_eliminar')): ?>
                                    <form method="POST" action="<?= BASE_URL ?>/fuentes-toma/eliminar-punto/<?= $p['id_punto_toma'] ?>"
                                          class="d-inline" onsubmit="return confirm('¿Desactivar este punto de toma?')">
                                        <?= campoCSRF() ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Desactivar punto">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
