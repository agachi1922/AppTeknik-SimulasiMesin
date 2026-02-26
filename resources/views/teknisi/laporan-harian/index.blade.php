<x-app-layout>
  <div
    x-data="Object.assign(pageToast(), reportModal())"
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
        :class="toast.type === 'success'
          ? 'text-emerald-600 hover:text-emerald-800'
          : 'text-rose-600 hover:text-rose-800'"
      >
        ✕
      </button>
    </div>

    {{-- Inject session -> toast --}}
    @if (session('status'))
      <div x-init="notify(@js(session('status')), 'success')"></div>
    @endif

    @if (session('error'))
      <div x-init="notify(@js(session('error')), 'error')"></div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900">
          Teknisi • Laporan Harian Pemeriksaan Mesin
        </h1>
        <p class="text-sm text-slate-500">
          Daftar laporan harian. Filter berdasarkan tanggal dan mesin.
        </p>
      </div>

    <button
      type="button"
      @click="openReportCreateModal('{{ route('teknisi.laporan-harian.create') }}')"
      class="inline-flex items-center justify-center rounded-xl bg-slate-900 text-white px-4 py-2.5 text-sm font-semibold hover:bg-slate-800"
    >
      + Tambah Laporan
    </button>
    </div>

    {{-- Filter --}}
    <form method="GET"
          class="bg-white rounded-3xl border border-slate-200 p-4 shadow-sm">
      <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">

        <div class="sm:col-span-3">
          <label class="block text-xs font-semibold text-slate-600">Tanggal</label>
          <input type="date" name="tanggal" value="{{ $qTanggal }}"
                 class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30"/>
        </div>

        <div class="sm:col-span-6">
          <label class="block text-xs font-semibold text-slate-600">Mesin</label>
          <select name="mesin_id"
                  class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30">
            <option value="">Semua mesin</option>
            @foreach($mesins as $m)
              <option value="{{ $m->id }}" @selected($qMesin == $m->id)>
                 {{ $m->kode }}{{ $m->nama ? ' — '.$m->nama : '' }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="sm:col-span-3 flex items-end gap-2">
          <button type="submit"
                  class="w-full rounded-xl bg-slate-900 text-white px-4 py-2.5 text-sm font-semibold hover:bg-slate-800">
            Filter
          </button>

          <a href="{{ route('teknisi.laporan-harian.index') }}"
             class="w-full text-center rounded-xl bg-white border border-slate-200 px-4 py-2.5 text-sm font-semibold hover:bg-slate-50">
            Reset
          </a>
        </div>

      </div>
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-[900px] w-full text-sm">
          <thead class="bg-slate-50 text-slate-700">
            <tr>
              <th class="px-5 py-3 text-left font-bold">Tanggal</th>
              <th class="px-5 py-3 text-left font-bold">Mesin</th>
              <th class="px-5 py-3 text-left font-bold">Shift</th>
              <th class="px-5 py-3 text-left font-bold">Produk</th>
              <th class="px-5 py-3 text-left font-bold">PIC</th>
              <th class="px-5 py-3 text-left font-bold">Waktu Input</th>
              <th class="px-5 py-3 text-right font-bold w-[140px]">Aksi</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-slate-100">
            @forelse($reports as $r)
              <tr class="hover:bg-slate-50">
                <td class="px-5 py-3 font-semibold text-slate-900 whitespace-nowrap">
                  {{ $r->tanggal?->format('d/m/Y') }}
                </td>

                <td class="px-5 py-3 text-slate-700">
                  <div class="font-semibold">{{ $r->mesin?->kode ?? '-' }}</div>
                  @if(!empty($r->mesin?->nama_mesin))
                    <div class="text-xs text-slate-500">{{ $r->mesin->nama_mesin }}</div>
                  @endif
                </td>

                <td class="px-5 py-3 text-slate-700 whitespace-nowrap">
                  {{ $r->shift ?? '-' }}
                </td>

                <td class="px-5 py-3 text-slate-700">
                  {{ $r->produk ?? '-' }}
                </td>

                <td class="px-5 py-3 text-slate-700">
                  {{ $r->pic ?? '-' }}
                </td>

                <td class="px-5 py-3 whitespace-nowrap">
                  <span class="text-xs font-semibold text-slate-800">
                    {{ optional($r->updated_at ?? $r->created_at)
                        ->timezone('Asia/Jakarta')
                        ->format('d/m/y H:i') }}
                  </span>
                </td>

                <td class="px-5 py-3 text-right whitespace-nowrap">
                  <button
                    type="button"
                    @click="openReportModal('{{ route('teknisi.laporan-harian.show', $r) }}')"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold hover:bg-slate-50"
                  >
                    Detail
                  </button>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="px-5 py-10 text-center text-slate-500">
                  Belum ada data.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="px-5 py-4 border-t border-slate-200">
        {{ $reports->links() }}
      </div>
    </div>

    {{-- ================= MODAL DETAIL ================= --}}
    <div
      x-show="modal.open"
      x-transition.opacity
      class="fixed inset-0 z-[80] flex items-end sm:items-center justify-center"
      aria-modal="true" role="dialog"
      @keydown.escape.window="closeReportModal()"
    >
      <div class="absolute inset-0 bg-slate-900/50" @click="closeReportModal()"></div>

      <div
        x-transition
        class="relative w-full sm:max-w-6xl bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl border border-slate-200
               max-h-[92vh] overflow-hidden"
        @click.stop
      >
        <div class="px-5 sm:px-6 py-4 border-b border-slate-200 flex items-center justify-between">
          <div>
            <div class="text-sm font-bold text-slate-900" x-text="modal.title || 'Detail Laporan Harian'"></div>
            <div class="text-xs text-slate-500" x-text="modal.subtitle"></div>
          </div>

            <div class="flex items-center gap-2">

              {{-- MODE DETAIL: tombol Edit --}}
              <button
                type="button"
                x-show="modal.mode === 'detail' && modal.editUrl"
                @click="openReportEditModal(modal.editUrl)"
                class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold hover:bg-slate-50"
              >
                Edit
              </button>

              {{-- MODE EDIT: tombol Kembali ke detail --}}
              <button
                type="button"
                x-show="modal.mode === 'edit'"
                @click="reloadDetail()"
                class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold hover:bg-slate-50"
              >
                Kembali
              </button>

              {{-- MODE CREATE: tombol Batal --}}
              <button
                type="button"
                x-show="modal.mode === 'create'"
                @click="closeReportModal()"
                class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold hover:bg-slate-50"
              >
                Batal
              </button>

              {{-- Print: tampil hanya di detail / edit --}}
              <a
                x-show="modal.printUrl && (modal.mode === 'detail' || modal.mode === 'edit')"
                :href="modal.printUrl"
                target="_blank"
                class="rounded-xl bg-slate-900 text-white px-3 py-2 text-xs font-semibold hover:bg-slate-800"
              >
                Print
              </a>

              {{-- Close --}}
              <button
                type="button"
                @click="closeReportModal()"
                class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold hover:bg-slate-50"
              >
                ✕
              </button>
            </div>

        </div>

        <div class="p-5 sm:p-6 overflow-y-auto max-h-[calc(92vh-70px)]">
          <template x-if="modal.loading">
            <div class="py-16 text-center text-slate-500">
              <div class="inline-flex items-center gap-2">
                <span class="h-4 w-4 rounded-full border-2 border-slate-300 border-t-slate-800 animate-spin"></span>
                Memuat detail...
              </div>
            </div>
          </template>

          <template x-if="modal.error">
            <div class="py-10 text-center text-rose-700 bg-rose-50 border border-rose-200 rounded-2xl">
              Gagal memuat data. Coba refresh.
            </div>
          </template>

          <div x-show="!modal.loading && !modal.error" x-html="modal.html"></div>
        </div>
      </div>
    </div>

  </div>

<script>
  function pageToast() {
    return {
      toast: { show:false, message:'', type:'success', timer:null },

      notify(message, type='success', duration = 3000) {
        this.toast.type = type
        this.toast.message = message
        this.toast.show = true

        if (this.toast.timer) clearTimeout(this.toast.timer)
        this.toast.timer = setTimeout(() => this.toast.show = false, duration)
      },
    }
  }

  function reportModal() {
    return {
    modal: {
      open: false,
      loading: false,
      error: false,
      html: '',
      title: '',
      subtitle: '',
      editUrl: '',
      printUrl: '',
      showUrl: '',
      createUrl: '',
      mode: 'detail',
    },

      // ========= OPEN DETAIL =========
      async openReportModal(showUrl) {
        this.modal.open = true
        this.modal.loading = true
        this.modal.error = false
        this.modal.mode = 'detail'
        this.modal.html = ''
        this.modal.subtitle = ''
        this.modal.editUrl = ''
        this.modal.printUrl = ''
        this.modal.title = 'Detail Laporan Harian'
        this.modal.showUrl = showUrl

        document.documentElement.classList.add('overflow-hidden')

        try {
          const url = showUrl + (showUrl.includes('?') ? '&' : '?') + 'modal=1'
          const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
          if (!res.ok) throw new Error('HTTP ' + res.status)
          const data = await res.json()

          this.modal.html = data.html || ''
          this.modal.subtitle = data.subtitle || ''
          this.modal.editUrl = data.edit_url || ''
          this.modal.printUrl = data.print_url || ''
        } catch (e) {
          this.modal.error = true
        } finally {
          this.modal.loading = false
        }
      },

      // ========= OPEN EDIT =========
      async openReportEditModal(editUrl) {
        this.modal.loading = true
        this.modal.error = false
        this.modal.mode = 'edit'
        this.modal.html = ''
        this.modal.title = 'Edit Laporan Harian'

        try {
          const url = editUrl + (editUrl.includes('?') ? '&' : '?') + 'modal=1'
          const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
          if (!res.ok) throw new Error('HTTP ' + res.status)
          const data = await res.json()

          this.modal.subtitle = data.subtitle || 'Perbarui data pemeriksaan per jam.'
          this.modal.html = data.html || ''

          // bind submit setelah HTML terpasang
          this.$nextTick(() => this.bindModalEditSubmit())
        } catch (e) {
          this.modal.error = true
        } finally {
          this.modal.loading = false
        }
      },

      bindModalEditSubmit() {
        const form = document.getElementById('modalEditForm')
        if (!form) return

        form.addEventListener('submit', async (ev) => {
          ev.preventDefault()

          this.modal.loading = true
          this.modal.error = false

          try {
            const fd = new FormData(form)
            fd.append('modal', '1')

            const res = await fetch(form.action, {
              method: 'POST', // PUT via _method
              headers: { 'X-Requested-With': 'XMLHttpRequest' },
              body: fd,
            })

            if (res.status === 422) {
              // reload edit modal supaya errors blade tampil (pastikan controller update JSON 422 default)
              await this.openReportEditModal(this.modal.editUrl)
              this.notify('Periksa input, ada yang belum valid.', 'error')
              return
            }

            if (!res.ok) throw new Error('HTTP ' + res.status)

            const data = await res.json()
            if (data?.message) this.notify(data.message, 'success')

            // balik ke detail terbaru
            await this.reloadDetail()
          } catch (e) {
            this.modal.error = true
            this.notify('Gagal menyimpan perubahan.', 'error')
          } finally {
            this.modal.loading = false
          }
        }, { once: true })
      },

      async reloadDetail() {
        if (!this.modal.showUrl) return
        await this.openReportModal(this.modal.showUrl)
      },

      // ========= OPEN CREATE =========
      async openReportCreateModal(createUrl) {
        this.modal.open = true
        this.modal.loading = true
        this.modal.error = false
        this.modal.mode = 'create'
        this.modal.html = ''
        this.modal.subtitle = ''
        this.modal.createUrl = createUrl
        this.modal.title = 'Tambah Laporan Harian'

        // create ga butuh edit/print
        this.modal.editUrl = ''
        this.modal.printUrl = ''
        this.modal.showUrl = '' // belum ada id report

        document.documentElement.classList.add('overflow-hidden')

        try {
          const url = createUrl + (createUrl.includes('?') ? '&' : '?') + 'modal=1'
          const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
          if (!res.ok) throw new Error('HTTP ' + res.status)
          const data = await res.json()

          this.modal.subtitle = data.subtitle || 'Input pengecekan per jam seperti form kertas.'
          this.modal.html = data.html || ''

          this.$nextTick(() => this.bindModalCreateSubmit())
        } catch (e) {
          this.modal.error = true
        } finally {
          this.modal.loading = false
        }
      },

      bindModalCreateSubmit() {
        const form = document.getElementById('modalCreateForm')
        if (!form) return

        form.addEventListener('submit', async (ev) => {
          ev.preventDefault()

          this.modal.loading = true
          this.modal.error = false

          try {
            const fd = new FormData(form)
            fd.append('modal', '1')

            const res = await fetch(form.action, {
              method: 'POST',
              headers: { 'X-Requested-With': 'XMLHttpRequest' },
              body: fd,
            })

            if (res.status === 422) {
              // reload create modal supaya errors blade muncul
              await this.openReportCreateModal(this.modal.createUrl)
              this.notify('Periksa input, ada yang belum valid.', 'error')
              return
            }

            if (!res.ok) throw new Error('HTTP ' + res.status)

            const data = await res.json()
            if (data?.message) this.notify(data.message, 'success')

            // tutup & refresh list biar data baru muncul
            this.closeReportModal()
            window.location.reload()
          } catch (e) {
            this.modal.error = true
            this.notify('Gagal menyimpan laporan.', 'error')
          } finally {
            this.modal.loading = false
          }
        }, { once: true })
      },

      // ========= CLOSE =========
      closeReportModal() {
        this.modal.open = false
        this.modal.loading = false
        this.modal.error = false
        this.modal.html = ''
        this.modal.subtitle = ''
        this.modal.editUrl = ''
        this.modal.printUrl = ''
        this.modal.showUrl = ''
        this.modal.createUrl = ''
        this.modal.mode = 'detail'
        document.documentElement.classList.remove('overflow-hidden')
      },
    }
  }
</script>

</x-app-layout>
