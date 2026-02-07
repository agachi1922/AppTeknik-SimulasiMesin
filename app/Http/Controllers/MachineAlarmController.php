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
        // update status mesin (alarm ON)
        if (!$machine->alarm_on) {
            $machine->update([
                'alarm_on'            => true,
                'alarm_started_at'    => now(),
                'alarm_last_event_at' => now(),
            ]);

            MachineAlarmLog::create([
                'machine_id'        => $machine->id,
                'trigger_event'     => 'MANUAL_ON',
                'source_device_id'  => $this->receiverId,
                'started_at'        => now(),
            ]);
        } else {
            // kalau sudah ON, cukup refresh last event time
            $machine->update([
                'alarm_last_event_at' => now(),
            ]);
        }

        // kirim command ke receiver
        DeviceCommand::create([
            'device_id' => $this->receiverId,
            'command'   => 'ALARM_ON',
            'payload'   => [
                'machine_kode' => $machine->kode,
            ],
            'status'    => 'PENDING', // kalau kolom status ada
        ]);

        return back()->with('status', "Alarm ON dikirim untuk {$machine->kode}.");
    }

    public function off(Request $request, Machine $machine)
    {
        // matikan status + tutup log aktif terakhir
        if ($machine->alarm_on && $machine->alarm_started_at) {
            $started  = $machine->alarm_started_at;
            $duration = now()->diffInSeconds($started);

            $machine->update([
                'alarm_on'            => false,
                'alarm_started_at'    => null,
                'alarm_last_event_at' => now(),
            ]);

            $log = MachineAlarmLog::where('machine_id', $machine->id)
                ->whereNull('ended_at')
                ->orderByDesc('id')
                ->first();

            if ($log) {
                $log->update([
                    'ended_at'          => now(),
                    'duration_seconds'  => $duration,
                ]);
            }
        } else {
            // kalau tidak ada started_at, tetap update last event
            $machine->update([
                'alarm_on'            => false,
                'alarm_last_event_at' => now(),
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
