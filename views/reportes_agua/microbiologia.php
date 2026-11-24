<?php $tituloPagina = 'Microbiología 48h — Reporte LCB-AP-' . str_pad($reporte['id_reporte_agua'], 4, '0', STR_PAD_LEFT); ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-9">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold text-cefa-primary mb-0">
                    <i class="bi bi-clock-history"></i> Resultados Microbiológicos (48 Horas de Incubación)
                </h3>
                <p class="text-muted small mb-0">HU-26 · Reporte LCB-AP-<?= str_pad($reporte['id_reporte_agua'], 4, '0', STR_PAD_LEFT) ?> · Conteo en UFC/100 mL por Filtración por Membrana</p>
            </div>
            <a href="<?= BASE_URL ?>/reportes-agua" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Volver a Reportes
            </a>
        </div>

        <!-- RESUMEN DE PARÁMETROS FISICOQUÍMICOS PRECARGADOS (HU-26 Escenario 1) -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-cefa-primary">
                    <i class="bi bi-check2-circle text-success"></i> Parámetros Físico-Químicos Precargados de Cadena de Custodia
                </span>
                <span class="badge bg-light text-dark border">Radicación #<?= str_pad($reporte['numero_radicacion'], 4, '0', STR_PAD_LEFT) ?></span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Parámetro</th>
                                <th>Método Analítico</th>
                                <th>Límites Res. 2115/2007</th>
                                <th class="text-center">Resultado In Situ</th>
                                <th class="text-center">Cumplimiento</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reporte['resultados_fq'] as $fq): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($fq['nombre_parametro']) ?></td>
                                <td><small class="text-muted"><?= esc($fq['nombre_metodo']) ?></small></td>
                                <td><small class="text-muted"><?= esc($fq['valor_referencia_texto']) ?></small></td>
                                <td class="text-center fw-bold"><?= $fq['resultado_numerico'] ?> <?= esc($fq['simbolo_unidad']) ?></td>
                                <td class="text-center">
                                    <?php if ($fq['cumple_norma']): ?>
                                        <span class="badge bg-success">Cumple</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Incumple</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- FORMULARIO DE CAPTURA MICROBIOLÓGICA TRAS 48H -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 fw-semibold">
                Digitación Microbiológica tras 48 Horas de Incubación
            </div>
            <div class="card-body p-4">
                <div class="alert alert-warning py-2 small mb-4">
                    <i class="bi bi-info-circle-fill"></i>
                    <strong>Criterio Normativo (Res. 2115 de 2007):</strong> El agua para consumo humano debe presentar un conteo estricto de <strong>0 UFC/100 mL</strong> para Coliformes Totales y <em>E. coli</em>. Cualquier valor igual o superior a 1 UFC/100 mL marcará el agua como <strong>NO APTA</strong>.
                </div>

                <form method="POST" action="<?= BASE_URL ?>/reportes-agua/microbiologia/<?= $reporte['id_reporte_agua'] ?>" class="needs-validation" novalidate>
                    <?= campoCSRF() ?>

                    <div class="row g-3 mb-4">
                        <?php foreach ($parametrosMicro as $pm): ?>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                <?= esc($pm['nombre_parametro']) ?> (<?= esc($pm['simbolo_unidad']) ?>) <span class="text-danger">*</span>
                            </label>
                            <input type="hidden" name="micro[<?= $pm['id_parametro_normativo'] ?>][id_metodo]" value="<?= $pm['id_metodo_defecto'] ?>">
                            <div class="input-group">
                                <input type="number" step="1" min="0" class="form-control"
                                       name="micro[<?= $pm['id_parametro_normativo'] ?>][valor]"
                                       placeholder="Conteo de colonias" required>
                                <span class="input-group-text"><?= esc($pm['simbolo_unidad']) ?></span>
                            </div>
                            <div class="form-text small text-muted">
                                Método: <?= esc($pm['nombre_metodo']) ?> · Límite: <?= esc($pm['valor_referencia_texto']) ?>
                            </div>
                        </div>
                        <?php endforeach; ?>

                        <div class="col-12">
                            <label for="observaciones_microbiologico" class="form-label fw-semibold">
                                Observaciones del Microbiólogo Industrial / Analista
                            </label>
                            <textarea name="observaciones_microbiologico" id="observaciones_microbiologico" class="form-control" rows="3"
                                      placeholder="Detalle de incubación a 35°C ± 0.5°C por 48 horas, características de las colonias, técnica empleada..."></textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= BASE_URL ?>/reportes-agua" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check2-all"></i> Guardar Microbiología y Emitir Concepto Técnico
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
