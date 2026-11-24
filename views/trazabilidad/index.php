<?php $tituloPagina = 'Trazabilidad Inmutable'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php $activoTab = 'trazabilidad'; require __DIR__ . '/../layouts/_tabs_inventario.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold text-cefa-primary mb-0">
            <i class="bi bi-clock-history"></i> Bitácora de Trazabilidad Inmutable
        </h2>
        <p class="text-muted mb-0">
            HU-10, RF-15 · Auditoría cronológica de eventos (altas, modificaciones, préstamos, devoluciones, mantenimientos y bajas)
        </p>
    </div>
    <?php if ($elemento): ?>
    <a href="<?= BASE_URL ?>/inventario/ficha/<?= $elemento['id_elemento'] ?>" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Volver a la Ficha del Equipo
    </a>
    <?php endif; ?>
</div>

<?php if ($elemento): ?>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <span class="text-muted small d-block">Equipo Auditado:</span>
            <h5 class="fw-bold text-cefa-primary mb-0"><?= esc($elemento['nombre_elemento']) ?></h5>
            <small class="text-muted">
                <?= esc($elemento['nombre_laboratorio']) ?>
                <?php if (!empty($elemento['codigo_placa_sena'])): ?>
                    · Placa: <?= esc($elemento['codigo_placa_sena']) ?>
                <?php endif; ?>
                · QR: <?= esc($elemento['codigo_qr']) ?>
            </small>
        </div>
        <div>
            <a href="<?= BASE_URL ?>/trazabilidad" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-globe"></i> Ver Trazabilidad General
            </a>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- TABLA DE EVENTOS INMUTABLES (MODO SOLO LECTURA ESTRICTO - HU-10 Escenario 4) -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Registro Histórico de Auditoría</span>
        <span class="badge bg-light text-muted border"><i class="bi bi-lock-fill"></i> Registros Inmutables</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Fecha y Hora</th>
                    <th>Operación</th>
                    <?php if (!$elemento): ?>
                    <th>Elemento / Equipo</th>
                    <?php endif; ?>
                    <th>Usuario Ejecutor</th>
                    <th>Detalle del Evento</th>
                    <th class="text-center">Estado Físico Registrado</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($eventos)): ?>
                <tr>
                    <td colspan="<?= $elemento ? '5' : '6' ?>" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        No existen movimientos adicionales registrados para este elemento (HU-10, Escenario 3).
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($eventos as $ev): ?>
                    <?php
                        $badgeClass = match($ev['tipo_operacion']) {
                            'ALTA'              => 'bg-success',
                            'MODIFICACION'      => 'bg-primary',
                            'PRESTAMO'          => 'bg-info text-white',
                            'DEVOLUCION'        => 'bg-success bg-opacity-75',
                            'VALIDACION_FISICA' => 'bg-warning text-dark',
                            'MANTENIMIENTO'     => 'bg-secondary',
                            'BAJA'              => 'bg-danger',
                            default             => 'bg-light text-dark'
                        };
                    ?>
                    <tr>
                        <td>
                            <div class="fw-semibold font-monospace small">
                                <?= date('d/m/Y H:i:s', strtotime($ev['fecha_hora_operacion'])) ?>
                            </div>
                        </td>
                        <td>
                            <span class="badge <?= $badgeClass ?> text-uppercase"><?= esc($ev['tipo_operacion']) ?></span>
                        </td>
                        <?php if (!$elemento): ?>
                        <td>
                            <div class="fw-semibold text-cefa-primary"><?= esc($ev['nombre_elemento']) ?></div>
                            <small class="text-muted"><?= esc($ev['nombre_laboratorio'] ?? '') ?></small>
                        </td>
                        <?php endif; ?>
                        <td>
                            <div class="fw-semibold small"><?= esc($ev['ejecutor_nombre']) ?></div>
                            <small class="text-muted"><?= esc($ev['ejecutor_cargo'] ?? '') ?></small>
                        </td>
                        <td>
                            <small class="text-dark"><?= esc($ev['motivo_detalle']) ?></small>
                        </td>
                        <td class="text-center">
                            <?php if (!empty($ev['estado_fisico_registrado'])): ?>
                                <span class="badge bg-<?= $ev['estado_fisico_registrado'] === 'BUENO' ? 'success' : ($ev['estado_fisico_registrado'] === 'REGULAR' ? 'warning text-dark' : 'danger') ?>">
                                    <?= esc($ev['estado_fisico_registrado']) ?>
                                </span>
                            <?php else: ?>
                                <span class="text-muted small">—</span>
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
