<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $sala->Nombre }} - Museo Virtual Jiutepec</title>
    <link rel="icon" type="image/png" href="{{ asset('Logo_MV.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/659e177ab2.js" crossorigin="anonymous"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <style>
        body { background: linear-gradient(135deg, #f4f7f6, #e9ecef); min-height: 100vh; }
        .main-container { max-width: 1100px; margin: auto; }
        .audioguia-btn {
            width: 60px; height: 60px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 15px rgba(18, 139, 252, 0.3);
            background-color: #128BFC; border: none; color: #fff;
            transition: all 0.3s ease;
        }
        .audioguia-btn.playing { animation: pulse 1.5s infinite; background-color: #dc3545 !important; }
        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
            70% { transform: scale(1.1); box-shadow: 0 0 0 15px rgba(220, 53, 69, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
        }
        .carousel-item img { height: 400px; object-fit: cover; border-radius: 20px; }
        .option-btn {
            border: 3px solid #e9ecef; border-radius: 15px;
            padding: 14px 18px; font-weight: 700; text-align: left;
            background-color: #f8f9fa; color: #0b2545; width: 100%; transition: all 0.2s;
        }
        .option-btn:hover { border-color: #128BFC; background-color: #eef7ff; transform: translateY(-2px); }
    </style>
</head>
<body class="py-4">

    <div class="main-content-wrapper container">
        
        <!-- Barra superior de navegación y retorno -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="{{ url('/') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3 fw-semibold shadow-sm bg-white">
                <i class="fa-solid fa-arrow-left"></i> Volver al Inicio
            </a>
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('Logo_MV.png') }}" alt="Logo" width="32" height="32" class="rounded-circle bg-white shadow-sm p-1">
                <span class="fw-bold text-dark small d-none d-md-inline">Museo Virtual | Jiutepec</span>
            </div>
        </div>

        <!-- TARJETA PRINCIPAL: DISEÑO DE DOS COLUMNAS -->
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4 bg-white p-4">
            <div class="row g-4 align-items-center">
                
                <!-- COLUMNA IZQUIERDA: Galería del Acervo -->
                <div class="col-lg-6">
                    @php
                        $imagenesSala = \App\Models\Imagen::where('idSala', $sala->idSala)
                                        ->where('ruta', '!=', $sala->Portada)
                                        ->get();
                    @endphp

                    @if($imagenesSala->count() > 0)
                        <div id="carruselAcervoSala" class="carousel slide shadow-sm rounded-4 overflow-hidden" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @foreach($imagenesSala as $index => $img)
                                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}" data-bs-interval="15000">
                                        <img src="{{ asset('storage/' . $img->ruta) }}" class="d-block w-100 object-fit-cover" style="height: 380px;" alt="{{ $img->titulo }}">
                                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 p-2">
                                            <p class="m-0 small fw-semibold text-white">{{ $img->titulo }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="bg-light rounded-4 p-5 text-center border d-flex flex-column align-items-center justify-content-center" style="height: 380px;">
                            <i class="fa-solid fa-images text-muted fa-3x mb-3"></i>
                            <h6 class="text-dark fw-bold">Galería en preparación</h6>
                            <p class="text-muted small mb-0">Próximamente se agregarán más obras fotográficas.</p>
                        </div>
                    @endif
                </div>

                <!-- COLUMNA DERECHA: Información y Audioguía -->
                <div class="col-lg-6">
                    <h1 class="fw-bold text-dark display-6 mb-3">{{ $sala->Nombre }}</h1>

                    <!-- Contenedor del texto descriptivo con ID obligatorio -->
                    <div id="texto-audioguia" class="text-secondary fs-6 lh-base mb-4">
                        <p>{{ $sala->Descripción }}</p>
                    </div>

                    <!-- Controles de la Audioguía con IDs necesarios para el registro -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                        <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-headphones-simple text-primary me-2"></i> Audioguía</h6>
                        <div class="d-flex flex-wrap gap-2">
                            <button id="btn-reproducir" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">
                                <i class="fa-solid fa-play me-2"></i> Reproducir
                            </button>
                            <button id="btn-pausar" class="btn btn-secondary rounded-pill px-3 fw-semibold shadow-sm" disabled>
                                <i class="fa-solid fa-pause me-2"></i> Pausar
                            </button>
                            <button id="btn-detener" class="btn btn-danger rounded-pill px-3 fw-semibold shadow-sm" disabled>
                                <i class="fa-solid fa-stop me-2"></i> Detener
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Script de control y registro automático de métricas -->
                <script>
                    document.addEventListener("DOMContentLoaded", function () {
                        const textoElemento = document.getElementById("texto-audioguia");
                        const btnReproducir = document.getElementById("btn-reproducir");
                        const btnPausar = document.getElementById("btn-pausar");
                        const btnDetener = document.getElementById("btn-detener");

                        let synth = window.speechSynthesis;
                        let utterance = null;
                        let tiempoInicio = null;
                        let tiempoAcumulado = 0;
                        let audioActivo = false;
                        let yaGuardado = false;

                        function enviarMetrica(estado) {
                            if (!audioActivo || yaGuardado) return;
                            yaGuardado = true;
                            audioActivo = false;

                            if (tiempoInicio) {
                                tiempoAcumulado += Math.round((Date.now() - tiempoInicio) / 1000);
                                tiempoInicio = null;
                            }

                            fetch('{{ route("audioguia.registrar") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    idSala: {{ $sala->idSala }},
                                    idioma: 'es-MX',
                                    estado_reproduccion: estado,
                                    duracion_segundos: tiempoAcumulado
                                }),
                                keepalive: true
                            }).catch(err => console.error('Error registrando audioguía:', err));
                        }

                        if ('speechSynthesis' in window) {
                            btnReproducir.addEventListener("click", () => {
                                if (synth.paused) {
                                    synth.resume();
                                    tiempoInicio = Date.now();
                                    btnPausar.disabled = false;
                                    btnReproducir.disabled = true;
                                    return;
                                }

                                if (synth.speaking) {
                                    synth.cancel();
                                }

                                tiempoAcumulado = 0;
                                tiempoInicio = Date.now();
                                audioActivo = true;
                                yaGuardado = false;

                                utterance = new SpeechSynthesisUtterance(textoElemento.innerText);
                                utterance.lang = "es-MX";
                                utterance.rate = 0.95;

                                utterance.onend = () => {
                                    enviarMetrica('Completa');
                                    btnReproducir.disabled = false;
                                    btnPausar.disabled = true;
                                    btnDetener.disabled = true;
                                    btnReproducir.innerHTML = '<i class="fa-solid fa-play me-2"></i> Reproducir';
                                };

                                synth.speak(utterance);
                                btnReproducir.disabled = true;
                                btnPausar.disabled = false;
                                btnDetener.disabled = false;
                            });

                            btnPausar.addEventListener("click", () => {
                                if (synth.speaking && !synth.paused) {
                                    synth.pause();
                                    if (tiempoInicio) {
                                        tiempoAcumulado += Math.round((Date.now() - tiempoInicio) / 1000);
                                        tiempoInicio = null;
                                    }
                                    btnPausar.disabled = true;
                                    btnReproducir.disabled = false;
                                    btnReproducir.innerHTML = '<i class="fa-solid fa-play me-2"></i> Reanudar';
                                }
                            });

                            btnDetener.addEventListener("click", () => {
                                synth.cancel();
                                enviarMetrica('Interrumpida');
                                btnReproducir.disabled = false;
                                btnPausar.disabled = true;
                                btnDetener.disabled = true;
                                btnReproducir.innerHTML = '<i class="fa-solid fa-play me-2"></i> Reproducir';
                            });

                            window.addEventListener("beforeunload", () => {
                                if (audioActivo && !yaGuardado) {
                                    synth.cancel();
                                    enviarMetrica('Interrumpida');
                                }
                            });
                        } else {
                            alert("Tu navegador no soporta la síntesis de voz.");
                            btnReproducir.disabled = true;
                        }
                    });
                </script>

            </div>
        </div>

        <!-- MÓDULO DE TRIVIA DE GAMIFICACIÓN DINÁMICO (CONECTADO A LA BD) -->
        <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 bg-white mb-5" 
             x-data="{ 
                preguntas: @js($preguntas),
                preguntaActual: 0, 
                puntos: 0, 
                estrellas: 0,
                respondido: false,
                esCorrecta: false,
                mensajeRetro: '',
                respuestasUsuario: [],
                yaGuardado: false,
                
                tiempoRestante: 20,
                tiempoTotal: 20,
                timerInterval: null,
                
                init() {
                    if(this.preguntas.length > 0) {
                        this.iniciarTemporizador();
                    }
                },

                iniciarTemporizador() {
                    this.tiempoRestante = this.tiempoTotal;
                    clearInterval(this.timerInterval);
                    
                    this.timerInterval = setInterval(() => {
                        if (!this.respondido) {
                            if (this.tiempoRestante > 0) {
                                this.tiempoRestante--;
                            } else {
                                clearInterval(this.timerInterval);
                                this.reproducirSonido('error');
                                this.verificarRespuesta('TIMEOUT', '¡Se agotó el tiempo! Has perdido la oportunidad de sumar puntos en esta pregunta.');
                            }
                        }
                    }, 1000);
                },

                reproducirSonido(tipo) {
                    try {
                        const AudioContext = window.AudioContext || window.webkitAudioContext;
                        if (!AudioContext) return;
                        const ctx = new AudioContext();
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        const now = ctx.currentTime;

                        if (tipo === 'acierto') {
                            osc.type = 'triangle';
                            osc.frequency.setValueAtTime(440, now);
                            osc.frequency.exponentialRampToValueAtTime(880, now + 0.15);
                            gain.gain.setValueAtTime(0.2, now);
                            gain.gain.exponentialRampToValueAtTime(0.01, now + 0.3);
                            osc.start(now); osc.stop(now + 0.3);
                        } else if (tipo === 'error') {
                            osc.type = 'sawtooth';
                            osc.frequency.setValueAtTime(220, now);
                            osc.frequency.exponentialRampToValueAtTime(110, now + 0.25);
                            gain.gain.setValueAtTime(0.2, now);
                            gain.gain.exponentialRampToValueAtTime(0.01, now + 0.3);
                            osc.start(now); osc.stop(now + 0.3);
                        } else if (tipo === 'victoria') {
                            const notes = [523.25, 659.25, 783.99, 1046.50];
                            notes.forEach((freq, index) => {
                                const o = ctx.createOscillator();
                                const g = ctx.createGain();
                                o.connect(g); g.connect(ctx.destination);
                                o.frequency.setValueAtTime(freq, now + (index * 0.1));
                                g.gain.setValueAtTime(0.15, now + (index * 0.1));
                                g.gain.exponentialRampToValueAtTime(0.01, now + (index * 0.1) + 0.2);
                                o.start(now + (index * 0.1)); o.stop(now + (index * 0.1) + 0.2);
                            });
                        }
                    } catch (e) { console.log('Audio no soportado', e); }
                },
                
                get totalPreguntas() {
                    return this.preguntas.length;
                },
                
                verificarRespuesta(letraOpcion, textoExtra) {
                    if(this.respondido) return;
                    clearInterval(this.timerInterval);
                    
                    const pregunta = this.preguntas[this.preguntaActual];
                    this.respondido = true;
                    
                    let correcta = false;
                    if (letraOpcion !== 'TIMEOUT') {
                        correcta = (letraOpcion === pregunta.correcta);
                    }

                    // Registrar la respuesta del usuario en el arreglo
                    this.respuestasUsuario.push({
                        idPregunta: pregunta.idPregunta,
                        es_correcta: correcta ? 1 : 0
                    });

                    if (letraOpcion === 'TIMEOUT') {
                        this.esCorrecta = false;
                        this.mensajeRetro = textoExtra;
                        this.reproducirSonido('error');
                    } else {
                        this.esCorrecta = correcta;
                        this.mensajeRetro = pregunta.retroalimentacion || (this.esCorrecta ? '¡Excelente trabajo! Has respondido correctamente.' : '¡Buen intento! Sigue explorando las salas.');
                        
                        if(this.esCorrecta) {
                            let bonusVelocidad = this.tiempoRestante > 10 ? 10 : 5;
                            this.puntos += (20 + bonusVelocidad);
                            this.estrellas += 1;
                            this.reproducirSonido('acierto');
                            confetti({ particleCount: 120, spread: 80, origin: { y: 0.6 } });
                        } else {
                            this.reproducirSonido('error');
                        }
                    }
                },

                guardarEnBaseDeDatos() {
                    if (this.yaGuardado) return;
                    this.yaGuardado = true;

                    fetch('{{ route('trivia.guardar') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            idSala: {{ $sala->idSala }},
                            puntaje_obtenido: this.puntos,
                            estrellas_ganadas: this.estrellas,
                            respuestas: this.respuestasUsuario
                        })
                    })
                    .then(res => res.json())
                    .then(data => console.log('Trivia guardada:', data))
                    .catch(err => console.error('Error guardando trivia:', err));
                },

                siguientePregunta() {
                    this.respondido = false;
                    this.preguntaActual++;
                    if (this.preguntaActual < this.totalPreguntas) {
                        this.iniciarTemporizador();
                    } else {
                        this.reproducirSonido('victoria');
                        this.guardarEnBaseDeDatos();
                    }
                }
             }">
            
            <!-- Si no hay preguntas registradas -->
            <template x-if="totalPreguntas === 0">
                <div class="text-center py-5">
                    <i class="fa-solid fa-gamepad text-muted display-3 mb-3"></i>
                    <h4 class="fw-bold text-dark">Trivia en Preparación</h4>
                    <p class="text-muted">El administrador aún no ha cargado preguntas interactivas para esta sala.</p>
                </div>
            </template>

            <!-- Contenido del Juego Activo -->
            <template x-if="totalPreguntas > 0 && preguntaActual < totalPreguntas">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-3">
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ asset('Logo_MV.png') }}" width="36" height="36" class="rounded-circle bg-light p-1 border">
                            <div>
                                <span class="badge bg-purple text-white px-3 py-1 rounded-pill fw-semibold mb-1" style="background-color: #6f42c1;">Módulo Especial de Trivia</span>
                                <h4 class="fw-bold text-dark m-0 fs-5">Desafío Lúdico: {{ $sala->Nombre }}</h4>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill shadow-sm fs-6">
                                <i class="fa-solid fa-star text-danger"></i> <span x-text="estrellas"></span> ⭐ (<span x-text="puntos"></span> pts)
                            </span>
                            <span class="badge fw-bold px-3 py-2 rounded-pill shadow-sm fs-6" :class="tiempoRestante <= 5 ? 'bg-danger text-white' : 'bg-info text-dark'">
                                <i class="fa-solid fa-stopwatch"></i> <span x-text="tiempoRestante"></span>s
                            </span>
                        </div>
                    </div>

                    <!-- Progreso -->
                    <div class="d-flex justify-content-between text-muted small mb-1">
                        <span>Avance del reto</span>
                        <span>Pregunta <span x-text="preguntaActual + 1"></span> de <span x-text="totalPreguntas"></span></span>
                    </div>
                    <div class="progress mb-4 rounded-pill" style="height: 10px;">
                        <div class="progress-bar bg-success rounded-pill" role="progressbar" :style="'width: ' + ((preguntaActual + 1) / totalPreguntas * 100) + '%'"></div>
                    </div>

                    <!-- Texto de la Pregunta -->
                    <div class="mb-4">
                        <h5 class="fw-bold text-dark lh-base" x-text="preguntas[preguntaActual].pregunta"></h5>
                    </div>

                    <!-- Botones de Opciones (A, B, C, D dinámicos desde la BD) -->
                    <div class="d-grid gap-3 mb-3">
                        <button class="option-btn" @click="verificarRespuesta('A', '')">
                            <strong class="text-primary me-2">A)</strong> <span x-text="preguntas[preguntaActual].opcion_a"></span>
                        </button>
                        <button class="option-btn" @click="verificarRespuesta('B', '')">
                            <strong class="text-primary me-2">B)</strong> <span x-text="preguntas[preguntaActual].opcion_b"></span>
                        </button>
                        <template x-if="preguntas[preguntaActual].opcion_c">
                            <button class="option-btn" @click="verificarRespuesta('C', '')">
                                <strong class="text-primary me-2">C)</strong> <span x-text="preguntas[preguntaActual].opcion_c"></span>
                            </button>
                        </template>
                        <template x-if="preguntas[preguntaActual].opcion_d">
                            <button class="option-btn" @click="verificarRespuesta('D', '')">
                                <strong class="text-primary me-2">D)</strong> <span x-text="preguntas[preguntaActual].opcion_d"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </template>

            <!-- Ventana Modal de Retroalimentación -->
            <template x-if="respondido">
                <div class="mt-3 p-4 rounded-4 border text-center shadow-sm" :class="esCorrecta ? 'bg-success bg-opacity-10 border-success text-success' : 'bg-warning bg-opacity-10 border-warning text-dark'">
                    <h4 class="fw-bold mb-2" x-text="esCorrecta ? '🎉 ¡Respuesta Correcta!' : '💪 ¡Buen Intento!'"></h4>
                    <p class="text-secondary small mb-3 lh-sm" x-text="mensajeRetro"></p>
                    <button class="btn btn-dark w-100 rounded-pill py-3 fw-bold shadow-sm" @click="siguientePregunta()">
                        Siguiente Pregunta <i class="fa-solid fa-arrow-right ms-1"></i>
                    </button>
                </div>
            </template>

            <!-- Resultados Finales -->
            <template x-if="totalPreguntas > 0 && preguntaActual >= totalPreguntas">
                <div class="text-center py-4">
                    <i class="fa-solid fa-trophy text-warning display-3 mb-3"></i>
                    <h3 class="fw-bold text-dark mb-2">¡Misión Cumplida con Éxito!</h3>
                    <p class="text-muted mb-4">Has completado el desafío de velocidad y conocimiento de la sala <strong>{{ $sala->Nombre }}</strong>.</p>
                    <div class="p-4 bg-light rounded-4 mb-4 border shadow-sm">
                        <h4 class="fw-bold text-success mb-1">Puntaje Final: <span x-text="puntos"></span> Puntos</h4>
                        <p class="text-secondary small mb-0">Estrellas ganadas: <i class="fa-solid fa-star text-warning"></i> <span class="fw-bold fs-5" x-text="estrellas"></span></p>
                    </div>
                    <a href="{{ url('/') }}" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm">
                        <i class="fa-solid fa-house"></i> Volver al Inicio del Museo
                    </a>
                </div>
            </template>
        </div>

        <div class="text-center text-muted small pb-4">
            <img src="{{ asset('Logo_MV.png') }}" width="20" height="20" class="me-1"> Ayuntamiento de Jiutepec &bull; Sistema de Museo Virtual
        </div>
    </div>

    <!-- Script de Audioguía y Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const textoElemento = document.getElementById("texto-audioguia");
            const btnReproducir = document.getElementById("btn-reproducir");
            const btnPausar = document.getElementById("btn-pausar");
            const btnDetener = document.getElementById("btn-detener");

            let synth = window.speechSynthesis;
            let utterance = null;
            
            // Variables de control de tiempo y estado
            let tiempoInicio = null;
            let tiempoAcumulado = 0;
            let audioActivo = false;
            let yaGuardado = false;

            function enviarMetrica(estado) {
                if (!audioActivo || yaGuardado) return;
                yaGuardado = true;
                audioActivo = false;

                if (tiempoInicio) {
                    tiempoAcumulado += Math.round((Date.now() - tiempoInicio) / 1000);
                    tiempoInicio = null;
                }

                const datos = {
                    _token: '{{ csrf_token() }}',
                    idSala: {{ $sala->idSala }},
                    idioma: 'es-MX',
                    estado_reproduccion: estado,
                    duracion_segundos: tiempoAcumulado
                };

                // keepalive: true asegura que se envíe aunque el usuario cierre la pestaña
                fetch('{{ route('audioguia.registrar') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(datos),
                    keepalive: true
                }).catch(err => console.error('Error registrando audioguía:', err));
            }

            if ('speechSynthesis' in window) {
                btnReproducir.addEventListener("click", () => {
                    // Reanudar si estaba pausado
                    if (synth.paused) {
                        synth.resume();
                        tiempoInicio = Date.now();
                        btnPausar.disabled = false;
                        btnReproducir.disabled = true;
                        return;
                    }

                    // Cancelar lectura anterior si existía
                    if (synth.speaking) {
                        synth.cancel();
                    }

                    // Iniciar nuevo conteo de sesión de audio
                    tiempoAcumulado = 0;
                    tiempoInicio = Date.now();
                    audioActivo = true;
                    yaGuardado = false;

                    const texto = textoElemento.innerText;
                    utterance = new SpeechSynthesisUtterance(texto);
                    utterance.lang = "es-MX";
                    utterance.rate = 0.95;

                    // Si termina de leer todo el texto sin interrupciones
                    utterance.onend = () => {
                        enviarMetrica('Completa');
                        btnReproducir.disabled = false;
                        btnPausar.disabled = true;
                        btnDetener.disabled = true;
                        btnReproducir.innerHTML = '<i class="fa-solid fa-play me-2"></i> Reproducir Audioguía';
                    };

                    synth.speak(utterance);
                    
                    btnReproducir.disabled = true;
                    btnPausar.disabled = false;
                    btnDetener.disabled = false;
                });

                btnPausar.addEventListener("click", () => {
                    if (synth.speaking && !synth.paused) {
                        synth.pause();
                        if (tiempoInicio) {
                            tiempoAcumulado += Math.round((Date.now() - tiempoInicio) / 1000);
                            tiempoInicio = null;
                        }
                        btnPausar.disabled = true;
                        btnReproducir.disabled = false;
                        btnReproducir.innerHTML = '<i class="fa-solid fa-play me-2"></i> Reanudar';
                    }
                });

                // Si presiona Detener, se corta el tiempo y se guarda como Interrumpida
                btnDetener.addEventListener("click", () => {
                    synth.cancel();
                    enviarMetrica('Interrumpida');
                    btnReproducir.disabled = false;
                    btnPausar.disabled = true;
                    btnDetener.disabled = true;
                    btnReproducir.innerHTML = '<i class="fa-solid fa-play me-2"></i> Reproducir Audioguía';
                });

                // Si el usuario sale de la página, recarga o cambia de pestaña mientras suena
                window.addEventListener("beforeunload", () => {
                    if (audioActivo && !yaGuardado) {
                        synth.cancel();
                        enviarMetrica('Interrumpida');
                    }
                });
            } else {
                btnReproducir.disabled = true;
            }
        });
    </script>
</body>
</html>