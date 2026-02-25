<x-app-layout>
  <div
    x-data="pageToast()"
    x-cloak
    class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6"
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

      <a href="{{ route('teknisi.laporan-harian.create') }}"
         class="inline-flex items-center justify-center rounded-xl bg-slate-900 text-white px-4 py-2.5 text-sm font-semibold hover:bg-slate-800">
        + Tambah Laporan
      </a>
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
                  <a href="{{ route('teknisi.laporan-harian.show', $r) }}"
                     class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">
                    Detail
                  </a>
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
        {{ $reports->links() }}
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
  </script>

</x-app-layout>
