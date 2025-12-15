<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Asia Plastik - APP Teknik</title>
    <link rel="icon" type="image/png" href="{{ asset('logo ap.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans antialiased">
    <div class="min-h-screen flex items-center justify-center px-4
                bg-gradient-to-br from-blue-900 via-blue-800 to-slate-900 relative overflow-hidden">

        {{-- Decorative background --}}
        <div class="absolute inset-0 opacity-10">
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-white rounded-full blur-3xl"></div>
            <div class="absolute top-1/3 -right-24 w-96 h-96 bg-white rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 w-96 h-96 bg-white rounded-full blur-3xl"></div>
        </div>

        {{-- Card --}}
        <div class="relative w-full max-w-md">
            <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 p-8">
                {{-- Logo --}}
                <div class="text-center mb-6">
                    <div class="flex justify-center mb-3">
                        <img src="{{ asset('logo asia.png') }}" class="h-14 w-auto">
                    </div>
                    <h1 class="text-xl font-bold text-slate-900">Asia Plastik</h1>
                    <p class="text-sm text-slate-500">APP Teknik</p>
                </div>

                {{ $slot }}
            </div>

            <p class="text-center text-xs text-blue-100 mt-6">
                © {{ date('Y') }} Asia Plastik — APP Teknik
            </p>
        </div>
    </div>
</body>

</html>
