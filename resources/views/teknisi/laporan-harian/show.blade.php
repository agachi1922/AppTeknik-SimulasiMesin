<x-app-layout>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">

    {{-- ================= HEADER ================= --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Detail Laporan Harian</h1>
        <p class="text-sm text-slate-500">
          {{ $report->tanggal?->format('d-m-Y') }}
          • Mesin: {{ $report->mesin?->kode ?? '-' }}
          • Shift: {{ $report->shift ?? '-' }}
        </p>
      </div>

      <div class="flex gap-2">
        <a href="{{ route('teknisi.laporan-harian.index') }}"
           class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
          ← Kembali
        </a>

        <a href="{{ route('teknisi.laporan-harian.edit', $report) }}"
           class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold hover:bg-slate-50">
          Edit
        </a>

        <a href="{{ route('teknisi.laporan-harian.print', $report) }}" target="_blank"
           class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm font-semibold hover:bg-slate-800">
          Print
        </a>
      </div>
    </div>

    {{-- BODY --}}
    @include('teknisi.laporan-harian._show_body')

  </div>
</x-app-layout>
