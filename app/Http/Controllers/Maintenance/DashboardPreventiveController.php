<?php

namespace App\Http\Controllers\Maintenance;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use App\Models\Maintenance\MaintenanceRepairLog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardPreventiveController extends Controller
{
  public function index(Request $request)
  {
    // filter
    $from = $request->get('from', now()->startOfMonth()->toDateString());
    $to   = $request->get('to', now()->toDateString());
    $mesinId = $request->get('mesin_id');

    $mesins = Machine::orderBy('kode')->get();

    // ambil semua log di range
    $base = MaintenanceRepairLog::with('mesin')
      ->whereDate('tanggal', '>=', $from)
      ->whereDate('tanggal', '<=', $to)
      ->when($mesinId, fn($q) => $q->where('mesin_id', $mesinId));

    $allLogs = (clone $base)->get();

    // breakdown logs
    $breakdowns = $allLogs->where('is_breakdown', true);

    // ===== OVERALL METRICS =====
    $totalBreakdown = $breakdowns->count();
    $totalDowntimeMinutes = (int) $breakdowns->sum(fn($l) => (int)($l->downtime_minutes ?? 0));

    $mttrOverall = $totalBreakdown > 0
      ? round($totalDowntimeMinutes / $totalBreakdown, 1)
      : null;

    // MTBF overall: rata2 jarak antar breakdown (jam) dari semua mesin digabung (optional)
    $mtbfOverall = $this->calcMtbfHours($breakdowns);

    // ===== PER MACHINE TABLE =====
    $perMachine = $breakdowns
      ->groupBy('mesin_id')
      ->map(function ($logs, $mid) {
        $count = $logs->count();
        $downtime = (int) $logs->sum(fn($l) => (int)($l->downtime_minutes ?? 0));
        $mttr = $count ? round($downtime / $count, 1) : null;

        $mtbf = $this->calcMtbfHours($logs);

        // Top sparepart (simple: split by comma / slash)
        $spareParts = $logs->pluck('sparepart')
          ->filter()
          ->flatMap(function ($txt) {
            $txt = strtolower($txt);
            $txt = str_replace([';', "\n"], ',', $txt);
            return collect(explode(',', $txt))
              ->map(fn($s) => trim($s))
              ->filter();
          });

        $topSpare = $spareParts->countBy()->sortDesc()->take(3);

        return [
          'mesin_id' => $mid,
          'kode' => optional($logs->first()->mesin)->kode ?? '-',
          'nama' => optional($logs->first()->mesin)->nama ?? '',
          'breakdown_count' => $count,
          'downtime_minutes' => $downtime,
          'mttr_minutes' => $mttr,
          'mtbf_hours' => $mtbf,
          'top_spare' => $topSpare, // collection key=>count
        ];
      })
      ->values()
      ->sortByDesc('downtime_minutes')
      ->values();

    // Top 5 ranking
    $topDowntime = $perMachine->take(5);
    $topBreakdown = $perMachine->sortByDesc('breakdown_count')->take(5)->values();

    return view('maintenance.dashboard.index', compact(
      'mesins','from','to','mesinId',
      'totalBreakdown','totalDowntimeMinutes','mttrOverall','mtbfOverall',
      'perMachine','topDowntime','topBreakdown'
    ));
  }

  private function calcMtbfHours($logs)
  {
    // MTBF = rata-rata selisih waktu antar breakdown
    // pakai downtime_start kalau ada, fallback ke tanggal + created_at time
    $times = collect($logs)->map(function ($l) {
      if (!empty($l->downtime_start)) return Carbon::parse($l->downtime_start);
      // fallback: pakai tanggal + jam created_at
      return Carbon::parse($l->tanggal . ' ' . optional($l->created_at)->format('H:i:s'));
    })->sort()->values();

    if ($times->count() < 2) return null;

    $diffHours = [];
    for ($i=1; $i<$times->count(); $i++) {
      $diffHours[] = $times[$i-1]->diffInMinutes($times[$i]) / 60;
    }

    return round(collect($diffHours)->avg(), 2);
  }
}
