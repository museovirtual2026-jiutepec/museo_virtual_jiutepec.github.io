<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Administrativo - Museo Virtual')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Oculta los bloques reactivos de Alpine.js hasta que se inicializa,
           evitando el parpadeo de contenido (FOUC) en la vista. */
        [x-cloak] { display: none !important; }
    </style>
    <link rel="icon" type="image/png" href="{{ asset('Logo_MV.png') }}">
</head>
<body class="bg-gray-100 min-h-screen">

    @auth
        <nav class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">
                <span class="font-semibold text-gray-800">Museo Virtual</span>
                <div class="flex items-center gap-4 text-sm">
                    <span class="text-gray-500">{{ Auth::user()->nombre_completo }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:underline">Cerrar sesión</button>
                    </form>
                </div>
            </div>
        </nav>
    @endauth

    @if(session('status'))
        <div class="max-w-7xl mx-auto px-6 pt-4">
            <div class="p-4 bg-green-100 text-green-700 rounded-lg">{{ session('status') }}</div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

<script>
    // Tiempo límite de inactividad en milisegundos (10 minutos = 10 * 60 * 1000)
    const inactivityLimit = 10 * 60 * 1000;
    let inactivityTimer;

    // Función para cerrar la sesión automáticamente
    function logoutDueToInactivity() {
        // Enviar petición POST para destruir la sesión en Laravel
        fetch('{{ route("logout") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        }).then(() => {
            // Redirigir al login con un parámetro de aviso informativo
            window.location.href = "{{ route('login') }}?expired=inactivity";
        });
    }

    // Función para reiniciar el temporizador cada vez que el usuario interactúe
    function resetInactivityTimer() {
        clearTimeout(inactivityTimer);
        inactivityTimer = setTimeout(logoutDueToInactivity, inactivityLimit);
    }

    // Eventos del navegador que se monitorean en segundo plano
    window.onload = resetInactivityTimer;
    window.onmousemove = resetInactivityTimer;
    window.onkeypress = resetInactivityTimer;
    window.onclick = resetInactivityTimer;
    window.onscroll = resetInactivityTimer;
</script>
</body>
</html>