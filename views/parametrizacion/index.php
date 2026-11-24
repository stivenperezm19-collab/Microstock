<?php $tituloPagina = 'Parametrización Normativa'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php $activoTabConfig = 'parametrizacion'; require __DIR__ . '/../layouts/_tabs_configuracion.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-cefa-primary mb-0">
            <i class="bi bi-clipboard2-data"></i> Parametrización Normativa
        </h2>
        <p class="text-muted mb-0">HU-25 · Resoluciones (Res. 2115/2007), métodos analíticos, unidades y valores de referencia</p>
    </div>
</div>

<div class="row g-4">

    <!-- Formulario para agregar parámetro normativo -->
    <?php if (tienePermiso('PARAMETRIZACION', 'puede_crear')): ?>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 fw-semibold">
                <i class="bi bi-plus-circle text-primary"></i> Configurar Parámetro Normativo
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/parametrizacion/guardar-parametro" class="needs-validation" novalidate>
                    <?= campoCSRF() ?>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Ámbito <span class="text-danger">*</span></label>
                        <select name="ambito_aplicacion" class="form-select form-select-sm" required>
                            <option value="AGUA">Agua Potable</option>
                            <option value="ALIMENTO">Alimento</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Resolución / Norma <span class="text-danger">*</span></label>
                        <select name="id_norma" class="form-select form-select-sm" required>
                            <?php foreach ($normas as $n): ?>
                            <option value="<?= $n['id_norma'] ?>"><?= esc($n['numero_nombre_norma']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Nombre del Parámetro <span class="text-danger">*</span></label>
                        <input type="text" name="nombre_parametro" class="form-control form-control-sm" placeholder="Ej: pH, Cloro Libre..." required>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Tipo Análisis <span class="text-danger">*</span></label>
                            <select name="tipo_analisis" class="form-select form-select-sm" required>
                                <option value="FISICOQUIMICO">Fisicoquímico</option>
                                <option value="MICROBIOLOGICO">Microbiológico</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Unidad Medida <span class="text-danger">*</span></label>
                            <select name="id_unidad" class="form-select form-select-sm" required>
                                <?php foreach ($unidades as $u): ?>
                                <option value="<?= $u['id_unidad'] ?>"><?= esc($u['simbolo_unidad']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Método por Defecto <span class="text-danger">*</span></label>
                        <select name="id_metodo_defecto" class="form-select form-select-sm" required>
                            <?php foreach ($metodos as $m): ?>
                            <option value="<?= $m['id_metodo'] ?>"><?= esc($m['nombre_metodo']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Límite Mínimo</label>
                            <input type="number" step="any" name="valor_minimo" class="form-control form-control-sm" placeholder="Ej: 6.5">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Límite Máximo</label>
                            <input type="number" step="any" name="valor_maximo" class="form-control form-control-sm" placeholder="Ej: 9.0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Texto Valor de Referencia <span class="text-danger">*</span></label>
                        <input type="text" name="valor_referencia_texto" class="form-control form-control-sm" placeholder="Ej: 6.5 - 9.0 Unidades de pH" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-save"></i> Guardar Parámetro
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Tabla de parámetros existentes -->
    <div class="<?= tienePermiso('PARAMETRIZACION', 'puede_crear') ? 'col-lg-8' : 'col-12' ?>">
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Parámetro</th>
                            <th>Ámbito / Norma</th>
                            <th>Valor de Referencia</th>
                            <th>Método</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($parametros as $p): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= esc($p['nombre_parametro']) ?></div>
                                <small class="text-muted"><?= esc($p['tipo_analisis']) ?> · <?= esc($p['simbolo_unidad']) ?></small>
                            </td>
                            <td>
                                <span class="badge bg-secondary mb-1"><?= esc($p['ambito_aplicacion']) ?></span>
                                <div class="small text-muted"><?= esc($p['numero_nombre_norma']) ?></div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border"><?= esc($p['valor_referencia_texto']) ?></span>
                            </td>
                            <td><small class="text-muted"><?= esc($p['nombre_metodo']) ?></small></td>
                            <td class="text-center">
                                <?php if ($p['vigente']): ?>
                                    <span class="badge bg-success">Vigente</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Histórico</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($p['vigente'] && tienePermiso('PARAMETRIZACION', 'puede_editar')): ?>
                                <form method="POST" action="<?= BASE_URL ?>/parametrizacion/inactivar-vigencia/<?= $p['id_parametro_normativo'] ?>"
                                      class="d-inline" onsubmit="return confirm('¿Cerrar vigencia de este parámetro? El límite histórico quedará preservado.')">
                                    <?= campoCSRF() ?>
                                    <button type="submit" class="btn btn-outline-warning btn-sm" title="Finalizar vigencia">
                                        <i class="bi bi-stop-circle"></i>
                                    </button>
                                </form>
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

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
