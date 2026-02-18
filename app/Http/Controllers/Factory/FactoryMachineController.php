<?php

namespace App\Http\Controllers\Factory;

use App\Http\Controllers\Controller;
use App\Models\FactoryMachine;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\FactoryAlarm;


class FactoryMachineController extends Controller
{
    public function index(Request $request)
{
    $tz = 'Asia/Jakarta';
    $today = now($tz)->toDateString();
    $q = trim((string) $request->query('q', ''));

    $machines = FactoryMachine::query()
        ->when($q !== '', function ($query) use ($q) {
            $query->where('code', 'like', "%{$q}%")
                ->orWhere('name', 'like', "%{$q}%")
                ->orWhere('location', 'like', "%{$q}%");
        })
        ->orderBy('code')
        ->get();

    $stats = [
        'open'         => $machines->where('status', 'open')->count(),
        'in_progress'  => $machines->where('status', 'in_progress')->count(),
        'closed_today' => FactoryAlarm::whereNotNull('closed_at')
            ->whereDate('closed_at', $today)
            ->count(),
    ];

    return view('factory.machines.index', compact('machines', 'q', 'stats'));
}

    public function show(FactoryMachine $machine)
    {
        $alarms = $machine->alarms()
            ->latest()
            ->limit(30)
            ->get();

        return view('factory.machines.show', compact('machine', 'alarms'));
    }

    // ✅ JSON feed untuk auto-refresh
    public function feed(Request $request)
{
    $tz = 'Asia/Jakarta';
    $today = now($tz)->toDateString();
    $q  = trim((string) $request->query('q', ''));

    $machines = FactoryMachine::query()
        ->when($q !== '', function ($query) use ($q) {
            $query->where('code', 'like', "%{$q}%")
                ->orWhere('name', 'like', "%{$q}%")
                ->orWhere('location', 'like', "%{$q}%");
        })
        ->orderBy('code')
        ->get();

    $data = $machines->map(function ($m) use ($tz) {
        return [
            'id'            => $m->id,
            'code'          => $m->code,
            'name'          => $m->name,
            'location'      => $m->location,
            'esp_device_id' => $m->esp_device_id,
            'nfc_uid'       => $m->nfc_uid,
            'status'        => $m->status,
            'last_alarm'    => $m->last_alarm_at
                ? \Carbon\Carbon::parse($m->last_alarm_at)->timezone($tz)->format('d M Y H:i')
                : '-',
            'show_url'      => route('admin.factory.machines.show', $m),
        ];
    });

    $stats = [
        'open'         => $machines->where('status', 'open')->count(),
        'in_progress'  => $machines->where('status', 'in_progress')->count(),
        'closed_today' => FactoryAlarm::whereNotNull('closed_at')
            ->whereDate('closed_at', $today)
            ->count(),
    ];

    return response()->json([
        'ok'    => true,
        'stats' => $stats,
        'data'  => $data,
    ]);
}


    public function close(FactoryMachine $machine, Request $request)
{
    // ambil alarm terakhir yang masih aktif (open / in_progress)
    $alarm = $machine->alarms()
        ->whereIn('status', ['open','in_progress'])
        ->latest()
        ->first();

    // update mesin jadi closed
    $machine->update([
        'status' => 'closed',
    ]);

    // kalau ada alarm aktif, tutup alarmnya
    if ($alarm) {
        $alarm->update([
            'status' => 'closed',
            'closed_at' => now(),
        ]);
    }

    return redirect()
        ->route('admin.factory.machines.show', $machine)
        ->with('status', 'Alarm berhasil di-CLOSE ✅');
}

}
