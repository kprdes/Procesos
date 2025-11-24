<x-app-layout>
{{-- Título: Amarillo Institucional para acentuar, Azul para el borde --}}
<h1 class="text-2xl font-bold mb-6 text-principal-amarillo border-b-2 border-principal-azul pb-2 inline-block">
    📦 Crear Solicitud de Entrega
</h1>

{{-- Contenedor del formulario con un fondo sutil --}}
<div class="p-6 bg-white dark:bg-principal-negro/50 rounded-lg shadow-lg">

    <form action="{{ route('requests.store') }}" method="POST">
        @csrf

        {{-- Origen --}}
        <label class="block mt-3 font-semibold text-principal-azul dark:text-gray-200">
            📍 Origen
        </label>
        {{-- Estilo de input: borde Azul principal, foco Amarillo principal --}}
        <input name="origen" class="border border-gray-300 dark:border-gray-600 p-3 w-full rounded-md mt-1 focus:outline-none focus:ring-2 focus:ring-principal-amarillo focus:border-principal-amarillo @error('origen') border-secundario-rojo focus:ring-secundario-rojo @enderror bg-white dark:bg-gray-700 dark:text-white" value="{{ old('origen') }}" required>
        @error('origen')
            {{-- Mensaje de error: Color Rojo Secundario --}}
            <p class="text-secundario-rojo text-sm mt-1">🛑 {{ $message }}</p>
        @enderror

        {{-- Destino --}}
        <label class="block mt-3 font-semibold text-principal-azul dark:text-gray-200">
            🏁 Destino
        </label>
        <input name="destino" class="border border-gray-300 dark:border-gray-600 p-3 w-full rounded-md mt-1 focus:outline-none focus:ring-2 focus:ring-principal-amarillo focus:border-principal-amarillo @error('destino') border-secundario-rojo focus:ring-secundario-rojo @enderror bg-white dark:bg-gray-700 dark:text-white" value="{{ old('destino') }}" required>
        @error('destino')
            <p class="text-secundario-rojo text-sm mt-1">🛑 {{ $message }}</p>
        @enderror

        {{-- Peso (kg) --}}
        <label class="block mt-3 font-semibold text-principal-azul dark:text-gray-200">
            ⚖️ Peso (kg)
        </label>
        <input name="peso" type="number" step="0.01" min="0.1" class="border border-gray-300 dark:border-gray-600 p-3 w-full rounded-md mt-1 focus:outline-none focus:ring-2 focus:ring-principal-amarillo focus:border-principal-amarillo @error('peso') border-secundario-rojo focus:ring-secundario-rojo @enderror bg-white dark:bg-gray-700 dark:text-white" value="{{ old('peso') }}" required>
        @error('peso')
            <p class="text-secundario-rojo text-sm mt-1">🛑 {{ $message }}</p>
        @enderror

        {{-- Dimensiones --}}
        <label class="block mt-3 font-semibold text-principal-azul dark:text-gray-200">
            📏 Dimensiones
        </label>
        <input name="dimensiones" class="border border-gray-300 dark:border-gray-600 p-3 w-full rounded-md mt-1 focus:outline-none focus:ring-2 focus:ring-principal-amarillo focus:border-principal-amarillo @error('dimensiones') border-secundario-rojo focus:ring-secundario-rojo @enderror bg-white dark:bg-gray-700 dark:text-white" placeholder="Ej: 20x15x10 cm" value="{{ old('dimensiones') }}" required>
        @error('dimensiones')
            <p class="text-secundario-rojo text-sm mt-1">🛑 {{ $message }}</p>
        @enderror

        {{-- Tipo de paquete --}}
        <label class="block mt-3 font-semibold text-principal-azul dark:text-gray-200">
            🎁 Tipo de paquete
        </label>
        <select name="tipo" class="border border-gray-300 dark:border-gray-600 p-3 w-full rounded-md mt-1 focus:outline-none focus:ring-2 focus:ring-principal-amarillo focus:border-principal-amarillo @error('tipo') border-secundario-rojo focus:ring-secundario-rojo @enderror bg-white dark:bg-gray-700 dark:text-white" required>
            <option value="documento" {{ old('tipo') == 'documento' ? 'selected' : '' }}>Documento</option>
            <option value="paquete" {{ old('tipo') == 'paquete' ? 'selected' : '' }}>Paquete</option>
            {{-- Opción "Frágil" resaltada con color secundario --}}
            <option value="fragil" class="text-secundario-rojo font-semibold" {{ old('tipo') == 'fragil' ? 'selected' : '' }}>Frágil (¡Cuidado!)</option>
        </select>
        @error('tipo')
            <p class="text-secundario-rojo text-sm mt-1">🛑 {{ $message }}</p>
        @enderror

        {{-- Horario deseado --}}
        <label class="block mt-3 font-semibold text-principal-azul dark:text-gray-200">
            ⏰ Horario deseado
        </label>
        <input type="datetime-local" name="horario" class="border border-gray-300 dark:border-gray-600 p-3 w-full rounded-md mt-1 focus:outline-none focus:ring-2 focus:ring-principal-amarillo focus:border-principal-amarillo @error('horario') border-secundario-rojo focus:ring-secundario-rojo @enderror bg-white dark:bg-gray-700 dark:text-white" value="{{ old('horario') }}" required>
        @error('horario')
            <p class="text-secundario-rojo text-sm mt-1">🛑 {{ $message }}</p>
        @enderror

        {{-- Botón Principal: Azul Institucional con hover Amarillo Intenso --}}
        <button class="bg-principal-azul hover:bg-secundario-amarillo-intenso transition duration-150 text-black hover:text-principal-negro px-6 py-3 mt-8 rounded-lg font-bold shadow-md hover:shadow-xl">
            ✅ Guardar Solicitud
        </button>

    </form>
</div>
</x-app-layout>