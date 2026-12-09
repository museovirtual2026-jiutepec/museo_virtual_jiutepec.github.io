<!-- resources/views/layouts/header-public.blade.php -->
<nav class="navbar navbar-expand-lg navbar-dark px-2 px-md-4 shadow-sm top-navbar" style="background: linear-gradient(135deg, #0b2545, #134074); position: fixed; top: 0; left: 0; width: 100%; height: 70px; z-index: 1050;">
    <div class="container-fluid p-0 d-flex justify-content-between align-items-center flex-nowrap">
        
        <!-- Izquierda: Botón Hamburguesa + Logo + Título Completo Permanente -->
        <div class="d-flex align-items-center gap-2 overflow-hidden">
            <!-- Botón Hamburguesa (Solo en móvil/tablet) -->
            <button class="d-lg-none btn btn-dark text-white rounded-circle d-flex align-items-center justify-content-center p-0 shadow-sm flex-shrink-0" type="button" onclick="toggleMenuFlotante(event)" style="width: 38px; height: 38px; background-color: #128BFC; border: 1px solid #fff;" title="Menú">
                <i class="fa-solid fa-bars"></i>
            </button>

            <!-- Logo y Nombre Completo (Nunca se oculta) -->
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2 m-0 text-truncate" href="{{ url('/') }}" style="font-size: clamp(0.95rem, 2.5vw, 1.25rem);">
                <img src="{{ asset('Logo_MV.png') }}" alt="Logo Museo Virtual" width="36" height="36" class="rounded-circle shadow-sm bg-white p-1 object-fit-contain flex-shrink-0">
                <span class="text-truncate">Museo Virtual <small class="text-white-50 fw-normal">| Jiutepec</small></span>
            </a>
        </div>

        <!-- Derecha: Botón Inicio, Indicador Dinámico de Rol y Sesión -->
        <div class="d-flex align-items-center gap-1 gap-md-2 flex-shrink-0 ms-2">
            <!-- Botón Inicio -->
            <a href="{{ url('/') }}" class="btn btn-outline-light btn-sm rounded-pill px-2 px-md-3 shadow-sm" title="Ir a Inicio">
                <i class="fa-solid fa-house"></i> <span class="d-none d-md-inline">Ir a Inicio</span>
            </a>

            <!-- Badge Dinámico de Modo según el Rol Autenticado -->
            @auth
                @php
                    $rolId = auth()->user()->idRol;
                    $textoLargo = 'Modo Administrador';
                    $textoCorto = 'Admin';
                    $claseColor = 'bg-warning text-dark'; // Amarillo para Admin

                    if($rolId == 2) {
                        $textoLargo = 'Modo Personal Interno';
                        $textoCorto = 'Personal';
                        $claseColor = 'bg-info text-dark'; // Azul claro para Personal Interno
                    } elseif($rolId == 3) {
                        $textoLargo = 'Modo Supervisor';
                        $textoCorto = 'Supervisor';
                        $claseColor = 'bg-success text-white'; // Verde para Supervisor
                    }
                @endphp

                <span class="badge {{ $claseColor }} px-2 py-1 px-md-3 py-md-2 rounded-pill fw-semibold shadow-sm" style="font-size: 0.7rem;">
                    <i class="fa-solid fa-shield-halved"></i> 
                    <span class="d-none d-sm-inline">{{ $textoLargo }}</span>
                    <span class="d-inline d-sm-none">{{ $textoCorto }}</span>
                </span>
            @endauth

            <!-- Botón Cerrar Sesión -->
            @auth
                <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm rounded-pill px-2 px-md-3 shadow-sm" title="Cerrar Sesión">
                        <i class="fa-solid fa-right-from-bracket"></i> <span class="d-none d-md-inline">Cerrar Sesión</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-warning btn-sm rounded-pill px-2 px-md-3 text-dark fw-semibold shadow-sm">
                    <i class="fa-solid fa-right-to-bracket"></i> <span class="d-none d-md-inline">Iniciar Sesión</span>
                </a>
            @endauth
        </div>
    </div>
</nav>