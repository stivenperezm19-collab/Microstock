<?php $tituloPagina = 'Escáner QR Móvil'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-6">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold text-cefa-primary mb-0">
                    <i class="bi bi-qr-code-scan"></i> Escanear Código QR
                </h3>
                <p class="text-muted small mb-0">HU-09 · Identificación rápida de equipos desde dispositivo móvil</p>
            </div>
            <a href="<?= BASE_URL ?>/inventario" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>

        <!-- Búsqueda Manual / Alternativa por Placa o Código (HU-09, Escenario 4) -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 fw-semibold">
                <i class="bi bi-search text-primary"></i> Identificación Manual (Placa SENA o Código QR)
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/inventario/escanear">
                    <div class="input-group">
                        <input type="text" name="codigo" class="form-control"
                               placeholder="Ingrese placa SENA (ej: 9210-001) o código QR..."
                               autofocus required>
                        <button type="submit" class="btn btn-primary bg-cefa-primary border-0">
                            <i class="bi bi-arrow-right"></i> Buscar Ficha
                        </button>
                    </div>
                    <div class="form-text small mt-2">
                        Si la etiqueta física está desgastada o la cámara no tiene permisos, digite el código aquí.
                    </div>
                </form>
            </div>
        </div>

        <!-- Cámara para escaneo QR móvil -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 fw-semibold d-flex justify-content-between align-items-center">
                <span><i class="bi bi-camera text-success"></i> Escáner por Cámara</span>
                <button type="button" id="btnIniciarCamara" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-play-circle"></i> Iniciar Cámara
                </button>
            </div>
            <div class="card-body text-center p-4">
                <div id="reader" class="mx-auto rounded border bg-light d-none scanner-box"></div>
                <div id="cameraStatus" class="text-muted small">
                    Presione «Iniciar Cámara» para habilitar la lectura de códigos QR adheridos a los equipos.
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Librería ligera HTML5 QR Code -->
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnIniciar = document.getElementById('btnIniciarCamara');
    const readerDiv = document.getElementById('reader');
    const statusDiv = document.getElementById('cameraStatus');
    let html5QrCode = null;

    btnIniciar.addEventListener('click', function () {
        if (!html5QrCode) {
            html5QrCode = new Html5Qrcode("reader");
            readerDiv.classList.remove('d-none');
            statusDiv.innerText = "Apunte la cámara al código QR del equipo...";

            html5QrCode.start(
                { facingMode: "environment" },
                { fps: 10, qrbox: { width: 250, height: 250 } },
                function (decodedText) {
                    html5QrCode.stop().then(() => {
                        // Enviar texto decodificado
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = '<?= BASE_URL ?>/inventario/escanear';

                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'codigo';
                        input.value = decodedText;

                        form.appendChild(input);
                        document.body.appendChild(form);
                        form.submit();
                    });
                },
                function (errorMessage) {
                    // scanning...
                }
            ).catch(err => {
                readerDiv.classList.add('d-none');
                statusDiv.innerHTML = '<span class="text-danger"><i class="bi bi-exclamation-triangle"></i> No se pudo acceder a la cámara o no se concedieron permisos. Use la búsqueda manual arriba.</span>';
            });
        }
    });
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
