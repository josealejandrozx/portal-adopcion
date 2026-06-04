<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>AdoptaYa</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="font-sans antialiased min-h-screen bg-gradient-to-br from-blue-600 via-sky-500 to-cyan-400"
>

    <div class="min-h-screen flex items-center justify-center px-4">

        <div class="w-full max-w-md">

            <div class="text-center mb-6">

                <div class="text-6xl mb-2">
                    🐾
                </div>

                <h1 class="text-4xl font-bold text-white">
                    AdoptaYa
                </h1>

                <p class="text-white/90 mt-2">
                    Encuentra un hogar para cada mascota
                </p>

            </div>

            <div
                class="bg-white rounded-2xl shadow-2xl p-8 border border-gray-100"
            >

                {{ $slot }}

            </div>

            <div class="text-center mt-6 text-white text-sm">

                Portal de Adopción de Mascotas

            </div>

        </div>

    </div>

</body>
</html>
