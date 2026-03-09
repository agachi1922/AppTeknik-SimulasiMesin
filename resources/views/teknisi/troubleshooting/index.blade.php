<x-app-layout>
  <div
    x-data="troubleshootModal()"
    x-cloak
    class="max-w-7xl mx-auto px-4 sm:px-6 py-2 space-y-6"
  >

    {{-- NOTIF (session + runtime) --}}
    <div
      x-show="toast.show"
      x-transition.opacity
      class="rounded-2xl border px-5 py-4 flex items-start justify-between"
      :class="toast.type === 'success'
        ? 'border-emerald-200 bg-emerald-50 text-emerald-800'
        : 'border-rose-200 bg-rose-50 text-rose-800'"
    >
      <div class="font-semibold" x-text="toast.message"></div>

      <button
        type="button"
        @click="toast.show = false"
        class="ml-4 font-bold"
        :class="toast.type === 'success' ? 'text-emerald-600 hover:text-emerald-800' : 'text-rose-600 hover:text-rose-800'"
      >
        ✕
      </button>
    </div>

    {{-- Inject session status ke alpine --}}
    @if (session('status'))
      <div x-init="notify(@js(session('status')), 'success')"></div>
    @endif

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Teknisi • Laporan Troubleshooting</h1>
        <p class="text-sm text-slate-500">Nama mesin, permasalahan, perbaikan, PIC, sparepart, tanggal.</p>
      </div>

        <button
          type="button"
          @click="openCreate()"
          class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm font-semibold hover:bg-slate-800"
        >
          + Tambah Troubleshooting
        </button>
    </div>

     {{-- FILTER --}}
    <form method="GET"
          class="bg-white rounded-3xl border border-slate-200 p-4 shadow-sm
                 grid grid-cols-1 sm:grid-cols-4 gap-3">

      <div class="sm:col-span-2">
        <label class="text-xs font-semibold text-slate-600">Cari</label>
        <input name="q" value="{{ $q }}"
               placeholder="Cari permasalahan / perbaikan / PIC / sparepart..."
               class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
      </div>

      <div>
        <label class="text-xs font-semibold text-slate-600">Tanggal</label>
        <input type="date" name="tanggal" value="{{ $qTanggal }}"
               class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
      </div>

      <div>
        <label class="text-xs font-semibold text-slate-600">Mesin</label>
        <select name="mesin_id"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
          <option value="">Semua</option>
          @foreach($mesins as $m)
            <option value="{{ $m->id }}" @selected($qMesin == $m->id)>
              {{ $m->kode }}
            </option>
          @endforeach
        </select>
      </div>

      {{-- BUTTON --}}
      <div class="sm:col-span-4 flex justify-end gap-2 pt-1">
        <a href="{{ route('teknisi.troubleshooting.index') }}"
           class="rounded-xl bg-white border border-slate-200 px-4 py-2
                  text-sm font-semibold hover:bg-slate-50">
          Reset
        </a>

        <button
          class="rounded-xl bg-slate-900 text-white px-4 py-2
                 text-sm font-semibold hover:bg-slate-800">
          Filter
        </button>
      </div>
    </form>

