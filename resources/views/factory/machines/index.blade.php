{{-- resources/views/admin/dashboard.blade.php --}}
<x-app-layout>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10 space-y-6">

    {{-- ===================== HERO (GRADIENT) ===================== --}}
    <div class="mt-2 rounded-3xl bg-gradient-to-r from-blue-950 to-blue-800 text-white px-6 py-6 sm:px-8">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

        {{-- LEFT --}}
        <div>
          <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Machine Panel</h1>
          <p class="text-blue-100/90 text-sm mt-1">APP Teknik • Monitoring</p>
        </div>

        {{-- RIGHT --}}
        <div class="flex flex-wrap items-center gap-3 justify-start lg:justify-end">

          {{-- Last Update --}}
          <div class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-xs backdrop-blur-sm">
            <svg class="h-4 w-4 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2" />
            </svg>
            <span>Last update:</span>
            <span id="lastUpdateTime" class="font-semibold text-white">-</span>
          </div>

          {{-- Sound --}}
          <button id="btnEnableSound" type="button"
                  class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-xs font-semibold hover:bg-white/15">
            🔊 Enable Sound
          </button>

          <span id="soundStatus"
                class="inline-flex items-center gap-2 rounded-xl bg-black/20 px-3 py-2 text-xs font-semibold">
            <span class="h-2 w-2 rounded-full bg-white/50"></span>
            Sound: OFF
          </span>

          <button id="btnOpenCreateMachine"
                  class="inline-flex items-center gap-2 rounded-xl bg-white/10 border border-white/20 px-4 py-2 text-sm font-semibold hover:bg-white/15">
            + Tambah Mesin
          </button>
        </div>
      </div>
    </div>

    {{-- ===================== STATS ===================== --}}
    @php
      $totalMesin   = $stats['total_mesin'] ?? 0;
      $mesinAktif   = $stats['mesin_aktif'] ?? 0;
      $issueOpen    = $stats['issue_open'] ?? 0;
      $issueProg    = $stats['issue_in_progress'] ?? 0;
      $issueClosed  = $stats['issue_closed'] ?? 0;
    @endphp

    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4">

      {{-- TOTAL --}}
      <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 p-3 sm:p-5 shadow-sm">
        <p class="text-[10px] sm:text-xs font-extrabold text-slate-500 uppercase tracking-wide">Total Mesin</p>
        <p id="statTotalMesin" class="mt-1 sm:mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900 leading-none">
          {{ $totalMesin }}
        </p>
        <p class="mt-1 sm:mt-2 text-[11px] sm:text-sm text-slate-500 leading-snug">
          Master terdaftar
        </p>
      </div>

      {{-- AKTIF --}}
      <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 p-3 sm:p-5 shadow-sm">
        <p class="text-[10px] sm:text-xs font-extrabold text-slate-500 uppercase tracking-wide">Mesin Aktif</p>
        <p id="statMesinAktif" class="mt-1 sm:mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900 leading-none">
          {{ $mesinAktif }}
        </p>
        <p class="mt-1 sm:mt-2 text-[11px] sm:text-sm text-slate-500 leading-snug">
          Status aktif
        </p>
      </div>

      {{-- OPEN --}}
      <div class="bg-red-50 rounded-2xl sm:rounded-3xl border border-red-200 p-3 sm:p-5 shadow-sm">
        <p class="text-[10px] sm:text-xs font-extrabold text-red-700 uppercase tracking-wide">Issue Open</p>
        <p id="statOpen" class="mt-1 sm:mt-2 text-2xl sm:text-3xl font-extrabold text-red-900 leading-none">
          {{ $issueOpen }}
        </p>
        <p class="mt-1 sm:mt-2 text-[11px] sm:text-sm text-red-700/80 leading-snug">
          Kendala aktif
        </p>
      </div>

      {{-- PROGRESS --}}
      <div class="bg-amber-50 rounded-2xl sm:rounded-3xl border border-amber-200 p-3 sm:p-5 shadow-sm">
        <p class="text-[10px] sm:text-xs font-extrabold text-amber-800 uppercase tracking-wide">In Progress</p>
        <p id="statProgress" class="mt-1 sm:mt-2 text-2xl sm:text-3xl font-extrabold text-amber-900 leading-none">
          {{ $issueProg }}
        </p>
        <p class="mt-1 sm:mt-2 text-[11px] sm:text-sm text-amber-700/80 leading-snug">
          Dikerjakan
        </p>
      </div>

      {{-- CLOSED --}}
      <div class="bg-emerald-50 rounded-2xl sm:rounded-3xl border border-emerald-200 p-3 sm:p-5 shadow-sm">
        <p class="text-[10px] sm:text-xs font-extrabold text-emerald-700 uppercase tracking-wide">Closed</p>
        <p id="statClosed" class="mt-1 sm:mt-2 text-2xl sm:text-3xl font-extrabold text-emerald-900 leading-none">
          {{ $issueClosed }}
        </p>
        <p class="mt-1 sm:mt-2 text-[11px] sm:text-sm text-emerald-700/80 leading-snug">
          Selesai
        </p>
      </div>

    </div>

    {{-- ===================== LIST MESIN (ANDON) ===================== --}}
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="p-6 sm:p-7">

        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
          <div>
            <h2 class="text-lg font-extrabold text-slate-900">Daftar Mesin (Andon)</h2>
            <p class="text-sm text-slate-500 mt-1">
              Online/offline, alarm state, running time, dan ticket aktif. Klik kartu untuk detail.
            </p>
            <p class="text-xs text-slate-400 mt-1">Auto-refresh setiap 5 detik (tanpa reload).</p>
          </div>

          <form method="GET" class="w-full lg:w-[440px]">
            <div class="flex gap-2">
              <input type="text"
                     name="q"
                     value="{{ $q ?? request('q') }}"
                     placeholder="Cari mesin (kode/nama/lokasi)..."
                     class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500/30"/>
              <button class="rounded-2xl bg-blue-900 text-white px-5 py-3 text-sm font-extrabold hover:bg-blue-800">
                Cari
              </button>
            </div>
          </form>
        </div>

        {{-- Toast --}}
        <div id="toastWrap" class="fixed top-20 right-4 z-50 space-y-2"></div>

        <style>
          @keyframes andonBlink { 0%,100%{transform:scale(1)} 50%{transform:scale(1.01)} }
          .andon-blink { animation: andonBlink .6s ease-in-out infinite; box-shadow: 0 0 0 6px rgba(239, 68, 68, 0.12); }
        </style>

        <div id="machinesGrid" class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          @forelse($machines as $m)
            @php
              $status   = $m->status ?? 'idle';
              $isOnline = (bool)($m->is_online ?? false);
              $alarmOn  = (bool)($m->alarm_on ?? false) || ($status === 'open');
              $runText  = $m->run_time ?? null;

              $tint = ($alarmOn || $status === 'open')
                ? 'bg-red-50 border-red-200'
                : (($status === 'in_progress')
                    ? 'bg-amber-50 border-amber-200'
                    : 'bg-white border-slate-200');

              $badgeAlarm  = $alarmOn  ? 'bg-red-600 text-white' : 'bg-slate-100 text-slate-700';

              $badgeStatus = match($status){
                'open'        => 'bg-red-100 text-red-700',
                'in_progress' => 'bg-amber-100 text-amber-800',
                'closed'      => 'bg-emerald-100 text-emerald-700',
                default       => 'bg-slate-100 text-slate-700'
              };

              $statusLabel = strtoupper(str_replace('_',' ', $status));
            @endphp

            <div id="machine-{{ $m->id }}"
                 data-machine-id="{{ $m->id }}"
                 data-detail-url="{{ route('admin.factory.machines.detail', $m) }}"
                 class="machine-card rounded-3xl border {{ $tint }} p-5 shadow-sm hover:shadow-md transition cursor-pointer">

              <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                  <div class="text-xs text-slate-500 font-extrabold tracking-widest machine-code">
                    {{ $m->code }}
                  </div>
                  <div class="text-lg font-extrabold text-slate-900 mt-1 truncate machine-name">
                    {{ $m->name }}
                  </div>
                  <div class="text-xs text-slate-500 mt-1 truncate machine-location">
                    {{ $m->location ?? 'CV Asia' }}
                  </div>
                </div>

                <div class="flex flex-col items-end gap-2 shrink-0">

                  <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-extrabold {{ $badgeAlarm }} machine-alarm">
                    ALARM: {{ $alarmOn ? 'ON' : 'OFF' }}
                  </span>

                  <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-extrabold {{ $badgeStatus }} machine-badge">
                    {{ $statusLabel }}
                  </span>

                  <span class="machine-run inline-flex items-center px-3 py-1 rounded-full text-[11px] font-extrabold bg-rose-100 text-rose-700 {{ $runText ? '' : 'hidden' }}">
                    RUN: {{ $runText }}
                  </span>
                </div>
              </div>

              <div class="mt-4 text-xs text-slate-500 space-y-1">
                <div>Device ID: <span class="font-semibold text-slate-700 machine-device">{{ $m->esp_device_id ?? '-' }}</span></div>
                <div>NFC UID: <span class="font-mono text-slate-700 machine-uid">{{ $m->nfc_uid ?? '-' }}</span></div>
                <div>Last Alarm: <span class="text-slate-700 machine-last-alarm">{{ $m->last_alarm ?? '-' }}</span></div>
              </div>

            </div>
          @empty
            <div class="col-span-full text-center py-16 text-slate-500">
              Belum ada mesin terdaftar.
            </div>
          @endforelse
        </div>

        {{-- Pagination --}}
        @if ($machines->hasPages())
          <div class="mt-8 flex items-center justify-center">
            <nav class="inline-flex items-center gap-2" aria-label="Pagination">
              @if ($machines->onFirstPage())
                <span class="inline-flex items-center justify-center h-10 w-10 rounded-xl border border-slate-200 bg-slate-50 text-slate-300 cursor-not-allowed">‹</span>
              @else
                <a href="{{ $machines->previousPageUrl() }}"
                   class="inline-flex items-center justify-center h-10 w-10 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50">‹</a>
              @endif

              <div class="inline-flex items-center rounded-xl border border-slate-200 bg-white overflow-hidden">
                @foreach ($machines->getUrlRange(1, $machines->lastPage()) as $page => $url)
                  @if ($page == $machines->currentPage())
                    <span class="h-10 min-w-[40px] px-3 inline-flex items-center justify-center text-sm font-extrabold bg-slate-900 text-white">{{ $page }}</span>
                  @else
                    <a href="{{ $url }}"
                       class="h-10 min-w-[40px] px-3 inline-flex items-center justify-center text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ $page }}</a>
                  @endif
                @endforeach
              </div>

              @if ($machines->hasMorePages())
                <a href="{{ $machines->nextPageUrl() }}"
                   class="inline-flex items-center justify-center h-10 w-10 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50">›</a>
              @else
                <span class="inline-flex items-center justify-center h-10 w-10 rounded-xl border border-slate-200 bg-slate-50 text-slate-300 cursor-not-allowed">›</span>
              @endif
            </nav>
          </div>
        @endif

      </div>
    </div>

    {{-- ===================== MODAL CREATE MESIN ===================== --}}
    <div id="machineCreateModal" class="fixed inset-0 z-50 hidden" aria-hidden="true">
      <div data-mcm-close class="absolute inset-0 bg-slate-900/50"></div>

      <div class="relative min-h-full flex items-center justify-center p-4">
        <div class="w-full max-w-2xl rounded-3xl bg-white shadow-xl border border-slate-200 overflow-hidden">
          <div class="p-6 border-b border-slate-100 flex items-start justify-between gap-4">
            <div>
              <h2 class="text-xl font-extrabold text-slate-900">Tambah Mesin Baru</h2>
              <p class="text-sm text-slate-500 mt-1">Isi data mesin untuk Andon System.</p>
            </div>

            <button type="button" data-mcm-close
                    class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold hover:bg-slate-50">
              Tutup
            </button>
          </div>

          <div class="p-6">
            <p id="mcmError" class="hidden mb-4 text-sm font-semibold text-rose-700"></p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <div class="text-sm text-slate-600 font-semibold">Kode</div>
                <input id="mcmCode" type="text"
                       class="mt-1 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold focus:ring-2 focus:ring-blue-500/20"
                       placeholder="A-1 / B-2 / ..." />
              </div>

              <div>
                <div class="text-sm text-slate-600 font-semibold">Status</div>
                <select id="mcmStatus"
                        class="mt-1 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm font-bold focus:ring-2 focus:ring-blue-500/20">
                  <option value="idle">IDLE</option>
                  <option value="open">OPEN</option>
                  <option value="in_progress">IN PROGRESS</option>
                  <option value="closed">CLOSED</option>
                </select>
              </div>

              <div class="sm:col-span-2">
                <div class="text-sm text-slate-600 font-semibold">Nama Mesin</div>
                <input id="mcmName" type="text"
                       class="mt-1 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold focus:ring-2 focus:ring-blue-500/20"
                       placeholder="SIKA / MEPER / SMC ..." />
              </div>

              <div class="sm:col-span-2">
                <div class="text-sm text-slate-600 font-semibold">Lokasi (opsional)</div>
                <input id="mcmLocation" type="text"
                       class="mt-1 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold focus:ring-2 focus:ring-blue-500/20"
                       placeholder="CV Asia / Line A / ..." />
              </div>

              <div>
                <div class="text-sm text-slate-600 font-semibold">ESP Device ID</div>
                <input id="mcmEsp" type="text"
                       class="mt-1 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold focus:ring-2 focus:ring-blue-500/20"
                       placeholder="DEV-001 / esp_a1 ..." />
              </div>

              <div>
                <div class="text-sm text-slate-600 font-semibold">NFC UID</div>
                <input id="mcmUid" type="text"
                       class="mt-1 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm font-mono font-semibold focus:ring-2 focus:ring-blue-500/20"
                       placeholder="04A1B2C3..." />
              </div>

                <div class="sm:col-span-2">
                  <label class="inline-flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <input id="mcmIsActive" type="checkbox" class="rounded border-slate-300" checked>
                    <span class="text-sm font-semibold text-slate-700">Active</span>
                  </label>
                </div>

            </div>

            <div class="mt-6 flex items-center justify-end gap-2">
              <button type="button" data-mcm-close
                      class="rounded-2xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-extrabold hover:bg-slate-50">
                Batal
              </button>

              <button id="mcmBtnSave" type="button"
                      class="rounded-2xl bg-slate-900 text-white px-6 py-2.5 text-sm font-extrabold hover:bg-slate-800">
                Simpan
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- ===================== MODAL DETAIL MESIN (SATU SAJA) ===================== --}}
    <div id="machineDetailModal" class="fixed inset-0 z-50 hidden" aria-hidden="true">
      <div data-mdm-close class="absolute inset-0 bg-slate-900/50"></div>

      <div class="relative min-h-full flex items-center justify-center p-4">
        <div class="w-full max-w-4xl rounded-3xl bg-white shadow-xl border border-slate-200 overflow-hidden">

          {{-- ✅ HEADER: dibuat aman untuk HP (wrap + scroll horizontal) --}}
          <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div class="min-w-0">
              <div id="mdmCode" class="text-xl text-slate-500 uppercase tracking-wide">-</div>
              <h2 id="mdmName" class="text-2xl font-extrabold text-slate-900 mt-1">-</h2>
              <p id="mdmLocation" class="text-sm text-slate-500">-</p>
            </div>

            {{-- ✅ buttons: wrap + overflow-x-auto biar ga ketutup di HP --}}
            <div class="w-full sm:w-auto">
              <div class="flex items-center gap-2 flex-nowrap overflow-x-auto pb-1 -mb-1 justify-start sm:justify-end">
                <button id="mdmBtnEdit" type="button"
                        class="shrink-0 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-extrabold hover:bg-slate-50">
                  ✏️ Edit
                </button>

                <button id="mdmBtnCancel" type="button"
                        class="shrink-0 hidden rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-extrabold hover:bg-slate-50">
                  Batal
                </button>

                <button id="mdmBtnSave" type="button"
                        class="shrink-0 hidden rounded-xl bg-slate-900 text-white px-4 py-2 text-sm font-extrabold hover:bg-slate-800">
                  Simpan
                </button>

                <button id="mdmBtnClose" type="button"
                        class="shrink-0 hidden rounded-xl bg-emerald-600 text-white px-4 py-2 text-sm font-bold hover:bg-emerald-700">
                  CLOSE
                </button>

                <button type="button" data-mdm-close
                        class="shrink-0 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold hover:bg-slate-50">
                  Tutup
                </button>
              </div>
            </div>
          </div>

          <div class="p-5 sm:p-6 space-y-6 max-h-[75vh] overflow-y-auto">

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
              <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div>
                  <div class="text-sm text-slate-500">Status Saat Ini</div>

                  <div id="mdmViewStatus" class="mt-2">
                    <span id="mdmStatusBadge"
                          class="px-4 py-2 rounded-full text-sm font-bold bg-slate-100 text-slate-700">-</span>
                  </div>

                  <div id="mdmEditStatus" class="mt-2 hidden">
                    <select id="mdmStatusSelect"
                            class="w-full sm:w-auto rounded-2xl border border-slate-200 px-4 py-2 text-sm font-bold focus:ring-2 focus:ring-blue-500/20">
                      <option value="idle">IDLE</option>
                      <option value="open">OPEN</option>
                      <option value="in_progress">IN PROGRESS</option>
                      <option value="closed">CLOSED</option>
                    </select>
                  </div>
                </div>

                <div class="text-left sm:text-right text-sm text-slate-500">
                  <div>Device ID</div>
                  <div id="mdmDeviceId" class="font-semibold text-slate-700">-</div>

                  <input id="mdmDeviceIdInput" type="text"
                         class="hidden mt-1 w-full sm:w-64 max-w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 focus:ring-2 focus:ring-blue-500/20"
                         placeholder="DEV-..." />
                </div>
              </div>

              <div class="mt-6 text-sm text-slate-500">
                NFC UID:
                <div id="mdmUid" class="font-mono text-slate-700 mt-1">-</div>

                <input id="mdmUidInput" type="text"
                       class="hidden mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm font-mono text-slate-700 focus:ring-2 focus:ring-blue-500/20"
                       placeholder="UID-..." />
              </div>

              <div id="mdmEditExtra" class="hidden mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <div class="text-sm text-slate-500">Nama Mesin</div>
                  <input id="mdmNameInput" type="text"
                         class="mt-1 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 focus:ring-2 focus:ring-blue-500/20"
                         placeholder="Nama mesin..." />
                </div>
                <div>
                  <div class="text-sm text-slate-500">Lokasi</div>
                  <input id="mdmLocationInput" type="text"
                         class="mt-1 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 focus:ring-2 focus:ring-blue-500/20"
                         placeholder="Lokasi..." />
                </div>
              </div>

              <p id="mdmEditError" class="hidden mt-4 text-sm font-semibold text-rose-700"></p>
            </div>

            {{-- ================= RIWAYAT ALARM ================= --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
              <h3 class="text-lg font-bold text-slate-900 mb-4">Riwayat Alarm</h3>

              {{-- ✅ MOBILE VIEW (cards) --}}
              <div class="sm:hidden space-y-3" id="mdmAlarmMobile">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-500">
                  Loading...
                </div>
              </div>

              {{-- ✅ DESKTOP VIEW (table) --}}
              <div class="hidden sm:block overflow-x-auto max-h-72">
                <table class="min-w-[760px] w-full text-sm">
                  <thead class="text-slate-500 border-b sticky top-0 bg-white">
                    <tr>
                      <th class="text-left py-2 pr-4">Opened</th>
                      <th class="text-left py-2 pr-4">Status</th>
                      <th class="text-left py-2 pr-4">Handled By</th>
                      <th class="text-left py-2 pr-4">In Progress</th>
                      <th class="text-left py-2">Closed</th>
                    </tr>
                  </thead>

                  <tbody id="mdmAlarmTbody" class="divide-y">
                    <tr>
                      <td colspan="5" class="py-4 text-center text-slate-500">Loading...</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            {{-- ACTIONS (BOTTOM) --}}
            <div class="flex items-center justify-between gap-2">
              <button id="mdmBtnDelete" type="button"
                      class="rounded-xl border border-rose-200 bg-rose-50 text-rose-700 px-5 py-2 text-sm font-extrabold hover:bg-rose-100">
                🗑 Delete
              </button>

              <div class="text-xs text-slate-400">
                Hapus mesin akan menghapus data master mesin (pastikan tidak dipakai).
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

    {{-- ===================== SCRIPTS: FEED + REFRESH HANDLER ===================== --}}
    <script>
      (function () {
        const FEED_URL = "{{ route('admin.factory.machines.feed') }}";
        const INTERVAL_MS = 5000;

        const prevStatus = new Map();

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
          }catch(e){}
        }

        document.getElementById('btnEnableSound')?.addEventListener('click', async () => {
          setSoundEnabled(true);
          window.showToast?.('Sound enabled ✅', 'info');

          try{
            initAudio();
            alarmAudio.volume = 0.05;
            await alarmAudio.play();
            alarmAudio.pause();
            alarmAudio.currentTime = 0;
            alarmAudio.volume = 1.0;
          }catch(e){}
        });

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

        // ✅ export supaya bisa dipakai script lain (delete/create)
        window.showToast = showToast;

        function blinkCard(machineId){
          const card = document.getElementById('machine-' + machineId);
          if(!card) return;
          card.classList.add('andon-blink');
          setTimeout(() => card.classList.remove('andon-blink'), 3000);
        }

        function updateStats(stats){
          if(!stats) return;

          const elTotal = document.getElementById('statTotalMesin');
          const elAktif = document.getElementById('statMesinAktif');
          const elOpen  = document.getElementById('statOpen');
          const elProg  = document.getElementById('statProgress');
          const elClose = document.getElementById('statClosed');

          if(elTotal) elTotal.textContent = stats.total_mesin ?? 0;
          if(elAktif) elAktif.textContent = stats.mesin_aktif ?? 0;
          if(elOpen)  elOpen.textContent  = stats.issue_open ?? 0;
          if(elProg)  elProg.textContent  = stats.issue_in_progress ?? 0;
          if(elClose) elClose.textContent = stats.issue_closed ?? 0;
        }

        const setClasses = (el, addList, removeList) => {
          removeList.forEach(c => el.classList.remove(c));
          addList.forEach(c => el.classList.add(c));
        };

        const ALL_CARD   = [
          'bg-red-50','border-red-200',
          'bg-amber-50','border-amber-200',
          'bg-white','border-slate-200'
        ];
        const ALL_ALARM  = ['bg-red-600','text-white','bg-slate-100','text-slate-700'];
        const ALL_STATUS = ['bg-red-100','text-red-700','bg-amber-100','text-amber-800','bg-emerald-100','text-emerald-700','bg-slate-100','text-slate-700'];

        async function refresh() {
          try {
            const url = FEED_URL + window.location.search;
            const res = await fetch(url, {
              headers: { 'Accept': 'application/json' },
              credentials: 'same-origin'
            });
            if (!res.ok) return;

            const json = await res.json().catch(()=>null);
            if (!json || !json.ok) return;

            updateStats(json.stats);
            updateLastUpdateTime();

            const rows = Array.isArray(json.data) ? json.data : [];

            rows.forEach(m => {
              const card = document.getElementById('machine-' + m.id);
              if (!card) return;

                // ✅ re-order DOM sesuai urutan rows (OPEN dulu, lalu last_alarm terbaru)
                const grid = document.getElementById('machinesGrid');
                if(grid){
                  rows.forEach(m => {
                    const card = document.getElementById('machine-' + m.id);
                    if(card) grid.appendChild(card); // appendChild memindahkan ke urutan akhir sesuai loop
                  });
                }

              const old = prevStatus.get(m.id);
              const now = m.status;

              if (old && old !== 'open' && now === 'open') {
                window.showToast?.(`Alarm Baru: <span class="font-bold">${m.code}</span> — ${m.name}`, 'danger');
                playAlarmOnce();
                blinkCard(m.id);
              }
              prevStatus.set(m.id, now);

              let tint = ['bg-white','border-slate-200'];
              if (m.alarm_on || now === 'open') {
                tint = ['bg-red-50','border-red-200'];
              } else if (now === 'in_progress') {
                tint = ['bg-amber-50','border-amber-200'];
              }
              setClasses(card, tint, ALL_CARD);

              const alarm = card.querySelector('.machine-alarm');
              if (alarm) {
                const alarmOn = !!m.alarm_on || now === 'open';
                alarm.textContent = 'ALARM: ' + (alarmOn ? 'ON' : 'OFF');
                const cls = alarmOn ? ['bg-red-600','text-white'] : ['bg-slate-100','text-slate-700'];
                setClasses(alarm, cls, ALL_ALARM);
              }

              const badge = card.querySelector('.machine-badge');
              if (badge) {
                const label = String(now || '').replaceAll('_',' ').toUpperCase();
                badge.textContent = label;

                let cls = ['bg-slate-100','text-slate-700'];
                if (now === 'open') cls = ['bg-red-100','text-red-700'];
                if (now === 'in_progress') cls = ['bg-amber-100','text-amber-800'];
                if (now === 'closed') cls = ['bg-emerald-100','text-emerald-700'];
                setClasses(badge, cls, ALL_STATUS);
              }

              const run = card.querySelector('.machine-run');
              if (run) {
                if (m.run_time) {
                  run.classList.remove('hidden');
                  run.textContent = 'RUN: ' + m.run_time;
                } else {
                  run.classList.add('hidden');
                }
              }

              const last = card.querySelector('.machine-last-alarm');
              if (last) last.textContent = m.last_alarm ?? '-';

              const loc = card.querySelector('.machine-location');
              if (loc) loc.textContent = m.location ?? '-';

              const dev = card.querySelector('.machine-device');
              if (dev) dev.textContent = m.esp_device_id ?? '-';

              const uid = card.querySelector('.machine-uid');
              if (uid) uid.textContent = m.nfc_uid ?? '-';
            });



          } catch (e) {}
        }

        document.querySelectorAll('[data-machine-id]').forEach(el => {
          const id = parseInt(el.getAttribute('data-machine-id'), 10);
          const badge = el.querySelector('.machine-badge');
          if (!badge || !Number.isFinite(id)) return;
          const statusText = (badge.textContent || '').trim().toLowerCase().replaceAll(' ', '_');
          prevStatus.set(id, statusText);
        });

        window._andonRefresh = refresh;

        updateLastUpdateTime();
        refresh();

        if (window._andonInterval) clearInterval(window._andonInterval);
        window._andonInterval = setInterval(refresh, INTERVAL_MS);
      })();
    </script>

    <script>
      (function () {
        const RELOAD_MS = 10000;

        setInterval(() => {
          const mdmOpen = !document.getElementById('machineDetailModal')?.classList.contains('hidden');
          const mcmOpen = !document.getElementById('machineCreateModal')?.classList.contains('hidden');

          if (mdmOpen || mcmOpen) return;
          window.location.reload();
        }, RELOAD_MS);
      })();
    </script>

    {{-- ===================== SCRIPTS: DETAIL MODAL (LOAD + EDIT + CLOSE) ===================== --}}
    <script>
      (function(){
        const modal = document.getElementById('machineDetailModal');

        const elCode = document.getElementById('mdmCode');
        const elName = document.getElementById('mdmName');
        const elLoc  = document.getElementById('mdmLocation');

        const elBadge = document.getElementById('mdmStatusBadge');
        const elDev   = document.getElementById('mdmDeviceId');
        const elUid   = document.getElementById('mdmUid');

        const tbody   = document.getElementById('mdmAlarmTbody');
        const mobileWrap = document.getElementById('mdmAlarmMobile');

        // edit controls
        const btnEdit   = document.getElementById('mdmBtnEdit');
        const btnCancel = document.getElementById('mdmBtnCancel');
        const btnSave   = document.getElementById('mdmBtnSave');
        const btnClose  = document.getElementById('mdmBtnClose');
        const btnDelete = document.getElementById('mdmBtnDelete');

        const viewStatus = document.getElementById('mdmViewStatus');
        const editStatus = document.getElementById('mdmEditStatus');
        const editExtra  = document.getElementById('mdmEditExtra');
        const errEdit    = document.getElementById('mdmEditError');

        const inStatus   = document.getElementById('mdmStatusSelect');
        const inDev      = document.getElementById('mdmDeviceIdInput');
        const inUid      = document.getElementById('mdmUidInput');
        const inName     = document.getElementById('mdmNameInput');
        const inLoc      = document.getElementById('mdmLocationInput');

        let current = {
          detailUrl: null,
          updateUrl: null,
          closeUrl: null,
          machineId: null,
          canClose: false,
          destroyUrl: null,
        };

        let isEdit = false;

        const badgeClass = (status) => {
          switch(status){
            case 'open': return 'bg-red-100 text-red-700';
            case 'in_progress': return 'bg-amber-100 text-amber-800';
            case 'closed': return 'bg-emerald-100 text-emerald-700';
            default: return 'bg-slate-100 text-slate-700';
          }
        };

        function setEditMode(v){
          isEdit = !!v;

          btnEdit?.classList.toggle('hidden', isEdit);
          btnCancel?.classList.toggle('hidden', !isEdit);
          btnSave?.classList.toggle('hidden', !isEdit);
          btnDelete?.classList.toggle('hidden', isEdit);

          viewStatus?.classList.toggle('hidden', isEdit);
          editStatus?.classList.toggle('hidden', !isEdit);

          if(inDev) inDev.classList.toggle('hidden', !isEdit);
          if(elDev) elDev.classList.toggle('hidden', isEdit);

          if(inUid) inUid.classList.toggle('hidden', !isEdit);
          if(elUid) elUid.classList.toggle('hidden', isEdit);

          editExtra?.classList.toggle('hidden', !isEdit);

          if(errEdit){
            errEdit.classList.add('hidden');
            errEdit.textContent = '';
          }
        }

        function openModal(){
          modal?.classList.remove('hidden');
          modal?.setAttribute('aria-hidden','false');
          document.body.classList.add('overflow-hidden');
        }

        function closeModal(){
          modal?.classList.add('hidden');
          modal?.setAttribute('aria-hidden','true');
          document.body.classList.remove('overflow-hidden');
          setEditMode(false);
        }

        document.querySelectorAll('[data-mdm-close]').forEach(el => {
          el.addEventListener('click', closeModal);
        });

        document.addEventListener('keydown', (e) => {
          if(e.key === 'Escape') closeModal();
        });

        btnEdit?.addEventListener('click', () => setEditMode(true));
        btnCancel?.addEventListener('click', () => setEditMode(false));

        function setCloseButton(){
          if(!btnClose) return;
          if(current.canClose && current.closeUrl){
            btnClose.classList.remove('hidden');
          }else{
            btnClose.classList.add('hidden');
          }
        }

        function renderAlarmsMobile(alarms){
          if(!mobileWrap) return;

          if(!alarms || alarms.length === 0){
            mobileWrap.innerHTML = `
              <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-500">
                Belum ada riwayat alarm.
              </div>
            `;
            return;
          }

          mobileWrap.innerHTML = alarms.map(a => `
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
              <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                  <div class="text-xs text-slate-500">Opened</div>
                  <div class="text-sm font-bold text-slate-900">${a.opened_at ?? '-'}</div>
                </div>
                <div class="shrink-0">
                  <span class="inline-flex items-center rounded-full bg-slate-900 text-white px-3 py-1 text-xs font-bold">
                    ${a.status ?? '-'}
                  </span>
                </div>
              </div>

              <div class="mt-3 grid grid-cols-1 gap-2 text-sm">
                <div class="flex items-center justify-between gap-3">
                  <span class="text-slate-500">Handled By</span>
                  <span class="font-semibold text-slate-800">${a.handled_by_role ?? '-'}</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                  <span class="text-slate-500">In Progress</span>
                  <span class="font-semibold text-slate-800">${a.in_progress_at ?? '-'}</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                  <span class="text-slate-500">Closed</span>
                  <span class="font-semibold text-slate-800">${a.closed_at ?? '-'}</span>
                </div>
              </div>
            </div>
          `).join('');
        }

        async function loadDetail(url){
          current.detailUrl = url;
          setEditMode(false);

          if(tbody){
            tbody.innerHTML = `<tr><td colspan="5" class="py-4 text-center text-slate-500">Loading...</td></tr>`;
          }
          if(mobileWrap){
            mobileWrap.innerHTML = `<div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-500">Loading...</div>`;
          }

          try{
            const res = await fetch(url, {
              headers: { 'Accept': 'application/json' },
              credentials: 'same-origin'
            });

            const rawText = await res.text();
            let json = null;
            try { json = JSON.parse(rawText); } catch(e){}

            if(!res.ok){
              throw new Error(`HTTP ${res.status} • ${rawText?.slice(0,180) || 'error'}`);
            }
            if(!json || !json.ok){
              throw new Error(`JSON not ok • ${rawText?.slice(0,180) || 'no body'}`);
            }

            const m = json.machine || {};
            const alarms = Array.isArray(json.alarms) ? json.alarms : [];

            current.updateUrl = m.update_url || null;
            current.closeUrl  = m.close_url || null;
            current.machineId = m.id || null;
            current.canClose  = !!m.can_close;
            current.destroyUrl = m.destroy_url || null;

            if(elCode) elCode.textContent = m.code ?? '-';
            if(elName) elName.textContent = m.name ?? '-';
            if(elLoc)  elLoc.textContent  = m.location ?? '-';

            if(elDev) elDev.textContent = m.esp_device_id ?? '-';
            if(elUid) elUid.textContent = m.nfc_uid ?? '-';

            if(elBadge){
              elBadge.textContent = m.status_label ?? '-';
              elBadge.className = `px-4 py-2 rounded-full text-sm font-bold ${badgeClass(m.status)}`;
            }

            if(inStatus) inStatus.value = m.status ?? 'idle';
            if(inDev) inDev.value = m.esp_device_id ?? '';
            if(inUid) inUid.value = m.nfc_uid ?? '';
            if(inName) inName.value = m.name ?? '';
            if(inLoc) inLoc.value = m.location ?? '';

            setCloseButton();

            // desktop table
            if(tbody){
              if(alarms.length === 0){
                tbody.innerHTML = `<tr><td colspan="5" class="py-4 text-center text-slate-500">Belum ada riwayat alarm.</td></tr>`;
              }else{
                tbody.innerHTML = alarms.map(a => `
                  <tr>
                    <td class="py-2 pr-4 whitespace-nowrap">${a.opened_at ?? '-'}</td>
                    <td class="py-2 pr-4 font-semibold whitespace-nowrap">${a.status ?? '-'}</td>
                    <td class="py-2 pr-4 whitespace-nowrap">${a.handled_by_role ?? '-'}</td>
                    <td class="py-2 pr-4 whitespace-nowrap">${a.in_progress_at ?? '-'}</td>
                    <td class="py-2 whitespace-nowrap">${a.closed_at ?? '-'}</td>
                  </tr>
                `).join('');
              }
            }

            // mobile cards
            renderAlarmsMobile(alarms);

            openModal();

          }catch(e){
            if(tbody){
              tbody.innerHTML = `<tr><td colspan="5" class="py-4 text-center text-rose-700">Gagal load detail: ${String(e.message || e).slice(0,180)}</td></tr>`;
            }
            if(mobileWrap){
              mobileWrap.innerHTML = `<div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">Gagal load detail: ${String(e.message || e).slice(0,180)}</div>`;
            }
            openModal();
          }
        }

        document.addEventListener('click', (e) => {
          const card = e.target.closest('.machine-card');
          if(!card) return;
          if(e.target.closest('button, a, form, input, select, textarea')) return;

          const url = card.getAttribute('data-detail-url');
          if(!url) return;

          e.preventDefault();
          loadDetail(url);
        });

        // SAVE (PUT)
        btnSave?.addEventListener('click', async () => {
          if(!current.updateUrl) return;

          const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

          const payload = {
            name: (inName?.value || '').trim(),
            location: (inLoc?.value || '').trim(),
            esp_device_id: (inDev?.value || '').trim(),
            nfc_uid: (inUid?.value || '').trim(),
            status: inStatus?.value || 'idle',
          };

          try{
            if(errEdit){ errEdit.classList.add('hidden'); errEdit.textContent=''; }
            btnSave.disabled = true;
            btnSave.textContent = 'Menyimpan...';

            const res = await fetch(current.updateUrl, {
              method: 'POST',
              headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
              },
              credentials: 'same-origin',
              body: JSON.stringify({ ...payload, _method: 'PUT' })
            });

            const json = await res.json().catch(()=>null);
            if(!res.ok || !json || !json.ok){
              const msg = json?.message || `Gagal simpan (HTTP ${res.status})`;
              throw new Error(msg);
            }

            if(elName) elName.textContent = payload.name || '-';
            if(elLoc)  elLoc.textContent  = payload.location || '-';
            if(elDev)  elDev.textContent  = payload.esp_device_id || '-';
            if(elUid)  elUid.textContent  = payload.nfc_uid || '-';

            if(elBadge){
              const st = payload.status;
              elBadge.textContent = String(st).replaceAll('_',' ').toUpperCase();
              elBadge.className = `px-4 py-2 rounded-full text-sm font-bold ${badgeClass(st)}`;
            }

            setEditMode(false);

            if(typeof window._andonRefresh === 'function') window._andonRefresh();

          }catch(e){
            if(errEdit){
              errEdit.textContent = e.message || 'Gagal simpan.';
              errEdit.classList.remove('hidden');
            }
          }finally{
            btnSave.disabled = false;
            btnSave.textContent = 'Simpan';
          }
        });

        // CLOSE (AJAX)
        btnClose?.addEventListener('click', async () => {
          if(!current.closeUrl) return;

          const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

          try{
            btnClose.disabled = true;
            btnClose.textContent = 'Closing...';

            const res = await fetch(current.closeUrl, {
              method: 'POST',
              headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
              },
              credentials: 'same-origin',
            });

            const json = await res.json().catch(()=>null);
            if(!res.ok || !json || !json.ok){
              const msg = json?.message || `Gagal CLOSE (HTTP ${res.status})`;
              throw new Error(msg);
            }

            if(elBadge){
              elBadge.textContent = 'CLOSED';
              elBadge.className = `px-4 py-2 rounded-full text-sm font-bold ${badgeClass('closed')}`;
            }

            current.canClose = false;
            setCloseButton();

            if(typeof window._andonRefresh === 'function') window._andonRefresh();

          }catch(e){
            alert(e.message || 'Gagal CLOSE');
          }finally{
            btnClose.disabled = false;
            btnClose.textContent = 'CLOSE';
          }
        });

        btnDelete?.addEventListener('click', async () => {
          if(!current.destroyUrl || !current.machineId) return;

          const ok = confirm('Yakin mau hapus mesin ini? Tindakan ini tidak bisa dibatalkan.');
          if(!ok) return;

          const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

          try{
            btnDelete.disabled = true;
            btnDelete.textContent = 'Menghapus...';

            const res = await fetch(current.destroyUrl, {
              method: 'DELETE',
              headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
              },
              credentials: 'same-origin',
            });

            const json = await res.json().catch(()=>null);

            if(!res.ok || !json || !json.ok){
              const msg = json?.message || `Gagal hapus (HTTP ${res.status})`;
              throw new Error(msg);
            }

            const card = document.getElementById('machine-' + current.machineId);
            if(card) card.remove();

            closeModal();

            if(typeof window._andonRefresh === 'function') window._andonRefresh();

            window.showToast?.('Mesin berhasil dihapus ✅', 'info');

          }catch(e){
            alert(e.message || 'Gagal hapus mesin.');
          }finally{
            btnDelete.disabled = false;
            btnDelete.textContent = '🗑 Delete';
          }
        });

      })();
    </script>

    {{-- ===================== SCRIPTS: CREATE MODAL ===================== --}}
    <script>
      (function(){
        const modal = document.getElementById('machineCreateModal');
        const btnOpen = document.getElementById('btnOpenCreateMachine');

        const inIsActive = document.getElementById('mcmIsActive');
        const inCode = document.getElementById('mcmCode');
        const inName = document.getElementById('mcmName');
        const inLoc  = document.getElementById('mcmLocation');
        const inEsp  = document.getElementById('mcmEsp');
        const inUid  = document.getElementById('mcmUid');
        const inStatus = document.getElementById('mcmStatus');

        const btnSave = document.getElementById('mcmBtnSave');
        const elErr = document.getElementById('mcmError');

        const STORE_URL = "{{ route('admin.factory.machines.store') }}";

        function openModal(){
          modal?.classList.remove('hidden');
          modal?.setAttribute('aria-hidden','false');
          document.body.classList.add('overflow-hidden');
        }

        function closeModal(){
          modal?.classList.add('hidden');
          modal?.setAttribute('aria-hidden','true');
          document.body.classList.remove('overflow-hidden');
          if(elErr){ elErr.classList.add('hidden'); elErr.textContent=''; }
        }

        function resetForm(){
          if(inCode) inCode.value = '';
          if(inName) inName.value = '';
          if(inLoc)  inLoc.value  = '';
          if(inEsp)  inEsp.value  = '';
          if(inUid)  inUid.value  = '';
          if(inStatus) inStatus.value = 'idle';
          if(inIsActive) inIsActive.checked = true;
        }

        btnOpen?.addEventListener('click', () => {
          resetForm();
          openModal();
          setTimeout(()=>inCode?.focus(), 50);
        });

        document.querySelectorAll('[data-mcm-close]').forEach(el => {
          el.addEventListener('click', closeModal);
        });

        document.addEventListener('keydown', (e) => {
          if(e.key === 'Escape' && !modal?.classList.contains('hidden')) closeModal();
        });

        btnSave?.addEventListener('click', async () => {
          const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            const payload = {
              code: (inCode?.value || '').trim(),
              name: (inName?.value || '').trim(),
              location: (inLoc?.value || '').trim(),
              esp_device_id: (inEsp?.value || '').trim(),
              nfc_uid: (inUid?.value || '').trim(),
              status: inStatus?.value || 'idle',
              is_active: inIsActive?.checked ? 1 : 0,
            };

          try{
            if(elErr){ elErr.classList.add('hidden'); elErr.textContent=''; }
            btnSave.disabled = true;
            btnSave.textContent = 'Menyimpan...';

            const res = await fetch(STORE_URL, {
              method: 'POST',
              headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
              },
              credentials: 'same-origin',
              body: JSON.stringify(payload)
            });

            const json = await res.json().catch(()=>null);

            if(!res.ok || !json || !json.ok){
              const msg =
                json?.message ||
                (json?.errors ? Object.values(json.errors).flat().join(' • ') : null) ||
                `Gagal simpan (HTTP ${res.status})`;
              throw new Error(msg);
            }

            closeModal();

            window.showToast?.('Mesin berhasil ditambahkan ✅', 'info');

            if(typeof window._andonRefresh === 'function') window._andonRefresh();

          }catch(e){
            if(elErr){
              elErr.textContent = e.message || 'Gagal simpan.';
              elErr.classList.remove('hidden');
            }
          }finally{
            btnSave.disabled = false;
            btnSave.textContent = 'Simpan';
          }
        });
      })();
    </script>

  </div>
</x-app-layout>
