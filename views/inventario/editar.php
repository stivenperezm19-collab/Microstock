<?php $tituloPagina = 'Editar Elemento — ' . $elemento['nombre_elemento']; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-9">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold text-cefa-primary mb-0">
                    <i class="bi bi-pencil-square"></i> Editar Elemento de Inventario
                </h3>
                <p class="text-muted small mb-0">Modificación de especificaciones y ubicación: <?= esc($elemento['nombre_elemento']) ?></p>
            </div>
            <a href="<?= BASE_URL ?>/inventario/ficha/<?= $elemento['id_elemento'] ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Volver a la Ficha
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <form method="POST" action="<?= BASE_URL ?>/inventario/editar/<?= $elemento['id_elemento'] ?>" class="needs-validation" novalidate>
                    <?= campoCSRF() ?>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="id_laboratorio" class="form-label fw-semibold">Laboratorio Asignado <span class="text-danger">*</span></label>
                            <select name="id_laboratorio" id="id_laboratorio" class="form-select" required>
                                <?php foreach ($laboratorios as $lab): ?>
                                <option value="<?= $lab['id_laboratorio'] ?>" <?= $elemento['id_laboratorio'] == $lab['id_laboratorio'] ? 'selected' : '' ?>>
                                    <?= esc($lab['nombre_laboratorio']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Categoría</label>
                            <input type="text" class="form-control bg-light" value="<?= esc($elemento['categoria_elemento']) ?>" readonly>
                        </div>

                        <div class="col-md-8">
                            <label for="nombre_elemento" class="form-label fw-semibold">Nombre del Elemento <span class="text-danger">*</span></label>
                            <input type="text" name="nombre_elemento" id="nombre_elemento" class="form-control"
                                   value="<?= esc($elemento['nombre_elemento']) ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label for="cantidad_total" class="form-label fw-semibold">Cantidad Total <span class="text-danger">*</span></label>
                            <input type="number" name="cantidad_total" id="cantidad_total" class="form-control"
                                   min="1" value="<?= esc($elemento['cantidad_total']) ?>"
                                   <?= $elemento['categoria_elemento'] === 'EQUIPO_DEVOLUTIVO' ? 'readonly' : '' ?> required>
                        </div>

                        <?php if ($elemento['categoria_elemento'] === 'EQUIPO_DEVOLUTIVO'): ?>
                        <div class="col-md-6">
                            <label for="codigo_placa_sena" class="form-label fw-semibold">Código Placa SENA</label>
                            <input type="text" name="codigo_placa_sena" id="codigo_placa_sena" class="form-control"
                                   value="<?= esc($elemento['codigo_placa_sena'] ?? '') ?>">
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($elemento['categoria_elemento'] === 'EQUIPO_DEVOLUTIVO'): ?>
                    <h5 class="fw-bold text-cefa-primary border-bottom pb-2 mb-3">Ficha Técnica</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="marca" class="form-label fw-semibold">Marca</label>
                            <input type="text" name="marca" id="marca" class="form-control" value="<?= esc($elemento['marca'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="modelo" class="form-label fw-semibold">Modelo</label>
                            <input type="text" name="modelo" id="modelo" class="form-control" value="<?= esc($elemento['modelo'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="numero_serie" class="form-label fw-semibold">Número de Serie</label>
                            <input type="text" name="numero_serie" id="numero_serie" class="form-control" value="<?= esc($elemento['numero_serie'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="fecha_adquisicion" class="form-label fw-semibold">Fecha de Adquisición</label>
                            <input type="date" name="fecha_adquisicion" id="fecha_adquisicion" class="form-control" value="<?= esc($elemento['fecha_adquisicion'] ?? '') ?>">
                        </div>
                        <div class="col-md-8">
                            <label for="especificaciones_operacion" class="form-label fw-semibold">Especificaciones de Operación</label>
                            <input type="text" name="especificaciones_operacion" id="especificaciones_operacion" class="form-control"
                                   value="<?= esc($elemento['especificaciones_operacion'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label for="condiciones_conservacion" class="form-label fw-semibold">Condiciones de Conservación</label>
                            <textarea name="condiciones_conservacion" id="condiciones_conservacion" class="form-control" rows="2"><?= esc($elemento['condiciones_conservacion'] ?? '') ?></textarea>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="mb-4">
                        <label for="observaciones" class="form-label fw-semibold">Observaciones</label>
                        <textarea name="observaciones" id="observaciones" class="form-control" rows="2"><?= esc($elemento['observaciones'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= BASE_URL ?>/inventario/ficha/<?= $elemento['id_elemento'] ?>" class="btn btn-outline-secondary">Cancelar</a>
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
