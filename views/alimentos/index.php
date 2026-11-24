<?php
/*
 * ============================================================================
 * VISTA: Lista de Muestras de Alimentos (HU-28, RF-22)
 * ============================================================================
 */
$tituloPagina = 'Recepción y Análisis de Alimentos (LCB-AMA-001)';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold text-cefa-primary mb-0">
            <i class="bi bi-egg-fried"></i> Análisis Microbiológico de Alimentos (LCB-AMA-001)
        </h2>
        <p class="text-muted mb-0">HU-28 · Recepción de muestras, registro analítico contra normas de producto y emisión técnica</p>
    </div>
    <div class="d-flex gap-2">
        <?php if (tienePermiso('ALIMENTOS', 'puede_crear')): ?>
        <a href="<?= BASE_URL ?>/alimentos/crear" class="btn btn-primary bg-cefa-primary border-0">
            <i class="bi bi-plus-circle"></i> Recibir Nueva Muestra
        </a>
        <?php endif; ?>
    </div>
</div>

<!-- Resumen de Métricas de Inocuidad -->
<div class="row g-3 mb-3">
    <div class="col-sm-4">
        <div class="jornada-item-card py-2 px-3 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-egg-fried fs-4 text-cefa-primary"></i>
                <div>
                    <div class="small text-muted">Total Muestras</div>
                    <strong class="fs-6"><?= count($muestras) ?></strong>
                </div>
            </div>
            <span class="badge bg-light text-dark border">Histórico</span>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="jornada-item-card py-2 px-3 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-shield-check fs-4 text-success"></i>
                <div>
                    <div class="small text-muted">Aptas / Conformes</div>
                    <?php $aptas = count(array_filter($muestras, fn($m) => $m['concepto_aptitud'] === 'APTA')); ?>
                    <strong class="fs-6 text-success"><?= $aptas ?></strong>
                </div>
            </div>
            <span class="badge bg-success-subtle text-success">Cumplen</span>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="jornada-item-card py-2 px-3 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-hourglass-split fs-4 text-warning"></i>
                <div>
                    <div class="small text-muted">Pendientes Evaluación</div>
                    <?php $pend = count(array_filter($muestras, fn($m) => $m['concepto_aptitud'] === 'PENDIENTE')); ?>
                    <strong class="fs-6 text-warning"><?= $pend ?></strong>
                </div>
            </div>
            <span class="badge bg-warning-subtle text-warning-emphasis">En Proceso</span>
        </div>
    </div>
</div>

<!-- Filtros de búsqueda -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form method="GET" action="<?= BASE_URL ?>/alimentos" class="row g-2 align-items-center">
            <div class="col-md-4">
                <select name="id_producto" class="form-select form-select-sm">
                    <option value="">-- Todos los Productos --</option>
                    <?php foreach ($productos as $p): ?>
                        <option value="<?= $p['id_producto'] ?>" <?= (isset($_GET['id_producto']) && $_GET['id_producto'] == $p['id_producto']) ? 'selected' : '' ?>>
                            <?= esc($p['nombre_producto']) ?> (<?= esc($p['nombre_tipo_producto']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="concepto" class="form-select form-select-sm">
                    <option value="">-- Todos los Conceptos --</option>
                    <option value="PENDIENTE" <?= (isset($_GET['concepto']) && $_GET['concepto'] === 'PENDIENTE') ? 'selected' : '' ?>>PENDIENTE</option>
                    <option value="APTA" <?= (isset($_GET['concepto']) && $_GET['concepto'] === 'APTA') ? 'selected' : '' ?>>APTA (Cumple norma)</option>
                    <option value="NO_APTA" <?= (isset($_GET['concepto']) && $_GET['concepto'] === 'NO_APTA') ? 'selected' : '' ?>>NO APTA (No cumple)</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-secondary">
                    <i class="bi bi-filter"></i> Filtrar
                </button>
                <a href="<?= BASE_URL ?>/alimentos" class="btn btn-sm btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de Muestras de Alimentos -->
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center">No. Registro</th>
                    <th>Producto & Lote</th>
                    <th>Origen / Solicitante</th>
                    <th>Fechas Clave</th>
                    <th class="text-center">Ensayos</th>
                    <th class="text-center">Concepto Dictaminado</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($muestras)): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        No hay muestras de alimentos registradas con los criterios seleccionados.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($muestras as $m): ?>
                    <tr>
                        <td class="text-center fw-bold font-monospace">
                            LCB-AMA-<?= str_pad($m['id_muestra_alimento'], 4, '0', STR_PAD_LEFT) ?>
                        </td>
                        <td>
                            <div class="fw-semibold text-cefa-primary"><?= esc($m['nombre_producto']) ?></div>
                            <small class="text-muted">
                                Marca: <strong><?= esc($m['marca']) ?></strong> · Lote: <span class="badge bg-light text-dark border"><?= esc($m['lote']) ?></span>
                            </small>
                            <small class="text-secondary d-block"><?= esc($m['nombre_tipo_producto']) ?></small>
                        </td>
                        <td>
                            <div class="fw-semibold"><?= esc($m['nombre_empresa']) ?></div>
                            <?php if (!empty($m['numero_ficha'])): ?>
                                <small class="text-primary d-block">
                                    <i class="bi bi-mortarboard"></i> Ficha <?= esc($m['numero_ficha']) ?> · <?= esc($m['nombre_programa']) ?>
                                </small>
                            <?php endif; ?>
                            <small class="text-muted">Analista: <?= esc($m['analista_nombre']) ?></small>
                        </td>
                        <td>
                            <div class="fs-7"><strong>Recepción:</strong> <?= date('d/m/Y', strtotime($m['fecha_recepcion'])) ?></div>
                            <div class="fs-7 text-muted"><strong>Análisis:</strong> <?= date('d/m/Y', strtotime($m['fecha_analisis'])) ?></div>
                            <?php if (!empty($m['fecha_vencimiento'])): ?>
                                <div class="fs-8 text-secondary">Vence: <?= date('d/m/Y', strtotime($m['fecha_vencimiento'])) ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
                                <?= (int)$m['total_ensayos'] ?> Ensayos
                            </span>
                        </td>
                        <td class="text-center">
                            <?php if ($m['concepto_aptitud'] === 'APTA'): ?>
                                <span class="badge bg-success fs-7"><i class="bi bi-check-circle-fill"></i> PRODUCTO APTO</span>
                            <?php elseif ($m['concepto_aptitud'] === 'NO_APTA'): ?>
                                <span class="badge bg-danger fs-7"><i class="bi bi-x-circle-fill"></i> NO APTO</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark fs-7"><i class="bi bi-clock"></i> PENDIENTE</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <?php if (tienePermiso('ALIMENTOS', 'puede_editar')): ?>
                                <a href="<?= BASE_URL ?>/alimentos/resultados/<?= $m['id_muestra_alimento'] ?>" class="btn btn-outline-primary" title="Registrar / Ver Ensayos">
                                    <i class="bi bi-eyedropper"></i> Ensayos
                                </a>
                                <?php endif; ?>

                                <a href="<?= BASE_URL ?>/alimentos/ver-pdf/<?= $m['id_muestra_alimento'] ?>" class="btn btn-outline-success" title="Informe Oficial LCB-AMA-001">
                                    <i class="bi bi-file-earmark-pdf"></i> Reporte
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
