<x-app-layout>

<div class="max-w-7xl mx-auto p-6">

    <h1 class="text-3xl font-bold mb-6">
        Mis Solicitudes
    </h1>
    <a href="{{ route('adoptante.dashboard') }}"
   style="
        display:inline-block;
        margin-bottom:20px;
        color:#2563eb;
        text-decoration:none;
        font-weight:bold;
   ">
    ← Volver al Panel
</a>

    @foreach($solicitudes as $solicitud)

        <div style="
            border:1px solid #ccc;
            padding:20px;
            margin-bottom:20px;
            border-radius:10px;
        ">

            <h2>
                {{ $solicitud->mascota->nombre }}
            </h2>

            <p>
                <strong>Mensaje:</strong>
                {{ $solicitud->mensaje }}
            </p>

            <p>
                <strong>Estado:</strong>
                {{ ucfirst($solicitud->estado) }}
            </p>

            @if($solicitud->estado == 'pendiente')

                <a
                    href="{{ route('solicitudes.edit',$solicitud->id_solicitud) }}"
                    style="
                        background:#2563eb;
                        color:white;
                        padding:8px 12px;
                        text-decoration:none;
                        border-radius:5px;
                    "
                >
                    Editar
                </a>

                <form
                    action="{{ route('solicitudes.destroy',$solicitud->id_solicitud) }}"
                    method="POST"
                    style="display:inline;"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        style="
                            background:#dc2626;
                            color:white;
                            border:none;
                            padding:8px 12px;
                            border-radius:5px;
                        "
                    >
                        Cancelar
                    </button>

                </form>

            @endif

        </div>

    @endforeach

</div>

</x-app-layout>