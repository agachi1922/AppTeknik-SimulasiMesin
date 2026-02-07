<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10">

        {{-- Top Section --}}
        <div class="mt-2 rounded-3xl bg-gradient-to-r from-blue-950 to-blue-800 text-white p-6 sm:p-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold">Dashboard</h1>
                    <p class="text-blue-100 mt-1">APP Teknik — Engineering Team</p>
                </div>

                {{-- Plain Search Bar --}}
                <form method="GET" action="{{ route('dashboard') }}" class="w-full lg:w-[460px]">
                    <div class="relative">
                        <input
                            type="text"
                            name="q"
                            value="{{ $q ?? '' }}"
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

            {{-- Quick Actions --}}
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

        {{-- Stats Cards --}}
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @php
                // kalau controller belum ada stats, biar aman:
                $stats = $stats ?? ['total_mesin'=>0,'total_data'=>0,'hari_ini'=>0,'issue_open'=>0];
            @endphp

            <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Mesin</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['total_mesin'] }}</p>
                <p class="mt-2 text-sm text-slate-500">Master mesin terdaftar</p>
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

            <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Issue Open</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['issue_open'] }}</p>
                <p class="mt-2 text-sm text-slate-500">Catatan kendala aktif</p>
            </div>
        </div>

        {{-- Mesin Grid --}}
        <div class="mt-6 bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Daftar Mesin</h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Klik kartu mesin untuk melihat rincian, spesifikasi, dan produk terkait.
                    </p>
                </div>

                {{-- Search mesin (opsional) --}}
                <form method="GET" action="{{ route('dashboard') }}" class="w-full md:w-[360px]">
                    <div class="relative">
                        <input
                            type="text"
                            name="m"
                            value="{{ request('m') }}"
                            placeholder="Cari mesin (kode/nama/lokasi)…"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 pr-20 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-200"
                        />
                        <button
                            class="absolute right-2 top-1/2 -translate-y-1/2 rounded-xl bg-blue-900 text-white
                                   px-4 py-2 text-sm font-semibold hover:bg-blue-800"
                        >
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            @php
                $machines = $machines ?? collect();
            @endphp

            <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($machines as $m)
                    @php
                        // kalau admin punya route show khusus admin, pakai ini.
                        // kalau belum ada, tetap aman pakai route('mesin.show', $m)
                        $detailUrl = auth()->user()?->isAdmin() && \Illuminate\Support\Facades\Route::has('admin.mesin.show')
                            ? route('admin.mesin.show', $m)
                            : route('mesin.show', $m);

                        $badge = $m->is_active ?? true;
                    @endphp

                    <a href="{{ $detailUrl }}"
                       class="group rounded-3xl border border-slate-200 bg-white p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">
                                    {{ $m->kode ?? '—' }}
                                </p>
                                <h3 class="mt-1 text-lg font-extrabold text-slate-900 truncate group-hover:text-blue-900">
                                    {{ $m->nama ?? 'Mesin' }}
                                </h3>
                                <p class="mt-1 text-sm text-slate-500 truncate">
                                    {{ $m->lokasi ?? '-' }}
                                </p>
                            </div>

                            @if($badge)
                                <span class="shrink-0 text-xs font-semibold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Active
                                </span>
                            @else
                                <span class="shrink-0 text-xs font-semibold px-3 py-1 rounded-full bg-slate-100 text-slate-600 border border-slate-200">
                                    Inactive
                                </span>
                            @endif
                        </div>

                        {{-- Mini info bar --}}
                        <div class="mt-4 rounded-2xl bg-slate-50 border border-slate-200 p-3">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-slate-600">Lihat Detail</span>
                                <span class="font-semibold text-blue-900 group-hover:underline">Buka →</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full">
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 text-center">
                            <p class="text-sm text-slate-600">Belum ada data mesin.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- kalau $machines paginate --}}
            @if(method_exists($machines, 'links'))
                <div class="mt-5">
                    {{ $machines->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
