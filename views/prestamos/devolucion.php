<?php $tituloPagina = 'Registrar Devolución — ' . $prestamo['nombre_elemento']; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-7">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold text-cefa-primary mb-0">
                    <i class="bi bi-box-arrow-in-left"></i> Recepción de Devolución
                </h3>
                <p class="text-muted small mb-0">HU-07, HU-08 · Inspección física obligatoria y cierre de préstamo</p>
            </div>
            <a href="<?= BASE_URL ?>/prestamos" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>

        <?php if ($prestamo['fecha_compromiso_devolucion'] < date('Y-m-d H:i:s')): ?>
        <div class="alert alert-danger py-2 mb-3 small d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill fs-4 me-2"></i>
            <div>
                <strong>Devolución tardía / Préstamo vencido:</strong> El plazo límite expiró el <?= date('d/m/Y H:i', strtotime($prestamo['fecha_compromiso_devolucion'])) ?>. Se registrará la entrega fuera de tiempo en la trazabilidad del equipo.
            </div>
        </div>
        <?php endif; ?>

        <!-- Resumen del préstamo y estado de entrega (HU-08 Escenario 4) -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 fw-semibold">
                Detalle del Préstamo Activo
            </div>
            <div class="card-body">
                <div class="row g-2 small">
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Elemento:</span>
                        <strong class="fs-6 text-cefa-primary"><?= esc($prestamo['nombre_elemento']) ?></strong>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Laboratorio:</span>
                        <span><?= esc($prestamo['nombre_laboratorio']) ?></span>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Solicitante Responsable:</span>
                        <span><?= esc($prestamo['solicitante_nombre']) ?></span>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Cantidad a Retornar:</span>
                        <span class="badge bg-secondary"><?= $prestamo['cantidad_prestada'] ?> unidad(es)</span>
                    </div>
                    <div class="col-sm-6 border-top pt-2">
                        <span class="text-muted d-block">Estado Físico en la Entrega:</span>
                        <span class="badge bg-<?= $prestamo['estado_fisico_entrega'] === 'BUENO' ? 'success' : 'warning text-dark' ?>">
                            <?= esc($prestamo['estado_fisico_entrega']) ?>
                        </span>
                        <?php if (!empty($prestamo['observacion_validacion_entrega'])): ?>
                            <small class="d-block text-muted mt-1">Obs: <?= esc($prestamo['observacion_validacion_entrega']) ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="col-sm-6 border-top pt-2">
                        <span class="text-muted d-block">Entregado por:</span>
                        <span><?= esc($prestamo['entrega_nombre']) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulario de Devolución -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="<?= BASE_URL ?>/prestamos/devolucion/<?= $prestamo['id_prestamo'] ?>" class="needs-validation" novalidate>
                    <?= campoCSRF() ?>

                    <h5 class="fw-bold text-cefa-primary mb-3">Inspección Física en la Recepción</h5>

                    <div class="mb-3">
                        <label for="estado_fisico_devolucion" class="form-label fw-semibold">
                            Estado Físico de Devolución <span class="text-danger">*</span>
                        </label>
                        <select name="estado_fisico_devolucion" id="estado_fisico_devolucion" class="form-select" required>
                            <option value="">-- Seleccione condición del equipo --</option>
                            <option value="BUENO">Bueno (Retorna íntegro y funcional)</option>
                            <option value="REGULAR">Regular (Presenta desgaste menor o faltante no crítico)</option>
                            <option value="MALO">Malo (Presenta falla, avería o daño que impide operación)</option>
                        </select>
                        <div class="invalid-feedback">Seleccione el estado físico de devolución.</div>
                    </div>

                    <div class="mb-4">
                        <label for="observacion_validacion_devolucion" class="form-label fw-semibold">
                            Observaciones de Recepción / Novedades
                        </label>
                        <textarea name="observacion_validacion_devolucion" id="observacion_validacion_devolucion"
                                  class="form-control" rows="3"
                                  placeholder="Obligatoria si el estado es Regular o Malo. Describa fallas, piezas faltantes o condiciones de retorno..."></textarea>
                        <div class="form-text small">
                            Si se devuelve en estado <strong>Malo</strong>, el equipo pasará automáticamente a estado <em>En Mantenimiento</em> restringiendo su disponibilidad.
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= BASE_URL ?>/prestamos" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check2-circle"></i> Confirmar Recepción y Cerrar Préstamo
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
