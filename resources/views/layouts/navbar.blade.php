<!-- ESTILOS Y COMPORTAMIENTO RESPONSIVO DEL MENÚ Y CONTENIDO -->
<style>
    .sidebar-container {
        position: fixed;
        top: 70px;
        left: 0;
        width: 260px;
        height: calc(100vh - 70px);
        background: #fff;
        border-right: 1px solid #dee2e6;
        overflow-y: auto;
        z-index: 1030;
        transition: all 0.3s ease;
    }
    .main-content-wrapper {
        margin-left: 260px;
        margin-top: 75px;
        padding: 25px;
        transition: all 0.3s ease;
    }
    @media (max-width: 992px) {
        .sidebar-container {
            display: none;
            position: fixed;
            top: 75px;
            left: 15px;
            width: 270px;
            max-height: 78vh;
            overflow-y: auto;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25) !important;
            border: 1px solid rgba(0,0,0,0.1);
            z-index: 1060;
            background-color: #fff;
        }
        .sidebar-container.show-menu {
            display: block !important;
            animation: fadeInPopup 0.15s ease-out forwards;
        }
        .main-content-wrapper {
            margin-left: 0 !important;
            margin-top: 85px !important;
            padding: 15px !important;
        }
    }
    @keyframes fadeInPopup {
        from { opacity: 0; transform: scale(0.95) translateY(-5px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
</style>

<!-- CONTENEDOR DEL MENÚ DE NAVEGACIÓN -->
<div class="sidebar-container shadow-sm" id="menuFlotanteMovil">
    <div class="list-group list-group-flush px-2 py-3">
        
        @php $rol = auth()->user()->idRol ?? 1; @endphp

        {{-- 🟢 ACCESIBLE PARA ADMINISTRADOR (1) Y PERSONAL INTERNO (2) --}}
        @if($rol == 1 || $rol == 2)
            <a href="{{ route('salas.index') }}" class="list-group-item list-group-item-action border-0 rounded-3 mb-2 py-2 px-3 {{ request()->routeIs('salas.*') ? 'bg-primary text-white fw-semibold shadow-sm' : 'text-dark' }}">
                <i class="fa-solid fa-door-open me-2"></i> Salas y QR
            </a>
        @endif

        {{-- 🟢 ACCESIBLE EXCLUSIVAMENTE PARA ADMINISTRADOR (1) --}}
        @if($rol == 1)
            <a href="{{ route('usuarios.index') }}" class="list-group-item list-group-item-action border-0 rounded-3 mb-2 py-2 px-3 {{ request()->routeIs('usuarios.*') ? 'bg-primary text-white fw-semibold shadow-sm' : 'text-dark' }}">
                <i class="fa-solid fa-users me-2"></i> Usuarios
            </a>
        @endif

        {{-- 🟢 ACCESIBLE PARA ADMINISTRADOR (1) Y PERSONAL INTERNO (2) --}}
        @if($rol == 1 || $rol == 2)
            <a href="{{ route('recursos.index') }}" class="list-group-item list-group-item-action border-0 rounded-3 mb-2 py-2 px-3 {{ request()->routeIs('recursos.*') ? 'bg-primary text-white fw-semibold shadow-sm' : 'text-dark' }}">
                <i class="fa-solid fa-shapes me-2"></i> Recursos Educativos
            </a>

            <a href="{{ route('audioteca.index') }}" class="list-group-item list-group-item-action border-0 rounded-3 mb-2 py-2 px-3 {{ request()->routeIs('audioteca.*') ? 'bg-primary text-white fw-semibold shadow-sm' : 'text-dark' }}">
                <i class="fa-solid fa-headphones me-2"></i> Audioteca
            </a>

            <a href="{{ route('referencias.index') }}" class="list-group-item list-group-item-action border-0 rounded-3 mb-2 py-2 px-3 {{ request()->routeIs('referencias.*') ? 'bg-primary text-white fw-semibold shadow-sm' : 'text-dark' }}">
                <i class="fa-solid fa-book-bookmark me-2"></i> Referencias
            </a>
        @endif

        {{-- 🟣 ACCESIBLE PARA ADMINISTRADOR (1) Y SUPERVISOR MUNICIPAL (3) --}}
        @if($rol == 1 || $rol == 3)
            <div class="text-muted small fw-bold px-3 pt-3 pb-1 text-uppercase" style="font-size: 0.75rem;">Auditoría</div>

            <a href="{{ route('reportes.index') }}" class="list-group-item list-group-item-action border-0 rounded-3 mb-2 py-2 px-3 {{ request()->routeIs('reportes.index') ? 'bg-primary text-white fw-semibold shadow-sm' : 'text-dark' }}">
                <i class="fa-solid fa-chart-pie me-2"></i> Reportes Generales
            </a>

            <a href="{{ route('reportes.trivias.index') }}" class="list-group-item list-group-item-action border-0 rounded-3 mb-2 py-2 px-3 {{ request()->routeIs('reportes.trivias.*') ? 'bg-primary text-white fw-semibold shadow-sm' : 'text-dark' }}">
                <i class="fa-solid fa-gamepad me-2"></i> Reportes de Trivias
            </a>

            <a href="{{ route('reportes.audioguias.index') }}" class="list-group-item list-group-item-action border-0 rounded-3 mb-2 py-2 px-3 {{ request()->routeIs('reportes.audioguias.*') ? 'bg-primary text-white fw-semibold shadow-sm' : 'text-dark' }}">
                <i class="fa-solid fa-headphones me-2"></i> Reportes de Audioguías
            </a>
        @endif

        {{-- 🟢 ACCESIBLE EXCLUSIVAMENTE PARA ADMINISTRADOR (1) --}}
        @if($rol == 1)
            <div class="text-muted small fw-bold px-3 pt-3 pb-1 text-uppercase" style="font-size: 0.75rem;">Sistema</div>
            <a href="{{ route('admin.respaldos.index') }}" class="list-group-item list-group-item-action border-0 rounded-3 mb-2 py-2 px-3 {{ request()->routeIs('admin.respaldos.*') ? 'bg-primary text-white fw-semibold shadow-sm' : 'text-dark' }}">
                <i class="fa-solid fa-database me-2"></i> Respaldo y Restauración
            </a>
        @endif

    </div>
</div>

<!-- SCRIPT PARA CONTROLAR EL MENÚ MÓVIL -->
<script>
    function toggleMenuFlotante(event) {
        event.stopPropagation();
        const menu = document.getElementById('menuFlotanteMovil');
        menu.classList.toggle('show-menu');
    }

    document.addEventListener('click', function(event) {
        const menu = document.getElementById('menuFlotanteMovil');
        const isClickInside = menu.contains(event.target) || event.target.closest('button[onclick*="toggleMenuFlotante"]');
        
        if (!isClickInside && window.innerWidth <= 992) {
            menu.classList.remove('show-menu');
        }
    });
</script>