<x-app-layout>

<div class="max-w-xl mx-auto bg-white dark:bg-gray-800 p-8 rounded-xl shadow-2xl border border-secundario-rojo/50">

    {{-- Título: Amarillo Institucional con icono de advertencia --}}
    <h1 class="text-2xl font-bold mb-6 text-principal-amarillo border-b-4 border-secundario-rojo pb-2 inline-block">
        ⚠️ Registrar incidencia para Solicitud #{{ $req->id }}
    </h1>

    <form method="POST" action="{{ route('incidencias.store', $req->id) }}" class="space-y-6">
        @csrf

        {{-- Categoría --}}
        <div>
            <label class="block font-bold text-principal-azul dark:text-gray-300 mb-1">
                Clasificación de la Incidencia
            </label>
            {{-- Select con borde Azul y foco Amarillo --}}
            <select name="categoria" class="border border-gray-300 dark:border-gray-600 p-3 w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-principal-amarillo focus:border-principal-amarillo dark:bg-gray-900 dark:text-black">
                <option value="retraso">Retraso ⏳</option>
                <option value="paquete_danado" class="text-secundario-uva">Paquete dañado 📦💔</option>
                <option value="error_entrega" class="text-secundario-rojo">Error en entrega ❌</option>
                <option value="problema_ruta" class="text-secundario-naranja-oscuro">Problema de ruta 🗺️</option>
            </select>
        </div>

        {{-- Nivel (Severidad) --}}
        <div>
            <label class="block font-bold text-principal-azul dark:text-gray-300 mb-1">
                Nivel de Severidad
            </label>
            <select name="nivel" class="border border-gray-300 dark:border-gray-600 p-3 w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-principal-amarillo focus:border-principal-amarillo dark:bg-gray-900 dark:text-black">
                {{-- Coloreando opciones de severidad con la paleta secundaria --}}
                <option value="bajo" class="text-secundario-verde-agua">Bajo (Informativo)</option>
                <option value="medio" class="text-principal-amarillo">Medio (Atención)</option>
                <option value="alto" class="text-secundario-naranja-claro">Alto (Prioritario)</option>
                <option value="critico" class="text-secundario-rojo font-bold">Crítico (Detener Operación)</option>
            </select>
        </div>

        {{-- Descripción --}}
        <div>
            <label class="block font-bold text-principal-azul dark:text-gray-300 mb-1">
                Descripción detallada
            </label>
            {{-- Textarea con borde Azul y foco Amarillo --}}
            <textarea name="descripcion" class="border border-gray-300 dark:border-gray-600 p-3 w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-principal-amarillo focus:border-principal-amarillo dark:bg-gray-900 dark:text-black" rows="4"></textarea>
        </div>

        {{-- Botón de Acción: Azul Institucional con hover Rojo Secundario --}}
        <button class="bg-principal-azul hover:bg-secundario-rojo text-black px-6 py-3 rounded-lg font-bold shadow-md transition duration-150 w-full uppercase tracking-wider">
            🔥 Registrar incidencia
        </button>
    </form>
</div>

</x-app-layout>