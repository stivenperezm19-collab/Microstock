<?php $tituloPagina = 'Usuarios'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php $activoTabConfig = 'usuarios'; require __DIR__ . '/../layouts/_tabs_configuracion.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-cefa-primary mb-0">
            <i class="bi bi-people"></i> Gestión de Usuarios
        </h2>
        <p class="text-muted mb-0">HU-17 · Administración de cuentas, roles y rotación semestral</p>
    </div>
    <?php if (tienePermiso('SEGURIDAD', 'puede_crear')): ?>
    <a href="<?= BASE_URL ?>/usuarios/crear" class="btn btn-primary">
        <i class="bi bi-person-plus"></i> Nuevo Usuario
    </a>
    <?php endif; ?>
</div>

<!-- Filtros -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-2">
        <form method="GET" action="<?= BASE_URL ?>/usuarios" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Buscar</label>
                <input type="text" name="buscar" class="form-control form-control-sm"
                       placeholder="Nombre, documento o correo..."
                       value="<?= esc($filtros['buscar'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Rol</label>
                <select name="rol" class="form-select form-select-sm">
                    <option value="">Todos los roles</option>
                    <?php foreach ($roles as $rol): ?>
                    <option value="<?= $rol['id_rol'] ?>"
                            <?= ($filtros['rol'] ?? '') == $rol['id_rol'] ? 'selected' : '' ?>>
                        <?= esc($rol['nombre_rol']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Estado</label>
                <select name="estado" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="1" <?= ($filtros['estado'] ?? '') === '1' ? 'selected' : '' ?>>Activos</option>
                    <option value="0" <?= ($filtros['estado'] ?? '') === '0' ? 'selected' : '' ?>>Inactivos</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-search"></i> Filtrar
                </button>
                <a href="<?= BASE_URL ?>/usuarios" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x-circle"></i> Limpiar
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de Usuarios -->
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nombre Completo</th>
                    <th>Documento</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Periodo</th>
                    <th class="text-center">Estado</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($usuarios)): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        No se encontraron usuarios con los filtros aplicados.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= esc($u['nombre_completo']) ?></div>
                            <?php if (!empty($u['titulo_cargo'])): ?>
                            <small class="text-muted"><?= esc($u['titulo_cargo']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($u['documento_identidad']) ?></td>
                        <td><small><?= esc($u['correo_electronico']) ?></small></td>
                        <td>
                            <span class="badge bg-primary bg-opacity-75"><?= esc($u['nombre_rol']) ?></span>
                        </td>
                        <td>
                            <small class="text-muted">
                                <?= date('d/m/Y', strtotime($u['fecha_inicio_periodo'])) ?>
                                <?php if (!empty($u['fecha_fin_periodo'])): ?>
                                    — <?= date('d/m/Y', strtotime($u['fecha_fin_periodo'])) ?>
                                <?php endif; ?>
                            </small>
                        </td>
                        <td class="text-center">
                            <?php if ($u['activo']): ?>
                                <span class="badge bg-success"><i class="bi bi-check-circle"></i> Activo</span>
                            <?php else: ?>
                                <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Inactivo</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <?php if (tienePermiso('SEGURIDAD', 'puede_editar')): ?>
                                <a href="<?= BASE_URL ?>/usuarios/editar/<?= $u['id_usuario'] ?>"
                                   class="btn btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <?php endif; ?>

                                <?php if (tienePermiso('SEGURIDAD', 'puede_editar') && $u['id_usuario'] != $_SESSION['usuario_id']): ?>
                                <form method="POST" action="<?= BASE_URL ?>/usuarios/cambiar-estado/<?= $u['id_usuario'] ?>"
                                      class="d-inline" onsubmit="return confirm('<?= $u['activo'] ? '¿Desactivar este usuario? No podrá iniciar sesión.' : '¿Reactivar este usuario?' ?>')">
                                    <?= campoCSRF() ?>
                                    <?php if ($u['activo']): ?>
                                    <button type="submit" class="btn btn-outline-warning" title="Desactivar">
                                        <i class="bi bi-pause-circle"></i>
                                    </button>
                                    <?php else: ?>
                                    <button type="submit" class="btn btn-outline-success" title="Reactivar">
                                        <i class="bi bi-play-circle"></i>
                                    </button>
                                    <?php endif; ?>
                                </form>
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
