<x-app-layout>

    <div class="max-w-7xl mx-auto p-6">

        <h1 class="text-3xl font-bold mb-6">
            Mascotas Disponibles para Adopción
        </h1>
        <a href="{{ route('adoptante.dashboard') }}"
   style="
       display:inline-block;
       margin-bottom:20px;
       color:#2563eb;
       text-decoration:none;
       font-weight:bold;
   ">
    ← Volver
</a>

        <form
            method="GET"
            action="{{ route('mascotas.index') }}"
            style="
                border:1px solid #ccc;
                padding:20px;
                margin-bottom:30px;
                border-radius:10px;
                background:white;
            "
        >

            <h2 style="margin-bottom:15px;">
                Buscar Mascotas
            </h2>

            <div style="margin-bottom:10px;">

                <label>Especie</label>

                <select
                    name="especie"
                    style="width:100%;padding:8px;"
                >

                    <option value="">
                        Todas
                    </option>

                    <option
                        value="perro"
                        {{ request('especie') == 'perro' ? 'selected' : '' }}
                    >
                        Perro
                    </option>

                    <option
                        value="gato"
                        {{ request('especie') == 'gato' ? 'selected' : '' }}
                    >
                        Gato
                    </option>

                </select>

            </div>

            <div style="margin-bottom:10px;">

                <label>Sexo</label>

                <select
                    name="sexo"
                    style="width:100%;padding:8px;"
                >

                    <option value="">
                        Todos
                    </option>

                    <option
                        value="macho"
                        {{ request('sexo') == 'macho' ? 'selected' : '' }}
                    >
                        Macho
                    </option>

                    <option
                        value="hembra"
                        {{ request('sexo') == 'hembra' ? 'selected' : '' }}
                    >
                        Hembra
                    </option>

                </select>

            </div>

            <div style="margin-bottom:10px;">

                <label>Tamaño</label>

                <select
                    name="tamano"
                    style="width:100%;padding:8px;"
                >

                    <option value="">
                        Todos
                    </option>

                    <option
                        value="pequeno"
                        {{ request('tamano') == 'pequeno' ? 'selected' : '' }}
                    >
                        Pequeño
                    </option>

                    <option
                        value="mediano"
                        {{ request('tamano') == 'mediano' ? 'selected' : '' }}
                    >
                        Mediano
                    </option>

                    <option
                        value="grande"
                        {{ request('tamano') == 'grande' ? 'selected' : '' }}
                    >
                        Grande
                    </option>

                </select>

            </div>

            <div style="margin-bottom:10px;">

                <label>Ciudad</label>

                <input
                    type="text"
                    name="ciudad"
                    value="{{ request('ciudad') }}"
                    style="
                        width:100%;
                        padding:8px;
                    "
                >

            </div>

            <button
                type="submit"
                style="
                    background:#2563eb;
                    color:white;
                    padding:10px 15px;
                    border:none;
                    border-radius:5px;
                    cursor:pointer;
                "
            >
                Buscar
            </button>

        </form>

        @if($mascotas->count() == 0)

            <p>
                No se encontraron mascotas con los filtros seleccionados.
            </p>

        @else

            @foreach($mascotas as $mascota)

                <div style="
                    border:1px solid #d1d5db;
                    padding:20px;
                    margin-bottom:20px;
                    border-radius:10px;
                    background-color:white;
                ">

                    <h2 style="
                        font-size:24px;
                        font-weight:bold;
                        margin-bottom:10px;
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
                            ">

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
                        <strong>Sexo:</strong>
                        {{ ucfirst($mascota->sexo) }}
                    </p>

                    <p>
                        <strong>Tamaño:</strong>
                        {{ ucfirst($mascota->tamano) }}
                    </p>

                    <p>
                        <strong>Edad:</strong>
                        {{ $mascota->edad }}
                        {{ $mascota->unidad_edad }}
                    </p>

                    <p>
                        <strong>Ubicación:</strong>
                        {{ $mascota->ubicacion->ciudad }}
                        -
                        {{ $mascota->ubicacion->barrio }}
                    </p>

                    <div style="margin-top:20px;">

                        <a
                            href="{{ route('mascotas.show', $mascota->id_mascota) }}"
                            style="
                                background-color:#2563eb;
                                color:white;
                                padding:10px 15px;
                                text-decoration:none;
                                border-radius:6px;
                                font-weight:bold;
                            "
                        >
                            Ver Detalles
                        </a>

                    </div>

                </div>

            @endforeach

        @endif

    </div>

</x-app-layout>