<x-app-layout>

    <div class="max-w-7xl mx-auto p-6">

        <h1 class="text-3xl font-bold mb-6">
            Solicitudes Recibidas
        </h1>
        <a href="{{ route('rescatista.dashboard') }}"
   style="
        display:inline-block;
        margin-bottom:20px;
        color:#2563eb;
        text-decoration:none;
        font-weight:bold;
   ">
    ← Volver al Panel
</a>

        @if(session('success'))

            <div style="
                background:#dcfce7;
                padding:15px;
                margin-bottom:20px;
                border-radius:8px;
            ">
                {{ session('success') }}
            </div>

        @endif

        @if($solicitudes->count() == 0)

            <p>
                No has recibido solicitudes todavía.
            </p>

        @else

            @foreach($solicitudes as $solicitud)

                <div style="
                    border:1px solid #ccc;
                    padding:20px;
                    margin-bottom:20px;
                    border-radius:10px;
                ">

                    <h2>
                        Mascota:
                        {{ $solicitud->mascota->nombre }}
                    </h2>

                    <p>
                        <strong>Adoptante:</strong>
                        {{ $solicitud->adoptante->nombre }}
                        {{ $solicitud->adoptante->apellido }}
                    </p>

                    <p>
                        <strong>Correo:</strong>
                        {{ $solicitud->adoptante->correo }}
                    </p>

                    <p>
                        <strong>Teléfono:</strong>
                        {{ $solicitud->adoptante->telefono }}
                    </p>

                    <p>
                        <strong>Dirección:</strong>
                        {{ $solicitud->adoptante->direccion }}
                    </p>

                    <p>
                        <strong>Mensaje:</strong>
                        {{ $solicitud->mensaje }}
                    </p>

                    <p>
                        <strong>Estado:</strong>
                        {{ ucfirst($solicitud->estado) }}
                    </p>

                    <div style="margin-top:20px;">

                        <a
                            href="{{ route('adoptante.perfil', $solicitud->adoptante->id_usuario) }}"
                            style="
                                background:#2563eb;
                                color:white;
                                padding:10px 15px;
                                text-decoration:none;
                                border-radius:5px;
                                margin-right:10px;
                            "
                        >
                            Ver Perfil
                        </a>

                        @if($solicitud->estado == 'pendiente')

                            <form
                                action="{{ route('solicitudes.aprobar', $solicitud->id_solicitud) }}"
                                method="POST"
                                style="display:inline;"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    style="
                                        background:#16a34a;
                                        color:white;
                                        border:none;
                                        padding:10px 15px;
                                        border-radius:5px;
                                        cursor:pointer;
                                    "
                                >
                                    Aprobar
                                </button>

                            </form>

                            <form
                                action="{{ route('solicitudes.rechazar', $solicitud->id_solicitud) }}"
                                method="POST"
                                style="display:inline;"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    style="
                                        background:#dc2626;
                                        color:white;
                                        border:none;
                                        padding:10px 15px;
                                        border-radius:5px;
                                        cursor:pointer;
                                        margin-left:10px;
                                    "
                                >
                                    Rechazar
                                </button>

                            </form>

                        @endif

                    </div>

                </div>

            @endforeach

        @endif

    </div>

</x-app-layout>