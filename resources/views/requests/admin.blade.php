<x-app-layout>

    <h1 class="text-2xl font-bold mb-4">Solicitudes — Panel Administrador</h1>

    <table class="w-full border">
        <thead>
            <tr class="bg-gray-200 text-left">
                <th class="border p-2">ID</th>
                <th class="border p-2">Cliente</th>
                <th class="border p-2">Origen</th>
                <th class="border p-2">Destino</th>
                <th class="border p-2">Estado</th>
                <th class="border p-2">Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($requests as $r)
                <tr>
                    <td class="border p-2">{{ $r->id }}</td>
                    <td class="border p-2">{{ $r->user->name }}</td>
                    <td class="border p-2">{{ $r->origen }}</td>
                    <td class="border p-2">{{ $r->destino }}</td>
                    <td class="border p-2 font-semibold">
                        @if($r->estado == 'pendiente')
                            <span class="text-yellow-600">Pendiente</span>
                        @elseif($r->estado == 'validado')
                            <span class="text-blue-600">Validado</span>
                        @elseif($r->estado == 'asignado')
                            <span class="text-green-600">Asignado</span>
                        @endif
                    </td>

                    <td class="border p-2">

                        {{-- Botón VALIDAR solicitud --}}
                        @if($r->estado == 'pendiente')
                            <form action="{{ route('requests.validate', $r->id) }}" method="POST" class="inline-block">
                                @csrf
                                <button class="bg-blue-600 text-white px-3 py-1 rounded">
                                    Validar
                                </button>
                            </form>
                        @endif

                        {{-- Mostrar asignación si existe --}}
                        @if($r->estado == 'asignado' && $r->assignment)
                            <span class="inline-block bg-green-600 text-white px-3 py-1 rounded">
                                Vehículo: {{ $r->assignment->vehicle->nombre }}
                            </span>
                        @endif

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if(session('success'))
        <p class="text-green-600 mt-4">{{ session('success') }}</p>
    @endif

</x-app-layout>
