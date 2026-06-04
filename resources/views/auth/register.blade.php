<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Nombre -->
        <div>
            <x-input-label for="nombre" value="Nombre" />

            <x-text-input
                id="nombre"
                class="block mt-1 w-full"
                type="text"
                name="nombre"
                :value="old('nombre')"
                required
                autofocus
            />

            <x-input-error
                :messages="$errors->get('nombre')"
                class="mt-2"
            />
        </div>

        <!-- Apellido -->
        <div class="mt-4">
            <x-input-label for="apellido" value="Apellido" />

            <x-text-input
                id="apellido"
                class="block mt-1 w-full"
                type="text"
                name="apellido"
                :value="old('apellido')"
                required
            />

            <x-input-error
                :messages="$errors->get('apellido')"
                class="mt-2"
            />
        </div>

        <!-- Correo -->
        <div class="mt-4">
            <x-input-label for="correo" value="Correo" />

            <x-text-input
                id="correo"
                class="block mt-1 w-full"
                type="email"
                name="correo"
                :value="old('correo')"
                required
            />

            <x-input-error
                :messages="$errors->get('correo')"
                class="mt-2"
            />
        </div>
        <!-- Teléfono -->
<div class="mt-4">
    <x-input-label
        for="telefono"
        value="Teléfono"
    />

    <x-text-input
        id="telefono"
        class="block mt-1 w-full"
        type="text"
        name="telefono"
        :value="old('telefono')"
        required
    />

    <x-input-error
        :messages="$errors->get('telefono')"
        class="mt-2"
    />
</div>
<!-- Dirección -->
<div class="mt-4">
    <x-input-label
        for="direccion"
        value="Dirección o ubicación"
    />

    <x-text-input
        id="direccion"
        class="block mt-1 w-full"
        type="text"
        name="direccion"
        :value="old('direccion')"
        required
    />

    <x-input-error
        :messages="$errors->get('direccion')"
        class="mt-2"
    />
</div>

        <!-- Rol -->
        <div class="mt-4">
            <x-input-label for="rol" value="Tipo de cuenta" />

            <select
                id="rol"
                name="rol"
                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm"
                onchange="mostrarCamposRescatista()"
                required
            >
                <option value="">Seleccione una opción</option>

                <option
                    value="adoptante"
                    {{ old('rol') == 'adoptante' ? 'selected' : '' }}
                >
                    Adoptante
                </option>

                <option
                    value="rescatista"
                    {{ old('rol') == 'rescatista' ? 'selected' : '' }}
                >
                    Rescatista
                </option>
            </select>

            <x-input-error
                :messages="$errors->get('rol')"
                class="mt-2"
            />
        </div>

        <!-- Campos Rescatista -->
        <div
            id="camposRescatista"
            class="mt-4 hidden"
        >

            <!-- Tipo de rescatista -->
            <div>
                <x-input-label
                    for="tipo_rescatista"
                    value="Tipo de rescatista"
                />

                <select
                    id="tipo_rescatista"
                    name="tipo_rescatista"
                    class="block mt-1 w-full border-gray-300 rounded-md shadow-sm"
                >
                    <option value="">
                        Seleccione una opción
                    </option>

                    <option value="independiente">
                        Independiente
                    </option>

                    <option value="hogar_transito">
                        Hogar de tránsito
                    </option>

                    <option value="refugio">
                        Refugio
                    </option>

                    <option value="fundacion">
                        Fundación
                    </option>
                </select>

                <x-input-error
                    :messages="$errors->get('tipo_rescatista')"
                    class="mt-2"
                />
            </div>

            <!-- Descripción -->
            <div class="mt-4">
                <x-input-label
                    for="descripcion"
                    value="Descripción"
                />

                <textarea
                    id="descripcion"
                    name="descripcion"
                    class="block mt-1 w-full border-gray-300 rounded-md shadow-sm"
                    rows="3"
                >{{ old('descripcion') }}</textarea>

                <x-input-error
                    :messages="$errors->get('descripcion')"
                    class="mt-2"
                />
            </div>

            <!-- Ciudad -->
            <div class="mt-4">
                <x-input-label
                    for="ciudad"
                    value="Ciudad"
                />

                <x-text-input
                    id="ciudad"
                    class="block mt-1 w-full"
                    type="text"
                    name="ciudad"
                    :value="old('ciudad')"
                />

                <x-input-error
                    :messages="$errors->get('ciudad')"
                    class="mt-2"
                />
            </div>
        </div>

        <!-- Contraseña -->
        <div class="mt-4">
            <x-input-label
                for="password"
                value="Contraseña"
            />

            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
            />

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />
        </div>

        <!-- Confirmar contraseña -->
        <div class="mt-4">
            <x-input-label
                for="password_confirmation"
                value="Confirmar contraseña"
            />

            <x-text-input
                id="password_confirmation"
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation"
                required
            />

            <x-input-error
                :messages="$errors->get('password_confirmation')"
                class="mt-2"
            />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a
                class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md"
                href="{{ route('login') }}"
            >
                ¿Ya tienes cuenta?
            </a>

            <x-primary-button class="ms-4">
                Registrarse
            </x-primary-button>
        </div>
    </form>

    <script>
        function mostrarCamposRescatista() {
            const rol =
                document.getElementById('rol').value;

            const campos =
                document.getElementById('camposRescatista');

            if (rol === 'rescatista') {
                campos.classList.remove('hidden');
            } else {
                campos.classList.add('hidden');
            }
        }

        window.onload = mostrarCamposRescatista;
    </script>
</x-guest-layout>