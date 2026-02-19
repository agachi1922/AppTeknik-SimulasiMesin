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

    {{-- TABLE --}}
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-700">
          <tr>
            <th class="px-5 py-3 text-left font-bold">Tanggal</th>
            <th class="px-5 py-3 text-left font-bold">Mesin</th>
            <th class="px-5 py-3 text-left font-bold">Permasalahan</th>
            <th class="px-5 py-3 text-left font-bold">PIC</th>
            <th class="px-5 py-3 text-left font-bold whitespace-nowrap">Waktu Input</th>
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

              {{-- WAKTU INPUT --}}
              <td class="px-5 py-3 whitespace-nowrap text-xs font-semibold text-slate-800">
                {{ optional($l->created_at)
                    ->timezone('Asia/Jakarta')
                    ->format('d/m/y H:i') }}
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
              <td colspan="6" class="px-5 py-10 text-center text-slate-500">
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

                <div class="flex justify-end gap-2">
                  <button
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
    return {
      /* ================= STATE ================= */
      open: false,
      mode: 'view', // view | edit
      id: null,
      meta: '',
      printUrl: null,
      form: {},

      /* ===== CREATE MODAL ===== */
      createOpen: false,
      createForm: {
        tanggal: new Date().toISOString().slice(0, 10),
        mesin_id: '',
        pic: '',
        sparepart: '',
        permasalahan: '',
        perbaikan: '',
      },

      openCreate() {
        this.createForm = {
          tanggal: new Date().toISOString().slice(0, 10),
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

      submitCreate() {
        fetch(`/teknisi/troubleshooting`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
            'Accept': 'application/json',
          },
          body: JSON.stringify(this.createForm)
        })
        .then(async (r) => {
          if (r.status === 422) {
            const j = await r.json()
            const first = Object.values(j.errors || {})[0]?.[0] || 'Validasi gagal'
            this.notify(first, 'error')
            return
          }

          if (!r.ok) throw new Error(await r.text())

          this.closeCreate()
          this.notify('Troubleshooting berhasil ditambahkan.', 'success')
          setTimeout(() => location.reload(), 3100)
        })
        .catch(() => {
          this.notify('Gagal menyimpan. Cek server log / validasi.', 'error')
        })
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
        fetch(`/teknisi/troubleshooting/${id}/json`)
          .then(r => {
            if (!r.ok) throw new Error('Fetch error')
            return r.json()
          })
          .then(d => {
            this.id = id
            this.printUrl = `/teknisi/troubleshooting/${id}/print`

            const mesinKode = (d.mesin && typeof d.mesin === 'object')
              ? (d.mesin.kode ?? '-')
              : (d.mesin ?? '-')

            this.form = {
              tanggal: (d.tanggal ?? '').toString().slice(0, 10),
              pic: d.pic ?? '',
              sparepart: d.sparepart ?? '',
              permasalahan: d.permasalahan ?? '',
              perbaikan: d.perbaikan ?? '',
            }

            this.meta = `${this.form.tanggal} • Mesin: ${mesinKode}`
            this.mode = 'view'
            this.open = true
          })
          .catch(() => {
            this.notify('Gagal memuat data troubleshooting.', 'error')
          })
      },

      /* ================= CLOSE MODAL ================= */
      close() {
        this.open = false
        this.mode = 'view'
        this.id = null
        this.meta = ''
        this.printUrl = null
        this.form = {}
      },

      /* ================= SUBMIT UPDATE ================= */
      submit() {
        fetch(`/teknisi/troubleshooting/${this.id}`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
            'Accept': 'application/json',
          },
          body: JSON.stringify(this.form)
        })
        .then(async (r) => {
          if (r.status === 422) {
            const j = await r.json()
            const first = Object.values(j.errors || {})[0]?.[0] || 'Validasi gagal'
            this.notify(first, 'error')
            return
          }

          if (!r.ok) throw new Error(await r.text())

          this.close()
          this.notify('Troubleshooting berhasil diperbarui.', 'success')
          setTimeout(() => location.reload(), 3100)
        })
        .catch(() => {
          this.notify('Update gagal. Cek route / server log.', 'error')
        })
      }
    }
  }
</script>

</x-app-layout>
