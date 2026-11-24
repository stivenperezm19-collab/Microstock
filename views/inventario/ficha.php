<?php $tituloPagina = 'Ficha Técnica — ' . $elemento['nombre_elemento']; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <div class="d-flex align-items-center gap-2">
            <h2 class="fw-bold text-cefa-primary mb-0">
                <?= esc($elemento['nombre_elemento']) ?>
            </h2>
            <?php if ($elemento['activo']): ?>
                <span class="badge bg-success">Activo</span>
            <?php else: ?>
                <span class="badge bg-danger">Inactivo / Dado de Baja</span>
            <?php endif; ?>
        </div>
        <p class="text-muted mb-0">
            HU-03 · Ficha Técnica Integrada · <?= esc($elemento['nombre_laboratorio']) ?>
            <?php if ($esAuditor): ?>
                <span class="badge bg-secondary ms-2"><i class="bi bi-eye"></i> Modo Solo Lectura (Auditor Externo)</span>
            <?php endif; ?>
        </p>
    </div>

    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/inventario/etiqueta-qr/<?= $elemento['id_elemento'] ?>" class="btn btn-outline-dark btn-sm">
            <i class="bi bi-qr-code"></i> Etiqueta QR
        </a>
        <a href="<?= BASE_URL ?>/trazabilidad?id_elemento=<?= $elemento['id_elemento'] ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-clock-history"></i> Trazabilidad
        </a>
        <a href="<?= BASE_URL ?>/inventario" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>

<div class="row g-4">

    <!-- COLUMNA IZQUIERDA: RESUMEN Y ESTADOS -->
    <div class="col-lg-4">
        <!-- Tarjeta de Identificación QR y Placa -->
        <div class="card border-0 shadow-sm mb-4 text-center">
            <div class="card-body p-4">
                <div class="qr-preview-box mb-3 p-3 bg-light rounded border d-inline-block">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=<?= urlencode($elemento['codigo_qr']) ?>"
                         alt="Código QR" class="img-fluid">
                </div>
                <h6 class="fw-bold text-cefa-primary mb-1 font-monospace"><?= esc($elemento['codigo_qr']) ?></h6>
                <?php if (!empty($elemento['codigo_placa_sena'])): ?>
                    <span class="badge bg-cefa-sena fs-6 mt-1">Placa SENA: <?= esc($elemento['codigo_placa_sena']) ?></span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tarjeta de Estados Operativos -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 fw-semibold">
                <i class="bi bi-info-circle text-primary"></i> Estado y Disponibilidad
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span class="text-muted">Estado Operativo:</span>
                        <span class="badge bg-<?= $elemento['estado_operativo'] === 'DISPONIBLE' ? 'success' : ($elemento['estado_operativo'] === 'PRESTADO' ? 'primary' : 'danger') ?>">
                            <?= esc($elemento['estado_operativo']) ?>
                        </span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span class="text-muted">Estado Físico Actual:</span>
                        <span class="badge bg-<?= $elemento['estado_fisico_actual'] === 'BUENO' ? 'success' : ($elemento['estado_fisico_actual'] === 'REGULAR' ? 'warning text-dark' : 'danger') ?>">
                            <?= esc($elemento['estado_fisico_actual']) ?>
                        </span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span class="text-muted">Disponibilidad en Laboratorio:</span>
                        <strong class="fs-6"><?= $elemento['cantidad_disponible'] ?> / <?= $elemento['cantidad_total'] ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span class="text-muted">Ambiente:</span>
                        <span class="fw-semibold text-truncate"><?= esc($elemento['nombre_laboratorio']) ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span class="text-muted">Responsable:</span>
                        <small><?= esc($elemento['responsable_laboratorio']) ?></small>
                    </li>
                </ul>
            </div>
        </div>

        <!-- ACCIONES OPERATIVAS (HU-03 Escenario 4: OCULTAS SI ES AUDITOR O SI ESTÁ DADO DE BAJA) -->
        <?php if (!$esAuditor && $elemento['activo']): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 fw-semibold">
                <i class="bi bi-lightning-charge text-warning"></i> Operaciones Directas
            </div>
            <div class="card-body d-grid gap-2">

                <?php if (tienePermiso('INVENTARIO', 'puede_editar')): ?>
                <!-- Botón actualizar estado físico (HU-08, HU-20) -->
                <button type="button" class="btn btn-outline-warning btn-sm text-start" data-bs-toggle="modal" data-bs-target="#modalEstadoFisico">
                    <i class="bi bi-heart-pulse"></i> Validar / Actualizar Estado Físico
                </button>
                <?php endif; ?>

                <?php if (tienePermiso('MANTENIMIENTOS', 'puede_crear') && $elemento['categoria_elemento'] === 'EQUIPO_DEVOLUTIVO'): ?>
                <!-- Botón programar mantenimiento (HU-15) -->
                <a href="<?= BASE_URL ?>/mantenimientos/programar?id=<?= $elemento['id_elemento'] ?>" class="btn btn-outline-info btn-sm text-start">
                    <i class="bi bi-tools"></i> Programar Mantenimiento
                </a>
                <?php endif; ?>

                <?php if (tienePermiso('INVENTARIO', 'puede_editar')): ?>
                <a href="<?= BASE_URL ?>/inventario/editar/<?= $elemento['id_elemento'] ?>" class="btn btn-outline-primary btn-sm text-start">
                    <i class="bi bi-pencil"></i> Editar Especificaciones
                </a>
                <?php endif; ?>

                <?php if (tienePermiso('INVENTARIO', 'puede_eliminar')): ?>
                <!-- Botón dar de baja (HU-22) -->
                <button type="button" class="btn btn-outline-danger btn-sm text-start" data-bs-toggle="modal" data-bs-target="#modalBajaEquipo">
                    <i class="bi bi-trash"></i> Dar de Baja Equipo
                </button>
                <?php endif; ?>

            </div>
        </div>
        <?php endif; ?>

    </div>

    <!-- COLUMNA DERECHA: ESPECIFICACIONES TÉCNICAS Y OPERACIÓN -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold text-cefa-primary mb-0">
                    <i class="bi bi-file-earmark-medical"></i> Especificaciones de la Ficha Técnica
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-4">
                        <label class="text-muted small fw-semibold d-block">Marca</label>
                        <span class="fs-6 fw-semibold"><?= esc($elemento['marca'] ?? 'No especificada') ?></span>
                    </div>
                    <div class="col-sm-4">
                        <label class="text-muted small fw-semibold d-block">Modelo</label>
                        <span class="fs-6 fw-semibold"><?= esc($elemento['modelo'] ?? 'No especificado') ?></span>
                    </div>
                    <div class="col-sm-4">
                        <label class="text-muted small fw-semibold d-block">Número de Serie</label>
                        <span class="fs-6 font-monospace"><?= esc($elemento['numero_serie'] ?? 'N/A') ?></span>
                    </div>

                    <div class="col-sm-6">
                        <label class="text-muted small fw-semibold d-block">Categoría Institucional</label>
                        <span class="badge bg-light text-dark border"><?= esc(str_replace('_', ' ', $elemento['categoria_elemento'])) ?></span>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small fw-semibold d-block">Fecha de Adquisición</label>
                        <span><?= !empty($elemento['fecha_adquisicion']) ? date('d/m/Y', strtotime($elemento['fecha_adquisicion'])) : 'No registrada' ?></span>
                    </div>

                    <div class="col-12 border-top pt-3">
                        <label class="text-muted small fw-semibold d-block">Especificaciones de Operación</label>
                        <p class="text-dark mb-2"><?= nl2br(esc($elemento['especificaciones_operacion'] ?? 'Estándar para laboratorio.')) ?></p>
                    </div>

                    <div class="col-12 border-top pt-2">
                        <label class="text-muted small fw-semibold d-block">Condiciones de Conservación y Seguridad</label>
                        <p class="text-muted mb-0"><?= nl2br(esc($elemento['condiciones_conservacion'] ?? 'Conservar limpio en ambiente seco y libre de polvo.')) ?></p>
                    </div>

                    <?php if (!empty($elemento['observaciones'])): ?>
                    <div class="col-12 border-top pt-2">
                        <label class="text-muted small fw-semibold d-block">Observaciones de Registro / Baja</label>
                        <div class="alert alert-light border small mb-0"><?= nl2br(esc($elemento['observaciones'])) ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- MODAL: ACTUALIZAR ESTADO FÍSICO (HU-08, HU-20) -->
