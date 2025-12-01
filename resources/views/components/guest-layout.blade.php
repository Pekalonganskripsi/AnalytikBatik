@props(['title' => config('app.name')])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased batik-background min-h-screen">
        <div class="min-h-screen flex flex-col relative overflow-hidden">
            <!-- Background pattern with batik motifs -->
            <div class="absolute inset-0 z-0"></div>

            <div class="relative z-10 flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
                <div class="absolute top-6 left-6">
                    <a href="/" class="text-xl font-bold text-batik-blue">
                        AnalytikBatik
                    </a>
                </div>

                <div class="w-full sm:max-w-md mt-16 px-6 py-8 glass-container rounded-2xl">
                    <div class="text-center mb-6">
                        <div class="mx-auto bg-gradient-to-r from-[#1C4E80] to-[#8B5E3C] w-16 h-1 rounded-full mb-4"></div>
                    </div>
                    {{ $slot }}
                </div>

                <footer class="mt-8 text-center text-sm text-batik-blue/70">
                    <p>&copy; {{ date('Y') }} AnalytikBatik. Hak Cipta Dilindungi.</p>
                </footer>
            </div>
        </div>
    </body>
</html>