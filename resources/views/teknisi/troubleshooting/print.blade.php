<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Print Troubleshooting</title>
  @vite(['resources/css/app.css'])
</head>
<body class="p-8">
  <div class="max-w-3xl mx-auto space-y-4">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-xl font-extrabold">Laporan Troubleshooting</h1>
        <div class="text-sm text-slate-600">
          {{ $log->tanggal?->format('d-m-Y') }} • Mesin: {{ $log->mesin?->kode ?? '-' }}
        </div>
      </div>
      <button onclick="window.print()"
        class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">
        Print
      </button>
    </div>

    <div class="border rounded-xl p-4 text-sm space-y-3">
      <div><div class="text-slate-500 text-xs">PIC</div><div class="font-semibold">{{ $log->pic ?? '-' }}</div></div>
      <div><div class="text-slate-500 text-xs">Sparepart</div><div class="font-semibold whitespace-pre-wrap">{{ $log->sparepart ?? '-' }}</div></div>
      <div><div class="text-slate-500 text-xs">Permasalahan</div><div class="font-semibold whitespace-pre-wrap">{{ $log->permasalahan }}</div></div>
      <div><div class="text-slate-500 text-xs">Perbaikan</div><div class="font-semibold whitespace-pre-wrap">{{ $log->perbaikan ?? '-' }}</div></div>
    </div>
  </div>

  <script>window.onload = () => { /* optional auto print */ };</script>
</body>
</html>
