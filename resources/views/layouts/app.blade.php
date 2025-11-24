<!DOCTYPE html>
<html>
<head>
    <title>Sistema de Entregas</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

    <nav class="bg-gray-800 text-white px-6 py-4 flex justify-between">
        <h1 class="font-bold text-xl">Sistema de Entregas</h1>

        <div class="space-x-4">
            <a href="{{ route('dashboard') }}" class="hover:underline">Inicio</a>

            @if(auth()->check())
                <a href="{{ route('requests.index') }}" class="hover:underline">Solicitudes</a>

                {{-- Solo admin --}}
                @if(method_exists(auth()->user(), 'isAdmin') && auth()->user()->isAdmin())
                    <a href="{{ route('requests.admin') }}" class="hover:underline">Solicitudes (Admin)</a>
                    <a href="{{ route('vehiculos.index') }}" class="hover:underline">Vehículos</a>
                @endif
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('monitor.index') }}">Monitoreo</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button class="hover:underline">Salir</button>
                </form>
                
            @endif
        </div>
    </nav>

    <main class="p-6">
        {{ $slot }}
    </main>

</body>
</html>
