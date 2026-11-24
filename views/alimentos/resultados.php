<?php
/*
 * ============================================================================
 * VISTA: Registro de Resultados Analíticos de Alimentos (HU-28, Escenarios 2 y 3)
 * ============================================================================
 */
$tituloPagina = 'Ensayos Microbiológicos: ' . $muestra['nombre_producto'] . ' — LCB-AMA-' . str_pad($muestra['id_muestra_alimento'], 4, '0', STR_PAD_LEFT);
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold text-cefa-primary mb-0">
            <i class="bi bi-eyedropper"></i> Ensayos Microbiológicos de Alimentos
        </h2>
        <p class="text-muted mb-0">HU-28 · Digitación analítica contra parámetros normativos de catálogo y evaluación de conformidad</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/alimentos/ver-pdf/<?= $muestra['id_muestra_alimento'] ?>" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-pdf"></i> Ver Reporte LCB-AMA-001
        </a>
        <a href="<?= BASE_URL ?>/alimentos" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Volver a Muestras
        </a>
    </div>
</div>

<!-- Ficha Resumen de la Muestra -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <div class="row g-3 align-items-center">
            <div class="col-md-3">
                <span class="text-muted fs-8 text-uppercase d-block">Muestra Registrada</span>
                <strong class="font-monospace fs-6 text-cefa-primary">
                    LCB-AMA-<?= str_pad($muestra['id_muestra_alimento'], 4, '0', STR_PAD_LEFT) ?>
                </strong>
                <div class="fw-bold"><?= esc($muestra['nombre_producto']) ?></div>
                <small class="text-muted"><?= esc($muestra['nombre_tipo_producto']) ?></small>
            </div>
            <div class="col-md-3">
                <span class="text-muted fs-8 text-uppercase d-block">Lote & Marca</span>
                <div>Lote: <span class="badge bg-light text-dark border"><?= esc($muestra['lote']) ?></span></div>
                <div>Marca: <strong><?= esc($muestra['marca']) ?></strong></div>
                <small class="text-muted">Recepción: <?= date('d/m/Y', strtotime($muestra['fecha_recepcion'])) ?></small>
            </div>
            <div class="col-md-3">
                <span class="text-muted fs-8 text-uppercase d-block">Solicitante</span>
                <div class="fw-semibold"><?= esc($muestra['nombre_empresa']) ?></div>
                <?php if (!empty($muestra['numero_ficha'])): ?>
                    <small class="text-primary d-block">Ficha <?= esc($muestra['numero_ficha']) ?></small>
                <?php endif; ?>
                <small class="text-muted">Analista: <?= esc($muestra['analista_nombre']) ?></small>
            </div>
            <div class="col-md-3 text-center border-start">
                <span class="text-muted fs-8 text-uppercase d-block mb-1">Concepto Actual</span>
                <?php if ($muestra['concepto_aptitud'] === 'APTA'): ?>
                    <span class="badge bg-success fs-6"><i class="bi bi-check-circle-fill"></i> PRODUCTO APTO</span>
                <?php elseif ($muestra['concepto_aptitud'] === 'NO_APTA'): ?>
                    <span class="badge bg-danger fs-6"><i class="bi bi-x-circle-fill"></i> NO APTO</span>
                <?php else: ?>
                    <span class="badge bg-warning text-dark fs-6"><i class="bi bi-clock"></i> PENDIENTE</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Columna Izquierda: Formulario para Agregar Ensayo (HU-28 Escenario 2) -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold text-cefa-primary mb-0">
                    <i class="bi bi-plus-circle"></i> Registrar Resultado de Ensayo
                </h5>
                <small class="text-muted">Selección obligatoria de parámetro normativo (sin texto libre)</small>
            </div>
            <div class="card-body p-3">
                <form method="POST" action="<?= BASE_URL ?>/alimentos/resultados/<?= $muestra['id_muestra_alimento'] ?>" class="needs-validation" novalidate>
                    <?= campoCSRF() ?>

                    <!-- Parámetro Normativo (Select estricto) -->
                    <div class="mb-3">
                        <label for="id_parametro_normativo" class="form-label fw-semibold">
                            Parámetro Microbiológico <span class="text-danger">*</span>
                        </label>
                        <select name="id_parametro_normativo" id="id_parametro_normativo" class="form-select" required onchange="actualizarInfoParametro(this)">
                            <option value="">-- Seleccionar Parámetro --</option>
                            <?php foreach ($parametrosAlimentos as $pa): ?>
                                <option value="<?= $pa['id_parametro_normativo'] ?>"
                                        data-ref="<?= esc($pa['valor_referencia_texto'] ?? 'No especificado') ?>"
                                        data-norma="<?= esc($pa['numero_nombre_norma'] ?? 'Norma General') ?>"
                                        data-unidad="<?= esc($pa['simbolo_unidad']) ?>"
                                        data-min="<?= $pa['valor_minimo'] ?? '' ?>"
                                        data-max="<?= $pa['valor_maximo'] ?? '' ?>">
                                    <?= esc($pa['nombre_parametro']) ?> (<?= esc($pa['simbolo_unidad']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Seleccione el microorganismo o parámetro.</div>

                        <!-- Info dinámica del parámetro seleccionado -->
                        <div id="box-param-info" class="alert alert-light border fs-8 mt-2 d-none">
                            <div><strong>Norma Técnica:</strong> <span id="lbl-norma">—</span></div>
                            <div><strong>Límite Máximo Aceptable:</strong> <span id="lbl-ref" class="text-danger fw-bold">—</span></div>
                        </div>
                    </div>

                    <!-- Método de Ensayo -->
                    <div class="mb-3">
                        <label for="id_metodo" class="form-label fw-semibold">
                            Método de Análisis / Técnica <span class="text-danger">*</span>
                        </label>
                        <select name="id_metodo" id="id_metodo" class="form-select" required>
                            <option value="">-- Seleccionar Técnica --</option>
                            <?php foreach ($metodos as $m): ?>
                                <option value="<?= $m['id_metodo'] ?>">
                                    <?= esc($m['nombre_metodo']) ?> (<?= esc($m['codigo_norma_tecnica'] ?? 'Estándar') ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Seleccione el método aplicado.</div>
                    </div>

                    <!-- Resultado Numérico -->
                    <div class="mb-3">
                        <label for="resultado_numerico" class="form-label fw-semibold">
                            Valor Numérico <span class="text-muted small">(Para evaluación automática contra norma)</span>
                        </label>
                        <input type="number" step="0.01" min="0" name="resultado_numerico" id="resultado_numerico" class="form-control" placeholder="Ej: 0, 10, 250">
                        <div class="form-text">Si es ausencia de patógeno, digite 0.</div>
                    </div>

                    <!-- Resultado Reportado en Texto -->
                    <div class="mb-3">
                        <label for="resultado_texto" class="form-label fw-semibold">
                            Resultado Reportado Oficial <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="resultado_texto" id="resultado_texto" class="form-control" placeholder="Ej: < 10 UFC/g ó Ausencia/25g" required>
                        <div class="form-text">Texto exacto que aparecerá en el informe oficial LCB-AMA-001.</div>
                        <div class="invalid-feedback">El resultado reportado es obligatorio.</div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary bg-cefa-primary border-0">
                            <i class="bi bi-check2-circle"></i> Guardar Ensayo y Evaluar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Columna Derecha: Tabla de Ensayos Registrados y Conformidad Normativa (HU-28 Escenario 3) -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-cefa-primary mb-0">
                    <i class="bi bi-list-check"></i> Ensayos Realizados y Conformidad
                </h5>
                <span class="badge bg-secondary"><?= count($muestra['resultados'] ?? []) ?> registrados</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 fs-7">
                        <thead class="table-light">
                            <tr>
                                <th>Parámetro</th>
                                <th>Método</th>
                                <th>Resultado</th>
                                <th>Límite Normativo</th>
                                <th class="text-center">Evaluación</th>
                                <th class="text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($muestra['resultados'])): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="bi bi-hourglass-split fs-3 d-block mb-2"></i>
                                    Aún no se han registrado resultados microbiológicos para esta muestra.
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($muestra['resultados'] as $r): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?= esc($r['nombre_parametro']) ?></div>
                                        <small class="text-muted"><?= esc($r['numero_nombre_norma']) ?></small>
                                    </td>
                                    <td><small><?= esc($r['nombre_metodo']) ?></small></td>
                                    <td>
                                        <div class="fw-bold"><?= esc($r['resultado_texto']) ?></div>
                                        <?php if ($r['resultado_numerico'] !== null): ?>
                                            <small class="text-muted"><?= $r['resultado_numerico'] ?> <?= esc($r['simbolo_unidad']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="text-secondary"><?= esc($r['valor_referencia_texto'] ?? '—') ?></span>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($r['cumple_norma']): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                <i class="bi bi-check-circle"></i> CUMPLE
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger text-white">
                                                <i class="bi bi-x-circle"></i> NO CUMPLE
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if (tienePermiso('SOLICITUDES_EDICION', 'puede_crear')): ?>
                                        <a href="<?= BASE_URL ?>/solicitudes-edicion/crear?tipo=ALIMENTO&id=<?= $r['id_resultado_alimento'] ?>" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Solicitar corrección auditada (HU-29)">
                                            <i class="bi bi-pencil-square"></i> Corregir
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
            <div class="card-footer bg-light p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="small text-muted">
                        <i class="bi bi-shield-check text-cefa-sena"></i> 
                        El concepto de aptitud se actualiza automáticamente: cualquier no conformidad genera concepto <strong>NO APTO</strong>.
                    </div>
                    <?php if (!empty($muestra['resultados'])): ?>
                    <a href="<?= BASE_URL ?>/alimentos/ver-pdf/<?= $muestra['id_muestra_alimento'] ?>" class="btn btn-sm btn-success">
                        <i class="bi bi-file-earmark-check"></i> Emitir LCB-AMA-001
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function actualizarInfoParametro(select) {
    const opt = select.options[select.selectedIndex];
    const box = document.getElementById('box-param-info');
    if (!opt || !opt.value) {
        box.classList.add('d-none');
        return;
    }
    document.getElementById('lbl-norma').textContent = opt.dataset.norma || 'Norma General';
    document.getElementById('lbl-ref').textContent = opt.dataset.ref || 'No especificado';
    box.classList.remove('d-none');
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
