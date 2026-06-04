<x-app-layout>

    <div class="max-w-4xl mx-auto p-6">

        <h1 class="text-3xl font-bold mb-6">
            Editar Mascota
        </h1>
        <a href="{{ route('rescatista.publicaciones') }}"
   style="
        display:inline-block;
        margin-bottom:20px;
        color:#2563eb;
        text-decoration:none;
        font-weight:bold;
   ">
    ← Volver a Mis Publicaciones
</a>

        <form
            method="POST"
            action="{{ route('mascotas.update', $mascota->id_mascota) }}"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label>Nombre</label>

                <input
                    type="text"
                    name="nombre"
                    value="{{ $mascota->nombre }}"
                    class="w-full border rounded p-2"
                    required>
            </div>

            <div class="mb-4">
                <label>Especie</label>

                <select
                    name="especie"
                    class="w-full border rounded p-2">

                    <option value="perro"
                        {{ $mascota->especie == 'perro' ? 'selected' : '' }}>
                        Perro
                    </option>

                    <option value="gato"
                        {{ $mascota->especie == 'gato' ? 'selected' : '' }}>
                        Gato
                    </option>

                </select>
            </div>

            <div class="mb-4">
                <label>Raza</label>

                <input
                    type="text"
                    name="raza"
                    value="{{ $mascota->raza }}"
                    class="w-full border rounded p-2"
                    required>
            </div>

            <div class="mb-4">
                <label>Sexo</label>

                <select
                    name="sexo"
                    class="w-full border rounded p-2">

                    <option value="macho"
                        {{ $mascota->sexo == 'macho' ? 'selected' : '' }}>
                        Macho
                    </option>

                    <option value="hembra"
                        {{ $mascota->sexo == 'hembra' ? 'selected' : '' }}>
                        Hembra
                    </option>

                </select>
            </div>

            <div class="mb-4">
                <label>Edad</label>

                <input
                    type="number"
                    name="edad"
                    value="{{ $mascota->edad }}"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label>Unidad de Edad</label>

                <select
                    name="unidad_edad"
                    class="w-full border rounded p-2">

                    <option value="meses"
                        {{ $mascota->unidad_edad == 'meses' ? 'selected' : '' }}>
                        Meses
                    </option>

                    <option value="anios"
                        {{ $mascota->unidad_edad == 'anios' ? 'selected' : '' }}>
                        Años
                    </option>

                </select>
            </div>

            <div class="mb-4">
                <label>Tamaño</label>

                <select
                    name="tamano"
                    class="w-full border rounded p-2">

                    <option value="pequeno"
                        {{ $mascota->tamano == 'pequeno' ? 'selected' : '' }}>
                        Pequeño
                    </option>

                    <option value="mediano"
                        {{ $mascota->tamano == 'mediano' ? 'selected' : '' }}>
                        Mediano
                    </option>

                    <option value="grande"
                        {{ $mascota->tamano == 'grande' ? 'selected' : '' }}>
                        Grande
                    </option>

                </select>
            </div>

            <div class="mb-4">
                <label>Descripción</label>

                <textarea
                    name="descripcion"
                    class="w-full border rounded p-2">{{ $mascota->descripcion }}</textarea>
            </div>

            <div class="mb-4">
                <label>Estado de Salud</label>

                <input
                    type="text"
                    name="estado_salud"
                    value="{{ $mascota->estado_salud }}"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label>Departamento</label>

                <input
                    type="text"
                    name="departamento"
                    value="{{ $mascota->ubicacion->departamento }}"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label>Ciudad</label>

                <input
                    type="text"
                    name="ciudad"
                    value="{{ $mascota->ubicacion->ciudad }}"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label>Barrio</label>

                <input
                    type="text"
                    name="barrio"
                    value="{{ $mascota->ubicacion->barrio }}"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label>Dirección</label>

                <input
                    type="text"
                    name="direccion"
                    value="{{ $mascota->ubicacion->direccion }}"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label>Agregar nuevas fotos</label>

                <input
                    type="file"
                    name="imagenes[]"
                    multiple>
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
                ">
                Guardar Cambios
            </button>

        </form>

    </div>

</x-app-layout>