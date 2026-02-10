<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Print Suhu Mesin</title>
  <style>
    body{font-family:Arial;font-size:12px}
    table{width:100%;border-collapse:collapse}
    td,th{border:1px solid #000;padding:6px;vertical-align:top}
    h2{margin:0 0 12px 0}
  </style>
</head>
<body onload="window.print()">
  <h2>LAPORAN SUHU MESIN</h2>

  <table>
    <tr><th width="180">Tanggal</th><td>{{ $log->tanggal?->format('d-m-Y') }}</td></tr>
    <tr><th>Jam</th><td>{{ substr($log->jam,0,5) }}</td></tr>
    <tr><th>Mesin</th><td>{{ $log->mesin?->kode ?? '-' }}</td></tr>
    <tr><th>Titik</th><td>{{ $log->titik }}</td></tr>
    <tr><th>Suhu</th><td>{{ $log->suhu }} °C</td></tr>
    <tr><th>PIC</th><td>{{ $log->pic ?? '-' }}</td></tr>
    <tr><th>Keterangan</th><td>{{ $log->keterangan ?? '-' }}</td></tr>
  </table>
</body>
</html>
