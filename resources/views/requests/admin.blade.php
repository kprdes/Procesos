@if($req->estado === 'validado')
    <form action="{{ route('requests.assign', $req->id) }}" method="POST" class="inline">
        @csrf
        <button class="bg-blue-600 text-white px-3 py-1 rounded">
            Asignar vehículo
        </button>
    </form>
@endif
@if($req->estado === 'validado')
    <form action="{{ route('requests.assign', $req->id) }}" method="POST" class="inline">
        @csrf
        <button class="bg-blue-600 text-white px-3 py-1 rounded">
            Asignar vehículo
        </button>
    </form>
@endif
