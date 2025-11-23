<x-app-layout>

<h1 class="text-2xl font-bold mb-4">Solicitud #{{ $req->id }}</h1>

<p><strong>Origen:</strong> {{ $req->origen }}</p>
<p><strong>Destino:</strong> {{ $req->destino }}</p>
<p><strong>Peso:</strong> {{ $req->peso }} kg</p>
<p><strong>Estado:</strong> {{ $req->estado }}</p>

{{-- BOTÓN VALIDAR (ADMIN/OPERARIO) --}}
@if(auth()->user()->isAdmin() || auth()->user()->isOperario())
    @if($req->estado === 'pendiente')
        <form action="{{ route('requests.validate', $req->id) }}" method="POST" class="mt-4">
            @csrf
            <button class="bg-yellow-600 text-white px-4 py-2 rounded">
                Validar solicitud
            </button>
        </form>
    @endif
@endif


{{-- GENERAR QR --}}
@if($req->estado === 'validada' && !$req->qr_code_path)
    <form action="{{ route('requests.qr', $req->id) }}" method="POST" class="mt-4">
        @csrf
        <button class="bg-green-700 text-white px-4 py-2 rounded">
            Generar código QR
        </button>
    </form>
@endif

@if($req->qr_code_path)
    <div class="mt-4">
        <img src="{{ asset('storage/'.$req->qr_code_path) }}" class="w-48 h-48">
    </div>
@endif


{{-- ENLACES --}}
<div class="mt-6">
    <a class="text-blue-600 underline"
       href="{{ route('bitacora.index', $req->id) }}">
       Ver bitácora
    </a>

    @if(auth()->user()->isAdmin() || auth()->user()->isOperario())
        <br>
        <a class="text-blue-600 underline"
           href="{{ route('incidencias.index', $req->id) }}">
           Ver incidencias
        </a>
    @endif
</div>

</x-app-layout>
