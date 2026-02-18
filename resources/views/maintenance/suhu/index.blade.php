<x-app-layout>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-800">Laporan Suhu Mesin</h1>
        <p class="text-sm text-slate-500">Input suhu motor per tanggal (format bulanan).</p>
      </div>

<form method="GET" class="flex items-end gap-2">
  <div>
    <label class="block text-xs font-semibold text-slate-600 mb-1">Bulan</label>
    <select name="bulan" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
      @php
        $bulanList = [
          1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
          5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
          9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
      @endphp

      @foreach($bulanList as $num => $nama)
        <option value="{{ $num }}" @selected($num == $bulan)>
          {{ $nama }}
        </option>
      @endforeach
    </select>
  </div>

  <div>
    <label class="block text-xs font-semibold text-slate-600 mb-1">Tahun</label>
    <input name="tahun" value="{{ $tahun }}"
           class="w-28 rounded-xl border border-slate-200 px-3 py-2 text-sm"/>
  </div>

  <button class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm font-semibold hover:bg-slate-800">
    Tampilkan
  </button>
</form>

    </div>

    @if(session('status'))
      <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800 text-sm">
        {{ session('status') }}
      </div>
    @endif

    <form method="POST" action="{{ route('maintenance.suhu.store') }}" class="space-y-4">
      @csrf
      <input type="hidden" name="bulan" value="{{ $bulan }}">
      <input type="hidden" name="tahun" value="{{ $tahun }}">

      <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div class="sm:col-span-1">
            <label class="text-sm font-semibold text-slate-700">PIC / Petugas</label>
            <input name="pic"
                   value="{{ old('pic', auth()->user()->name) }}"
                   class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 focus:outline-none"
                   placeholder="Nama PIC">
          </div>

          <div class="sm:col-span-2 flex items-end justify-end">
            <button class="rounded-2xl bg-blue-950 text-white px-5 py-2.5 text-sm font-bold hover:bg-blue-900">
              Simpan
            </button>
          </div>
        </div>
      </div>

        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
          <div class="overflow-x-auto">
            <table class="min-w-[1200px] w-full text-sm border-separate border-spacing-0">
              <thead class="bg-slate-50">
                <tr>
                  {{-- Sticky col 1: Mesin --}}
                  <th
                    class="sticky top-0 z-30 border-b border-slate-200 px-4 py-3 text-left font-bold text-slate-700"
                    style="left:0; width:160px; min-width:160px; background:#f8fafc;"
                  >
                    Mesin
                  </th>

                  {{-- Sticky col 2: Motor --}}
                  <th
                    class="sticky top-0 z-30 border-b border-slate-200 px-4 py-3 text-left font-bold text-slate-700"
                    style="left:160px; width:176px; min-width:176px; background:#f8fafc;"
                  >
                    Motor
                  </th>

                  @foreach($dates as $dt)
                    @php $d = \Carbon\Carbon::parse($dt)->day; @endphp
                    <th class="sticky top-0 z-20 border-b border-slate-200 px-2 py-3 text-center font-bold text-slate-700"
                        style="background:#f8fafc; width:64px; min-width:64px;">
                      {{ $d }}
                    </th>
                  @endforeach
                </tr>
              </thead>

              <tbody>
                @foreach($matrix as $mesinKode => $cfg)
                  @php $motors = $cfg['motors']; @endphp

                  @foreach($motors as $idx => $motorName)
                    <tr class="hover:bg-slate-50/60">
                      {{-- Sticky Mesin (rowspan) --}}
                      @if($idx === 0)
                        <td
                          rowspan="{{ count($motors) }}"
                          class="sticky z-10 border-b border-slate-100 px-4 py-3 align-top"
                          style="left:0; width:160px; min-width:160px; background:#ffffff;"
                        >
                          <div class="font-extrabold text-slate-800">{{ $mesinKode }}</div>
                          <div class="text-xs font-medium text-slate-500">{{ $cfg['machine']->nama ?? '' }}</div>

                          {{-- garis pemisah kanan biar ga “nabrak” --}}
                          <div class="pointer-events-none absolute top-0 right-0 h-full w-[1px] bg-slate-200"></div>
                        </td>
                      @endif

                      {{-- Sticky Motor --}}
                      <td
                        class="sticky z-10 border-b border-slate-100 px-4 py-3 font-semibold text-slate-700"
                        style="left:160px; width:176px; min-width:176px; background:#ffffff;"
                      >
                        {{ $motorName }}

                        {{-- garis pemisah kanan --}}
                        <div class="pointer-events-none absolute top-0 right-0 h-full w-[1px] bg-slate-200"></div>
                      </td>

                      {{-- Cells --}}
                      @foreach($dates as $dt)
                        @php $val = $values[$mesinKode][$motorName][$dt] ?? null; @endphp

                        <td class="border-b border-slate-100 px-2 py-2 text-center align-middle">
                          <input
                            inputmode="decimal"
                            name="temps[{{ $mesinKode }}][{{ $motorName }}][{{ $dt }}]"
                            value="{{ old("temps.$mesinKode.$motorName.$dt", $val) }}"
                            class="w-14 rounded-lg border border-slate-200 px-2 py-1 text-xs text-center focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                            placeholder="-"
                          >
                        </td>
                      @endforeach
                    </tr>
                  @endforeach
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
    </form>

  </div>
</x-app-layout>
