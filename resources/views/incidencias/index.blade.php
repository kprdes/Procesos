<x-app-layout>

    {{-- Título: Amarillo Institucional con línea de acento Rojo Secundario --}}
    <h1 class="text-3xl font-bold mb-6 text-principal-amarillo border-b-4 border-secundario-rojo pb-2 inline-block">
        ❌ Incidencias de la Solicitud #{{ $req->id }}
    </h1>

    {{-- Botón Registrar Incidencia: Azul Institucional con hover Rojo Secundario --}}
    <a href="{{ route('incidencias.create', $req->id) }}"
       class="bg-principal-azul hover:bg-secundario-rojo text-black px-4 py-2 rounded-lg font-semibold transition duration-150 inline-flex items-center space-x-1 shadow-md">
        <span>➕ Registrar Incidencia</span>
    </a>

    {{-- Contenedor de la tabla --}}
    <div class="overflow-x-auto shadow-xl rounded-lg border border-secundario-rojo/50 mt-4">
        <table class="min-w-full bg-white dark:bg-gray-800">
            
            {{-- Encabezado de la Tabla: Rojo Secundario con texto Blanco --}}
            <thead class="bg-secundario-rojo text-black uppercase text-sm font-bold">
                <tr>
                    <th class="p-3 border-r border-white/30 text-left">Categoría</th>
                    <th class="p-3 border-r border-white/30 text-left">Nivel</th>
                    <th class="p-3 border-r border-white/30 text-left">Descripción</th>
                    <th class="p-3 text-left">Fecha</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($req->incidents as $inc)
                    {{-- Lógica para alternar color de fondo basado en el nivel --}}
                    @php
                        $rowClass = [
                            'critico' => 'bg-red-50 dark:bg-red-900/50', // Fondo más claro para crítico
                            'alto' => 'bg-yellow-50 dark:bg-yellow-900/50',
                        ][strtolower($inc->nivel)] ?? 'hover:bg-gray-50 dark:hover:bg-gray-700';
                    @endphp
                    
                    <tr class="{{ $rowClass }} transition duration-150">
                        <td class="p-3 dark:text-gray-200 font-semibold">{{ $inc->categoria }}</td>
                        
                        {{-- Columna Nivel: Coloreando el texto según la severidad --}}
                        <td class="p-3 font-bold">
                            @php
                                $nivelClase = [
                                    'bajo' => 'text-secundario-verde-agua',
                                    'medio' => 'text-principal-amarillo',
                                    'alto' => 'text-secundario-naranja-claro',
                                    'critico' => 'text-secundario-rojo',
                                ][strtolower($inc->nivel)] ?? 'text-gray-500';
                            @endphp
                            <span class="{{ $nivelClase }}">
                                {{ ucfirst($inc->nivel) }}
                            </span>
                        </td>
                        
                        <td class="p-3 text-principal-negro dark:text-gray-300">{{ $inc->descripcion }}</td>
                        <td class="p-3 text-gray-500 dark:text-gray-400 text-sm whitespace-nowrap">
                            {{ $inc->created_at }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if(session('success'))
        {{-- Mensaje de Éxito: Verde Hierba Secundario --}}
        <p class="text-secundario-verde-hierba font-semibold mt-4 text-lg">✅ {{ session('success') }}</p>
    @endif

</x-app-layout>