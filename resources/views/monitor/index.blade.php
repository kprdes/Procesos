<x-app-layout>

    {{-- Título Principal: Amarillo Institucional, borde Azul --}}
    <h1 class="text-3xl font-bold mb-4 text-principal-amarillo border-b-4 border-principal-azul pb-2 inline-block">
        📡 Monitoreo en tiempo real (simulado)
    </h1>

    {{-- Subtítulo: Azul Institucional --}}
    <h2 class="text-xl font-semibold mt-6 text-principal-azul dark:text-gray-300">
        🚁 Vehículos
    </h2>

    {{-- Contenedor de la tabla --}}
    <div class="overflow-x-auto shadow-xl rounded-lg border border-principal-azul/30 mb-6">
        <table class="min-w-full bg-white dark:bg-gray-800">
            {{-- Encabezado de la Tabla: Azul Institucional con texto Amarillo --}}
            <thead class="bg-principal-azul text-principal-amarillo uppercase text-sm font-bold">
                <tr>
                    <th class="p-3 border-r border-principal-amarillo/30 text-left">Nombre</th>
                    <th class="p-3 border-r border-principal-amarillo/30 text-left">Estado</th>
                    <th class="p-3 border-r border-principal-amarillo/30 text-center">Batería</th>
                    <th class="p-3 border-r border-principal-amarillo/30 text-left">Ubicación</th>
                    <th class="p-3 text-left">Actualizado</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($vehicles as $v)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-150">
                        <td class="p-3 dark:text-gray-200 font-semibold">{{ $v->nombre }}</td>
                        
                        {{-- Columna Estado Operativo --}}
                        <td class="p-3 font-bold">
                            @php
                                $estadoClase = [
                                    'disponible' => 'bg-secundario-verde-hierba',
                                    'en-ruta' => 'bg-secundario-cian-brillante',
                                    'cargando' => 'bg-principal-amarillo text-principal-negro',
                                    'mantenimiento' => 'bg-secundario-rojo',
                                    'inactivo' => 'bg-secundario-gris-claro text-principal-negro',
                                ][strtolower($v->estado)] ?? 'bg-gray-500';
                            @endphp
                            <span class="inline-block px-3 py-1 text-black rounded-full text-xs {{ $estadoClase }}">
                                {{ ucfirst($v->estado) }}
                            </span>
                        </td>
                        
                        {{-- Columna Batería --}}
                        <td class="p-3 text-center font-bold">
                            @php
                                $bateriaClase = 'text-secundario-verde-hierba'; // > 50%
                                if ($v->sim_bateria < 50 && $v->sim_bateria >= 20) {
                                    $bateriaClase = 'text-principal-amarillo'; // 20% - 49%
                                } elseif ($v->sim_bateria < 20) {
                                    $bateriaClase = 'text-secundario-rojo'; // < 20%
                                }
                            @endphp
                            <span class="dark:text-black {{ $bateriaClase }}">
                                {{ $v->sim_bateria }}%
                            </span>
                        </td>
                        
                        {{-- Ubicación --}}
                        <td class="p-3 text-principal-negro dark:text-gray-300">{{ $v->sim_ubicacion }}</td>
                        
                        {{-- Actualizado --}}
                        <td class="p-3 text-gray-500 dark:text-gray-400 text-sm">{{ $v->sim_actualizado }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-app-layout>