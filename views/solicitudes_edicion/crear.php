<?php
/*
 * ============================================================================
 * VISTA: Radicar Solicitud de Edición de Resultados (HU-29, Escenario 1)
 * ============================================================================
 */
$tituloPagina = 'Radicar Solicitud de Edición (HU-29)';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-cefa-primary mb-0">
                    <i class="bi bi-pencil-square"></i> Solicitud de Modificación de Resultado
                </h2>
                <p class="text-muted mb-0">HU-29 · Los analistas no pueden editar datos directamente; se requiere justificación técnica formal</p>
            </div>
            <a href="<?= BASE_URL ?>/solicitudes-edicion" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver a Solicitudes
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="<?= BASE_URL ?>/solicitudes-edicion/crear" class="needs-validation" novalidate>
                    <?= campoCSRF() ?>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="tipo_registro" class="form-label fw-semibold">
                                Tipo de Análisis / Matriz <span class="text-danger">*</span>
                            </label>
                            <select name="tipo_registro" id="tipo_registro" class="form-select" required>
                                <option value="AGUA" <?= ($tipo === 'AGUA') ? 'selected' : '' ?>>Agua Potable (Resultados In Situ / 48h)</option>
                                <option value="ALIMENTO" <?= ($tipo === 'ALIMENTO') ? 'selected' : '' ?>>Alimentos (Resultados Microbiológicos)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="id_resultado" class="form-label fw-semibold">
                                ID del Registro de Resultado <span class="text-danger">*</span>
                            </label>
                            <input type="number" min="1" name="id_resultado" id="id_resultado" class="form-control" value="<?= $idResultado > 0 ? $idResultado : '' ?>" required placeholder="Ej: 15">
                            <div class="invalid-feedback">Indique el identificador único del resultado.</div>
                        </div>
                    </div>

                    <?php if ($infoResultado): ?>
                    <div class="alert alert-info border mb-4">
                        <div class="row fs-7">
                            <div class="col-md-6">
                                <strong>Parámetro Normativo:</strong> <?= esc($infoResultado['nombre_parametro']) ?><br>
                                <strong>Unidad de Medida:</strong> <?= esc($infoResultado['simbolo_unidad']) ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Valor Actual en Base de Datos:</strong> 
                                <span class="badge bg-light text-danger border fs-7">
                                    <?= esc($infoResultado['resultado_texto'] ?: (string)$infoResultado['resultado_numerico']) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="mb-4">
                        <label for="valor_nuevo_propuesto" class="form-label fw-semibold">
                            Valor Nuevo Propuesto <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="valor_nuevo_propuesto" id="valor_nuevo_propuesto" class="form-control" placeholder="Ej: 7.20 ó < 10 UFC/g" required>
                        <div class="form-text">Digite el valor correcto que debe sustituir al registro actual una vez aprobado.</div>
                        <div class="invalid-feedback">El valor propuesto es obligatorio.</div>
                    </div>

                    <div class="mb-4">
                        <label for="motivo_solicitud" class="form-label fw-semibold">
                            Justificación Técnica / Causa del Error <span class="text-danger">*</span>
                        </label>
                        <textarea name="motivo_solicitud" id="motivo_solicitud" class="form-control" rows="4" placeholder="Describa detalladamente el error tipográfico, calibración, corrección de lectura en bitácora o razón técnica..." required></textarea>
                        <div class="invalid-feedback">La justificación técnica es obligatoria para garantizar la trazabilidad según las normas ISO/IEC 17025.</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="<?= BASE_URL ?>/solicitudes-edicion" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary bg-cefa-primary border-0 px-4">
                            <i class="bi bi-send"></i> Enviar Solicitud a Revisión
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
