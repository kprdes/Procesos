<x-app-layout>

<div class="max-w-md mx-auto bg-white dark:bg-gray-800 p-8 rounded-xl shadow-2xl border border-principal-azul/50">

    {{-- Título: Amarillo Institucional con línea de acento Azul --}}
    <h1 class="text-2xl font-bold mb-6 text-principal-amarillo border-b-4 border-principal-azul pb-2 inline-block">
        ➕ Crear Vehículo
    </h1>

    <form method="POST" action="{{ route('vehiculos.store') }}" class="space-y-4">
        @csrf

        {{-- Nombre --}}
        <div>
            <label class="block mt-3 font-bold text-principal-azul dark:text-gray-300 mb-1">
                Nombre
            </label>
            {{-- Input con borde y foco Azul/Amarillo --}}
            <input type="text" name="nombre" class="border border-gray-300 dark:border-gray-600 p-3 w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-principal-amarillo focus:border-principal-amarillo dark:bg-gray-900 dark:text-black" required>
        </div>

        {{-- Tipo --}}
        <div>
            <label class="block mt-3 font-bold text-principal-azul dark:text-gray-300 mb-1">
                Tipo
            </label>
            <select name="tipo" class="border border-gray-300 dark:border-gray-600 p-3 w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-principal-amarillo focus:border-principal-amarillo dark:bg-gray-900 dark:text-black">
                <option value="drone">Drone 🚁</option>
                <option value="robot">Robot 🤖</option>
            </select>
        </div>

        {{-- Capacidad (kg) --}}
        <div>
            <label class="block mt-3 font-bold text-principal-azul dark:text-gray-300 mb-1">
                Capacidad (kg)
            </label>
            <input type="number" name="capacidad" min="0.1" step="0.1" class="border border-gray-300 dark:border-gray-600 p-3 w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-principal-amarillo focus:border-principal-amarillo dark:bg-gray-900 dark:text-black" required>
        </div>

        {{-- Estado --}}
        <div>
            <label class="block mt-3 font-bold text-principal-azul dark:text-gray-300 mb-1">
                Estado Inicial
            </label>
            <select name="estado" class="border border-gray-300 dark:border-gray-600 p-3 w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-principal-amarillo focus:border-principal-amarillo dark:bg-gray-900 dark:text-black">
                {{-- Usando colores secundarios para las opciones --}}
                <option value="disponible" class="text-secundario-verde-hierba">Disponible ✅</option>
                <option value="ocupado" class="text-secundario-cian-brillante">Ocupado 🔄</option>
                <option value="mantenimiento" class="text-principal-amarillo">Mantenimiento 🛠️</option>
            </select>
        </div>

        {{-- Batería (%) --}}
        <div>
            <label class="block mt-3 font-bold text-principal-azul dark:text-gray-300 mb-1">
                Batería (%)
            </label>
            <input type="number" name="bateria" min="0" max="100" class="border border-gray-300 dark:border-gray-600 p-3 w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-principal-amarillo focus:border-principal-amarillo dark:bg-gray-900 dark:text-black" required>
        </div>

        {{-- Botón Guardar: Verde Hierba Secundario (Éxito) --}}
        <button class="bg-secundario-verde-hierba hover:bg-secundario-verde-agua text-black px-6 py-3 mt-6 rounded-lg font-bold shadow-md transition duration-150 w-full uppercase tracking-wider">
            💾 Guardar Vehículo
        </button>
    </form>
</div>

</x-app-layout>