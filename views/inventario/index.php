<?php $tituloPagina = 'Inventario de Laboratorios'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php $activoTab = 'inventario'; require __DIR__ . '/../layouts/_tabs_inventario.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold text-cefa-primary mb-0">
            <i class="bi bi-boxes"></i> Inventario Multi-Laboratorio
        </h2>
        <p class="text-muted mb-0">Gestión de equipos, vidriería, reactivos y recipientes en los 3 ambientes</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/inventario/exportar?<?= http_build_query($_GET) ?>" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-spreadsheet"></i> Exportar CSV
        </a>
        <a href="<?= BASE_URL ?>/inventario/escanear" class="btn btn-outline-primary">
            <i class="bi bi-qr-code-scan"></i> Escáner QR
        </a>
        <?php if (tienePermiso('INVENTARIO', 'puede_crear')): ?>
        <a href="<?= BASE_URL ?>/inventario/crear" class="btn btn-primary bg-cefa-primary border-0">
            <i class="bi bi-plus-circle"></i> Nuevo Elemento
        </a>
        <?php endif; ?>
    </div>
</div>

<!-- Filtros de búsqueda -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <form method="GET" action="<?= BASE_URL ?>/inventario" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Buscar</label>
                <input type="text" name="buscar" class="form-control form-control-sm" data-table-filter="#tablaInventario"
                       placeholder="Filtrar por nombre, placa, QR, serie..."
                       value="<?= esc($filtros['buscar'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Laboratorio</label>
                <select name="id_laboratorio" class="form-select form-select-sm">
                    <option value="">Todos los ambientes</option>
                    <?php foreach ($laboratorios as $lab): ?>
                    <option value="<?= $lab['id_laboratorio'] ?>" <?= ($filtros['id_laboratorio'] ?? '') == $lab['id_laboratorio'] ? 'selected' : '' ?>>
                        <?= esc($lab['nombre_laboratorio']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Categoría</label>
                <select name="categoria_elemento" class="form-select form-select-sm">
                    <option value="">Todas</option>
                    <option value="EQUIPO_DEVOLUTIVO" <?= ($filtros['categoria_elemento'] ?? '') === 'EQUIPO_DEVOLUTIVO' ? 'selected' : '' ?>>Equipo Devolutivo</option>
                    <option value="VIDRIERIA" <?= ($filtros['categoria_elemento'] ?? '') === 'VIDRIERIA' ? 'selected' : '' ?>>Vidriería</option>
                    <option value="CAJA_PETRI" <?= ($filtros['categoria_elemento'] ?? '') === 'CAJA_PETRI' ? 'selected' : '' ?>>Caja de Petri</option>
                    <option value="RECIPIENTE_ENVASE" <?= ($filtros['categoria_elemento'] ?? '') === 'RECIPIENTE_ENVASE' ? 'selected' : '' ?>>Recipiente / Envase</option>
                    <option value="MOBILIARIO" <?= ($filtros['categoria_elemento'] ?? '') === 'MOBILIARIO' ? 'selected' : '' ?>>Mobiliario</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Estado Operativo</label>
                <select name="estado_operativo" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="DISPONIBLE" <?= ($filtros['estado_operativo'] ?? '') === 'DISPONIBLE' ? 'selected' : '' ?>>Disponible</option>
                    <option value="PRESTADO" <?= ($filtros['estado_operativo'] ?? '') === 'PRESTADO' ? 'selected' : '' ?>>Prestado</option>
                    <option value="EN_MANTENIMIENTO" <?= ($filtros['estado_operativo'] ?? '') === 'EN_MANTENIMIENTO' ? 'selected' : '' ?>>En Mantenimiento</option>
                    <option value="DADO_DE_BAJA" <?= ($filtros['estado_operativo'] ?? '') === 'DADO_DE_BAJA' ? 'selected' : '' ?>>Dado de Baja</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary bg-cefa-primary border-0">
                    <i class="bi bi-search"></i> Filtrar
                </button>
                <a href="<?= BASE_URL ?>/inventario" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x-circle"></i> Limpiar
                </a>
                <div class="form-check ms-auto align-self-center small">
                    <input class="form-check-input" type="checkbox" name="incluir_bajas" value="1" id="incluir_bajas"
                           <?= !empty($filtros['incluir_bajas']) ? 'checked' : '' ?> onchange="this.form.submit()">
                    <label class="form-check-label text-muted" for="incluir_bajas">Ver Bajas</label>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de Inventario -->
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tablaInventario">
            <thead class="table-light">
                <tr>
                    <th>Elemento / Equipo</th>
                    <th>Laboratorio</th>
                    <th>Identificadores</th>
                    <th class="text-center">Stock</th>
                    <th class="text-center">Estado Físico</th>
                    <th class="text-center">Estado Operativo</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($elementos)): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        No se encontraron elementos con los filtros aplicados.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($elementos as $elem): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold text-cefa-primary">
                                <a href="<?= BASE_URL ?>/inventario/ficha/<?= $elem['id_elemento'] ?>" class="text-decoration-none">
                                    <?= esc($elem['nombre_elemento']) ?>
                                </a>
                            </div>
                            <small class="text-muted">
                                <?= esc(str_replace('_', ' ', $elem['categoria_elemento'])) ?>
                                <?php if (!empty($elem['marca'])): ?>
                                    · <?= esc($elem['marca']) ?>
                                <?php endif; ?>
                            </small>
                        </td>
                        <td>
                            <small class="fw-semibold text-muted d-block"><?= esc($elem['nombre_laboratorio']) ?></small>
                        </td>
                        <td>
                            <?php if (!empty($elem['codigo_placa_sena'])): ?>
                                <span class="badge bg-cefa-sena mb-1 d-inline-block">Placa: <?= esc($elem['codigo_placa_sena']) ?></span>
                            <?php endif; ?>
                            <div>
                                <small class="text-muted font-monospace"><i class="bi bi-qr-code"></i> <?= esc($elem['codigo_qr']) ?></small>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border fs-6">
                                <?= $elem['cantidad_disponible'] ?> / <?= $elem['cantidad_total'] ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <?php if ($elem['estado_fisico_actual'] === 'BUENO'): ?>
                                <span class="badge bg-success">Bueno</span>
                            <?php elseif ($elem['estado_fisico_actual'] === 'REGULAR'): ?>
                                <span class="badge bg-warning text-dark">Regular</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Malo</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($elem['estado_operativo'] === 'DISPONIBLE'): ?>
                                <span class="semaphore-dot ok"></span><span class="badge bg-success bg-opacity-75">Disponible</span>
                            <?php elseif ($elem['estado_operativo'] === 'PRESTADO'): ?>
                                <span class="semaphore-dot warning"></span><span class="badge bg-primary">Prestado</span>
                            <?php elseif ($elem['estado_operativo'] === 'EN_MANTENIMIENTO'): ?>
                                <span class="semaphore-dot danger"></span><span class="badge bg-warning text-dark">Mantenimiento</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Dado de Baja</span>
                            <?php endif; ?>

                            <?php if (!empty($elem['alertas_mantenimiento'])): ?>
                                <span class="badge bg-danger ms-1" title="Alerta de mantenimiento activo"><i class="bi bi-exclamation-triangle-fill"></i></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>/inventario/ficha/<?= $elem['id_elemento'] ?>" class="btn btn-outline-primary" title="Ficha Técnica">
                                    <i class="bi bi-file-earmark-text"></i>
                                </a>
                                <a href="<?= BASE_URL ?>/inventario/etiqueta-qr/<?= $elem['id_elemento'] ?>" class="btn btn-outline-secondary" title="Imprimir Etiqueta QR">
                                    <i class="bi bi-qr-code"></i>
                                </a>
                                <?php if (tienePermiso('INVENTARIO', 'puede_editar') && $elem['activo']): ?>
                                <a href="<?= BASE_URL ?>/inventario/editar/<?= $elem['id_elemento'] ?>" class="btn btn-outline-secondary" title="Editar">
                                    <i class="bi bi-pencil"></i>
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
