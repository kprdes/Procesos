<x-app-layout>

<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl border border-principal-azul/50">

    {{-- Título y Etiqueta de Solicitud --}}
    <h1 class="text-3xl font-extrabold mb-6 text-principal-amarillo border-b-4 border-principal-azul pb-2 inline-block">
        Solicitud #{{ $req->id }}
    </h1>

    {{-- Contenedor de Detalles --}}
    <div class="space-y-4 text-lg dark:text-gray-200">
        {{-- Origen --}}
        <p>
            <strong class="text-principal-azul font-bold uppercase">📍 Origen:</strong> 
            <span class="ml-2">{{ $req->origen }}</span>
        </p>
        {{-- Destino --}}
        <p>
            <strong class="text-principal-azul font-bold uppercase">🏁 Destino:</strong> 
            <span class="ml-2">{{ $req->destino }}</span>
        </p>
        {{-- Peso --}}
        <p>
            <strong class="text-principal-azul font-bold uppercase">⚖️ Peso:</strong> 
            <span class="ml-2">{{ $req->peso }} kg</span>
        </p>
        {{-- Estado --}}
        <p>
            <strong class="text-principal-azul font-bold uppercase">⭐ Estado:</strong> 
            {{-- Mapeo de estado a colores (similar al anterior) --}}
            @php
                $statusClass = [
                    'pendiente' => 'bg-principal-amarillo text-principal-negro',
                    'validado' => 'bg-secundario-cian-brillante text-black',
                    'asignado' => 'bg-secundario-verde-hierba text-black',
                    'fallido' => 'bg-secundario-rojo text-black',
                    'completado' => 'bg-principal-azul text-black',
                ][strtolower($req->estado)] ?? 'bg-gray-400 text-principal-negro';
            @endphp
            <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold shadow-md {{ $statusClass }}">
                {{ $req->estado }}
            </span>
        </p>

        {{-- Mostrar vehículo asignado (si existe) --}}
        @if($req->vehiculo_id)
            <p class="pt-2 border-t border-gray-200 dark:border-gray-700">
                <strong class="text-principal-azul font-bold uppercase">🚁 Vehículo asignado:</strong> 
                <span class="ml-2 text-secundario-verde-hierba font-bold">{{ $req->vehiculo->nombre }}</span>
            </p>
        @endif
    </div>
    
    {{-- SECCIÓN DE ACCIONES (ADMIN/OPERARIO) --}}
    <div class="mt-8 pt-6 border-t border-principal-azul/30 space-y-4">
        
        {{-- BOTÓN VALIDAR (ADMIN/OPERARIO) --}}
        @if(auth()->user()->isAdmin() || auth()->user()->isOperario())
            @if($req->estado === 'pendiente')
                <form action="{{ route('requests.validate', $req->id) }}" method="POST" class="inline-block mr-4">
                    @csrf
                    {{-- Botón de Validación: Amarillo Institucional (color de "alerta"/listo) --}}
                    <button class="bg-principal-amarillo hover:bg-secundario-lima-claro text-principal-negro px-6 py-2 rounded-lg font-bold shadow-md transition duration-150">
                        ✔️ Validar solicitud
                    </button>
                </form>
            @endif
        @endif

        {{-- GENERAR QR --}}
        @if( ($req->estado === 'asignado' || $req->estado === 'validado') && !$req->qr_code_path)
            <form action="{{ route('requests.qr', $req->id) }}" method="POST" class="inline-block">
                @csrf
                {{-- Botón QR: Verde Hierba Secundario --}}
                <button class="bg-secundario-verde-hierba hover:bg-secundario-verde-agua text-black px-6 py-2 rounded-lg font-bold shadow-md transition duration-150">
                    🔗 Generar código QR
                </button>
            </form>
        @endif

        {{-- VISUALIZACIÓN QR --}}
        @if($req->qr_code_path)
            <div class="pt-4">
                <p class="font-semibold text-principal-azul dark:text-gray-300 mb-2">Código de Seguimiento QR:</p>
                <img src="{{ asset('storage/'.$req->qr_code_path) }}" class="w-48 h-48 border-4 border-principal-amarillo rounded-lg shadow-xl" alt="Código QR de la solicitud #{{ $req->id }}">
            </div>
        @endif

        {{-- ENLACES DE GESTIÓN --}}
        <div class="pt-4 space-y-2">
            <h3 class="font-bold text-principal-azul dark:text-gray-300">Herramientas de Operación:</h3>
            
            {{-- Enlace a Incidencias --}}
            @if(auth()->user()->isAdmin() || auth()->user()->isOperario())
                <a class="text-secundario-rojo hover:text-secundario-uva underline block font-semibold"
                    href="{{ route('incidencias.index', $req->id) }}">
                    ⚠️ Ver incidencias
                </a>
            @endif
            
            {{-- Enlace a Bitácora --}}
            <a class="text-principal-azul hover:text-principal-amarillo underline block font-semibold"
                href="{{ route('bitacora.index', $req->id) }}">
                📘 Ver bitácora (Historial)
            </a>
        </div>

        {{-- FORMULARIO CAMBIO DE ESTADO (ADMIN/OPERARIO) --}}
        @if(auth()->user()->isAdmin() || auth()->user()->isOperario())
            <form action="{{ route('requests.updateStatus', $req->id) }}" method="POST" class="pt-4 flex items-center space-x-3 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg border border-principal-azul/20">
                @csrf
                <label for="estado" class="font-bold text-principal-azul dark:text-gray-300">🔄 Cambiar estado:</label>
                {{-- Select con focus Amarillo --}}
                <select name="estado" id="estado" class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 focus:ring-2 focus:ring-principal-amarillo focus:border-principal-amarillo dark:bg-gray-900 dark:text-black">
                    <option value="pendiente" {{ $req->estado === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="validado" {{ $req->estado === 'validado' ? 'selected' : '' }}>Validado</option>
                    <option value="asignado" {{ $req->estado === 'asignado' ? 'selected' : '' }}>Asignado</option>
                    {{-- Opciones de resultado final con colores distintivos --}}
                    <option class="text-secundario-rojo" value="fallido" {{ $req->estado === 'fallido' ? 'selected' : '' }}>Fallido</option>
                    <option class="text-principal-azul" value="completado" {{ $req->estado === 'completado' ? 'selected' : '' }}>Completado</option>
                </select>
                {{-- Botón Actualizar: Azul Principal --}}
                <button type="submit" class="bg-principal-azul hover:bg-secundario-cian-brillante text-black px-4 py-2 rounded-lg font-semibold shadow-sm transition duration-150">
                    Guardar
                </button>
            </form>
        @endif

    </div>

</div>

</x-app-layout>