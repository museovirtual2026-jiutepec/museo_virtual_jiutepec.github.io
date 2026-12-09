<!-- Widget flotante de Accesibilidad Universal -->
<div id="accessibilityWidget" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999;">
    <button onclick="toggleAccessibilityMenu()" class="btn btn-dark rounded-circle shadow-lg p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; background-color: #0b2545; border: 2px solid #fff;" title="Opciones de Accesibilidad">
        <i class="fa-solid fa-universal-access fa-lg text-white"></i>
    </button>

    <div id="accessibilityMenu" class="card shadow-lg border-0 rounded-4 p-3 d-none mt-2" style="width: 250px; background: #fff;">
        <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">
            <i class="fa-solid fa-universal-access text-primary"></i> Accesibilidad
        </h6>
        <div class="d-grid gap-2">
            <button onclick="cambiarTamanioTexto(1)" class="btn btn-outline-dark btn-sm fw-semibold text-start">
                <i class="fa-solid fa-plus me-1"></i> Aumentar Texto
            </button>
            <button onclick="cambiarTamanioTexto(-1)" class="btn btn-outline-dark btn-sm fw-semibold text-start">
                <i class="fa-solid fa-minus me-1"></i> Reducir Texto
            </button>
            <button onclick="toggleContraste()" class="btn btn-outline-dark btn-sm fw-semibold text-start">
                <i class="fa-solid fa-circle-half-stroke me-1"></i> Contraste Alto
            </button>
            <button onclick="resetAccesibilidad()" class="btn btn-light btn-sm text-muted text-start">
                <i class="fa-solid fa-rotate-right me-1"></i> Restablecer
            </button>
        </div>
    </div>
</div>

<script>
    function toggleAccessibilityMenu() {
        const menu = document.getElementById('accessibilityMenu');
        menu.classList.toggle('d-none');
    }

    let fontSizeMultiplier = 1;
    function cambiarTamanioTexto(n) {
        fontSizeMultiplier += n * 0.1;
        document.body.style.fontSize = fontSizeMultiplier + 'em';
    }

    let altoContraste = false;
    function toggleContraste() {
        altoContraste = !altoContraste;
        if (altoContraste) {
            document.body.style.backgroundColor = '#000';
            document.body.style.color = '#fff';
            document.querySelectorAll('.card').forEach(c => { c.style.backgroundColor = '#111'; c.style.color = '#fff'; });
        } else {
            location.reload();
        }
    }

    function resetAccesibilidad() {
        location.reload();
    }
</script>