<x-app-layout>

    {{-- Título: Azul Institucional con línea de acento Amarilla --}}
    <h1 class="text-3xl font-bold mb-6 text-principal-azul border-b-4 border-principal-amarillo pb-2 inline-block">
        📘 Bitácora de la solicitud
    </h1>

    {{-- Contenedor de la tabla --}}
    <div class="overflow-x-auto shadow-xl rounded-lg border border-principal-azul/30">
        <table class="min-w-full bg-white dark:bg-gray-800">
            
            {{-- Encabezado de la Tabla: Azul Institucional con texto Amarillo --}}
            <thead class="bg-principal-azul text-principal-amarillo uppercase text-sm font-bold">
                <tr>
                    <th class="p-3 border-r border-principal-amarillo/30 text-left">Fecha</th>
                    <th class="p-3 text-left">Descripción</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($logs as $log)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-150">
                        {{-- Fecha: Destacada con font-medium --}}
                        <td class="p-3 dark:text-gray-300 font-medium whitespace-nowrap">
                            🗓️ {{ $log->fecha }}
                        </td>
                        {{-- Descripción --}}
                        <td class="p-3 text-principal-negro dark:text-gray-200">
                            {{ $log->descripcion }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-app-layout>