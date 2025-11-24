<x-app-layout>

    {{-- Título: Amarillo Institucional con línea de acento Azul --}}
    <h1 class="text-3xl font-bold mb-6 text-principal-amarillo border-b-4 border-principal-azul pb-2 inline-block">
        🛠️ Gestión de Vehículos
    </h1>

    {{-- Botón Crear Vehículo: Verde Hierba Secundario (Éxito) --}}
    <a href="{{ route('vehiculos.create') }}" 
    class="bg-secundario-verde-hierba hover:bg-secundario-verde-agua text-black px-4 py-2 rounded-lg mb-4 inline-block font-semibold transition duration-150 shadow-md">
        <span>+ Crear Vehículo</span>
    </a>

    {{-- Contenedor de la tabla --}}
    <div class="overflow-x-auto shadow-xl rounded-lg border border-principal-azul/30">
        <table class="min-w-full bg-white dark:bg-gray-800">
            {{-- Encabezado de la Tabla: Azul Institucional con texto Amarillo --}}
            <thead class="bg-principal-azul text-principal-amarillo uppercase text-sm font-bold">
                <tr>
                    <th class="p-3 border-r border-principal-amarillo/30 text-left">Nombre</th>
                    <th class="p-3 border-r border-principal-amarillo/30 text-left">Tipo</th>
                    <th class="p-3 border-r border-principal-amarillo/30 text-center">Capacidad</th>
                    <th class="p-3 border-r border-principal-amarillo/30 text-left">Estado actual</th>
                    <th class="p-3 text-left">Cambiar estado</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($vehiculos as $v)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-150">
                        <td class="p-3 dark:text-gray-200 font-semibold">{{ $v->nombre }}</td>
                        <td class="p-3 dark:text-gray-300">{{ ucfirst($v->tipo) }}</td>
                        <td class="p-3 dark:text-gray-300 text-center">{{ $v->capacidad }} kg</td>
                        
                        {{-- Columna Estado Actual (Color contextual) --}}
                        <td class="p-3 font-bold">
                            @php
                                $estadoClase = [
                                    'disponible' => 'bg-secundario-verde-hierba',
                                    'ocupado' => 'bg-secundario-cian-brillante',
                                    'mantenimiento' => 'bg-principal-amarillo text-principal-negro',
                                ][strtolower($v->estado)] ?? 'bg-gray-500 text-black';
                            @endphp
                            <span class="inline-block px-3 py-1 text-black rounded-full text-xs {{ $estadoClase }}">
                                {{ ucfirst($v->estado) }}
                            </span>
                        </td>

                        {{-- Columna Cambiar Estado --}}
                        <td class="p-3">
                            <form action="{{ route('vehiculos.updateEstado', $v->id) }}" method="POST" class="flex items-center space-x-1">
                                @csrf
                                
                                {{-- Select con focus Amarillo --}}
                                <select name="estado" class="border border-gray-300 dark:border-gray-600 p-2 rounded-lg focus:ring-2 focus:ring-principal-amarillo focus:border-principal-amarillo dark:bg-gray-900 dark:text-black text-sm">
                                    {{-- Opciones coloreadas --}}
                                    <option value="disponible" class="text-secundario-verde-hierba" {{ $v->estado == 'disponible' ? 'selected' : '' }}>Disponible</option>
                                    <option value="ocupado" class="text-secundario-cian-brillante" {{ $v->estado == 'ocupado' ? 'selected' : '' }}>Ocupado</option>
                                    <option value="mantenimiento" class="text-principal-amarillo" {{ $v->estado == 'mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                                </select>

                                {{-- Botón Guardar: Azul Institucional --}}
                                <button class="bg-principal-azul hover:bg-secundario-cian-brillante text-black px-3 py-2 rounded-lg text-sm font-semibold transition duration-150 shadow-sm">
                                    Guardar
                                </button>
                            </form>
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