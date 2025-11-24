<x-app-layout>

    {{-- Título: Principal Azul, borde de acento Amarillo --}}
    <h1 class="text-2xl font-bold mb-4 text-principal-azul border-b-2 border-principal-amarillo pb-2 inline-block">
        📦 Mis Solicitudes
    </h1>

    {{-- Botón Crear Solicitud: Principal Azul con hover Amarillo Intenso --}}
    <a href="{{ route('requests.create') }}"
       class="bg-principal-azul hover:bg-secundario-amarillo-intenso hover:text-principal-negro text-black px-4 py-2 rounded-lg font-semibold transition duration-150 inline-flex items-center space-x-1 shadow-md">
        <span>➕ Crear nueva solicitud</span>
    </a>

    {{-- Contenedor de la tabla --}}
    <div class="overflow-x-auto shadow-lg rounded-lg mt-4 border border-principal-azul/30">
        <table class="min-w-full bg-white dark:bg-gray-800">
            <thead>
                {{-- Encabezado de la Tabla: Fondo Amarillo Institucional, Texto Azul Institucional --}}
                <tr class="bg-principal-amarillo text-principal-azul text-left uppercase text-sm font-bold">
                    <th class="p-3 border-r border-principal-azul/30">ID</th>
                    <th class="p-3 border-r border-principal-azul/30">Origen</th>
                    <th class="p-3 border-r border-principal-azul/30">Destino</th>
                    <th class="p-3 border-r border-principal-azul/30">Estado</th>
                    <th class="p-3">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($requests as $req)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-150">
                        <td class="p-3 dark:text-gray-300 font-medium">{{ $req->id }}</td>
                        <td class="p-3 dark:text-gray-200">{{ $req->origen }}</td>
                        <td class="p-3 dark:text-gray-200">{{ $req->destino }}</td>
                        
                        {{-- Columna Estado: Usando colores secundarios para resaltar --}}
                        <td class="p-3 font-bold">
                            @php
                                $statusClass = [
                                    'pendiente' => 'bg-principal-amarillo text-principal-negro',
                                    'validado' => 'bg-secundario-cian-brillante text-black',
                                    'asignado' => 'bg-secundario-verde-hierba text-black',
                                    'entregado' => 'bg-principal-azul text-black',
                                    'cancelado' => 'bg-secundario-rojo text-black',
                                ][strtolower($req->estado)] ?? 'bg-gray-200 text-principal-negro';
                            @endphp
                            <span class="inline-block px-3 py-1 rounded-full text-xs shadow-sm {{ $statusClass }}">
                                {{ $req->estado }}
                            </span>
                        </td>

                        {{-- Columna Acciones --}}
                        <td class="p-3">
                            {{-- Enlace Ver: Azul Institucional, hover Morado Secundario --}}
                            <a href="{{ route('requests.show', $req->id) }}"
                               class="text-principal-azul hover:text-secundario-morado underline font-semibold transition duration-150">
                                👀 Ver Detalles
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    {{-- Botón Descargar CSV: Verde Hierba Secundario --}}
    <a href="{{ route('requests.exportCsv') }}"
    class="bg-secundario-verde-hierba hover:bg-secundario-verde-agua text-black px-4 py-2 rounded-lg ml-0 mt-4 font-semibold transition duration-150 inline-flex items-center space-x-1 shadow-md">
        <span>⬇️ Descargar CSV</span>
    </a>
</x-app-layout>