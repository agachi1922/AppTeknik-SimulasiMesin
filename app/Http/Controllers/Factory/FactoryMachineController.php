<?php

namespace App\Http\Controllers\Factory;

use App\Http\Controllers\Controller;
use App\Models\FactoryMachine;
use App\Models\FactoryAlarm;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Models\Machine;

class FactoryMachineController extends Controller
{
    /**
     * Helper: SQL expr untuk ambil waktu "kejadian alarm terakhir"
     * - Prioritas: factory_machines.last_alarm_at (kalau kamu maintain)
     * - Fallback: MAX(COALESCE(alarms.closed_at, alarms.opened_at))
     *
     * NOTE: ini style MySQL (subquery)
     */
    protected function lastEventExpr(): string
    {
        return "
            COALESCE(
                factory_machines.last_alarm_at,
                (
                    SELECT MAX(COALESCE(a.closed_at, a.opened_at))
                    FROM factory_alarms a
                    WHERE a.factory_machine_id = factory_machines.id
                )
            )
        ";
    }

    public function index(Request $request)
    {
        $tz = 'Asia/Jakarta';
        $today = now($tz)->toDateString();
        $q = trim((string) $request->query('q', ''));

        $lastEventExpr = $this->lastEventExpr();

        // ✅ LIST (paginate 6)
        // Rule sort:
        // 1) OPEN paling atas
        // 2) setelah itu urut berdasarkan "kejadian alarm terakhir" terbaru (termasuk closed)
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
                CASE
                  WHEN status = 'open' THEN 0
                  ELSE 1
                END
            ")
            ->orderByDesc(DB::raw($lastEventExpr))
            ->orderBy('code')
            ->paginate(6)
            ->withQueryString();

        // ✅ STATS TOTAL (tidak ikut pagination)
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

        $lastEventExpr = $this->lastEventExpr();

        // ✅ LIST mesin paginated
        // OPEN dulu, lalu last event terbaru (termasuk closed)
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
                CASE
                  WHEN status = 'open' THEN 0
                  ELSE 1
                END
            ")
            ->orderByDesc(DB::raw($lastEventExpr))
            ->orderBy('code')
            ->paginate(6);

        $data = collect($paginator->items())->map(function ($m) use ($tz, $onlineLimit) {

            $isOnline = $m->last_seen_at
                ? Carbon::parse($m->last_seen_at)->gt($onlineLimit)
                : false;

            // ✅ last alarm time: kalau alarm terakhir sudah closed, pakai closed_at
            // kalau belum, pakai opened_at
            $lastTs = $m->latestAlarm?->closed_at
                ?? $m->latestAlarm?->opened_at
                ?? $m->last_alarm_at
                ?? null;

            $lastAlarmText = $lastTs
                ? Carbon::parse($lastTs)->timezone($tz)->format('d M Y H:i')
                : '-';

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

                'last_alarm'    => $lastAlarmText,
                // ✅ optional: kalau mau sorting di frontend juga
                'last_alarm_at' => $lastTs ? Carbon::parse($lastTs)->toIso8601String() : null,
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
        $tz = 'Asia/Jakarta';

        $alarm = $machine->alarms()
            ->whereIn('status', ['open', 'in_progress'])
            ->latest()
            ->first();

        // ✅ set close time sekarang
        $now = now();

        // ✅ update machine (status + last_alarm_at supaya sorting naik)
        $machine->update([
            'status'        => 'closed',
            'last_alarm_at' => $now,
        ]);

        if ($alarm) {
            $alarm->update([
                'status'    => 'closed',
                'closed_at' => $now,
            ]);
        }

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Alarm berhasil di-CLOSE ✅',
                'closed_at' => Carbon::parse($now)->timezone($tz)->format('d M Y H:i'),
            ]);
        }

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
                'destroy_url'   => route('admin.factory.machines.destroy', $machine),
            ],
            'alarms' => $alarms,
        ]);
    }

    public function update(Request $request, FactoryMachine $machine)
    {
        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:120'],
            'location'      => ['nullable', 'string', 'max:120'],
            'esp_device_id' => [
                'required',
                'string',
                'max:50',
                Rule::unique('factory_machines', 'esp_device_id')->ignore($machine->id),
            ],
            'nfc_uid'       => [
                'required',
                'string',
                'max:50',
                Rule::unique('factory_machines', 'nfc_uid')->ignore($machine->id),
            ],
            'status'        => ['required', Rule::in(['idle', 'open', 'in_progress', 'closed'])],
        ]);

        DB::transaction(function () use ($machine, $validated) {
            $oldCode = $machine->code;

            $machine->update($validated);

            Machine::where('kode', $oldCode)->update([
                'nama'   => $validated['name'],
                'lokasi' => $validated['location'] ?? null,
            ]);
        });

        $machine->refresh();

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
            'code'          => ['required', 'string', 'max:50', 'unique:factory_machines,code', 'unique:machines,kode'],
            'name'          => ['required', 'string', 'max:120'],
            'location'      => ['nullable', 'string', 'max:120'],
            'esp_device_id' => ['required', 'string', 'max:50', 'unique:factory_machines,esp_device_id'],
            'nfc_uid'       => ['required', 'string', 'max:50', 'unique:factory_machines,nfc_uid'],
            'status'        => ['required', Rule::in(['idle', 'open', 'in_progress', 'closed'])],
            'is_active'     => ['nullable'],
        ]);

        $isActive = (bool) ($validated['is_active'] ?? false);

        $machine = DB::transaction(function () use ($validated, $isActive) {
            $factoryMachine = FactoryMachine::create([
                'code'          => $validated['code'],
                'name'          => $validated['name'],
                'location'      => $validated['location'] ?? null,
                'esp_device_id' => $validated['esp_device_id'],
                'nfc_uid'       => $validated['nfc_uid'],
                'status'        => $validated['status'],
                'last_alarm_at' => null,
            ]);

            Machine::create([
                'kode'      => $validated['code'],
                'nama'      => $validated['name'],
                'lokasi'    => $validated['location'] ?? null,
                'is_active' => $isActive ? 1 : 0,
            ]);

            return $factoryMachine;
        });

        return response()->json([
            'ok' => true,
            'message' => 'Mesin berhasil ditambahkan ke factory_machines dan machines',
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
        $code = $machine->code;

        DB::transaction(function () use ($machine, $code) {
            $machine->alarms()->delete();
            $machine->delete();

            Machine::where('kode', $code)->delete();
        });

        return response()->json([
            'ok' => true,
            'id' => $id,
            'message' => 'Mesin berhasil dihapus.',
        ]);
    }
}
