<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Museo Virtual</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome para iconos -->
    <script src="https://kit.fontawesome.com/659e177ab2.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('Logo_MV.png') }}">
</head>
<body class="d-flex align-items-center justify-content-center">

    <div class="login-container">
        <div style="position: fixed; top: 20px; right: 20px; z-index: 1050;">
            <a href="{{ url('/') }}" class="btn btn-light rounded-circle shadow-lg d-flex align-items-center justify-content-center text-dark" style="width: 50px; height: 50px; background-color: rgba(255, 255, 255, 0.95); backdrop-filter: blur(5px); text-decoration: none; border: 1px solid rgba(0,0,0,0.1);" title="Volver al Inicio del Museo">
                <i class="fa-solid fa-house fa-lg text-primary"></i>
            </a>
        </div>
        <!-- Círculo superior con icono -->
        <div class="avatar-circle">
            <i class="fa-solid fa-user"></i>
        </div>

        <div class="card p-4 pt-5 transparent-card">
            <h4 class="text-center mb-4 fw-bold mt-2 text-white">Museo Virtual</h4>

            @if(session('error'))
                <div class="alert alert-danger bg-danger text-white border-0 py-2 small">{{ session('error') }}</div>
            @endif
            @if(session('mensaje'))
                <div class="alert alert-success bg-success text-white border-0 py-2 small">{{ session('mensaje') }}</div>
            @endif

            <form action="{{ route('login.store') }}" method="POST">
                @csrf

                <!-- Correo Institucional -->
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text text-white"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" name="Correo" id="Correo" class="form-control @error('Correo') is-invalid @enderror" value="{{ old('Correo') }}" required autofocus placeholder="Correo Institucional">
                    </div>
                    @error('Correo')
                        <div class="text-warning small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Contraseña -->
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text text-white"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" name="Contrasena" id="Contrasena" class="form-control" required placeholder="Contraseña">
                        <button class="btn btn-outline-light border-0" type="button" id="togglePassword">
                            <i class="fa-solid fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Botón de Ingresar Estilizado -->
                <button type="submit" class="btn btn-login w-100 mb-3 shadow-sm">
                    INGRESAR
                </button>

                <div class="text-center">
                    <a href="{{ route('password.request') }}" class="text-decoration-none small">¿Olvidaste tu contraseña?</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Script para ocultar/mostrar contraseña -->
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#Contrasena');
        const eyeIcon = document.querySelector('#eyeIcon');

        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            eyeIcon.classList.toggle('fa-eye');
            eyeIcon.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>