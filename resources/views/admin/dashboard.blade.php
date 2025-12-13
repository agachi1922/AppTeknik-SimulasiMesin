<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10">

        {{-- Top Section --}}
        <div class="mt-2 rounded-3xl bg-gradient-to-r from-blue-950 to-blue-800 text-white p-6 sm:p-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold">Admin Dashboard</h1>
                    <p class="text-blue-100 mt-1">APP Teknik — Admin Panel</p>
                </div>

                {{-- Search ke Database --}}
                <form method="GET" action="{{ route('data.index') }}" class="w-full lg:w-[460px]">
                    <div class="relative">
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Search (mesin / produk / bahan / keterangan)…"
                            class="w-full rounded-2xl border border-white/20 bg-white/10 text-white placeholder:text-blue-100
                                   focus:outline-none focus:ring-2 focus:ring-white/40 px-4 py-3 pr-24"
                        />
                        <button
                            class="absolute right-2 top-1/2 -translate-y-1/2 rounded-xl bg-white text-blue-900
                                   px-4 py-2 text-sm font-semibold hover:bg-blue-50"
                        >
                            Search
                        </button>
                    </div>
                </form>
            </div>

            {{-- Quick Actions (Admin) --}}
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('data.create') }}"
                   class="inline-flex items-center rounded-2xl bg-white text-blue-900 px-4 py-2 text-sm font-semibold hover:bg-blue-50">
                    + Tambah Data
                </a>

                <a href="{{ route('data.index') }}"
                   class="inline-flex items-center rounded-2xl bg-white/10 text-white px-4 py-2 text-sm font-semibold
                          border border-white/20 hover:bg-white/15">
                    Lihat Database
                </a>

                <a href="{{ route('admin.mesin.index') }}"
                   class="inline-flex items-center rounded-2xl bg-white/10 text-white px-4 py-2 text-sm font-semibold
                          border border-white/20 hover:bg-white/15">
                    Master Mesin
                </a>
            </div>
        </div>

        {{-- Stats Cards (Admin) --}}
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
            <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Mesin</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['total_mesin'] }}</p>
                <p class="mt-2 text-sm text-slate-500">Master mesin terdaftar</p>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Mesin Aktif</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['mesin_aktif'] }}</p>
                <p class="mt-2 text-sm text-slate-500">Status aktif</p>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Data</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['total_data'] }}</p>
                <p class="mt-2 text-sm text-slate-500">Data produksi tersimpan</p>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Hari Ini</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['hari_ini'] }}</p>
                <p class="mt-2 text-sm text-slate-500">Input data hari ini</p>
            </div>

            <div class="bg-red-50 rounded-3xl border border-red-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-red-700 uppercase tracking-wide">Issue Open</p>
                <p class="mt-2 text-3xl font-bold text-red-800">{{ $stats['issue_open'] }}</p>
                <p class="mt-2 text-sm text-red-700">Kendala aktif</p>
            </div>

            <div class="bg-emerald-50 rounded-3xl border border-emerald-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-emerald-700 uppercase tracking-wide">Issue Closed</p>
                <p class="mt-2 text-3xl font-bold text-emerald-800">{{ $stats['issue_closed'] }}</p>
                <p class="mt-2 text-sm text-emerald-700">Sudah selesai</p>
            </div>
        </div>

        {{-- Main Grid --}}
        <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Left: Ringkasan --}}
            <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900">Ringkasan (Admin)</h2>
                    <span class="text-xs font-semibold text-blue-900 bg-blue-50 px-3 py-1 rounded-full">
                        v1 Admin
                    </span>
                </div>

                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="rounded-3xl border border-slate-200 p-5 hover:bg-slate-50 transition">
                        <p class="font-semibold text-slate-900">Kelola Master Mesin</p>
                        <p class="text-sm text-slate-500 mt-1">
                            Tambah/ubah mesin, kode, lokasi, status aktif.
                        </p>
                        <a href="{{ route('admin.mesin.index') }}"
                           class="mt-3 inline-flex text-sm font-semibold text-blue-900 hover:underline">
                            Buka Master Mesin →
                        </a>
                    </div>

                    <div class="rounded-3xl border border-slate-200 p-5 hover:bg-slate-50 transition">
                        <p class="font-semibold text-slate-900">Database Produksi</p>
                        <p class="text-sm text-slate-500 mt-1">
                            Cari data cepat, sort, filter issue.
                        </p>
                        <a href="{{ route('data.index') }}"
                           class="mt-3 inline-flex text-sm font-semibold text-blue-900 hover:underline">
                            Lihat Data →
                        </a>
                    </div>
                </div>

                <div class="mt-6 rounded-3xl bg-slate-50 border border-slate-200 p-4">
                    <p class="text-sm text-slate-700">
                        <span class="font-semibold">Note:</span>
                        Search bar di atas langsung mengarah ke Database.
                    </p>
                </div>
            </div>

            {{-- Right: Activity --}}
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Aktivitas Terbaru</h2>

                <div class="mt-4 space-y-3">
                    @forelse ($recent as $item)
                        <div class="rounded-2xl border border-slate-200 p-4 hover:bg-slate-50 transition">
                            <p class="font-semibold text-slate-900">{{ $item['title'] }}</p>
                            <p class="text-sm text-slate-500 mt-1">{{ $item['meta'] }}</p>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-slate-200 p-4 bg-slate-50">
                            <p class="text-sm text-slate-600">Belum ada aktivitas.</p>
                        </div>
                    @endforelse
                </div>

                <a href="{{ route('data.index') }}"
                   class="block text-center w-full mt-4 rounded-2xl border border-slate-200 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Lihat Semua
                </a>
            </div>
        </div>

    </div>
</x-app-layout>
