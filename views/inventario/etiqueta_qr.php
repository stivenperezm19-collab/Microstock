<?php $tituloPagina = 'Etiqueta QR — ' . $elemento['nombre_elemento']; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($tituloPagina) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/styles.css">
</head>
<body class="bg-light">

<div class="container py-4">

    <!-- Barra de control en pantalla (se oculta al imprimir) -->
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h4 class="fw-bold text-cefa-primary mb-0">Etiqueta de Identificación QR (HU-05)</h4>
            <p class="text-muted small mb-0">Lista para imprimir y adherir al equipo en el laboratorio</p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary bg-cefa-primary border-0">
                <i class="bi bi-printer"></i> Imprimir Etiqueta
            </button>
            <a href="<?= BASE_URL ?>/inventario/ficha/<?= $elemento['id_elemento'] ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver a la Ficha
            </a>
        </div>
    </div>

    <!-- FORMATO DE ETIQUETA INSTITUCIONAL FÍSICA -->
    <div class="d-flex justify-content-center">
        <div class="card border border-2 border-dark etiqueta-print-card bg-white p-3 shadow-sm">
            <div class="d-flex align-items-center border-bottom pb-2 mb-2">
                <div class="me-2">
                    <i class="bi bi-moisture fs-3 text-cefa-primary"></i>
                </div>
                <div>
                    <div class="fw-bold text-uppercase fs-7 text-cefa-primary">SENA — CEFA LA ANGOSTURA</div>
                    <small class="text-muted fw-semibold d-block"><?= esc($elemento['nombre_laboratorio']) ?></small>
                </div>
            </div>

            <div class="row g-2 align-items-center">
                <div class="col-7">
                    <h6 class="fw-bold text-dark mb-1"><?= esc($elemento['nombre_elemento']) ?></h6>
                    <?php if (!empty($elemento['codigo_placa_sena'])): ?>
                        <div class="badge bg-dark mb-1">PLACA: <?= esc($elemento['codigo_placa_sena']) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($elemento['marca'])): ?>
                        <div class="small text-muted">Marca: <?= esc($elemento['marca']) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($elemento['numero_serie'])): ?>
                        <div class="small text-muted font-monospace">S/N: <?= esc($elemento['numero_serie']) ?></div>
                    <?php endif; ?>
                    <div class="font-monospace small text-primary mt-1"><?= esc($elemento['codigo_qr']) ?></div>
                </div>

                <div class="col-5 text-center">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=130x130&data=<?= urlencode($elemento['codigo_qr']) ?>"
                         alt="QR" class="img-fluid border p-1 rounded">
                </div>
            </div>

            <div class="border-top pt-1 mt-2 text-center text-muted fs-8">
                MicroStoc · Sistema de Gestión de Laboratorio CEFA
            </div>
        </div>
    </div>

</div>

</body>
</html>
