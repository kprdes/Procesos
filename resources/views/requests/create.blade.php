<x-app-layout>
<h1 class="text-2xl font-bold mb-4">Crear Solicitud 📦</h1>

<form action="{{ route('requests.store') }}" method="POST">
    @csrf

    {{-- Origen --}}
    <label class="block mt-3 font-semibold">Origen</label>
    <input name="origen" class="border p-2 w-full @error('origen') border-red-500 @enderror" value="{{ old('origen') }}" required>
    @error('origen')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror

    {{-- Destino --}}
    <label class="block mt-3 font-semibold">Destino</label>
    <input name="destino" class="border p-2 w-full @error('destino') border-red-500 @enderror" value="{{ old('destino') }}" required>
    @error('destino')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror

    {{-- Peso (kg) --}}
    <label class="block mt-3 font-semibold">Peso (kg)</label>
    <input name="peso" type="number" step="0.01" min="0.1" class="border p-2 w-full @error('peso') border-red-500 @enderror" value="{{ old('peso') }}" required>
    @error('peso')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror

    {{-- Dimensiones --}}
    <label class="block mt-3 font-semibold">Dimensiones</label>
    <input name="dimensiones" class="border p-2 w-full @error('dimensiones') border-red-500 @enderror" placeholder="Ej: 20x15x10 cm" value="{{ old('dimensiones') }}" required>
    @error('dimensiones')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror

    {{-- Tipo de paquete --}}
    <label class="block mt-3 font-semibold">Tipo de paquete</label>
    <select name="tipo" class="border p-2 w-full @error('tipo') border-red-500 @enderror" required>
        <option value="documento" {{ old('tipo') == 'documento' ? 'selected' : '' }}>Documento</option>
        <option value="paquete" {{ old('tipo') == 'paquete' ? 'selected' : '' }}>Paquete</option>
        <option value="fragil" {{ old('tipo') == 'fragil' ? 'selected' : '' }}>Frágil</option>
    </select>
    @error('tipo')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror

    {{-- Horario deseado --}}
    <label class="block mt-3 font-semibold">Horario deseado</label>
    <input type="datetime-local" name="horario" class="border p-2 w-full @error('horario') border-red-500 @enderror" value="{{ old('horario') }}" required>
    @error('horario')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror

    <button class="bg-green-600 hover:bg-green-700 transition duration-150 text-white px-4 py-2 mt-6 rounded font-bold">
        Guardar Solicitud
    </button>

</form>

{{-- Nota: El bloque general de errores se puede dejar o eliminar si se usan los errores específicos por campo --}}
{{-- @if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mt-4" role="alert">
        <strong class="font-bold">Error de validación:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif --}}

</x-app-layout>