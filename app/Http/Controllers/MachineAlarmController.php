<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use App\Models\DeviceCommand;
use App\Models\MachineAlarmLog;
use Illuminate\Http\Request;

class MachineAlarmController extends Controller
{
    // samakan dengan RECEIVER_ID di ESP receiver
    private string $receiverId = 'RCV01';

    public function on(Request $request, Machine $machine)
    {
        // kalau belum ON: start alarm
        if (!$machine->alarm_on) {
            $machine->update([
                'alarm_on'            => true,
                'alarm_started_at'    => now(),
                'alarm_last_event_at' => now(),

                // ✅ ANDON sinkron
                'andon_status'        => 'open',
                'last_alarm_at'       => now(),
            ]);

            MachineAlarmLog::create([
                'machine_id'       => $machine->id,

                // log teknis lama
                'trigger_event'    => 'MANUAL_ON',
                'source_device_id' => $this->receiverId,
                'started_at'       => now(),

                // ✅ ANDON lifecycle (aktifkan kalau kolom ada di tabel)
                'status'           => 'open',
                'opened_at'        => now(),
            ]);
        } else {
            // kalau sudah ON, cukup refresh last event time
            $machine->update([
                'alarm_last_event_at' => now(),
                'last_alarm_at'       => now(), // tetap update supaya "fresh"
            ]);
        }

        // kirim command ke receiver
        DeviceCommand::create([
            'device_id' => $this->receiverId,
            'command'   => 'ALARM_ON',
            'payload'   => [
                'machine_kode' => $machine->kode,
            ],
            'status'    => 'PENDING',
        ]);

        return back()->with('status', "Alarm ON dikirim untuk {$machine->kode}.");
    }

    public function off(Request $request, Machine $machine)
    {
        // matikan bunyi alarm + set IN_PROGRESS (bukan closed)
        // closed biar dari NFC/RFID confirm
        if ($machine->alarm_on && $machine->alarm_started_at) {
            $started  = $machine->alarm_started_at;
            $duration = now()->diffInSeconds($started);

            $machine->update([
                'alarm_on'            => false,
                'alarm_started_at'    => null,
                'alarm_last_event_at' => now(),

                // ✅ ANDON sinkron
                'andon_status'        => 'in_progress',
            ]);

            $log = MachineAlarmLog::where('machine_id', $machine->id)
                ->whereNull('ended_at')
                ->orderByDesc('id')
                ->first();

            if ($log) {
                $log->update([
                    'ended_at'         => now(),
                    'duration_seconds' => $duration,

                    // ✅ ANDON lifecycle (aktifkan kalau kolom ada)
                    'status'          => 'in_progress',
                    'in_progress_at'  => now(),
                ]);
            }
        } else {
            $machine->update([
                'alarm_on'            => false,
                'alarm_last_event_at' => now(),

                // ✅ ANDON sinkron
                'andon_status'        => 'in_progress',
            ]);
        }

        DeviceCommand::create([
            'device_id' => $this->receiverId,
            'command'   => 'ALARM_OFF',
            'payload'   => [
                'machine_kode' => $machine->kode,
            ],
            'status'    => 'PENDING',
        ]);

        return back()->with('status', "Alarm OFF dikirim untuk {$machine->kode}.");
    }
}
