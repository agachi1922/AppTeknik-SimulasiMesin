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
            'pic' => ['nullable','string','max:100'],
            'sparepart' => ['nullable','string'],
            'permasalahan' => ['required','string'],
            'perbaikan' => ['nullable','string'],
        ]);

        $log = TroubleshootingLog::create($data);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'data' => [
                    'id' => $log->id,
                    'tanggal' => optional($log->tanggal)->format('Y-m-d'),
                    'mesin_id' => $log->mesin_id,
                    'pic' => $log->pic,
                    'permasalahan' => $log->permasalahan,
                    'created_at_view' => optional($log->created_at)->timezone('Asia/Jakarta')->format('d/m/y H:i'),
                ],
            ]);
        }

        return redirect()
            ->route('teknisi.troubleshooting.index')
            ->with('status', 'Troubleshooting berhasil ditambahkan.');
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
            'tanggal' => ['required', 'date'],
            'mesin_id' => ['nullable', 'integer'],
            'pic' => ['nullable', 'string', 'max:100'],
            'sparepart' => ['nullable', 'string'],
            'permasalahan' => ['required', 'string'],
            'perbaikan' => ['nullable', 'string'],
        ]);

        $log->update($data);

        // ✅ kalau dipanggil via fetch (modal), balikin JSON
        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Updated',
            ]);
        }

        // ✅ kalau normal form, tetap redirect
        return redirect()
            ->route('teknisi.troubleshooting.index')
            ->with('status', 'Troubleshooting berhasil diperbarui.');
    }

    public function destroy(Request $request, TroubleshootingLog $log)
    {
        $log->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Deleted',
            ]);
        }

        return redirect()
            ->route('teknisi.troubleshooting.index')
            ->with('status', 'Troubleshooting berhasil dihapus.');
    }

  public function print(TroubleshootingLog $log)
  {
    $log->load(['mesin','creator']);
    return view('teknisi.troubleshooting.print', compact('log'));
  }

    public function showJson(TroubleshootingLog $log)
    {
        return response()->json($log->load('mesin'));
    }

}
