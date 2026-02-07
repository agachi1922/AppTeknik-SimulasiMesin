<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center px-4 py-10 bg-slate-50">

        <div class="w-full max-w-5xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 overflow-hidden
                        rounded-3xl bg-white shadow-xl ring-1 ring-slate-200">

                {{-- LEFT : REGISTER FORM --}}
                <div class="p-8 sm:p-10 lg:p-12">
                    {{-- Brand --}}
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-blue-950 grid place-items-center">
                            <img src="{{ asset('logo ap.png') }}"
                                 class="h-7 object-contain"
                                 onerror="this.style.display='none'">
                        </div>
                        <div>
                            <div class="font-bold text-slate-900">Asia Plastik</div>
                            <div class="text-xs font-semibold text-slate-500">APP Teknik</div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <h1 class="text-3xl font-bold text-slate-900">Create Account</h1>
                        <p class="text-sm text-slate-500 mt-1">
                            Daftarkan akun untuk akses sistem APP Teknik
                        </p>
                    </div>

                    {{-- Errors --}}
                    @if ($errors->any())
                        <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                            @foreach ($errors->all() as $e)
                                <div>• {{ $e }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
                        @csrf

                        {{-- Name --}}
                        <div>
                            <label class="text-sm font-semibold text-slate-700">Nama</label>
                            <input
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="Nama lengkap"
                                class="mt-1.5 w-full rounded-xl border border-slate-200
                                       bg-slate-100 px-4 py-3
                                       focus:bg-white focus:ring-2 focus:ring-blue-900/20">
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="text-sm font-semibold text-slate-700">Email</label>
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username"
                                placeholder="email@asiaplastik.com"
                                class="mt-1.5 w-full rounded-xl border border-slate-200
                                       bg-slate-100 px-4 py-3
                                       focus:bg-white focus:ring-2 focus:ring-blue-900/20">
                        </div>

                        {{-- Password --}}
                        <div x-data="{ show:false }">
                            <label class="text-sm font-semibold text-slate-700">Password</label>
                            <div class="relative mt-1.5">
                                <input
                                    :type="show ? 'text' : 'password'"
                                    name="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="••••••••"
                                    class="w-full rounded-xl border border-slate-200
                                           bg-slate-100 px-4 py-3 pr-11
                                           focus:bg-white focus:ring-2 focus:ring-blue-900/20">

                                <button type="button"
                                        @click="show = !show"
                                        class="absolute right-3 top-1/2 -translate-y-1/2
                                               text-slate-400 hover:text-blue-900 transition">

                                    <!-- eye -->
                                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                         stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M2.458 12C3.732 7.943 7.523 5 12 5
                                                 c4.478 0 8.268 2.943 9.542 7
                                                 -1.274 4.057-5.064 7-9.542 7
                                                 -4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>

                                    <!-- eye-off -->
                                    <svg x-show="show" xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                         stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M13.875 18.825A10.05 10.05 0 0112 19
                                                 c-4.478 0-8.268-2.943-9.543-7
                                                 a9.956 9.956 0 012.338-3.568"/>
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M6.223 6.223A9.956 9.956 0 0112 5
                                                 c4.478 0 8.268 2.943 9.543 7
                                                 a9.97 9.97 0 01-4.132 5.411"/>
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M3 3l18 18"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Confirm Password --}}
                        <div x-data="{ show2:false }">
                            <label class="text-sm font-semibold text-slate-700">Konfirmasi Password</label>
                            <div class="relative mt-1.5">
                                <input
                                    :type="show2 ? 'text' : 'password'"
                                    name="password_confirmation"
                                    required
                                    autocomplete="new-password"
                                    placeholder="••••••••"
                                    class="w-full rounded-xl border border-slate-200
                                           bg-slate-100 px-4 py-3 pr-11
                                           focus:bg-white focus:ring-2 focus:ring-blue-900/20">

                                <button type="button"
                                        @click="show2 = !show2"
                                        class="absolute right-3 top-1/2 -translate-y-1/2
                                               text-slate-400 hover:text-blue-900 transition">

                                    <svg x-show="!show2" xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                         stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M2.458 12C3.732 7.943 7.523 5 12 5
                                                 c4.478 0 8.268 2.943 9.542 7
                                                 -1.274 4.057-5.064 7-9.542 7
                                                 -4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>

                                    <svg x-show="show2" xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                         stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M3 3l18 18"/>
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M10.58 10.58a3 3 0 104.24 4.24"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center justify-between pt-2">
                            <a href="{{ route('login') }}"
                               class="text-sm font-semibold text-blue-900 hover:underline">
                                Sudah punya akun? Login
                            </a>

                            <button
                                class="rounded-xl bg-blue-900 text-white px-5 py-3
                                       text-sm font-semibold hover:bg-blue-800 transition">
                                Daftar
                            </button>
                        </div>

                        <p class="pt-4 text-xs text-slate-400">
                            © {{ date('Y') }} Asia Plastik — APP Teknik
                        </p>
                    </form>
                </div>

                {{-- RIGHT : WELCOME PANEL --}}
                <div class="relative overflow-hidden
                            bg-gradient-to-r from-blue-950 to-blue-800 text-white">

                    <div class="h-full flex flex-col items-center justify-center
                                px-10 text-center">

                        <h2 class="text-4xl font-bold">Welcome, Engineer!</h2>
                        <p class="mt-4 text-blue-100 max-w-sm">
                            Buat akun untuk mulai mencatat data produksi,
                            master mesin, dan issue maintenance secara rapi
                            dalam satu sistem.
                        </p>

                        {{-- Engineering Illustration (SVG) --}}
                        <svg class="mt-10 w-48 opacity-90" viewBox="0 0 200 200" fill="none">
                            <rect x="30" y="90" width="140" height="60" rx="12" fill="#ffffff22"/>
                            <rect x="50" y="60" width="100" height="40" rx="10" fill="#ffffff33"/>
                            <circle cx="70" cy="140" r="8" fill="#fff"/>
                            <circle cx="130" cy="140" r="8" fill="#fff"/>
                            <path d="M100 40 L120 60 L80 60 Z" fill="#ffffff55"/>
                        </svg>

                        <p class="mt-8 text-xs text-blue-200/80">
                            Engineering • Production • Issue Tracking
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-guest-layout>
