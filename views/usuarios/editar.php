<?php $tituloPagina = 'Editar Usuario'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold text-cefa-primary mb-0">
                    <i class="bi bi-pencil-square"></i> Editar Usuario
                </h3>
                <p class="text-muted small mb-0">Modificación de cuenta: <?= esc($usuario['nombre_completo']) ?></p>
            </div>
            <a href="<?= BASE_URL ?>/usuarios" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Volver al listado
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <form method="POST" action="<?= BASE_URL ?>/usuarios/editar/<?= $usuario['id_usuario'] ?>" class="needs-validation" novalidate>
                    <?= campoCSRF() ?>

                    <div class="row g-3">

                        <!-- Rol -->
                        <div class="col-md-6">
                            <label for="id_rol" class="form-label fw-semibold">Rol del Sistema <span class="text-danger">*</span></label>
                            <select name="id_rol" id="id_rol" class="form-select" required>
                                <?php foreach ($roles as $rol): ?>
                                <option value="<?= $rol['id_rol'] ?>" <?= $usuario['id_rol'] == $rol['id_rol'] ? 'selected' : '' ?>>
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
                                   placeholder="Ej: Aprendiz Sena Empresa..."
                                   value="<?= esc($usuario['titulo_cargo'] ?? '') ?>">
                        </div>

                        <!-- Nombre Completo -->
                        <div class="col-md-12">
                            <label for="nombre_completo" class="form-label fw-semibold">Nombre Completo <span class="text-danger">*</span></label>
                            <input type="text" name="nombre_completo" id="nombre_completo" class="form-control"
                                   value="<?= esc($usuario['nombre_completo']) ?>" required>
                            <div class="invalid-feedback">Ingrese el nombre completo.</div>
                        </div>

                        <!-- Documento de Identidad -->
                        <div class="col-md-6">
                            <label for="documento_identidad" class="form-label fw-semibold">Documento de Identidad <span class="text-danger">*</span></label>
                            <input type="text" name="documento_identidad" id="documento_identidad" class="form-control"
                                   value="<?= esc($usuario['documento_identidad']) ?>" required>
                            <div class="invalid-feedback">Ingrese el documento de identidad.</div>
                        </div>

                        <!-- Correo Electrónico -->
                        <div class="col-md-6">
                            <label for="correo_electronico" class="form-label fw-semibold">Correo Electrónico <span class="text-danger">*</span></label>
                            <input type="email" name="correo_electronico" id="correo_electronico" class="form-control"
                                   value="<?= esc($usuario['correo_electronico']) ?>" required>
                            <div class="invalid-feedback">Ingrese un correo electrónico válido.</div>
                        </div>

                        <!-- Cambiar Contraseña (Opcional) -->
                        <div class="col-md-12">
                            <label for="contrasena" class="form-label fw-semibold">Nueva Contraseña (Opcional)</label>
                            <input type="password" name="contrasena" id="contrasena" class="form-control"
                                   placeholder="Dejar en blanco si no desea cambiarla" minlength="6">
                            <div class="form-text small">Solo diligencie este campo si necesita asignar una nueva contraseña al usuario.</div>
                        </div>

                        <!-- Periodo Semestral (Rotación) -->
                        <div class="col-md-6">
                            <label for="fecha_inicio_periodo" class="form-label fw-semibold">Fecha Inicio Periodo <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_inicio_periodo" id="fecha_inicio_periodo" class="form-control"
                                   value="<?= esc($usuario['fecha_inicio_periodo']) ?>" required>
                            <div class="invalid-feedback">Seleccione la fecha de inicio.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="fecha_fin_periodo" class="form-label fw-semibold">Fecha Fin Periodo (Rotación)</label>
                            <input type="date" name="fecha_fin_periodo" id="fecha_fin_periodo" class="form-control"
                                   value="<?= esc($usuario['fecha_fin_periodo'] ?? '') ?>">
                            <div class="form-text small">Fecha de culminación de semestre / contrato / pasantía.</div>
                        </div>

                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="<?= BASE_URL ?>/usuarios" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary bg-cefa-primary border-0">
                            <i class="bi bi-save"></i> Guardar Cambios
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
