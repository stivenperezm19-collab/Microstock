<?php $tituloPagina = 'Nueva Fuente de Captación'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-6">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold text-cefa-primary mb-0">
                    <i class="bi bi-droplet-half"></i> Registrar Fuente de Captación
                </h3>
                <p class="text-muted small mb-0">HU-23 · Aljibe, manantiales u otras fuentes de suministro</p>
            </div>
            <a href="<?= BASE_URL ?>/fuentes-toma" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <form method="POST" action="<?= BASE_URL ?>/fuentes-toma/crear" class="needs-validation" novalidate>
                    <?= campoCSRF() ?>

                    <div class="mb-3">
                        <label for="nombre_fuente" class="form-label fw-semibold">
                            Nombre de la Fuente <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="nombre_fuente" id="nombre_fuente" class="form-control"
                               placeholder="Ej: Aljibe, Pozo Profundo, Red Municipal..."
                               value="<?= old('nombre_fuente') ?>" required>
                        <div class="invalid-feedback">Ingrese el nombre de la fuente de captación.</div>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label fw-semibold">Descripción o Ubicación</label>
                        <textarea name="descripcion" id="descripcion" class="form-control" rows="3"
                                  placeholder="Detalle sobre origen del agua, caudal aproximado, ubicación..."><?= old('descripcion') ?></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="<?= BASE_URL ?>/fuentes-toma" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-info text-white">
                            <i class="bi bi-check-circle"></i> Guardar Fuente
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
