<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Machine;
use Illuminate\Http\Request;
use App\Models\DeviceCommand;
use App\Models\MachineAlarmLog;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $status = strtoupper($request->get('status', 'OPEN'));
        $q = $request->get('q');

        $tickets = Ticket::query()
            ->with('machine') // kita bikin relasi di model nanti
            ->when($status, fn($qq) => $qq->where('status', $status))
            ->when($q, function ($qq) use ($q) {
                $qq->where('ticket_no', 'like', "%{$q}%")
                   ->orWhereHas('machine', fn($m) => $m->where('nama', 'like', "%{$q}%")
                                                     ->orWhere('kode', 'like', "%{$q}%"));
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $counts = [
            'OPEN' => Ticket::where('status','OPEN')->count(),
            'IN_PROGRESS' => Ticket::where('status','IN_PROGRESS')->count(),
            'DONE' => Ticket::where('status','DONE')->count(),
        ];

        return view('tickets.index', compact('tickets','status','q','counts'));
    }

    public function take(Ticket $ticket)
    {
        \DB::transaction(function () use ($ticket) {
            $t = Ticket::whereKey($ticket->id)->lockForUpdate()->first();

            if ($t->status === 'OPEN') {
                $t->update([
                    'status'   => 'IN_PROGRESS',
                    'taken_by' => auth()->id(),
                    'taken_at' => now(),
                ]);
            }
        });

        return back()->with('status', 'Ticket diambil.');
    }

    public function done(Ticket $ticket)
    {
        DB::transaction(function () use ($ticket) {
            $t = Ticket::whereKey($ticket->id)->lockForUpdate()->first();

            if ($t->status !== 'IN_PROGRESS') return;

            $t->update([
                'status'    => 'DONE',
                'closed_at' => now(),
            ]);

            // update machine alarm
            if ($t->machine_id) {
                $m = Machine::whereKey($t->machine_id)->lockForUpdate()->first();
                if ($m) {
                    $m->update([
                        'alarm_on' => false,
                        'alarm_state' => 'OFF',
                        'alarm_started_at' => null,
                    ]);
                }
            }

            // kirim command ke receiver (sesuaikan device_id kalau per-mesin beda)
            DeviceCommand::create([
                'device_id' => 'RCV01',
                'command'   => 'ALARM_OFF',
                'payload'   => ['ticket_no' => $t->ticket_no],
            ]);
        });

        return back()->with('status', 'Ticket selesai. ALARM_OFF dikirim.');
    }
}
