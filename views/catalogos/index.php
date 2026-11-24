<?php $tituloPagina = 'Catálogos Maestros'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php $activoTabConfig = 'catalogos'; require __DIR__ . '/../layouts/_tabs_configuracion.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-cefa-primary mb-0">
            <i class="bi bi-journal-text"></i> Catálogos Maestros
        </h2>
        <p class="text-muted mb-0">HU-24 · Programas, fichas de formación, empresas/clientes y productos</p>
    </div>
</div>

<!-- Pestañas de navegación -->
<ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
    <li class="nav-item">
        <a class="nav-link <?= $tab === 'programas' ? 'active' : '' ?>" href="<?= BASE_URL ?>/catalogos?tab=programas">
            <i class="bi bi-mortarboard"></i> Programas y Fichas
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $tab === 'empresas' ? 'active' : '' ?>" href="<?= BASE_URL ?>/catalogos?tab=empresas">
            <i class="bi bi-building"></i> Clientes y Empresas
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $tab === 'productos' ? 'active' : '' ?>" href="<?= BASE_URL ?>/catalogos?tab=productos">
            <i class="bi bi-egg-fried"></i> Tipos y Productos
        </a>
    </li>
</ul>

<?php if ($tab === 'programas'): ?>
<!-- TAB: PROGRAMAS Y FICHAS -->
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 fw-semibold">
                <i class="bi bi-plus-circle text-primary"></i> Nuevo Programa
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/catalogos/guardar-programa" class="needs-validation" novalidate>
                    <?= campoCSRF() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nombre del Programa <span class="text-danger">*</span></label>
                        <input type="text" name="nombre_programa" class="form-control" placeholder="Ej: Técnico en Panadería" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Guardar Programa</button>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 fw-semibold">
                <i class="bi bi-plus-circle text-success"></i> Nueva Ficha de Formación
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/catalogos/guardar-ficha" class="needs-validation" novalidate>
                    <?= campoCSRF() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Programa <span class="text-danger">*</span></label>
                        <select name="id_programa" class="form-select" required>
                            <option value="">-- Seleccione --</option>
                            <?php foreach ($programas as $prog): ?>
                            <option value="<?= $prog['id_programa'] ?>"><?= esc($prog['nombre_programa']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Número de Ficha <span class="text-danger">*</span></label>
                        <input type="text" name="numero_ficha" class="form-control" placeholder="Ej: 2693529" required>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm w-100">Guardar Ficha</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 fw-semibold">
                <i class="bi bi-list-check"></i> Fichas y Programas Activos
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Programa de Formación</th>
                            <th class="text-center">Número de Ficha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($fichas)): ?>
                        <tr><td colspan="2" class="text-center text-muted py-4">No hay fichas registradas.</td></tr>
                        <?php else: ?>
                            <?php foreach ($fichas as $f): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($f['nombre_programa']) ?></td>
                                <td class="text-center"><span class="badge bg-primary fs-6"><?= esc($f['numero_ficha']) ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php elseif ($tab === 'empresas'): ?>
<!-- TAB: EMPRESAS Y CLIENTES -->
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 fw-semibold">
                <i class="bi bi-plus-circle text-primary"></i> Registrar Empresa / Cliente
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/catalogos/guardar-empresa" class="needs-validation" novalidate>
                    <?= campoCSRF() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Razón Social o Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="nombre_empresa" class="form-control" placeholder="Ej: Hacienda La Angostura" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">NIT / Documento <span class="text-danger">*</span></label>
                        <input type="text" name="nit" class="form-control" placeholder="Ej: 899999034-1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Municipio <span class="text-danger">*</span></label>
                        <input type="text" name="municipio" class="form-control" placeholder="Ej: Campoalegre" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Dirección</label>
                        <input type="text" name="direccion" class="form-control" placeholder="Vía o dirección física">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="es_interno_cefa" id="es_interno_cefa" value="1">
                        <label class="form-check-label small" for="es_interno_cefa">
                            <strong>Es cliente interno SENA CEFA</strong>
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Guardar Empresa</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Empresa / Cliente</th>
                            <th>NIT</th>
                            <th>Municipio</th>
                            <th class="text-center">Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($empresas as $emp): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($emp['nombre_empresa']) ?></td>
                            <td><?= esc($emp['nit']) ?></td>
                            <td><?= esc($emp['municipio']) ?></td>
                            <td class="text-center">
                                <?php if ($emp['es_interno_cefa']): ?>
                                    <span class="badge bg-success">Interno CEFA</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Cliente Externo</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php elseif ($tab === 'productos'): ?>
<!-- TAB: PRODUCTOS Y FAMILIAS -->
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 fw-semibold">
                <i class="bi bi-plus-circle text-primary"></i> Registrar Producto Alimenticio
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/catalogos/guardar-producto" class="needs-validation" novalidate>
                    <?= campoCSRF() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Familia / Tipo de Producto <span class="text-danger">*</span></label>
                        <select name="id_tipo_producto" class="form-select" required>
                            <option value="">-- Seleccione Familia --</option>
                            <?php foreach ($tipos as $t): ?>
                            <option value="<?= $t['id_tipo_producto'] ?>"><?= esc($t['nombre_tipo_producto']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nombre del Producto <span class="text-danger">*</span></label>
                        <input type="text" name="nombre_producto" class="form-control" placeholder="Ej: Yogur de Café, Queso Pera..." required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Guardar Producto</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Familia Normativa</th>
                            <th>Nombre del Producto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $prod): ?>
                        <tr>
                            <td><span class="badge bg-warning text-dark"><?= esc($prod['nombre_tipo_producto']) ?></span></td>
                            <td class="fw-semibold"><?= esc($prod['nombre_producto']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
