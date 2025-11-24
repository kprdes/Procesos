<!DOCTYPE html>
<html>
<head>
    <title>Sistema de Entregas</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Asumo que estás usando Tailwind con el CSS generado, si no lo estás, debes incluir el CSS que contenga las clases personalizadas. --}}
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

    {{-- BARRA DE NAVEGACIÓN --}}
    {{-- Color de fondo cambiado a Azul Institucional --}}
    <nav class="bg-principal-azul text-black px-6 py-4 flex justify-between shadow-lg">
        {{-- Título con color Amarillo Institucional para contraste --}}
        <h1 class="font-bold text-xl text-principal-amarillo">
            🚚 Sistema de Entregas
        </h1>

        <div class="space-x-4">
            <a href="{{ route('dashboard') }}" class="hover:underline hover:text-principal-amarillo transition duration-300">
                🏠 Inicio
            </a>

            @if(auth()->check())
                <a href="{{ route('requests.index') }}" class="hover:underline hover:text-principal-amarillo transition duration-300">
                    📝 Solicitudes
                </a>
                <a href="{{ route('notificaciones.index') }}" class="hover:underline hover:text-principal-amarillo transition duration-300">
                    🔔 Notificaciones 
                    @if(auth()->user()->unreadNotifications->count() > 0)
                        {{-- Notificación en color Rojo Secundario (d20728) --}}
                        <span class="bg-secundario-rojo text-black px-2 rounded-full text-xs font-bold">
                            {{ auth()->user()->unreadNotifications->count() }}
                        </span>
                    @endif
                </a>
                {{-- Solo admin --}}
                @if(method_exists(auth()->user(), 'isAdmin') && auth()->user()->isAdmin())
                    <a href="{{ route('requests.admin') }}" class="hover:underline hover:text-principal-amarillo transition duration-300">
                        🔑 Solicitudes (Admin)
                    </a>
                    <a href="{{ route('vehiculos.index') }}" class="hover:underline hover:text-principal-amarillo transition duration-300">
                        🚗 Vehículos
                    </a>
                @endif
                {{-- Monitoreo con color de apoyo (Turquesa Secundario) --}}
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('monitor.index') }}" class="inline-flex items-center space-x-1 px-3 py-1 bg-secundario-turquesa rounded hover:bg-secundario-cian-brillante transition duration-300">
                        <span>🗺️ Monitoreo</span>
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button class="hover:underline hover:text-secundario-rojo transition duration-300">
                        🚪 Salir
                    </button>
                </form>
                
            @endif
        </div>
    </nav>

    {{-- CONTENIDO PRINCIPAL --}}
    <main class="p-6">
        {{ $slot }}
    </main>

</body>
</html>