<div class="modal fade" id="modalEstadoFisico" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form method="POST" action="<?= BASE_URL ?>/inventario/actualizar-estado-fisico/<?= $elemento['id_elemento'] ?>">
                <?= campoCSRF() ?>
                <div class="modal-header bg-warning bg-opacity-25">
                    <h5 class="modal-title fw-bold text-dark"><i class="bi bi-heart-pulse"></i> Actualizar Estado Físico</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">Actualice la condición física verificada en el laboratorio. La novedad quedará registrada en la bitácora inmutable.</p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nuevo Estado Físico <span class="text-danger">*</span></label>
                        <select name="nuevo_estado_fisico" class="form-select" required>
                            <option value="BUENO" <?= $elemento['estado_fisico_actual'] === 'BUENO' ? 'selected' : '' ?>>Bueno (Sin novedades)</option>
                            <option value="REGULAR" <?= $elemento['estado_fisico_actual'] === 'REGULAR' ? 'selected' : '' ?>>Regular (Deterioro o pieza faltante)</option>
                            <option value="MALO" <?= $elemento['estado_fisico_actual'] === 'MALO' ? 'selected' : '' ?>>Malo (Falla o daño)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Observación / Detalle de la Novedad</label>
                        <textarea name="observacion_novedad" class="form-control" rows="3"
                                  placeholder="Obligatoria si selecciona Regular o Malo..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning btn-sm">Confirmar Validación</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL: DAR DE BAJA (HU-22) -->
<div class="modal fade" id="modalBajaEquipo" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form method="POST" action="<?= BASE_URL ?>/inventario/baja/<?= $elemento['id_elemento'] ?>">
                <?= campoCSRF() ?>
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-octagon"></i> Dar de Baja Equipo</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger py-2 small">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        Esta acción retirará el equipo del servicio activo, dejará su disponibilidad en cero e impedirá futuros préstamos.
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Motivo Obligatorio de la Baja <span class="text-danger">*</span></label>
                        <textarea name="motivo_baja" class="form-control" rows="3"
                                  placeholder="Detalle la justificación técnica, daño irreparable o fin de vida útil..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger btn-sm">Confirmar Baja Definitiva</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
