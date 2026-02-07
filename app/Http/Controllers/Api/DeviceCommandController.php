<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeviceCommand;

class DeviceCommandController extends Controller
{
    public function next(string $deviceId)
    {
        $cmd = DeviceCommand::where('device_id', $deviceId)
            ->where('status', 'PENDING')   // atau whereNull('acked_at')
            ->orderBy('id')
            ->first();

        return response()->json([
            'ok' => true,
            'command' => $cmd ? [
                'id' => $cmd->id,
                'command' => $cmd->command,
                'payload' => $cmd->payload,
            ] : null,
        ]);
    }

    public function ack(string $deviceId, int $cmdId)
    {
        $cmd = DeviceCommand::where('device_id', $deviceId)
            ->where('id', $cmdId)
            ->firstOrFail();

        $cmd->update([
            'status' => 'ACKED',
            'acked_at' => now(),
        ]);

        return response()->json(['ok' => true]);
    }
}
