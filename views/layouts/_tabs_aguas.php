<?php
/*
 * Pestañas y Pipeline Visual de Laboratorio de Aguas (LCB-AP - SENA CEFA)
 */
$activoTabAgua = $activoTabAgua ?? 'reportes';
?>
<!-- Pestañas de Navegación de Aguas -->
<div class="cefa-nav-tabs mb-3">
    <a href="<?= BASE_URL ?>/cadena-custodia" class="cefa-tab-link <?= $activoTabAgua === 'cadena' ? 'active' : '' ?>">
        <i class="bi bi-droplet-half"></i> 1. Cadena de Custodia (Tomas In Situ)
    </a>
    <a href="<?= BASE_URL ?>/reportes-agua" class="cefa-tab-link <?= $activoTabAgua === 'reportes' ? 'active' : '' ?>">
        <i class="bi bi-file-earmark-ruled"></i> 2. Consolidación & Reportes (LCB-AP-003)
    </a>
</div>

<!-- Pipeline Analítico de Calidad del Agua (Res. 2115/2007) -->
<div class="lcb-pipeline mb-4">
    <div class="pipeline-node <?= in_array($activoTabAgua, ['cadena', 'reportes']) ? 'completed' : 'active' ?>">
        <div class="pipeline-node-icon"><i class="bi bi-geo-alt-fill"></i></div>
        <div>
            <div class="pipeline-node-title">1. Toma In Situ</div>
            <div class="pipeline-node-sub">Campo & pH / Cloro</div>
        </div>
    </div>
    <div class="pipeline-connector active"></div>
    <div class="pipeline-node <?= in_array($activoTabAgua, ['reportes']) ? 'completed' : 'active' ?>">
        <div class="pipeline-node-icon"><i class="bi bi-flask"></i></div>
        <div>
            <div class="pipeline-node-title">2. Fisicoquímico</div>
            <div class="pipeline-node-sub">Turbiedad & Color</div>
        </div>
    </div>
    <div class="pipeline-connector active"></div>
    <div class="pipeline-node <?= $activoTabAgua === 'reportes' ? 'active' : '' ?>">
        <div class="pipeline-node-icon"><i class="bi bi-hourglass-split"></i></div>
        <div>
            <div class="pipeline-node-title">3. Microbiología 48h</div>
            <div class="pipeline-node-sub">Coliformes & E. coli</div>
        </div>
    </div>
    <div class="pipeline-connector"></div>
    <div class="pipeline-node">
        <div class="pipeline-node-icon"><i class="bi bi-award-fill"></i></div>
        <div>
            <div class="pipeline-node-title">4. Certificado Oficial</div>
            <div class="pipeline-node-sub">LCB-AP-003 (Apta/No Apta)</div>
        </div>
    </div>
</div>