{{-- TABLE (Desktop) + CARD (Mobile) --}}
<div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">

  {{-- ✅ MOBILE: Card list --}}
  <div class="md:hidden divide-y divide-slate-100">
    @forelse($logs as $l)
      <div class="p-4" data-row-id="{{ $l->id }}">
        <div class="flex items-start justify-between gap-3">
          <div class="font-bold text-slate-900">
            {{ $l->mesin?->kode ?? '-' }}
          </div>
          <div class="text-xs font-semibold text-slate-600 whitespace-nowrap">
            {{ $l->tanggal?->format('d/m/Y') }}
          </div>
        </div>

        <div class="mt-2 text-sm text-slate-700">
          {{ \Illuminate\Support\Str::limit($l->permasalahan, 140) }}
        </div>

        <div class="mt-3 grid grid-cols-2 gap-2 text-xs">
          <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
            <div class="text-slate-500 font-semibold">PIC</div>
            <div class="text-slate-900 font-bold mt-0.5">{{ $l->pic ?? '-' }}</div>
          </div>

          <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
            <div class="text-slate-500 font-semibold">Waktu Input</div>
            <div class="text-slate-900 font-bold mt-0.5 whitespace-nowrap">
              {{ optional($l->created_at)->timezone('Asia/Jakarta')->format('d/m/y H:i') }}
            </div>
          </div>
        </div>

        <div class="mt-4 flex justify-end">
          <button
            type="button"
            @click="openDetail({{ $l->id }})"
            class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold hover:bg-slate-50">
            Detail
          </button>
        </div>
      </div>
    @empty
      <div class="px-5 py-10 text-center text-slate-500">Belum ada data.</div>
    @endforelse
  </div>

  {{-- ✅ DESKTOP: Table --}}
  <div class="hidden md:block overflow-x-auto">
    <table class="w-full text-sm min-w-[860px]">
      <thead class="bg-slate-50 text-slate-700">
        <tr>
          <th class="px-5 py-3 text-left font-bold whitespace-nowrap">Tanggal</th>
          <th class="px-5 py-3 text-left font-bold whitespace-nowrap">Mesin</th>
          <th class="px-5 py-3 text-left font-bold">Permasalahan</th>
          <th class="px-5 py-3 text-left font-bold whitespace-nowrap">PIC</th>
          <th class="px-5 py-3 text-left font-bold whitespace-nowrap">Waktu Input</th>
          <th class="px-5 py-3 text-right font-bold whitespace-nowrap">Aksi</th>
        </tr>
      </thead>

      <tbody id="logsTbody" class="divide-y divide-slate-100">
        @forelse($logs as $l)
          <tr data-row-id="{{ $l->id }}" class="hover:bg-slate-50">
            <td data-col="tanggal" class="px-5 py-3 font-semibold whitespace-nowrap">
              {{ $l->tanggal?->format('d/m/Y') }}
            </td>
            <td data-col="mesin" class="px-5 py-3 whitespace-nowrap">
              {{ $l->mesin?->kode ?? '-' }}
            </td>
            <td data-col="permasalahan" class="px-5 py-3 text-slate-700">
              {{ \Illuminate\Support\Str::limit($l->permasalahan, 70) }}
            </td>
            <td data-col="pic" class="px-5 py-3 whitespace-nowrap">
              {{ $l->pic ?? '-' }}
            </td>
            <td data-col="created_at" class="px-5 py-3 whitespace-nowrap text-xs font-semibold text-slate-800">
              {{ optional($l->created_at)->timezone('Asia/Jakarta')->format('d/m/y H:i') }}
            </td>
            <td class="px-5 py-3 text-right whitespace-nowrap">
              <button
                type="button"
                @click="openDetail({{ $l->id }})"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">
                Detail
              </button>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="px-5 py-10 text-center text-slate-500">
              Belum ada data.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="px-5 py-4 border-t border-slate-200">
    {{ $logs->links() }}
  </div>
