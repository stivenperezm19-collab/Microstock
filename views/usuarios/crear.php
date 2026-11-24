<?php $tituloPagina = 'Nuevo Usuario'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold text-cefa-primary mb-0">
                    <i class="bi bi-person-plus"></i> Registrar Usuario
                </h3>
                <p class="text-muted small mb-0">HU-17 · Creación de cuenta con rol, credenciales y periodo de vigencia</p>
            </div>
            <a href="<?= BASE_URL ?>/usuarios" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Volver al listado
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <form method="POST" action="<?= BASE_URL ?>/usuarios/crear" class="needs-validation" novalidate>
                    <?= campoCSRF() ?>

                    <div class="row g-3">

                        <!-- Rol -->
                        <div class="col-md-6">
                            <label for="id_rol" class="form-label fw-semibold">Rol del Sistema <span class="text-danger">*</span></label>
                            <select name="id_rol" id="id_rol" class="form-select" required>
                                <option value="">-- Seleccione un rol --</option>
                                <?php foreach ($roles as $rol): ?>
                                <option value="<?= $rol['id_rol'] ?>" <?= old('id_rol') == $rol['id_rol'] ? 'selected' : '' ?>>
                                    <?= esc($rol['nombre_rol']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Seleccione el rol del usuario.</div>
                        </div>

                        <!-- Cargo -->
                        <div class="col-md-6">
                            <label for="titulo_cargo" class="form-label fw-semibold">Título o Cargo Institucional</label>
                            <input type="text" name="titulo_cargo" id="titulo_cargo" class="form-control"
                                   placeholder="Ej: Aprendiz Sena Empresa, Microbiólogo..."
                                   value="<?= old('titulo_cargo') ?>">
                        </div>

                        <!-- Nombre Completo -->
                        <div class="col-md-12">
                            <label for="nombre_completo" class="form-label fw-semibold">Nombre Completo <span class="text-danger">*</span></label>
                            <input type="text" name="nombre_completo" id="nombre_completo" class="form-control"
                                   placeholder="Nombres y apellidos completos"
                                   value="<?= old('nombre_completo') ?>" required>
                            <div class="invalid-feedback">Ingrese el nombre completo.</div>
                        </div>

                        <!-- Documento de Identidad -->
                        <div class="col-md-6">
                            <label for="documento_identidad" class="form-label fw-semibold">Documento de Identidad <span class="text-danger">*</span></label>
                            <input type="text" name="documento_identidad" id="documento_identidad" class="form-control"
                                   placeholder="C.C., T.I., C.E."
                                   value="<?= old('documento_identidad') ?>" required>
                            <div class="invalid-feedback">Ingrese el documento de identidad.</div>
                        </div>

                        <!-- Correo Electrónico -->
                        <div class="col-md-6">
                            <label for="correo_electronico" class="form-label fw-semibold">Correo Electrónico <span class="text-danger">*</span></label>
                            <input type="email" name="correo_electronico" id="correo_electronico" class="form-control"
                                   placeholder="usuario@sena.edu.co"
                                   value="<?= old('correo_electronico') ?>" required>
                            <div class="invalid-feedback">Ingrese un correo electrónico válido.</div>
                        </div>

                        <!-- Contraseña Inicial -->
                        <div class="col-md-12">
                            <label for="contrasena" class="form-label fw-semibold">Contraseña Inicial <span class="text-danger">*</span></label>
                            <input type="password" name="contrasena" id="contrasena" class="form-control"
                                   placeholder="Mínimo 6 caracteres" minlength="6" required>
                            <div class="form-text small">La contraseña será cifrada con algoritmo BCRYPT seguro antes de guardarse.</div>
                            <div class="invalid-feedback">Ingrese una contraseña de al menos 6 caracteres.</div>
                        </div>

                        <!-- Periodo Semestral (Rotación) -->
                        <div class="col-md-6">
                            <label for="fecha_inicio_periodo" class="form-label fw-semibold">Fecha Inicio Periodo <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_inicio_periodo" id="fecha_inicio_periodo" class="form-control"
                                   value="<?= old('fecha_inicio_periodo', date('Y-m-d')) ?>" required>
                            <div class="invalid-feedback">Seleccione la fecha de inicio.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="fecha_fin_periodo" class="form-label fw-semibold">Fecha Fin Periodo (Rotación)</label>
                            <input type="date" name="fecha_fin_periodo" id="fecha_fin_periodo" class="form-control"
                                   value="<?= old('fecha_fin_periodo') ?>">
                            <div class="form-text small">Opcional. Al vencer la fecha, el usuario no podrá ingresar hasta ser reactivado.</div>
                        </div>

                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="<?= BASE_URL ?>/usuarios" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary bg-cefa-primary border-0">
                            <i class="bi bi-check-circle"></i> Guardar Usuario
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
