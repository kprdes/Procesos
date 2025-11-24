<x-app-layout>

    {{-- Título del Panel: Azul Principal, subtítulo en Amarillo --}}
    <h1 class="text-2xl font-bold mb-4 text-principal-azul">
        🛡️ Solicitudes — Panel Administrador
        <span class="text-principal-amarillo text-lg block font-normal">Gestión de envíos y asignación de drones</span>
    </h1>

    {{-- Contenedor de la tabla --}}
    <div class="overflow-x-auto shadow-xl rounded-lg border border-principal-azul/30">
        <table class="min-w-full bg-white dark:bg-gray-800 rounded-lg">
            <thead>
                {{-- Encabezado de la Tabla: Azul Institucional con texto Amarillo --}}
                <tr class="bg-principal-azul text-principal-amarillo text-left uppercase text-sm tracking-wider">
                    <th class="p-3 border-r border-principal-amarillo/30">ID</th>
                    <th class="p-3 border-r border-principal-amarillo/30">Cliente</th>
                    <th class="p-3 border-r border-principal-amarillo/30">Origen</th>
                    <th class="p-3 border-r border-principal-amarillo/30">Destino</th>
                    <th class="p-3 border-r border-principal-amarillo/30">Estado</th>
                    <th class="p-3">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($requests as $r)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-150">
                        <td class="p-3 text-principal-azul dark:text-gray-300 font-medium">{{ $r->id }}</td>
                        <td class="p-3 text-principal-negro dark:text-gray-200">{{ $r->user->name }}</td>
                        <td class="p-3 text-principal-negro dark:text-gray-200">{{ $r->origen }}</td>
                        <td class="p-3 text-principal-negro dark:text-gray-200">{{ $r->destino }}</td>
                        
                        {{-- Columna Estado: Usando colores Secundarios para semáforo --}}
                        <td class="p-3 font-bold">
                            @if($r->estado == 'pendiente')
                                {{-- Pendiente: Amarillo Institucional (F8CD00) --}}
                                <span class="inline-block px-3 py-1 text-principal-negro bg-principal-amarillo rounded-full text-xs shadow-sm">
                                    ⏳ Pendiente
                                </span>
                            @elseif($r->estado == 'validado')
                                {{-- Validado: Cian Brillante Secundario (0076b7) --}}
                                <span class="inline-block px-3 py-1 text-black bg-secundario-cian-brillante rounded-full text-xs shadow-sm">
                                    ✔️ Validado
                                </span>
                            @elseif($r->estado == 'asignado')
                                {{-- Asignado: Verde Hierba Secundario (50ac31) --}}
                                <span class="inline-block px-3 py-1 text-black bg-secundario-verde-hierba rounded-full text-xs shadow-sm">
                                    🚀 Asignado
                                </span>
                            @endif
                        </td>

                        {{-- Columna Acciones --}}
                        <td class="p-3 space-x-2">

                            {{-- Botón VALIDAR / ASIGNAR --}}
                            @if(!$r->assignment)
                                <form action="{{ route('requests.validate', $r->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    {{-- Botón Azul Institucional con hover Turquesa Secundario --}}
                                    <button class="bg-principal-azul hover:bg-secundario-turquesa transition duration-150 text-black px-3 py-1 rounded-md text-sm font-semibold shadow-md">
                                        ⚙️ Validar / Asignar vehículo
                                    </button>
                                </form>
                            @endif
                            
                            {{-- Mostrar asignación si existe --}}
                            @if($r->estado == 'asignado' && $r->assignment)
                                {{-- Tag de Asignación en Verde Hierba Secundario --}}
                                <span class="inline-block bg-secundario-verde-hierba text-black px-3 py-1 rounded-md text-sm font-semibold">
                                    🚁 Vehículo: {{ $r->assignment->vehicle->nombre }}
                                </span>
                            @endif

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