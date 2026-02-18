<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use Illuminate\Http\Request;
use App\Models\MachineAlarmLog;

class MachineController extends Controller
{
    // ===================== MASTER MESIN (CRUD) =====================

    public function index(Request $request)
    {
        $q = $request->query('q');

        $machines = Machine::query()
            ->when($q, fn($qq) => $qq->where('kode','like',"%$q%")
                                   ->orWhere('nama','like',"%$q%")
                                   ->orWhere('lokasi','like',"%$q%"))
            ->orderBy('is_active', 'desc')
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.mesin.index', compact('machines', 'q'));
    }

    public function create()
    {
        return view('admin.mesin.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => ['required','string','max:50'],
            'nama' => ['required','string','max:255'],
            'lokasi' => ['nullable','string','max:255'],
            'is_active' => ['nullable'],

            // ✅ optional (kalau kolom sudah ada)
            'esp_device_id' => ['nullable','string','max:255'],
            'nfc_uid'       => ['nullable','string','max:255'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        Machine::create($data);

        return redirect()->route('admin.mesin.index')->with('success','Mesin berhasil ditambahkan.');
    }

    public function edit(Machine $machine)
    {
        return view('admin.mesin.edit', compact('machine'));
    }

    public function update(Request $request, Machine $machine)
    {
        $data = $request->validate([
            'kode' => ['required','string','max:50'.$machine->id],
            'nama' => ['required','string','max:255'],
            'lokasi' => ['nullable','string','max:255'],
            'is_active' => ['nullable'],

            // ✅ optional (kalau kolom sudah ada)
            'esp_device_id' => ['nullable','string','max:255'],
            'nfc_uid'       => ['nullable','string','max:255'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $machine->update($data);

        return redirect()->route('admin.mesin.index')->with('success','Mesin berhasil diupdate.');
    }

    public function destroy(Machine $machine)
    {
        $machine->delete();
        return redirect()->route('admin.mesin.index')->with('success','Mesin berhasil dihapus.');
    }

    // NOTE:
    // Method show() kamu saat ini return JSON (dipakai modal / ajax),
    // jadi aku BIARKAN tetap seperti itu agar tidak mengganggu UI kamu.
    public function show(Machine $machine)
    {
        $machine->load(['productions:id,machine_id,nama_produk,created_at']);

        $produk = $machine->productions
            ->pluck('nama_produk')
            ->filter()
            ->unique()
            ->values();

        return response()->json([
            'id'         => $machine->id,
            'kode'       => $machine->kode,
            'nama'       => $machine->nama,
            'lokasi'     => $machine->lokasi,
            'is_active'  => (bool) $machine->is_active,
            'spesifikasi'=> $machine->spesifikasi,
            'produk'     => $produk,

            // ✅ optional andon fields (kalau kolom ada)
            'esp_device_id' => $machine->esp_device_id ?? null,
            'nfc_uid'       => $machine->nfc_uid ?? null,
            'andon_status'  => $machine->andon_status ?? null,
            'last_alarm_at' => $machine->last_alarm_at
                ? $machine->last_alarm_at->timezone('Asia/Jakarta')->format('d M Y H:i')
                : null,
        ]);
    }

    // ===================== ANDON (pindahan dari FactoryMachineController) =====================

    /**
     * Halaman monitoring Andon (pengganti FactoryMachineController@index).
     * Route saran: admin.andon.machines.index
     * View: kamu bisa pakai factory.machines.index atau buat view baru.
     */
    public function andonIndex(Request $request)
    {
        $tz = 'Asia/Jakarta';
        $today = now($tz)->toDateString();
        $q = trim((string) $request->query('q', ''));

        $machines = Machine::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where('kode', 'like', "%{$q}%")
                    ->orWhere('nama', 'like', "%{$q}%")
                    ->orWhere('lokasi', 'like', "%{$q}%");
            })
            ->orderBy('kode')
            ->get();

        $stats = [
            'open'         => $machines->where('andon_status', 'open')->count(),
            'in_progress'  => $machines->where('andon_status', 'in_progress')->count(),
            'closed_today' => MachineAlarmLog::whereNotNull('closed_at')
                ->whereDate('closed_at', $today)
                ->count(),
        ];

        // Pakai view Andon lama (nanti field di blade menyesuaikan: code->kode, name->nama, location->lokasi)
        return view('factory.machines.index', compact('machines', 'q', 'stats'));
    }

    /**
     * JSON feed untuk auto-refresh (pengganti FactoryMachineController@feed).
     * Route saran: admin.andon.machines.feed
     */
    public function andonFeed(Request $request)
    {
        $tz = 'Asia/Jakarta';
        $today = now($tz)->toDateString();
        $q  = trim((string) $request->query('q', ''));

        $machines = Machine::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where('kode', 'like', "%{$q}%")
                    ->orWhere('nama', 'like', "%{$q}%")
                    ->orWhere('lokasi', 'like', "%{$q}%");
            })
            ->orderBy('kode')
            ->get();

        $data = $machines->map(function ($m) use ($tz) {
            return [
                'id'            => $m->id,
                'code'          => $m->kode,
                'name'          => $m->nama,
                'location'      => $m->lokasi,
                'esp_device_id' => $m->esp_device_id ?? null,
                'nfc_uid'       => $m->nfc_uid ?? null,
                'status'        => $m->andon_status ?? null,
                'last_alarm'    => $m->last_alarm_at
                    ? $m->last_alarm_at->timezone($tz)->format('d M Y H:i')
                    : '-',

                // detail page andon (jangan pakai admin.mesin.show karena itu JSON)
                'show_url'      => route('admin.andon.machines.show', $m),
            ];
        });

        $stats = [
            'open'         => $machines->where('andon_status', 'open')->count(),
            'in_progress'  => $machines->where('andon_status', 'in_progress')->count(),
            'closed_today' => MachineAlarmLog::whereNotNull('closed_at')
                ->whereDate('closed_at', $today)
                ->count(),
        ];

        return response()->json([
            'ok'    => true,
            'stats' => $stats,
            'data'  => $data,
        ]);
    }

    /**
     * Detail Andon + log alarm (pengganti FactoryMachineController@show).
     * Route saran: admin.andon.machines.show
     */
    public function andonShow(Machine $machine)
    {
        $alarms = MachineAlarmLog::where('machine_id', $machine->id)
            ->latest()
            ->limit(30)
            ->get();

        return view('factory.machines.show', compact('machine', 'alarms'));
    }

    /**
     * Close alarm (pengganti FactoryMachineController@close).
     * Route saran: admin.andon.machines.close (POST)
     */
    public function andonClose(Machine $machine, Request $request)
    {
        $alarm = MachineAlarmLog::where('machine_id', $machine->id)
            ->whereIn('status', ['open','in_progress'])
            ->latest()
            ->first();

        // update status mesin jadi closed
        $machine->update([
            'andon_status' => 'closed',
        ]);

        // tutup alarm log terakhir
        if ($alarm) {
            $alarm->update([
                'status'    => 'closed',
                'closed_at' => now(),
            ]);
        }

        return redirect()
            ->route('admin.andon.machines.show', $machine)
            ->with('status', 'Alarm berhasil di-CLOSE ✅');
    }
}
