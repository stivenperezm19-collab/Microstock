<?php $tituloPagina = 'Nueva Toma In Situ — Cadena de Custodia'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-10">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold text-cefa-primary mb-0">
                    <i class="bi bi-droplet"></i> Registro de Toma In Situ (Cadena de Custodia)
                </h3>
                <p class="text-muted small mb-0">HU-16 · Consecutivo continuo, parámetros cuantitativos y exclusión de columnas obsoletas</p>
            </div>
            <a href="<?= BASE_URL ?>/cadena-custodia" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/cadena-custodia/crear" class="needs-validation" novalidate>
            <?= campoCSRF() ?>

            <!-- 1. IDENTIFICACIÓN Y CONSECUTIVO AUTOMÁTICO -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 fw-semibold d-flex justify-content-between align-items-center">
                    <span>1. Datos Generales de la Muestra</span>
                    <span class="badge bg-cefa-primary fs-6 font-monospace">
                        Siguiente Radicación: #<?= str_pad($siguienteRadicacion, 4, '0', STR_PAD_LEFT) ?>
                    </span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="id_punto_toma" class="form-label fw-semibold">Punto de Toma de Agua <span class="text-danger">*</span></label>
                            <select name="id_punto_toma" id="id_punto_toma" class="form-select" required>
                                <option value="">-- Seleccione Punto de Muestreo --</option>
                                <?php foreach ($fuentes as $f): ?>
                                    <optgroup label="Fuente: <?= esc($f['nombre_fuente']) ?>">
                                        <?php
                                        $pts = (new FuenteToma($pdo))->listarPuntosPorFuente((int)$f['id_fuente_toma']);
                                        foreach ($pts as $p):
                                        ?>
                                        <option value="<?= $p['id_punto_toma'] ?>" data-od="<?= $p['requiere_oxigeno_disuelto'] ?>">
                                            <?= esc($p['nombre_punto']) ?> <?= $p['requiere_oxigeno_disuelto'] ? '(Requiere OD)' : '' ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Seleccione el punto de toma.</div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Tipo de Muestra</label>
                            <input type="text" name="tipo_muestra" class="form-control" value="PUNTUAL" readonly>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Método de Muestreo</label>
                            <input type="text" name="metodo_muestreo" class="form-control" value="MANUAL" readonly>
                        </div>

                        <div class="col-md-4">
                            <label for="temperatura_ambiente_c" class="form-label fw-semibold">
                                Temperatura Ambiente (°C) <span class="text-danger">*</span>
                            </label>
                            <input type="number" step="0.1" name="temperatura_ambiente_c" id="temperatura_ambiente_c"
                                   class="form-control" placeholder="Ej: 28.5" min="-10" max="60" required>
                            <div class="form-text small">Valor numérico estricto. Registre el clima en observaciones.</div>
                            <div class="invalid-feedback">Ingrese un valor numérico decimal válido (-10 a 60 °C).</div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Olor Detectado In Situ</label>
                            <div class="d-flex gap-4 pt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="olor_detectado" id="olor_no" value="0" checked>
                                    <label class="form-check-label" for="olor_no">No (Inodoro)</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="olor_detectado" id="olor_si" value="1">
                                    <label class="form-check-label" for="olor_si">Sí (Percibido)</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Recipientes / Análisis <span class="text-danger">*</span></label>
                            <div class="d-flex gap-3 pt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="aplica_fq" id="aplica_fq" value="1" checked>
                                    <label class="form-check-label small" for="aplica_fq">Envase Físico-Químico</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="aplica_mb" id="aplica_mb" value="1" checked>
                                    <label class="form-check-label small" for="aplica_mb">Envase Microbiológico</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. MEDICIONES Y PARÁMETROS CUANTITATIVOS IN SITU (HU-16) -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold text-cefa-primary mb-0">
                        2. Mediciones Cuantitativas In Situ
                    </h5>
                    <small class="text-muted">Parámetros medidos en el punto de captación (excluye definitivamente Caudal, GYA y Metales pesados)</small>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php foreach ($parametrosAgua as $p): ?>
                        <?php if ($p['tipo_analisis'] === 'FISICOQUIMICO'): ?>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">
                                <?= esc($p['nombre_parametro']) ?> (<?= esc($p['simbolo_unidad']) ?>)
                            </label>
                            <input type="hidden" name="param[<?= $p['id_parametro_normativo'] ?>][nombre]" value="<?= esc($p['nombre_parametro']) ?>">
                            <input type="hidden" name="param[<?= $p['id_parametro_normativo'] ?>][id_metodo]" value="<?= $p['id_metodo_defecto'] ?>">
                            <input type="hidden" name="param[<?= $p['id_parametro_normativo'] ?>][min]" value="<?= $p['valor_minimo'] ?? '' ?>">
                            <input type="hidden" name="param[<?= $p['id_parametro_normativo'] ?>][max]" value="<?= $p['valor_maximo'] ?? '' ?>">

                            <input type="number" step="any" class="form-control"
                                   name="param[<?= $p['id_parametro_normativo'] ?>][valor]"
                                   placeholder="Ref: <?= esc($p['valor_referencia_texto']) ?>">
                            <div class="form-text small text-muted">Método: <?= esc($p['nombre_metodo']) ?></div>
                        </div>
                        <?php endif; ?>
                        <?php endforeach; ?>

                        <!-- Campo para Oxígeno Disuelto (opcional para agua potable, requerido para geomembranas) -->
                        <div class="col-md-4" id="boxOxigenoDisuelto">
                            <label class="form-label fw-semibold small text-primary">
                                Oxígeno Disuelto — OD (mg/L)
                            </label>
                            <input type="number" step="0.01" class="form-control border-primary"
                                   name="oxigeno_disuelto" id="oxigeno_disuelto"
                                   placeholder="Obligatorio en geomembranas">
                            <div class="form-text small text-primary" id="odHelp">Opcional en agua potable; obligatorio en piscicultura.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. OBSERVACIONES DE CAMPO (CLIMA, ASPECTO) -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 fw-semibold">
                    3. Observaciones de Campo y Condiciones Climáticas
                </div>
                <div class="card-body">
                    <textarea name="observaciones_campo" class="form-control" rows="3"
                              placeholder="Registre aquí el estado del clima (Soleado, Nublado, Lluvioso), turbidez aparente, caudal visual o cualquier novedad del punto de toma..."></textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mb-5">
                <a href="<?= BASE_URL ?>/cadena-custodia" class="btn btn-outline-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary bg-cefa-primary border-0">
                    <i class="bi bi-check-circle"></i> Guardar Toma In Situ
                </button>
            </div>

        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectPunto = document.getElementById('id_punto_toma');
    const inputOD     = document.getElementById('oxigeno_disuelto');
    const odHelp      = document.getElementById('odHelp');

    selectPunto.addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        const requiereOD = selected.getAttribute('data-od') === '1';

        if (requiereOD) {
            inputOD.setAttribute('required', 'required');
            odHelp.innerText = '¡REQUERIDO! Este punto (geomembranas de piscicultura) exige medición de OD.';
            odHelp.classList.add('fw-bold');
        } else {
            inputOD.removeAttribute('required');
            odHelp.innerText = 'Opcional en agua potable; obligatorio en piscicultura.';
            odHelp.classList.remove('fw-bold');
        }
    });
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
