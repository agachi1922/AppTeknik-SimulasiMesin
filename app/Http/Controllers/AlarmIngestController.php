<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AlarmIngestController extends Controller
{
    public function ingest(Request $r)
    {
        $data = $r->validate([
            'machine_id'   => 'required|integer',
            'type'         => 'required|string|max:255',   // alarm code: OVERHEAT/LEAK/OVERLOAD/dll
            'state'        => 'required|in:ON,OFF',        // ON / OFF
            'priority'     => 'nullable|in:LOW,MEDIUM,HIGH',
            'description'  => 'nullable|string|max:2000',
        ]);

        $now = now();

        DB::transaction(function () use ($data, $now) {
            // Ticket aktif = OPEN / IN_PROGRESS
            $active = Ticket::where('machine_id', $data['machine_id'])
                ->where('type', $data['type'])
                ->whereIn('status', ['OPEN', 'IN_PROGRESS'])
                ->lockForUpdate()
                ->first();

            if ($data['state'] === 'ON') {
                if (!$active) {
                    Ticket::create([
                        'ticket_no'   => $this->makeTicketNo(),
                        'machine_id'  => $data['machine_id'],
                        'type'        => $data['type'],
                        'status'      => 'OPEN',
                        'priority'    => $data['priority'] ?? 'HIGH',
                        'description' => $data['description'] ?? null,
                        'opened_at'   => $now,
                    ]);
                } else {
                    // optional: update info terbaru
                    if (!empty($data['description'])) {
                        $active->update(['description' => $data['description']]);
                    }
                }
            }

            // state OFF: jangan auto close.
            // Biarkan teknisi yang klik DONE agar ada audit dan ALARM_OFF terkirim dari sistem.
        });

        return response()->json(['ok' => true]);
    }

    private function makeTicketNo(): string
    {
        // Contoh: T-20260207-091530-AB12
        return 'T-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4));
    }
}
