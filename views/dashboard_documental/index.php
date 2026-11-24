<?php
/*
 * ============================================================================
 * VISTA: Dashboard Documental y Repositorio de Informes (HU-19, HU-13, RF-24)
 * ============================================================================
 */
$tituloPagina = 'Dashboard Documental · Repositorio de Ensayos CEFA';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold text-cefa-primary mb-0">
            <i class="bi bi-archive"></i> Dashboard Documental y Repositorio Oficial
        </h2>
        <p class="text-muted mb-0">HU-19, HU-13, RF-24 · Archivo técnico centralizado de informes LCB-AP-003, LCB-AMA-001 y Actas de Custodia</p>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="bi bi-printer"></i> Imprimir Vista
        </button>
    </div>
</div>

<!-- Pestañas de Gestión & Configuración Documental -->
<div class="cefa-nav-tabs mb-4">
    <a href="<?= BASE_URL ?>/dashboard-documental" class="cefa-tab-link active">
        <i class="bi bi-archive"></i> Repositorio de Informes
    </a>
    <?php if (tienePermiso('SOLICITUDES_EDICION')): ?>
    <a href="<?= BASE_URL ?>/solicitudes-edicion" class="cefa-tab-link">
        <i class="bi bi-pencil-square"></i> Solicitudes de Edición
    </a>
    <?php endif; ?>
    <?php if (tienePermiso('PARAMETRIZACION')): ?>
    <a href="<?= BASE_URL ?>/catalogos" class="cefa-tab-link">
        <i class="bi bi-file-earmark-ruled"></i> Configuración Documental
    </a>
    <?php endif; ?>
</div>

<?php if (esRol('Auditor Externo')): ?>
<div class="alert alert-info border-0 shadow-sm d-flex align-items-center gap-2 mb-4">
    <i class="bi bi-shield-lock fs-4"></i>
    <div>
        <strong>Modo de Auditoría Externa Activo (HU-13):</strong>
        Usted cuenta con acceso de solo lectura para fiscalización, verificación de conformidad y descarga de informes técnicos sin privilegios de modificación de registros.
    </div>
</div>
<?php endif; ?>

