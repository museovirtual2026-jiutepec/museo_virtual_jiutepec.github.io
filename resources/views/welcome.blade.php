<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Museo Virtual - Ayuntamiento de Jiutepec</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome para iconos -->
    <script src="https://kit.fontawesome.com/659e177ab2.js" crossorigin="anonymous"></script>
    <!-- CSS Externo -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('Logo_MV.png') }}">
</head>
<body>
    
    @include('componentes.accesibilidad')

    <!-- Barra de Navegación Pública Responsiva -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom px-3 px-md-4 py-3 sticky-top shadow-sm" style="background: linear-gradient(135deg, #0b2545, #134074); z-index: 1050;">
        <div class="container-fluid">
            
            <!-- Logotipo y Marca (Siempre visible y responsiva) -->
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ url('/') }}">
                <img src="{{ asset('Logo_MV.png') }}" alt="Logo Museo Virtual" width="40" height="40" class="rounded-circle shadow-sm bg-white p-1 object-fit-contain">
                <span class="fs-6 fs-md-5 text-truncate">Museo Virtual <small class="text-white-50 fw-normal">| Jiutepec</small></span>
            </a>

            <!-- Botón Hamburguesa para Móviles (Aparece cuando la pantalla es pequeña) -->
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavWelcome" aria-controls="navbarNavWelcome" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Contenedor Colapsable para Enlaces y Botón -->
            <div class="collapse navbar-collapse justify-content-end mt-2 mt-lg-0" id="navbarNavWelcome">
                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-3 py-2 py-lg-0">
                    
                    <!-- Enlaces de Navegación (Se adaptan automáticamente a columna en móvil y fila en PC) -->
                    <div class="d-flex flex-column flex-lg-row gap-3 text-start text-lg-center">
                        <a href="#historia" class="text-white text-decoration-none small fw-semibold py-1">Acerca de Jiutepec</a>
                        <a href="#salas" class="text-white text-decoration-none small fw-semibold py-1">Salas y Audioguías</a>
                    </div>

                    <hr class="d-lg-none text-white-50 m-0">

                    <!-- Acceso al Panel Dinámico según el Rol Autenticado -->
                    <div class="d-flex align-items-center">
                        @auth
                            @php
                                $rolId = auth()->user()->idRol;
                                $textoModo = 'Modo Administrador';
                                if($rolId == 2) {
                                    $textoModo = 'Modo Personal Interno';
                                } elseif($rolId == 3) {
                                    $textoModo = 'Modo Supervisor';
                                }
                            @endphp
                            
                            <a href="{{ $rolId == 3 ? route('reportes.index') : route('salas.index') }}" class="btn btn-warning btn-sm fw-semibold rounded-pill px-4 text-dark shadow-sm w-100 w-lg-auto">
                                <i class="fa-solid fa-gauge"></i> {{ $textoModo }}
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm rounded-pill px-4 shadow-sm w-100 w-lg-auto">
                                <i class="fa-solid fa-right-to-bracket"></i> Iniciar Sesión
                            </a>
                        @endauth
                    </div>

                </div>
            </div>
            
        </div>
    </nav>

    <!-- Contenedor Principal -->
    <div class="container py-4">
        
        <!-- SECCIÓN HERO: Bienvenida Institucional -->
        <div class="hero-section text-center text-md-start d-md-flex align-items-center justify-content-between">
            <div class="col-md-8">
                <span class="badge badge-naranja px-3 py-2 rounded-pill mb-3 fw-semibold">
                    <i class="fa-solid fa-heart"></i> Corazón Económico con Rumbo y Tradición
                </span>
                <h1 class="display-5 fw-bold mb-3">Descubre el Patrimonio de Jiutepec</h1>
                <p class="lead text-white-50 mb-4">
                    Un sistema web interactivo creado para descentralizar la cultura. Escanea códigos QR en las salas, escucha audioguías automatizadas y participa en trivias de gamificación sin salir de tu dispositivo móvil.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#salas" class="btn btn-light text-primary fw-bold rounded-pill px-4 py-2 shadow-sm">
                        Explorar Exposiciones <i class="fa-solid fa-arrow-down ms-1"></i>
                    </a>
                    <a href="#historia" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold">
                        Nuestra Historia
                    </a>
                </div>
            </div>
            <div class="col-md-4 text-center mt-4 mt-md-0 d-none d-md-block">
                <i class="fa-solid fa-archway text-white opacity-25 display-1"></i>
            </div>
        </div>

        <!-- SECCIÓN: ANTECEDENTES E IDENTIDAD MUNICIPAL -->
        <div id="historia" class="row g-4 mb-5">
            <div class="col-md-12">
                <div class="card feature-card border-top-rosa p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3 class="fw-bold text-dark mb-3">
                                <i class="fa-solid fa-book-open text-rosa me-2"></i> Antecedentes e Identidad de Jiutepec
                            </h3>
                            <p class="text-secondary lh-base mb-2">
                                Conocido históricamente por su riqueza agrícola desde la época colonial y su raíz tlahuica, el municipio de Jiutepec combina tradición y modernidad. Debido a las limitaciones de espacio físico de la <strong>Dirección de Cultura</strong> y la Casa de Cultura, gran parte del acervo patrimonial permanecía resguardado.
                            </p>
                            <p class="text-secondary lh-base mb-0">
                                Este proyecto surge para romper esas barreras físicas mediante códigos QR, ofreciendo una herramienta inclusiva con <strong>audioguías automatizadas</strong> para débiles visuales y <strong>trivias lúdicas con confeti y puntajes</strong> para infantes y adultos mayores.
                            </p>
                        </div>
                        <div class="col-md-4 text-center mt-3 mt-md-0">
                            <div class="p-4 bg-light rounded-4 border">
                                <i class="fa-solid fa-seedling text-success fa-3x mb-2"></i>
                                <h6 class="fw-bold text-dark mb-1">Cultura para Todos</h6>
                                <p class="text-muted small mb-0">Innovación tecnológica al servicio de la comunidad.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECCIÓN 1: SALAS Y AUDIOGUÍAS -->
        <div id="salas" class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold text-dark m-0">
                    <i class="fa-solid fa-door-open text-primary me-2"></i> Salas de Exposición Interactiva
                </h3>
            </div>
            
            <div class="row g-4">
                @forelse($salas ?? [] as $index => $s)
                <div class="col-md-4">
                    <!-- Tarjeta moderna con bordes redondeados y sombra suave -->
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden bg-white transition-hover">
                        
                        @if($s->Portada)
                            <div style="height: 260px; overflow: hidden;" class="position-relative">
                                <img src="{{ asset('storage/' . $s->Portada) }}" class="w-100 h-100 object-fit-cover" alt="Portada de Sala">
                            </div>
                        @else
                            <div class="bg-secondary d-flex align-items-center justify-content-center text-white" style="height: 260px;">
                                <i class="fa-solid fa-image fa-2x"></i>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column p-4">
                            <h5 class="fw-bold text-dark mb-2">{{ $s->Nombre }}</h5>
                            
                            <!-- Botón de Acceso a la Sala, Audio y Trivia -->
                            <a href="{{ route('salas.publica', $s->idSala) }}" class="btn btn-dark rounded-pill fw-semibold btn-sm py-2 shadow-sm mt-auto">
                                <i class="fa-solid fa-eye me-1"></i> Explorar Sala Interactiva
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <div class="card border-0 shadow-sm p-5 rounded-4 bg-white">
                        <i class="fa-solid fa-landmark text-muted display-4 mb-3"></i>
                        <h5 class="text-muted">Próximamente se habilitarán nuevas salas de exposición interactiva.</h5>
                    </div>
                </div>
                @endforelse
            </div>
        </div>

    </div>


    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- 📌 ALERTA FLOTANTE CON SWEETALERT2 BASADA EN SESIÓN DE LARAVEL -->
    @if(session('success'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: "{!! session('success') !!}",
                    showConfirmButton: false,
                    timer: 5000,
                    timerProgressBar: true,
                    background: '#ffffff',
                    customClass: {
                        popup: 'rounded-4 shadow-lg border-0 mt-3 me-3'
                    }
                });
            });
        </script>
    @endif
    
</body>
</html>