<x-app-layout>

    {{-- Título: Amarillo Institucional para acentuar --}}
    <h1 class="text-3xl font-bold mb-6 text-principal-amarillo border-b-4 border-principal-azul pb-2 inline-block">
        Notificaciones
    </h1>

    @if($notificaciones->isEmpty())
        {{-- Texto de mensaje sin notificaciones en Azul Institucional --}}
        <p class="text-lg text-principal-azul dark:text-gray-300">🎉 No tienes notificaciones nuevas. Todo despejado.</p>
    @endif

    <ul class="space-y-3">
    @foreach($notificaciones as $n)
        {{-- Estilo condicional: No leída usa el Amarillo Institucional como fondo para resaltar --}}
        <li class="border border-principal-azul/50 p-4 rounded-lg shadow-md transition duration-200 
            {{ $n->read_at ? 'bg-gray-100 dark:bg-gray-700' : 'bg-principal-amarillo dark:bg-secundario-ocre' }}">
            
            {{-- Mensaje de Notificación --}}
            <p class="font-semibold text-principal-negro dark:text-black mb-1">
                @if(!$n->read_at)
                    <span class="text-secundario-rojo mr-2">🔴</span>
                @else
                    <span class="text-principal-azul mr-2">✔️</span>
                @endif
                {{ $n->data['mensaje'] }}
            </p>

            {{-- Timestamp --}}
            <small class="text-gray-600 dark:text-gray-400 text-sm">
                ⏰ {{ $n->created_at->diffForHumans() }}
            </small>

            @if(!$n->read_at)
                {{-- Botón Marcar como leída: Azul Institucional con hover Turquesa Secundario --}}
                <form method="POST" action="{{ route('notificaciones.leer', $n->id) }}" class="mt-2">
                    @csrf
                    <button class="text-principal-azul hover:text-secundario-turquesa underline font-bold transition duration-150">
                        Marcar como leída
                    </button>
                </form>
            @endif
        </li>
    @endforeach
    </ul>

</x-app-layout>