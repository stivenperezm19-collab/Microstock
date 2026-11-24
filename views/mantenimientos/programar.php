<?php $tituloPagina = 'Programar Mantenimiento'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-7">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold text-cefa-primary mb-0">
                    <i class="bi bi-calendar-plus"></i> Programar Mantenimiento
                </h3>
                <p class="text-muted small mb-0">HU-15 · Programación de mantenimiento preventivo, correctivo o calibración</p>
            </div>
            <a href="<?= BASE_URL ?>/mantenimientos" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <form method="POST" action="<?= BASE_URL ?>/mantenimientos/programar" class="needs-validation" novalidate>
                    <?= campoCSRF() ?>

                    <div class="mb-3">
                        <label for="id_elemento" class="form-label fw-semibold">
                            Equipo del Inventario <span class="text-danger">*</span>
                        </label>
                        <select name="id_elemento" id="id_elemento" class="form-select" required>
                            <option value="">-- Seleccione el equipo a intervenir --</option>
                            <?php foreach ($elementos as $el): ?>
                            <option value="<?= $el['id_elemento'] ?>"
                                    <?= ($elementoPreseleccionado && $elementoPreseleccionado['id_elemento'] == $el['id_elemento']) ? 'selected' : '' ?>>
                                <?= esc($el['nombre_elemento']) ?> (<?= esc($el['nombre_laboratorio']) ?>
                                <?php if (!empty($el['codigo_placa_sena'])): ?>
                                    — Placa: <?= esc($el['codigo_placa_sena']) ?>
                                <?php endif; ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Seleccione el equipo.</div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="tipo_mantenimiento" class="form-label fw-semibold">Tipo de Mantenimiento <span class="text-danger">*</span></label>
                            <select name="tipo_mantenimiento" id="tipo_mantenimiento" class="form-select" required>
                                <option value="PREVENTIVO">Preventivo (Rutina / Limpieza técnica)</option>
                                <option value="CALIBRACION">Calibración (Verificación metrológica)</option>
                                <option value="CORRECTIVO">Correctivo (Reparación de falla)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="fecha_programada" class="form-label fw-semibold">Fecha Programada <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_programada" id="fecha_programada" class="form-control"
                                   value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
                            <div class="invalid-feedback">Seleccione la fecha programada.</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="responsable_tecnico" class="form-label fw-semibold">Responsable Técnico / Proveedor</label>
                        <input type="text" name="responsable_tecnico" id="responsable_tecnico" class="form-control"
                               placeholder="Ej: Metrología Huila S.A.S., Ingeniero de Soporte...">
                    </div>

                    <div class="mb-4">
                        <label for="descripcion_mantenimiento" class="form-label fw-semibold">Descripción Técnica de la Intervención <span class="text-danger">*</span></label>
                        <textarea name="descripcion_mantenimiento" id="descripcion_mantenimiento" class="form-control" rows="3"
                                  placeholder="Detalle los puntos de calibración, cambio de empaques, verificación de sensores..." required></textarea>
                        <div class="invalid-feedback">Ingrese la descripción de la intervención.</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= BASE_URL ?>/mantenimientos" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary bg-cefa-primary border-0">
                            <i class="bi bi-calendar-check"></i> Registrar Programación
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
