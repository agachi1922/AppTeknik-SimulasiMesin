<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan Perbaikan Harian</title>

<style>
  @page {
    size: A4;
    margin: 20mm;
  }

  body {
    font-family: Arial, Helvetica, sans-serif;
    font-size: 12px;
    color: #000;
  }

  h1 {
    text-align: center;
    font-size: 18px;
    margin-bottom: 4px;
    letter-spacing: 0.5px;
  }

  .subtitle {
    text-align: center;
    font-size: 12px;
    margin-bottom: 20px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 16px;
  }

  th, td {
    border: 1px solid #000;
    padding: 8px;
    vertical-align: top;
  }

  th {
    background: #f2f2f2;
    text-align: left;
    width: 30%;
    font-weight: bold;
  }

  .section-title {
    font-weight: bold;
    margin: 16px 0 6px;
    font-size: 13px;
  }

  .box {
    border: 1px solid #000;
    padding: 10px;
    min-height: 60px;
    white-space: pre-line;
  }

  .footer {
    margin-top: 40px;
    display: flex;
    justify-content: space-between;
  }

  .sign {
    width: 30%;
    text-align: center;
  }

  .sign .line {
    margin-top: 60px;
    border-top: 1px solid #000;
    padding-top: 4px;
  }
</style>
</head>

<body onload="window.print()">

<h1>LAPORAN PERBAIKAN HARIAN</h1>
<div class="subtitle">Divisi Maintenance</div>

<table>
  <tr>
    <th>Tanggal</th>
    <td>{{ $log->tanggal?->format('d-m-Y') }}</td>
  </tr>
  <tr>
    <th>Mesin</th>
    <td>{{ $log->mesin?->kode ?? '-' }}</td>
  </tr>
  <tr>
    <th>PIC</th>
    <td>{{ $log->pic ?? '-' }}</td>
  </tr>
  <tr>
    <th>Sparepart</th>
    <td>{{ $log->sparepart ?? '-' }}</td>
  </tr>
  <tr>
    <th>Breakdown</th>
    <td>{{ $log->is_breakdown ? 'YA' : 'TIDAK' }}</td>
  </tr>
  <tr>
    <th>Downtime</th>
    <td>
      {{ $log->downtime_minutes !== null ? $log->downtime_minutes.' menit' : '-' }}
    </td>
  </tr>
</table>

<div class="section-title">Permasalahan</div>
<div class="box">
  {{ $log->permasalahan ?? '-' }}
</div>

<div class="section-title">Perbaikan</div>
<div class="box">
  {{ $log->perbaikan ?? '-' }}
</div>

<div class="footer">
  <div class="sign">
    Diperiksa Oleh
    <div class="line">Supervisor</div>
  </div>

  <div class="sign">
    Dikerjakan Oleh
    <div class="line">{{ $log->pic ?? 'Teknisi' }}</div>
  </div>

  <div class="sign">
    Disetujui
    <div class="line">Manager</div>
  </div>
</div>

</body>
</html>