</div>

    {{-- ================= MODAL (DETAIL + EDIT) ================= --}}
    <div x-show="open" class="fixed inset-0 z-50" x-trap.noscroll="open" @keydown.escape.window="close()">
      {{-- Backdrop --}}
      <div class="absolute inset-0 bg-black/70 backdrop-blur-[2px]" @click="close()" x-transition.opacity></div>

      {{-- Panel --}}
      <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="w-full max-w-4xl bg-white rounded-3xl shadow-xl overflow-hidden" x-transition.scale>

          {{-- Header --}}
          <div class="flex items-center justify-between px-5 py-4 border-b bg-slate-50">
            <div>
              <h2 class="text-lg font-extrabold text-slate-900">
                <span x-show="mode==='view'">Detail Troubleshooting</span>
                <span x-show="mode==='edit'">Edit Troubleshooting</span>
              </h2>
              <p class="text-xs text-slate-500" x-text="meta"></p>
            </div>

            <button @click="close()" class="px-3 py-1 rounded-xl border text-sm font-semibold hover:bg-white">
              Tutup
            </button>
          </div>

          {{-- Body --}}
          <div class="p-6 space-y-6 max-h-[70vh] overflow-y-auto">

            {{-- VIEW --}}
            <template x-if="mode==='view'">
              <div class="space-y-6">

                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm grid grid-cols-1 md:grid-cols-6 gap-4">
                  <div class="md:col-span-2">
                    <div class="text-sm font-semibold text-slate-700">PIC</div>
                    <div class="mt-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm"
                         x-text="form.pic || '-'"></div>
                  </div>

                  <div class="md:col-span-4">
                    <div class="text-sm font-semibold text-slate-700">Sparepart</div>
                    <div class="mt-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm whitespace-pre-line"
                         x-text="form.sparepart || '-'"></div>
                  </div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                  <div class="text-sm font-bold text-slate-800 mb-2">Permasalahan</div>
                  <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-sm whitespace-pre-line"
                       x-text="form.permasalahan || '-'"></div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                  <div class="text-sm font-bold text-slate-800 mb-2">Perbaikan</div>
                  <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-sm whitespace-pre-line"
                       x-text="form.perbaikan || '-'"></div>
                </div>

                <div class="flex items-center justify-between gap-2">
                  {{-- LEFT: DELETE --}}
                  <button
                    type="button"
                    @click="deleteLog()"
                    class="rounded-xl border border-rose-200 bg-rose-50 text-rose-700 px-5 py-2 text-sm font-semibold hover:bg-rose-100"
                  >
                    Delete
                  </button>

                  {{-- RIGHT: EDIT + PRINT --}}
                  <div class="flex justify-end gap-2">
                    <button
                      type="button"
                      @click="mode='edit'"
                      class="rounded-xl bg-slate-900 text-white px-5 py-2 text-sm font-semibold hover:bg-slate-800"
                    >
                      Edit
                    </button>

                    <a
                      :href="printUrl"
                      target="_blank"
                      class="rounded-xl border border-slate-200 bg-white px-5 py-2 text-sm font-semibold hover:bg-slate-50"
                    >
                      Print
                    </a>
                  </div>
                </div>
              </div>
            </template>

            {{-- EDIT --}}
            <template x-if="mode==='edit'">
              <form @submit.prevent="submit" class="space-y-6">
                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm grid grid-cols-1 md:grid-cols-2 gap-4">

                  <div>
                    <label class="text-sm font-semibold text-slate-700">Tanggal</label>
                    <input type="date" x-model="form.tanggal"
                           class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                  </div>

                <div>
                  <label class="text-sm font-semibold text-slate-700">Mesin</label>

                  <select x-model="form.mesin_id"
                          class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm bg-white">
                    <option value="">-- Pilih Mesin --</option>

                    @foreach($mesins as $mesin)
                      <option value="{{ $mesin->id }}">
                        {{ $mesin->kode }} - {{ $mesin->nama }}
                      </option>
                    @endforeach

                  </select>
                </div>

                  <div>
                    <label class="text-sm font-semibold text-slate-700">PIC</label>
                    <input x-model="form.pic"
                           class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                  </div>

                  <div class="md:col-span-2">
                    <label class="text-sm font-semibold text-slate-700">Sparepart</label>
                    <input x-model="form.sparepart"
                           class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                  </div>

                  <div class="md:col-span-2">
                    <label class="text-sm font-semibold text-slate-700">Permasalahan</label>
                    <textarea x-model="form.permasalahan" rows="4"
                              class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"></textarea>
                  </div>

                  <div class="md:col-span-2">
                    <label class="text-sm font-semibold text-slate-700">Perbaikan</label>
                    <textarea x-model="form.perbaikan" rows="4"
                              class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"></textarea>
                  </div>
                </div>

                <div class="flex justify-end gap-2">
                  <button type="button" @click="mode='view'"
                          class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold hover:bg-slate-50">
                    Batal
                  </button>

                  <button type="submit"
                          class="rounded-xl bg-slate-900 text-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-800">
                    Update
                  </button>
                </div>
              </form>
            </template>

          </div>
        </div>
      </div>
    </div>

            {{-- ================= MODAL CREATE ================= --}}
            <div x-show="createOpen" class="fixed inset-0 z-50" x-trap.noscroll="createOpen" @keydown.escape.window="closeCreate()">
              {{-- Backdrop --}}
              <div class="absolute inset-0 bg-black/70 backdrop-blur-[2px]" @click="closeCreate()" x-transition.opacity></div>

              {{-- Panel --}}
              <div class="absolute inset-0 flex items-center justify-center p-4">
                <div class="w-full max-w-5xl bg-white rounded-3xl shadow-xl overflow-hidden" x-transition.scale>

                  {{-- Header --}}
                  <div class="flex items-center justify-between px-5 py-4 border-b bg-slate-50">
                    <div>
                      <h2 class="text-lg font-extrabold text-slate-900">Tambah Troubleshooting</h2>
                      <p class="text-xs text-slate-500">Input kasus troubleshooting mesin.</p>
                    </div>

                    <button type="button" @click="closeCreate()"
                            class="px-3 py-1 rounded-xl border text-sm font-semibold hover:bg-white">
                      Tutup
                    </button>
                  </div>

                  {{-- Body --}}
                  <form @submit.prevent="submitCreate" class="p-6 sm:p-8 space-y-6 max-h-[75vh] overflow-y-auto">

                    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm">
                      <div class="p-6 sm:p-8 space-y-6">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                          <div>
                            <label class="text-sm font-semibold text-slate-700">Tanggal</label>
                            <input type="date" x-model="createForm.tanggal"
                                   class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400">
                          </div>

                          <div>
                            <label class="text-sm font-semibold text-slate-700">Mesin</label>
                            <select x-model="createForm.mesin_id"
                                    class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400">
                              <option value="">- pilih mesin -</option>
                              @foreach($mesins as $m)
                                <option value="{{ $m->id }}">
                                  {{ $m->kode }}{{ $m->nama ? ' — '.$m->nama : '' }}
                                </option>
                              @endforeach
                            </select>
                          </div>

                          <div>
                            <label class="text-sm font-semibold text-slate-700">PIC</label>
                            <input x-model="createForm.pic" placeholder="Nama PIC"
                                   class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400">
                          </div>

                          <div>
                            <label class="text-sm font-semibold text-slate-700">Sparepart</label>
                            <input x-model="createForm.sparepart"
                                   placeholder="contoh: Heater / Thermocouple / Bearing..."
                                   class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400">
                          </div>
                        </div>

                        <div>
                          <label class="text-sm font-semibold text-slate-700">Permasalahan</label>
                          <textarea x-model="createForm.permasalahan" rows="5"
                                    class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400"
                                    placeholder="Jelaskan masalahnya..."></textarea>
                        </div>

                        <div>
                          <label class="text-sm font-semibold text-slate-700">Perbaikan</label>
                          <textarea x-model="createForm.perbaikan" rows="5"
                                    class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400"
                                    placeholder="Tindakan perbaikan..."></textarea>
                        </div>

                      </div>

                      <div class="px-6 sm:px-8 py-5 border-t border-slate-200 flex items-center justify-end gap-2">
                        <button type="button" @click="closeCreate()"
                                class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-50">
                          Batal
                        </button>

                        <button type="submit"
                                class="rounded-xl bg-slate-900 text-white px-6 py-2.5 text-sm font-semibold hover:bg-slate-800">
                          Simpan
                        </button>
                      </div>
                    </div>

                  </form>

                </div>
              </div>
            </div>

  </div>

