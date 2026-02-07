<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Asia Plastik - APP Teknik</title>
        <link rel="icon" type="image/png" href="{{ asset('logo ap.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

    </head>

    <body class="font-sans antialiased">
        <div class="min-h-screen bg-slate-50">
            {{-- ✅ Navbar global --}}
            <x-navbar />

            {{-- ✅ Optional page heading (kalau kamu mau per halaman ada header kecil) --}}
            @isset($header)
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                    {{ $header }}
                </div>
            @endisset

            <!-- Page Content -->
            <main class="pt-6">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
