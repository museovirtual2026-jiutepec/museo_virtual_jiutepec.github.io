<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Museo Virtual</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/659e177ab2.js" crossorigin="anonymous"></script>
    <link rel="icon" type="image/png" href="{{ asset('Logo_MV.png') }}">
</head>
<body class="bg-light">

    @include('layouts.header-public')

    <div class="d-flex">
        @include('layouts.navbar')

        <div class="main-content-wrapper">
            <div class="container-fluid p-0">
            
                <!-- Aquí va el contenido de tu vista (Títulos, Alertas, Formularios y Tablas) -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h2><i class="fa-solid fa-door-open text-primary"></i> Módulo de Gestión de Usuarios</h2>
                        
                    </div>
                </div>
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show small py-2" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('success'))
                    <!-- Agregamos un ID llamado 'alerta-exito' -->
                    <div id="alerta-exito" class="alert alert-success shadow-sm">
                        {{ session('success') }}
                    </div>

                    <!-- Script para ocultar el mensaje a los 3 segundos -->
                    <script>
                        setTimeout(function() {
                            let alerta = document.getElementById('alerta-exito');
                            if (alerta) {
                                // Desvanece o elimina el elemento de la pantalla
                                alerta.style.transition = "opacity 0.5s ease";
                                alerta.style.opacity = "0";
                                setTimeout(() => alerta.remove(), 500); // Lo borra del DOM tras el desvanecimiento
                            }
                        }, 3000); // 3000 milisegundos = 3 segundos
                    </script>
                @endif
                @if(session('error'))
                    <div id="alerta-mensaje-logout" class="alert alert-success shadow-sm" style="transition: opacity 0.5s ease;">
                        {{ session('mensaje') }}
                    </div>

                    <script>
                        setTimeout(function() {
                            let alertaLogout = document.getElementById('alerta-mensaje-logout');
                            if (alertaLogout) {
                                alertaLogout.style.opacity = '0';
                                setTimeout(function() {
                                    alertaLogout.remove();
                                }, 500); 
                            }
                        }, 3000); // 3 segundos para el mensaje de cierre de sesión
                    </script>
                @endif

                <div class="row">
                    <!-- SECCIÓN IZQUIERDA: Formulario de captura (Alta / Edición) -->
                    <div class="col-md-4">
                        <div class="card shadow-sm p-3">
                            <h4 class="mb-3">{{ isset($usuario) ? 'Editar Usuario' : 'Registrar Nuevo Personal' }}</h4>
                            
                            <form action="{{ isset($usuario) ? route('usuarios.update', $usuario->idUsuario) : route('usuarios.store') }}" method="POST">
                                @csrf
                                @if(isset($usuario))
                                    @method('PUT')
                                @endif

                                <div class="mb-2">
                                    <label class="form-label">Nombre(s)</label>
                                    <input type="text" name="Nombre" class="form-control" value="{{ $usuario->Nombre ?? old('Nombre') }}" required>
                                </div>

                                <div class="mb-2">
                                    <label class="form-label">Apellido Paterno</label>
                                    <input type="text" name="ApellidoPaterno" class="form-control" value="{{ $usuario->ApellidoPaterno ?? old('ApellidoPaterno') }}" required>
                                </div>

                                <div class="mb-2">
                                    <label class="form-label">Apellido Materno</label>
                                    <input type="text" name="ApellidoMaterno" class="form-control" value="{{ $usuario->ApellidoMaterno ?? old('ApellidoMaterno') }}">
                                </div>

                                <div class="mb-2">
                                    <label class="form-label">Correo Electrónico</label>
                                    <input type="email" name="Correo" class="form-control" value="{{ $usuario->Correo ?? old('Correo') }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Contraseña</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fa-solid fa-lock"></i></span>
                                        <!-- ID añadido a este input -->
                                        <input type="password" name="Contrasena" id="passwordInput" class="form-control" placeholder="{{ isset($usuario) ? 'Déjalo en blanco para conservar la actual' : 'Ingrese una contraseña segura' }}"
                                            {{ isset($usuario) ? '' : 'required' }}>
                                        <!-- Botón interactivo con el icono del ojo -->
                                        <button class="btn btn-outline-secondary bg-light border-start-0" type="button" onclick="togglePasswordVisibility()">
                                            <i id="eyeIcon" class="fa-solid fa-eye"></i>
                                        </button>
                                    </div>
                                    @isset($usuario)
                                        <small class="text-muted d-block mt-1">Si no deseas cambiar la contraseña, deja este campo en blanco.</small>
                                    @endisset
                                </div>

                                <!-- Script para alternar la visibilidad de la contraseña -->
                                <script>
                                    function togglePasswordVisibility() {
                                        const passwordInput = document.getElementById('passwordInput');
                                        const eyeIcon = document.getElementById('eyeIcon');
                                        
                                        if (passwordInput.type === 'password') {
                                            passwordInput.type = 'text';
                                            eyeIcon.classList.remove('fa-eye');
                                            eyeIcon.classList.add('fa-eye-slash');
                                        } else {
                                            passwordInput.type = 'password';
                                            eyeIcon.classList.remove('fa-eye-slash');
                                            eyeIcon.classList.add('fa-eye');
                                        }
                                    }
                                </script>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Rol Asignado (RBAC)</label>
                                    <select name="idRol" class="form-select" required>
                                        <option value="">Seleccione un rol...</option>
                                        @foreach($roles ?? [] as $rol)
                                            <option value="{{ $rol->idRol }}" {{ (isset($usuario) && $usuario->idRol == $rol->idRol) ? 'selected' : '' }}>
                                                {{ $rol->NombreRol }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fa-solid fa-floppy-disk"></i> {{ isset($usuario) ? 'Actualizar Cuenta' : 'Guardar Cuenta' }}
                                </button>
                                
                                @if(isset($usuario))
                                    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary w-100 mt-2">Cancelar</a>
                                @endif
                            </form>
                        </div>
                    </div>

                    <!-- SECCIÓN DERECHA: Tabla dinámica con la lista completa -->
                    <div class="col-md-8">
                        <div class="card shadow-sm p-3">
                            <h4 class="mb-3">Personal Interno Registrado</h4>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre Completo</th>
                                            <th>Correo</th>
                                            <th>Rol</th>
                                            <th>Estatus</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($usuarios as $user)
                                        <tr>
                                            <td>{{ $user->idUsuario }}</td>
                                            <td>{{ $user->Nombre }} {{ $user->ApellidoPaterno }}</td>
                                            <td>{{ $user->Correo }}</td>
                                            <td>
                                                <span class="badge bg-info text-dark">
                                                    {{ $user->rol->NombreRol ?? 'Sin Rol' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $user->Estado == 'Activo' ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $user->Estado }}
                                                </span>
                                            </td>
                                            <td>
                                                <!-- Botón Editar -->
                                                <a href="{{ route('usuarios.edit', $user->idUsuario) }}" class="btn btn-warning btn-sm">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>

                                                <!-- Controles visuales separados espacialmente para eliminar -->
                                                <form action="{{ route('usuarios.destroy', $user->idUsuario) }}" method="POST" class="d-inline ms-1">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de dar de baja este usuario?')">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>