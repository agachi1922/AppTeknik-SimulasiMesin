<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\Production;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Ticket;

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

            'issue_open' => Production::where('issue_status', 'open')->count(),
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
            'total_mesin'  => Machine::count(),
            'mesin_aktif'  => Machine::where('is_active', true)->count(),
            'total_data'   => Production::count(),
            'hari_ini'     => Production::whereDate('created_at', $today)->count(),
            'issue_open'        => Ticket::where('status','OPEN')->count(),
            'issue_inprogress'  => Ticket::where('status','IN_PROGRESS')->count(),
            'issue_closed'      => Ticket::where('status','DONE')->count(),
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
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        // mapping helper untuk blade
        $machines->getCollection()->transform(function ($mc) use ($tz) {
            $mc->active_ticket = $mc->tickets->first(); // Ticket|null

            $mc->is_online = $mc->last_seen_at
                ? Carbon::parse($mc->last_seen_at)->timezone($tz)->diffInSeconds(now($tz)) < 60
                : false;

            return $mc;
        });

        return view('admin.dashboard', compact('stats', 'recent', 'machines'));
    }

    public function operator(Request $request)
    {
        $tz = 'Asia/Jakarta';
        $today = Carbon::now($tz)->toDateString();

        // ✅ stats untuk operator (tetap)
        $stats = [
            'total_mesin'      => Machine::count(),
            'mesin_aktif'      => Machine::where('is_active', true)->count(),
            'total_data'       => Production::count(),
            'hari_ini'         => Production::whereDate('created_at', $today)->count(),

            'issue_open'       => Ticket::where('status','OPEN')->count(),
            'issue_inprogress' => Ticket::where('status','IN_PROGRESS')->count(),
            'issue_closed'     => Ticket::where('status','DONE')->count(),
        ];

        // ✅ ambil mesin untuk ditampilkan jadi kartu di dashboard
        $m = $request->get('m'); // search khusus mesin (sesuai input name="m" di blade)

        $machines = Machine::query()
            ->with(['tickets' => function ($q) {
                $q->select('id','machine_id','ticket_no','status','opened_at','created_at')
                  ->whereIn('status', ['OPEN','IN_PROGRESS'])
                  ->orderByRaw("FIELD(status,'IN_PROGRESS','OPEN')") // IN_PROGRESS tampil dulu
                  ->latest();
            }])
            ->when($m, function ($q) use ($m) {
                $q->where('kode', 'like', "%{$m}%")
                  ->orWhere('nama', 'like', "%{$m}%")
                  ->orWhere('lokasi', 'like', "%{$m}%");
            })
            ->orderByDesc('is_active')
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        $machines->getCollection()->transform(function ($mc) {
            $mc->active_ticket = $mc->tickets->first(); // bisa null
            $mc->is_online = $mc->last_seen_at
                ? Carbon::parse($mc->last_seen_at)->diffInSeconds(now('Asia/Jakarta')) < 60
                : false;
            return $mc;
        });

        return view('admin.dashboard', compact('stats', 'machines'));
    }

}
