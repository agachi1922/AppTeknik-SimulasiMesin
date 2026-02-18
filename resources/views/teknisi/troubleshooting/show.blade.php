<div class="p-4 sm:p-6 space-y-6">

  <div>
    <h2 class="text-xl font-extrabold text-slate-900">Detail Troubleshooting</h2>
    <p class="text-sm text-slate-500">
      {{ $log->tanggal?->format('d-m-Y') }}
      • Mesin: {{ $log->mesin?->kode ?? '-' }}
    </p>
  </div>

  {{-- INFO --}}
  <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm grid grid-cols-1 md:grid-cols-6 gap-4">

    <div class="md:col-span-2">
      <div class="text-sm font-semibold text-slate-700">PIC / Teknisi</div>
      <div class="mt-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm">
        {{ $log->pic ?? '-' }}
      </div>
    </div>

    <div class="md:col-span-4">
      <div class="text-sm font-semibold text-slate-700">Sparepart</div>
      <div class="mt-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm whitespace-pre-line">
        {{ $log->sparepart ?? '-' }}
      </div>
    </div>

  </div>

  {{-- PERMASALAHAN --}}
  <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
    <div class="text-sm font-bold mb-2">Permasalahan</div>
    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-sm whitespace-pre-line">
      {{ $log->permasalahan ?? '-' }}
    </div>
  </div>

  {{-- PERBAIKAN --}}
  <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
    <div class="text-sm font-bold mb-2">Perbaikan</div>
    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-sm whitespace-pre-line">
      {{ $log->perbaikan ?? '-' }}
    </div>
  </div>

</div>
