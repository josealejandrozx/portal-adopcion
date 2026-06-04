<x-app-layout>

    <div class="max-w-5xl mx-auto p-6">

        <h1 class="text-3xl font-bold mb-4">
            Bienvenido {{ auth()->user()->nombre }}
        </h1>

        <p class="mb-6">
            Desde aquí podrás buscar mascotas disponibles para adopción y realizar solicitudes.
        </p>

        <a href="{{ route('mascotas.index') }}"
           style="
                background-color:#2563eb;
                color:white;
                padding:12px 20px;
                text-decoration:none;
                border-radius:8px;
                font-weight:bold;
                display:inline-block;
           ">
            Ver Mascotas Disponibles
        </a>

        <a href="{{ route('adoptante.solicitudes') }}"
   style="
       background:#16a34a;
       color:white;
       padding:12px 20px;
       border-radius:8px;
       text-decoration:none;
       margin-left:10px;
   ">
    Mis Solicitudes
</a>

    </div>

</x-app-layout>