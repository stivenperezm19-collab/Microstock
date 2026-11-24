<?php
/*
 * ============================================================================
 * VISTA: Recepción de Muestra de Alimentos (HU-28, Escenario 1)
 * ============================================================================
 */
$tituloPagina = 'Recepción de Muestra de Alimento (LCB-AMA-001)';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-10">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-cefa-primary mb-0">
                    <i class="bi bi-inbox"></i> Recepción de Muestra de Alimento
                </h2>
                <p class="text-muted mb-0">HU-28 · Registro inicial para análisis microbiológico de productos terminados o en proceso</p>
            </div>
            <a href="<?= BASE_URL ?>/alimentos" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver a Muestras
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="<?= BASE_URL ?>/alimentos/crear" class="needs-validation" novalidate>
                    <?= campoCSRF() ?>

                    <!-- Sección 1: Identificación del Producto y Lote -->
                    <h5 class="fw-bold text-cefa-primary border-bottom pb-2 mb-3">
                        <i class="bi bi-tag"></i> 1. Identificación del Producto y Lote
                    </h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="id_producto" class="form-label fw-semibold">
                                Producto <span class="text-danger">*</span>
                            </label>
                            <select name="id_producto" id="id_producto" class="form-select" required>
                                <option value="">-- Seleccionar Producto --</option>
                                <?php foreach ($productos as $p): ?>
                                    <option value="<?= $p['id_producto'] ?>">
                                        <?= esc($p['nombre_producto']) ?> (Categoría: <?= esc($p['nombre_tipo_producto']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Por favor seleccione el producto a analizar.</div>
                        </div>

                        <div class="col-md-3">
                            <label for="lote" class="form-label fw-semibold">
                                Número de Lote <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="lote" id="lote" class="form-control" placeholder="Ej: LOT-2026-A1" required>
                            <div class="invalid-feedback">El número de lote es obligatorio.</div>
                        </div>

                        <div class="col-md-3">
                            <label for="marca" class="form-label fw-semibold">
                                Marca / Procedencia <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="marca" id="marca" class="form-control" value="CEFA" required>
                            <div class="form-text">CEFA (Producción institucional) o Comercial.</div>
                        </div>
                    </div>

                    <!-- Sección 2: Origen de la Muestra (Académica o Externa) -->
                    <h5 class="fw-bold text-cefa-primary border-bottom pb-2 mb-3">
                        <i class="bi bi-building"></i> 2. Solicitante y Origen
                    </h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="id_empresa" class="form-label fw-semibold">
                                Empresa / Solicitante / Cliente <span class="text-danger">*</span>
                            </label>
                            <select name="id_empresa" id="id_empresa" class="form-select" required>
                                <option value="">-- Seleccionar Solicitante --</option>
                                <?php foreach ($empresas as $emp): ?>
                                    <option value="<?= $emp['id_empresa'] ?>">
                                        <?= esc($emp['nombre_empresa']) ?> (NIT: <?= esc($emp['nit']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Seleccione la empresa o solicitante.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="id_ficha" class="form-label fw-semibold">
                                Ficha de Formación SENA <span class="text-muted small">(Si aplica - Práctica de aprendices)</span>
                            </label>
                            <select name="id_ficha" id="id_ficha" class="form-select">
                                <option value="">-- Ninguna / Muestra No Académica --</option>
                                <?php foreach ($fichas as $f): ?>
                                    <option value="<?= $f['id_ficha'] ?>">
                                        Ficha <?= esc($f['numero_ficha']) ?> — <?= esc($f['nombre_programa']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="id_usuario_instructor" class="form-label fw-semibold">
                                Instructor Técnico / Supervisor Responsable
                            </label>
                            <select name="id_usuario_instructor" id="id_usuario_instructor" class="form-select">
                                <option value="">-- Sin Instructor Asignado --</option>
                                <?php foreach ($instructores as $inst): ?>
                                    <option value="<?= $inst['id_usuario'] ?>">
                                        <?= esc($inst['nombre_completo']) ?> (<?= esc($inst['nombre_rol']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Analista Receptor</label>
                            <input type="text" class="form-control bg-light" value="<?= esc($_SESSION['usuario_nombre']) ?>" readonly>
                        </div>
                    </div>

                    <!-- Sección 3: Cronología y Fechas de Muestreo (HU-28 Reglas) -->
                    <h5 class="fw-bold text-cefa-primary border-bottom pb-2 mb-3">
                        <i class="bi bi-calendar-event"></i> 3. Fechas y Cronología del Muestreo
                    </h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label for="fecha_recepcion" class="form-label fw-semibold">
                                Fecha de Recepción <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="fecha_recepcion" id="fecha_recepcion" class="form-control" value="<?= date('Y-m-d') ?>" required>
                            <div class="invalid-feedback">Indique la fecha de recepción.</div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">
                                Fecha de Análisis <span class="badge bg-secondary">Automática</span>
                            </label>
                            <input type="date" class="form-control bg-light" value="<?= date('Y-m-d') ?>" readonly>
                            <div class="form-text">Asignada automáticamente por el sistema (hoy).</div>
                        </div>

                        <div class="col-md-3">
                            <label for="fecha_produccion" class="form-label fw-semibold">
                                Fecha de Producción
                            </label>
                            <input type="date" name="fecha_produccion" id="fecha_produccion" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label for="fecha_vencimiento" class="form-label fw-semibold">
                                Fecha de Vencimiento
                            </label>
                            <input type="date" name="fecha_vencimiento" id="fecha_vencimiento" class="form-control">
                            <div class="form-text">No puede ser anterior a la de producción.</div>
                        </div>
                    </div>

                    <!-- Sección 4: Parámetros Solicitados y Observaciones -->
                    <h5 class="fw-bold text-cefa-primary border-bottom pb-2 mb-3">
                        <i class="bi bi-chat-left-text"></i> 4. Solicitud y Observaciones
                    </h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="analisis_solicitados" class="form-label fw-semibold">Análisis Solicitados</label>
                            <input type="text" name="analisis_solicitados" id="analisis_solicitados" class="form-control" value="Microbiología completa (Recuento en placa, NMP y patógenos)">
                        </div>

                        <div class="col-md-6">
                            <label for="observaciones" class="form-label fw-semibold">Observaciones de Recepción</label>
                            <textarea name="observaciones" id="observaciones" class="form-control" rows="2" placeholder="Condiciones de empaque, refrigeración, integridad de la muestra..."></textarea>
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="<?= BASE_URL ?>/alimentos" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary bg-cefa-primary border-0 px-4">
                            <i class="bi bi-save"></i> Guardar Recepción y Pasar a Ensayos
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
