<x-app-layout>

<h1 class="text-2xl font-bold mb-4">Monitoreo en tiempo real (simulado)</h1>

<h2 class="text-xl font-semibold mt-4">Vehículos</h2>

<table class="w-full border mb-6">
    <thead class="bg-gray-200">
        <tr>
            <th class="border p-2">Nombre</th>
            <th class="border p-2">Estado</th>
            <th class="border p-2">Batería</th>
            <th class="border p-2">Ubicación</th>
            <th class="border p-2">Actualizado</th>
        </tr>
    </thead>

    <tbody>
        @foreach($vehicles as $v)
            <tr>
                <td class="border p-2">{{ $v->nombre }}</td>
                <td class="border p-2">{{ ucfirst($v->estado) }}</td>
                <td class="border p-2">{{ $v->sim_bateria }}%</td>
                <td class="border p-2">{{ $v->sim_ubicacion }}</td>
                <td class="border p-2">{{ $v->sim_actualizado }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

</x-app-layout>
