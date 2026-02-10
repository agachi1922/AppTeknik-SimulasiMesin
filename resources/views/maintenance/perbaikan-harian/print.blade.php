<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Print Perbaikan Harian</title>
<style>
body{font-family:Arial;font-size:12px}
table{width:100%;border-collapse:collapse}
td,th{border:1px solid #000;padding:6px}
</style>
</head>
<body onload="window.print()">

<h2>LAPORAN PERBAIKAN HARIAN MAINTENANCE</h2>

<table>
<tr><th>Tanggal</th><td>{{ $log->tanggal->format('d-m-Y') }}</td></tr>
<tr><th>Mesin</th><td>{{ $log->mesin?->kode }}</td></tr>
<tr><th>PIC</th><td>{{ $log->pic }}</td></tr>
<tr><th>Sparepart</th><td>{{ $log->sparepart }}</td></tr>
<tr><th>Permasalahan</th><td>{{ $log->permasalahan }}</td></tr>
<tr><th>Perbaikan</th><td>{{ $log->perbaikan }}</td></tr>
<tr><th>Breakdown</th><td>{{ $log->is_breakdown ? 'YA' : 'TIDAK' }}</td></tr>
<tr><th>Downtime (menit)</th><td>{{ $log->downtime_minutes }}</td></tr>
</table>

</body>
</html>
