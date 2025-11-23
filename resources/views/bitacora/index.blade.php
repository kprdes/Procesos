<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Bitácora de la Solicitud #{{ $req->id }}</h1>

    <a href="{{ route('requests.show', $req->id) }}" class="text-blue-600 underline">
        ← Regresar a la solicitud
    </a>

    <table class="w-full border mt-4">
        <thead>
            <tr class="bg-gray-200 text-left">
                <th class="border p-2">Fecha</th>
                <th class="border p-2">Evento</th>
                <th class="border p-2">Descripción</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($logs as $log)
                <tr>
                    <td class="border p-2">{{ $log->fecha }}</td>
                    <td class="border p-2 font-semibold">{{ $log->evento }}</td>
                    <td class="border p-2">{{ $log->descripcion }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-app-layout>
