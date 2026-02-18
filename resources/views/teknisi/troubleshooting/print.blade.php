<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Print Troubleshooting</title>
  @vite(['resources/css/app.css'])

  <style>
    @media print {
      .no-print { display: none !important; }
      body { background: #fff !important; }
      .print-card { box-shadow: none !important; border-color: #e5e7eb !important; }
    }
  </style>
</head>

<body class="bg-slate-50 p-6 sm:p-8">
  <div class="max-w-3xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="flex items-start justify-between gap-4">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900 leading-tight">
          Laporan Troubleshooting
        </h1>

        <div class="mt-1 text-sm text-slate-600">
          <span class="font-semibold">{{ $log->tanggal?->format('d-m-Y') }}</span>
          <span class="mx-2">•</span>
          Mesin: <span class="font-semibold">{{ $log->mesin?->kode ?? '-' }}</span>
          @if(!empty($log->mesin?->nama_mesin))
            <span class="text-slate-500">— {{ $log->mesin->nama_mesin }}</span>
          @endif
        </div>
      </div>

      <div class="no-print flex gap-2">
        <button onclick="window.print()"
          class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm font-semibold hover:bg-slate-800">
          Print
        </button>
      </div>
    </div>

    {{-- CARD --}}
    <div class="print-card bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="p-6 sm:p-8 space-y-6">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">PIC</div>
            <div class="mt-1 font-semibold text-slate-900">
              {{ $log->pic ?? '-' }}
            </div>
          </div>

          <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Sparepart</div>
            <div class="mt-1 font-semibold text-slate-900 whitespace-pre-wrap">
              {{ $log->sparepart ?? '-' }}
            </div>
          </div>
        </div>

        <div class="rounded-2xl border border-slate-200 p-5">
          <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Permasalahan</div>
          <div class="mt-2 text-sm font-semibold text-slate-900 whitespace-pre-wrap leading-relaxed">
            {{ $log->permasalahan ?? '-' }}
          </div>
        </div>

        <div class="rounded-2xl border border-slate-200 p-5">
          <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Perbaikan</div>
          <div class="mt-2 text-sm font-semibold text-slate-900 whitespace-pre-wrap leading-relaxed">
            {{ $log->perbaikan ?? '-' }}
          </div>
        </div>

      </div>

      <div class="px-6 sm:px-8 py-4 border-t border-slate-200 text-xs text-slate-500">
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}
      </div>
    </div>

  </div>

  {{-- OPTIONAL: auto print (kalau mau, uncomment) --}}
  {{-- <script>window.onload = () => window.print();</script> --}}
</body>
</html>
