<?php $tituloPagina = 'Préstamos Vencidos'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-danger mb-0">
            <i class="bi bi-alarm-fill"></i> Préstamos Vencidos en Laboratorios
        </h2>
        <p class="text-muted mb-0">HU-18 · Elementos y equipos con fecha y hora límite de devolución superada</p>
    </div>
    <a href="<?= BASE_URL ?>/prestamos" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Volver a Todos los Préstamos
    </a>
</div>

<?php if (empty($prestamosVencidos)): ?>
<div class="card border-0 shadow-sm text-center py-5">
    <div class="card-body">
        <i class="bi bi-check-circle-fill display-4 text-success mb-3 d-block"></i>
        <h4 class="fw-bold text-cefa-primary">Sin Préstamos Vencidos</h4>
        <p class="text-muted mb-0">Todos los préstamos activos se encuentran dentro del plazo establecido o han sido devueltos oportunamente.</p>
    </div>
</div>
<?php else: ?>
<div class="card border-0 shadow-sm border-start border-danger border-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Equipo / Elemento</th>
                    <th>Laboratorio</th>
                    <th>Solicitante Responsable</th>
                    <th>Fecha Compromiso</th>
                    <th class="text-center">Tiempo de Retraso</th>
                    <th class="text-center">Acción Inmediata</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($prestamosVencidos as $v): ?>
                <?php
                    $minutos = (int)$v['minutos_retraso'];
                    $horas   = floor($minutos / 60);
                    $dias    = floor($horas / 24);
                    $tiempoTxt = ($dias > 0) ? "{$dias} día(s) y " . ($horas % 24) . " h" : "{$horas} hora(s)";
                ?>
                <tr>
                    <td>
                        <div class="fw-semibold text-danger"><?= esc($v['nombre_elemento']) ?></div>
                        <small class="text-muted">
                            <?php if (!empty($v['codigo_placa_sena'])): ?>
                                Placa SENA: <?= esc($v['codigo_placa_sena']) ?> ·
                            <?php endif; ?>
                            Cant: <?= $v['cantidad_prestada'] ?>
                        </small>
                    </td>
                    <td><?= esc($v['nombre_laboratorio']) ?></td>
                    <td>
                        <div class="fw-semibold"><?= esc($v['solicitante_nombre']) ?></div>
                        <small class="text-muted">Doc: <?= esc($v['solicitante_doc']) ?></small>
                    </td>
                    <td class="text-danger fw-semibold">
                        <?= date('d/m/Y H:i', strtotime($v['fecha_compromiso_devolucion'])) ?>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-danger fs-7">
                            <i class="bi bi-clock"></i> Retraso: <?= $tiempoTxt ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="<?= BASE_URL ?>/prestamos/devolucion/<?= $v['id_prestamo'] ?>" class="btn btn-danger btn-sm">
                            <i class="bi bi-box-arrow-in-left"></i> Registrar Recepción
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
