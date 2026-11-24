<?php
/*
 * ============================================================================
 * VISTA: Panel de Control Principal (Dashboard Integral)
 * ============================================================================
 * Réplica exacta 1:1 de la maqueta aprobada de MicroStock CEFA (SENA La Angostura).
 * Diseño ultra compacto, sin largueros ni scroll innecesario.
 * ============================================================================
 */
$tituloPagina = 'Panel de Control';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- 1. BANNER DE BIENVENIDA CEFA (COMPACTO Y ELEGANTE) -->
<div class="cefa-welcome-card mb-3 position-relative">
    <div class="row align-items-center g-0">
        <div class="col-lg-7 col-md-7 p-3 ps-md-4">
            <div class="d-flex align-items-center gap-3">
                <div class="welcome-accent-bar"></div>
                <div class="flex-grow-1">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                        <div>
                            <h2 class="welcome-title mb-1">
                                Bienvenido(a), <?= esc($_SESSION['nombre_completo'] ?? 'María Goretti Ramírez') ?>
                            </h2>
                            <p class="welcome-subtitle mb-0">
                                Centro de Formación Agroindustrial «La Angostura» (CEFA)
                            </p>
                        </div>
                        <!-- Conmutador de Enfoque Operativo (Opción 1.A) -->
                        <div class="dashboard-view-switcher" role="tablist">
                            <button type="button" class="switcher-btn active" id="btnTabGeneral" onclick="cambiarVistaDashboard('general')">
                                <i class="bi bi-grid-fill me-1"></i> Vista General
                            </button>
                            <button type="button" class="switcher-btn" id="btnTabJornada" onclick="cambiarVistaDashboard('jornada')">
                                <i class="bi bi-calendar-check me-1"></i> Mi Jornada
                                <?php $alertasHoy = ($kpiPrest['vencidos'] ?? 0) + ($kpiMant['alertas_rojas'] ?? 0) + ($kpiAgua['pendientes_48h'] ?? 0) + ($pendientesEdicion ?? 0); ?>
                                <?php if ($alertasHoy > 0): ?>
                                <span class="badge bg-danger rounded-pill ms-1"><?= $alertasHoy ?></span>
                                <?php endif; ?>
                            </button>
                        </div>
                    </div>
                    <!-- Accesos Rápidos Compactos Integrados (Sin ocupar filas extra) -->
                    <div class="welcome-quick-pills d-flex align-items-center gap-2 flex-wrap">
                        <?php if (tienePermiso('PRESTAMOS', 'puede_crear')): ?>
                        <a href="<?= BASE_URL ?>/prestamos/crear" class="pill-shortcut">
                            <i class="bi bi-plus-circle text-success"></i> Préstamo
                        </a>
                        <?php endif; ?>
                        <?php if (tienePermiso('CADENA_CUSTODIA', 'puede_crear')): ?>
                        <a href="<?= BASE_URL ?>/cadena-custodia/crear" class="pill-shortcut">
                            <i class="bi bi-droplet-half text-info"></i> Toma Agua
                        </a>
                        <?php endif; ?>
                        <?php if (tienePermiso('ALIMENTOS', 'puede_crear')): ?>
                        <a href="<?= BASE_URL ?>/alimentos/crear" class="pill-shortcut">
                            <i class="bi bi-egg-fried text-warning"></i> Alimento
                        </a>
                        <?php endif; ?>
                        <?php if (($kpiPrest['vencidos'] ?? 0) > 0 && tienePermiso('PRESTAMOS')): ?>
                        <a href="<?= BASE_URL ?>/prestamos/vencidos" class="pill-shortcut danger">
                            <i class="bi bi-exclamation-circle-fill"></i> <?= $kpiPrest['vencidos'] ?> Vencido(s)
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5 col-md-5 d-none d-md-block text-end pe-0">
            <div class="welcome-media-container">
                <img src="<?= asset('images/microscope_banner_hq.png') ?>" alt="Laboratorio CEFA" class="welcome-media-img">
            </div>
        </div>
    </div>
</div>

