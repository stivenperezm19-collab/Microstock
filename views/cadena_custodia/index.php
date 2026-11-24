<?php $tituloPagina = 'Cadena de Custodia — Agua In Situ'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php $activoTabAgua = 'cadena'; require __DIR__ . '/../layouts/_tabs_aguas.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold text-cefa-primary mb-0">
            <i class="bi bi-clipboard-data"></i> Cadena de Custodia — Agua In Situ
        </h2>
        <p class="text-muted mb-0">HU-16, RF-19 · Registro de tomas en campo con consecutivo continuo y mediciones in situ</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/cadena-custodia/diaria-pdf?fecha=<?= urlencode($_GET['fecha'] ?? date('Y-m-d')) ?>" class="btn btn-outline-primary">
            <i class="bi bi-printer"></i> Consolidado del Día (PDF)
        </a>
        <?php if (tienePermiso('CADENA_CUSTODIA', 'puede_crear')): ?>
        <a href="<?= BASE_URL ?>/cadena-custodia/crear" class="btn btn-primary bg-cefa-primary border-0">
            <i class="bi bi-plus-circle"></i> Nueva Toma In Situ
        </a>
        <?php endif; ?>
    </div>
</div>

<!-- Filtros de fecha y punto -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-2">
        <form method="GET" action="<?= BASE_URL ?>/cadena-custodia" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Fecha de Muestreo</label>
                <input type="date" name="fecha" class="form-control form-control-sm"
                       value="<?= esc($filtros['fecha'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Punto de Toma</label>
                <select name="id_punto_toma" class="form-select form-select-sm">
                    <option value="">Todos los puntos</option>
                    <?php foreach ($fuentes as $f): ?>
                        <optgroup label="<?= esc($f['nombre_fuente']) ?>">
                            <?php
                            $pts = (new FuenteToma($pdo))->listarPuntosPorFuente((int)$f['id_fuente_toma']);
                            foreach ($pts as $p):
                            ?>
                            <option value="<?= $p['id_punto_toma'] ?>" <?= ($filtros['id_punto_toma'] ?? '') == $p['id_punto_toma'] ? 'selected' : '' ?>>
                                <?= esc($p['nombre_punto']) ?>
                            </option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary bg-cefa-primary border-0">
                    <i class="bi bi-filter"></i> Filtrar
                </button>
                <a href="<?= BASE_URL ?>/cadena-custodia" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x-circle"></i> Limpiar
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de tomas -->
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center">Radicación</th>
                    <th>Fuente / Punto de Toma</th>
                    <th>Fecha y Hora</th>
                    <th>Muestreador</th>
                    <th class="text-center">T° Ambiente</th>
                    <th class="text-center">Análisis Solicitados</th>
                    <th class="text-center">Estado Reporte</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tomas)): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        No se encontraron tomas registradas con los filtros aplicados.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($tomas as $t): ?>
                    <tr>
                        <td class="text-center">
                            <span class="badge bg-cefa-primary fs-6 font-monospace">
                                #<?= str_pad($t['numero_radicacion'], 4, '0', STR_PAD_LEFT) ?>
                            </span>
                        </td>
                        <td>
                            <div class="fw-semibold text-cefa-primary"><?= esc($t['nombre_punto']) ?></div>
                            <small class="text-muted"><?= esc($t['nombre_fuente']) ?> (<?= esc($t['tipo_muestra']) ?>)</small>
                        </td>
                        <td>
                            <div class="small fw-semibold"><?= date('d/m/Y', strtotime($t['fecha_muestreo'])) ?></div>
                            <small class="text-muted"><?= substr($t['hora_muestreo'], 0, 5) ?></small>
                        </td>
                        <td>
                            <small class="fw-semibold d-block"><?= esc($t['muestreador_nombre']) ?></small>
                            <small class="text-muted"><?= esc($t['muestreador_cargo'] ?? '') ?></small>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border"><?= $t['temperatura_ambiente_c'] ?> °C</span>
                        </td>
                        <td class="text-center">
                            <?php if ($t['aplica_fq']): ?>
                                <span class="badge bg-info text-dark">Fisicoquímico</span>
                            <?php endif; ?>
                            <?php if ($t['aplica_mb']): ?>
                                <span class="badge bg-warning text-dark">Microbiológico</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($t['tiene_reporte']): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-check-circle"></i> En Reporte LCB</span>
                            <?php else: ?>
                                <?php if (tienePermiso('REPORTES_AGUA', 'puede_crear')): ?>
                                <a href="<?= BASE_URL ?>/reportes-agua/crear?id_muestreo=<?= $t['id_muestreo'] ?>" class="btn btn-sm btn-outline-primary py-0 px-2" title="Generar Informe Oficial LCB-AP-003">
                                    <i class="bi bi-file-earmark-plus"></i> Generar Reporte
                                </a>
                                <?php else: ?>
                                <span class="badge bg-secondary-subtle text-secondary border">Sin Reporte</span>
                                <?php endif; ?>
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
