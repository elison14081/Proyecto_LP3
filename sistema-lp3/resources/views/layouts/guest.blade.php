<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Marketplace Artesanal') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased" style="background-color: var(--color-background);">
        <div class="py-10 px-4 flex flex-col items-center">
            <div class="mb-4 text-center">
                <a href="/" class="text-xl font-bold" style="color: var(--color-primary);">
                    Marketplace Artesanal
                </a>
            </div>

            <div class="w-full sm:max-w-md bg-white border border-gray-200 shadow-sm rounded-lg p-6">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
