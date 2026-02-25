<?php

namespace App\Http\Controllers\Maintenance;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use App\Models\Maintenance\MaintenanceRepairLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PerbaikanHarianController extends Controller
{
  public function index(Request $request)
  {
    $q = $request->get('q');
    $qTanggal = $request->get('tanggal');
    $qMesin = $request->get('mesin_id');
    $qBreakdown = $request->get('breakdown'); // 1/0/null

    $mesins = Machine::orderBy('kode')->get();

    $logs = MaintenanceRepairLog::with('mesin')
      ->when($q, function ($qq) use ($q) {
        $qq->where(function ($w) use ($q) {
          $w->where('permasalahan', 'like', "%{$q}%")
            ->orWhere('perbaikan', 'like', "%{$q}%")
            ->orWhere('pic', 'like', "%{$q}%")
            ->orWhere('sparepart', 'like', "%{$q}%")
            ->orWhere('catatan', 'like', "%{$q}%");
        });
      })
      ->when($qTanggal, fn($qq) => $qq->whereDate('tanggal', $qTanggal))
      ->when($qMesin, fn($qq) => $qq->where('mesin_id', $qMesin))
      ->when($qBreakdown !== null && $qBreakdown !== '', fn($qq) => $qq->where('is_breakdown', (bool)$qBreakdown))
      ->latest('tanggal')
      ->latest('id')
      ->paginate(15)
      ->withQueryString();

    return view('maintenance.perbaikan-harian.index', compact('logs','mesins','q','qTanggal','qMesin','qBreakdown'));
  }

  public function create()
  {
    $mesins = Machine::orderBy('kode')->get();
    return view('maintenance.perbaikan-harian.create', compact('mesins'));
  }

  public function store(Request $request)
  {
    $data = $request->validate([
      'tanggal' => ['required','date'],
      'mesin_id' => ['nullable','integer'],
      'permasalahan' => ['required','string','min:5'],
      'perbaikan' => ['nullable','string'],
      'pic' => ['nullable','string','max:100'],
      'sparepart' => ['nullable','string'],
      'is_breakdown' => ['nullable'],
      'downtime_start' => ['nullable','date'],
      'downtime_end' => ['nullable','date'],
      'catatan' => ['nullable','string'],
    ]);

    $data['is_breakdown'] = (bool) $request->input('is_breakdown');

    // downtime
    $data['downtime_minutes'] = null;
    if (!empty($data['downtime_start']) && !empty($data['downtime_end'])) {
      $start = Carbon::parse($data['downtime_start']);
      $end   = Carbon::parse($data['downtime_end']);
      $data['downtime_minutes'] = $end->greaterThan($start) ? $start->diffInMinutes($end) : null;
    }

    $log = MaintenanceRepairLog::create([
      ...$data,
      'created_by' => auth()->id(),
    ]);

    $log->load('mesin');

    // ✅ kalau dipanggil dari fetch/modal: balikin JSON untuk update UI tanpa reload
    if ($request->expectsJson()) {
      return response()->json([
        'ok' => true,
        'data' => [
          'id' => $log->id,
          'tanggal' => optional($log->tanggal)->toDateString(),
          'mesin_id' => $log->mesin_id,
          'mesin_label' => $log->mesin ? ($log->mesin->kode . ($log->mesin->nama ? ' — '.$log->mesin->nama : '')) : '-',
          'pic' => $log->pic,
          'permasalahan' => $log->permasalahan,
          'is_breakdown' => (bool) $log->is_breakdown,
          'downtime_minutes' => $log->downtime_minutes,
          'waktu_view' => optional($log->updated_at ?? $log->created_at)->timezone('Asia/Jakarta')->format('d/m/y H:i'),
        ],
      ]);
    }

    // fallback normal form
    return redirect()->route('maintenance.perbaikan-harian.show', $log)
      ->with('status', 'Laporan perbaikan harian berhasil disimpan.');
  }


  public function show(MaintenanceRepairLog $log)
  {
    $log->load(['mesin','creator']);
    return view('maintenance.perbaikan-harian.show', compact('log'));
  }

    public function showJson(MaintenanceRepairLog $log)
    {
      $log->load('mesin');

      return response()->json([
        'id' => $log->id,
        'tanggal' => optional($log->tanggal)->toDateString(),
        'mesin' => $log->mesin ? [
          'id' => $log->mesin->id,
          'kode' => $log->mesin->kode,
          'nama' => $log->mesin->nama,
        ] : null,
        'mesin_id' => $log->mesin_id,
        'pic' => $log->pic,
        'sparepart' => $log->sparepart,
        'permasalahan' => $log->permasalahan,
        'perbaikan' => $log->perbaikan,
        'is_breakdown' => (bool) $log->is_breakdown,
        'downtime_start' => $log->downtime_start ? $log->downtime_start->format('Y-m-d\TH:i') : null,
        'downtime_end' => $log->downtime_end ? $log->downtime_end->format('Y-m-d\TH:i') : null,
        'downtime_minutes' => $log->downtime_minutes,
        'catatan' => $log->catatan,
      ]);
    }

  public function edit(MaintenanceRepairLog $log)
  {
    $mesins = Machine::orderBy('kode')->get();
    return view('maintenance.perbaikan-harian.edit', compact('log','mesins'));
  }

  public function update(Request $request, MaintenanceRepairLog $log)
  {
    $data = $request->validate([
      'tanggal' => ['required','date'],
      'mesin_id' => ['nullable','integer'],
      'permasalahan' => ['required','string','min:5'],
      'perbaikan' => ['nullable','string'],
      'pic' => ['nullable','string','max:100'],
      'sparepart' => ['nullable','string'],
      'is_breakdown' => ['nullable'],
      'downtime_start' => ['nullable','date'],
      'downtime_end' => ['nullable','date'],
      'catatan' => ['nullable','string'],
    ]);

    $data['is_breakdown'] = (bool) $request->input('is_breakdown');

    $data['downtime_minutes'] = null;
    if (!empty($data['downtime_start']) && !empty($data['downtime_end'])) {
      $start = Carbon::parse($data['downtime_start']);
      $end   = Carbon::parse($data['downtime_end']);
      $data['downtime_minutes'] = $end->greaterThan($start) ? $start->diffInMinutes($end) : null;
    }

    $log->update($data);
    $log->load('mesin');

    if ($request->expectsJson()) {
      return response()->json([
        'ok' => true,
        'message' => 'Perbaikan harian berhasil diperbarui.',
        'waktu_view' => optional($log->updated_at ?? $log->created_at)->timezone('Asia/Jakarta')->format('d/m/y H:i'),
        'mesin_label' => $log->mesin ? ($log->mesin->kode . ($log->mesin->nama ? ' — '.$log->mesin->nama : '')) : '-',
      ]);
    }

    return redirect()->route('maintenance.perbaikan-harian.show', $log)
      ->with('status', 'Laporan perbaikan harian berhasil diperbarui.');
  }

  public function destroy(Request $request, MaintenanceRepairLog $log)
  {
    $id = $log->id;
    $log->delete();

    if ($request->expectsJson()) {
      return response()->json([
        'ok' => true,
        'id' => $id,
        'message' => 'Data perbaikan harian berhasil dihapus.',
      ]);
    }

    return redirect()->route('maintenance.perbaikan-harian.index')
      ->with('status', 'Data perbaikan harian berhasil dihapus.');
  }

  public function print(MaintenanceRepairLog $log)
  {
    $log->load(['mesin','creator']);
    return view('maintenance.perbaikan-harian.print', compact('log'));
  }
}