<!-- Tarjetas de Métricas Documentales -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm card-hover h-100">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle p-3 bg-primary bg-opacity-10 text-primary me-3">
                    <i class="bi bi-folder2-open fs-2"></i>
                </div>
                <div>
                    <h6 class="text-muted text-uppercase fw-semibold fs-7 mb-1">Total Documentos</h6>
                    <h3 class="fw-bold mb-0 text-cefa-primary"><?= $estadisticas['total_documentos'] ?></h3>
                    <small class="text-muted">Expedientes técnicos emitidos</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm card-hover h-100">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle p-3 bg-info bg-opacity-10 text-info me-3">
                    <i class="bi bi-droplet-half fs-2"></i>
                </div>
                <div>
                    <h6 class="text-muted text-uppercase fw-semibold fs-7 mb-1">Informes de Agua</h6>
                    <h3 class="fw-bold mb-0 text-dark"><?= $estadisticas['agua_total'] ?></h3>
                    <small class="text-success fw-semibold"><?= $estadisticas['agua_aptas'] ?> Aptas</small> · 
                    <small class="text-danger fw-semibold"><?= $estadisticas['agua_no_aptas'] ?> No Aptas</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm card-hover h-100">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle p-3 bg-warning bg-opacity-10 text-warning me-3">
                    <i class="bi bi-egg-fried fs-2"></i>
                </div>
                <div>
                    <h6 class="text-muted text-uppercase fw-semibold fs-7 mb-1">Informes Alimentos</h6>
                    <h3 class="fw-bold mb-0 text-dark"><?= $estadisticas['alim_total'] ?></h3>
                    <small class="text-success fw-semibold"><?= $estadisticas['alim_aptas'] ?> Aptos</small> · 
                    <small class="text-danger fw-semibold"><?= $estadisticas['alim_no_aptas'] ?> No Aptos</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm card-hover h-100">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle p-3 bg-success bg-opacity-10 text-success me-3">
                    <i class="bi bi-journal-check fs-2"></i>
                </div>
                <div>
                    <h6 class="text-muted text-uppercase fw-semibold fs-7 mb-1">Actas de Custodia</h6>
                    <h3 class="fw-bold mb-0 text-dark"><?= $estadisticas['custodia_dias'] ?></h3>
                    <small class="text-muted">Jornadas diarias in situ</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filtros de búsqueda multidimensionales (HU-19 Escenario 1) -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form method="GET" action="<?= BASE_URL ?>/dashboard-documental" class="row g-2 align-items-center">
            <div class="col-md-3">
                <select name="categoria" class="form-select form-select-sm">
                    <option value="">-- Todas las Categorías --</option>
                    <option value="AGUA" <?= (isset($_GET['categoria']) && $_GET['categoria'] === 'AGUA') ? 'selected' : '' ?>>Agua Potable (LCB-AP-003)</option>
                    <option value="ALIMENTO" <?= (isset($_GET['categoria']) && $_GET['categoria'] === 'ALIMENTO') ? 'selected' : '' ?>>Microbiología Alimentos (LCB-AMA-001)</option>
                    <option value="CUSTODIA" <?= (isset($_GET['categoria']) && $_GET['categoria'] === 'CUSTODIA') ? 'selected' : '' ?>>Actas de Custodia In Situ</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="anio" class="form-select form-select-sm">
                    <option value="">-- Año --</option>
                    <?php for ($y = date('Y'); $y >= 2024; $y--): ?>
                        <option value="<?= $y ?>" <?= (isset($_GET['anio']) && $_GET['anio'] == $y) ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="mes" class="form-select form-select-sm">
                    <option value="">-- Mes --</option>
                    <?php
                    $meses = [1=>'Enero', 2=>'Febrero', 3=>'Marzo', 4=>'Abril', 5=>'Mayo', 6=>'Junio', 7=>'Julio', 8=>'Agosto', 9=>'Septiembre', 10=>'Octubre', 11=>'Noviembre', 12=>'Diciembre'];
                    foreach ($meses as $num => $nom):
                    ?>
                        <option value="<?= $num ?>" <?= (isset($_GET['mes']) && $_GET['mes'] == $num) ? 'selected' : '' ?>><?= $nom ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" name="busqueda" class="form-control form-control-sm" data-table-filter="#tablaDocumental" placeholder="Buscar por cliente, producto, radicación..." value="<?= esc($_GET['busqueda'] ?? '') ?>">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary bg-cefa-primary border-0 w-100">
                    <i class="bi bi-search"></i> Buscar
                </button>
                <a href="<?= BASE_URL ?>/dashboard-documental" class="btn btn-sm btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<!-- Tabla Unificada de Expedientes Técnicos (HU-19 Escenarios 2 y 3) -->
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tablaDocumental">
            <thead class="table-light">
                <tr>
                    <th class="text-center">Código Oficial</th>
                    <th class="text-center">Tipo</th>
                    <th>Documento / Expediente</th>
                    <th>Solicitante / Cliente</th>
                    <th>Fecha Emisión</th>
                    <th class="text-center">Dictamen / Concepto</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($documentos)): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-folder-x fs-2 d-block mb-2"></i>
                        No se encontraron documentos oficiales que coincidan con los criterios de búsqueda.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($documentos as $doc): ?>
                    <tr>
                        <td class="text-center fw-bold font-monospace">
                            <?= esc($doc['codigo_formato']) ?>
                        </td>
                        <td class="text-center">
                            <?php if ($doc['tipo_documento'] === 'AGUA'): ?>
                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">AGUA</span>
                            <?php elseif ($doc['tipo_documento'] === 'ALIMENTO'): ?>
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">ALIMENTO</span>
                            <?php else: ?>
                                <span class="badge bg-secondary-subtle text-secondary border">CUSTODIA</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="fw-semibold text-cefa-primary"><?= esc($doc['titulo']) ?></div>
                            <small class="text-muted"><?= esc($doc['subtitulo']) ?></small>
                        </td>
                        <td>
                            <div class="fw-semibold"><?= esc($doc['cliente']) ?></div>
                        </td>
                        <td>
                            <div class="small fw-semibold"><?= date('d/m/Y', strtotime($doc['fecha_emision'])) ?></div>
                        </td>
                        <td class="text-center">
                            <?php if ($doc['concepto'] === 'APTA'): ?>
                                <span class="badge bg-success fs-7"><i class="bi bi-check-circle-fill"></i> APTO</span>
                            <?php elseif ($doc['concepto'] === 'NO_APTA'): ?>
                                <span class="badge bg-danger fs-7"><i class="bi bi-exclamation-triangle-fill"></i> NO APTO</span>
                            <?php elseif ($doc['concepto'] === 'CONSOLIDADO'): ?>
                                <span class="badge bg-secondary fs-7"><i class="bi bi-check-all"></i> CONSOLIDADO</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark fs-7"><i class="bi bi-clock"></i> PENDIENTE</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL . $doc['enlace_pdf'] ?>" class="btn btn-outline-primary" title="Ver / Descargar PDF Oficial">
                                    <i class="bi bi-file-earmark-pdf"></i> Ver PDF
                                </a>
                                <?php if (!empty($doc['enlace_parcial'])): ?>
                                <a href="<?= BASE_URL . $doc['enlace_parcial'] ?>" class="btn btn-outline-secondary" title="Ver Solo Fisicoquímico">
                                    <i class="bi bi-file-earmark"></i> FQ
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
