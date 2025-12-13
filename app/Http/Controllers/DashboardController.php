<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\Production;
use Illuminate\Http\Request;
use Carbon\Carbon;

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

    public function admin()
    {
        $tz = 'Asia/Jakarta';
        $today = Carbon::now($tz)->toDateString();

        $stats = [
            'total_mesin'   => Machine::count(),
            'mesin_aktif'   => Machine::where('is_active', true)->count(),
            'total_data'    => Production::count(),
            'hari_ini'      => Production::whereDate('created_at', $today)->count(),
            'issue_open'    => Production::where('issue_status', 'open')->count(),
            'issue_closed'  => Production::where('issue_status', 'closed')->count(),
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

        return view('admin.dashboard', compact('stats', 'recent'));
    }

    public function operator()
    {
        $tz = 'Asia/Jakarta';
        $today = Carbon::now($tz)->toDateString();

        // ✅ stats untuk operator
        $stats = [
            'total_mesin' => Machine::count(),
            'total_data'  => Production::count(),
            'hari_ini'    => Production::whereDate('created_at', $today)->count(),
            'issue_open'  => Production::where('issue_status', 'open')->count(),
        ];

        // ✅ recent activity (format title/meta biar match blade)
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

        return view('operator.dashboard', compact('stats', 'recent'));
    }
}
