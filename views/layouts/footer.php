<?php
/*
 * ============================================================================
 * LAYOUT: PIE DE PÁGINA Y CIERRE DE SHELL — MICROSTOC CEFA
 * ============================================================================
 */
?>
<?php if (estaAutenticado()): ?>
        </main><!-- /.app-main-content -->

        <!-- Footer Oficial -->
        <footer class="app-footer text-center">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span>&copy; <?= date('Y') ?> <strong>SENA</strong> — Centro de Formación Agroindustrial «La Angostura» (CEFA) · Regional Huila</span>
                <span class="text-muted">MicroStock CEFA v2.0 · Sistema de Gestión de Laboratorios</span>
            </div>
        </footer>

    </div><!-- /.app-main-wrapper -->
</div><!-- /.app-wrapper -->

<!-- Modal de Ayuda y Soporte CEFA -->
<div class="modal fade" id="modalAyuda" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-cefa-light border-0">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                    <i class="bi bi-question-circle-fill text-cefa-sena"></i> Centro de Ayuda — MicroStock CEFA
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted small mb-3">
                    Sistema Integral para el control de inventarios, préstamos, calibración de equipos y emisión técnica de informes analíticos de Aguas (LCB-AP) y Alimentos (LCB-AMA).
                </p>
                <div class="border rounded p-3 bg-light mb-3">
                    <h6 class="fw-bold text-dark mb-1 fs-7">Soporte Técnico & Administración</h6>
                    <div class="small text-muted"><i class="bi bi-person me-1"></i> María Goretti Ramírez (Instructora Líder CEFA)</div>
                    <div class="small text-muted"><i class="bi bi-envelope me-1"></i> admin@sena.edu.co</div>
                    <div class="small text-muted"><i class="bi bi-geo-alt me-1"></i> Campoalegre, Huila · Complejo La Angostura</div>
                </div>
                <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Entendido</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
