<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use App\Models\Teknisi\TeknisiInspectionReport;
use App\Models\Teknisi\TeknisiInspectionRow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanHarianController extends Controller
{
    private array $jamList = ['07:00','09:00','11:00','13:00','15:00','17:00','19:00','21:00','23:00','01:00','03:00','05:00'];

    public function index(Request $request)
    {
        $qTanggal = $request->get('tanggal');
        $qMesin   = $request->get('mesin_id');

        $mesins = Machine::orderBy('kode')->get();

        $reports = TeknisiInspectionReport::with('mesin')
            ->when($qTanggal, fn($qq) => $qq->whereDate('tanggal', $qTanggal))
            ->when($qMesin, fn($qq) => $qq->where('mesin_id', $qMesin))
            ->latest('tanggal')
            ->paginate(15)
            ->withQueryString();

        return view('teknisi.laporan-harian.index', compact('reports','mesins','qTanggal','qMesin'));
    }

    public function create(Request $request)
    {
        $jamList = $this->jamList;
        $mesins  = Machine::orderBy('kode')->get();

        if ($request->boolean('modal')) {
            $html = view('teknisi.laporan-harian._create_body', compact('jamList','mesins'))->render();

            return response()->json([
                'mode'     => 'create',
                'title'    => 'Teknisi • Laporan Harian Pemeriksaan Mesin',
                'subtitle' => 'Input pengecekan per jam seperti form kertas.',
                'html'     => $html,
            ]);
        }

        return view('teknisi.laporan-harian.create', compact('jamList','mesins'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => ['required','date'],
            'shift'   => ['nullable','string','max:50'],
            'pic'     => ['nullable','string','max:100'],

            'mesin_id'          => ['nullable','integer'],
            'produk'            => ['nullable','string','max:100'],
            'bahan'             => ['nullable','string','max:100'],
            'inject_blowing_no' => ['nullable','string','max:50'],
            'ct'                => ['nullable','string','max:50'],
            'catatan'           => ['nullable','string'],

            'rows' => ['required','array'],

            'rows.*.jam'         => ['nullable'],
            'rows.*.mould_t1'    => ['nullable'],
            'rows.*.mould_t2'    => ['nullable'],
            'rows.*.mould_t3'    => ['nullable'],
            'rows.*.mould_t4'    => ['nullable'],
            'rows.*.barrel_t5'   => ['nullable'],
            'rows.*.barrel_t6'   => ['nullable'],
            'rows.*.barrel_t7'   => ['nullable'],
            'rows.*.barrel_t8'   => ['nullable'],
            'rows.*.speed'       => ['nullable'],
            'rows.*.press'       => ['nullable'],
            'rows.*.time_inject' => ['nullable'],
            'rows.*.time_cool'   => ['nullable'],
            'rows.*.time_ct'     => ['nullable'],
            'rows.*.produksi'    => ['nullable','string','max:20'],
        ]);

        $report = DB::transaction(function () use ($data) {

            $report = TeknisiInspectionReport::create([
                'tanggal' => $data['tanggal'],
                'shift'   => $data['shift'] ?? null,
                'pic'     => $data['pic'] ?? null,

                'mesin_id'          => $data['mesin_id'] ?? null,
                'produk'            => $data['produk'] ?? null,
                'bahan'             => $data['bahan'] ?? null,
                'inject_blowing_no' => $data['inject_blowing_no'] ?? null,
                'ct'                => $data['ct'] ?? null,
                'catatan'           => $data['catatan'] ?? null,

                'created_by' => auth()->id(),
            ]);

            foreach ($data['rows'] as $r) {
                $hasAny =
                    ($r['mould_t1'] ?? null) !== null || ($r['mould_t2'] ?? null) !== null ||
                    ($r['mould_t3'] ?? null) !== null || ($r['mould_t4'] ?? null) !== null ||
                    ($r['barrel_t5'] ?? null) !== null || ($r['barrel_t6'] ?? null) !== null ||
                    ($r['barrel_t7'] ?? null) !== null || ($r['barrel_t8'] ?? null) !== null ||
                    ($r['speed'] ?? null) || ($r['press'] ?? null) ||
                    ($r['time_inject'] ?? null) || ($r['time_cool'] ?? null) || ($r['time_ct'] ?? null) ||
                    ($r['produksi'] ?? null);

                if (!$hasAny && empty($r['jam'])) continue;

                TeknisiInspectionRow::create([
                    'report_id'   => $report->id,
                    'jam'         => $r['jam'] ?? null,
                    'mould_t1'    => $r['mould_t1'] ?? null,
                    'mould_t2'    => $r['mould_t2'] ?? null,
                    'mould_t3'    => $r['mould_t3'] ?? null,
                    'mould_t4'    => $r['mould_t4'] ?? null,
                    'barrel_t5'   => $r['barrel_t5'] ?? null,
                    'barrel_t6'   => $r['barrel_t6'] ?? null,
                    'barrel_t7'   => $r['barrel_t7'] ?? null,
                    'barrel_t8'   => $r['barrel_t8'] ?? null,
                    'speed'       => $r['speed'] ?? null,
                    'press'       => $r['press'] ?? null,
                    'time_inject' => $r['time_inject'] ?? null,
                    'time_cool'   => $r['time_cool'] ?? null,
                    'time_ct'     => $r['time_ct'] ?? null,
                    'produksi'    => $r['produksi'] ?? null,
                ]);
            }

            return $report;
        });

        // ✅ modal/ajax -> JSON biar fetch aman
        if ($request->boolean('modal') || $request->expectsJson()) {
            return response()->json([
                'ok'       => true,
                'message'  => 'Laporan harian berhasil disimpan.',
                'id'       => $report->id,
                'show_url' => route('teknisi.laporan-harian.show', $report),
                'edit_url' => route('teknisi.laporan-harian.edit', $report),
            ]);
        }

        return redirect()
            ->route('teknisi.laporan-harian.index')
            ->with('status', 'Laporan harian berhasil disimpan.');
    }

    public function show(Request $request, TeknisiInspectionReport $report)
    {
        $report->load(['mesin', 'rows']);
        $jamList = $this->jamList;

        $byJam = $report->rows->keyBy(function ($r) {
            if ($r->jam instanceof \Illuminate\Support\Carbon) {
                return $r->jam->format('H:i');
            }
            return substr((string) $r->jam, 0, 5);
        });

        if ($request->boolean('modal')) {
            $html = view('teknisi.laporan-harian._show_body', compact('report', 'jamList', 'byJam'))->render();

            $subtitle = trim(
                ($report->tanggal?->format('d-m-Y') ?? '-') .
                ' • Mesin: ' . ($report->mesin?->kode ?? '-') .
                ' • Shift: ' . ($report->shift ?? '-')
            );

            return response()->json([
                'subtitle'  => $subtitle,
                'edit_url'  => route('teknisi.laporan-harian.edit', $report),
                'print_url' => route('teknisi.laporan-harian.print', $report),
                'html'      => $html,
            ]);
        }

        return view('teknisi.laporan-harian.show', compact('report', 'jamList', 'byJam'));
    }

    public function print(TeknisiInspectionReport $report)
    {
        $report->load(['mesin','creator','rows']);
        $jamList = $this->jamList;

        $byJam = $report->rows->keyBy(function ($r) {
            if ($r->jam instanceof \Illuminate\Support\Carbon) {
                return $r->jam->format('H:i');
            }
            return substr((string)$r->jam, 0, 5);
        });

        return view('teknisi.laporan-harian.print', compact('report','jamList','byJam'));
    }

    public function edit(Request $request, TeknisiInspectionReport $report)
    {
        $report->load('rows');

        $jamList = $this->jamList;
        $mesins  = Machine::orderBy('kode')->get();

        $byJam = $report->rows->keyBy(function ($r) {
            if ($r->jam instanceof \Illuminate\Support\Carbon) {
                return $r->jam->format('H:i');
            }
            return substr((string)$r->jam, 0, 5);
        });

        if ($request->boolean('modal')) {
            $html = view('teknisi.laporan-harian._edit_body', compact('report','jamList','mesins','byJam'))->render();

            return response()->json([
                'mode'     => 'edit',
                'title'    => 'Teknisi • Edit Laporan Harian',
                'subtitle' => 'Perbarui data pemeriksaan per jam.',
                'html'     => $html,
            ]);
        }

        return view('teknisi.laporan-harian.edit', compact('report','jamList','mesins','byJam'));
    }

    public function destroy(Request $request, TeknisiInspectionReport $report)
    {
        DB::transaction(function () use ($report) {
            $report->rows()->delete();
            $report->delete();
        });

        if ($request->boolean('modal') || $request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Laporan berhasil dihapus.'
            ]);
        }

        return redirect()
            ->route('teknisi.laporan-harian.index')
            ->with('status', 'Laporan harian berhasil dihapus.');
    }

    public function update(Request $request, TeknisiInspectionReport $report)
    {
        $data = $request->validate([
            'tanggal' => ['required','date'],
            'shift'   => ['nullable','string','max:50'],
            'pic'     => ['nullable','string','max:100'],

            'mesin_id'          => ['nullable','integer'],
            'produk'            => ['nullable','string','max:100'],
            'bahan'             => ['nullable','string','max:100'],
            'inject_blowing_no' => ['nullable','string','max:50'],
            'ct'                => ['nullable','string','max:50'],
            'catatan'           => ['nullable','string'],

            'rows' => ['required','array'],
            'rows.*.jam'         => ['nullable'],
            'rows.*.mould_t1'    => ['nullable'],
            'rows.*.mould_t2'    => ['nullable'],
            'rows.*.mould_t3'    => ['nullable'],
            'rows.*.mould_t4'    => ['nullable'],
            'rows.*.barrel_t5'   => ['nullable'],
            'rows.*.barrel_t6'   => ['nullable'],
            'rows.*.barrel_t7'   => ['nullable'],
            'rows.*.barrel_t8'   => ['nullable'],
            'rows.*.speed'       => ['nullable'],
            'rows.*.press'       => ['nullable'],
            'rows.*.time_inject' => ['nullable'],
            'rows.*.time_cool'   => ['nullable'],
            'rows.*.time_ct'     => ['nullable'],
            'rows.*.produksi'    => ['nullable','string','max:20'],
        ]);

        DB::transaction(function () use ($data, $report) {

            $report->update([
                'tanggal' => $data['tanggal'],
                'shift'   => $data['shift'] ?? null,
                'pic'     => $data['pic'] ?? null,

                'mesin_id'          => $data['mesin_id'] ?? null,
                'produk'            => $data['produk'] ?? null,
                'bahan'             => $data['bahan'] ?? null,
                'inject_blowing_no' => $data['inject_blowing_no'] ?? null,
                'ct'                => $data['ct'] ?? null,
                'catatan'           => $data['catatan'] ?? null,
            ]);

            $report->rows()->delete();

            foreach ($data['rows'] as $r) {
                $hasAny =
                    ($r['mould_t1'] ?? null) !== null || ($r['mould_t2'] ?? null) !== null ||
                    ($r['mould_t3'] ?? null) !== null || ($r['mould_t4'] ?? null) !== null ||
                    ($r['barrel_t5'] ?? null) !== null || ($r['barrel_t6'] ?? null) !== null ||
                    ($r['barrel_t7'] ?? null) !== null || ($r['barrel_t8'] ?? null) !== null ||
                    ($r['speed'] ?? null) || ($r['press'] ?? null) ||
                    ($r['time_inject'] ?? null) || ($r['time_cool'] ?? null) || ($r['time_ct'] ?? null) ||
                    ($r['produksi'] ?? null);

                if (!$hasAny && empty($r['jam'])) continue;

                $report->rows()->create([
                    'jam'         => $r['jam'] ?? null,
                    'mould_t1'    => $r['mould_t1'] ?? null,
                    'mould_t2'    => $r['mould_t2'] ?? null,
                    'mould_t3'    => $r['mould_t3'] ?? null,
                    'mould_t4'    => $r['mould_t4'] ?? null,
                    'barrel_t5'   => $r['barrel_t5'] ?? null,
                    'barrel_t6'   => $r['barrel_t6'] ?? null,
                    'barrel_t7'   => $r['barrel_t7'] ?? null,
                    'barrel_t8'   => $r['barrel_t8'] ?? null,
                    'speed'       => $r['speed'] ?? null,
                    'press'       => $r['press'] ?? null,
                    'time_inject' => $r['time_inject'] ?? null,
                    'time_cool'   => $r['time_cool'] ?? null,
                    'time_ct'     => $r['time_ct'] ?? null,
                    'produksi'    => $r['produksi'] ?? null,
                ]);
            }
        });

        // ✅ modal/ajax -> JSON
        if ($request->boolean('modal') || $request->expectsJson()) {
            return response()->json([
                'ok'      => true,
                'message' => 'Laporan berhasil diperbarui.',
            ]);
        }

        return redirect()
            ->route('teknisi.laporan-harian.show', $report)
            ->with('status', 'Laporan berhasil diperbarui.');
    }
}
