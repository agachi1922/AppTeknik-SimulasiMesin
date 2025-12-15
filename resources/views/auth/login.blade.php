<x-guest-layout>

    {{-- Session Status --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        {{-- Email --}}
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">
                Email
            </label>
            <input type="email" name="email"
                   value="{{ old('email') }}"
                   required autofocus
                   placeholder="email@asiaplastik.com"
                   class="w-full rounded-xl border border-slate-300 px-4 py-3
                          focus:outline-none focus:ring-2 focus:ring-blue-900">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        {{-- Password --}}
        <div x-data="{ show:false }">
            <x-input-label for="password" :value="__('Password')" />

            <div class="relative mt-1.5">
                <input
                    id="password"
                    name="password"
                    :type="show ? 'text' : 'password'"
                    required
                    placeholder="••••••••"
                    autocomplete="current-password"
                    class="block w-full rounded-2xl border border-slate-200 px-4 py-2.5 pr-11
                           focus:outline-none focus:ring-2 focus:ring-blue-200"
                />

                <button type="button"
                    @click="show = !show"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-blue-900 transition"
                    aria-label="Toggle password visibility"
                >
                    {{-- eye --}}
                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M2.458 12C3.732 7.943 7.523 5 12 5
                                 c4.478 0 8.268 2.943 9.542 7
                                 -1.274 4.057-5.064 7-9.542 7
                                 -4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>

                    {{-- eye off --}}
                    <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 3l18 18"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M10.477 10.477A3 3 0 0012 15a3 3 0 002.523-4.523"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6.228 6.228A10.05 10.05 0 0112 5
                                 c4.478 0 8.268 2.943 9.542 7
                                 a9.956 9.956 0 01-4.293 5.818"/>
                    </svg>
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Remember --}}
        <div class="flex items-center justify-between text-sm">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="remember"
                       class="rounded border-slate-300 text-blue-900 focus:ring-blue-900">
                <span class="text-slate-600">Ingat saya</span>
            </label>

            {{-- Kalau tidak mau reset password, boleh hapus --}}
            @if (Route::has('password.request'))
                <a class="text-blue-900 hover:underline"
                   href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
        </div>

        {{-- Button --}}
        <button type="submit"
                class="w-full rounded-xl bg-blue-900 text-white py-3
                       font-semibold hover:bg-blue-800 transition">
            Masuk
        </button>
    </form>

</x-guest-layout>
