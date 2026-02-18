<x-app-layout>
  <div class="min-h-screen bg-slate-50/40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

      {{-- Header --}}
      <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-extrabold text-slate-900">Tambah Troubleshooting</h1>
          <p class="text-sm text-slate-500">Input kasus troubleshooting mesin.</p>
        </div>

        <a href="{{ route('teknisi.troubleshooting.index') }}"
           class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
          Kembali
        </a>
      </div>

      <form method="POST" action="{{ route('teknisi.troubleshooting.store') }}" class="space-y-6">
        @csrf

        {{-- Card --}}
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm">
          <div class="p-6 sm:p-8 space-y-6">

            {{-- 2 kolom tapi ga terlalu gepeng --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
              <div>
                <label class="text-sm font-semibold text-slate-700">Tanggal</label>
                <input type="date" name="tanggal"
                       value="{{ old('tanggal', now()->toDateString()) }}"
                       class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400">
                @error('tanggal')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
              </div>

              <div>
                <label class="text-sm font-semibold text-slate-700">Mesin</label>
                <select name="mesin_id"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400">
                  <option value="">- pilih mesin -</option>
                  @foreach($mesins as $m)
                    <option value="{{ $m->id }}" @selected(old('mesin_id') == $m->id)>
                      {{ $m->kode }}{{ $m->nama ? ' — '.$m->nama : '' }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div>
                <label class="text-sm font-semibold text-slate-700">PIC</label>
                <input name="pic" value="{{ old('pic') }}" placeholder="Nama PIC"
                       class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400">
              </div>

              <div>
                <label class="text-sm font-semibold text-slate-700">Sparepart</label>
                <input name="sparepart" value="{{ old('sparepart') }}"
                       placeholder="contoh: Heater / Thermocouple / Bearing..."
                       class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400">
              </div>
            </div>

            <div>
              <label class="text-sm font-semibold text-slate-700">Permasalahan</label>
              <textarea name="permasalahan" rows="5"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400"
                        placeholder="Jelaskan masalahnya...">{{ old('permasalahan') }}</textarea>
              @error('permasalahan')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
            </div>

            <div>
              <label class="text-sm font-semibold text-slate-700">Perbaikan</label>
              <textarea name="perbaikan" rows="5"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400"
                        placeholder="Tindakan perbaikan...">{{ old('perbaikan') }}</textarea>
            </div>

          </div>

          {{-- Footer actions --}}
          <div class="px-6 sm:px-8 py-5 border-t border-slate-200 flex items-center justify-end">
            <button class="rounded-xl bg-slate-900 text-white px-6 py-2.5 text-sm font-semibold hover:bg-slate-800">
              Simpan
            </button>
          </div>
        </div>

      </form>
    </div>
  </div>
</x-app-layout>
