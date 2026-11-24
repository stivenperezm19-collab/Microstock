<?php $tituloPagina = 'Cadena de Custodia Diaria — ' . $fecha; ?>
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

    <!-- Barra de control en pantalla -->
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h4 class="fw-bold text-cefa-primary mb-0">Consolidación Diaria de Cadena de Custodia (HU-27)</h4>
            <p class="text-muted small mb-0">Fecha de Muestreo: <strong><?= date('d/m/Y', strtotime($fecha)) ?></strong></p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary bg-cefa-primary border-0">
                <i class="bi bi-printer"></i> Imprimir / Guardar PDF
            </button>
            <a href="<?= BASE_URL ?>/cadena-custodia" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <!-- FORMATO OFICIAL INSTITUCIONAL PARA IMPRESIÓN -->
    <div class="card border border-2 border-dark bg-white p-4 shadow-sm">

        <!-- Encabezado Institucional -->
        <div class="row align-items-center border-bottom pb-3 mb-3">
            <div class="col-2 text-center">
                <img src="<?= asset('images/logo_microbiologia.png') ?>" alt="Logo Microbiología" class="img-fluid" style="max-height: 55px; max-width: 65px; object-fit: contain;">
                <div class="fw-bold fs-8 text-uppercase mt-1 text-muted">SENA CEFA</div>
            </div>
            <div class="col-8 text-center">
                <h5 class="fw-bold text-uppercase mb-1 text-cefa-primary">SENA — Centro de Formación Agroindustrial «La Angostura» (CEFA)</h5>
                <h6 class="fw-semibold text-muted mb-0">Complejo de Ciencias Básicas · Laboratorio de Fisicoquímica y Microbiología</h6>
                <div class="small fw-bold mt-1 text-dark">ACTA DE CADENA DE CUSTODIA Y TOMAS DE MUESTRA DE AGUA IN SITU</div>
            </div>
            <div class="col-2 text-end small">
                <div class="border p-1 rounded bg-light text-center">
                    <span class="text-muted d-block fs-8">Fecha:</span>
                    <strong><?= date('d/m/Y', strtotime($fecha)) ?></strong>
                </div>
            </div>
        </div>

        <?php if (empty($tomas)): ?>
        <div class="alert alert-warning text-center py-4 my-4">
            No existen tomas de agua in situ registradas para la fecha <?= date('d/m/Y', strtotime($fecha)) ?>.
        </div>
        <?php else: ?>
        <!-- Tabla Consolidada Diaria de Tomas -->
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-sm align-middle fs-7 mb-0">
                <thead class="table-light text-center text-uppercase">
                    <tr>
                        <th rowspan="2">No. Rad.</th>
                        <th rowspan="2">Punto de Muestreo</th>
                        <th rowspan="2">Hora</th>
                        <th colspan="6">Parámetros Fisicoquímicos In Situ</th>
                        <th rowspan="2">Olor</th>
                        <th rowspan="2">Muestreador</th>
                        <th rowspan="2">Observaciones de Campo</th>
                    </tr>
                    <tr>
                        <th>T° Amb (°C)</th>
                        <th>T° Mues (°C)</th>
                        <th>pH</th>
                        <th>Cloro Lib (mg/L)</th>
                        <th>Color (UPC)</th>
                        <th>Cond (µS/cm)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tomas as $t): ?>
                    <tr>
                        <td class="text-center fw-bold font-monospace">#<?= str_pad($t['numero_radicacion'], 4, '0', STR_PAD_LEFT) ?></td>
                        <td>
                            <strong><?= esc($t['nombre_punto']) ?></strong>
                            <small class="text-muted d-block"><?= esc($t['nombre_fuente']) ?></small>
                        </td>
                        <td class="text-center"><?= substr($t['hora_muestreo'], 0, 5) ?></td>
                        <td class="text-center"><?= $t['temperatura_ambiente_c'] ?></td>
                        <td class="text-center"><?= $t['parametros_map']['Temperatura de Muestra'] ?? '—' ?></td>
                        <td class="text-center fw-semibold"><?= $t['parametros_map']['pH'] ?? '—' ?></td>
                        <td class="text-center fw-semibold"><?= $t['parametros_map']['Cloro Residual Libre'] ?? '—' ?></td>
                        <td class="text-center"><?= $t['parametros_map']['Color Aparente'] ?? '—' ?></td>
                        <td class="text-center"><?= $t['parametros_map']['Conductividad'] ?? '—' ?></td>
                        <td class="text-center"><?= $t['olor_detectado'] ? 'Sí' : 'No' ?></td>
                        <td><small><?= esc($t['muestreador_nombre']) ?></small></td>
                        <td><small class="text-muted"><?= esc($t['observaciones_campo'] ?? 'Sin novedades') ?></small></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <!-- Bloque de Firmas de Responsabilidad -->
        <div class="row pt-4 mt-4 border-top text-center fs-7">
            <div class="col-6">
                <div class="border-top border-dark mx-4 pt-2">
                    <strong>Muestreador Responsable de Campo</strong>
                    <div class="text-muted small">Toma y medición de parámetros in situ</div>
                </div>
            </div>
            <div class="col-6">
                <div class="border-top border-dark mx-4 pt-2">
                    <strong>Instructora Líder / Supervisora del Laboratorio</strong>
                    <div class="text-muted small">Verificación y recepción en laboratorio</div>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>
