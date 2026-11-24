<?php $tituloPagina = 'Error 404'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex flex-column align-items-center justify-content-center error-container">
    <h1 class="display-1 text-cefa-primary fw-bold">404</h1>
    <p class="lead text-muted">La página que buscas no existe.</p>
    <a href="<?= BASE_URL ?>/dashboard" class="btn btn-primary mt-3">
        <i class="bi bi-house"></i> Volver al inicio
    </a>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
