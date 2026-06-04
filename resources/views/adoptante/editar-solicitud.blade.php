<x-app-layout>

    <div class="max-w-4xl mx-auto p-6">

        <a href="{{ route('adoptante.solicitudes') }}"
   style="
        display:inline-block;
        margin-bottom:20px;
        color:#2563eb;
        text-decoration:none;
        font-weight:bold;
   ">
    ← Volver a Mis Solicitudes
</a>

        <h1 class="text-3xl font-bold mb-6">
            Editar Solicitud de Adopción
        </h1>

        <div style="
            background:white;
            padding:20px;
            border-radius:10px;
            border:1px solid #d1d5db;
        ">

            <p class="mb-4">
                <strong>Mascota:</strong>
                {{ $solicitud->mascota->nombre }}
            </p>

            <p class="mb-4">
                <strong>Estado:</strong>
                {{ ucfirst($solicitud->estado) }}
            </p>

            <form
                action="{{ route('solicitudes.update', $solicitud->id_solicitud) }}"
                method="POST"
            >

                @csrf
                @method('PUT')

                <div class="mb-4">

                    <label>
                        Mensaje para el rescatista
                    </label>

                    <textarea
                        name="mensaje"
                        required
                        class="w-full border rounded p-2"
                        rows="6"
                    >{{ $solicitud->mensaje }}</textarea>

                </div>

                <button
                    type="submit"
                    style="
                        background:#2563eb;
                        color:white;
                        padding:12px 20px;
                        border:none;
                        border-radius:8px;
                        cursor:pointer;
                        font-weight:bold;
                    "
                >
                    Guardar Cambios
                </button>

            </form>

        </div>

    </div>

</x-app-layout>