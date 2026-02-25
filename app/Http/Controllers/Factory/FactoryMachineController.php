<?php

namespace App\Http\Controllers\Factory;

use App\Http\Controllers\Controller;
use App\Models\FactoryMachine;
use App\Models\FactoryAlarm;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class FactoryMachineController extends Controller
{
    public function index(Request $request)
    {
        $tz = 'Asia/Jakarta';
        $today = now($tz)->toDateString();
        $q = trim((string) $request->query('q', ''));

        // ✅ LIST (paginate 6) + prioritas OPEN di atas
        $machines = FactoryMachine::query()
        ->with('latestAlarm')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($qq) use ($q) {
                    $qq->where('code', 'like', "%{$q}%")
                       ->orWhere('name', 'like', "%{$q}%")
                       ->orWhere('location', 'like', "%{$q}%");
                });
            })
            ->orderByRaw("
                CASE status
                  WHEN 'open' THEN 0
                  WHEN 'in_progress' THEN 1
                  WHEN 'idle' THEN 2
                  WHEN 'closed' THEN 3
                  ELSE 9
                END
            ")
            ->orderByDesc('last_alarm_at')
            ->orderBy('code')
            ->paginate(6)
            ->withQueryString();

        // ✅ STATS TOTAL (tidak ikut pagination)
        $totalMesin  = FactoryMachine::count();
        $mesinAktif  = FactoryMachine::whereIn('status', ['open', 'in_progress'])->count();

        $issueOpen   = FactoryMachine::where('status', 'open')->count();
        $issueProg   = FactoryMachine::where('status', 'in_progress')->count();
        $issueClosed = FactoryAlarm::whereNotNull('closed_at')->count(); // all time

        $closedToday = FactoryAlarm::whereNotNull('closed_at')
            ->whereDate('closed_at', $today)
            ->count();

        // ✅ PENTING: key stats harus sama dengan Blade kamu (issue_open, issue_in_progress, issue_closed)
        $stats = [
            'total_mesin'       => $totalMesin,
            'mesin_aktif'       => $mesinAktif,
            'issue_open'        => $issueOpen,
            'issue_in_progress' => $issueProg,
            'issue_closed'      => $issueClosed,
            'closed_today'      => $closedToday,
        ];

        return view('factory.machines.index', compact(
            'machines',
            'q',
            'stats',
            'totalMesin',
            'mesinAktif',
            'issueOpen',
            'issueProg',
            'issueClosed'
        ));
    }

    public function show(FactoryMachine $machine)
    {
        $alarms = $machine->alarms()
            ->latest()
            ->limit(6)
            ->get();

        return view('factory.machines.show', compact('machine', 'alarms'));
    }

    // ✅ JSON feed untuk auto-refresh (ikut page & q)
    public function feed(Request $request)
    {
        $tz = 'Asia/Jakarta';
        $today = now($tz)->toDateString();
        $q = trim((string) $request->query('q', ''));

        // online kalau ping < 20 detik terakhir
        $onlineLimit = now()->subSeconds(20);

        // ✅ STATS TOTAL
        $totalMesin  = FactoryMachine::count();
        $mesinAktif  = FactoryMachine::whereIn('status', ['open', 'in_progress'])->count();

        $issueOpen   = FactoryMachine::where('status', 'open')->count();
        $issueProg   = FactoryMachine::where('status', 'in_progress')->count();
        $issueClosed = FactoryAlarm::whereNotNull('closed_at')->count();

        $closedToday = FactoryAlarm::whereNotNull('closed_at')
            ->whereDate('closed_at', $today)
            ->count();

        $stats = [
            'total_mesin'       => $totalMesin,
            'mesin_aktif'       => $mesinAktif,
            'issue_open'        => $issueOpen,
            'issue_in_progress' => $issueProg,
            'issue_closed'      => $issueClosed,
            'closed_today'      => $closedToday,
        ];

        // ✅ LIST mesin paginated
        $paginator = FactoryMachine::query()
            ->with('latestAlarm')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($qq) use ($q) {
                    $qq->where('code', 'like', "%{$q}%")
                       ->orWhere('name', 'like', "%{$q}%")
                       ->orWhere('location', 'like', "%{$q}%");
                });
            })
            ->orderByRaw("
                CASE status
                  WHEN 'open' THEN 0
                  WHEN 'in_progress' THEN 1
                  WHEN 'idle' THEN 2
                  WHEN 'closed' THEN 3
                  ELSE 9
                END
            ")
            ->orderByDesc('last_alarm_at') // (optional) nanti bisa kita ganti pakai opened_at juga
            ->orderBy('code')
            ->paginate(6);

        $data = collect($paginator->items())->map(function ($m) use ($tz, $onlineLimit) {

            $isOnline = $m->last_seen_at
                ? Carbon::parse($m->last_seen_at)->gt($onlineLimit)
                : false;

            return [
                'id'            => $m->id,
                'code'          => $m->code,
                'name'          => $m->name,
                'location'      => $m->location,
                'esp_device_id' => $m->esp_device_id,
                'nfc_uid'       => $m->nfc_uid,

                'status'    => $m->status ?? 'idle',
                'is_online' => (bool) $isOnline,
                'alarm_on'  => (bool) ($m->alarm_on ?? false),
                'run_time'  => $m->run_time ?? null,

                // ✅ ambil dari riwayat alarm terakhir
                'last_alarm' => $m->latestAlarm?->opened_at
                    ? Carbon::parse($m->latestAlarm->opened_at)->timezone($tz)->format('d M Y H:i')
                    : '-',
            ];
        });

        return response()->json([
            'ok'         => true,
            'stats'      => $stats,
            'data'       => $data,
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
            ],
        ]);
    }

    public function close(FactoryMachine $machine, Request $request)
    {
        $alarm = $machine->alarms()
            ->whereIn('status', ['open', 'in_progress'])
            ->latest()
            ->first();

        $machine->update([
            'status' => 'closed',
        ]);

        if ($alarm) {
            $alarm->update([
                'status'    => 'closed',
                'closed_at' => now(),
            ]);
        }

        // ✅ AJAX
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Alarm berhasil di-CLOSE ✅',
            ]);
        }

        // ✅ fallback biasa
        return redirect()
            ->route('admin.factory.machines.show', $machine)
            ->with('status', 'Alarm berhasil di-CLOSE ✅');
    }

    public function detail(FactoryMachine $machine)
    {
        $tz = 'Asia/Jakarta';

        $alarms = $machine->alarms()
            ->latest()
            ->limit(30)
            ->get()
            ->map(function ($a) use ($tz) {
                return [
                    // ✅ AMAN: tidak akan pernah format() null
                    'opened_at' => $a->opened_at
                        ? Carbon::parse($a->opened_at)->timezone($tz)->format('d M Y H:i')
                        : '-',

                    'status' => strtoupper(str_replace('_', ' ', $a->status ?? '-')),

                    'handled_by_role' => $a->handled_by_role
                        ? strtoupper($a->handled_by_role)
                        : '-',

                    'in_progress_at' => $a->in_progress_at
                        ? Carbon::parse($a->in_progress_at)->timezone($tz)->format('d M Y H:i')
                        : '-',

                    'closed_at' => $a->closed_at
                        ? Carbon::parse($a->closed_at)->timezone($tz)->format('d M Y H:i')
                        : '-',
                ];
            });

        return response()->json([
          'ok' => true,
          'machine' => [
            'id'            => $machine->id,
            'code'          => $machine->code,
            'name'          => $machine->name,
            'location'      => $machine->location,
            'esp_device_id' => $machine->esp_device_id,
            'nfc_uid'       => $machine->nfc_uid,
            'status'        => $machine->status,
            'status_label'  => strtoupper(str_replace('_', ' ', $machine->status)),
            'can_close'     => in_array($machine->status, ['open', 'in_progress']),
            'close_url'     => route('admin.factory.machines.close', $machine),
            'update_url'    => route('admin.factory.machines.update', $machine),
            'destroy_url'   => route('admin.factory.machines.destroy', $machine), // ✅ INI
          ],
          'alarms' => $alarms,
        ]);
    }

    public function update(Request $request, FactoryMachine $machine)
    {
        $validated = $request->validate([
            'name'          => ['required','string','max:120'],
            'location'      => ['nullable','string','max:120'],
            'esp_device_id' => ['required','string','max:50'],
            'nfc_uid'       => ['required','string','max:50'],
            'status'        => ['required', Rule::in(['idle','open','in_progress','closed'])],
        ]);

        $machine->update($validated);

        return response()->json([
            'ok' => true,
            'message' => 'Updated',
            'machine' => [
                'id'            => $machine->id,
                'code'          => $machine->code,
                'name'          => $machine->name,
                'location'      => $machine->location,
                'esp_device_id' => $machine->esp_device_id,
                'nfc_uid'       => $machine->nfc_uid,
                'status'        => $machine->status,
                'status_label'  => strtoupper(str_replace('_', ' ', $machine->status)),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'          => ['required','string','max:50', 'unique:factory_machines,code'],
            'name'          => ['required','string','max:120'],
            'location'      => ['nullable','string','max:120'],
            'esp_device_id' => ['required','string','max:50', 'unique:factory_machines,esp_device_id'],
            'nfc_uid'       => ['required','string','max:50', 'unique:factory_machines,nfc_uid'],
            'status'        => ['required', Rule::in(['idle','open','in_progress','closed'])],
        ]);

        $machine = FactoryMachine::create([
            'code'          => $validated['code'],
            'name'          => $validated['name'],
            'location'      => $validated['location'] ?? null,
            'esp_device_id' => $validated['esp_device_id'],
            'nfc_uid'       => $validated['nfc_uid'],
            'status'        => $validated['status'],
            'last_alarm_at' => null,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Mesin berhasil ditambahkan',
            'machine' => [
                'id' => $machine->id,
                'code' => $machine->code,
                'name' => $machine->name,
                'location' => $machine->location,
                'esp_device_id' => $machine->esp_device_id,
                'nfc_uid' => $machine->nfc_uid,
                'status' => $machine->status,
            ],
        ]);
    }

    public function ping(Request $request)
    {
        $request->validate([
            'esp_device_id' => ['required','string','max:50'],
        ]);

        $m = FactoryMachine::where('esp_device_id', $request->esp_device_id)->first();

        if(!$m){
            return response()->json(['ok'=>false,'message'=>'Device not registered'], 404);
        }

        $m->update([
            'last_seen_at' => now(),
        ]);

        return response()->json(['ok'=>true]);
    }

    public function destroy(Request $request, FactoryMachine $machine)
    {
        $id = $machine->id;

        DB::transaction(function() use ($machine){
            $machine->alarms()->delete();
            $machine->delete();
        });

        return response()->json(['ok'=>true,'id'=>$id,'message'=>'Mesin berhasil dihapus.']);
    }

}
