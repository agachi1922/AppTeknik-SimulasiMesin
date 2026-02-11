<x-app-layout>
  <div
    x-data="repairModal()"
    x-cloak
    class="max-w-7xl mx-auto px-4 sm:px-6 py-2 space-y-6"
  >

    {{-- TOAST --}}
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
      >✕</button>
    </div>

    @if (session('status'))
      <div x-init="notify(@js(session('status')), 'success')"></div>
    @endif

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Maintenance • Perbaikan Harian</h1>
        <p class="text-sm text-slate-500">Ada sparepart + breakdown + downtime (MTTR/MTBF).</p>
      </div>
        <button
          type="button"
          @click="openCreate()"
          class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm font-semibold hover:bg-slate-800"
        >
          + Tambah Perbaikan
        </button>
    </div>

    {{-- FILTER --}}
    <form method="GET"
          class="bg-white rounded-3xl border border-slate-200 p-4 shadow-sm
                 grid grid-cols-1 sm:grid-cols-5 gap-3">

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
              {{ $m->kode }}{{ $m->nama ? ' — '.$m->nama : '' }}
            </option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="text-xs font-semibold text-slate-600">Breakdown</label>
        <select name="breakdown"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
          <option value="">Semua</option>
          <option value="1" @selected($qBreakdown === '1')>Ya</option>
          <option value="0" @selected($qBreakdown === '0')>Tidak</option>
        </select>
      </div>

      {{-- BUTTON --}}
      <div class="sm:col-span-5 flex justify-end gap-2 pt-1">
        <a href="{{ route('maintenance.perbaikan-harian.index') }}"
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

    {{-- TABLE --}}
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-700">
          <tr>
            <th class="px-5 py-3 text-left font-bold">Tanggal</th>
            <th class="px-5 py-3 text-left font-bold">Mesin</th>
            <th class="px-5 py-3 text-left font-bold">Permasalahan</th>
            <th class="px-5 py-3 text-left font-bold">PIC</th>
            <th class="px-5 py-3 text-left font-bold">Breakdown</th>
            <th class="px-5 py-3 text-left font-bold">Downtime</th>

            {{-- ✅ tambah kolom waktu --}}
            <th class="px-5 py-3 text-left font-bold">Waktu Input</th>

            <th class="px-5 py-3 text-right font-bold">Aksi</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-slate-100">
          @forelse($logs as $l)
            <tr class="hover:bg-slate-50">
              <td class="px-5 py-3 font-semibold">
                {{ $l->tanggal?->format('d/m/Y') }}
              </td>

              <td class="px-5 py-3">
                {{ $l->mesin?->kode ?? '-' }}
              </td>

              <td class="px-5 py-3 text-slate-700">
                {{ \Illuminate\Support\Str::limit($l->permasalahan, 70) }}
              </td>

              <td class="px-5 py-3">
                {{ $l->pic ?? '-' }}
              </td>

              <td class="px-5 py-3">
                @if($l->is_breakdown)
                  <span class="inline-flex px-2 py-1 rounded-lg text-xs font-bold bg-red-50 text-red-700 border border-red-200">
                    YA
                  </span>
                @else
                  <span class="inline-flex px-2 py-1 rounded-lg text-xs font-bold bg-slate-50 text-slate-700 border border-slate-200">
                    TIDAK
                  </span>
                @endif
              </td>

              <td class="px-5 py-3">
                {{ $l->downtime_minutes !== null ? ($l->downtime_minutes.' menit') : '-' }}
              </td>

              {{-- ✅ Waktu input / update --}}
                <td class="px-5 py-3">
                  <div class="text-xs font-semibold text-slate-800">
                    {{ optional($l->updated_at ?? $l->created_at)
                        ->timezone('Asia/Jakarta')
                        ->format('d/m/y H:i') }}
                  </div>
                </td>

              <td class="px-5 py-3 text-right">
                <button
                  type="button"
                  @click="openDetail({{ $l->id }})"
                  class="inline-flex items-center gap-2 rounded-xl border border-slate-200
                         bg-white px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">
                  Detail
                </button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="px-5 py-10 text-center text-slate-500">
                Belum ada data.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>

      <div class="px-5 py-4 border-t border-slate-200">
        {{ $logs->links() }}
      </div>
    </div>

    {{-- ================= MODAL DETAIL + EDIT ================= --}}
    <div x-show="open" class="fixed inset-0 z-[9999]" x-trap.noscroll="open" @keydown.escape.window="close()">
      {{-- backdrop (lebih gelap) --}}
      <div class="absolute inset-0 bg-slate-950/70" @click="close()" x-transition.opacity></div>

      <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl overflow-hidden" x-transition.scale>

          {{-- header --}}
          <div class="flex items-center justify-between px-6 py-4 border-b bg-slate-50">
            <div>
              <h2 class="text-lg font-extrabold text-slate-900">
                <span x-show="mode==='view'">Detail Perbaikan Harian</span>
                <span x-show="mode==='edit'">Edit Perbaikan Harian</span>
              </h2>
              <p class="text-xs text-slate-500" x-text="meta"></p>
            </div>

            <button type="button" @click="close()"
                    class="px-3 py-1 rounded-xl border text-sm font-semibold hover:bg-white">
              Tutup
            </button>
          </div>

          {{-- body --}}
          <div class="p-6 space-y-6 max-h-[75vh] overflow-y-auto">

            {{-- VIEW --}}
            <template x-if="mode==='view'">
              <div class="space-y-6">

                <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
                  <div class="md:col-span-2 bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wide">PIC</div>
                    <div class="mt-2 text-sm font-semibold text-slate-900" x-text="form.pic || '-'"></div>
                  </div>

                  <div class="md:col-span-4 bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wide">Sparepart</div>
                    <div class="mt-2 text-sm font-semibold text-slate-900 whitespace-pre-line" x-text="form.sparepart || '-'"></div>
                  </div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                  <div class="text-sm font-extrabold text-slate-900 mb-2">Permasalahan</div>
                  <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 text-sm whitespace-pre-line" x-text="form.permasalahan || '-'"></div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                  <div class="text-sm font-extrabold text-slate-900 mb-2">Perbaikan</div>
                  <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 text-sm whitespace-pre-line" x-text="form.perbaikan || '-'"></div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                  <div class="flex items-center justify-between gap-4">
                    <div>
                      <div class="text-sm font-bold text-slate-800">Breakdown</div>
                      <div class="mt-1 text-sm" x-text="form.is_breakdown ? 'YA' : 'TIDAK'"></div>
                    </div>
                    <div>
                      <div class="text-sm font-bold text-slate-800">Downtime</div>
                      <div class="mt-1 text-sm" x-text="(form.downtime_minutes ?? '-') + (form.downtime_minutes !== null ? ' menit' : '')"></div>
                    </div>
                    <div class="text-right">
                      <div class="text-sm font-bold text-slate-800">Start / End</div>
                      <div class="mt-1 text-sm text-slate-600" x-text="(form.downtime_start || '-') + ' → ' + (form.downtime_end || '-')"></div>
                    </div>
                  </div>
                </div>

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
                            class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                      <option value="">- pilih mesin -</option>
                      @foreach($mesins as $m)
                        <option value="{{ $m->id }}">{{ $m->kode }}{{ $m->nama ? ' — '.$m->nama : '' }}</option>
                      @endforeach
                    </select>
                  </div>

                  <div>
                    <label class="text-sm font-semibold text-slate-700">PIC</label>
                    <input x-model="form.pic" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                  </div>

                  <div>
                    <label class="text-sm font-semibold text-slate-700">Sparepart</label>
                    <input x-model="form.sparepart" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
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

                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm space-y-4">
                  <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-800">
                    <input type="checkbox" x-model="form.is_breakdown">
                    Breakdown Mesin
                  </label>

                  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                      <label class="text-sm font-semibold text-slate-700">Downtime Start</label>
                      <input type="datetime-local" x-model="form.downtime_start" @change="calcDowntime()"
                             class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                    </div>
                    <div>
                      <label class="text-sm font-semibold text-slate-700">Downtime End</label>
                      <input type="datetime-local" x-model="form.downtime_end" @change="calcDowntime()"
                             class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                    </div>
                    <div>
                      <label class="text-sm font-semibold text-slate-700">Downtime (menit)</label>
                      <input readonly :value="form.downtime_minutes ?? ''"
                             class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-100 px-3 py-2 text-sm">
                    </div>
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
    <div x-show="createOpen" class="fixed inset-0 z-[9999]" x-trap.noscroll="createOpen">
      <div class="absolute inset-0 bg-slate-950/70" @click="closeCreate()" x-transition.opacity></div>

      <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl overflow-hidden" x-transition.scale>

          {{-- Header --}}
          <div class="flex items-center justify-between px-6 py-4 border-b bg-slate-50">
            <div>
              <h2 class="text-lg font-extrabold">Tambah Perbaikan Harian</h2>
              <p class="text-xs text-slate-500">Input laporan perbaikan mesin</p>
            </div>
            <button @click="closeCreate()" class="px-3 py-1 rounded-xl border text-sm">Tutup</button>
          </div>

          {{-- Body --}}
          <form @submit.prevent="submitCreate" class="p-6 space-y-6 max-h-[75vh] overflow-y-auto">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="text-sm font-semibold">Tanggal</label>
                <input type="date" x-model="createForm.tanggal"
                       class="mt-2 w-full rounded-xl border px-3 py-2">
              </div>

              <div>
                <label class="text-sm font-semibold">Mesin</label>
                <select x-model="createForm.mesin_id"
                        class="mt-2 w-full rounded-xl border px-3 py-2">
                  <option value="">- pilih mesin -</option>
                  @foreach($mesins as $m)
                    <option value="{{ $m->id }}">{{ $m->kode }} — {{ $m->nama }}</option>
                  @endforeach
                </select>
              </div>

              <div>
                <label class="text-sm font-semibold">PIC</label>
                <input x-model="createForm.pic" class="mt-2 w-full rounded-xl border px-3 py-2">
              </div>

              <div>
                <label class="text-sm font-semibold">Sparepart</label>
                <input x-model="createForm.sparepart" class="mt-2 w-full rounded-xl border px-3 py-2">
              </div>
            </div>

            <div>
              <label class="text-sm font-semibold">Permasalahan</label>
              <textarea x-model="createForm.permasalahan" rows="4"
                        class="mt-2 w-full rounded-xl border px-3 py-2"></textarea>
            </div>

            <div>
              <label class="text-sm font-semibold">Perbaikan</label>
              <textarea x-model="createForm.perbaikan" rows="4"
                        class="mt-2 w-full rounded-xl border px-3 py-2"></textarea>
            </div>

            <div class="border-t pt-4 space-y-3">
              <label class="inline-flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" x-model="createForm.is_breakdown">
                Breakdown Mesin
              </label>

              <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <input type="datetime-local" x-model="createForm.downtime_start"
                       class="rounded-xl border px-3 py-2">
                <input type="datetime-local" x-model="createForm.downtime_end"
                       class="rounded-xl border px-3 py-2">
                <input readonly :value="createForm.downtime_minutes ?? ''"
                       class="rounded-xl border bg-slate-100 px-3 py-2">
              </div>
            </div>

            <div class="flex justify-end gap-2 pt-4 border-t">
              <button type="button" @click="closeCreate()"
                      class="rounded-xl border px-4 py-2">Batal</button>
              <button type="submit"
                      class="rounded-xl bg-slate-900 text-white px-5 py-2 font-semibold">
                Simpan
              </button>
            </div>

          </form>
        </div>
      </div>
    </div>

  </div>

