<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class DeviceEventController extends Controller
{
    public function store(Request $request)
    {
        // Payload dari ESP receiver:
        // { device_id: "RCV01", machine_kode: "MESIN02", event: "CALL_TECH" }
        $data = $request->validate([
            'device_id'    => ['required','string','max:100'],
            'machine_kode' => ['required','string','max:50'],
            'event'        => ['required','string','max:50'],
            'note'         => ['nullable','string','max:255'],
        ]);

        $deviceId    = $data['device_id'];
        $machineKode = trim($data['machine_kode']);
        $event       = strtoupper(trim($data['event']));
        $note        = $data['note'] ?? null;

        // Normalisasi event yang kita dukung
        // (kamu bisa tambah nanti)
        $supported = ['CALL_TECH', 'TROUBLE', 'STOP', 'RUN'];
        if (!in_array($event, $supported, true)) {
            return response()->json([
                'ok' => false,
                'message' => 'Unsupported event',
            ], 422);
        }

        $machine = Machine::where('kode', $machineKode)->first();

        if (!$machine) {
            return response()->json([
                'ok' => false,
                'message' => "Machine not found: {$machineKode}",
            ], 404);
        }

        // =========================
        // Anti-spam (cooldown)
        // =========================
        // Tombol ditekan berkali-kali / esp-now resend -> jangan bikin ticket banyak
        $cooldownSeconds = 3;
        $cacheKey = "evt:{$machine->id}:{$event}";
        if (!Cache::add($cacheKey, 1, $cooldownSeconds)) {
            return response()->json([
                'ok' => true,
                'message' => 'Ignored (cooldown)',
            ]);
        }

        // =========================
        // Update state mesin
        // =========================
        $now = now('Asia/Jakarta');

        // event yang dianggap "alarm"
        $isAlarmEvent = in_array($event, ['CALL_TECH','TROUBLE'], true);

        if ($isAlarmEvent) {
            // Nyalakan alarm state di DB (alarm fisik di receiver kamu sudah ON juga)
            $update = [
                'alarm_on'            => true,
                'alarm_state'         => 'ON',
                'alarm_last_event_at' => $now,
            ];

            // kalau belum ada started_at, set sekarang
            if (!$machine->alarm_started_at) {
                $update['alarm_started_at'] = $now;
            }

            $machine->update($update);
        } else {
            // non-alarm event: tetap catat last seen/last event
            $machine->update([
                'alarm_last_event_at' => $now,
                'last_seen_at'        => $now,
            ]);
        }

        // =========================
        // Auto-create Ticket
        // =========================
        if ($isAlarmEvent) {
            // kalau sudah ada ticket aktif untuk mesin ini, jangan bikin baru
            $existing = Ticket::where('machine_id', $machine->id)
                ->whereIn('status', ['OPEN','IN_PROGRESS'])
                ->orderByDesc('id')
                ->first();

            if ($existing) {
                return response()->json([
                    'ok' => true,
                    'message' => 'Ticket already active',
                    'ticket' => [
                        'id' => $existing->id,
                        'ticket_no' => $existing->ticket_no,
                        'status' => $existing->status,
                    ],
                ]);
            }

            $ticketNo = $this->generateTicketNo($machineKode);

            $ticket = Ticket::create([
                'ticket_no'   => $ticketNo,
                'machine_id'  => $machine->id,
                'type'        => $event,        // CALL_TECH / TROUBLE
                'status'      => 'OPEN',
                'priority'    => 'HIGH',
                'description' => $note ?: "Auto from device {$deviceId}",
                'opened_at'   => $now,
            ]);

            return response()->json([
                'ok' => true,
                'message' => 'Ticket created',
                'ticket' => [
                    'id' => $ticket->id,
                    'ticket_no' => $ticket->ticket_no,
                    'status' => $ticket->status,
                ],
            ]);
        }

        // event non-alarm → cukup ok
        return response()->json([
            'ok' => true,
            'message' => 'Event saved',
        ]);
    }

    private function generateTicketNo(string $machineKode): string
    {
        // format contoh: TCK-20260207-MESIN02-7F3A
        $date = now('Asia/Jakarta')->format('Ymd');
        $rand = strtoupper(Str::random(4));
        return "TCK-{$date}-{$machineKode}-{$rand}";
    }
}
