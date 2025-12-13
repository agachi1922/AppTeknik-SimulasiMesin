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
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">
                Password
            </label>
            <input type="password" name="password"
                   required
                   placeholder="••••••••"
                   class="w-full rounded-xl border border-slate-300 px-4 py-3
                          focus:outline-none focus:ring-2 focus:ring-blue-900">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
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