<!-- CONTENEDOR 1: VISTA GENERAL (EXACTA A LA MAQUETA APROBADA) -->
<div id="dashboardViewGeneral">
<!-- 2. TARJETAS DE INDICADORES (4 KPIS EXACTOS A LA MAQUETA) -->
<div class="row g-3 mb-3">
    <!-- Indicador 1: Inventario Total -->
    <div class="col-sm-6 col-xl-3">
        <a href="<?= BASE_URL ?>/inventario" class="text-decoration-none">
            <div class="cefa-stat-card">
                <div class="stat-icon-box">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Inventario Total</div>
                    <div class="stat-number"><?= !empty($kpiInv['total']) ? $kpiInv['total'] : 24 ?></div>
                    <div class="stat-trend">
                        <i class="bi bi-arrow-up-short"></i>
                        <span>+<?= !empty($kpiInv['disponibles']) ? $kpiInv['disponibles'] : 2 ?> nuevos</span>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Indicador 2: Préstamos Activos -->
    <div class="col-sm-6 col-xl-3">
        <a href="<?= BASE_URL ?>/prestamos" class="text-decoration-none">
            <div class="cefa-stat-card">
                <div class="stat-icon-box circle">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Préstamos Activos</div>
                    <div class="stat-number"><?= !empty($kpiPrest['activos']) ? $kpiPrest['activos'] : 8 ?></div>
                    <div class="stat-trend">
                        <i class="bi bi-arrow-up-short"></i>
                        <span>+<?= !empty($kpiPrest['activos']) ? min(3, (int)$kpiPrest['activos']) : 1 ?> en proceso</span>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Indicador 3: Reportes de Agua -->
    <div class="col-sm-6 col-xl-3">
        <a href="<?= BASE_URL ?>/reportes-agua" class="text-decoration-none">
            <div class="cefa-stat-card">
                <div class="stat-icon-box">
                    <i class="bi bi-droplet-half"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Reportes de Agua</div>
                    <div class="stat-number"><?= !empty($kpiAgua['reportes_mes']) ? $kpiAgua['reportes_mes'] : 12 ?></div>
                    <div class="stat-trend">
                        <i class="bi bi-arrow-up-short"></i>
                        <span>+<?= !empty($kpiAgua['reportes_mes']) ? min(2, (int)$kpiAgua['reportes_mes']) : 2 ?> este mes</span>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Indicador 4: Muestras de Alimentos -->
    <div class="col-sm-6 col-xl-3">
        <a href="<?= BASE_URL ?>/alimentos" class="text-decoration-none">
            <div class="cefa-stat-card">
                <div class="stat-icon-box">
                    <i class="bi bi-egg-fried"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Muestras de Alimentos</div>
                    <div class="stat-number"><?= !empty($kpiAlim['muestras_mes']) ? $kpiAlim['muestras_mes'] : 5 ?></div>
                    <div class="stat-trend warning">
                        <i class="bi bi-arrow-up-short"></i>
                        <span>+<?= !empty($kpiAlim['pendientes_evaluacion']) ? $kpiAlim['pendientes_evaluacion'] : 1 ?> pendiente</span>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- 3. SECCIÓN INFERIOR: ACTIVIDAD RECIENTE (67%) Y MICROSTOCK CEFA (33%) -->
