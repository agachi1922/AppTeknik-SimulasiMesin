<x-app-layout>
  <div class="max-w-3xl mx-auto px-4 py-8 space-y-6">

    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Detail Suhu Mesin</h1>
        <p class="text-sm text-slate-500">{{ $log->tanggal?->format('d-m-Y') }} • {{ substr($log->jam,0,5) }}</p>
      </div>

      <div class="flex gap-2">
        <a href="{{ route('maintenance.suhu.index') }}"
           class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold hover:bg-slate-50">
          Kembali
        </a>
        <a href="{{ route('maintenance.suhu.print', $log) }}" target="_blank"
           class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm font-semibold hover:bg-slate-800">
          Print
        </a>
      </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 p-6 space-y-3 text-sm">
      <div><span class="text-slate-500">Mesin:</span> <b>{{ $log->mesin?->kode ?? '-' }}</b></div>
      <div><span class="text-slate-500">Titik:</span> <b>{{ $log->titik }}</b></div>
      <div><span class="text-slate-500">Suhu:</span> <b>{{ $log->suhu }} °C</b></div>
      <div><span class="text-slate-500">PIC:</span> <b>{{ $log->pic ?? '-' }}</b></div>
      <div class="pt-2">
        <div class="text-slate-500 text-xs font-semibold mb-1">Keterangan</div>
        <div class="whitespace-pre-wrap">{{ $log->keterangan ?? '-' }}</div>
      </div>
    </div>

  </div>
</x-app-layout>
