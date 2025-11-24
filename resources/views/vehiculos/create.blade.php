<x-app-layout>

<h1 class="text-2xl font-bold mb-4">Crear Vehículo</h1>

<form method="POST" action="{{ route('vehiculos.store') }}">
    @csrf

    <label class="block mt-3">Nombre</label>
    <input type="text" name="nombre" class="border p-2 w-full">

    <label class="block mt-3">Tipo</label>
    <select name="tipo" class="border p-2 w-full">
        <option value="drone">Drone</option>
        <option value="robot">Robot</option>
    </select>

    <label class="block mt-3">Capacidad (kg)</label>
    <input type="number" name="capacidad" min="0.1" step="0.1" class="border p-2 w-full">

    <label class="block mt-3">Estado</label>
    <select name="estado" class="border p-2 w-full">
        <option value="disponible">Disponible</option>
        <option value="ocupado">Ocupado</option>
        <option value="mantenimiento">Mantenimiento</option>
    </select>

    <label class="block mt-3">Batería (%)</label>
    <input type="number" name="bateria" min="0" max="100" class="border p-2 w-full">

    <button class="bg-green-600 text-white px-4 py-2 mt-4 rounded">
        Guardar
    </button>
</form>

</x-app-layout>
