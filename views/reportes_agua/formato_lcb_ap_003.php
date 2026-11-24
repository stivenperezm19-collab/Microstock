<?php
/*
 * ============================================================================
 * FORMATO INSTITUCIONAL OFICIAL LCB-AP-003 (HU-26, HU-27)
 * ============================================================================
 * Informe de Ensayo - Análisis de Calidad de Agua para Consumo Humano
 * Versión 02 · CEFA SENA Regional Huila · Res. 2115 de 2007
 * Soporta emisión flexible:
 * - $tipo === 'solo_fq' (Solo fisicoquímicos in situ y firma de Ing. Químico)
 * - $tipo === 'completo' (Fisicoquímicos + Microbiología 48h + Doble firma)
 * ============================================================================
 */
$esSoloFQ = ($tipo === 'solo_fq');
$subtituloTipo = $esSoloFQ ? 'INFORME PARCIAL (SOLO FISICOQUÍMICO)' : 'INFORME COMPLETO (FISICOQUÍMICO Y MICROBIOLÓGICO)';
$tituloPagina = "LCB-AP-" . str_pad($reporte['id_reporte_agua'], 4, '0', STR_PAD_LEFT) . " — Informe de Ensayo de Agua";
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
            <h4 class="fw-bold text-cefa-primary mb-0">Emisión Oficial de Informe LCB-AP-003</h4>
            <span class="badge <?= $esSoloFQ ? 'bg-primary' : 'bg-success' ?> fs-7">
                <?= esc($subtituloTipo) ?>
            </span>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary bg-cefa-primary border-0">
                <i class="bi bi-printer"></i> Imprimir / Guardar PDF
            </button>
            <a href="<?= BASE_URL ?>/reportes-agua" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver a Reportes
            </a>
        </div>
    </div>

    <!-- DOCUMENTO OFICIAL LCB-AP-003 -->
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
                <div class="small text-dark fw-bold">COMPLEJO DE CIENCIAS BÁSICAS · LABORATORIO DE CONTROL DE CALIDAD DE AGUAS</div>
                <div class="badge bg-dark mt-1 text-uppercase">FORMATO LCB-AP-003 · INFORME DE ENSAYO DE AGUA POTABLE</div>
            </div>
            <div class="col-3 text-end border-start">
                <div class="border p-2 rounded bg-light text-center">
                    <span class="text-muted d-block fs-8">Informe No.</span>
                    <strong class="font-monospace fs-6 text-cefa-primary">LCB-AP-<?= str_pad($reporte['id_reporte_agua'], 4, '0', STR_PAD_LEFT) ?></strong>
                    <div class="text-muted fs-8 mt-1">Radicación Toma:</div>
                    <strong class="font-monospace text-dark">#<?= str_pad($reporte['numero_radicacion'], 4, '0', STR_PAD_LEFT) ?></strong>
                </div>
            </div>
        </div>

        <!-- Información de Identificación del Muestreo y Cliente -->
        <div class="card bg-light border mb-4">
            <div class="card-body p-3">
                <div class="row g-2 fs-7">
                    <div class="col-md-6">
                        <strong>Empresa / Solicitante:</strong> <?= esc($reporte['nombre_empresa']) ?><br>
                        <strong>NIT / Identificación:</strong> <?= esc($reporte['empresa_nit']) ?><br>
                        <strong>Municipio / Dirección:</strong> <?= esc($reporte['empresa_municipio']) ?> — <?= esc($reporte['empresa_direccion'] ?? 'Sede CEFA') ?>
                    </div>
                    <div class="col-md-6">
                        <strong>Punto de Muestreo:</strong> <?= esc($reporte['nombre_punto']) ?> (<?= esc($reporte['ubicacion_especifica'] ?? 'Red de distribución') ?>)<br>
                        <strong>Fuente de Abastecimiento:</strong> <?= esc($reporte['nombre_fuente']) ?><br>
                        <strong>Fecha y Hora de Muestreo:</strong> <?= date('d/m/Y', strtotime($reporte['fecha_muestreo'])) ?> a las <?= substr($reporte['hora_muestreo'], 0, 5) ?><br>
                        <strong>Fecha de Emisión:</strong> <?= date('d/m/Y', strtotime($reporte['fecha_reporte'])) ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- 1. BLOQUE DE PARÁMETROS FISICOQUÍMICOS (In Situ y Laboratorio) -->
        <h6 class="fw-bold text-cefa-primary border-bottom pb-1 mb-2">
            <i class="bi bi-thermometer-half"></i> 1. CARACTERÍSTICAS FÍSICAS Y QUÍMICAS (IN SITU / RES. 2115 DE 2007)
        </h6>
        <div class="table-responsive mb-3">
            <table class="table table-bordered table-sm align-middle fs-7 mb-0">
                <thead class="table-light text-center text-uppercase">
                    <tr>
                        <th>Parámetro</th>
                        <th>Método de Ensayo</th>
                        <th>Unidad</th>
                        <th>Resultado Obtenido</th>
                        <th>Valor Máx. Aceptable / Rango Normativo</th>
                        <th>Evaluación</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reporte['resultados_fq'])): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">No hay registros fisicoquímicos en esta muestra.</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($reporte['resultados_fq'] as $fq): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($fq['nombre_parametro']) ?></td>
                            <td><small><?= esc($fq['nombre_metodo']) ?></small></td>
                            <td class="text-center"><?= esc($fq['simbolo_unidad']) ?></td>
                            <td class="text-center fw-bold">
                                <?= $fq['resultado_numerico'] !== null ? $fq['resultado_numerico'] : esc($fq['resultado_texto']) ?>
                            </td>
                            <td class="text-center text-muted">
                                <?= esc($fq['valor_referencia_texto'] ?? '—') ?>
                            </td>
                            <td class="text-center">
                                <?php if ($fq['cumple_norma']): ?>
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

        <?php if (!empty($reporte['observaciones_fisicoquimico'])): ?>
        <p class="fs-7 text-muted mb-3">
            <strong>Observaciones Fisicoquímicas:</strong> <?= esc($reporte['observaciones_fisicoquimico']) ?>
        </p>
        <?php endif; ?>

        <!-- 2. BLOQUE MICROBIOLÓGICO (48 HORAS DE INCUBACIÓN) -->
        <h6 class="fw-bold text-cefa-primary border-bottom pb-1 mb-2 mt-2">
            <i class="bi bi-virus"></i> 2. CARACTERÍSTICAS MICROBIOLÓGICAS (INCUBACIÓN 48 HORAS / RES. 2115 DE 2007)
        </h6>

        <?php if ($esSoloFQ): ?>
        <div class="alert alert-secondary fs-7 py-2 mb-3">
            <i class="bi bi-info-circle"></i> <strong>Nota Técnica:</strong> Ensayos microbiológicos excluidos en este formato o en período de incubación activa. Este documento certifica únicamente el bloque fisicoquímico in situ.
        </div>
        <?php else: ?>
        <div class="table-responsive mb-3">
            <table class="table table-bordered table-sm align-middle fs-7 mb-0">
                <thead class="table-light text-center text-uppercase">
                    <tr>
                        <th>Microorganismo Evaluado</th>
                        <th>Técnica de Cultivo / Método</th>
                        <th>Unidad</th>
                        <th>Resultado Obtenido</th>
                        <th>Valor Admisible (Res. 2115/07)</th>
                        <th>Evaluación</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reporte['resultados_mb'])): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">Resultados microbiológicos no registrados.</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($reporte['resultados_mb'] as $mb): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($mb['nombre_parametro']) ?></td>
                            <td><small><?= esc($mb['nombre_metodo']) ?></small></td>
                            <td class="text-center"><?= esc($mb['simbolo_unidad']) ?></td>
                            <td class="text-center fw-bold">
                                <?= $mb['resultado_numerico'] !== null ? $mb['resultado_numerico'] : esc($mb['resultado_texto']) ?>
                            </td>
                            <td class="text-center text-muted">
                                <?= esc($mb['valor_referencia_texto'] ?? '0 UFC/100 mL') ?>
                            </td>
                            <td class="text-center">
                                <?php if ($mb['cumple_norma']): ?>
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

        <?php if (!empty($reporte['observaciones_microbiologico'])): ?>
        <p class="fs-7 text-muted mb-3">
            <strong>Observaciones Microbiológicas:</strong> <?= esc($reporte['observaciones_microbiologico']) ?>
        </p>
        <?php endif; ?>
        <?php endif; ?>

        <!-- 3. CONCEPTO TÉCNICO Y DICTAMEN DE APTITUD -->
        <div class="border rounded p-3 mb-4 bg-light">
            <h6 class="fw-bold mb-2">DICTAMEN TÉCNICO DE CONFORMIDAD:</h6>
            <?php if ($esSoloFQ): ?>
                <div class="alert alert-info mb-0 fs-7">
                    <strong>CONCEPTO FISICOQUÍMICO:</strong> Los parámetros analizados in situ cumplen con los rangos operativos de la Resolución 2115 de 2007. Este dictamen parcial no certifica aptitud para consumo humano hasta tanto se verifiquen los análisis microbiológicos de 48 horas.
                </div>
            <?php else: ?>
                <?php if ($reporte['concepto_aptitud'] === 'APTA'): ?>
                <div class="alert alert-success mb-0 fs-7">
                    <strong><i class="bi bi-check-circle-fill"></i> AGUA APTA PARA CONSUMO HUMANO:</strong> La muestra analizada cumple a satisfacción con los valores máximos aceptables fisicoquímicos y microbiológicos establecidos en la Resolución 2115 de 2007 (MinProtección Social - MinAmbiente).
                </div>
                <?php elseif ($reporte['concepto_aptitud'] === 'NO_APTA'): ?>
                <div class="alert alert-danger mb-0 fs-7">
                    <strong><i class="bi bi-exclamation-triangle-fill"></i> AGUA NO APTA PARA CONSUMO HUMANO:</strong> La muestra analizada <u>NO CUMPLE</u> con los estándares sanitarios requeridos bajo la Resolución 2115 de 2007 por presentar no conformidades microbiológicas o fisicoquímicas que constituyen riesgo para la salud humana.
                </div>
                <?php else: ?>
                <div class="alert alert-warning mb-0 fs-7">
                    <strong>CONCEPTO PENDIENTE:</strong> Se encuentra pendiente la consolidación de resultados analíticos.
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- 4. BLOQUE DE FIRMAS AUTORIZADAS -->
        <div class="row pt-4 mt-2 text-center fs-7">
            <div class="<?= $esSoloFQ ? 'col-12' : 'col-6' ?>">
                <div class="border-top border-dark mx-4 pt-2">
                    <strong><?= esc($reporte['ing_quimico_nombre'] ?? 'Ing. Químico Responsable') ?></strong>
                    <div class="text-muted small"><?= esc($reporte['ing_quimico_cargo'] ?? 'Responsable de Ensayos Fisicoquímicos') ?></div>
                    <div class="fs-8 text-secondary">Complejo de Ciencias Básicas · CEFA SENA</div>
                </div>
            </div>

            <?php if (!$esSoloFQ): ?>
            <div class="col-6">
                <div class="border-top border-dark mx-4 pt-2">
                    <strong><?= esc($reporte['microbiologo_nombre'] ?? 'Microbiólogo Industrial') ?></strong>
                    <div class="text-muted small"><?= esc($reporte['microbiologo_cargo'] ?? 'Responsable de Microbiología Sanitaria') ?></div>
                    <div class="fs-8 text-secondary">Complejo de Ciencias Básicas · CEFA SENA</div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Pie de página institucional -->
        <div class="text-center text-muted fs-8 mt-4 pt-3 border-top">
            Documento emitido por el Sistema de Información MicroStoc CEFA · Centro de Formación Agroindustrial La Angostura · SENA Regional Huila.
        </div>

    </div>

</div>

</body>
</html>
