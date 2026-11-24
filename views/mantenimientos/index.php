<?php $tituloPagina = 'Mantenimientos y Alertas'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php $activoTab = 'mantenimientos'; require __DIR__ . '/../layouts/_tabs_inventario.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold text-cefa-primary mb-0">
            <i class="bi bi-tools"></i> Mantenimientos y Alertas Técnicas
        </h2>
        <p class="text-muted mb-0">HU-14, HU-15 · Plan de mantenimiento, calibración y centro de alertas en color rojo</p>
    </div>
    <div class="d-flex gap-2">
        <?php if (!empty($alertasRojas)): ?>
        <a href="<?= BASE_URL ?>/mantenimientos?alertas_rojas=1" class="btn btn-danger">
            <i class="bi bi-exclamation-triangle-fill"></i> Alertas Rojas Activas (<?= count($alertasRojas) ?>)
        </a>
        <?php endif; ?>
        <?php if (tienePermiso('MANTENIMIENTOS', 'puede_crear')): ?>
        <a href="<?= BASE_URL ?>/mantenimientos/programar" class="btn btn-primary bg-cefa-primary border-0">
            <i class="bi bi-plus-circle"></i> Programar Mantenimiento
        </a>
        <?php endif; ?>
    </div>
</div>

<!-- PANEL CENTRAL DE ALERTAS ROJAS (HU-14, Escenario 2 y 4) -->
<?php if (!empty($alertasRojas)): ?>
<div class="alert alert-danger border-danger border-2 shadow-sm mb-4">
    <div class="d-flex align-items-center mb-2">
        <i class="bi bi-exclamation-octagon-fill fs-4 me-2"></i>
        <h5 class="fw-bold mb-0">Centro de Alertas de Mantenimiento (Intervención Prioritaria Requerida)</h5>
    </div>
    <p class="small mb-3">
        Los siguientes equipos tienen fechas vencidas, próximas a vencer en menos de 7 días o se encuentran en mantenimiento fuera de operación:
    </p>
    <div class="table-responsive bg-white rounded border">
        <table class="table table-sm table-hover align-middle mb-0">
            <thead class="table-light">
                <tr class="text-danger">
                    <th>Equipo / Placa</th>
                    <th>Laboratorio</th>
                    <th>Tipo</th>
                    <th>Fecha Programada</th>
                    <th>Prioridad / Alerta</th>
                    <th class="text-center">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alertasRojas as $ar): ?>
                <tr>
                    <td class="fw-semibold">
                        <?= esc($ar['nombre_elemento']) ?>
                        <?php if (!empty($ar['codigo_placa_sena'])): ?>
                            <span class="badge bg-secondary">Placa: <?= esc($ar['codigo_placa_sena']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td><?= esc($ar['nombre_laboratorio']) ?></td>
                    <td><span class="badge bg-light text-dark border"><?= esc($ar['tipo_mantenimiento']) ?></span></td>
                    <td class="text-danger fw-bold"><?= date('d/m/Y', strtotime($ar['fecha_programada'])) ?></td>
                    <td>
                        <?php if ($ar['estado_mantenimiento'] === 'VENCIDO'): ?>
                            <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Vencido hace <?= abs((int)$ar['dias_restantes']) ?> día(s)</span>
                        <?php elseif ($ar['estado_mantenimiento'] === 'PROXIMO_A_VENCER'): ?>
                            <span class="badge bg-warning text-dark"><i class="bi bi-clock"></i> Próximo en <?= (int)$ar['dias_restantes'] ?> día(s)</span>
                        <?php else: ?>
                            <span class="badge bg-danger">En Mantenimiento</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if (tienePermiso('MANTENIMIENTOS', 'puede_editar')): ?>
                        <a href="<?= BASE_URL ?>/mantenimientos/cumplimiento/<?= $ar['id_mantenimiento'] ?>" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-check2-circle"></i> Registrar Cumplimiento
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- LISTADO GENERAL DE MANTENIMIENTOS -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="fw-semibold">Historial y Programación de Mantenimientos</span>
        <div class="table-filter-box">
            <input type="text" class="form-control form-control-sm" data-table-filter="#tablaMantenimientos" placeholder="Filtrar por equipo, tipo...">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tablaMantenimientos">
            <thead class="table-light">
                <tr>
                    <th>Equipo</th>
                    <th>Laboratorio</th>
                    <th>Tipo</th>
                    <th>Fecha Programada</th>
                    <th>Fecha Real</th>
                    <th>Responsable Técnico</th>
                    <th class="text-center">Estado</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mantenimientos)): ?>
                <tr>
                    <td colspan="8" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        No hay mantenimientos registrados.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($mantenimientos as $m): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold text-cefa-primary"><?= esc($m['nombre_elemento']) ?></div>
                            <small class="text-muted"><?= esc($m['descripcion_mantenimiento']) ?></small>
                        </td>
                        <td><?= esc($m['nombre_laboratorio']) ?></td>
                        <td>
                            <span class="badge bg-light text-dark border"><?= esc($m['tipo_mantenimiento']) ?></span>
                        </td>
                        <td><?= date('d/m/Y', strtotime($m['fecha_programada'])) ?></td>
                        <td>
                            <?= !empty($m['fecha_realizacion']) ? date('d/m/Y', strtotime($m['fecha_realizacion'])) : '<span class="text-muted">—</span>' ?>
                        </td>
                        <td><small><?= esc($m['responsable_tecnico'] ?? 'No asignado') ?></small></td>
                        <td class="text-center">
                            <?php if ($m['estado_mantenimiento'] === 'REALIZADO'): ?>
                                <span class="badge bg-success"><i class="bi bi-check-lg"></i> Realizado</span>
                            <?php elseif ($m['estado_mantenimiento'] === 'VENCIDO'): ?>
                                <span class="badge bg-danger"><i class="bi bi-exclamation-triangle-fill"></i> Vencido</span>
                            <?php elseif ($m['estado_mantenimiento'] === 'PROXIMO_A_VENCER'): ?>
                                <span class="badge bg-warning text-dark">Próximo a Vencer</span>
                            <?php else: ?>
                                <span class="badge bg-info text-white"><?= esc($m['estado_mantenimiento']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($m['estado_mantenimiento'] !== 'REALIZADO' && tienePermiso('MANTENIMIENTOS', 'puede_editar')): ?>
                            <a href="<?= BASE_URL ?>/mantenimientos/cumplimiento/<?= $m['id_mantenimiento'] ?>" class="btn btn-outline-success btn-sm">
                                <i class="bi bi-check2"></i> Cerrar
                            </a>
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