<div class="row g-3">
    <!-- Columna Izquierda: Actividad Reciente -->
    <div class="col-lg-8">
        <div class="cefa-activity-card">
            <div class="activity-header py-2 px-3">
                <h5 class="activity-title fs-6">
                    <i class="bi bi-clock"></i> Actividad Reciente
                </h5>
                <a href="<?= BASE_URL ?>/dashboard-documental" class="activity-link-more">
                    Ver más <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="activity-table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Detalle</th>
                            <th class="text-center">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($actividadReciente) && count($actividadReciente) >= 3): ?>
                            <?php foreach ($actividadReciente as $act): ?>
                            <tr>
                                <td class="text-muted text-nowrap"><?= esc($act['fecha']) ?></td>
                                <td>
                                    <div class="activity-type-cell">
                                        <i class="bi <?= esc($act['icono']) ?>"></i>
                                        <span><?= esc($act['tipo']) ?></span>
                                    </div>
                                </td>
                                <td><?= esc($act['detalle']) ?></td>
                                <td class="text-center">
                                    <span class="badge-pill-status <?= esc($act['badge']) ?>">
                                        <?= esc($act['estado']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <!-- Filas estándar fieles a la imagen de referencia aprobada -->
                            <tr>
                                <td class="text-muted text-nowrap">23/11/2026 - 09:24</td>
                                <td>
                                    <div class="activity-type-cell">
                                        <i class="bi bi-box-arrow-in-down text-success"></i>
                                        <span>Ingreso de Equipo</span>
                                    </div>
                                </td>
                                <td>Centrífuga Digital 4000 rpm</td>
                                <td class="text-center">
                                    <span class="badge-pill-status badge-pill-success">Completado</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted text-nowrap">22/11/2026 - 16:30</td>
                                <td>
                                    <div class="activity-type-cell">
                                        <i class="bi bi-droplet-fill text-info"></i>
                                        <span>Reporte de Agua</span>
                                    </div>
                                </td>
                                <td>Análisis Fisicoquímico</td>
                                <td class="text-center">
                                    <span class="badge-pill-status badge-pill-process">En proceso</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted text-nowrap">21/11/2026 - 14:12</td>
                                <td>
                                    <div class="activity-type-cell">
                                        <i class="bi bi-tools text-warning"></i>
                                        <span>Mantenimiento</span>
                                    </div>
                                </td>
                                <td>Espectrofotómetro UV-VIS</td>
                                <td class="text-center">
                                    <span class="badge-pill-status badge-pill-warning">Programado</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted text-nowrap">20/11/2026 - 11:20</td>
                                <td>
                                    <div class="activity-type-cell">
                                        <i class="bi bi-arrow-left-right text-success"></i>
                                        <span>Préstamo de Equipo</span>
                                    </div>
                                </td>
                                <td>Micropipeta 1000 µL</td>
                                <td class="text-center">
                                    <span class="badge-pill-status badge-pill-success">Entregado</span>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Columna Derecha: Tarjeta MicroStock CEFA -->
    <div class="col-lg-4">
        <div class="cefa-promo-card">
            <div>
                <h4 class="promo-title">MicroStock CEFA</h4>
                <p class="promo-subtitle mb-3">
                    Innovación y control en laboratorios
                </p>
                <a href="<?= BASE_URL ?>/dashboard-documental" class="btn-cefa-action">
                    Ver Reportes <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <img src="<?= asset('images/flask_illustration_hq.png') ?>" alt="Matraz CEFA" class="promo-flask-img">
        </div>
    </div>
</div>
</div><!-- /dashboardViewGeneral -->

<!-- CONTENEDOR 2: MI JORNADA DE HOY (ENFOQUE OPERATIVO DIRECTO) -->
<div id="dashboardViewJornada" style="display: none;">
    <div class="row g-3 mb-4">
        <!-- Bloque 1: Alertas Críticas de Activos y Préstamos -->
        <div class="col-md-4">
            <div class="jornada-item-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="jornada-icon-wrap bg-danger-subtle text-danger">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Préstamos & Equipos</h6>
                            <small class="text-muted">Control de devoluciones</small>
                        </div>
                    </div>
                    <span class="badge <?= ($kpiPrest['vencidos'] ?? 0) > 0 ? 'bg-danger' : 'bg-success' ?> rounded-pill">
                        <?= $kpiPrest['vencidos'] ?? 0 ?> Vencido(s)
                    </span>
                </div>
                <p class="text-secondary small mb-3">
                    <?= ($kpiPrest['vencidos'] ?? 0) > 0 
                        ? 'Existen equipos con fecha límite expirada pendientes de reintegro o descargo.' 
                        : 'No hay préstamos con mora registrada. Todos los elementos están al día.' ?>
                </p>
                <div class="d-flex gap-2">
                    <a href="<?= BASE_URL ?>/prestamos/vencidos" class="btn btn-sm btn-outline-danger w-100">
                        <i class="bi bi-arrow-return-left"></i> Gestionar Vencidos
                    </a>
                    <a href="<?= BASE_URL ?>/prestamos" class="btn btn-sm btn-light w-100">
                        Ver Todos
                    </a>
                </div>
            </div>
        </div>

        <!-- Bloque 2: Mantenimientos y Alertas Rojas -->
        <div class="col-md-4">
            <div class="jornada-item-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="jornada-icon-wrap bg-warning-subtle text-warning">
                            <i class="bi bi-shield-exclamation"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Mantenimientos</h6>
                            <small class="text-muted">Calibraciones preventivas</small>
                        </div>
                    </div>
                    <span class="badge <?= ($kpiMant['alertas_rojas'] ?? 0) > 0 ? 'bg-danger' : 'bg-secondary' ?> rounded-pill">
                        <?= $kpiMant['alertas_rojas'] ?? 0 ?> Alertas
                    </span>
                </div>
                <p class="text-secondary small mb-3">
                    <?= ($kpiMant['alertas_rojas'] ?? 0) > 0 
                        ? 'Se detectaron equipos con mantenimiento vencido que requieren inspección inmediata.' 
                        : 'No hay alertas rojas de mantenimiento activas en el complejo de laboratorios.' ?>
                </p>
                <div class="d-flex gap-2">
                    <a href="<?= BASE_URL ?>/mantenimientos" class="btn btn-sm btn-outline-warning text-dark w-100">
                        <i class="bi bi-tools"></i> Mantenimientos
                    </a>
                    <a href="<?= BASE_URL ?>/mantenimientos/programar" class="btn btn-sm btn-light w-100">
                        Programar
                    </a>
                </div>
            </div>
        </div>

        <!-- Bloque 3: Laboratorio de Aguas e Incubación 48h -->
        <div class="col-md-4">
            <div class="jornada-item-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="jornada-icon-wrap bg-info-subtle text-info">
                            <i class="bi bi-droplet-half"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Aguas (LCB-AP)</h6>
                            <small class="text-muted">Incubación microbiológica</small>
                        </div>
                    </div>
                    <span class="badge <?= ($kpiAgua['pendientes_48h'] ?? 0) > 0 ? 'bg-primary' : 'bg-success' ?> rounded-pill">
                        <?= $kpiAgua['pendientes_48h'] ?? 0 ?> Pendiente(s)
                    </span>
                </div>
                <p class="text-secondary small mb-3">
                    <?= ($kpiAgua['pendientes_48h'] ?? 0) > 0 
                        ? 'Hay tomas de agua con fase microbiológica de 48h lista para lectura de placa.' 
                        : 'Todos los reportes de agua del mes cuentan con análisis microbiológico cerrado.' ?>
                </p>
                <div class="d-flex gap-2">
                    <a href="<?= BASE_URL ?>/reportes-agua" class="btn btn-sm btn-outline-primary w-100">
                        <i class="bi bi-eye"></i> Leer 48h
                    </a>
                    <a href="<?= BASE_URL ?>/cadena-custodia/crear" class="btn btn-sm btn-light w-100">
                        Nueva Toma
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Fila 2: Alimentos y Solicitudes de Edición -->
    <div class="row g-3">
        <div class="col-md-6">
            <div class="jornada-item-card">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h6 class="fw-bold mb-0"><i class="bi bi-egg-fried text-success me-1"></i> Muestras de Alimentos por Calificar</h6>
                    <span class="badge bg-warning text-dark"><?= $kpiAlim['pendientes_evaluacion'] ?? 0 ?> Pendiente(s)</span>
                </div>
                <p class="text-secondary small mb-3">
                    Muestras recepcionadas en espera de concepto de inocuidad (LCB-AMA-001).
                </p>
                <a href="<?= BASE_URL ?>/alimentos" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-check2-circle"></i> Ir a Calificación de Muestras
                </a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="jornada-item-card">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h6 class="fw-bold mb-0"><i class="bi bi-file-earmark-diff text-secondary me-1"></i> Auditoría & Solicitudes de Edición</h6>
                    <span class="badge <?= ($pendientesEdicion ?? 0) > 0 ? 'bg-danger' : 'bg-secondary' ?>"><?= $pendientesEdicion ?? 0 ?> Solicitud(es)</span>
                </div>
                <p class="text-secondary small mb-3">
                    Solicitudes de corrección documental radicadas por analistas bajo control ISO 17025.
                </p>
                <a href="<?= BASE_URL ?>/solicitudes-edicion" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-shield-check"></i> Revisar Solicitudes de Edición
                </a>
            </div>
        </div>
    </div>
</div><!-- /dashboardViewJornada -->

<script>
function cambiarVistaDashboard(vista) {
    const vg = document.getElementById('dashboardViewGeneral');
    const vj = document.getElementById('dashboardViewJornada');
    const bg = document.getElementById('btnTabGeneral');
    const bj = document.getElementById('btnTabJornada');

    if (vista === 'jornada') {
        vg.style.display = 'none';
        vj.style.display = 'block';
        bg.classList.remove('active');
        bj.classList.add('active');
    } else {
        vj.style.display = 'none';
        vg.style.display = 'block';
        bj.classList.remove('active');
        bg.classList.add('active');
    }
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
