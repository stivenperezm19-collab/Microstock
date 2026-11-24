<?php $tituloPagina = 'Reportes de Agua Potable (LCB-AP-003)'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php $activoTabAgua = 'reportes'; require __DIR__ . '/../layouts/_tabs_aguas.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold text-cefa-primary mb-0">
            <i class="bi bi-file-earmark-ruled"></i> Reportes de Calidad del Agua (LCB-AP-003)
        </h2>
        <p class="text-muted mb-0">HU-26, HU-27 · Consolidado físico-químico y microbiológico bajo la Resolución 2115 de 2007</p>
    </div>
    <div class="d-flex gap-2">
        <?php if (tienePermiso('REPORTES_AGUA', 'puede_crear')): ?>
        <a href="<?= BASE_URL ?>/reportes-agua/crear" class="btn btn-primary bg-cefa-primary border-0">
            <i class="bi bi-plus-circle"></i> Nuevo Reporte Consolidado
        </a>
        <?php endif; ?>
    </div>
</div>

<!-- Tabla de Reportes -->
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center">No. Reporte</th>
                    <th>Radicación Muestra</th>
                    <th>Empresa / Solicitante</th>
                    <th>Fecha Muestreo / Reporte</th>
                    <th class="text-center">Etapas Incluidas</th>
                    <th class="text-center">Concepto de Aptitud</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reportes)): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        No hay reportes de agua consolidados registrados.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($reportes as $r): ?>
                    <tr>
                        <td class="text-center fw-bold font-monospace">
                            LCB-AP-<?= str_pad($r['id_reporte_agua'], 4, '0', STR_PAD_LEFT) ?>
                        </td>
                        <td>
                            <div class="fw-semibold text-cefa-primary"><?= esc($r['nombre_punto']) ?></div>
                            <small class="text-muted">Rad: #<?= str_pad($r['numero_radicacion'], 4, '0', STR_PAD_LEFT) ?> · <?= esc($r['nombre_fuente']) ?></small>
                        </td>
                        <td>
                            <div class="fw-semibold"><?= esc($r['nombre_empresa']) ?></div>
                            <small class="text-muted">NIT: <?= esc($r['empresa_nit']) ?></small>
                        </td>
                        <td>
                            <div class="small fw-semibold"><?= date('d/m/Y', strtotime($r['fecha_reporte'])) ?></div>
                            <small class="text-muted">Toma: <?= date('d/m/Y', strtotime($r['fecha_muestreo'])) ?></small>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-info text-dark">FQ In Situ</span>
                            <?php if ($r['total_microbiologia'] > 0): ?>
                                <span class="badge bg-warning text-dark">Microbiología 48h</span>
                            <?php else: ?>
                                <span class="badge bg-light text-muted border">Micro Pendiente</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($r['concepto_aptitud'] === 'APTA'): ?>
                                <span class="badge bg-success fs-7"><i class="bi bi-check-circle-fill"></i> AGUA APTA</span>
                            <?php elseif ($r['concepto_aptitud'] === 'NO_APTA'): ?>
                                <span class="badge bg-danger fs-7"><i class="bi bi-exclamation-triangle-fill"></i> NO APTA</span>
                            <?php else: ?>
                                <span class="badge bg-secondary fs-7">PENDIENTE</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <?php if ($r['total_microbiologia'] == 0 && tienePermiso('REPORTES_AGUA', 'puede_editar')): ?>
                                <a href="<?= BASE_URL ?>/reportes-agua/microbiologia/<?= $r['id_reporte_agua'] ?>" class="btn btn-outline-warning" title="Digitar Microbiología 48h">
                                    <i class="bi bi-clock-history"></i> Micro 48h
                                </a>
                                <?php endif; ?>

                                <!-- Opciones de Exportación Flexible (HU-27) -->
                                <a href="<?= BASE_URL ?>/reportes-agua/ver-pdf/<?= $r['id_reporte_agua'] ?>/solo_fq" class="btn btn-outline-primary" title="PDF Solo Fisicoquímico">
                                    <i class="bi bi-file-earmark-pdf"></i> Solo FQ
                                </a>
                                <a href="<?= BASE_URL ?>/reportes-agua/ver-pdf/<?= $r['id_reporte_agua'] ?>/completo" class="btn btn-outline-success" title="PDF Completo Oficial">
                                    <i class="bi bi-file-earmark-check"></i> Completo
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
