<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">
        Incidencias de la Solicitud #{{ $req->id }}
    </h1>

    <a href="{{ route('incidencias.create', $req->id) }}"
       class="bg-blue-600 text-white px-3 py-1 rounded">
        Registrar Incidencia
    </a>

    <table class="w-full border mt-4">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-2 border">Categoría</th>
                <th class="p-2 border">Nivel</th>
                <th class="p-2 border">Descripción</th>
                <th class="p-2 border">Fecha</th>
            </tr>
        </thead>

        <tbody>
            @foreach($req->incidents as $inc)
                <tr>
                    <td class="border p-2">{{ $inc->categoria }}</td>
                    <td class="border p-2">{{ ucfirst($inc->nivel) }}</td>
                    <td class="border p-2">{{ $inc->descripcion }}</td>
                    <td class="border p-2">{{ $inc->created_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if(session('success'))
        <p class="text-green-600 mt-4">{{ session('success') }}</p>
    @endif

</x-app-layout>
    