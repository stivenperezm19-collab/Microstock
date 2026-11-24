<?php $tituloPagina = 'Nuevo Elemento de Inventario'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-9">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold text-cefa-primary mb-0">
                    <i class="bi bi-box-seam"></i> Registrar Elemento en Inventario
                </h3>
                <p class="text-muted small mb-0">HU-04 · Registro diferenciado de equipos con placa SENA y materiales por cantidad</p>
            </div>
            <a href="<?= BASE_URL ?>/inventario" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Volver al inventario
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <form method="POST" action="<?= BASE_URL ?>/inventario/crear" class="needs-validation" id="formElemento" novalidate>
                    <?= campoCSRF() ?>

                    <h5 class="fw-bold text-cefa-primary border-bottom pb-2 mb-3">1. Datos Generales y Ubicación</h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="id_laboratorio" class="form-label fw-semibold">Laboratorio Asignado <span class="text-danger">*</span></label>
                            <select name="id_laboratorio" id="id_laboratorio" class="form-select" required>
                                <option value="">-- Seleccione Laboratorio --</option>
                                <?php foreach ($laboratorios as $lab): ?>
                                <option value="<?= $lab['id_laboratorio'] ?>" <?= old('id_laboratorio') == $lab['id_laboratorio'] ? 'selected' : '' ?>>
                                    <?= esc($lab['nombre_laboratorio']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Seleccione el laboratorio.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="categoria_elemento" class="form-label fw-semibold">Categoría del Elemento <span class="text-danger">*</span></label>
                            <select name="categoria_elemento" id="categoria_elemento" class="form-select" required>
                                <option value="EQUIPO_DEVOLUTIVO" <?= old('categoria_elemento', 'EQUIPO_DEVOLUTIVO') === 'EQUIPO_DEVOLUTIVO' ? 'selected' : '' ?>>Equipo Devolutivo (Con Ficha Técnica y Placa SENA)</option>
                                <option value="VIDRIERIA" <?= old('categoria_elemento') === 'VIDRIERIA' ? 'selected' : '' ?>>Vidriería (Control por cantidad)</option>
                                <option value="CAJA_PETRI" <?= old('categoria_elemento') === 'CAJA_PETRI' ? 'selected' : '' ?>>Caja de Petri (Control por cantidad)</option>
                                <option value="RECIPIENTE_ENVASE" <?= old('categoria_elemento') === 'RECIPIENTE_ENVASE' ? 'selected' : '' ?>>Recipiente / Envase</option>
                                <option value="MOBILIARIO" <?= old('categoria_elemento') === 'MOBILIARIO' ? 'selected' : '' ?>>Mobiliario</option>
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label for="nombre_elemento" class="form-label fw-semibold">Nombre del Elemento / Equipo <span class="text-danger">*</span></label>
                            <input type="text" name="nombre_elemento" id="nombre_elemento" class="form-control"
                                   placeholder="Ej: Autoclave Vertical, Pipeta Graduada 10 mL, Erlenmeyer..."
                                   value="<?= old('nombre_elemento') ?>" required>
                            <div class="invalid-feedback">Ingrese el nombre del elemento.</div>
                        </div>

                        <div class="col-md-4" id="colCantidad">
                            <label for="cantidad_total" class="form-label fw-semibold">Cantidad Total <span class="text-danger">*</span></label>
                            <input type="number" name="cantidad_total" id="cantidad_total" class="form-control"
                                   min="1" value="<?= old('cantidad_total', '1') ?>" required>
                            <div class="form-text small" id="cantHelp">Para equipos devolutivos la cantidad es fija (1).</div>
                        </div>

                        <div class="col-md-6" id="colPlacaSena">
                            <label for="codigo_placa_sena" class="form-label fw-semibold">Código Placa SENA</label>
                            <input type="text" name="codigo_placa_sena" id="codigo_placa_sena" class="form-control"
                                   placeholder="Ej: 9210-001248"
                                   value="<?= old('codigo_placa_sena') ?>">
                            <div class="form-text small">Obligatorio en equipos inventariables institucionalmente.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="estado_fisico_actual" class="form-label fw-semibold">Estado Físico Inicial <span class="text-danger">*</span></label>
                            <select name="estado_fisico_actual" id="estado_fisico_actual" class="form-select" required>
                                <option value="BUENO" <?= old('estado_fisico_actual', 'BUENO') === 'BUENO' ? 'selected' : '' ?>>Bueno</option>
                                <option value="REGULAR" <?= old('estado_fisico_actual') === 'REGULAR' ? 'selected' : '' ?>>Regular</option>
                                <option value="MALO" <?= old('estado_fisico_actual') === 'MALO' ? 'selected' : '' ?>>Malo</option>
                            </select>
                        </div>
                    </div>

                    <!-- SECCIÓN: FICHA TÉCNICA (SOLO EQUIPOS) -->
                    <div id="seccionFichaTecnica">
                        <h5 class="fw-bold text-cefa-primary border-bottom pb-2 mb-3">2. Ficha Técnica Integrada del Equipo</h5>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label for="marca" class="form-label fw-semibold">Marca</label>
                                <input type="text" name="marca" id="marca" class="form-control" placeholder="Ej: Memmert, Boeco, Hanna..." value="<?= old('marca') ?>">
                            </div>
                            <div class="col-md-4">
                                <label for="modelo" class="form-label fw-semibold">Modelo</label>
                                <input type="text" name="modelo" id="modelo" class="form-control" placeholder="Ej: UN-55, HI-98194..." value="<?= old('modelo') ?>">
                            </div>
                            <div class="col-md-4">
                                <label for="numero_serie" class="form-label fw-semibold">Número de Serie</label>
                                <input type="text" name="numero_serie" id="numero_serie" class="form-control" placeholder="No. de fábrica" value="<?= old('numero_serie') ?>">
                            </div>
                            <div class="col-md-4">
                                <label for="fecha_adquisicion" class="form-label fw-semibold">Fecha de Adquisición</label>
                                <input type="date" name="fecha_adquisicion" id="fecha_adquisicion" class="form-control" value="<?= old('fecha_adquisicion') ?>">
                            </div>
                            <div class="col-md-8">
                                <label for="especificaciones_operacion" class="form-label fw-semibold">Especificaciones de Operación</label>
                                <input type="text" name="especificaciones_operacion" id="especificaciones_operacion" class="form-control"
                                       placeholder="Voltaje, rango de temperatura, precisión, calibración..." value="<?= old('especificaciones_operacion') ?>">
                            </div>
                            <div class="col-12">
                                <label for="condiciones_conservacion" class="form-label fw-semibold">Condiciones de Conservación y Manejo</label>
                                <textarea name="condiciones_conservacion" id="condiciones_conservacion" class="form-control" rows="2"
                                          placeholder="Cuidados, limpieza, requerimientos ambientales..."><?= old('condiciones_conservacion') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="observaciones" class="form-label fw-semibold">Observaciones Generales</label>
                        <textarea name="observaciones" id="observaciones" class="form-control" rows="2"
                                  placeholder="Notas adicionales sobre ubicación física, estante o gabinete..."><?= old('observaciones') ?></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= BASE_URL ?>/inventario" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary bg-cefa-primary border-0">
                            <i class="bi bi-check-circle"></i> Guardar en Inventario
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectCategoria = document.getElementById('categoria_elemento');
    const seccionFicha = document.getElementById('seccionFichaTecnica');
    const colPlaca = document.getElementById('colPlacaSena');
    const inputCant = document.getElementById('cantidad_total');
    const cantHelp = document.getElementById('cantHelp');

    function alternarCampos() {
        const cat = selectCategoria.value;
        if (cat === 'EQUIPO_DEVOLUTIVO') {
            seccionFicha.classList.remove('d-none');
            colPlaca.classList.remove('d-none');
            inputCant.value = '1';
            inputCant.setAttribute('readonly', 'readonly');
            cantHelp.innerText = 'Para equipos devolutivos la cantidad es fija (1 por placa/unidad).';
        } else {
            seccionFicha.classList.add('d-none');
            colPlaca.classList.add('d-none');
            inputCant.removeAttribute('readonly');
            cantHelp.innerText = 'Indique la cantidad total en existencia para este material.';
        }
    }

    selectCategoria.addEventListener('change', alternarCampos);
    alternarCampos();
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
