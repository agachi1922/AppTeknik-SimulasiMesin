{{-- resources/views/admin/dashboard.blade.php --}}
<x-app-layout>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10">

    {{-- ===================== TOP SECTION ===================== --}}
    <div class="mt-2 rounded-3xl bg-gradient-to-r from-blue-950 to-blue-800 text-white p-6 sm:p-8">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <h1 class="text-2xl sm:text-3xl font-bold">Admin Dashboard</h1>
          <p class="text-blue-100 mt-1">APP Teknik — Admin Panel</p>

          {{-- Andon meta --}}
          <div class="mt-3 text-xs text-blue-100/80 flex items-center gap-2 flex-wrap">
            <div>
              Last update:
              <span id="lastUpdateTime" class="font-semibold text-white">-</span>
            </div>

            <button id="btnEnableSound"
                    type="button"
                    class="text-xs px-3 py-1 rounded-full border border-white/20 bg-white/10 hover:bg-white/15 font-semibold">
              Enable Sound
            </button>

            <span id="soundStatus" class="text-xs text-blue-100/70">Sound: OFF</span>
          </div>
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

    {{-- ===================== FLASH (AUTO HIDE 3s) ===================== --}}
    @if(session('status'))
      <div id="flashStatus" class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
        {{ session('status') }}
      </div>
    @endif

    {{-- ===================== STATS CARDS (ADMIN) ===================== --}}
    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
      <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Mesin</p>
        <p id="statTotalMesin" class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['total_mesin'] ?? 0 }}</p>
        <p class="mt-2 text-sm text-slate-500">Master mesin terdaftar</p>
      </div>

      <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Mesin Aktif</p>
        <p id="statMesinAktif" class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['mesin_aktif'] ?? 0 }}</p>
        <p class="mt-2 text-sm text-slate-500">Status aktif</p>
      </div>

      <div class="bg-red-50 rounded-3xl border border-red-200 p-5 shadow-sm">
        <p class="text-xs font-semibold text-red-700 uppercase tracking-wide">Issue Open</p>
        <p id="statIssueOpen" class="mt-2 text-3xl font-bold text-red-800">{{ $stats['issue_open'] ?? 0 }}</p>
        <p class="mt-2 text-sm text-red-700">Kendala aktif</p>
      </div>

      <div class="bg-amber-50 rounded-3xl border border-amber-200 p-5 shadow-sm">
        <p class="text-xs font-semibold text-amber-700 uppercase tracking-wide">Issue In Progress</p>
        <p id="statIssueInProg" class="mt-2 text-3xl font-bold text-amber-800">{{ $stats['issue_inprogress'] ?? 0 }}</p>
        <p class="mt-2 text-sm text-amber-700">Sedang dikerjakan</p>
      </div>

      <div class="bg-emerald-50 rounded-3xl border border-emerald-200 p-5 shadow-sm">
        <p class="text-xs font-semibold text-emerald-700 uppercase tracking-wide">Issue Closed</p>
        <p id="statIssueClosed" class="mt-2 text-3xl font-bold text-emerald-800">{{ $stats['issue_closed'] ?? 0 }}</p>
        <p class="mt-2 text-sm text-emerald-700">Sudah selesai</p>
      </div>
    </div>

    {{-- Toast container --}}
    <div id="toastWrap" class="fixed top-20 right-4 z-50 space-y-2"></div>

    <style>
      @keyframes andonBlink { 0%,100%{transform:scale(1)} 50%{transform:scale(1.01)} }
      .andon-blink { animation: andonBlink .6s ease-in-out infinite; box-shadow:0 0 0 6px rgba(239,68,68,.12); }
    </style>

    {{-- ===================== MESIN GRID (ANDON ADMIN) ===================== --}}
    <div class="mt-6 bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div>
          <h2 class="text-lg font-bold text-slate-900">Daftar Mesin (Andon)</h2>
          <p class="text-sm text-slate-500 mt-1">
            Online/offline, alarm state, running time, dan ticket aktif. Klik kartu untuk detail.
          </p>
          <p class="text-xs text-slate-400 mt-1">
            Auto-refresh setiap <span class="font-semibold">5 detik</span> (tanpa reload).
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
            <button class="absolute right-2 top-1/2 -translate-y-1/2 rounded-xl bg-blue-900 text-white
                           px-4 py-2 text-sm font-semibold hover:bg-blue-800">
              Cari
            </button>
          </div>
        </form>
      </div>

      @php $machines = $machines ?? collect(); @endphp

      <div id="machinesGrid" class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($machines as $m)
          @php
            $online  = (bool)($m->is_online ?? false);
            $alarmOn = (bool)($m->alarm_on ?? false);

            $t = $m->active_ticket ?? ($m->relationLoaded('activeTicket') ? $m->activeTicket : null);
            $ticketStatus = $t ? strtoupper($t->status) : null;

            $isRed = ($alarmOn === true) || ($ticketStatus === 'OPEN');
            $isYellow = ($ticketStatus === 'IN_PROGRESS');

            $border = $isRed ? 'border-rose-200' : ($isYellow ? 'border-amber-200' : 'border-slate-200');
            $bg     = $isRed ? 'bg-rose-50' : ($isYellow ? 'bg-amber-50' : 'bg-white');

            $runText = null;
            if ($alarmOn && $m->alarm_started_at) {
              $sec = now()->diffInSeconds(\Carbon\Carbon::parse($m->alarm_started_at));
              $hh = str_pad(intval($sec/3600), 2, '0', STR_PAD_LEFT);
              $mm = str_pad(intval(($sec%3600)/60), 2, '0', STR_PAD_LEFT);
              $ss = str_pad(intval($sec%60), 2, '0', STR_PAD_LEFT);
              $runText = "{$hh}:{$mm}:{$ss}";
            }
          @endphp

          {{-- ✅ Klik card buka modal --}}
            <div
              id="machine-{{ $m->id }}"
              data-machine-id="{{ $m->id }}"
              role="button"
              tabindex="0"
              class="machine-card group cursor-pointer select-none text-left rounded-3xl border {{ $border }} {{ $bg }} p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition"
            >
              <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                  <p class="machine-kode text-xs font-semibold text-slate-500 uppercase tracking-wide">
                    {{ $m->kode ?? '—' }}
                  </p>
                  <h3 class="machine-nama mt-1 text-lg font-extrabold text-slate-900 truncate group-hover:text-blue-900">
                    {{ $m->nama ?? 'Mesin' }}
                  </h3>
                  <p class="machine-lokasi mt-1 text-sm text-slate-500 truncate">
                    {{ $m->lokasi ?? '-' }}
                  </p>

                  <div class="mt-3 text-xs text-slate-500 space-y-1">
                    <div>
                      Device ID:
                      <span class="font-semibold text-slate-700 machine-device">{{ $m->esp_device_id ?? '-' }}</span>
                    </div>
                    <div>
                      NFC UID:
                      <span class="font-mono text-slate-700 machine-uid">{{ $m->nfc_uid ?? '-' }}</span>
                    </div>
                    <div>
                      Last Alarm:
                      <span class="text-slate-700 machine-last-alarm">
                        {{ $m->last_alarm_at ? $m->last_alarm_at->timezone('Asia/Jakarta')->format('d M Y H:i') : '-' }}
                      </span>
                    </div>
                  </div>
                </div>

                <div class="flex flex-col items-end gap-2">
                  <span class="badge-online text-xs font-bold px-2.5 py-1 rounded-full
                    {{ $online ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                    {{ $online ? 'ONLINE' : 'OFFLINE' }}
                  </span>

                  <span class="badge-alarm text-xs font-bold px-2.5 py-1 rounded-full
                    {{ $alarmOn ? 'bg-rose-600 text-white' : 'bg-slate-100 text-slate-700' }}">
                    ALARM: {{ $alarmOn ? 'ON' : 'OFF' }}
                  </span>

                  <span class="badge-run {{ ($alarmOn && $runText) ? '' : 'hidden' }} text-[11px] font-bold px-2.5 py-1 rounded-full bg-rose-100 text-rose-800 border border-rose-200">
                    RUN: {{ $runText ?? '00:00:00' }}
                  </span>
                </div>
              </div>

              {{-- Ticket bar --}}
              <div class="mt-4 rounded-2xl border border-slate-200/70 bg-white/70 p-4">
                <div class="flex items-center justify-between">
                  <p class="text-sm font-semibold text-slate-800">Ticket Aktif</p>

                  @if($t)
                    <span class="badge-ticket text-xs font-bold px-2.5 py-1 rounded-full
                      {{ $ticketStatus === 'OPEN' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800' }}">
                      {{ $ticketStatus }}
                    </span>
                  @else
                    <span class="badge-ticket text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700">
                      Off
                    </span>
                  @endif
                </div>

                @if($t)
                  <div class="ticket-line mt-2 text-sm text-slate-700">
                    <span class="font-bold">{{ $t->ticket_no }}</span>
                    <span class="text-slate-500">•</span>
                    <span class="text-slate-600">
                      {{ $t->opened_at ? \Carbon\Carbon::parse($t->opened_at)->timezone('Asia/Jakarta')->format('d M Y H:i') : '-' }}
                    </span>
                  </div>
                  <p class="ticket-empty mt-2 text-sm text-slate-600" style="display:none;">Tidak ada ticket aktif.</p>
                @else
                  <div class="ticket-line mt-2 text-sm text-slate-700" style="display:none;"></div>
                  <p class="ticket-empty mt-2 text-sm text-slate-600">Tidak ada ticket aktif.</p>
                @endif
              </div>

              {{-- MANUAL ALARM CONTROL (tetap aman, stopPropagation) --}}
              <div class="mt-4 flex items-center justify-between gap-2">
                <div class="text-xs text-slate-500">
                  <span>
                    <b class="text-slate-700 clock"></b>
                  </span>
                  <span class="text-slate-300 mx-2"></span>
                  <span class="text-slate-400"></span>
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

              <div class="mt-4 rounded-2xl bg-slate-50 border border-slate-200 p-3">
                <div class="flex items-center justify-between text-sm">
                  <span class="text-slate-600">Lihat Detail</span>
                  <span class="font-semibold text-blue-900 group-hover:underline">Buka →</span>
                </div>
              </div>
            </div>
        @empty
          <div class="col-span-full">
            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 text-center">
              <p class="text-sm text-slate-600">Belum ada data mesin.</p>
            </div>
          </div>
        @endforelse
      </div>

      @if(method_exists($machines, 'links'))
        <div class="mt-5">
          {{ $machines->links() }}
        </div>
      @endif
    </div>
  </div>

  {{-- ===================== MODAL DETAIL (POPUP) ===================== --}}
  <div id="detailModal" class="fixed inset-0 z-[9999] hidden">
    <div class="absolute inset-0 bg-slate-900/60" data-close-modal="1"></div>

    <div class="absolute inset-0 flex items-center justify-center p-4">
      <div class="w-full max-w-3xl rounded-3xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
        <div class="flex items-start justify-between px-6 py-4 border-b border-slate-200">
          <div class="min-w-0">
            <div id="modalKode" class="text-xs text-slate-500 uppercase tracking-wide">-</div>
            <div id="modalNama" class="text-xl font-extrabold text-slate-900 truncate">-</div>
            <div id="modalLokasi" class="text-sm text-slate-500 truncate">-</div>
          </div>

          <button type="button"
                  class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold hover:bg-slate-50"
                  data-close-modal="1">
            Tutup
          </button>
        </div>

        <div class="p-6 space-y-4">
          <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
              <div class="flex items-center gap-2 flex-wrap">
                <span id="modalStatus" class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">-</span>
                <span id="modalAlarm" class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">ALARM: -</span>
                <span id="modalRun" class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200 hidden">RUN: 00:00:00</span>
              </div>

              <div class="text-xs text-slate-500 text-right">
                <div>Device ID: <span id="modalDevice" class="font-semibold text-slate-700">-</span></div>
                <div>NFC UID: <span id="modalUid" class="font-mono text-slate-700">-</span></div>
              </div>
            </div>
          </div>

          <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <div class="flex items-center justify-between">
              <div class="text-sm font-bold text-slate-900">Ticket Aktif</div>
              <span id="modalTicketBadge" class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">OK</span>
            </div>
            <div id="modalTicketLine" class="mt-2 text-sm text-slate-700">Tidak ada ticket aktif.</div>
          </div>

          <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <div class="flex items-center justify-between">
              <div class="text-sm font-bold text-slate-900">Riwayat Alarm</div>
              <div id="modalLoading" class="text-xs text-slate-500 hidden">Loading…</div>
            </div>

            <div class="mt-3 overflow-x-auto">
              <table class="min-w-full text-sm">
                <thead class="text-slate-500 border-b">
                  <tr>
                    <th class="text-left py-2 pr-4">Started</th>
                    <th class="text-left py-2 pr-4">Ended</th>
                    <th class="text-left py-2 pr-4">Duration</th>
                    <th class="text-left py-2 pr-4">Event</th>
                    <th class="text-left py-2 pr-4">Source</th>
                    <th class="text-left py-2 pr-4">Ticket</th>
                  </tr>
                </thead>
                <tbody id="modalLogs" class="divide-y">
                  <tr><td colspan="6" class="py-4 text-center text-slate-500">Belum ada riwayat.</td></tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="flex items-center justify-end gap-2">
            <form id="modalAlarmOnForm" method="POST" action="#" class="hidden">
              @csrf
              <button type="submit" class="px-4 py-2 rounded-xl text-sm font-semibold bg-rose-600 text-white hover:bg-rose-700">
                Alarm ON
              </button>
            </form>

            <form id="modalAlarmOffForm" method="POST" action="#" class="hidden">
              @csrf
              <button type="submit" class="px-4 py-2 rounded-xl text-sm font-semibold bg-slate-900 text-white hover:bg-slate-800">
                Alarm OFF
              </button>
            </form>
          </div>
        </div>

      </div>
    </div>
  </div>

  {{-- ===================== FINAL SCRIPT (NO RELOAD) ===================== --}}
<script>
(() => {
  const FEED_URL = "{{ route('admin.dashboard.feed') }}";
  const INTERVAL_MS = 5000;
  const TOAST_MS = 3000;

  // modal route optional
  const DETAIL_URL_TPL = @json($modalTpl ?? null); // "/admin/andon/machines/__ID__/modal"
  const HAS_MODAL_ROUTE = !!DETAIL_URL_TPL;

  // fallback json basic (admin.mesin.show)
  const FALLBACK_URL_TPL = @json(route('admin.mesin.show', ['machine' => '__ID__']));

  const prevStatus = new Map();

  // ===================== helpers =====================
  const $ = (id) => document.getElementById(id);

  const setClasses = (el, addList, removeList) => {
    if (!el) return;
    removeList.forEach(c => el.classList.remove(c));
    addList.forEach(c => el.classList.add(c));
  };

  const qsText = (root, selector, value, fallback = '-') => {
    if (!root) return;
    const el = root.querySelector(selector);
    if (el) el.textContent = (value ?? fallback);
  };

  function fmtRuntime(sec){
    sec = Math.max(0, parseInt(sec || 0, 10));
    const hh = String(Math.floor(sec/3600)).padStart(2,'0');
    const mm = String(Math.floor((sec%3600)/60)).padStart(2,'0');
    const ss = String(sec%60).padStart(2,'0');
    return `${hh}:${mm}:${ss}`;
  }

  function updateLastUpdateTime(){
    const el = $('lastUpdateTime');
    if(!el) return;
    const now = new Date();
    const formatter = new Intl.DateTimeFormat('id-ID', {
      timeZone: 'Asia/Jakarta',
      day: '2-digit', month: 'short', year: 'numeric',
      hour: '2-digit', minute: '2-digit', second: '2-digit',
      hour12: false
    });
    el.textContent = formatter.format(now);
  }

  function updateClockAll(){
    const now = new Date();
    const formatter = new Intl.DateTimeFormat('id-ID', {
      timeZone: 'Asia/Jakarta',
      hour: '2-digit', minute: '2-digit', second: '2-digit',
      hour12: false
    });
    const t = formatter.format(now);
    document.querySelectorAll('.clock').forEach(el => el.textContent = t);
  }

  // ===================== toast =====================
  function showToast(message, type='danger'){
    const wrap = $('toastWrap');
    if(!wrap) return;

    const color = type === 'danger'
      ? 'border-red-200 bg-red-50 text-red-900'
      : 'border-slate-200 bg-white text-slate-900';

    const icon = type === 'danger' ? '🚨' : '✅';

    const el = document.createElement('div');
    el.className = `rounded-2xl border ${color} shadow-lg px-4 py-3 text-sm font-semibold max-w-sm`;
    el.innerHTML = `
      <div class="flex items-start gap-3">
        <div class="mt-0.5">${icon}</div>
        <div class="leading-snug">${message}</div>
      </div>
    `;

    wrap.appendChild(el);

    el.style.transform = 'translateY(-6px)';
    el.style.opacity = '0';
    requestAnimationFrame(() => {
      el.style.transition = 'all .2s ease';
      el.style.transform = 'translateY(0)';
      el.style.opacity = '1';
    });

    setTimeout(() => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(-6px)';
      setTimeout(() => el.remove(), 200);
    }, TOAST_MS);
  }

  // ===================== sound =====================
  let soundEnabled = false;
  let alarmAudio = null;

  function initAudio(){
    if(alarmAudio) return;
    alarmAudio = new Audio('/sounds/alarm.mp3');
    alarmAudio.loop = false;
    alarmAudio.volume = 1.0;
  }

  function setSoundEnabled(v){
    soundEnabled = !!v;
    const el = $('soundStatus');
    if(el) el.textContent = soundEnabled ? 'Sound: ON' : 'Sound: OFF';
  }

  async function playAlarmOnce(){
    if(!soundEnabled) return;
    try{
      initAudio();
      alarmAudio.pause();
      alarmAudio.currentTime = 0;
      await alarmAudio.play();
    }catch(e){}
  }

  function bindSoundBtn(){
    const btn = $('btnEnableSound');
    if(!btn) return;
    btn.addEventListener('click', async () => {
      setSoundEnabled(true);
      showToast('Sound enabled ✅', 'info');
      try{
        initAudio();
        alarmAudio.volume = 0.05;
        await alarmAudio.play();
        alarmAudio.pause();
        alarmAudio.currentTime = 0;
        alarmAudio.volume = 1.0;
      }catch(e){}
    });
  }

  // ===================== cards styling =====================
  function blinkCard(machineId){
    const card = document.getElementById('machine-' + machineId);
    if(!card) return;
    card.classList.add('andon-blink');
    setTimeout(() => card.classList.remove('andon-blink'), TOAST_MS);
  }

  const statusToCardClass = (status) => {
    switch (status) {
      case 'open': return ['bg-rose-50', 'border-rose-200'];
      case 'in_progress': return ['bg-amber-50', 'border-amber-200'];
      case 'closed': return ['bg-emerald-50', 'border-emerald-200'];
      default: return ['bg-white', 'border-slate-200'];
    }
  };

  const ALL_BG = ['bg-rose-50','bg-amber-50','bg-emerald-50','bg-white'];
  const ALL_BORDER = ['border-rose-200','border-amber-200','border-emerald-200','border-slate-200'];

  function updateStats(stats){
    if(!stats) return;
    const map = [
      ['statTotalMesin', 'total_mesin'],
      ['statMesinAktif', 'mesin_aktif'],
      ['statIssueOpen', 'issue_open'],
      ['statIssueInProg', 'issue_inprogress'],
      ['statIssueClosed', 'issue_closed'],
    ];
    map.forEach(([id,key])=>{
      const el = $(id);
      if(el) el.textContent = stats[key] ?? 0;
    });
  }

  // ===================== SORT: alarm/open on top =====================
  function priorityScore(m){
    const status = (m.andon_status ?? m.status ?? '').toLowerCase();
    const alarmOn = !!m.alarm_on;
    if (alarmOn || status === 'open') return 0;       // paling atas
    if (status === 'in_progress') return 1;
    return 2;
  }

  function sortGridByAlarm(){
    const grid = $('machinesGrid');
    if(!grid) return;

    const cards = Array.from(grid.querySelectorAll('.machine-card[data-machine-id]'));
    cards.sort((a,b) => {
      const sa = parseInt(a.getAttribute('data-priority') || '2', 10);
      const sb = parseInt(b.getAttribute('data-priority') || '2', 10);
      if (sa !== sb) return sa - sb;

      const ka = (a.querySelector('.machine-kode')?.textContent || '').trim();
      const kb = (b.querySelector('.machine-kode')?.textContent || '').trim();
      return ka.localeCompare(kb);
    });

    cards.forEach(c => grid.appendChild(c));
  }

  function updateCard(m){
    const card = document.getElementById('machine-' + m.id);
    if(!card) return;

    const old = prevStatus.get(m.id);
    const now = (m.andon_status ?? m.status ?? '').toLowerCase();

    // toast alarm baru
    if (old && old !== 'open' && now === 'open') {
      showToast(`Alarm Baru: <span class="font-bold">${m.kode ?? m.code ?? '-'}</span> — ${m.nama ?? m.name ?? '-'}`, 'danger');
      playAlarmOnce();
      blinkCard(m.id);
    }
    prevStatus.set(m.id, now);

    // === FIX: jangan pakai ?. di kiri assignment ===
    qsText(card, '.machine-kode', m.kode ?? m.code ?? '—', '—');
    qsText(card, '.machine-nama', m.nama ?? m.name ?? 'Mesin', 'Mesin');
    qsText(card, '.machine-lokasi', m.lokasi ?? m.location ?? '-', '-');
    qsText(card, '.machine-device', m.esp_device_id ?? '-', '-');
    qsText(card, '.machine-uid', m.nfc_uid ?? '-', '-');
    qsText(card, '.machine-last-alarm', m.last_alarm ?? '-', '-');

    // bg/border by status
    const [bg, border] = statusToCardClass(now);
    setClasses(card, [bg, border], [...ALL_BG, ...ALL_BORDER]);

    // alarm badge
    const alarmOn = !!m.alarm_on;
    const bAlarm = card.querySelector('.badge-alarm');
    if(bAlarm){
      bAlarm.textContent = 'ALARM: ' + (alarmOn ? 'ON' : 'OFF');
      setClasses(
        bAlarm,
        alarmOn ? ['bg-rose-600','text-white'] : ['bg-slate-100','text-slate-700'],
        ['bg-rose-600','text-white','bg-slate-100','text-slate-700']
      );
    }

    // online badge
    const online = !!m.is_online;
    const bOnline = card.querySelector('.badge-online');
    if(bOnline){
      bOnline.textContent = online ? 'ONLINE' : 'OFFLINE';
      setClasses(
        bOnline,
        online ? ['bg-emerald-100','text-emerald-700'] : ['bg-rose-100','text-rose-700'],
        ['bg-emerald-100','text-emerald-700','bg-rose-100','text-rose-700']
      );
    }

    // runtime badge
    const bRun = card.querySelector('.badge-run');
    if(bRun){
      if(alarmOn && (m.runtime_sec ?? null) !== null){
        bRun.classList.remove('hidden');
        bRun.textContent = 'RUN: ' + fmtRuntime(m.runtime_sec);
      }else{
        bRun.classList.add('hidden');
      }
    }

    // ticket
    const tNo = m.ticket_no ?? null;
    const tStatus = (m.ticket_status || '').toUpperCase();
    const bTicket = card.querySelector('.badge-ticket');
    const line = card.querySelector('.ticket-line');
    const empty = card.querySelector('.ticket-empty');

    if(tNo){
      if(empty) empty.style.display = 'none';
      if(line){
        line.style.display = '';
        line.innerHTML = `
          <span class="font-bold">${tNo}</span>
          <span class="text-slate-500">•</span>
          <span class="text-slate-600">${m.ticket_opened_at ?? '-'}</span>
        `;
      }
      if(bTicket){
        bTicket.textContent = tStatus || 'OPEN';
        setClasses(
          bTicket,
          tStatus === 'OPEN' ? ['bg-rose-100','text-rose-700'] : ['bg-amber-100','text-amber-800'],
          ['bg-rose-100','text-rose-700','bg-amber-100','text-amber-800','bg-emerald-100','text-emerald-700']
        );
      }
    }else{
      if(line) line.style.display = 'none';
      if(empty) empty.style.display = '';
      if(bTicket){
        bTicket.textContent = 'OK';
        setClasses(
          bTicket,
          ['bg-emerald-100','text-emerald-700'],
          ['bg-rose-100','text-rose-700','bg-amber-100','text-amber-800']
        );
      }
    }

    // set priority for sorting
    card.setAttribute('data-priority', String(priorityScore(m)));
  }

  // ===================== MODAL =====================
  const modal = $('detailModal');
  const modalLoading = $('modalLoading');

  function showModal(){
    if(!modal){
      showToast('Modal element tidak ditemukan (#detailModal).', 'danger');
      return;
    }
    modal.classList.remove('hidden');
    document.documentElement.classList.add('overflow-hidden');
  }
  function hideModal(){
    if(!modal) return;
    modal.classList.add('hidden');
    document.documentElement.classList.remove('overflow-hidden');
  }

  function bindModalClose(){
    if(!modal) return;
    modal.querySelectorAll('[data-close-modal]').forEach(btn => btn.addEventListener('click', hideModal));
    document.addEventListener('keydown', (e)=>{
      if(e.key === 'Escape' && !modal.classList.contains('hidden')) hideModal();
    });
  }

  const ALL_BADGE = [
    'bg-red-100','text-red-700',
    'bg-amber-100','text-amber-800',
    'bg-emerald-100','text-emerald-700',
    'bg-slate-100','text-slate-700'
  ];

  function setBadge(el, add){
    if(!el) return;
    ALL_BADGE.forEach(c=>el.classList.remove(c));
    add.forEach(c=>el.classList.add(c));
  }

  function statusBadgeClass(status){
    switch(status){
      case 'open': return ['bg-red-100','text-red-700'];
      case 'in_progress': return ['bg-amber-100','text-amber-800'];
      case 'closed': return ['bg-emerald-100','text-emerald-700'];
      default: return ['bg-slate-100','text-slate-700'];
    }
  }

  function renderLogs(logs){
    const tbody = $('modalLogs');
    if(!tbody) return;

    if(!Array.isArray(logs) || logs.length === 0){
      tbody.innerHTML = `
        <tr><td colspan="6" class="py-4 text-center text-slate-500">Belum ada riwayat.</td></tr>
      `;
      return;
    }

    tbody.innerHTML = logs.map(l => `
      <tr>
        <td class="py-2 pr-4 whitespace-nowrap">${l.started_at ?? '-'}</td>
        <td class="py-2 pr-4 whitespace-nowrap">${l.ended_at ?? '-'}</td>
        <td class="py-2 pr-4 whitespace-nowrap font-semibold text-slate-700">${l.duration ?? '-'}</td>
        <td class="py-2 pr-4 font-semibold text-slate-700">${l.trigger_event ?? '-'}</td>
        <td class="py-2 pr-4">${l.source_device_id ?? '-'}</td>
        <td class="py-2 pr-4">${l.ticket_id ? ('#'+l.ticket_id) : '-'}</td>
      </tr>
    `).join('');
  }

  async function openDetailModal(machineId){
    showModal();
    if(modalLoading) modalLoading.classList.remove('hidden');

    // reset
    if($('modalKode')) $('modalKode').textContent = '-';
    if($('modalNama')) $('modalNama').textContent = '-';
    if($('modalLokasi')) $('modalLokasi').textContent = '-';
    if($('modalDevice')) $('modalDevice').textContent = '-';
    if($('modalUid')) $('modalUid').textContent = '-';

    const sEl = $('modalStatus');
    if(sEl){ sEl.textContent = '-'; setBadge(sEl, ['bg-slate-100','text-slate-700']); }

    const aEl = $('modalAlarm');
    if(aEl){ aEl.textContent = 'ALARM: -'; setClasses(aEl, ['bg-slate-100','text-slate-700'], ['bg-rose-600','text-white','bg-slate-100','text-slate-700']); }

    const rEl = $('modalRun');
    if(rEl){ rEl.classList.add('hidden'); rEl.textContent = 'RUN: 00:00:00'; }

    const tBadge = $('modalTicketBadge');
    const tLine  = $('modalTicketLine');
    if(tBadge){ tBadge.textContent = 'OK'; setBadge(tBadge, ['bg-emerald-100','text-emerald-700']); }
    if(tLine) tLine.textContent = 'Tidak ada ticket aktif.';
    renderLogs([]);

    try{
      const url = HAS_MODAL_ROUTE
        ? DETAIL_URL_TPL.replace('__ID__', String(machineId))
        : FALLBACK_URL_TPL.replace('__ID__', String(machineId));

      const res = await fetch(url, { headers:{'Accept':'application/json'}, credentials:'same-origin' });
      const json = await res.json();

const pick = (obj, keys, fallback='-') => {
  for (const k of keys) {
    const v = obj?.[k];
    if (v !== undefined && v !== null && String(v).trim() !== '') return v;
  }
  return fallback;
};

const machineObj = (() => {
  // kemungkinan bentuk response:
  // 1) { ok:true, machine:{...}, ticket:{...}, logs:[...] }
  // 2) { kode:..., nama:... }  (fallback lama)
  // 3) { machine:{...} } (fallback lain)
  if (HAS_MODAL_ROUTE) return (json?.machine ?? {});
  return (json?.machine ?? json ?? {});
})();

// === isi header modal ===
document.getElementById('modalKode').textContent   = pick(machineObj, ['kode','code']);
document.getElementById('modalNama').textContent   = pick(machineObj, ['nama','name']);
document.getElementById('modalLokasi').textContent = pick(machineObj, ['lokasi','location']);
document.getElementById('modalDevice').textContent = pick(machineObj, ['esp_device_id','device_id','deviceId']);
document.getElementById('modalUid').textContent    = pick(machineObj, ['nfc_uid','uid','nfcUid']);

// === status badge ===
const st = (pick(machineObj, ['andon_status','status'], 'closed') + '').toLowerCase();
sEl.textContent = String(st).replaceAll('_',' ').toUpperCase();
setBadge(sEl, statusBadgeClass(st));

// === alarm badge + runtime ===
const alarmOn = !!pick(machineObj, ['alarm_on'], false);
aEl.textContent = 'ALARM: ' + (alarmOn ? 'ON' : 'OFF');
setClasses(
  aEl,
  alarmOn ? ['bg-rose-600','text-white'] : ['bg-slate-100','text-slate-700'],
  ['bg-rose-600','text-white','bg-slate-100','text-slate-700']
);

if (alarmOn && machineObj.runtime_sec != null) {
  rEl.classList.remove('hidden');
  rEl.textContent = 'RUN: ' + fmtRuntime(machineObj.runtime_sec);
} else {
  rEl.classList.add('hidden');
}

// === ticket ===
const ticketObj = HAS_MODAL_ROUTE ? (json?.ticket ?? null) : (json?.ticket ?? null);
if (ticketObj && (ticketObj.ticket_no || ticketObj.ticketNo)) {
  const tno = pick(ticketObj, ['ticket_no','ticketNo']);
  const ts  = (pick(ticketObj, ['status'], 'open') + '').toUpperCase();

  tBadge.textContent = ts;
  setBadge(tBadge, ts === 'OPEN'
    ? ['bg-rose-100','text-rose-700']
    : ['bg-amber-100','text-amber-800']
  );

  tLine.innerHTML = `
    <span class="font-bold">${tno}</span>
    <span class="text-slate-500">•</span>
    <span class="text-slate-600">${pick(ticketObj, ['opened_at','openedAt'], '-')}</span>
  `;
} else {
  tBadge.textContent = 'OK';
  setBadge(tBadge, ['bg-emerald-100','text-emerald-700']);
  tLine.textContent = 'Tidak ada ticket aktif.';
}

// === logs ===
renderLogs(json?.logs ?? machineObj?.logs ?? []);

    }catch(e){
      showToast('Gagal load detail modal ❌ (cek Console)', 'danger');
      console.error(e);
    }finally{
      if(modalLoading) modalLoading.classList.add('hidden');
    }
  }

  // expose for quick test:
  window.__openDetailModal = openDetailModal;

  // ===================== CLICK BINDING (delegation) =====================
  function bindGridClick(){
    const grid = $('machinesGrid');
    if(!grid) return;

    // init prevStatus
    grid.querySelectorAll('.machine-card[data-machine-id]').forEach(el => {
      const id = parseInt(el.getAttribute('data-machine-id'), 10);
      if (Number.isFinite(id)) prevStatus.set(id, null);
    });

    // capture = true biar pasti kena
    grid.addEventListener('click', (e) => {
      // kalau klik form/button manual alarm → jangan buka modal
      if (e.target.closest('form') || e.target.closest('button')) return;

      const card = e.target.closest('.machine-card[data-machine-id]');
      if(!card) return;

      const id = parseInt(card.getAttribute('data-machine-id'), 10);
      if(!Number.isFinite(id)) return;

      openDetailModal(id);
    }, true);

    grid.addEventListener('keydown', (e) => {
      if(e.key !== 'Enter' && e.key !== ' ') return;

      const card = e.target.closest('.machine-card[data-machine-id]');
      if(!card) return;

      e.preventDefault();
      const id = parseInt(card.getAttribute('data-machine-id'), 10);
      if(!Number.isFinite(id)) return;

      openDetailModal(id);
    });
  }

  // ===================== refresh =====================
  async function refresh() {
    try {
      const url = FEED_URL + window.location.search;
      const res = await fetch(url, {
        headers: { 'Accept': 'application/json' },
        credentials: 'same-origin'
      });
      if (!res.ok) return;

      const json = await res.json();
      if (!json.ok) return;

      updateStats(json.stats);
      updateLastUpdateTime();
      updateClockAll();

      const rows = Array.isArray(json.data) ? json.data : [];
      rows.forEach(updateCard);

      // alarm/open di atas
      sortGridByAlarm();
    } catch (e) {
      console.error(e);
    }
  }

  // ===================== init =====================
  function init(){
    bindSoundBtn();
    bindModalClose();
    bindGridClick();

    // auto-hide flash
    setTimeout(() => {
      const el = $('flashStatus');
      if(!el) return;
      el.style.transition = 'all .2s ease';
      el.style.opacity = '0';
      el.style.transform = 'translateY(-6px)';
      setTimeout(()=> el.remove(), 200);
    }, TOAST_MS);

    updateLastUpdateTime();
    updateClockAll();
    refresh();
    setInterval(refresh, INTERVAL_MS);
    setInterval(updateClockAll, 1000);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
</script>

</x-app-layout>
