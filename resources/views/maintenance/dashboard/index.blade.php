<x-app-layout>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Maintenance • Dashboard Preventive</h1>
        <p class="text-sm text-slate-500">Ringkasan Corrective + MTTR + MTBF (berdasarkan downtime & breakdown)</p>
      </div>
    </div>

    {{-- Filter --}}
    <form method="GET" class="bg-white rounded-3xl border border-slate-200 p-4 shadow-sm grid grid-cols-1 md:grid-cols-5 gap-3">
      <div>
        <label class="text-xs font-semibold text-slate-600">From</label>
        <input type="date" name="from" value="{{ $from }}"
               class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
      </div>
      <div>
        <label class="text-xs font-semibold text-slate-600">To</label>
        <input type="date" name="to" value="{{ $to }}"
               class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
      </div>
      <div class="md:col-span-2">
        <label class="text-xs font-semibold text-slate-600">Mesin</label>
        <select name="mesin_id" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
          <option value="">Semua Mesin</option>
          @foreach($mesins as $m)
            <option value="{{ $m->id }}" @selected($mesinId == $m->id)>
              {{ $m->kode }}{{ $m->nama ? ' — '.$m->nama : '' }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="flex items-end gap-2">
        <button class="w-full rounded-xl bg-slate-900 text-white px-4 py-2 text-sm font-semibold hover:bg-slate-800">Filter</button>
        <a href="{{ route('maintenance.dashboard.index') }}"
           class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold hover:bg-slate-50 text-center">
          Reset
        </a>
      </div>
    </form>

    {{-- Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-semibold text-slate-500 uppercase">Total Breakdown</div>
        <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $totalBreakdown }}</div>
        <div class="mt-2 text-sm text-slate-500">Dalam range tanggal</div>
      </div>

      <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-semibold text-slate-500 uppercase">Total Downtime</div>
        <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $totalDowntimeMinutes }}</div>
        <div class="mt-2 text-sm text-slate-500">menit (breakdown)</div>
      </div>

      <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-semibold text-slate-500 uppercase">MTTR</div>
        <div class="mt-2 text-3xl font-extrabold text-slate-900">
          {{ $mttrOverall !== null ? $mttrOverall : '-' }}
        </div>
        <div class="mt-2 text-sm text-slate-500">menit / breakdown</div>
      </div>

      <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-semibold text-slate-500 uppercase">MTBF</div>
        <div class="mt-2 text-3xl font-extrabold text-slate-900">
          {{ $mtbfOverall !== null ? $mtbfOverall : '-' }}
        </div>
        <div class="mt-2 text-sm text-slate-500">jam antar breakdown</div>
      </div>
    </div>

    {{-- Top Lists --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
      <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
          <div class="font-extrabold text-slate-900">Top 5 Downtime</div>
          <div class="text-sm text-slate-500">Mesin dengan downtime tertinggi</div>
        </div>
        <table class="w-full text-sm">
          <thead class="bg-slate-50">
            <tr>
              <th class="px-5 py-3 text-left font-bold">Mesin</th>
              <th class="px-5 py-3 text-right font-bold">Downtime (m)</th>
              <th class="px-5 py-3 text-right font-bold">Breakdown</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse($topDowntime as $r)
              <tr>
                <td class="px-5 py-3 font-semibold">{{ $r['kode'] }}</td>
                <td class="px-5 py-3 text-right">{{ $r['downtime_minutes'] }}</td>
                <td class="px-5 py-3 text-right">{{ $r['breakdown_count'] }}</td>
              </tr>
            @empty
              <tr><td colspan="3" class="px-5 py-8 text-center text-slate-500">Belum ada data</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
          <div class="font-extrabold text-slate-900">Top 5 Breakdown</div>
          <div class="text-sm text-slate-500">Mesin paling sering breakdown</div>
        </div>
        <table class="w-full text-sm">
          <thead class="bg-slate-50">
            <tr>
              <th class="px-5 py-3 text-left font-bold">Mesin</th>
              <th class="px-5 py-3 text-right font-bold">Breakdown</th>
              <th class="px-5 py-3 text-right font-bold">MTTR (m)</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse($topBreakdown as $r)
              <tr>
                <td class="px-5 py-3 font-semibold">{{ $r['kode'] }}</td>
                <td class="px-5 py-3 text-right">{{ $r['breakdown_count'] }}</td>
                <td class="px-5 py-3 text-right">{{ $r['mttr_minutes'] ?? '-' }}</td>
              </tr>
            @empty
              <tr><td colspan="3" class="px-5 py-8 text-center text-slate-500">Belum ada data</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    {{-- Table per machine --}}
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="px-5 py-4 border-b border-slate-200">
        <div class="font-extrabold text-slate-900">Rekap Per Mesin</div>
        <div class="text-sm text-slate-500">Breakdown, downtime, MTTR, MTBF, dan top sparepart</div>
      </div>

      <table class="w-full text-sm">
        <thead class="bg-slate-50">
          <tr>
            <th class="px-5 py-3 text-left font-bold">Mesin</th>
            <th class="px-5 py-3 text-right font-bold">Breakdown</th>
            <th class="px-5 py-3 text-right font-bold">Downtime (m)</th>
            <th class="px-5 py-3 text-right font-bold">MTTR (m)</th>
            <th class="px-5 py-3 text-right font-bold">MTBF (jam)</th>
            <th class="px-5 py-3 text-left font-bold">Top Sparepart</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($perMachine as $r)
            <tr class="hover:bg-slate-50">
              <td class="px-5 py-3 font-semibold">{{ $r['kode'] }}</td>
              <td class="px-5 py-3 text-right">{{ $r['breakdown_count'] }}</td>
              <td class="px-5 py-3 text-right">{{ $r['downtime_minutes'] }}</td>
              <td class="px-5 py-3 text-right">{{ $r['mttr_minutes'] ?? '-' }}</td>
              <td class="px-5 py-3 text-right">{{ $r['mtbf_hours'] ?? '-' }}</td>
              <td class="px-5 py-3 text-slate-700">
                @if($r['top_spare']->count())
                  @foreach($r['top_spare'] as $k => $v)
                    <span class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-semibold bg-slate-100 border border-slate-200 mr-1 mb-1">
                      {{ $k }} ({{ $v }})
                    </span>
                  @endforeach
                @else
                  -
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada breakdown di range ini.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

  </div>
</x-app-layout>
