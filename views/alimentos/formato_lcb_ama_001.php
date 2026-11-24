<?php
/*
 * ============================================================================
 * FORMATO INSTITUCIONAL OFICIAL LCB-AMA-001 (HU-28, RF-22)
 * ============================================================================
 * Informe de Ensayo - Análisis Microbiológico de Alimentos
 * Versión 02 · CEFA SENA Regional Huila
 * Certificación de inocuidad según Res. 1804/1986, Res. 12186/1991 y afines.
 * ============================================================================
 */
$tituloPagina = "LCB-AMA-" . str_pad($muestra['id_muestra_alimento'], 4, '0', STR_PAD_LEFT) . " — Informe de Ensayo Microbiológico de Alimentos";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($tituloPagina) ?></title>
    <link rel="icon" type="image/png" href="<?= asset('images/logo_microbiologia.png') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/styles.css">
</head>
<body class="bg-light">

<div class="container py-4">

    <!-- Barra de acciones en pantalla (oculta en impresión) -->
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h4 class="fw-bold text-cefa-primary mb-0">Emisión Oficial de Informe LCB-AMA-001</h4>
            <span class="badge bg-success fs-7">Microbiología de Alimentos</span>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary bg-cefa-primary border-0">
                <i class="bi bi-printer"></i> Imprimir / Guardar PDF
            </button>
            <a href="<?= BASE_URL ?>/alimentos/resultados/<?= $muestra['id_muestra_alimento'] ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver a Ensayos
            </a>
        </div>
    </div>

    <!-- DOCUMENTO OFICIAL LCB-AMA-001 -->
    <div class="card border border-2 border-dark bg-white p-4 shadow-sm">

        <!-- Encabezado Oficial Institucional -->
        <div class="row align-items-center border-bottom border-2 border-dark pb-3 mb-3">
            <div class="col-2 text-center border-end">
                <img src="<?= asset('images/logo_microbiologia.png') ?>" alt="Logo SENA CEFA" class="img-fluid" style="max-height: 58px; max-width: 65px; object-fit: contain;">
                <div class="fw-bold fs-8 text-uppercase mt-1 text-muted">SENA CEFA</div>
            </div>
            <div class="col-7 text-center">
                <h5 class="fw-bold text-uppercase mb-1 text-cefa-primary">SERVICIO NACIONAL DE APRENDIZAJE — SENA</h5>
                <h6 class="fw-semibold text-secondary mb-1">Centro de Formación Agroindustrial «La Angostura» (CEFA)</h6>
                <div class="small text-dark fw-bold">COMPLEJO DE CIENCIAS BÁSICAS · LABORATORIO DE MICROBIOLOGÍA DE ALIMENTOS</div>
                <div class="badge bg-dark mt-1 text-uppercase">FORMATO LCB-AMA-001 · INFORME DE ENSAYO MICROBIOLÓGICO DE ALIMENTOS</div>
            </div>
            <div class="col-3 text-end border-start">
                <div class="border p-2 rounded bg-light text-center">
                    <span class="text-muted d-block fs-8">Informe No.</span>
                    <strong class="font-monospace fs-6 text-cefa-primary">LCB-AMA-<?= str_pad($muestra['id_muestra_alimento'], 4, '0', STR_PAD_LEFT) ?></strong>
                    <div class="text-muted fs-8 mt-1">Lote:</div>
                    <strong class="font-monospace text-dark"><?= esc($muestra['lote']) ?></strong>
                </div>
            </div>
        </div>

        <!-- Información de Identificación de la Muestra y Solicitante -->
        <div class="card bg-light border mb-4">
            <div class="card-body p-3">
                <div class="row g-2 fs-7">
                    <div class="col-md-6">
                        <strong>Producto Analizado:</strong> <?= esc($muestra['nombre_producto']) ?><br>
                        <strong>Categoría / Tipo:</strong> <?= esc($muestra['nombre_tipo_producto']) ?><br>
                        <strong>Marca / Procedencia:</strong> <?= esc($muestra['marca']) ?><br>
                        <strong>Número de Lote:</strong> <?= esc($muestra['lote']) ?><br>
                        <?php if (!empty($muestra['numero_ficha'])): ?>
                            <strong>Origen Formación SENA:</strong> Ficha <?= esc($muestra['numero_ficha']) ?> — <?= esc($muestra['nombre_programa']) ?><br>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <strong>Empresa / Solicitante:</strong> <?= esc($muestra['nombre_empresa']) ?> (NIT: <?= esc($muestra['empresa_nit']) ?>)<br>
                        <strong>Municipio / Sede:</strong> <?= esc($muestra['empresa_municipio'] ?? 'Campoalegre, Huila') ?><br>
                        <strong>Fecha de Recepción:</strong> <?= date('d/m/Y', strtotime($muestra['fecha_recepcion'])) ?><br>
                        <strong>Fecha de Análisis:</strong> <?= date('d/m/Y', strtotime($muestra['fecha_analisis'])) ?><br>
                        <?php if (!empty($muestra['fecha_produccion'])): ?>
                            <strong>Fecha de Producción:</strong> <?= date('d/m/Y', strtotime($muestra['fecha_produccion'])) ?> | 
                        <?php endif; ?>
                        <?php if (!empty($muestra['fecha_vencimiento'])): ?>
                            <strong>Vencimiento:</strong> <?= date('d/m/Y', strtotime($muestra['fecha_vencimiento'])) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla Oficial de Ensayos Microbiológicos -->
        <h6 class="fw-bold text-cefa-primary border-bottom pb-1 mb-2">
            <i class="bi bi-shield-check"></i> RESULTADOS DE ENSAYOS MICROBIOLÓGICOS (CRITERIOS DE ACEPTACIÓN)
        </h6>
        <div class="table-responsive mb-3">
            <table class="table table-bordered table-sm align-middle fs-7 mb-0">
                <thead class="table-light text-center text-uppercase">
                    <tr>
                        <th>Microorganismo / Parámetro</th>
                        <th>Método de Ensayo</th>
                        <th>Norma de Referencia</th>
                        <th>Resultado Obtenido</th>
                        <th>Límite Máximo Aceptable</th>
                        <th>Evaluación</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($muestra['resultados'])): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No se han registrado resultados microbiológicos para esta muestra.</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($muestra['resultados'] as $r): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($r['nombre_parametro']) ?></td>
                            <td><small><?= esc($r['nombre_metodo']) ?></small></td>
                            <td class="text-center"><small class="text-muted"><?= esc($r['numero_nombre_norma']) ?></small></td>
                            <td class="text-center fw-bold">
                                <?= esc($r['resultado_texto']) ?>
                            </td>
                            <td class="text-center text-secondary">
                                <?= esc($r['valor_referencia_texto'] ?? '—') ?>
                            </td>
                            <td class="text-center">
                                <?php if ($r['cumple_norma']): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">CUMPLE</span>
                                <?php else: ?>
                                    <span class="badge bg-danger text-white">NO CUMPLE</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (!empty($muestra['observaciones'])): ?>
        <p class="fs-7 text-muted mb-3">
            <strong>Observaciones Generales de la Muestra:</strong> <?= esc($muestra['observaciones']) ?>
        </p>
        <?php endif; ?>

        <!-- Dictamen Oficial de Aptitud Sanitaria -->
        <div class="border rounded p-3 mb-4 bg-light">
            <h6 class="fw-bold mb-2">DICTAMEN TÉCNICO DE CONFORMIDAD SANITARIA:</h6>
            <?php if ($muestra['concepto_aptitud'] === 'APTA'): ?>
                <div class="alert alert-success mb-0 fs-7">
                    <strong><i class="bi bi-check-circle-fill"></i> PRODUCTO APTO PARA CONSUMO HUMANO:</strong>
                    La muestra analizada CUMPLE satisfactoriamente con la totalidad de los criterios y especificaciones microbiológicas establecidas en la normatividad sanitaria vigente para este grupo de alimentos.
                </div>
            <?php elseif ($muestra['concepto_aptitud'] === 'NO_APTA'): ?>
                <div class="alert alert-danger mb-0 fs-7">
                    <strong><i class="bi bi-exclamation-triangle-fill"></i> PRODUCTO NO APTO PARA CONSUMO HUMANO:</strong>
                    La muestra analizada <u>NO CUMPLE</u> con los criterios microbiológicos admisibles debido a la presencia o recuento excesivo de microorganismos indicadores o patógenos que comprometen la inocuidad alimentaria.
                </div>
            <?php else: ?>
                <div class="alert alert-warning mb-0 fs-7">
                    <strong>CONCEPTO PENDIENTE:</strong> La muestra no cuenta aún con evaluación analítica final.
                </div>
            <?php endif; ?>
        </div>

        <!-- Bloque de Firmas Autorizadas -->
        <div class="row pt-4 mt-2 text-center fs-7">
            <div class="col-6">
                <div class="border-top border-dark mx-4 pt-2">
                    <strong><?= esc($muestra['analista_nombre']) ?></strong>
                    <div class="text-muted small"><?= esc($muestra['analista_cargo'] ?? 'Analista de Microbiología de Alimentos') ?></div>
                    <div class="fs-8 text-secondary">Complejo de Ciencias Básicas · CEFA SENA</div>
                </div>
            </div>
            <div class="col-6">
                <div class="border-top border-dark mx-4 pt-2">
                    <strong><?= esc($muestra['instructor_nombre'] ?? 'Líder Técnico de Laboratorio') ?></strong>
                    <div class="text-muted small"><?= esc($muestra['instructor_cargo'] ?? 'Instructor / Responsable Técnico') ?></div>
                    <div class="fs-8 text-secondary">Complejo de Ciencias Básicas · CEFA SENA</div>
                </div>
            </div>
        </div>

        <!-- Pie de página institucional -->
        <div class="text-center text-muted fs-8 mt-4 pt-3 border-top">
            Documento emitido por el Sistema de Información MicroStoc CEFA · Centro de Formación Agroindustrial La Angostura · SENA Regional Huila.
        </div>

    </div>

</div>

</body>
</html>
