<x-app-layout>
  <div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 space-y-6">

    <div class="flex items-end justify-between">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Detail Troubleshooting</h1>
        <p class="text-sm text-slate-500">
          {{ $log->tanggal?->format('d-m-Y') }} • Mesin: {{ $log->mesin?->kode ?? '-' }}
        </p>
      </div>

      <div class="flex gap-2">
        <a href="{{ route('teknisi.troubleshooting.index') }}"
           class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold hover:bg-slate-50">
          Kembali
        </a>
        <a href="{{ route('teknisi.troubleshooting.edit', $log) }}"
           class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold hover:bg-slate-50">
          Edit
        </a>
        <a href="{{ route('teknisi.troubleshooting.print', $log) }}" target="_blank"
           class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm font-semibold hover:bg-slate-800">
          Print
        </a>
      </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm space-y-4 text-sm">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <div class="text-xs text-slate-500">PIC</div>
          <div class="font-semibold">{{ $log->pic ?? '-' }}</div>
        </div>
        <div class="md:col-span-2">
          <div class="text-xs text-slate-500">Sparepart</div>
          <div class="font-semibold whitespace-pre-wrap">{{ $log->sparepart ?? '-' }}</div>
        </div>
      </div>

      <div>
        <div class="text-xs text-slate-500">Permasalahan</div>
        <div class="font-semibold whitespace-pre-wrap">{{ $log->permasalahan }}</div>
      </div>

      <div>
        <div class="text-xs text-slate-500">Perbaikan</div>
        <div class="font-semibold whitespace-pre-wrap">{{ $log->perbaikan ?? '-' }}</div>
      </div>
    </div>

  </div>
</x-app-layout>
