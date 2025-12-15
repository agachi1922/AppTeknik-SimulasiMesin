<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center px-4 py-10 bg-slate-50">

        <div class="w-full max-w-5xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 overflow-hidden
                        rounded-3xl bg-white shadow-xl ring-1 ring-slate-200">

                {{-- LEFT : FORM --}}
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
                        <h1 class="text-3xl font-bold text-slate-900">Reset Password</h1>
                        <p class="mt-2 text-sm text-slate-500">
                            Masukkan email terdaftar untuk menerima link reset password.
                        </p>
                    </div>

                    {{-- Session Status --}}
                    <x-auth-session-status class="mt-4" :status="session('status')" />

                    {{-- Error --}}
                    @if ($errors->any())
                        <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                            @foreach ($errors->all() as $e)
                                <div>• {{ $e }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
                        @csrf

                        {{-- Email --}}
                        <div>
                            <label class="text-sm font-semibold text-slate-700">Email</label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                placeholder="email@asiaplastik.com"
                                class="mt-1.5 w-full rounded-xl border border-slate-200
                                       bg-slate-100 px-4 py-3
                                       focus:bg-white focus:ring-2 focus:ring-blue-900/20">
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center justify-between pt-2">
                            <a href="{{ route('login') }}"
                               class="text-sm font-semibold text-blue-900 hover:underline">
                                Kembali ke Login
                            </a>

                            <button
                                class="rounded-xl bg-blue-900 text-white px-5 py-3
                                       text-sm font-semibold hover:bg-blue-800 transition">
                                Kirim Link Reset
                            </button>
                        </div>

                        <p class="pt-4 text-xs text-slate-400">
                            © {{ date('Y') }} Asia Plastik — APP Teknik
                        </p>
                    </form>
                </div>

                {{-- RIGHT : INFO PANEL --}}
                <div class="relative overflow-hidden
                            bg-gradient-to-r from-blue-950 to-blue-800 text-white">

                    <div class="h-full flex flex-col items-center justify-center
                                px-10 text-center">

                        <h2 class="text-4xl font-bold">Need Help?</h2>
                        <p class="mt-4 text-blue-100 max-w-sm">
                            Link reset password akan dikirim ke email Anda.
                            Pastikan email terdaftar dan periksa folder inbox atau spam.
                        </p>

                        {{-- Engineering Illustration --}}
                        <svg class="mt-10 w-48 opacity-90" viewBox="0 0 200 200" fill="none">
                            <rect x="30" y="90" width="140" height="60" rx="12" fill="#ffffff22"/>
                            <rect x="50" y="60" width="100" height="40" rx="10" fill="#ffffff33"/>
                            <circle cx="70" cy="140" r="8" fill="#fff"/>
                            <circle cx="130" cy="140" r="8" fill="#fff"/>
                            <path d="M100 40 L120 60 L80 60 Z" fill="#ffffff55"/>
                        </svg>

                        <p class="mt-8 text-xs text-blue-200/80">
                            Engineering • Security • Account Access
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-guest-layout>
