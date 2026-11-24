<?php $tituloPagina = 'Registrar Préstamo'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-10">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold text-cefa-primary mb-0">
                    <i class="bi bi-box-arrow-right"></i> Registrar Salida de Préstamo
                </h3>
                <p class="text-muted small mb-0">HU-06, HU-08 · Préstamo individual o conjunto con validación obligatoria de estado físico</p>
            </div>
            <a href="<?= BASE_URL ?>/prestamos" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Volver a Préstamos
            </a>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/prestamos/crear" class="needs-validation" novalidate>
            <?= campoCSRF() ?>

            <!-- DATOS DEL SOLICITANTE Y TIEMPO -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 fw-semibold">
                    1. Solicitante y Fecha Límite de Retorno
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="id_usuario_solicitante" class="form-label fw-semibold">
                                Usuario Solicitante (Aprendiz / Instructor) <span class="text-danger">*</span>
                            </label>
                            <select name="id_usuario_solicitante" id="id_usuario_solicitante" class="form-select" required>
                                <option value="">-- Seleccione Solicitante --</option>
                                <?php foreach ($usuarios as $u): ?>
                                <option value="<?= $u['id_usuario'] ?>">
                                    <?= esc($u['nombre_completo']) ?> (Doc: <?= esc($u['documento_identidad']) ?> — <?= esc($u['nombre_rol']) ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Seleccione el solicitante responsable.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="fecha_compromiso_devolucion" class="form-label fw-semibold">
                                Fecha y Hora Compromiso de Devolución <span class="text-danger">*</span>
                            </label>
                            <input type="datetime-local" name="fecha_compromiso_devolucion" id="fecha_compromiso_devolucion"
                                   class="form-control"
                                   value="<?= date('Y-m-d\TH:i', strtotime('+4 hours')) ?>" required>
                            <div class="invalid-feedback">Indique la fecha y hora límite de retorno.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SELECCIÓN DE ELEMENTOS DISPONIBLES -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">2. Selección de Elementos Disponibles (HU-06)</span>
                    <small class="text-muted">Marque la casilla de cada elemento que entregará</small>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center">Seleccionar</th>
                                    <th>Elemento / Laboratorio</th>
                                    <th class="text-center">Disp.</th>
                                    <th>Cantidad a Prestar</th>
                                    <th>Estado Físico Entrega</th>
                                    <th>Observación Novedad (Obligatoria si Regular/Malo)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($elementos)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No hay elementos con disponibilidad en los laboratorios actualmente.
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach ($elementos as $el): ?>
                                    <tr>
                                        <td class="text-center">
                                            <input class="form-check-input check-elem" type="checkbox"
                                                   name="elementos[<?= $el['id_elemento'] ?>][seleccionado]" value="1">
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-cefa-primary"><?= esc($el['nombre_elemento']) ?></div>
                                            <small class="text-muted">
                                                <?= esc($el['nombre_laboratorio']) ?>
                                                <?php if (!empty($el['codigo_placa_sena'])): ?>
                                                    · Placa: <?= esc($el['codigo_placa_sena']) ?>
                                                <?php endif; ?>
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-success bg-opacity-75"><?= $el['cantidad_disponible'] ?></span>
                                        </td>
                                        <td>
                                            <input type="number" class="form-control form-control-sm input-cant"
                                                   name="elementos[<?= $el['id_elemento'] ?>][cantidad]"
                                                   min="1" max="<?= $el['cantidad_disponible'] ?>"
                                                   value="1" disabled>
                                        </td>
                                        <td>
                                            <select name="elementos[<?= $el['id_elemento'] ?>][estado_fisico]"
                                                    class="form-select form-select-sm select-est" disabled>
                                                <option value="BUENO" <?= $el['estado_fisico_actual'] === 'BUENO' ? 'selected' : '' ?>>Bueno</option>
                                                <option value="REGULAR" <?= $el['estado_fisico_actual'] === 'REGULAR' ? 'selected' : '' ?>>Regular</option>
                                                <option value="MALO" <?= $el['estado_fisico_actual'] === 'MALO' ? 'selected' : '' ?>>Malo</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm input-obs"
                                                   name="elementos[<?= $el['id_elemento'] ?>][observacion]"
                                                   placeholder="Detalle si presenta novedades..." disabled>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mb-5">
                <a href="<?= BASE_URL ?>/prestamos" class="btn btn-outline-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary bg-cefa-primary border-0">
                    <i class="bi bi-check-circle"></i> Confirmar Salida de Préstamo
                </button>
            </div>

        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('.check-elem');

    checkboxes.forEach(function (chk) {
        chk.addEventListener('change', function () {
            const tr = this.closest('tr');
            const inputCant = tr.querySelector('.input-cant');
            const selectEst = tr.querySelector('.select-est');
            const inputObs  = tr.querySelector('.input-obs');

            if (this.checked) {
                inputCant.removeAttribute('disabled');
                selectEst.removeAttribute('disabled');
                inputObs.removeAttribute('disabled');
            } else {
                inputCant.setAttribute('disabled', 'disabled');
                selectEst.setAttribute('disabled', 'disabled');
                inputObs.setAttribute('disabled', 'disabled');
            }
        });
    });
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
