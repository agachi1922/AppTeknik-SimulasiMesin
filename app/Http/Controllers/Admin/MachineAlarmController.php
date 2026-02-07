<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use App\Models\DeviceCommand;
use App\Models\MachineAlarmLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MachineAlarmController extends Controller
{
    // samakan dengan RECEIVER_ID di ESP receiver
    private string $receiverId = 'RCV01';

    private function clearPendingCommands(): void
    {
        // Hapus command yang belum DONE supaya tombol ON/OFF selalu "last command wins"
        DeviceCommand::where('device_id', $this->receiverId)
            ->whereNull('done_at')
            ->whereIn('status', ['PENDING', 'PICKED', 'ACKED'])
            ->delete();
    }

    public function on(Request $request, Machine $machine)
    {
        $tz  = 'Asia/Jakarta';
        $now = now($tz);

        DB::transaction(function () use ($machine, $now) {

            // update status mesin (alarm ON) - selalu set state konsisten
            if (!$machine->alarm_on) {
                $machine->update([
                    'alarm_on'            => true,
                    'alarm_state'         => 'ON',
                    'alarm_started_at'    => $now,
                    'alarm_last_event_at' => $now,
                    'last_seen_at'        => $now,
                ]);

                MachineAlarmLog::create([
                    'machine_id'       => $machine->id,
                    'trigger_event'    => 'MANUAL_ON',
                    'source_device_id' => $this->receiverId,
                    'started_at'       => $now,
                ]);
            } else {
                $machine->update([
                    'alarm_state'         => 'ON',
                    'alarm_last_event_at' => $now,
                    'last_seen_at'        => $now,
                ]);
            }

            // ✅ bersihin command lama biar ga numpuk
            $this->clearPendingCommands();

            // kirim command terbaru
            DeviceCommand::create([
                'device_id' => $this->receiverId,
                'command'   => 'ALARM_ON',
                'payload'   => ['machine_kode' => $machine->kode],
                'status'    => 'PENDING',
                'picked_at' => null,
                'acked_at'  => null,
                'done_at'   => null,
            ]);
        });

        return back()->with('status', "Alarm ON dikirim untuk {$machine->kode}.");
    }

    public function off(Request $request, Machine $machine)
    {
        $tz  = 'Asia/Jakarta';
        $now = now($tz);

        DB::transaction(function () use ($machine, $now, $tz) {

            // ambil log aktif terakhir
            $log = MachineAlarmLog::where('machine_id', $machine->id)
                ->whereNull('ended_at')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            // hitung durasi aman
            $duration = 0;
            if ($machine->alarm_started_at) {
                $started  = Carbon::parse($machine->alarm_started_at)->timezone($tz);
                $duration = max(0, (int) $started->diffInSeconds($now, false));
            } elseif ($log && $log->started_at) {
                $started  = Carbon::parse($log->started_at)->timezone($tz);
                $duration = max(0, (int) $started->diffInSeconds($now, false));
            }

            // update status machine
            $machine->update([
                'alarm_on'            => false,
                'alarm_state'         => 'OFF',
                'alarm_started_at'    => null,
                'alarm_last_event_at' => $now,
                'last_seen_at'        => $now,
            ]);

            // tutup log aktif jika ada
            if ($log) {
                $log->update([
                    'ended_at'         => $now,
                    'duration_seconds' => $duration,
                ]);
            }

            // ✅ bersihin command lama biar OFF gak ketiban ON lama
            $this->clearPendingCommands();

            // kirim command terbaru
            DeviceCommand::create([
                'device_id' => $this->receiverId,
                'command'   => 'ALARM_OFF',
                'payload'   => ['machine_kode' => $machine->kode],
                'status'    => 'PENDING',
                'picked_at' => null,
                'acked_at'  => null,
                'done_at'   => null,
            ]);
        });

        return back()->with('status', "Alarm OFF dikirim untuk {$machine->kode}.");
    }
}
