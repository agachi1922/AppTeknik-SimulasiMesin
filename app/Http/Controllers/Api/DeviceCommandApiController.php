<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeviceCommand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeviceCommandApiController extends Controller
{
    /**
     * GET /api/devices/{deviceId}/commands/next
     * Ambil 1 command terbaru yang masih PENDING (belum picked, belum done).
     * Lalu tandai PICKED + picked_at, supaya tidak terambil lagi.
     */
    public function next(string $deviceId)
    {
        $cmd = DB::transaction(function () use ($deviceId) {

            // (opsional) kalau ada command PENDING yang "nyangkut" terlalu lama,
            // kamu bisa auto DONE-kan / buang. Aku biarkan aman: skip saja.
            // Jika mau auto-clean, uncomment:
            /*
            DeviceCommand::where('device_id', $deviceId)
                ->where('status', 'PENDING')
                ->whereNull('picked_at')
                ->whereNull('done_at')
                ->where('created_at', '<', now()->subMinutes(10))
                ->update([
                    'status'  => 'DONE',
                    'done_at' => now(),
                ]);
            */

            $c = DeviceCommand::where('device_id', $deviceId)
                ->where('status', 'PENDING')
                ->whereNull('picked_at')
                ->whereNull('done_at')          // ✅ penting biar tidak loop
                ->orderBy('id', 'desc')         // ✅ newest first (last command wins)
                ->lockForUpdate()
                ->first();

            if (!$c) return null;

            $c->update([
                'status'    => 'PICKED',
                'picked_at' => now(),
            ]);

            return $c;
        });

        return response()->json([
            'ok' => true,
            'command' => $cmd ? [
                'id'         => $cmd->id,
                'command'    => $cmd->command,
                'payload'    => $cmd->payload,
                'picked_at'  => $cmd->picked_at,
                'created_at' => $cmd->created_at,
            ] : null,
        ]);
    }

    /**
     * POST /api/devices/{deviceId}/commands/{cmdId}/ack
     * Device mengakui sudah menerima command.
     */
    public function ack(string $deviceId, int $cmdId)
    {
        $cmd = DB::transaction(function () use ($deviceId, $cmdId) {

            $c = DeviceCommand::where('device_id', $deviceId)
                ->where('id', $cmdId)
                ->lockForUpdate()
                ->firstOrFail();

            // idempotent
            if (!$c->picked_at) {
                $c->picked_at = now();
            }

            if (!$c->acked_at) {
                $c->acked_at = now();
            }

            // jangan pernah balik ke PENDING
            if ($c->status !== 'DONE') {
                $c->status = 'ACKED';
            }

            $c->save();

            return $c;
        });

        return response()->json([
            'ok'      => true,
            'already' => (bool) $cmd->acked_at,
        ]);
    }

    /**
     * POST /api/devices/{deviceId}/commands/{cmdId}/done
     * Device menandai command sudah dieksekusi (relay/buzzer benar-benar sudah jalan).
     * Body optional: { "result":"OK|FAIL", "note":"..." } (kalau suatu saat mau dipakai)
     */
    public function done(Request $request, string $deviceId, int $cmdId)
    {
        // optional validate (aman walau belum dipakai)
        $request->validate([
            'result' => 'nullable|in:OK,FAIL',
            'note'   => 'nullable|string|max:255',
        ]);

        $cmd = DB::transaction(function () use ($deviceId, $cmdId) {

            $c = DeviceCommand::where('device_id', $deviceId)
                ->where('id', $cmdId)
                ->lockForUpdate()
                ->firstOrFail();

            // idempotent
            if ($c->done_at) return $c;

            // pastikan konsisten: picked & ack minimal terisi
            if (!$c->picked_at) $c->picked_at = now();
            if (!$c->acked_at)  $c->acked_at  = now();

            $c->status  = 'DONE';
            $c->done_at = now();
            $c->save();

            return $c;
        });

        return response()->json([
            'ok'      => true,
            'already' => (bool) $cmd->done_at,
        ]);
    }
}
