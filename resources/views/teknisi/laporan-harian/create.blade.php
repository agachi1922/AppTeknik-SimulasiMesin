<x-app-layout>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">

    <div class="flex items-end justify-between">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Teknisi • Laporan Harian Pemeriksaan Mesin</h1>
        <p class="text-sm text-slate-500">Input pengecekan per jam seperti form kertas.</p>
      </div>

      <a href="{{ route('teknisi.laporan-harian.index') }}"
         class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50">
        Kembali
      </a>
    </div>

    <form method="POST" action="{{ route('teknisi.laporan-harian.store') }}" class="space-y-6">
      @csrf

      {{-- Header info --}}
      <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm grid grid-cols-1 md:grid-cols-6 gap-4">
        <div class="md:col-span-2">
          <label class="text-sm font-semibold text-slate-700">Tanggal</label>
          <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}"
                 class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500/30">
          @error('tanggal')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
        </div>

        <div>
          <label class="text-sm font-semibold text-slate-700">Shift</label>
          <input name="shift" value="{{ old('shift') }}" placeholder="Shift 1 / 2 / 3"
                 class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500/30">
        </div>

        <div class="md:col-span-2">
          <label class="text-sm font-semibold text-slate-700">Mesin</label>
          <select name="mesin_id"
                  class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500/30">
            <option value="">- pilih mesin -</option>
            @foreach($mesins as $m)
              <option value="{{ $m->id }}" @selected(old('mesin_id') == $m->id)>
                {{ $m->kode }}{{ $m->nama_mesin ? ' — '.$m->nama_mesin : '' }}
              </option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="text-sm font-semibold text-slate-700">PIC / Teknisi</label>
          <input name="pic"
                 value="{{ old('pic', auth()->user()->name) }}"
                 placeholder="Nama teknisi / PIC"
                 class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 focus:outline-none">
        </div>

        <div>
          <label class="text-sm font-semibold text-slate-700">CT</label>
          <input name="ct" value="{{ old('ct') }}" placeholder="CT"
                 class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500/30">
        </div>

        <div class="md:col-span-2">
          <label class="text-sm font-semibold text-slate-700">Produk</label>
          <input name="produk" value="{{ old('produk') }}" placeholder="Produk"
                 class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500/30">
        </div>

        <div class="md:col-span-2">
          <label class="text-sm font-semibold text-slate-700">Bahan</label>
          <input name="bahan" value="{{ old('bahan') }}" placeholder="Bahan"
                 class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500/30">
        </div>

        <div>
          <label class="text-sm font-semibold text-slate-700">Inject / Blowing No.</label>
          <input name="inject_blowing_no" value="{{ old('inject_blowing_no') }}" placeholder="No"
                 class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500/30">
        </div>

        <div class="md:col-span-6">
          <label class="text-sm font-semibold text-slate-700">Catatan</label>
          <textarea name="catatan" rows="2"
                    class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500/30"
                    placeholder="Catatan opsional...">{{ old('catatan') }}</textarea>
        </div>
      </div>

      {{-- Table --}}
      <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
          <div class="font-bold text-slate-900">Data Pemeriksaan per Jam</div>
          <div class="text-xs text-slate-500">Isi sesuai form. Kosongkan jika tidak ada.</div>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-[1200px] w-full text-sm">
            <thead class="bg-slate-50 text-slate-700">
              <tr>
                <th class="px-3 py-3 text-left font-bold">Jam</th>
                <th class="px-3 py-3 text-left font-bold" colspan="4">Temp Mould (T1-T4)</th>
                <th class="px-3 py-3 text-left font-bold" colspan="4">Temp Barrel (T5-T8)</th>
                <th class="px-3 py-3 text-left font-bold">Speed</th>
                <th class="px-3 py-3 text-left font-bold">Press</th>
                <th class="px-3 py-3 text-left font-bold" colspan="3">Time (Inject/Cool/CT)</th>
                <th class="px-3 py-3 text-left font-bold">Produksi</th>
              </tr>
              <tr class="text-xs">
                <th class="px-3 pb-3"></th>
                @foreach(['T1','T2','T3','T4'] as $t)
                  <th class="px-3 pb-3">{{ $t }}</th>
                @endforeach
                @foreach(['T5','T6','T7','T8'] as $t)
                  <th class="px-3 pb-3">{{ $t }}</th>
                @endforeach
                <th class="px-3 pb-3"></th>
                <th class="px-3 pb-3"></th>
                <th class="px-3 pb-3">Inject</th>
                <th class="px-3 pb-3">Cool</th>
                <th class="px-3 pb-3">CT</th>
                <th class="px-3 pb-3"></th>
              </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
              @foreach($jamList as $i => $jam)
                <tr>
                  <td class="px-3 py-2 font-semibold text-slate-800">
                    {{ $jam }}
                    <input type="hidden" name="rows[{{ $i }}][jam]" value="{{ $jam }}">
                  </td>

                  {{-- mould --}}
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][mould_t1]" value="{{ old("rows.$i.mould_t1") }}" class="w-20 rounded-lg border-slate-200" /></td>
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][mould_t2]" value="{{ old("rows.$i.mould_t2") }}" class="w-20 rounded-lg border-slate-200" /></td>
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][mould_t3]" value="{{ old("rows.$i.mould_t3") }}" class="w-20 rounded-lg border-slate-200" /></td>
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][mould_t4]" value="{{ old("rows.$i.mould_t4") }}" class="w-20 rounded-lg border-slate-200" /></td>

                  {{-- barrel --}}
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][barrel_t5]" value="{{ old("rows.$i.barrel_t5") }}" class="w-20 rounded-lg border-slate-200" /></td>
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][barrel_t6]" value="{{ old("rows.$i.barrel_t6") }}" class="w-20 rounded-lg border-slate-200" /></td>
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][barrel_t7]" value="{{ old("rows.$i.barrel_t7") }}" class="w-20 rounded-lg border-slate-200" /></td>
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][barrel_t8]" value="{{ old("rows.$i.barrel_t8") }}" class="w-20 rounded-lg border-slate-200" /></td>

                  <td class="px-3 py-2"><input name="rows[{{ $i }}][speed]" value="{{ old("rows.$i.speed") }}" class="w-24 rounded-lg border-slate-200" /></td>
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][press]" value="{{ old("rows.$i.press") }}" class="w-24 rounded-lg border-slate-200" /></td>

                  <td class="px-3 py-2"><input name="rows[{{ $i }}][time_inject]" value="{{ old("rows.$i.time_inject") }}" class="w-24 rounded-lg border-slate-200" /></td>
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][time_cool]" value="{{ old("rows.$i.time_cool") }}" class="w-24 rounded-lg border-slate-200" /></td>
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][time_ct]" value="{{ old("rows.$i.time_ct") }}" class="w-24 rounded-lg border-slate-200" /></td>

                  <td class="px-3 py-2">
                    <input name="rows[{{ $i }}][produksi]" value="{{ old("rows.$i.produksi") }}"
                           placeholder="T/N/AG..."
                           class="w-24 rounded-lg border-slate-200" />
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-200 flex items-center justify-end gap-2">
          <button type="submit"
                  class="rounded-xl bg-slate-900 text-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-800">
            Simpan Laporan
          </button>
        </div>
      </div>

    </form>
  </div>
</x-app-layout>
