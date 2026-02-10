<x-app-layout>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Maintenance • Perbaikan Harian</h1>
        <p class="text-sm text-slate-500">Ada sparepart + breakdown + downtime (MTTR/MTBF).</p>
      </div>

      <a href="{{ route('maintenance.perbaikan-harian.create') }}"
         class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm font-semibold hover:bg-slate-800">
        + Tambah Perbaikan
      </a>
    </div>

    <form method="GET" class="bg-white rounded-3xl border border-slate-200 p-4 shadow-sm grid grid-cols-1 sm:grid-cols-5 gap-3">
      <div class="sm:col-span-2">
        <label class="text-xs font-semibold text-slate-600">Cari</label>
        <input name="q" value="{{ $q }}" placeholder="Cari permasalahan / perbaikan / PIC / sparepart..."
               class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
      </div>

      <div>
        <label class="text-xs font-semibold text-slate-600">Tanggal</label>
        <input type="date" name="tanggal" value="{{ $qTanggal }}"
               class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
      </div>

      <div>
        <label class="text-xs font-semibold text-slate-600">Mesin</label>
        <select name="mesin_id" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
          <option value="">Semua</option>
          @foreach($mesins as $m)
            <option value="{{ $m->id }}" @selected($qMesin == $m->id)>{{ $m->kode }}{{ $m->nama ? ' — '.$m->nama : '' }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="text-xs font-semibold text-slate-600">Breakdown</label>
        <select name="breakdown" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
          <option value="">Semua</option>
          <option value="1" @selected($qBreakdown === '1')>Ya</option>
          <option value="0" @selected($qBreakdown === '0')>Tidak</option>
        </select>
      </div>

      <div class="sm:col-span-5 flex items-center gap-2">
        <button class="rounded-xl bg-white border border-slate-200 px-4 py-2 text-sm font-semibold hover:bg-slate-50">Filter</button>
        <a href="{{ route('maintenance.perbaikan-harian.index') }}"
           class="rounded-xl bg-white border border-slate-200 px-4 py-2 text-sm font-semibold hover:bg-slate-50">Reset</a>
      </div>
    </form>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-700">
          <tr>
            <th class="px-5 py-3 text-left font-bold">Tanggal</th>
            <th class="px-5 py-3 text-left font-bold">Mesin</th>
            <th class="px-5 py-3 text-left font-bold">Permasalahan</th>
            <th class="px-5 py-3 text-left font-bold">Breakdown</th>
            <th class="px-5 py-3 text-left font-bold">Downtime</th>
            <th class="px-5 py-3 text-right font-bold">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($logs as $l)
            <tr class="hover:bg-slate-50">
              <td class="px-5 py-3 font-semibold">{{ $l->tanggal?->format('d-m-Y') }}</td>
              <td class="px-5 py-3">{{ $l->mesin?->kode ?? '-' }}</td>
              <td class="px-5 py-3 text-slate-700">{{ \Illuminate\Support\Str::limit($l->permasalahan, 70) }}</td>
              <td class="px-5 py-3">
                @if($l->is_breakdown)
                  <span class="inline-flex px-2 py-1 rounded-lg text-xs font-bold bg-red-50 text-red-700 border border-red-200">YA</span>
                @else
                  <span class="inline-flex px-2 py-1 rounded-lg text-xs font-bold bg-slate-50 text-slate-700 border border-slate-200">TIDAK</span>
                @endif
              </td>
              <td class="px-5 py-3">
                {{ $l->downtime_minutes !== null ? ($l->downtime_minutes.' menit') : '-' }}
              </td>
              <td class="px-5 py-3 text-right">
                <a href="{{ route('maintenance.perbaikan-harian.show', $l) }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">
                  Detail
                </a>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada data.</td></tr>
          @endforelse
        </tbody>
      </table>

      <div class="px-5 py-4 border-t border-slate-200">
        {{ $logs->links() }}
      </div>
    </div>

  </div>
</x-app-layout>
