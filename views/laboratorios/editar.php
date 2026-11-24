<?php $tituloPagina = 'Editar Laboratorio'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-7">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold text-cefa-primary mb-0">
                    <i class="bi bi-pencil-square"></i> Editar Laboratorio
                </h3>
                <p class="text-muted small mb-0">Modificación del ambiente de formación</p>
            </div>
            <a href="<?= BASE_URL ?>/laboratorios" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <form method="POST" action="<?= BASE_URL ?>/laboratorios/editar/<?= $laboratorio['id_laboratorio'] ?>" class="needs-validation" novalidate>
                    <?= campoCSRF() ?>

                    <div class="mb-3">
                        <label for="nombre_laboratorio" class="form-label fw-semibold">
                            Nombre del Laboratorio <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="nombre_laboratorio" id="nombre_laboratorio" class="form-control"
                               value="<?= esc($laboratorio['nombre_laboratorio']) ?>" required>
                        <div class="invalid-feedback">Ingrese el nombre del laboratorio.</div>
                    </div>

                    <div class="mb-3">
                        <label for="id_usuario_responsable" class="form-label fw-semibold">
                            Usuario Responsable <span class="text-danger">*</span>
                        </label>
                        <select name="id_usuario_responsable" id="id_usuario_responsable" class="form-select" required>
                            <?php foreach ($usuarios as $u): ?>
                            <option value="<?= $u['id_usuario'] ?>" <?= $laboratorio['id_usuario_responsable'] == $u['id_usuario'] ? 'selected' : '' ?>>
                                <?= esc($u['nombre_completo']) ?> (<?= esc($u['nombre_rol']) ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Seleccione el responsable.</div>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion_ambiente" class="form-label fw-semibold">
                            Descripción del Ambiente de Formación
                        </label>
                        <textarea name="descripcion_ambiente" id="descripcion_ambiente" class="form-control" rows="3"><?= esc($laboratorio['descripcion_ambiente'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="<?= BASE_URL ?>/laboratorios" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary bg-cefa-primary border-0">
                            <i class="bi bi-save"></i> Guardar Cambios
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