<script>
  function troubleshootModal() {
    const csrf = () => document.querySelector('meta[name=csrf-token]')?.content || ''

    const toYMD = (d) => {
      try {
        // d bisa "2026-02-25" atau Date
        if (typeof d === 'string') return d.slice(0, 10)
        return new Date(d).toISOString().slice(0, 10)
      } catch (e) {
        return ''
      }
    }

    const ymdToDMY = (ymd) => {
      // "YYYY-MM-DD" -> "dd/mm/yyyy"
      if (!ymd) return '-'
      const s = String(ymd).slice(0, 10)
      const parts = s.split('-')
      if (parts.length !== 3) return '-'
      const [Y, M, D] = parts
      return `${D}/${M}/${Y}`
    }

    const limitText = (t, n = 70) => {
      const s = String(t || '')
      return s.length > n ? s.slice(0, n) + '…' : s
    }

    return {
      /* ================= STATE ================= */
      open: false,
      mode: 'view', // view | edit
      id: null,
      meta: '',
      printUrl: null,

      // data detail yang sedang dibuka
      form: {
        tanggal: '',
        mesin_id: '',
        pic: '',
        sparepart: '',
        permasalahan: '',
        perbaikan: '',
      },

      // simpan mesin label untuk meta saat view
      mesinKode: '-',
      mesinNama: '',

      /* ===== CREATE MODAL ===== */
      createOpen: false,
      createForm: {
        tanggal: toYMD(new Date()),
        mesin_id: '',
        pic: '',
        sparepart: '',
        permasalahan: '',
        perbaikan: '',
      },

      /* ================= TOAST ================= */
      toast: {
        show: false,
        message: '',
        type: 'success',
        timer: null
      },

      notify(message, type = 'success', duration = 3000) {
        this.toast.type = type
        this.toast.message = message
        this.toast.show = true

        if (this.toast.timer) clearTimeout(this.toast.timer)
        this.toast.timer = setTimeout(() => {
          this.toast.show = false
        }, duration)
      },

      /* ================= UI PATCH HELPERS ================= */
      patchRowUI(id, payload) {
        if (!id) return
        const tr = document.querySelector(`[data-row-id="${id}"]`)
        if (!tr) return

        // tanggal
        const tYmd = toYMD(payload.tanggal || '')
        const tanggalView = ymdToDMY(tYmd)

        const colTanggal = tr.querySelector('[data-col="tanggal"]')
        const colPic = tr.querySelector('[data-col="pic"]')
        const colPerm = tr.querySelector('[data-col="permasalahan"]')
        const colMesin = tr.querySelector('[data-col="mesin"]')

        if (colTanggal) colTanggal.textContent = tanggalView
        if (colPic) colPic.textContent = payload.pic?.trim() ? payload.pic.trim() : '-'
        if (colPerm) colPerm.textContent = limitText(payload.permasalahan || '', 70)

        // mesin (kalau ada)
        if (colMesin && payload.mesin_label) {
          colMesin.textContent = payload.mesin_label
        }
      },

      prependRowUI(row) {
        // butuh <tbody id="logsTbody"> di tabel kamu
        // tambahkan id ini ke <tbody>:
        // <tbody id="logsTbody" class="divide-y divide-slate-100">
        const tbody = document.getElementById('logsTbody')
        if (!tbody) return

        const id = row.id
        if (!id) return

        // jangan double
        if (document.querySelector(`[data-row-id="${id}"]`)) return

        const tanggalView = ymdToDMY(row.tanggal)
        const mesinLabel = row.mesin_label || '-'
        const permasalahanView = limitText(row.permasalahan || '', 70)
        const picView = row.pic?.trim() ? row.pic.trim() : '-'
        const createdAtView = row.created_at_view || '-'

        const tr = document.createElement('tr')
        tr.className = 'hover:bg-slate-50'
        tr.setAttribute('data-row-id', id)

        tr.innerHTML = `
          <td data-col="tanggal" class="px-5 py-3 font-semibold">${tanggalView}</td>
          <td data-col="mesin" class="px-5 py-3">${mesinLabel}</td>
          <td data-col="permasalahan" class="px-5 py-3 text-slate-700">${this._escape(permasalahanView)}</td>
          <td data-col="pic" class="px-5 py-3">${this._escape(picView)}</td>
          <td data-col="created_at" class="px-5 py-3 whitespace-nowrap text-xs font-semibold text-slate-800">${this._escape(createdAtView)}</td>
          <td class="px-5 py-3 text-right">
            <button
              type="button"
              class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold hover:bg-slate-50"
            >
              Detail
            </button>
          </td>
        `

        // attach click for detail button
        tr.querySelector('button')?.addEventListener('click', () => this.openDetail(id))

        // prepend
        tbody.prepend(tr)
      },

      removeRowUI(id) {
        const tr = document.querySelector(`[data-row-id="${id}"]`)
        if (tr) tr.remove()
      },

      _escape(s) {
        return String(s ?? '')
          .replaceAll('&', '&amp;')
          .replaceAll('<', '&lt;')
          .replaceAll('>', '&gt;')
          .replaceAll('"', '&quot;')
          .replaceAll("'", '&#039;')
      },

      /* ================= CREATE MODAL ================= */
      openCreate() {
        this.createForm = {
          tanggal: toYMD(new Date()),
          mesin_id: '',
          pic: '',
          sparepart: '',
          permasalahan: '',
          perbaikan: '',
        }
        this.createOpen = true
      },

      closeCreate() {
        this.createOpen = false
      },

      async submitCreate() {
        try {
          const res = await fetch(`/teknisi/troubleshooting`, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': csrf(),
              'Accept': 'application/json',
            },
            body: JSON.stringify(this.createForm)
          })

          const json = await res.json().catch(() => null)

          if (res.status === 422) {
            const first = Object.values(json?.errors || {})[0]?.[0] || 'Validasi gagal'
            this.notify(first, 'error')
            return
          }

          if (!res.ok || !json?.ok) {
            throw new Error(json?.message || `Gagal simpan (HTTP ${res.status})`)
          }

          // ✅ update UI tanpa reload
          if (json.data?.id) {
            // kalau backend tidak kirim mesin_label, bisa tetap tampil '-' sampai refresh.
            // disarankan backend kirim mesin_label
            this.prependRowUI(json.data)
          }

          this.closeCreate()
          this.notify('Troubleshooting berhasil ditambahkan.', 'success')

        } catch (e) {
          this.notify(e.message || 'Gagal menyimpan. Cek server log / validasi.', 'error')
        }
      },

      /* ================= OPEN DETAIL ================= */
      async openDetail(id) {
        try {
          const res = await fetch(`/teknisi/troubleshooting/${id}/json`, {
            headers: { 'Accept': 'application/json' }
          })
          if (!res.ok) throw new Error('Fetch error')

          const d = await res.json()

          this.id = id
          this.printUrl = `/teknisi/troubleshooting/${id}/print`

          // mesin label utk meta
          const mesinKode = (d.mesin && typeof d.mesin === 'object')
            ? (d.mesin.kode ?? '-')
            : (d.mesin ?? '-')

          const mesinNama = (d.mesin && typeof d.mesin === 'object')
            ? (d.mesin.nama ?? d.mesin.name ?? '')
            : ''

          this.mesinKode = mesinKode
          this.mesinNama = mesinNama

          this.form = {
            tanggal: toYMD(d.tanggal ?? ''),
            mesin_id: d.mesin_id ?? '',
            pic: d.pic ?? '',
            sparepart: d.sparepart ?? '',
            permasalahan: d.permasalahan ?? '',
            perbaikan: d.perbaikan ?? '',
          }

          this.meta = `${this.form.tanggal || '-'} • Mesin: ${this.mesinKode || '-'}`
          this.mode = 'view'
          this.open = true

        } catch (e) {
          this.notify('Gagal memuat data troubleshooting.', 'error')
        }
      },

      /* ================= CLOSE MODAL ================= */
      close() {
        this.open = false
        this.mode = 'view'
        this.id = null
        this.meta = ''
        this.printUrl = null
        this.form = {
          tanggal: '',
          mesin_id: '',
          pic: '',
          sparepart: '',
          permasalahan: '',
          perbaikan: '',
        }
        this.mesinKode = '-'
        this.mesinNama = ''
      },

      /* ================= SUBMIT UPDATE ================= */
      async submit() {
        if (!this.id) return

        try {
          const res = await fetch(`/teknisi/troubleshooting/${this.id}`, {
            method: 'PUT',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': csrf(),
              'Accept': 'application/json',
            },
            body: JSON.stringify(this.form)
          })

          const json = await res.json().catch(() => null)

          if (res.status === 422) {
            const first = Object.values(json?.errors || {})[0]?.[0] || 'Validasi gagal'
            this.notify(first, 'error')
            return
          }

          if (!res.ok || !json?.ok) {
            throw new Error(json?.message || `Update gagal (HTTP ${res.status})`)
          }

          // ✅ patch tabel row
          const mesinLabel = this._getMesinLabelFromSelect(this.form.mesin_id)
          this.patchRowUI(this.id, {
            ...this.form,
            mesin_label: mesinLabel
          })

          // ✅ tutup modal
          this.close()

          this.notify('Troubleshooting berhasil diperbarui.', 'success')

        } catch (e) {
          this.notify(e.message || 'Update gagal. Cek route / server log.', 'error')
        }
      },

      _getMesinLabelFromSelect(mesinId) {
        // cari label dari dropdown yang ada di halaman (modal edit)
        // ini best-effort: kalau option text ada "KODE - Nama"
        try {
          const allSelects = document.querySelectorAll('select')
          for (const sel of allSelects) {
            const opt = sel.querySelector(`option[value="${mesinId}"]`)
            if (opt) {
              return (opt.textContent || '').trim() || '-'
            }
          }
        } catch (e) {}
        return '-'
      },

      /* ================= DELETE ================= */
      async deleteLog() {
        if (!this.id) return
        if (!confirm('Yakin mau hapus data troubleshooting ini?')) return

        try {
          const res = await fetch(`/teknisi/troubleshooting/${this.id}`, {
            method: 'DELETE',
            headers: {
              'X-CSRF-TOKEN': csrf(),
              'Accept': 'application/json',
            },
          })

          const json = await res.json().catch(() => null)

          if (!res.ok || !json?.ok) {
            throw new Error(json?.message || `Gagal hapus (HTTP ${res.status})`)
          }

          // ✅ hapus row + tutup modal
          const deletedId = this.id
          this.close()
          this.removeRowUI(deletedId)

          this.notify('Data troubleshooting berhasil dihapus.', 'success')

        } catch (e) {
          this.notify(e.message || 'Delete gagal. Cek route / server log.', 'error')
        }
      },
    }
  }
</script>

</x-app-layout>
