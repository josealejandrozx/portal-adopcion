<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <h1 class="text-3xl font-bold mb-6">
                Panel del Administrador ⚙️
            </h1>

            <p class="mb-6 text-gray-600">
                Bienvenido {{ auth()->user()->nombre }},
                administra usuarios, publicaciones y el funcionamiento del sistema.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white shadow rounded-lg p-6">
                    <h2 class="text-xl font-semibold mb-2">
                        Gestionar usuarios
                    </h2>

                    <p class="text-gray-600">
                        Visualiza y administra adoptantes y rescatistas.
                    </p>
                </div>

                <div class="bg-white shadow rounded-lg p-6">
                    <h2 class="text-xl font-semibold mb-2">
                        Gestionar publicaciones
                    </h2>

                    <p class="text-gray-600">
                        Elimina publicaciones inapropiadas o reportadas.
                    </p>
                </div>

                <div class="bg-white shadow rounded-lg p-6">
                    <h2 class="text-xl font-semibold mb-2">
                        Supervisión del sistema
                    </h2>

                    <p class="text-gray-600">
                        Controla el funcionamiento general del portal.
                    </p>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>