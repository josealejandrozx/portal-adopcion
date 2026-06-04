<x-app-layout>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-8">

                <h1 class="text-3xl font-bold mb-4">
                    Bienvenido, {{ auth()->user()->nombre }}
                </h1>

                <p class="text-gray-600 mb-8">
                    Desde aquí podrás administrar todas tus publicaciones y solicitudes de adopción.
                </p>

                <div style="
                    display:flex;
                    gap:20px;
                    flex-wrap:wrap;
                ">

                    <a
                        href="{{ route('mascotas.create') }}"
                        style="
                            background-color:#2563eb;
                            color:white;
                            padding:15px 25px;
                            border-radius:8px;
                            text-decoration:none;
                            font-weight:bold;
                        "
                    >
                        Publicar nueva mascota
                    </a>

                    <a
                        href="{{ route('rescatista.publicaciones') }}"
                        style="
                            background-color:#16a34a;
                            color:white;
                            padding:15px 25px;
                            border-radius:8px;
                            text-decoration:none;
                            font-weight:bold;
                        "
                    >
                        Mis publicaciones
                    </a>

                    <a
                        href="{{ route('rescatista.solicitudes') }}"
                        style="
                            background-color:#ea580c;
                            color:white;
                            padding:15px 25px;
                            border-radius:8px;
                            text-decoration:none;
                            font-weight:bold;
                        "
                    >
                        Solicitudes recibidas
                    </a>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>