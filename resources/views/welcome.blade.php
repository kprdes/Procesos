<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} - Login</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    {{-- Usar @vite para cargar CSS y JS si existen, sino usar el estilo en línea proporcionado --}}
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        {{-- ESTILOS TAILWIND MINIFICADOS (PEGAR AQUÍ EL CÓDIGO CSS LARGO QUE ADJUNTASTE) --}}
        <style>
            /*! tailwindcss v4.0.7 ... (El código CSS minificado que enviaste va aquí) */
            /* Por simplicidad y tamaño, no incluyo el código CSS completo en este bloque. */
            /* DEBES PEGAR TODO EL CONTENIDO DEL BLOQUE <style> QUE ADJUNTASTE AQUÍ */
        </style>
    @endif
</head>
<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">

    {{-- CABECERA (LOG IN / REGISTER) --}}
    <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6 not-has-[nav]:hidden">
        @if (Route::has('login'))
            <nav class="flex items-center justify-end gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal">
                        Log in
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                            Register
                        </a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    {{-- CONTENEDOR PRINCIPAL DEL LOGIN/IMAGEN --}}
    <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
        <main class="flex max-w-[335px] w-full flex-col lg:max-w-4xl lg:flex-row">

            {{-- COLUMNA DE LOGIN (FORMULARIO) --}}
            <div class="text-[13px] leading-[20px] flex-1 p-6 lg:p-20 bg-white dark:bg-[#161615] dark:text-[#EDEDEC] shadow-[0px_0px_1px_0px_rgba(0,0,0,0.03),0px_1px_2px_0px_rgba(0,0,0,0.06)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d] rounded-t-lg lg:rounded-tl-lg lg:rounded-r-none">
                <h1 class="mb-6 font-medium text-2xl leading-relaxed text-[#1b1b18] dark:text-[#EDEDEC]">
                    Inicia sesión con tu correo registrado
                </h1>

                {{-- FORMULARIO DE LOGIN --}}
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Campo de Email --}}
                    <div class="mb-4">
                        <label for="email" class="inline-block mb-2 text-sm font-medium text-[#706f6c] dark:text-[#A1A09A]">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               class="w-full px-4 py-2 border border-[#e3e3e0] hover:border-[#19140035] dark:border-[#3E3E3A] dark:hover:border-white rounded-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] transition-all duration-750 text-[#1b1b18] dark:text-[#EDEDEC] shadow-sm focus:border-black dark:focus:border-white"
                               placeholder="you@example.com">
                        @error('email')
                            <p class="mt-1 text-sm text-[#F53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Campo de Contraseña --}}
                    <div class="mb-4">
                        <label for="password" class="inline-block mb-2 text-sm font-medium text-[#706f6c] dark:text-[#A1A09A]">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               class="w-full px-4 py-2 border border-[#e3e3e0] hover:border-[#19140035] dark:border-[#3E3E3A] dark:hover:border-white rounded-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] transition-all duration-750 text-[#1b1b18] dark:text-[#EDEDEC] shadow-sm focus:border-black dark:focus:border-white"
                               placeholder="••••••••">
                        @error('password')
                            <p class="mt-1 text-sm text-[#F53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Checkbox "Recordarme" --}}
                    <div class="mb-6 flex items-center justify-between">
                        <label for="remember_me" class="flex items-center">
                            <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-[#706f6c] dark:text-[#A1A09A]">Remember me</span>
                        </label>

                        {{-- Enlace "¿Olvidaste tu contraseña?" --}}
                        @if (Route::has('password.request'))
                            <a class="text-sm underline underline-offset-4 text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-all" href="{{ route('password.request') }}">
                                Forgot your password?
                            </a>
                        @endif
                    </div>

                    {{-- Botón de Login --}}
                    <div>
                        <button type="submit" class="w-full px-5 py-2.5 text-sm font-medium text-white bg-black dark:bg-white dark:text-[#1C1C1A] rounded-sm hover:bg-[#1b1b18] dark:hover:bg-[#f0f0f0] transition-all">
                            Log in
                        </button>
                    </div>
                </form>

            </div>

            {{-- COLUMNA DE IMAGEN/CONTENIDO LATERAL --}}
            <div class="lg:flex-1 lg:block hidden aspect-[335/376] bg-[#372678] dark:bg-[#3E3E3A] rounded-r-lg rounded-tl-none relative overflow-hidden lg:flex lg:items-center lg:justify-center">
                {{-- Aquí iría el contenido visual, como la imagen de fondo o el logo --}}
                <div class="text-xl font-semibold text-[#1b1b18] dark:text-[#EDEDEC] ">
                    <div class="p-10 bg-[#930452] text-white">
                        Aplicación de gestión de drones universitarios
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>