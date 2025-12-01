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
    <body class="font-sans antialiased batik-background min-h-screen">
        <div class="min-h-screen">
            <x-glass-navbar />

            <!-- Page Content -->
            <main class="py-8">
                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="py-6 mt-12">
                <div class="max-w-7xl mx-auto text-center">
                    <p class="text-batik-blue/70">&copy; {{ date('Y') }} AnalytikBatik. Hak Cipta Dilindungi.</p>
                </div>
            </footer>
        </div>
    </body>
</html>