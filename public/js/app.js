/* ============================================================================
   MICROSTOC CEFA - JAVASCRIPT GLOBAL & CONTROLADORES DE INTERFAZ
   ============================================================================ */

document.addEventListener('DOMContentLoaded', function () {

    // 1. CONTROLADOR DE SIDEBAR LATERAL RESPONSIVE
    const sidebar = document.getElementById('appSidebar');
    const sidebarOpenBtn = document.getElementById('sidebarOpenBtn');
    const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');

    function openSidebar() {
        if (sidebar && sidebarBackdrop) {
            sidebar.classList.add('show');
            sidebarBackdrop.classList.add('show');
            document.body.classList.add('overflow-hidden');
        }
    }

    function closeSidebar() {
        if (sidebar && sidebarBackdrop) {
            sidebar.classList.remove('show');
            sidebarBackdrop.classList.remove('show');
            document.body.classList.remove('overflow-hidden');
        }
    }

    if (sidebarOpenBtn) sidebarOpenBtn.addEventListener('click', openSidebar);
    if (sidebarCloseBtn) sidebarCloseBtn.addEventListener('click', closeSidebar);
    if (sidebarBackdrop) sidebarBackdrop.addEventListener('click', closeSidebar);

    // 2. VALIDACIÓN DE FORMULARIOS HTML5 CON ESTILOS BOOTSTRAP 5
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // 3. AUTO-DESVANECIMIENTO DE ALERTAS FLASH (5 SEGUNDOS)
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) {
                bsAlert.close();
            }
        }, 5000);
    });

    // 4. FILTRO INSTANTÁNEO EN TABLAS (CLIENT-SIDE QUICK SEARCH)
    // Uso: <input type="text" data-table-filter="#miTabla" placeholder="Filtrar...">
    const filterInputs = document.querySelectorAll('[data-table-filter]');
    filterInputs.forEach(function (input) {
        const targetSelector = input.getAttribute('data-table-filter');
        const targetTable = document.querySelector(targetSelector);
        if (!targetTable) return;

        input.addEventListener('keyup', function () {
            const term = this.value.toLowerCase().trim();
            const rows = targetTable.querySelectorAll('tbody tr');

            rows.forEach(function (row) {
                // Si la fila es un mensaje vacío o de colspan, ignorar
                if (row.querySelector('td[colspan]')) return;

                const text = row.textContent.toLowerCase();
                if (text.includes(term)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });

    // 5. CONFIRMACIONES INTERACTIVAS ANTE ACCIONES CRÍTICAS
    // Uso: <form data-confirm="¿Está seguro de dar de baja este equipo?">
    const confirmForms = document.querySelectorAll('form[data-confirm]');
    confirmForms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            const message = form.getAttribute('data-confirm') || '¿Desea continuar con esta acción?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });

    // 6. TOGGLE VISIBILIDAD DE CONTRASEÑAS
    const togglePassBtn = document.getElementById('togglePassword');
    if (togglePassBtn) {
        togglePassBtn.addEventListener('click', function () {
            const passInput = document.getElementById('contrasena');
            if (passInput) {
                const isPass = passInput.type === 'password';
                passInput.type = isPass ? 'text' : 'password';
                this.innerHTML = isPass ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
            }
        });
    }

});
