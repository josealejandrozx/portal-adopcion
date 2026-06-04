<x-app-layout>

    <div class="max-w-5xl mx-auto p-6">

        <h1 class="text-3xl font-bold mb-6">
            {{ $mascota->nombre }}
        </h1>
       <a href="{{ route('mascotas.index') }}"
   style="
        display:inline-block;
        margin-bottom:20px;
        color:#2563eb;
        text-decoration:none;
        font-weight:bold;
   ">
    ← Volver al Listado
</a>

        <div class="mb-6">

            @foreach($mascota->imagenes as $imagen)

                <img
                    src="{{ asset('storage/' . $imagen->ruta_imagen) }}"
                    width="300"
                    style="
                        display:inline-block;
                        margin:10px;
                        border-radius:10px;
                    ">

            @endforeach

        </div>

        <div class="bg-white shadow rounded p-6">

            <p>
                <strong>Especie:</strong>
                {{ ucfirst($mascota->especie) }}
            </p>

            <p>
                <strong>Raza:</strong>
                {{ $mascota->raza }}
            </p>

            <p>
                <strong>Sexo:</strong>
                {{ ucfirst($mascota->sexo) }}
            </p>

            <p>
                <strong>Edad:</strong>
                {{ $mascota->edad }}
                {{ $mascota->unidad_edad }}
            </p>

            <p>
                <strong>Tamaño:</strong>
                {{ ucfirst($mascota->tamano) }}
            </p>

            <p>
                <strong>Estado de Salud:</strong>
                {{ $mascota->estado_salud }}
            </p>

            <p>
                <strong>Descripción:</strong>
                {{ $mascota->descripcion }}
            </p>

            <hr style="margin:20px 0;">

            <p>
                <strong>Departamento:</strong>
                {{ $mascota->ubicacion->departamento }}
            </p>

            <p>
                <strong>Ciudad:</strong>
                {{ $mascota->ubicacion->ciudad }}
            </p>

            <p>
                <strong>Barrio:</strong>
                {{ $mascota->ubicacion->barrio }}
            </p>

            <p>
                <strong>Dirección:</strong>
                {{ $mascota->ubicacion->direccion }}
            </p>

            <hr style="margin:20px 0;">

            <p>
                <strong>Publicado por:</strong>
                {{ $mascota->usuario->nombre }}
                {{ $mascota->usuario->apellido }}
            </p>

        </div>
        <hr style="margin:30px 0;">

@if(auth()->user()->rol === 'adoptante')

    <h2 style="
        font-size:24px;
        font-weight:bold;
        margin-bottom:15px;
    ">
        Solicitar Adopción
    </h2>

    @if(session('success'))

        <div style="
            background:#dcfce7;
            padding:10px;
            margin-bottom:15px;
            border-radius:5px;
        ">
            {{ session('success') }}
        </div>

    @endif

    <form
        method="POST"
        action="{{ route('mascotas.solicitar', $mascota->id_mascota) }}"
    >

        @csrf

        <div style="margin-bottom:15px;">

            <label>
                Cuéntale al rescatista por qué deseas adoptar esta mascota:
            </label>

            <textarea
                name="mensaje"
                rows="5"
                required
                style="
                    width:100%;
                    border:1px solid #ccc;
                    padding:10px;
                    margin-top:10px;
                "
            ></textarea>

        </div>

        <button
            type="submit"
            style="
                background:#16a34a;
                color:white;
                padding:12px 20px;
                border:none;
                border-radius:5px;
                cursor:pointer;
            "
        >
            Enviar Solicitud
        </button>

    </form>

@endif

    </div>
    

</x-app-layout>