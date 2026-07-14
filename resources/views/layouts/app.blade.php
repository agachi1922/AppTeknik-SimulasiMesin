<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>
        @yield('title', 'Asia Plastik - APP Teknik')
    </title>

    <link rel="icon"
          type="image/png"
          href="{{ asset('logo ap.png') }}">

    <link rel="preconnect"
          href="https://fonts.bunny.net">

    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap"
          rel="stylesheet">

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>


<body class="font-sans antialiased bg-slate-50">

    {{-- NAVBAR --}}
    <x-navbar />


    {{-- HEADER UNTUK @SECTION --}}
    @hasSection('header')

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">

            @yield('header')

        </div>

    @endif


    {{-- HEADER UNTUK COMPONENT LAYOUT --}}
    @isset($header)

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">

            {{ $header }}

        </div>

    @endisset


    {{-- MAIN CONTENT --}}
    <main class="pt-6">

        {{-- HALAMAN MENGGUNAKAN @extends --}}
        @hasSection('content')

            @yield('content')

        {{-- HALAMAN MENGGUNAKAN <x-app-layout> --}}
        @elseif(isset($slot))

            {{ $slot }}

        @endif

    </main>


    @stack('scripts')

</body>

</html>