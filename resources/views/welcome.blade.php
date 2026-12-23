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
                        <a href="#audioteca" class="text-white text-decoration-none small fw-semibold py-1">Audioteca</a>
                        <a href="#referencias" class="text-white text-decoration-none small fw-semibold py-1">Referencias</a>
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

        <!-- SECCIÓN: AUDIOTECA PÚBLICA INTERCALADA -->
        <div id="audioteca" class="mb-5">
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                <!-- Encabezado colapsable (se abre/cierra al hacer clic) -->
                <div class="p-4 d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-headphones text-primary fs-3"></i>
                        <div>
                            <h3 class="fw-bold text-dark m-0">Audioteca del Museo</h3>
                            <small class="text-muted">Canciones de YouTube y grabaciones históricas intercaladas con su reseña.</small>
                        </div>
                    </div>

                    <button class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#panelAudioteca"
                            aria-expanded="true"
                            aria-controls="panelAudioteca">
                        <i class="fa-solid fa-chevron-down me-1"></i> Abrir / Ocultar Audioteca
                    </button>
                </div>

                <!-- Contenido expandible -->
                <div class="collapse show" id="panelAudioteca">
                    <div class="p-4 p-md-5 d-flex flex-column gap-4">
                        @forelse($audios ?? [] as $index => $audio)
                            @php $esInversa = $index % 2 === 1; @endphp

                            <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-light bg-opacity-50">
                                <div class="row g-4 align-items-center">
                                    <!-- Columna del Reproductor (izquierda en pares, derecha en impares en escritorio) -->
                                    <div class="col-lg-6 {{ $esInversa ? 'order-lg-2' : 'order-lg-1' }}">
                                        @if($audio->tipo_fuente === 'youtube' && $audio->youtube_id)
                                            <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-sm bg-dark">
                                                <iframe src="https://www.youtube.com/embed/{{ $audio->youtube_id }}"
                                                        title="{{ $audio->titulo }}"
                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                        allowfullscreen></iframe>
                                            </div>
                                        @elseif($audio->tipo_fuente === 'archivo' && $audio->archivo_ruta)
                                            <div class="p-4 rounded-4 bg-white border shadow-sm">
                                                <div class="d-flex align-items-center gap-3 mb-3">
                                                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                                                        <i class="fa-solid fa-file-audio fa-2x"></i>
                                                    </div>
                                                    <div>
                                                        <div class="small text-muted fw-semibold">Grabación de audio</div>
                                                        <div class="fw-bold text-dark">{{ $audio->titulo }}</div>
                                                    </div>
                                                </div>
                                                <audio controls class="w-100">
                                                    <source src="{{ asset('storage/' . $audio->archivo_ruta) }}">
                                                    Tu navegador no soporta audio HTML5.
                                                </audio>
                                            </div>
                                        @else
                                            <div class="p-4 rounded-4 bg-white border text-center text-muted small">
                                                Audio no disponible por el momento.
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Columna de Descripción (derecha en pares, izquierda en impares en escritorio) -->
                                    <div class="col-lg-6 {{ $esInversa ? 'order-lg-1' : 'order-lg-2' }}">
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                            <span class="badge bg-secondary rounded-pill px-3 py-2">
                                                {{ $audio->sala->Nombre ?? 'General' }}
                                            </span>

                                            @if($audio->tipo_fuente === 'youtube')
                                                <span class="badge bg-danger rounded-pill px-3 py-2">
                                                    <i class="fa-brands fa-youtube me-1"></i> YouTube
                                                </span>
                                            @else
                                                <span class="badge bg-primary rounded-pill px-3 py-2">
                                                    <i class="fa-solid fa-microphone-lines me-1"></i> Grabación
                                                </span>
                                            @endif
                                        </div>

                                        <h4 class="fw-bold text-dark mb-2">{{ $audio->titulo }}</h4>

                                        <p class="text-secondary lh-base mb-0">
                                            {{ $audio->descripcion ?: 'Sin descripción registrada para este audio.' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <i class="fa-solid fa-headphones text-muted fs-2 mb-2"></i>
                                <p class="text-muted mb-0">Próximamente se publicarán canciones y grabaciones en la audioteca.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- SECCIÓN: REFERENCIAS DOCUMENTALES (DESPLEGABLE) -->
        <div id="referencias" class="mb-5">
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                <div class="p-4 d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-book-bookmark text-primary fs-3"></i>
                        <div>
                            <h3 class="fw-bold text-dark m-0">Referencias y Fuentes</h3>
                            <small class="text-muted">Consulta de dónde se obtuvo la información histórica y cultural del museo.</small>
                        </div>
                    </div>

                    <button class="btn btn-outline-primary rounded-pill px-4 fw-semibold shadow-sm"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#panelReferencias"
                            aria-expanded="false"
                            aria-controls="panelReferencias">
                        <i class="fa-solid fa-chevron-down me-1"></i> Abrir / Ocultar Referencias
                    </button>
                </div>

                <div class="collapse" id="panelReferencias">
                    <div class="p-4 p-md-5">
                        <div class="row g-3">
                            @forelse($referencias ?? [] as $ref)
                                <div class="col-md-6">
                                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-light bg-opacity-50">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                            <span class="badge bg-secondary rounded-pill px-3 py-2">
                                                {{ $ref->sala->Nombre ?? 'General' }}
                                            </span>
                                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 text-capitalize">
                                                {{ str_replace('_', ' ', $ref->tipo_fuente) }}
                                            </span>
                                        </div>

                                        <h5 class="fw-bold text-dark mb-1">{{ $ref->titulo }}</h5>
                                        <div class="small text-muted mb-2">
                                            {{ $ref->autor_institucion ?: 'Autor o institución no especificada' }}
                                            @if($ref->anio) · {{ $ref->anio }} @endif
                                        </div>

                                        @if($ref->descripcion)
                                            <p class="text-secondary small mb-3">{{ $ref->descripcion }}</p>
                                        @endif

                                        @if($ref->url_referencia)
                                            <div class="mt-auto">
                                                <a href="{{ $ref->url_referencia }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                                    <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Ver fuente externa
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center py-3">
                                    <p class="text-muted mb-0">Próximamente se publicarán las referencias documentales.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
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