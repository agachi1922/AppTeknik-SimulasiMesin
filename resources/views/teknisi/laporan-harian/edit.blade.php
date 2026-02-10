<x-app-layout>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Teknisi • Edit Laporan Harian</h1>
        <p class="text-sm text-slate-500">Perbarui data pemeriksaan per jam.</p>
      </div>

      <a href="{{ route('teknisi.laporan-harian.show', $report) }}"
         class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50">
        Kembali
      </a>
    </div>

    <form method="POST" action="{{ route('teknisi.laporan-harian.update', $report) }}" class="space-y-6">
      @csrf
      @method('PUT')

      {{-- HEADER --}}
      <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm grid grid-cols-1 md:grid-cols-6 gap-4">

          <div class="md:col-span-2">
            <label class="text-sm font-semibold text-slate-700">Tanggal</label>
            <input type="date" name="tanggal"
                   value="{{ old('tanggal', optional($report->tanggal)->toDateString()) }}"
                   class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 focus:outline-none">
            @error('tanggal')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
          </div>

          <div>
            <label class="text-sm font-semibold text-slate-700">Shift</label>
            <input name="shift"
                   value="{{ old('shift', $report->shift) }}"
                   placeholder="Shift 1 / 2 / 3"
                   class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 focus:outline-none">
          </div>

          <div class="md:col-span-2">
            <label class="text-sm font-semibold text-slate-700">Mesin</label>
            <select name="mesin_id"
                    class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 focus:outline-none">
              <option value="">- pilih mesin -</option>
              @foreach($mesins as $m)
                <option value="{{ $m->id }}" @selected(old('mesin_id', $report->mesin_id) == $m->id)>
                  {{ $m->kode }}{{ $m->nama_mesin ? ' — '.$m->nama_mesin : '' }}
                </option>
              @endforeach
            </select>
          </div>

          <div>
            <label class="text-sm font-semibold text-slate-700">PIC / Teknisi</label>
            <input name="pic"
                   value="{{ old('pic', $report->pic ?? auth()->user()->name) }}"
                   placeholder="Nama teknisi / PIC"
                   class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 focus:outline-none">
            @error('pic')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
          </div>

          <div>
            <label class="text-sm font-semibold text-slate-700">CT</label>
            <input name="ct"
                   value="{{ old('ct', $report->ct) }}"
                   placeholder="CT"
                   class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 focus:outline-none">
          </div>

          <div class="md:col-span-2">
            <label class="text-sm font-semibold text-slate-700">Produk</label>
            <input name="produk"
                   value="{{ old('produk', $report->produk) }}"
                   placeholder="Produk"
                   class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 focus:outline-none">
          </div>

          <div class="md:col-span-2">
            <label class="text-sm font-semibold text-slate-700">Bahan</label>
            <input name="bahan"
                   value="{{ old('bahan', $report->bahan) }}"
                   placeholder="Bahan"
                   class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 focus:outline-none">
          </div>

          <div>
            <label class="text-sm font-semibold text-slate-700">Inject / Blowing No.</label>
            <input name="inject_blowing_no"
                   value="{{ old('inject_blowing_no', $report->inject_blowing_no) }}"
                   placeholder="No"
                   class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 focus:outline-none">
          </div>

          <div class="md:col-span-6">
            <label class="text-sm font-semibold text-slate-700">Catatan</label>
            <textarea name="catatan" rows="2"
                      class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 focus:outline-none"
                      placeholder="Catatan opsional...">{{ old('catatan', $report->catatan) }}</textarea>
          </div>

      </div>

      {{-- TABLE --}}
      <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
          <div class="font-bold text-slate-900">Data Pemeriksaan per Jam</div>
          <div class="text-xs text-slate-500">Isi sesuai form. Kosongkan jika tidak ada.</div>
        </div>

        @php
          $cell = "w-20 rounded-lg border border-slate-200 px-2 py-1.5 text-sm focus:ring-2 focus:ring-blue-500/30 focus:outline-none";
          $cellWide = "w-24 rounded-lg border border-slate-200 px-2 py-1.5 text-sm focus:ring-2 focus:ring-blue-500/30 focus:outline-none";
        @endphp

        <div class="overflow-x-auto">
          <table class="min-w-[1200px] w-full text-sm">
            <thead class="bg-slate-50 text-slate-700">
              <tr>
                <th class="px-3 py-3 text-left font-bold">Jam</th>
                <th class="px-3 py-3 text-left font-bold" colspan="4">Temp Mould (T1-T4)</th>
                <th class="px-3 py-3 text-left font-bold" colspan="4">Temp Barrel (T5-T8)</th>
                <th class="px-3 py-3 text-left font-bold">Speed</th>
                <th class="px-3 py-3 text-left font-bold">Press</th>
                <th class="px-3 py-3 text-left font-bold" colspan="3">Time</th>
                <th class="px-3 py-3 text-left font-bold">Produksi</th>
              </tr>
              <tr class="text-xs">
                <th class="px-3 pb-3"></th>
                @foreach(['T1','T2','T3','T4'] as $t) <th class="px-3 pb-3">{{ $t }}</th> @endforeach
                @foreach(['T5','T6','T7','T8'] as $t) <th class="px-3 pb-3">{{ $t }}</th> @endforeach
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
                @php
                  $row = $byJam[$jam] ?? null;
                @endphp
                <tr>
                  <td class="px-3 py-2 font-semibold text-slate-800 whitespace-nowrap">
                    {{ $jam }}
                    <input type="hidden" name="rows[{{ $i }}][jam]" value="{{ $jam }}">
                  </td>

                  {{-- mould --}}
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][mould_t1]" value="{{ old("rows.$i.mould_t1", $row->mould_t1 ?? '') }}" class="{{ $cell }}" /></td>
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][mould_t2]" value="{{ old("rows.$i.mould_t2", $row->mould_t2 ?? '') }}" class="{{ $cell }}" /></td>
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][mould_t3]" value="{{ old("rows.$i.mould_t3", $row->mould_t3 ?? '') }}" class="{{ $cell }}" /></td>
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][mould_t4]" value="{{ old("rows.$i.mould_t4", $row->mould_t4 ?? '') }}" class="{{ $cell }}" /></td>

                  {{-- barrel --}}
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][barrel_t5]" value="{{ old("rows.$i.barrel_t5", $row->barrel_t5 ?? '') }}" class="{{ $cell }}" /></td>
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][barrel_t6]" value="{{ old("rows.$i.barrel_t6", $row->barrel_t6 ?? '') }}" class="{{ $cell }}" /></td>
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][barrel_t7]" value="{{ old("rows.$i.barrel_t7", $row->barrel_t7 ?? '') }}" class="{{ $cell }}" /></td>
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][barrel_t8]" value="{{ old("rows.$i.barrel_t8", $row->barrel_t8 ?? '') }}" class="{{ $cell }}" /></td>

                  <td class="px-3 py-2"><input name="rows[{{ $i }}][speed]" value="{{ old("rows.$i.speed", $row->speed ?? '') }}" class="{{ $cellWide }}" /></td>
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][press]" value="{{ old("rows.$i.press", $row->press ?? '') }}" class="{{ $cellWide }}" /></td>

                  <td class="px-3 py-2"><input name="rows[{{ $i }}][time_inject]" value="{{ old("rows.$i.time_inject", $row->time_inject ?? '') }}" class="{{ $cellWide }}" /></td>
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][time_cool]" value="{{ old("rows.$i.time_cool", $row->time_cool ?? '') }}" class="{{ $cellWide }}" /></td>
                  <td class="px-3 py-2"><input name="rows[{{ $i }}][time_ct]" value="{{ old("rows.$i.time_ct", $row->time_ct ?? '') }}" class="{{ $cellWide }}" /></td>

                  <td class="px-3 py-2">
                    <input name="rows[{{ $i }}][produksi]"
                           value="{{ old("rows.$i.produksi", $row->produksi ?? '') }}"
                           placeholder="T/N/AG..."
                           class="{{ $cellWide }}" />
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-200 flex items-center justify-end gap-2">
          <button type="submit"
                  class="rounded-xl bg-slate-900 text-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-800">
            Simpan Perubahan
          </button>
        </div>
      </div>

    </form>
  </div>
</x-app-layout>
