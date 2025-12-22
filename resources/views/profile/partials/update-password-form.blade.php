<form method="post" action="{{ route('password.update') }}" class="space-y-3">
    @csrf
    @method('put')

    {{-- Password Lama --}}
    <div x-data="{ show:false }">
        <label class="text-sm font-semibold text-slate-700">
            Password Lama
        </label>

        <div class="relative mt-1.5">
            <input
                :type="show ? 'text' : 'password'"
                name="current_password"
                autocomplete="current-password"
                class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 pr-11
                       focus:outline-none focus:ring-2 focus:ring-blue-200"
                required
            />

            <button type="button"
                @click="show = !show"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-blue-900 transition"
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10.477 10.477A3 3 0 0012 15a3 3 0 002.523-4.523"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6.228 6.228A10.05 10.05 0 0112 5
                              c4.478 0 8.268 2.943 9.542 7
                              a9.956 9.956 0 01-4.293 5.818"/>
                </svg>

            </button>
        </div>
    </div>

    {{-- Password Baru --}}
    <div x-data="{ show:false }">
        <label class="text-sm font-semibold text-slate-700">
            Password Baru
        </label>

        <div class="relative mt-1.5">
            <input
                :type="show ? 'text' : 'password'"
                name="password"
                autocomplete="new-password"
                class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 pr-11
                       focus:outline-none focus:ring-2 focus:ring-blue-200"
                required
            />

            <button type="button"
                @click="show = !show"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-blue-900 transition">
                {{-- pakai icon yang sama --}}
                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M2.458 12C3.732 7.943 7.523 5 12 5
                             c4.478 0 8.268 2.943 9.542 7
                             -1.274 4.057-5.064 7-9.542 7
                             -4.477 0-8.268-2.943-9.542-7z"/>
                </svg>

                <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10.477 10.477A3 3 0 0012 15a3 3 0 002.523-4.523"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6.228 6.228A10.05 10.05 0 0112 5
                              c4.478 0 8.268 2.943 9.542 7
                              a9.956 9.956 0 01-4.293 5.818"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Konfirmasi --}}
    <div x-data="{ show:false }">
        <label class="text-sm font-semibold text-slate-700">
            Konfirmasi Password
        </label>

        <div class="relative mt-1.5">
            <input
                :type="show ? 'text' : 'password'"
                name="password_confirmation"
                autocomplete="new-password"
                class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 pr-11
                       focus:outline-none focus:ring-2 focus:ring-blue-200"
                required
            />

            <button type="button"
                @click="show = !show"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-blue-900 transition">
                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M2.458 12C3.732 7.943 7.523 5 12 5
                             c4.478 0 8.268 2.943 9.542 7
                             -1.274 4.057-5.064 7-9.542 7
                             -4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10.477 10.477A3 3 0 0012 15a3 3 0 002.523-4.523"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6.228 6.228A10.05 10.05 0 0112 5
                              c4.478 0 8.268 2.943 9.542 7
                              a9.956 9.956 0 01-4.293 5.818"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="pt-3">
        <button
            class="rounded-2xl bg-blue-900 text-white px-6 py-2.5 text-sm font-semibold hover:bg-blue-800">
            Update Password
        </button>
    </div>
</form>
