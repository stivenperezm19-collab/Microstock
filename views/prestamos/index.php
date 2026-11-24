<?php $tituloPagina = 'Préstamos y Devoluciones'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php $activoTab = 'prestamos'; require __DIR__ . '/../layouts/_tabs_inventario.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold text-cefa-primary mb-0">
            <i class="bi bi-arrow-left-right"></i> Control de Préstamos y Devoluciones
        </h2>
        <p class="text-muted mb-0">HU-06, HU-07 · Salida y retorno de equipos con validación obligatoria de estado físico</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/prestamos/vencidos" class="btn btn-outline-danger">
            <i class="bi bi-alarm-fill"></i> Préstamos Vencidos
            <?php if (!empty($vencidos)): ?>
                <span class="badge bg-danger ms-1"><?= count($vencidos) ?></span>
            <?php endif; ?>
        </a>
        <?php if (tienePermiso('PRESTAMOS', 'puede_crear')): ?>
        <a href="<?= BASE_URL ?>/prestamos/crear" class="btn btn-primary bg-cefa-primary border-0">
            <i class="bi bi-plus-circle"></i> Nuevo Préstamo
        </a>
        <?php endif; ?>
    </div>
</div>

<!-- Filtros -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-2">
        <form method="GET" action="<?= BASE_URL ?>/prestamos" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Estado</label>
                <select name="estado" class="form-select form-select-sm">
                    <option value="">Todos los estados</option>
                    <option value="ACTIVO" <?= ($filtros['estado'] ?? '') === 'ACTIVO' ? 'selected' : '' ?>>Activos (En préstamo)</option>
                    <option value="DEVUELTO" <?= ($filtros['estado'] ?? '') === 'DEVUELTO' ? 'selected' : '' ?>>Devueltos (Cerrados)</option>
                    <option value="VENCIDOS" <?= ($filtros['estado'] ?? '') === 'VENCIDOS' ? 'selected' : '' ?>>Vencidos (Atrasados)</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Laboratorio</label>
                <select name="id_laboratorio" class="form-select form-select-sm">
                    <option value="">Todos los laboratorios</option>
                    <?php foreach ($laboratorios as $lab): ?>
                    <option value="<?= $lab['id_laboratorio'] ?>" <?= ($filtros['id_laboratorio'] ?? '') == $lab['id_laboratorio'] ? 'selected' : '' ?>>
                        <?= esc($lab['nombre_laboratorio']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Búsqueda rápida</label>
                <input type="text" data-table-filter="#tablaPrestamos" class="form-control form-control-sm" placeholder="Elemento, placa, persona...">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary bg-cefa-primary border-0">
                    <i class="bi bi-filter"></i> Filtrar
                </button>
                <a href="<?= BASE_URL ?>/prestamos" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x-circle"></i> Limpiar
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de Préstamos -->
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tablaPrestamos">
            <thead class="table-light">
                <tr>
                    <th>Elemento Prestado</th>
                    <th>Solicitante / Responsable</th>
                    <th class="text-center">Cant.</th>
                    <th>Fecha Préstamo</th>
                    <th>Límite Devolución</th>
                    <th class="text-center">Estado Físico Entrega</th>
                    <th class="text-center">Estado</th>
                    <th class="text-center">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($prestamos)): ?>
                <tr>
                    <td colspan="8" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        No se encontraron registros de préstamos.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($prestamos as $p): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold text-cefa-primary"><?= esc($p['nombre_elemento']) ?></div>
                            <small class="text-muted">
                                <?= esc($p['nombre_laboratorio']) ?>
                                <?php if (!empty($p['codigo_placa_sena'])): ?>
                                    · Placa: <?= esc($p['codigo_placa_sena']) ?>
                                <?php endif; ?>
                            </small>
                        </td>
                        <td>
                            <div class="fw-semibold"><?= esc($p['solicitante_nombre']) ?></div>
                            <small class="text-muted">Doc: <?= esc($p['solicitante_doc']) ?></small>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border"><?= $p['cantidad_prestada'] ?></span>
                        </td>
                        <td><small><?= date('d/m/Y H:i', strtotime($p['fecha_hora_prestamo'])) ?></small></td>
                        <td>
                            <small class="<?= $p['estado_calculado'] === 'VENCIDO' ? 'text-danger fw-bold' : '' ?>">
                                <?= date('d/m/Y H:i', strtotime($p['fecha_compromiso_devolucion'])) ?>
                            </small>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-<?= $p['estado_fisico_entrega'] === 'BUENO' ? 'success' : ($p['estado_fisico_entrega'] === 'REGULAR' ? 'warning text-dark' : 'danger') ?>">
                                <?= esc($p['estado_fisico_entrega']) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <?php if ($p['estado_prestamo'] === 'DEVUELTO'): ?>
                                <span class="badge bg-secondary"><i class="bi bi-check2-all"></i> Devuelto</span>
                            <?php elseif ($p['estado_calculado'] === 'VENCIDO'): ?>
                                <span class="badge bg-danger"><i class="bi bi-alarm-fill"></i> Vencido</span>
                            <?php else: ?>
                                <span class="badge bg-primary">Activo</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($p['estado_prestamo'] === 'ACTIVO' && tienePermiso('PRESTAMOS', 'puede_editar')): ?>
                            <a href="<?= BASE_URL ?>/prestamos/devolucion/<?= $p['id_prestamo'] ?>" class="btn btn-outline-success btn-sm" title="Registrar Devolución">
                                <i class="bi bi-box-arrow-in-left"></i> Devolver
                            </a>
                            <?php else: ?>
                            <span class="text-muted small">Cerrado</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
