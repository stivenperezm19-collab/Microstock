<?php $tituloPagina = 'Cierre de Mantenimiento'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-7">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold text-cefa-primary mb-0">
                    <i class="bi bi-check2-circle"></i> Registrar Cumplimiento de Mantenimiento
                </h3>
                <p class="text-muted small mb-0">HU-15 · Cierre técnico, desactivación de alerta en rojo y constancia en trazabilidad</p>
            </div>
            <a href="<?= BASE_URL ?>/mantenimientos" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 fw-semibold">
                Datos de la Programación
            </div>
            <div class="card-body">
                <div class="row g-2 small">
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Equipo:</span>
                        <strong class="fs-6 text-cefa-primary"><?= esc($mantenimiento['nombre_elemento']) ?></strong>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Laboratorio:</span>
                        <span><?= esc($mantenimiento['nombre_laboratorio']) ?></span>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Tipo:</span>
                        <span class="badge bg-light text-dark border"><?= esc($mantenimiento['tipo_mantenimiento']) ?></span>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Fecha Programada:</span>
                        <span><?= date('d/m/Y', strtotime($mantenimiento['fecha_programada'])) ?></span>
                    </div>
                    <div class="col-12 border-top pt-2">
                        <span class="text-muted d-block">Descripción Planificada:</span>
                        <span><?= esc($mantenimiento['descripcion_mantenimiento']) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="<?= BASE_URL ?>/mantenimientos/cumplimiento/<?= $mantenimiento['id_mantenimiento'] ?>" class="needs-validation" novalidate>
                    <?= campoCSRF() ?>

                    <div class="mb-3">
                        <label for="fecha_realizacion" class="form-label fw-semibold">
                            Fecha Real de Realización <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="fecha_realizacion" id="fecha_realizacion" class="form-control"
                               value="<?= date('Y-m-d') ?>" required>
                        <div class="invalid-feedback">Indique la fecha en que se ejecutó el servicio.</div>
                    </div>

                    <div class="mb-4">
                        <label for="observaciones_cierre" class="form-label fw-semibold">
                            Observaciones de Cierre / Reporte Técnico del Servicio <span class="text-danger">*</span>
                        </label>
                        <textarea name="observaciones_cierre" id="observaciones_cierre" class="form-control" rows="3"
                                  placeholder="Detalle resultados de la calibración, certificado No., cambio de repuestos, estado operativo final..." required></textarea>
                        <div class="invalid-feedback">Ingrese las observaciones del servicio técnico.</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= BASE_URL ?>/mantenimientos" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check2-all"></i> Finalizar Mantenimiento y Desactivar Alerta
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
