{{-- resources/views/factory/machines/index.blade.php --}}
<x-app-layout>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900">
          Mesin Pabrik (Andon System)
        </h1>
        <p class="text-sm text-slate-500">
          Monitoring alarm mesin, status open dan in progress (RFID/NFC Confirm).
        </p>
        <p class="text-xs text-slate-400 mt-1">
          Auto-refresh setiap <span class="font-semibold">5 detik</span>.
        </p>

        <div class="text-xs text-slate-400 mt-2 flex items-center gap-2 flex-wrap">
          <div>
            Last update:
            <span id="lastUpdateTime" class="font-semibold text-slate-600">-</span>
          </div>

          <button id="btnEnableSound"
                  class="text-xs px-3 py-1 rounded-full border border-slate-200 bg-white hover:bg-slate-50 font-semibold">
            Enable Sound
          </button>

          <span id="soundStatus" class="text-xs text-slate-400">Sound: OFF</span>
        </div>
      </div>

      <form method="GET" class="flex gap-2">
        <input type="text"
               name="q"
               value="{{ $q }}"
               placeholder="Cari mesin (kode/nama/lokasi)..."
               class="w-64 rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500/30"/>
        <button class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm font-semibold hover:bg-slate-800">
          Cari
        </button>
      </form>
    </div>

    <style>
      @keyframes andonBlink {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.01); }
      }
      .andon-blink {
        animation: andonBlink .6s ease-in-out infinite;
        box-shadow: 0 0 0 6px rgba(239, 68, 68, 0.12);
      }
    </style>

    {{-- ✅ STATS --}}
    @php
      $openCount  = $stats['open'] ?? 0;
      $progCount  = $stats['in_progress'] ?? 0;
      $closeToday = $stats['closed_today'] ?? 0;
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div class="rounded-2xl border border-red-200 bg-red-50 p-5 shadow-sm">
        <div class="text-xs font-bold text-red-700 tracking-widest">OPEN</div>
        <div id="statOpen" class="mt-2 text-3xl font-extrabold text-red-900">{{ $openCount }}</div>
        <div class="mt-1 text-sm text-red-700/80">Kendala aktif</div>
      </div>

      <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-sm">
        <div class="text-xs font-bold text-amber-800 tracking-widest">IN PROGRESS</div>
        <div id="statProgress" class="mt-2 text-3xl font-extrabold text-amber-900">{{ $progCount }}</div>
        <div class="mt-1 text-sm text-amber-700/80">Sedang dikerjakan</div>
      </div>

      <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
        <div class="text-xs font-bold text-emerald-700 tracking-widest">CLOSED TODAY</div>
        <div id="statClosedToday" class="mt-2 text-3xl font-extrabold text-emerald-900">{{ $closeToday }}</div>
        <div class="mt-1 text-sm text-emerald-700/80">Selesai hari ini</div>
      </div>
    </div>

    {{-- Toast container --}}
    <div id="toastWrap" class="fixed top-20 right-4 z-50 space-y-2"></div>

    {{-- Cards --}}
    <div id="machinesGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      @forelse($machines as $m)
        @php
          $statusClass = match($m->status){
            'open' => 'bg-red-50 border-red-200',
            'in_progress' => 'bg-amber-50 border-amber-200',
            'closed' => 'bg-emerald-50 border-emerald-200',
            default => 'bg-white border-slate-200'
          };

          $badgeClass = match($m->status){
            'open' => 'bg-red-100 text-red-700',
            'in_progress' => 'bg-amber-100 text-amber-800',
            'closed' => 'bg-emerald-100 text-emerald-700',
            default => 'bg-slate-100 text-slate-700'
          };

          $lastAlarm = $m->last_alarm_at ? $m->last_alarm_at->format('d M Y H:i') : '-';
        @endphp

        <a href="{{ route('admin.factory.machines.show', $m) }}"
           id="machine-{{ $m->id }}"
           data-machine-id="{{ $m->id }}"
           class="machine-card rounded-2xl border {{ $statusClass }} p-5 shadow-sm hover:shadow-md transition">

          <div class="flex items-start justify-between gap-3">
            <div>
              <div class="text-xs text-slate-500 uppercase tracking-wide machine-code">
                {{ $m->code }}
              </div>
              <div class="text-lg font-bold text-slate-900 mt-1 machine-name">
                {{ $m->name }}
              </div>
              <div class="text-xs text-slate-500 mt-1 machine-location">
                {{ $m->location ?? '-' }}
              </div>
            </div>

            <span class="machine-badge px-3 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
              {{ strtoupper(str_replace('_',' ', $m->status)) }}
            </span>
          </div>

          <div class="mt-4 text-xs text-slate-500 space-y-1">
            <div>Device ID: <span class="font-semibold text-slate-700 machine-device">{{ $m->esp_device_id }}</span></div>
            <div>NFC UID: <span class="font-mono text-slate-700 machine-uid">{{ $m->nfc_uid }}</span></div>
            <div>
              Last Alarm:
              <span class="text-slate-700 machine-last-alarm">{{ $lastAlarm }}</span>
            </div>
          </div>

        </a>
      @empty
        <div class="col-span-full text-center py-12 text-slate-500">
          Belum ada mesin terdaftar.
        </div>
      @endforelse
    </div>

    {{-- Script --}}
    <script>
      (function () {
        const FEED_URL = "{{ route('admin.factory.machines.feed') }}";
        const INTERVAL_MS = 5000;

        // ====== state: simpan status sebelumnya ======
        const prevStatus = new Map(); // machineId -> status

        // ====== Sound (MP3) ======
        let soundEnabled = false;
        let alarmAudio = null;

        function initAudio(){
          if(alarmAudio) return;
          alarmAudio = new Audio('/sounds/alarm.mp3');
          alarmAudio.loop = false;   // bunyi sekali per trigger
          alarmAudio.volume = 1.0;   // keras
        }

        function setSoundEnabled(v){
          soundEnabled = !!v;
          const el = document.getElementById('soundStatus');
          if(el) el.textContent = soundEnabled ? 'Sound: ON' : 'Sound: OFF';
        }

        async function playAlarmOnce(){
          if(!soundEnabled) return;
          try{
            initAudio();
            alarmAudio.pause();
            alarmAudio.currentTime = 0;
            await alarmAudio.play();
          }catch(e){
            // kalau diblok, user belum enable/gesture
          }
        }

        document.getElementById('btnEnableSound')?.addEventListener('click', async () => {
          setSoundEnabled(true);
          showToast('Sound enabled ✅', 'info');

          // warm-up permission
          try{
            initAudio();
            alarmAudio.volume = 0.05;
            await alarmAudio.play();
            alarmAudio.pause();
            alarmAudio.currentTime = 0;
            alarmAudio.volume = 1.0;
          }catch(e){}
        });

        // ====== helpers mapping class ======
        const statusToCardClass = (status) => {
          switch (status) {
            case 'open': return ['bg-red-50', 'border-red-200'];
            case 'in_progress': return ['bg-amber-50', 'border-amber-200'];
            case 'closed': return ['bg-emerald-50', 'border-emerald-200'];
            default: return ['bg-white', 'border-slate-200'];
          }
        };

        const statusToBadgeClass = (status) => {
          switch (status) {
            case 'open': return ['bg-red-100', 'text-red-700'];
            case 'in_progress': return ['bg-amber-100', 'text-amber-800'];
            case 'closed': return ['bg-emerald-100', 'text-emerald-700'];
            default: return ['bg-slate-100', 'text-slate-700'];
          }
        };

        const setClasses = (el, addList, removeList) => {
          removeList.forEach(c => el.classList.remove(c));
          addList.forEach(c => el.classList.add(c));
        };

        const ALL_CARD_BG = ['bg-red-50','bg-amber-50','bg-emerald-50','bg-white'];
        const ALL_CARD_BORDER = ['border-red-200','border-amber-200','border-emerald-200','border-slate-200'];
        const ALL_BADGE_BG = ['bg-red-100','bg-amber-100','bg-emerald-100','bg-slate-100'];
        const ALL_BADGE_TEXT = ['text-red-700','text-amber-800','text-emerald-700','text-slate-700'];

        // ====== stats ======
        function updateStats(stats){
          if(!stats) return;
          const elOpen  = document.getElementById('statOpen');
          const elProg  = document.getElementById('statProgress');
          const elClose = document.getElementById('statClosedToday');
          if(elOpen)  elOpen.textContent  = stats.open ?? 0;
          if(elProg)  elProg.textContent  = stats.in_progress ?? 0;
          if(elClose) elClose.textContent = stats.closed_today ?? 0;
        }

        // ====== last update timestamp ======
        function updateLastUpdateTime(){
          const el = document.getElementById('lastUpdateTime');
          if(!el) return;
          const now = new Date();
          const formatter = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Jakarta',
            day: '2-digit', month: 'short', year: 'numeric',
            hour: '2-digit', minute: '2-digit', second: '2-digit'
          });
          el.textContent = formatter.format(now);
        }

        // ====== toast ======
        function showToast(message, type='danger'){
          const wrap = document.getElementById('toastWrap');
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
          }, 3500);
        }

        // ====== blink card ======
        function blinkCard(machineId){
          const card = document.getElementById('machine-' + machineId);
          if(!card) return;
          card.classList.add('andon-blink');
          setTimeout(() => card.classList.remove('andon-blink'), 3000);
        }

        // ====== main refresh ======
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

            const rows = Array.isArray(json.data) ? json.data : [];

            rows.forEach(m => {
              const card = document.getElementById('machine-' + m.id);
              if (!card) return;

              // ---- DETECT OPEN BARU / PERUBAHAN STATUS KE OPEN ----
              const old = prevStatus.get(m.id);
              const now = m.status;

              // trigger alert jika:
              // 1) sebelumnya tidak open, sekarang open
              if (old && old !== 'open' && now === 'open') {
                showToast(`Alarm Baru: <span class="font-bold">${m.code}</span> — ${m.name}`, 'danger');
                playAlarmOnce();
                blinkCard(m.id);
              }

              // simpan status terakhir
              prevStatus.set(m.id, now);

              // update href detail
              if (m.show_url) card.setAttribute('href', m.show_url);

              // badge
              const badge = card.querySelector('.machine-badge');
              if (badge) {
                badge.textContent = String(now || '').replaceAll('_', ' ').toUpperCase();
                const [bg, text] = statusToBadgeClass(now);
                setClasses(badge, [bg, text], [...ALL_BADGE_BG, ...ALL_BADGE_TEXT]);
              }

              // card bg/border
              const [bgCard, borderCard] = statusToCardClass(now);
              setClasses(card, [bgCard, borderCard], [...ALL_CARD_BG, ...ALL_CARD_BORDER]);

              // last alarm
              const last = card.querySelector('.machine-last-alarm');
              if (last) last.textContent = m.last_alarm ?? '-';

              // optional fields
              const loc = card.querySelector('.machine-location');
              if (loc) loc.textContent = m.location ?? '-';

              const dev = card.querySelector('.machine-device');
              if (dev) dev.textContent = m.esp_device_id ?? '-';

              const uid = card.querySelector('.machine-uid');
              if (uid) uid.textContent = m.nfc_uid ?? '-';
            });

          } catch (e) {}
        }

        // init baseline: ambil status awal dari badge HTML supaya tidak toast saat load
        document.querySelectorAll('[data-machine-id]').forEach(el => {
          const id = parseInt(el.getAttribute('data-machine-id'), 10);
          const badge = el.querySelector('.machine-badge');
          if (!badge || !Number.isFinite(id)) return;
          const statusText = (badge.textContent || '').trim().toLowerCase().replaceAll(' ', '_');
          prevStatus.set(id, statusText);
        });

        updateLastUpdateTime();
        refresh();
        setInterval(refresh, INTERVAL_MS);
      })();
    </script>

  </div>
</x-app-layout>
