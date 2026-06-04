<x-app-layout>

    <div class="max-w-4xl mx-auto p-6">

        <h1 class="text-3xl font-bold mb-6">
            Perfil del Adoptante
        </h1>
        <a href="{{ url()->previous() }}"
   style="
       display:inline-block;
       margin-bottom:20px;
       color:#2563eb;
       text-decoration:none;
       font-weight:bold;
   ">
    ← Volver
</a>

        <div style="
            border:1px solid #ccc;
            padding:20px;
            border-radius:10px;
        ">

            <p>
                <strong>Nombre:</strong>
                {{ $adoptante->nombre }}
                {{ $adoptante->apellido }}
            </p>

            <p>
                <strong>Correo:</strong>
                {{ $adoptante->correo }}
            </p>

            <p>
                <strong>Teléfono:</strong>
                {{ $adoptante->telefono }}
            </p>

            <p>
                <strong>Dirección:</strong>
                {{ $adoptante->direccion }}
            </p>

            <p>
                <strong>Rol:</strong>
                {{ ucfirst($adoptante->rol) }}
            </p>

        </div>

        <div style="margin-top:20px;">

            <a
                href="{{ url()->previous() }}"
                style="
                    background:#2563eb;
                    color:white;
                    padding:10px 15px;
                    text-decoration:none;
                    border-radius:5px;
                "
            >
                Volver
            </a>

        </div>

    </div>

</x-app-layout>