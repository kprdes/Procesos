<x-app-layout>
<h1 class="text-2xl font-bold mb-4">Crear Solicitud</h1>

<form action="{{ route('requests.store') }}" method="POST">
    @csrf

    <label class="block mt-3 font-semibold">Origen</label>
    <input name="origen" class="border p-2 w-full">

    <label class="block mt-3 font-semibold">Destino</label>
    <input name="destino" class="border p-2 w-full">

    <label class="block mt-3 font-semibold">Peso (kg)</label>
    <input name="peso" type="number" class="border p-2 w-full">

    <button class="bg-green-600 text-white px-4 py-2 mt-4 rounded">
        Guardar
    </button>
</form>
</x-app-layout>
