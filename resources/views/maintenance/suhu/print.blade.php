<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Laporan Suhu Mesin</title>
<style>
  body { font-family: Arial, sans-serif; font-size: 11px; }
  h2 { margin-bottom: 4px }
  table { width:100%; border-collapse: collapse; }
  th, td { border:1px solid #000; padding:4px; text-align:center }
  th { background:#eee }
  .left { text-align:left }
</style>
</head>
<body onload="window.print()">

<h2>LAPORAN SUHU MESIN</h2>
<p>Bulan: {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}</p>

<table>
  <thead>
    <tr>
      <th class="left">Mesin</th>
      <th class="left">Motor</th>
      @foreach($dates as $dt)
        <th>{{ \Carbon\Carbon::parse($dt)->day }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    @foreach($matrix as $mesinKode => $cfg)
      @foreach($cfg['motors'] as $i => $motor)
        <tr>
          @if($i==0)
            <td rowspan="{{ count($cfg['motors']) }}" class="left">
              <b>{{ $mesinKode }}</b><br>
              {{ $cfg['machine']->nama ?? '' }}
            </td>
          @endif
          <td class="left">{{ $motor }}</td>

          @foreach($dates as $dt)
            <td>{{ $values[$mesinKode][$motor][$dt] ?? '-' }}</td>
          @endforeach
        </tr>
      @endforeach
    @endforeach
  </tbody>
</table>

</body>
</html>
