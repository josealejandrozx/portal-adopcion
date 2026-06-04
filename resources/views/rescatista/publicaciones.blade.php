<x-app-layout>

    <div class="max-w-7xl mx-auto p-6">

        <h1 class="text-3xl font-bold mb-6">
            Mis Publicaciones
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

        @if($mascotas->count() == 0)

            <p>
                No has publicado mascotas todavía.
            </p>

        @else

            @foreach($mascotas as $mascota)

                <div style="
                    border:1px solid #d1d5db;
                    padding:20px;
                    margin-bottom:20px;
                    border-radius:10px;
                    background:white;
                ">

                    <h2 style="
                        font-size:24px;
                        font-weight:bold;
                        margin-bottom:15px;
                    ">
                        {{ $mascota->nombre }}
                    </h2>

                    @if($mascota->imagenes->count() > 0)

                        <img
                            src="{{ asset('storage/' . $mascota->imagenes->first()->ruta_imagen) }}"
                            width="250"
                            style="
                                border-radius:10px;
                                margin-bottom:15px;
                            "
                        >

                    @endif

                    <p>
                        <strong>Especie:</strong>
                        {{ ucfirst($mascota->especie) }}
                    </p>

                    <p>
                        <strong>Raza:</strong>
                        {{ $mascota->raza }}
                    </p>

                    <p>
                        <strong>Estado:</strong>
                        {{ ucfirst($mascota->estado_adopcion) }}
                    </p>

                    <p>
                        <strong>Ubicación:</strong>
                        {{ $mascota->ubicacion->ciudad }}
                        -
                        {{ $mascota->ubicacion->barrio }}
                    </p>

                    <div style="margin-top:20px;">

                        <a
                            href="{{ route('mascotas.edit', $mascota->id_mascota) }}"
                            style="
                                background:#2563eb;
                                color:white;
                                padding:10px 15px;
                                border-radius:5px;
                                text-decoration:none;
                            "
                        >
                            Editar
                        </a>

                        <form
                            action="{{ route('mascotas.destroy', $mascota->id_mascota) }}"
                            method="POST"
                            style="display:inline;"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                onclick="return confirm('¿Desea eliminar esta publicación?')"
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
                                Eliminar
                            </button>

                        </form>

                    </div>

                </div>

            @endforeach

        @endif

    </div>

</x-app-layout>