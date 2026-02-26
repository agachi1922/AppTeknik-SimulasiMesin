{{-- resources/views/teknisi/laporan-harian/_show_body.blade.php --}}

{{-- ================= INFO CARD ================= --}}
<div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm grid grid-cols-1 md:grid-cols-6 gap-4">

  <div class="md:col-span-2">
    <div class="text-sm font-semibold text-slate-700">Produk</div>
    <div class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-800">
      {{ $report->produk ?? '-' }}
    </div>
  </div>

  <div class="md:col-span-2">
    <div class="text-sm font-semibold text-slate-700">Bahan</div>
    <div class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-800">
      {{ $report->bahan ?? '-' }}
    </div>
  </div>

  <div>
    <div class="text-sm font-semibold text-slate-700">Inject / Blowing No.</div>
    <div class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-800">
      {{ $report->inject_blowing_no ?? '-' }}
    </div>
  </div>

  <div>
    <div class="text-sm font-semibold text-slate-700">CT</div>
    <div class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-800">
      {{ $report->ct ?? '-' }}
    </div>
  </div>

  <div class="md:col-span-2">
    <div class="text-sm font-semibold text-slate-700">PIC / Teknisi</div>
    <div class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-800">
      {{ $report->pic ?? '-' }}
    </div>
  </div>

  <div class="md:col-span-6">
    <div class="text-sm font-semibold text-slate-700">Catatan</div>
    <div class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-800 whitespace-pre-line">
      {{ $report->catatan ?? '-' }}
    </div>
  </div>

</div>

<div class="h-5"></div>

{{-- ================= TABLE ================= --}}
<div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="min-w-[1200px] w-full text-sm border-collapse">
      <thead class="bg-slate-50 text-slate-700">
        <tr>
          <th class="px-3 py-3 text-left font-bold border-r border-slate-300">Jam</th>

          @foreach(['T1','T2','T3','T4','T5','T6','T7','T8'] as $t)
            <th class="px-3 py-3 text-center font-bold border-r border-slate-300">
              {{ $t }}
            </th>
          @endforeach

          <th class="px-3 py-3 text-center font-bold border-r border-slate-300">Speed</th>
          <th class="px-3 py-3 text-center font-bold border-r border-slate-300">Press</th>
          <th class="px-3 py-3 text-center font-bold border-r border-slate-300">Inject</th>
          <th class="px-3 py-3 text-center font-bold border-r border-slate-300">Cool</th>
          <th class="px-3 py-3 text-center font-bold border-r border-slate-300">CT</th>
          <th class="px-3 py-3 text-center font-bold">Produksi</th>
        </tr>
      </thead>

      <tbody class="divide-y divide-slate-100">
        @foreach($jamList as $jam)
          @php $row = $byJam[$jam] ?? null; @endphp
          <tr class="hover:bg-slate-50">

            <td class="px-3 py-2 font-semibold border-r border-slate-200">
              {{ $jam }}
            </td>

            <td class="px-3 py-2 text-center border-r border-slate-200">{{ $row->mould_t1 ?? '' }}</td>
            <td class="px-3 py-2 text-center border-r border-slate-200">{{ $row->mould_t2 ?? '' }}</td>
            <td class="px-3 py-2 text-center border-r border-slate-200">{{ $row->mould_t3 ?? '' }}</td>
            <td class="px-3 py-2 text-center border-r border-slate-300">{{ $row->mould_t4 ?? '' }}</td>

            <td class="px-3 py-2 text-center border-r border-slate-200">{{ $row->barrel_t5 ?? '' }}</td>
            <td class="px-3 py-2 text-center border-r border-slate-200">{{ $row->barrel_t6 ?? '' }}</td>
            <td class="px-3 py-2 text-center border-r border-slate-200">{{ $row->barrel_t7 ?? '' }}</td>
            <td class="px-3 py-2 text-center border-r border-slate-300">{{ $row->barrel_t8 ?? '' }}</td>

            <td class="px-3 py-2 text-center border-r border-slate-200">{{ $row->speed ?? '' }}</td>
            <td class="px-3 py-2 text-center border-r border-slate-200">{{ $row->press ?? '' }}</td>

            <td class="px-3 py-2 text-center border-r border-slate-200">{{ $row->time_inject ?? '' }}</td>
            <td class="px-3 py-2 text-center border-r border-slate-200">{{ $row->time_cool ?? '' }}</td>
            <td class="px-3 py-2 text-center border-r border-slate-300">{{ $row->time_ct ?? '' }}</td>

            <td class="px-3 py-2 text-center font-semibold">
              {{ $row->produksi ?? '' }}
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

{{-- ================= DELETE BUTTON ================= --}}
<div class="flex justify-between items-center pt-4 border-t border-slate-200 mt-5">
  <form action="{{ route('teknisi.laporan-harian.destroy', $report) }}" method="POST"
        onsubmit="return confirm('Yakin hapus laporan ini?')">
    @csrf
    @method('DELETE')

    <button type="submit"
      class="rounded-xl border border-rose-200 bg-rose-50 text-rose-700 px-4 py-2 text-sm font-semibold hover:bg-rose-100">
      Delete
    </button>
  </form>

  <div></div>
</div>
