<x-app-layout>
    <x-slot name="header">
        {{-- Encabezado: Texto principal-negro o blanco, línea azul. --}}
        <h2 class="font-semibold text-xl text-principal-azul dark:text-white leading-tight border-b-2 border-principal-amarillo pb-2">
            {{-- Emoji de Casa para el Dashboard --}}
            🏠 {{ __('Dashboard') }}
        </h2>
    </x-slot>

    {{-- Fondo de la página: Se mantiene la estructura py-12 --}}
    <div class="py-12 bg-gray-100 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Tarjeta principal --}}
            {{-- Fondo de tarjeta: Blanco (día) o Negro (noche) --}}
            <div class="bg-white dark:bg-principal-negro overflow-hidden shadow-xl sm:rounded-lg border border-principal-azul/50">
                
                {{-- Contenido de la Tarjeta --}}
                <div class="p-6 text-principal-negro dark:text-white">
                    {{-- Usamos el amarillo como color de acento --}}
                    <span class="text-2xl font-bold text-principal-amarillo">
                        ✈️ Aplicación de Drones
                    </span>
                    <p class="mt-2 text-lg text-principal-azul dark:text-gray-300">
                        Bienvenido a tu panel de control. Usa el menú superior para gestionar las solicitudes y monitorear los vehículos.
                    </p>
                    
                    {{-- Ejemplo de Botón usando colores Secundarios --}}
                    <div class="mt-6">
                        <a href="{{ route('requests.create') }}" class="inline-flex items-center px-4 py-2 bg-principal-azul border border-transparent rounded-md font-semibold text-xs text-black uppercase tracking-widest hover:bg-secundario-cian-brillante focus:outline-none focus:ring-2 focus:ring-principal-amarillo focus:ring-offset-2 transition ease-in-out duration-150">
                            ➕ Crear Nueva Solicitud
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>