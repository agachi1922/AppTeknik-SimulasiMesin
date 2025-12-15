
<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10">

        {{-- Header --}}
        <div class="mt-2 rounded-3xl bg-gradient-to-r from-blue-950 to-blue-800 text-white p-6 sm:p-8">
            <h1 class="text-2xl sm:text-3xl font-bold">Profile</h1>
            <p class="text-blue-100 mt-1">
                Kelola informasi akun & keamanan
            </p>
        </div>

        {{-- Content --}}
        <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- LEFT: Profile Info --}}
            <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                @if (session('status') === 'profile-updated')
                    <div
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 3000)"
                        class="mb-4 rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3 text-blue-900 text-sm flex items-center gap-3"
                    >
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5 13l4 4L19 7"/>
                        </svg>

                        <span class="font-semibold">
                            Profil berhasil diperbarui.
                        </span>
                    </div>
                @endif
                <h2 class="text-lg font-bold text-slate-900 mb-4">
                    Informasi Akun
                </h2>

                @include('profile.partials.update-profile-information-form')
            </div>

            {{-- RIGHT: Password + Delete --}}
            <div class="space-y-6">

                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                    @if (session('status') === 'password-updated')
                        <div
                            x-data="{ show: true }"
                            x-show="show"
                            x-transition
                            x-init="setTimeout(() => show = false, 3000)"
                            class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900 text-sm flex items-center gap-3"
                        >
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>

                            <span class="font-semibold">Password berhasil diperbarui.</span>
                        </div>
                    @endif
                    @if ($errors->updatePassword->any())
                        <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-red-700 text-sm">
                            <div class="font-semibold mb-1">Gagal update password:</div>
                            <ul class="list-disc ml-5 space-y-1">
                                @foreach ($errors->updatePassword->all() as $e)
                                    <li>{{ $e }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <h2 class="text-lg font-bold text-slate-900 mb-4">
                        Update Password
                    </h2>

                    @include('profile.partials.update-password-form')
                </div>

                <div class="bg-red-50 rounded-3xl border border-red-200 p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-red-700 mb-2">
                        Hapus Akun
                    </h2>
                    <p class="text-sm text-red-600 mb-4">
                        Aksi ini permanen dan tidak dapat dibatalkan.
                    </p>

                    @include('profile.partials.delete-user-form')
                </div>

            </div>
        </div>

    </div>
</x-app-layout>
