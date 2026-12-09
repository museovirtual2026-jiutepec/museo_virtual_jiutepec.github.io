<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafío de Trivia - {{ $sala->Nombre }}</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <script src="https://kit.fontawesome.com/659e177ab2.js" crossorigin="anonymous"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Canvas Confetti -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <link rel="icon" type="image/png" href="{{ asset('Logo_MV.png') }}">
    <style>
        body {
            background: linear-gradient(135deg, #0b2545, #134074);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .trivia-card {
            border: none;
            border-radius: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            background: #ffffff;
            width: 100%;
            max-width: 600px;
        }
        .option-btn {
            border: 3px solid #e9ecef;
            border-radius: 20px;
            padding: 16px 22px;
            font-weight: 700;
            font-size: 1.05rem;
            transition: all 0.2s ease-in-out;
            text-align: left;
            background-color: #f8f9fa;
            color: #0b2545;
        }
        .option-btn:hover {
            border-color: #128BFC;
            background-color: #eef7ff;
            transform: translateY(-3px);
        }
    </style>
</head>
<body class="p-3">

    <div class="card trivia-card p-4 p-md-5" 
     x-data="{ 
        preguntas: @js($preguntas),
        totalPreguntas: @js(count($preguntas)), /* 👈 1. Agregado para que reconozca el total */
        preguntaActual: 0, 
        puntos: 0, 
        estrellas: 0,
        respondido: false,
        esCorrecta: false,
        mensajeRetro: '',
        respuestasUsuario: [], 
        resultadoEnviado: false,
        guardadoCorrecto: false,
        errorGuardado: '',
        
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
                        this.reproducirSonido?.('error');
                        this.verificarRespuesta('TIMEOUT', '¡Se agoto el tiempo!');
                    }
                }
            }, 1000);
        },

        verificarRespuesta(letraOpcion, opcionTextoOribinal, idOpcion = null) {

            if (this.respondido) return;

            clearInterval(this.timerInterval);

            const pregunta = this.preguntas[this.preguntaActual];

            this.respondido = true;

            let correcta = false;

            if (letraOpcion !== 'TIMEOUT') {
                correcta = (letraOpcion === pregunta.correcta);
            }

            this.respuestasUsuario.push({
                idPregunta: pregunta.idPregunta,

                idOpciones_trivia:
                    idOpcion ?? pregunta.id_opcion_sin_respuesta,

                es_correcta: correcta ? 1 : 0
            });

            if (letraOpcion === 'TIMEOUT') {

                this.esCorrecta = false;
                this.mensajeRetro = opcionTextoOribinal;
                this.reproducirSonido?.('error');

            } else {

                this.esCorrecta = correcta;

                this.mensajeRetro = pregunta.retroalimentacion ||
                    (this.esCorrecta
                        ? '¡Excelente trabajo!'
                        : '¡Buen intento!');

                if (this.esCorrecta) {

                    let bonusVelocidad =
                        this.tiempoRestante > 10 ? 10 : 5;

                    this.puntos += (20 + bonusVelocidad);
                    this.estrellas += 1;

                    this.reproducirSonido?.('acierto');

                    confetti({
                        particleCount: 120,
                        spread: 80,
                        origin: { y: 0.6 }
                    });

                } else {

                    this.reproducirSonido?.('error');
                }
            }
        },

        async guardarResultado() {

            if (this.resultadoEnviado || this.guardadoCorrecto) {
                return;
            }

            this.resultadoEnviado = true;

            console.log('Enviando resultado a Laravel...');

            try {

                const response = await fetch(
                    '{{ route('trivia.guardar') }}',
                    {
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
                    }
                );

                const data = await response.json();

                console.log('Respuesta de Laravel:', data);

                if (!response.ok || !data.success) {
                    throw new Error(
                        data.message || 'No se pudo guardar la trivia.'
                    );
                }

                this.guardadoCorrecto = true;

                console.log('¡Resultado guardado correctamente!');

            } catch (error) {

                this.resultadoEnviado = false;

                this.errorGuardado = error.message;

                console.error('Error al guardar:', error);
            }
        },

        /* 🚀 2. Reemplaza tu función siguientePregunta() con esta: */
        siguientePregunta() {

            this.respondido = false;

            this.preguntaActual++;

            console.log('Pregunta actual:', this.preguntaActual);
            console.log('Total de preguntas:', this.preguntas.length);

            if (this.preguntaActual < this.preguntas.length) {

                this.iniciarTemporizador();

            } else {

                clearInterval(this.timerInterval);

                console.log('Final de trivia detectado.');

                // Evita errores si no existe la función de sonido.
                this.reproducirSonido?.('victoria');

                // Enviar el resultado a Laravel.
                this.guardarResultado();
            }
        },
     }">
        
        <!-- Estado vacío -->
        <template x-if="totalPreguntas === 0">
            <div class="text-center py-5">
                <i class="fa-solid fa-gamepad text-muted display-3 mb-3"></i>
                <h3 class="fw-bold text-dark">Trivia en Preparación</h3>
                <p class="text-muted mb-4">El administrador aún no ha cargado preguntas interactivas para esta sala.</p>
                <a href="{{ route('salas.publica', $sala->idSala) }}" class="btn btn-primary rounded-pill px-4 py-2 fw-bold">
                    <i class="fa-solid fa-arrow-left"></i> Volver a la Sala
                </a>
            </div>
        </template>

        <!-- Juego Activo -->
        <template x-if="totalPreguntas > 0 && preguntaActual < totalPreguntas">
            <div>
                <!-- Cabecera: Estrellas, Puntos y Cronómetro -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill shadow-sm fs-6">
                        <i class="fa-solid fa-star text-danger"></i> Estrellas: <span x-text="estrellas"></span> (<span x-text="puntos"></span> pts)
                    </span>

                    <!-- Indicador de Tiempo Restante -->
                    <span class="badge fw-bold px-3 py-2 rounded-pill shadow-sm fs-6" :class="tiempoRestante <= 5 ? 'bg-danger text-white animate-pulse' : 'bg-info text-dark'">
                        <i class="fa-solid fa-stopwatch"></i> <span x-text="tiempoRestante"></span>s
                    </span>
                </div>

                <!-- Barra de Progreso Visual -->
                <div class="progress mb-4 rounded-pill shadow-sm" style="height: 12px;">
                    <div class="progress-bar bg-success rounded-pill" role="progressbar" :style="'width: ' + ((preguntaActual + 1) / totalPreguntas * 100) + '%'"></div>
                </div>

                <!-- Pregunta -->
                <div class="text-center mb-4">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold mb-2">
                        <i class="fa-solid fa-door-open"></i> {{ $sala->Nombre }} (Pregunta <span x-text="preguntaActual + 1"></span> de <span x-text="totalPreguntas"></span>)
                    </span>
                    <h4 class="fw-bold text-dark lh-base" x-text="preguntas[preguntaActual].pregunta"></h4>
                </div>

                <!-- Opciones Táctiles -->
                <div class="d-grid gap-3 mb-3">
                    <button class="option-btn" @click="verificarRespuesta('A',preguntas[preguntaActual].opcion_a,preguntas[preguntaActual].id_opcion_a)"
                        <strong class="text-primary me-2">A)</strong> <span x-text="preguntas[preguntaActual].opcion_a"></span>
                    </button>
                    <button class="option-btn" @click="verificarRespuesta('B',preguntas[preguntaActual].opcion_b,preguntas[preguntaActual].id_opcion_b)"
                        <strong class="text-primary me-2">B)</strong> <span x-text="preguntas[preguntaActual].opcion_b"></span>
                    </button>
                    <button class="option-btn" @click="verificarRespuesta('C',preguntas[preguntaActual].opcion_c,preguntas[preguntaActual].id_opcion_c)"
                        <strong class="text-primary me-2">C)</strong> <span x-text="preguntas[preguntaActual].opcion_c"></span>
                    </button>
                    <button class="option-btn" @click="verificarRespuesta('D',preguntas[preguntaActual].opcion_d,preguntas[preguntaActual].id_opcion_d)"
                        <strong class="text-primary me-2">D)</strong> <span x-text="preguntas[preguntaActual].opcion_d"></span>
                    </button>
                </div>
            </div>
        </template>

        <!-- Pantalla de Resultados Finales -->
        <template x-if="preguntaActual >= preguntas.length">
            <div class="text-center py-4">
                <div class="mb-3">
                    <i class="fa-solid fa-trophy text-warning display-3"></i>
                </div>
                <h3 class="fw-bold text-dark mb-2">¡Desafío Completado!</h3>
                <p class="text-muted mb-4">Has terminado la trivia de esta sala.</p>
                
                <div class="card bg-light border-0 p-4 mb-4 shadow-sm rounded-4">
                    <h4 class="fw-bold text-success mb-2">Puntaje Final: <span x-text="puntos"></span> Puntos</h4>
                    <p class="fs-5 mb-0 text-dark">Estrellas ganadas: ⭐ <strong x-text="estrellas"></strong></p>
                </div>

                <!-- FORMULARIO TRADICIONAL POST (Garantiza el guardado en la BD) -->
                <form action="{{ route('trivia.guardar') }}" method="POST">
                    @csrf
                    <input type="hidden" name="idSala" value="{{ $sala->idSala ?? 1 }}">
                    <input type="hidden" name="puntaje_obtenido" :value="puntos">
                    <input type="hidden" name="estrellas_ganadas" :value="estrellas">
                    
                    <template x-for="(resp, index) in respuestasUsuario">
                        <div>
                            <input type="hidden" :name="'respuestas['+index+'][idPregunta]'" :value="resp.idPregunta">
                            <input type="hidden" :name="'respuestas['+index+'][idOpciones_trivia]'" :value="resp.idOpciones_trivia || 1">
                            <input type="hidden" :name="'respuestas['+index+'][es_correcta]'" :value="resp.es_correcta">
                        </div>
                    </template>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Guardar Resultados y Ver Reporte
                    </button>
                </form>
            </div>
        </template>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>