<script>
function repairModal() {
  return {
    /* ================= STATE ================= */
    open: false,
    createOpen: false,
    mode: 'view', // view | edit
    id: null,
    meta: '',
    printUrl: null,

    /* ================= FORM (DETAIL / EDIT) ================= */
    form: {
      tanggal: '',
      mesin_id: '',
      pic: '',
      sparepart: '',
      permasalahan: '',
      perbaikan: '',
      is_breakdown: false,
      downtime_start: null,
      downtime_end: null,
      downtime_minutes: null,
    },

    /* ================= FORM CREATE ================= */
    createForm: {
      tanggal: new Date().toISOString().slice(0, 10),
      mesin_id: '',
      pic: '',
      sparepart: '',
      permasalahan: '',
      perbaikan: '',
      is_breakdown: false,
      downtime_start: null,
      downtime_end: null,
      downtime_minutes: null,
    },

    /* ================= TOAST ================= */
    toast: {
      show: false,
      message: '',
      type: 'success',
      timer: null
    },

    notify(message, type = 'success') {
      this.toast.type = type
      this.toast.message = message
      this.toast.show = true

      if (this.toast.timer) clearTimeout(this.toast.timer)
      this.toast.timer = setTimeout(() => {
        this.toast.show = false
      }, 3000)
    },

    /* ================= OPEN DETAIL ================= */
    openDetail(id) {
      fetch(`/maintenance/laporan-perbaikan-harian/${id}/json`)
        .then(r => {
          if (!r.ok) throw new Error('Fetch error')
          return r.json()
        })
        .then(d => {
          this.id = id
          this.printUrl = `/maintenance/laporan-perbaikan-harian/${id}/print`

          const mesinKode = (d.mesin && typeof d.mesin === 'object')
            ? (d.mesin.kode ?? '-')
            : '-'

          this.form = {
            tanggal: (d.tanggal ?? '').toString().slice(0, 10),
            mesin_id: (d.mesin_id ?? '') + '',
            pic: d.pic ?? '',
            sparepart: d.sparepart ?? '',
            permasalahan: d.permasalahan ?? '',
            perbaikan: d.perbaikan ?? '',
            is_breakdown: !!d.is_breakdown,
            downtime_start: d.downtime_start ?? null,
            downtime_end: d.downtime_end ?? null,
            downtime_minutes: d.downtime_minutes ?? null,
          }

          this.meta = `${this.form.tanggal} • Mesin: ${mesinKode}`
          this.mode = 'view'
          this.open = true
        })
        .catch(() => this.notify('Gagal memuat detail perbaikan.', 'error'))
    },

    /* ================= OPEN CREATE ================= */
    openCreate() {
      this.createForm = {
        tanggal: new Date().toISOString().slice(0, 10),
        mesin_id: '',
        pic: '',
        sparepart: '',
        permasalahan: '',
        perbaikan: '',
        is_breakdown: false,
        downtime_start: null,
        downtime_end: null,
        downtime_minutes: null,
      }
      this.createOpen = true
    },

    closeCreate() {
      this.createOpen = false
    },

    /* ================= CLOSE DETAIL ================= */
    close() {
      this.open = false
      this.mode = 'view'
      this.id = null
      this.meta = ''
      this.printUrl = null
    },

    /* ================= DOWNTIME CALC ================= */
    calcDowntime(form = 'edit') {
      const f = form === 'create' ? this.createForm : this.form

      if (!f.downtime_start || !f.downtime_end) {
        f.downtime_minutes = null
        return
      }

      const s = new Date(f.downtime_start)
      const e = new Date(f.downtime_end)

      f.downtime_minutes = e > s ? Math.round((e - s) / 60000) : null
    },

    /* ================= SUBMIT UPDATE ================= */
    submit() {
      fetch(`/maintenance/laporan-perbaikan-harian/${this.id}`, {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
          'Accept': 'application/json',
        },
        body: JSON.stringify(this.form)
      })
      .then(async r => {
        if (r.status === 422) {
          const j = await r.json()
          const first = Object.values(j.errors || {})[0]?.[0] || 'Validasi gagal'
          this.notify(first, 'error')
          return
        }
        if (!r.ok) throw new Error(await r.text())

        this.close()
        this.notify('Perbaikan harian berhasil diperbarui.', 'success')
        setTimeout(() => location.reload(), 2000)
      })
      .catch(() => this.notify('Update gagal. Cek route / server.', 'error'))
    },

    /* ================= SUBMIT CREATE ================= */
    submitCreate() {
      fetch(`/maintenance/laporan-perbaikan-harian`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
          'Accept': 'application/json',
        },
        body: JSON.stringify(this.createForm)
      })
      .then(async r => {
        if (r.status === 422) {
          const j = await r.json()
          const first = Object.values(j.errors || {})[0]?.[0] || 'Validasi gagal'
          this.notify(first, 'error')
          return
        }
        if (!r.ok) throw new Error(await r.text())

        this.closeCreate()
        this.notify('Perbaikan harian berhasil ditambahkan.', 'success')
        setTimeout(() => location.reload(), 2000)
      })
      .catch(() => this.notify('Gagal menyimpan data.', 'error'))
    }
  }
}
</script>
</x-app-layout>
