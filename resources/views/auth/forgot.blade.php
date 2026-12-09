<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Cuenta - Museo Virtual</title>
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
        <!-- Círculo superior con icono de llave -->
        <div class="avatar-circle">
            <i class="fa-solid fa-key"></i>
        </div>

        <div class="card p-4 pt-5 transparent-card">
            <h4 class="text-center mb-2 fw-bold mt-2 text-white">Recuperar Cuenta</h4>
            <p class="small text-center mb-4 text-white-50">Ingresa tu correo para recibir un enlace de restablecimiento (vigencia menor a 3 minutos).</p>

            <!-- Mensaje de éxito con auto-eliminación a los 3 segundos -->
            @if(session('mensaje'))
                <div id="alerta-exito" class="alert alert-success bg-success text-white border-0 py-2 small shadow-sm" style="transition: opacity 0.5s ease;">
                    {{ session('mensaje') }}
                </div>
                <script>
                    setTimeout(() => {
                        let alerta = document.getElementById('alerta-exito');
                        if(alerta) { 
                            alerta.style.opacity = '0'; 
                            setTimeout(() => alerta.remove(), 500); 
                        }
                    }, 3000);
                </script>
            @endif

            <!-- Mensajes de error -->
            @if($errors->any())
                <div class="alert alert-danger bg-danger text-white border-0 py-2 small shadow-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text text-white"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" name="Correo" id="Correo" class="form-control" value="{{ old('Correo') }}" required placeholder="usuario@cultura.gob.mx">
                    </div>
                </div>

                <button type="submit" class="btn btn-login w-100 mb-3 shadow-sm">
                    ENVIAR ENLACE
                </button>

                <div class="text-center">
                    <a href="{{ route('login') }}" class="text-decoration-none small">Regresar al Inicio de Sesión</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>