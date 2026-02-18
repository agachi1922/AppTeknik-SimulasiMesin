<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\Production;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Ticket;
use App\Models\MachineAlarmLog;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $tz = 'Asia/Jakarta';
        $today = Carbon::now($tz)->toDateString();
        $q = $request->query('q');

        $stats = [
            'total_mesin' => Machine::count(),
            'total_data'  => Production::count(),
            'hari_ini'    => Production::whereDate('created_at', $today)->count(),
            'issue_open'  => Production::where('issue_status', 'open')->count(),
        ];

        $recentRows = Production::with('machine')
            ->latest()
            ->limit(8)
            ->get();

        $recent = $recentRows->map(function ($p) use ($tz) {
            $mesin = $p->machine ? ($p->machine->kode.' — '.$p->machine->nama) : '-';
            return [
                'title' => $p->nama_produk ? "Tambah Data: {$p->nama_produk}" : "Tambah Data Produksi",
                'meta'  => "{$mesin} • ".$p->created_at->timezone($tz)->format('d M Y H:i'),
            ];
        })->toArray();

        return view('dashboard', compact('q', 'stats', 'recent'));
    }

    public function admin(Request $request)
    {
        $tz = 'Asia/Jakarta';
        $today = Carbon::now($tz)->toDateString();

        $stats = [
            'total_mesin'       => Machine::count(),
            'mesin_aktif'       => Machine::where('is_active', true)->count(),
            'total_data'        => Production::count(),
            'hari_ini'          => Production::whereDate('created_at', $today)->count(),
            'issue_open'        => Ticket::where('status', 'OPEN')->count(),
            'issue_inprogress'  => Ticket::where('status', 'IN_PROGRESS')->count(),
            'issue_closed'      => Ticket::where('status', 'DONE')->count(),
        ];

        $recentRows = Production::with('machine')
            ->latest()
            ->limit(8)
            ->get();

        $recent = $recentRows->map(function ($p) use ($tz) {
            $mesin = $p->machine ? ($p->machine->kode.' — '.$p->machine->nama) : '-';
            return [
                'title' => $p->nama_produk ? "Data: {$p->nama_produk}" : "Data Produksi",
                'meta'  => "{$mesin} • ".$p->created_at->timezone($tz)->format('d M Y H:i'),
            ];
        })->toArray();

        // ====== ANDON: list mesin + ticket aktif + online/offline ======
        $m = $request->query('m');

        $machines = Machine::query()
            ->with(['tickets' => function ($q) {
                $q->select('id','machine_id','ticket_no','status','opened_at','created_at')
                    ->whereIn('status', ['OPEN','IN_PROGRESS'])
                    ->orderByRaw("FIELD(status,'IN_PROGRESS','OPEN')") // IN_PROGRESS dulu
                    ->latest();
            }])
            ->when($m, function ($q) use ($m) {
                $q->where('kode', 'like', "%{$m}%")
                    ->orWhere('nama', 'like', "%{$m}%")
                    ->orWhere('lokasi', 'like', "%{$m}%");
            })
            ->orderByDesc('is_active')
              ->orderByRaw('(alarm_on = 1) DESC')                 // 🔥 alarm ON paling atas
              ->orderByRaw("(andon_status = 'open') DESC")        // 🔥 status open paling atas
            ->paginate(6)
            ->withQueryString();

        // mapping helper untuk blade
        $machines->getCollection()->transform(function ($mc) use ($tz) {
            $mc->active_ticket = $mc->tickets->first(); // Ticket|null

            $mc->is_online = $mc->last_seen_at
                ? Carbon::parse($mc->last_seen_at)->timezone($tz)->diffInSeconds(now($tz)) < 60
                : false;

            return $mc;
        });

        // ✅ template URL modal (dipakai di blade JS, biar gak perlu panggil route yang belum ada)
        $modalTpl = route('admin.andon.machines.modal', ['machine' => '__ID__']);

        return view('admin.dashboard', compact('stats', 'recent', 'machines', 'modalTpl'));
    }

    public function operator(Request $request)
    {
        $tz = 'Asia/Jakarta';
        $today = Carbon::now($tz)->toDateString();

        $stats = [
            'total_mesin'      => Machine::count(),
            'mesin_aktif'      => Machine::where('is_active', true)->count(),
            'total_data'       => Production::count(),
            'hari_ini'         => Production::whereDate('created_at', $today)->count(),
            'issue_open'       => Ticket::where('status','OPEN')->count(),
            'issue_inprogress' => Ticket::where('status','IN_PROGRESS')->count(),
            'issue_closed'     => Ticket::where('status','DONE')->count(),
        ];

        $m = $request->get('m');

        $machines = Machine::query()
            ->with(['tickets' => function ($q) {
                $q->select('id','machine_id','ticket_no','status','opened_at','created_at')
                    ->whereIn('status', ['OPEN','IN_PROGRESS'])
                    ->orderByRaw("FIELD(status,'IN_PROGRESS','OPEN')")
                    ->latest();
            }])
            ->when($m, function ($q) use ($m) {
                $q->where('kode', 'like', "%{$m}%")
                    ->orWhere('nama', 'like', "%{$m}%")
                    ->orWhere('lokasi', 'like', "%{$m}%");
            })
            ->orderByDesc('is_active')
            ->orderBy('nama')
            ->paginate(6)
            ->withQueryString();

        $machines->getCollection()->transform(function ($mc) use ($tz) {
            $mc->active_ticket = $mc->tickets->first();
            $mc->is_online = $mc->last_seen_at
                ? Carbon::parse($mc->last_seen_at)->timezone($tz)->diffInSeconds(now($tz)) < 60
                : false;
            return $mc;
        });

        $modalTpl = route('admin.andon.machines.modal', ['machine' => '__ID__']);

        return view('admin.dashboard', compact('stats', 'machines', 'modalTpl'));
    }

    // ✅ FEED untuk auto-refresh dashboard (tanpa reload)
    public function feed(Request $request)
    {
        $tz = 'Asia/Jakarta';
        $m = trim((string) $request->query('m', ''));

        $machines = Machine::query()
            ->when($m !== '', function ($q) use ($m) {
                $q->where('kode', 'like', "%{$m}%")
                    ->orWhere('nama', 'like', "%{$m}%")
                    ->orWhere('lokasi', 'like', "%{$m}%");
            })
            ->with(['activeTicket'])
            ->orderBy('kode')
            ->get();

        $data = $machines->map(function ($x) use ($tz) {
            $t = $x->activeTicket;

            $runtimeSec = null;
            if ($x->alarm_on && $x->alarm_started_at) {
                $runtimeSec = now()->diffInSeconds($x->alarm_started_at);
            }

            $isOnline = $x->last_seen_at
                ? Carbon::parse($x->last_seen_at)->timezone($tz)->diffInSeconds(now($tz)) < 60
                : false;

            return [
                'id'            => $x->id,
                'kode'          => $x->kode,
                'nama'          => $x->nama,
                'lokasi'        => $x->lokasi,
                'is_active'     => (bool)($x->is_active ?? true),
                'is_online'     => $isOnline,
                'alarm_on'      => (bool)($x->alarm_on ?? false),
                'runtime_sec'   => $runtimeSec,
                'esp_device_id' => $x->esp_device_id,
                'nfc_uid'       => $x->nfc_uid,
                'andon_status'  => $x->andon_status,
                'last_alarm'    => $x->last_alarm_at
                    ? $x->last_alarm_at->timezone($tz)->format('d M Y H:i')
                    : '-',

                // ✅ modal endpoint (dibuka dari dashboard)
                'modal_url'  => route('admin.andon.machines.modal', $x),

                // (opsional) kalau masih butuh link detail page
                'detail_url' => route('admin.andon.machines.show', $x),

                // ticket
                'ticket_no'        => $t?->ticket_no,
                'ticket_status'    => $t?->status,
                'ticket_opened_at' => $t?->opened_at
                    ? Carbon::parse($t->opened_at)->timezone($tz)->format('d M Y H:i')
                    : null,
            ];
        });

        $stats = [
            'total_mesin'      => Machine::count(),
            'mesin_aktif'      => Machine::where('is_active', 1)->count(),
            'issue_open'       => $machines->filter(fn($x) => optional($x->activeTicket)->status === 'OPEN')->count(),
            'issue_inprogress' => $machines->filter(fn($x) => optional($x->activeTicket)->status === 'IN_PROGRESS')->count(),
            'issue_closed'     => Ticket::where('status', 'DONE')->count(),
        ];

        return response()->json([
            'ok'    => true,
            'stats' => $stats,
            'data'  => $data,
        ]);
    }

    // ✅ modal detail machine (return HTML partial)
    public function machineModal(Machine $machine)
    {
        $alarms = MachineAlarmLog::where('machine_id', $machine->id)
            ->orderByDesc('id')
            ->limit(30)
            ->get();

        $html = view('admin.partials.machine-modal', compact('machine', 'alarms'))->render();

        return response()->json([
            'ok'   => true,
            'html' => $html,
        ]);
    }
}
