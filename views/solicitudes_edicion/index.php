<?php
/*
 * ============================================================================
 * VISTA: Gestión de Solicitudes de Edición (HU-29, RF-23)
 * ============================================================================
 */
$tituloPagina = 'Solicitudes de Edición de Resultados (HU-29)';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold text-cefa-primary mb-0">
            <i class="bi bi-pencil-square"></i> Solicitudes de Edición de Resultados
        </h2>
        <p class="text-muted mb-0">HU-29 · Flujo auditado de corrección de datos analíticos para agua y alimentos con autorización de firma</p>
    </div>
    <div class="d-flex gap-2">
        <?php if (tienePermiso('SOLICITUDES_EDICION', 'puede_crear')): ?>
        <a href="<?= BASE_URL ?>/solicitudes-edicion/crear" class="btn btn-primary bg-cefa-primary border-0">
            <i class="bi bi-plus-circle"></i> Radicar Solicitud
        </a>
        <?php endif; ?>
    </div>
</div>

<!-- Filtros de búsqueda -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form method="GET" action="<?= BASE_URL ?>/solicitudes-edicion" class="row g-2 align-items-center">
            <div class="col-md-3">
                <select name="estado" class="form-select form-select-sm">
                    <option value="">-- Todos los Estados --</option>
                    <option value="PENDIENTE" <?= (isset($_GET['estado']) && $_GET['estado'] === 'PENDIENTE') ? 'selected' : '' ?>>PENDIENTE</option>
                    <option value="APROBADA" <?= (isset($_GET['estado']) && $_GET['estado'] === 'APROBADA') ? 'selected' : '' ?>>APROBADA</option>
                    <option value="RECHAZADA" <?= (isset($_GET['estado']) && $_GET['estado'] === 'RECHAZADA') ? 'selected' : '' ?>>RECHAZADA</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="tipo" class="form-select form-select-sm">
                    <option value="">-- Todos los Tipos --</option>
                    <option value="AGUA" <?= (isset($_GET['tipo']) && $_GET['tipo'] === 'AGUA') ? 'selected' : '' ?>>Agua Potable</option>
                    <option value="ALIMENTO" <?= (isset($_GET['tipo']) && $_GET['tipo'] === 'ALIMENTO') ? 'selected' : '' ?>>Alimentos</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-secondary">
                    <i class="bi bi-filter"></i> Filtrar
                </button>
                <a href="<?= BASE_URL ?>/solicitudes-edicion" class="btn btn-sm btn-outline-secondary">Limpiar</a>
            </div>
            <div class="col-md-3 text-end">
                <?php if ($totalPendientes > 0): ?>
                    <span class="badge bg-danger fs-7">
                        <i class="bi bi-exclamation-circle"></i> <?= $totalPendientes ?> Pendientes de Revisión
                    </span>
                <?php else: ?>
                    <span class="badge bg-success-subtle text-success fs-7">
                        <i class="bi bi-check-all"></i> Al día (0 pendientes)
                    </span>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de Solicitudes -->
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center">No. Solicitud</th>
                    <th>Tipo & Parámetro Afectado</th>
                    <th>Solicitante & Fecha</th>
                    <th>Comparativo de Valores</th>
                    <th>Motivo / Justificación</th>
                    <th class="text-center">Estado</th>
                    <th class="text-center">Resolución</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($solicitudes)): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        No hay solicitudes de edición registradas con los criterios seleccionados.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($solicitudes as $s): ?>
                    <tr>
                        <td class="text-center fw-bold font-monospace">
                            #<?= str_pad($s['id_solicitud_edicion'], 4, '0', STR_PAD_LEFT) ?>
                        </td>
                        <td>
                            <?php if ($s['tipo_registro'] === 'AGUA'): ?>
                                <span class="badge bg-info text-dark mb-1">AGUA</span>
                                <div class="fw-semibold text-cefa-primary"><?= esc($s['parametro_agua'] ?? 'Parámetro Agua') ?></div>
                                <small class="text-muted">Muestreo ID: #<?= $s['id_muestreo'] ?? '—' ?></small>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark mb-1">ALIMENTO</span>
                                <div class="fw-semibold text-cefa-primary"><?= esc($s['parametro_alimento'] ?? 'Parámetro Alimento') ?></div>
                                <small class="text-muted">Muestra ID: #<?= $s['id_muestra_alimento'] ?? '—' ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="fw-semibold"><?= esc($s['solicitante_nombre']) ?></div>
                            <small class="text-muted"><?= date('d/m/Y H:i', strtotime($s['fecha_solicitud'])) ?></small>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-1">
                                <div class="diff-box original py-1 px-2 mb-0">
                                    <span class="d-block text-muted" style="font-size: 0.65rem; font-weight: 700;">ORIGINAL</span>
                                    <span class="text-decoration-line-through"><?= esc($s['valor_anterior']) ?></span>
                                </div>
                                <i class="bi bi-arrow-right text-muted mx-1"></i>
                                <div class="diff-box proposed py-1 px-2 mb-0">
                                    <span class="d-block text-muted" style="font-size: 0.65rem; font-weight: 700;">PROPUESTO</span>
                                    <strong><?= esc($s['valor_nuevo_propuesto']) ?></strong>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fs-7 text-dark"><?= esc($s['motivo_solicitud']) ?></div>
                        </td>
                        <td class="text-center">
                            <?php if ($s['estado_solicitud'] === 'PENDIENTE'): ?>
                                <span class="badge bg-warning text-dark fs-7"><i class="bi bi-clock"></i> PENDIENTE</span>
                            <?php elseif ($s['estado_solicitud'] === 'APROBADA'): ?>
                                <span class="badge bg-success fs-7"><i class="bi bi-check-circle"></i> APROBADA</span>
                            <?php else: ?>
                                <span class="badge bg-danger fs-7"><i class="bi bi-x-circle"></i> RECHAZADA</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($s['estado_solicitud'] === 'PENDIENTE'): ?>
                                <?php if (tienePermiso('SOLICITUDES_EDICION', 'puede_aprobar_firmar')): ?>
                                <div class="d-flex justify-content-center gap-1">
                                    <!-- Botón Aprobar Modal -->
                                    <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalResolver<?= $s['id_solicitud_edicion'] ?>">
                                        <i class="bi bi-check-lg"></i> Resolver
                                    </button>
                                </div>

                                <!-- Modal de Resolución -->
                                <div class="modal fade" id="modalResolver<?= $s['id_solicitud_edicion'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content text-start">
                                            <form method="POST" action="<?= BASE_URL ?>/solicitudes-edicion/resolver/<?= $s['id_solicitud_edicion'] ?>">
                                                <?= campoCSRF() ?>
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold text-cefa-primary">
                                                        Resolver Solicitud #<?= str_pad($s['id_solicitud_edicion'], 4, '0', STR_PAD_LEFT) ?>
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Comparativo Antes vs Después:</label>
                                                        <div class="row g-2">
                                                            <div class="col-6">
                                                                <div class="diff-box original p-2">
                                                                    <div class="small fw-bold text-danger text-uppercase mb-1">Valor Original</div>
                                                                    <div class="fs-6 font-monospace text-decoration-line-through"><?= esc($s['valor_anterior']) ?></div>
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="diff-box proposed p-2">
                                                                    <div class="small fw-bold text-success text-uppercase mb-1">Nuevo Propuesto</div>
                                                                    <div class="fs-6 font-monospace fw-bold"><?= esc($s['valor_nuevo_propuesto']) ?></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Decisión:</label>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio" name="nuevo_estado" id="estAprob<?= $s['id_solicitud_edicion'] ?>" value="APROBADA" checked>
                                                            <label class="form-check-label text-success fw-bold" for="estAprob<?= $s['id_solicitud_edicion'] ?>">
                                                                <i class="bi bi-check-circle"></i> Aprobar corrección y actualizar norma/concepto
                                                            </label>
                                                        </div>
                                                        <div class="form-check mt-1">
                                                            <input class="form-check-input" type="radio" name="nuevo_estado" id="estRech<?= $s['id_solicitud_edicion'] ?>" value="RECHAZADA">
                                                            <label class="form-check-label text-danger fw-bold" for="estRech<?= $s['id_solicitud_edicion'] ?>">
                                                                <i class="bi bi-x-circle"></i> Rechazar corrección (mantener valor original)
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="obs<?= $s['id_solicitud_edicion'] ?>" class="form-label fw-semibold">Observaciones / Justificación de la Decisión:</label>
                                                        <textarea name="observacion_autorizador" id="obs<?= $s['id_solicitud_edicion'] ?>" class="form-control" rows="2" placeholder="Motivo de la aprobación o rechazo..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                    <button type="submit" class="btn btn-primary bg-cefa-primary border-0">Confirmar Resolución</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php else: ?>
                                <span class="text-muted small">Esperando firma</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="fs-8">
                                    <strong><?= esc($s['autorizador_nombre'] ?? 'Autorizador') ?></strong>
                                    <div class="text-muted"><?= date('d/m/Y H:i', strtotime($s['fecha_resolucion'])) ?></div>
                                    <?php if (!empty($s['observacion_autorizador'])): ?>
                                        <small class="text-secondary d-block fst-italic">"<?= esc($s['observacion_autorizador']) ?>"</small>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
