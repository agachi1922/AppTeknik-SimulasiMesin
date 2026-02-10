<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\Teknisi\TroubleshootingLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TroubleshootingController extends Controller
{
  public function index(Request $request)
  {
    $q = $request->get('q');
    $qTanggal = $request->get('tanggal');
    $qMesin = $request->get('mesin_id');

    $mesins = \App\Models\Machine::orderBy('kode')->get();

    $logs = TroubleshootingLog::with('mesin')
      ->when($q, function ($qq) use ($q) {
        $qq->where(function ($w) use ($q) {
          $w->where('permasalahan', 'like', "%{$q}%")
            ->orWhere('perbaikan', 'like', "%{$q}%")
            ->orWhere('pic', 'like', "%{$q}%")
            ->orWhere('sparepart', 'like', "%{$q}%");
        });
      })
      ->when($qTanggal, fn($qq) => $qq->whereDate('tanggal', $qTanggal))
      ->when($qMesin, fn($qq) => $qq->where('mesin_id', $qMesin))
      ->latest('tanggal')
      ->latest('id')
      ->paginate(15)
      ->withQueryString();

    return view('teknisi.troubleshooting.index', compact('logs','mesins','q','qTanggal','qMesin'));
  }

  public function create()
  {
    $mesins = \App\Models\Machine::orderBy('kode')->get();
    return view('teknisi.troubleshooting.create', compact('mesins'));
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
    ]);

    $log = TroubleshootingLog::create([
      ...$data,
      'created_by' => auth()->id(),
    ]);

    return redirect()->route('teknisi.troubleshooting.show', $log)
      ->with('status', 'Laporan troubleshooting berhasil disimpan.');
  }

  public function show(TroubleshootingLog $log)
  {
    $log->load(['mesin','creator']);
    return view('teknisi.troubleshooting.show', compact('log'));
  }

  public function edit(TroubleshootingLog $log)
  {
    $mesins = \App\Models\Machine::orderBy('kode')->get();
    return view('teknisi.troubleshooting.edit', compact('log','mesins'));
  }

  public function update(Request $request, TroubleshootingLog $log)
  {
    $data = $request->validate([
      'tanggal' => ['required','date'],
      'mesin_id' => ['nullable','integer'],
      'permasalahan' => ['required','string','min:5'],
      'perbaikan' => ['nullable','string'],
      'pic' => ['nullable','string','max:100'],
      'sparepart' => ['nullable','string'],
    ]);

    $log->update($data);

    return redirect()->route('teknisi.troubleshooting.show', $log)
      ->with('status', 'Laporan troubleshooting berhasil diperbarui.');
  }

  public function print(TroubleshootingLog $log)
  {
    $log->load(['mesin','creator']);
    return view('teknisi.troubleshooting.print', compact('log'));
  }
}
