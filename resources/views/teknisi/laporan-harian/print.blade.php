<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Print Laporan Harian</title>
  <style>
    body { font-family: Arial, sans-serif; color:#111; }
    .wrap { padding: 16px; }
    h2 { margin: 0 0 6px; }
    .meta { font-size: 12px; margin-bottom: 12px; }
    table { width: 100%; border-collapse: collapse; font-size: 12px; }
    th, td { border: 1px solid #333; padding: 6px; }
    th { background: #f2f2f2; }
    @media print { .no-print { display:none; } }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="no-print" style="margin-bottom:10px;">
      <button onclick="window.print()">Print</button>
    </div>

    <h2>Laporan Harian Pemeriksaan Mesin</h2>
    <div class="meta">
      Tanggal: <b>{{ $report->tanggal?->format('d-m-Y') }}</b> |
      Mesin: <b>{{ $report->mesin?->kode_mesin ?? '-' }}</b> |
      Shift: <b>{{ $report->shift ?? '-' }}</b> |
      Produk: <b>{{ $report->produk ?? '-' }}</b> |
      Bahan: <b>{{ $report->bahan ?? '-' }}</b>
    </div>

    <table>
      <thead>
        <tr>
          <th rowspan="2">Jam</th>
          <th colspan="4">Temp Mould</th>
          <th colspan="4">Temp Barrel</th>
          <th rowspan="2">Speed</th>
          <th rowspan="2">Press</th>
          <th colspan="3">Time</th>
          <th rowspan="2">Produksi</th>
        </tr>
        <tr>
          <th>T1</th><th>T2</th><th>T3</th><th>T4</th>
          <th>T5</th><th>T6</th><th>T7</th><th>T8</th>
          <th>Inject</th><th>Cool</th><th>CT</th>
        </tr>
      </thead>
      <tbody>
        @foreach($jamList as $jam)
          @php $row = $byJam[$jam] ?? null; @endphp
          <tr>
            <td><b>{{ $jam }}</b></td>
            <td>{{ $row->mould_t1 ?? '' }}</td>
            <td>{{ $row->mould_t2 ?? '' }}</td>
            <td>{{ $row->mould_t3 ?? '' }}</td>
            <td>{{ $row->mould_t4 ?? '' }}</td>

            <td>{{ $row->barrel_t5 ?? '' }}</td>
            <td>{{ $row->barrel_t6 ?? '' }}</td>
            <td>{{ $row->barrel_t7 ?? '' }}</td>
            <td>{{ $row->barrel_t8 ?? '' }}</td>

            <td>{{ $row->speed ?? '' }}</td>
            <td>{{ $row->press ?? '' }}</td>

            <td>{{ $row->time_inject ?? '' }}</td>
            <td>{{ $row->time_cool ?? '' }}</td>
            <td>{{ $row->time_ct ?? '' }}</td>

            <td>{{ $row->produksi ?? '' }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <div style="margin-top:12px; font-size:12px;">
      <b>Catatan:</b> {{ $report->catatan ?? '-' }}
    </div>
  </div>
</body>
</html>
