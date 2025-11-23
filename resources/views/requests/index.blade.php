<x-app-layout>

<h1 class="text-2xl font-bold mb-4">Mis Solicitudes</h1>

<a href="{{ route('requests.create') }}"
   class="bg-blue-600 text-white px-4 py-2 rounded">
   Crear nueva solicitud
</a>

<table class="w-full border mt-4">
    <thead>
        <tr class="bg-gray-200">
            <th class="p-2 border">ID</th>
            <th class="p-2 border">Origen</th>
            <th class="p-2 border">Destino</th>
            <th class="p-2 border">Estado</th>
            <th class="p-2 border">Acciones</th>
        </tr>
    </thead>

    <tbody>
        @foreach($requests as $req)
            <tr>
                <td class="border p-2">{{ $req->id }}</td>
                <td class="border p-2">{{ $req->origen }}</td>
                <td class="border p-2">{{ $req->destino }}</td>
                <td class="border p-2 font-semibold">{{ $req->estado }}</td>
                <td class="border p-2">
                    <a href="{{ route('requests.show', $req->id) }}"
                       class="text-blue-600 underline">
                       Ver
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

</x-app-layout>
    