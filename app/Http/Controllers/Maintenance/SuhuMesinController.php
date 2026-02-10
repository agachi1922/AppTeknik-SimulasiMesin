<?php

namespace App\Http\Controllers\Maintenance;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use App\Models\Maintenance\MaintenanceTemperatureLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuhuMesinController extends Controller
{
  public function index(Request $request)
  {
    $bulan = (int)($request->get('bulan') ?: now()->month);
    $tahun = (int)($request->get('tahun') ?: now()->year);

    $start = Carbon::create($tahun, $bulan, 1)->startOfDay();
    $end   = (clone $start)->endOfMonth()->endOfDay();

    // ambil mesin dari master
    $mesins = Machine::orderBy('kode')->get();

    // daftar tanggal dalam bulan tsb
    $dates = [];
    for ($d = 1; $d <= $start->daysInMonth; $d++) {
      $dates[] = Carbon::create($tahun, $bulan, $d)->toDateString();
    }

    // mapping motor per mesin (dibentuk dari helper function)
    $matrix = [];
    foreach ($mesins as $m) {
      $matrix[$m->kode] = [
        'machine' => $m,
        'motors'  => $this->motorTemplateForMachine($m),
      ];
    }

    // ambil data log dalam bulan tsb
    $logs = MaintenanceTemperatureLog::whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
      ->get();

    // index log: [mesin_kode][motor][tanggal] = suhu
    $values = [];
    foreach ($logs as $l) {
      $values[$l->mesin_kode][$l->motor][$l->tanggal->toDateString()] = $l->suhu;
    }

    return view('maintenance.suhu.index', compact(
      'bulan','tahun','dates','mesins','matrix','values'
    ));
  }

  public function store(Request $request)
  {
    $bulan = (int)$request->input('bulan');
    $tahun = (int)$request->input('tahun');

    $data = $request->validate([
      'bulan' => ['required','integer','min:1','max:12'],
      'tahun' => ['required','integer','min:2020','max:2100'],
      'pic'   => ['nullable','string','max:100'],
      'temps' => ['nullable','array'],
    ]);

    $pic = $data['pic'] ?? auth()->user()->name;

    // temps[mesin_kode][motor][YYYY-MM-DD] = suhu
    $temps = $data['temps'] ?? [];

    $mesinMap = Machine::select('id','kode')->get()->keyBy('kode');

    DB::transaction(function () use ($temps, $pic, $mesinMap) {

      foreach ($temps as $mesinKode => $motors) {
        foreach ($motors as $motorName => $byDate) {
          foreach ($byDate as $tanggal => $suhu) {

            // skip kalau kosong
            if ($suhu === null || $suhu === '') continue;

            // normalisasi suhu (boleh pakai koma)
            $suhuVal = str_replace(',', '.', (string)$suhu);

            MaintenanceTemperatureLog::updateOrCreate(
              [
                'tanggal' => $tanggal,
                'mesin_kode' => $mesinKode,
                'motor' => $motorName,
              ],
              [
                'machine_id' => $mesinMap[$mesinKode]->id ?? null,
                'suhu' => (float)$suhuVal,
                'pic'  => $pic,
              ]
            );
          }
        }
      }
    });

    return redirect()
      ->route('maintenance.suhu.index', ['bulan'=>$bulan,'tahun'=>$tahun])
      ->with('status', 'Laporan suhu bulanan berhasil disimpan.');
  }

  private function motorTemplateForMachine(Machine $m): array
  {
    $haystack = strtoupper(trim(($m->kode ?? '') . ' ' . ($m->nama ?? '') . ' ' . ($m->lokasi ?? '')));

    // INJ / Inject
    if (str_contains($haystack, 'INJ') || str_contains($haystack, 'INJECT')) {
      return ['M.Screw 1','M.Screw 2','M.Screw 3','Cooler','M.Pump'];
    }

    // BLOW / Blowing / kode Bxx / lokasi line B
    if (str_contains($haystack, 'BLOW') || preg_match('/\bB\d+\b/', $haystack)) {
      return ['M.Screw','Cooler','M.Pump'];
    }

    // default
    return ['Motor','Cooler','Pump'];
  }
}
