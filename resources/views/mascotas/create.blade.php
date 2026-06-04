<x-app-layout>

    <div class="max-w-4xl mx-auto p-6">

        <h1 class="text-3xl font-bold mb-6">
            Publicar Mascota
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

        <form method="POST"
              action="{{ route('mascotas.store') }}"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-4">
                <label>Nombre</label>

                <input
                    type="text"
                    name="nombre"
                    required
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label>Especie</label>

                <select
                    name="especie"
                    required
                    class="w-full border rounded p-2">

                    <option value="perro">Perro</option>
                    <option value="gato">Gato</option>

                </select>
            </div>

            <div class="mb-4">
                <label>Raza</label>

                <input
                    type="text"
                    name="raza"
                    required
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label>Sexo</label>

                <select
                    name="sexo"
                    required
                    class="w-full border rounded p-2">

                    <option value="macho">Macho</option>
                    <option value="hembra">Hembra</option>

                </select>
            </div>

            <div class="mb-4">
                <label>Edad</label>

                <input
                    type="number"
                    name="edad"
                    required
                    min="0"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label>Unidad de Edad</label>

                <select
                    name="unidad_edad"
                    required
                    class="w-full border rounded p-2">

                    <option value="meses">Meses</option>
                    <option value="anios">Años</option>

                </select>
            </div>

            <div class="mb-4">
                <label>Tamaño</label>

                <select
                    name="tamano"
                    required
                    class="w-full border rounded p-2">

                    <option value="pequeno">Pequeño</option>
                    <option value="mediano">Mediano</option>
                    <option value="grande">Grande</option>

                </select>
            </div>

            <div class="mb-4">
                <label>Descripción</label>

                <textarea
                    name="descripcion"
                    required
                    class="w-full border rounded p-2"></textarea>
            </div>

            <div class="mb-4">
                <label>Estado de Salud</label>

                <input
                    type="text"
                    name="estado_salud"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
    <label>Departamento</label>

    <input
        type="text"
        name="departamento"
        required
        class="w-full border rounded p-2">
</div>

<div class="mb-4">
    <label>Ciudad</label>

    <input
        type="text"
        name="ciudad"
        required
        class="w-full border rounded p-2">
</div>

<div class="mb-4">
    <label>Barrio</label>

    <input
        type="text"
        name="barrio"
        required
        class="w-full border rounded p-2">
</div>

<div class="mb-4">
    <label>Dirección </label>

    <input
        type="text"
        name="direccion"
        required
        class="w-full border rounded p-2">
</div>

            <div class="mb-4">
                <label>Fotos de la mascota</label>

                <input
                    type="file"
                    name="imagenes[]"
                    multiple
                    required>
            </div>

            <button
                type="submit"
                style="
                    background-color:#2563eb;
                    color:white;
                    padding:12px 20px;
                    border:none;
                    border-radius:8px;
                    cursor:pointer;
                    font-weight:bold;
                ">
                Publicar Mascota
            </button>

        </form>

    </div>

</x-app-layout>