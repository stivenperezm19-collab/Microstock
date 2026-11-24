<?php $tituloPagina = 'Iniciar Reporte de Agua LCB-AP-003'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold text-cefa-primary mb-0">
                    <i class="bi bi-file-earmark-plus"></i> Iniciar Reporte Consolidado de Agua
                </h3>
                <p class="text-muted small mb-0">HU-26 · Integración con Cadena de Custodia y precarga automática de fisicoquímicos in situ</p>
            </div>
            <a href="<?= BASE_URL ?>/reportes-agua" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <form method="POST" action="<?= BASE_URL ?>/reportes-agua/crear" class="needs-validation" novalidate>
                    <?= campoCSRF() ?>

                    <div class="mb-3">
                        <label for="id_muestreo" class="form-label fw-semibold">
                            Toma de Muestra Registrada en Cadena de Custodia <span class="text-danger">*</span>
                        </label>
                        <select name="id_muestreo" id="id_muestreo" class="form-select" required>
                            <option value="">-- Seleccione Radicación de Muestreo --</option>
                            <?php 
                            $idMuestreoPre = (int)($_GET['id_muestreo'] ?? 0);
                            foreach ($tomasDisponibles as $t): 
                            ?>
                            <option value="<?= $t['id_muestreo'] ?>" <?= ($idMuestreoPre === (int)$t['id_muestreo']) ? 'selected' : '' ?>>
                                Rad. #<?= str_pad($t['numero_radicacion'], 4, '0', STR_PAD_LEFT) ?> —
                                <?= esc($t['nombre_punto']) ?> (<?= date('d/m/Y', strtotime($t['fecha_muestreo'])) ?> - <?= substr($t['hora_muestreo'], 0, 5) ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text small">Los parámetros medidos in situ (pH, cloro residual, color, temperatura) se integrarán automáticamente al informe.</div>
                        <div class="invalid-feedback">Seleccione la toma de muestra.</div>
                    </div>

                    <div class="mb-3">
                        <label for="id_empresa" class="form-label fw-semibold">
                            Empresa o Solicitante del Análisis <span class="text-danger">*</span>
                        </label>
                        <select name="id_empresa" id="id_empresa" class="form-select" required>
                            <?php foreach ($empresas as $emp): ?>
                            <option value="<?= $emp['id_empresa'] ?>" <?= $emp['es_interno_cefa'] ? 'selected' : '' ?>>
                                <?= esc($emp['nombre_empresa']) ?> (NIT: <?= esc($emp['nit']) ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Seleccione la empresa o solicitante.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alcance del Análisis Solicitado</label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="incluye_fisicoquimico" id="inc_fq" value="1" checked>
                                <label class="form-check-label" for="inc_fq">Análisis Físico-Químico</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="incluye_microbiologico" id="inc_mb" value="1" checked>
                                <label class="form-check-label" for="inc_mb">Análisis Microbiológico (48 Horas)</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="observaciones_fisicoquimico" class="form-label fw-semibold">
                            Observaciones Técnicas de la Etapa Físico-Química
                        </label>
                        <textarea name="observaciones_fisicoquimico" id="observaciones_fisicoquimico" class="form-control" rows="3"
                                  placeholder="Notas del Ingeniero Químico sobre turbidez, aspecto, estabilidad de cloro..."></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= BASE_URL ?>/reportes-agua" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary bg-cefa-primary border-0">
                            <i class="bi bi-arrow-right-circle"></i> Iniciar Reporte y Continuar
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
