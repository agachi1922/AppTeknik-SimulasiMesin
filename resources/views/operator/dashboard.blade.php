<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10">

        {{-- ===================== TOP SECTION ===================== --}}
        <div class="mt-2 rounded-3xl bg-gradient-to-r from-blue-950 to-blue-800 text-white p-6 sm:p-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold">Dashboard</h1>
                    <p class="text-blue-100 mt-1">APP Teknik — Operator Panel</p>
                </div>

                {{-- Search ke Database (read-only) --}}
                <form method="GET" action="{{ route('data.index') }}" class="w-full lg:w-[460px]">
                    <div class="relative">
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') ?? ($q ?? '') }}"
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

            {{-- Quick Actions (Operator: view only) --}}
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('data.index') }}"
                   class="inline-flex items-center rounded-2xl bg-white text-blue-900 px-4 py-2 text-sm font-semibold hover:bg-blue-50">
                    Lihat Database
                </a>

                @if(Route::has('mesin.index'))
                    <a href="{{ route('mesin.index') }}"
                       class="inline-flex items-center rounded-2xl bg-white/10 text-white px-4 py-2 text-sm font-semibold
                              border border-white/20 hover:bg-white/15">
                        Lihat Mesin
                    </a>
                @endif

                <a href="{{ route('tickets.index') }}"
                   class="inline-flex items-center rounded-2xl bg-emerald-500/90 text-white px-4 py-2 text-sm font-semibold
                          hover:bg-emerald-500">
                    Ticket Teknik
                </a>
            </div>
        </div>

        {{-- ===================== STATS CARDS ===================== --}}
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @php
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

        {{-- ===================== ANDON / MESIN GRID ===================== --}}
        <div class="mt-6 bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Status Mesin (Andon)</h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Online/offline dari heartbeat ESP, alarm state, dan ticket aktif.
                    </p>
                </div>

                <form method="GET" class="w-full sm:w-[420px]">
                    <div class="flex gap-2">
                        <input
                            type="text"
                            name="m"
                            value="{{ request('m') }}"
                            placeholder="Cari mesin (kode/nama/lokasi)…"
                            class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500/30"
                        />
                        <button class="rounded-2xl bg-slate-900 text-white px-4 py-2.5 text-sm font-semibold hover:bg-slate-800">
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            @php
                // mesin data dari controller operator()
                $machines = $machines ?? null;
            @endphp

            <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @if($machines)
                    @forelse($machines as $mc)
                        @php
                            $online = (bool)($mc->is_online ?? false);
                            $alarm  = strtoupper($mc->alarm_state ?? 'OFF');
                            $t      = $mc->active_ticket ?? null;

                            $ticketStatus = $t ? strtoupper($t->status) : null;

                            // warna kartu andon
                            // - merah: alarm ON atau ada ticket OPEN
                            // - kuning: IN_PROGRESS
                            // - hijau: normal (no ticket, alarm off)
                            $isRed = ($alarm === 'ON') || ($ticketStatus === 'OPEN');
                            $isYellow = ($ticketStatus === 'IN_PROGRESS');
                            $border = $isRed ? 'border-rose-200' : ($isYellow ? 'border-amber-200' : 'border-slate-200');
                            $bg = $isRed ? 'bg-rose-50' : ($isYellow ? 'bg-amber-50' : 'bg-white');
                        @endphp

                        <div class="rounded-3xl border {{ $border }} {{ $bg }} p-5 shadow-sm">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">
                                        {{ $mc->kode }}
                                    </p>
                                    <h3 class="text-lg font-extrabold text-slate-900 leading-tight">
                                        {{ $mc->nama }}
                                    </h3>
                                    <p class="text-sm text-slate-600 mt-1">
                                        {{ $mc->lokasi ?? '-' }}
                                    </p>
                                </div>

                                <div class="flex flex-col items-end gap-2">
                                    <span class="text-xs font-bold px-2.5 py-1 rounded-full
                                        {{ $online ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                        {{ $online ? 'ONLINE' : 'OFFLINE' }}
                                    </span>

                                    <span class="text-xs font-bold px-2.5 py-1 rounded-full
                                        {{ $alarm === 'ON' ? 'bg-rose-600 text-white' : 'bg-slate-100 text-slate-700' }}">
                                        ALARM: {{ $alarm }}
                                    </span>
                                </div>
                            </div>

                            <div class="mt-4 rounded-2xl border border-slate-200/70 bg-white/70 p-4">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-semibold text-slate-800">Ticket Aktif</p>

                                    @if($t)
                                        <span class="text-xs font-bold px-2.5 py-1 rounded-full
                                            {{ $ticketStatus === 'OPEN' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $ticketStatus }}
                                        </span>
                                    @else
                                        <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700">
                                            OK
                                        </span>
                                    @endif
                                </div>

                                @if($t)
                                    <div class="mt-2 text-sm text-slate-700">
                                        <span class="font-bold">{{ $t->ticket_no }}</span>
                                        <span class="text-slate-500">•</span>
                                        <span class="text-slate-600">{{ $t->opened_at ? \Carbon\Carbon::parse($t->opened_at)->timezone('Asia/Jakarta')->format('d M Y H:i') : '-' }}</span>
                                    </div>
                                @else
                                    <p class="mt-2 text-sm text-slate-600">
                                        Tidak ada ticket aktif.
                                    </p>
                                @endif
                            </div>

                            <div class="mt-4 flex items-center justify-between text-xs text-slate-500">
                                <span>
                                    Aktif: <b class="text-slate-700">{{ $mc->is_active ? 'YA' : 'TIDAK' }}</b>
                                </span>
                                <span>
                                    Last Seen:
                                    <b class="text-slate-700">
                                        {{ $mc->last_seen_at ? \Carbon\Carbon::parse($mc->last_seen_at)->timezone('Asia/Jakarta')->format('H:i:s') : '-' }}
                                    </b>
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full">
                            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 text-slate-600">
                                Belum ada mesin terdaftar.
                            </div>
                        </div>
                    @endforelse
                @else
                    <div class="col-span-full">
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 text-slate-600">
                            Data mesin belum dikirim dari controller. Pastikan DashboardController@operator mengirim variable <b>$machines</b>.
                        </div>
                    </div>
                @endif
            </div>

            @if($machines)
                <div class="mt-5">
                    {{ $machines->links() }}
                </div>
            @endif
        </div>

        {{-- ===================== MAIN GRID (RINGKASAN + ACTIVITY) ===================== --}}
        <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Left: Ringkasan --}}
            <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900">Ringkasan</h2>
                    <span class="text-xs font-semibold text-blue-900 bg-blue-50 px-3 py-1 rounded-full">
                        v1 Operator
                    </span>
                </div>

                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="rounded-3xl border border-slate-200 p-5 hover:bg-slate-50 transition">
                        <p class="font-semibold text-slate-900">Database</p>
                        <p class="text-sm text-slate-500 mt-1">
                            Cari data cepat, sort, dan lihat detail.
                        </p>
                        <a href="{{ route('data.index') }}"
                           class="mt-3 inline-flex text-sm font-semibold text-blue-900 hover:underline">
                            Lihat Data →
                        </a>
                    </div>

                    @if(Route::has('mesin.index'))
                        <div class="rounded-3xl border border-slate-200 p-5 hover:bg-slate-50 transition">
                            <p class="font-semibold text-slate-900">Master Mesin</p>
                            <p class="text-sm text-slate-500 mt-1">
                                Lihat daftar mesin & detail spesifikasi.
                            </p>
                            <a href="{{ route('mesin.index') }}"
                               class="mt-3 inline-flex text-sm font-semibold text-blue-900 hover:underline">
                                Lihat Mesin →
                            </a>
                        </div>
                    @endif
                </div>

                <div class="mt-6 rounded-3xl bg-slate-50 border border-slate-200 p-4">
                    <p class="text-sm text-slate-700">
                        <span class="font-semibold">Note:</span>
                        Operator hanya bisa melihat data. Untuk perubahan data hubungi Admin.
                    </p>
                </div>
            </div>

            {{-- Right: Activity --}}
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Aktivitas Terbaru</h2>

                @php
                    $recent = $recent ?? [];
                @endphp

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

{{-- Auto refresh (simple) --}}
<script>
  setInterval(() => {
    // jangan refresh kalau user sedang ngetik di input search
    const active = document.activeElement;
    if (active && (active.tagName === 'INPUT' || active.tagName === 'TEXTAREA')) return;
    window.location.reload();
  }, 10000); // 10 detik
</script>
