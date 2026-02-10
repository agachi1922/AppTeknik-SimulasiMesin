<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10">

        {{-- ===================== TOP SECTION ===================== --}}
        <div class="mt-2 rounded-3xl bg-gradient-to-r from-blue-950 to-blue-800 text-white p-6 sm:p-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold">Admin Dashboard</h1>
                    <p class="text-blue-100 mt-1">APP Teknik — Admin Panel</p>
                </div>

                {{-- Search ke Database --}}
                <form method="GET" action="{{ route('admin.data.index') }}" class="w-full lg:w-[460px]">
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

                <a href="{{ route('admin.data.index') }}"
                   class="inline-flex items-center rounded-2xl bg-white/10 text-white px-4 py-2 text-sm font-semibold
                          border border-white/20 hover:bg-white/15">
                    Lihat Database
                </a>

                <a href="{{ route('admin.mesin.index') }}"
                   class="inline-flex items-center rounded-2xl bg-white/10 text-white px-4 py-2 text-sm font-semibold
                          border border-white/20 hover:bg-white/15">
                    Master Mesin
                </a>

                <a href="{{ route('admin.tickets.index') }}"
                   class="inline-flex items-center rounded-2xl bg-emerald-500/90 text-white px-4 py-2 text-sm font-semibold
                          hover:bg-emerald-500">
                    Ticket Teknik
                </a>
            </div>
        </div>

        {{-- ===================== FLASH ===================== --}}
        @if(session('status'))
            <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        {{-- ===================== STATS CARDS (ADMIN) ===================== --}}
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-6">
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

            <div class="bg-red-50 rounded-3xl border border-red-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-red-700 uppercase tracking-wide">Issue Open</p>
                <p class="mt-2 text-3xl font-bold text-red-800">{{ $stats['issue_open'] }}</p>
                <p class="mt-2 text-sm text-red-700">Kendala aktif</p>
            </div>

            <div class="bg-amber-50 rounded-3xl border border-amber-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-amber-700 uppercase tracking-wide">Issue In Progress</p>
                <p class="mt-2 text-3xl font-bold text-amber-800">
                    {{ $stats['issue_inprogress'] }}
                </p>
                <p class="mt-2 text-sm text-amber-700">Sedang dikerjakan</p>
            </div>

            <div class="bg-emerald-50 rounded-3xl border border-emerald-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-emerald-700 uppercase tracking-wide">Issue Closed</p>
                <p class="mt-2 text-3xl font-bold text-emerald-800">{{ $stats['issue_closed'] }}</p>
                <p class="mt-2 text-sm text-emerald-700">Sudah selesai</p>
            </div>
        </div>

        {{-- ===================== MESIN GRID (ANDON ADMIN) ===================== --}}
        <div class="mt-6 bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Daftar Mesin (Andon)</h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Online/offline, alarm state, running time, dan ticket aktif. Klik kartu untuk detail.
                    </p>
                </div>

                {{-- Search mesin --}}
                <form method="GET" action="{{ route('admin.dashboard') }}" class="w-full md:w-[360px]">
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
                        // URL detail (admin show kalau ada)
                        $detailUrl = \Illuminate\Support\Facades\Route::has('admin.mesin.show')
                            ? route('admin.mesin.show', $m)
                            : ( \Illuminate\Support\Facades\Route::has('mesin.show') ? route('mesin.show', $m) : '#' );

                        $badgeActive = (bool)($m->is_active ?? true);

                        // ANDON status
                        $online = (bool)($m->is_online ?? false);

                        // ✅ ALARM dari DB (boolean)
                        $alarmOn = (bool)($m->alarm_on ?? false);

                        // ticket aktif dari controller
                        $t = $m->active_ticket ?? null;
                        $ticketStatus = $t ? strtoupper($t->status) : null;

                        // styling rules
                        $isRed = ($alarmOn === true) || ($ticketStatus === 'OPEN');
                        $isYellow = ($ticketStatus === 'IN_PROGRESS');

                        $border = $isRed ? 'border-rose-200' : ($isYellow ? 'border-amber-200' : 'border-slate-200');
                        $bg     = $isRed ? 'bg-rose-50' : ($isYellow ? 'bg-amber-50' : 'bg-white');

                        // runtime alarm (HH:MM:SS)
                        $runText = null;
                        if ($alarmOn && $m->alarm_started_at) {
                            $sec = now()->diffInSeconds(\Carbon\Carbon::parse($m->alarm_started_at));
                            $hh = str_pad(intval($sec/3600), 2, '0', STR_PAD_LEFT);
                            $mm = str_pad(intval(($sec%3600)/60), 2, '0', STR_PAD_LEFT);
                            $ss = str_pad(intval($sec%60), 2, '0', STR_PAD_LEFT);
                            $runText = "{$hh}:{$mm}:{$ss}";
                        }
                    @endphp

                    <div class="group rounded-3xl border {{ $border }} {{ $bg }} p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition">
                        {{-- Header + Link --}}
                        <a href="{{ $detailUrl }}" class="block">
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

                                <div class="flex flex-col items-end gap-2">
                                    <span class="text-xs font-bold px-2.5 py-1 rounded-full
                                        {{ $online ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                        {{ $online ? 'ONLINE' : 'OFFLINE' }}
                                    </span>

                                    <span class="text-xs font-bold px-2.5 py-1 rounded-full
                                        {{ $alarmOn ? 'bg-rose-600 text-white' : 'bg-slate-100 text-slate-700' }}">
                                        ALARM: {{ $alarmOn ? 'ON' : 'OFF' }}
                                    </span>

                                    @if($alarmOn && $runText)
                                        <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-rose-100 text-rose-800 border border-rose-200">
                                            RUN: {{ $runText }}
                                        </span>
                                    @endif

                                    @if($badgeActive)
                                        <span class="text-xs font-semibold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Active
                                        </span>
                                    @else
                                        <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-100 text-slate-600 border border-slate-200">
                                            Inactive
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </a>

                        {{-- Ticket bar --}}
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
                                    <span class="text-slate-600">
                                        {{ $t->opened_at ? \Carbon\Carbon::parse($t->opened_at)->timezone('Asia/Jakarta')->format('d M Y H:i') : '-' }}
                                    </span>
                                </div>
                            @else
                                <p class="mt-2 text-sm text-slate-600">
                                    Tidak ada ticket aktif.
                                </p>
                            @endif
                        </div>

                        {{-- ===================== MANUAL ALARM CONTROL ===================== --}}
                        <div class="mt-4 flex items-center justify-between gap-2">
                            <div class="text-xs text-slate-500">
                                <span>
                                    Last Seen:
                                    <b class="text-slate-700" id="clock">
                                        {{ now('Asia/Jakarta')->format('H:i:s') }}
                                    </b>
                                </span>
                                <span class="text-slate-300 mx-2">•</span>
                                <span class="text-slate-400">#{{ $m->id }}</span>
                            </div>

                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('admin.machines.alarm.on', $m) }}"
                                      onclick="event.stopPropagation();">
                                    @csrf
                                    <button type="submit"
                                        class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-rose-600 text-white hover:bg-rose-700">
                                        Alarm ON
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.machines.alarm.off', $m) }}"
                                      onclick="event.stopPropagation();">
                                    @csrf
                                    <button type="submit"
                                        class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-900 text-white hover:bg-slate-800">
                                        Alarm OFF
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- Mini info bar --}}
                        <a href="{{ $detailUrl }}" class="block mt-4 rounded-2xl bg-slate-50 border border-slate-200 p-3">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-slate-600">Lihat Detail</span>
                                <span class="font-semibold text-blue-900 group-hover:underline">Buka →</span>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 text-center">
                            <p class="text-sm text-slate-600">Belum ada data mesin.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- pagination --}}
            @if(method_exists($machines, 'links'))
                <div class="mt-5">
                    {{ $machines->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>

{{-- Auto refresh (simple) --}}
<script>
  setInterval(() => {
    const active = document.activeElement;
    if (active && (active.tagName === 'INPUT' || active.tagName === 'TEXTAREA')) return;
    window.location.reload();
  }, 10000);
</script>

<script>
    function updateClock() {
        const now = new Date();

        const formatter = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Jakarta',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });

        document.getElementById('clock').textContent = formatter.format(now);
    }

    updateClock();
    setInterval(updateClock, 1000);
</script>

