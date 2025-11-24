<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Gestión de Vehículos</h1>
    <a href="{{ route('vehiculos.create') }}" 
    class="bg-green-600 text-white px-4 py-2 rounded mb-4 inline-block">
        + Crear Vehículo
    </a>
    <table class="w-full border">
        <thead>
            <tr class="bg-gray-200">
                <th class="border p-2">Nombre</th>
                <th class="border p-2">Tipo</th>
                <th class="border p-2">Capacidad</th>
                <th class="border p-2">Estado actual</th>
                <th class="border p-2">Cambiar estado</th>
            </tr>
        </thead>

        <tbody>
            @foreach($vehiculos as $v)
                <tr>
                    <td class="border p-2">{{ $v->nombre }}</td>
                    <td class="border p-2">{{ ucfirst($v->tipo) }}</td>
                    <td class="border p-2">{{ $v->capacidad }} kg</td>
                    <td class="border p-2">{{ ucfirst($v->estado) }}</td>

                    <td class="border p-2">
                        <form action="{{ route('vehiculos.updateEstado', $v->id) }}" method="POST">
                            @csrf
                            <select name="estado" class="border p-1">
                                <option value="disponible" {{ $v->estado == 'disponible' ? 'selected' : '' }}>Disponible</option>
                                <option value="ocupado" {{ $v->estado == 'ocupado' ? 'selected' : '' }}>Ocupado</option>
                                <option value="mantenimiento" {{ $v->estado == 'mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                            </select>

                            <button class="bg-blue-600 text-white px-3 py-1 rounded ml-1">
                                Guardar
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if(session('success'))
        <p class="text-green-600 mt-4">{{ session('success') }}</p>
    @endif
</x-app-layout>
