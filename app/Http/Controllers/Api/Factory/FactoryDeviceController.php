<?php

namespace App\Http\Controllers\Api\Factory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FactoryMachine;
use App\Models\FactoryAlarm;
use Carbon\Carbon;
use App\Models\RfidCard;
use App\Models\FactoryNfcCard;

class FactoryDeviceController extends Controller
{
    public function open(Request $request)
    {
        $data = $request->validate([
            'device_id' => 'required',
            'machine_code' => 'required',
            'note' => 'nullable'
        ]);

        $machine = FactoryMachine::where('esp_device_id', $data['device_id'])
            ->where('code', $data['machine_code'])
            ->firstOrFail();

        $machine->update([
            'status' => 'open',
            'last_alarm_at' => now()
        ]);

        FactoryAlarm::create([
            'factory_machine_id' => $machine->id,
            'status' => 'open',
            'opened_at' => now(),
            'note' => $data['note'] ?? null
        ]);

        return response()->json(['ok' => true]);
    }

    public function inProgress(Request $request)
{
    // Paksa JSON response biar gak redirect 302
    $request->headers->set('Accept', 'application/json');

    $data = $request->validate([
        'device_id'    => 'required',
        'machine_code' => 'required',
        'nfc_uid'      => 'required|string',
    ]);

    $uid = strtoupper(trim($data['nfc_uid']));

    // 1) Cari kartu terdaftar
    $card = FactoryNfcCard::where('uid', $uid)
        ->where('is_active', true)
        ->first();

    if (!$card) {
        return response()->json([
            'ok' => false,
            'message' => 'RFID tidak terdaftar',
            'nfc_uid' => $uid,
        ], 403);
    }

    // 2) Ambil mesin
    $machine = FactoryMachine::where('esp_device_id', $data['device_id'])
        ->where('code', $data['machine_code'])
        ->firstOrFail();

    // 3) Update status mesin
    $machine->update([
        'status' => 'in_progress',
        // opsional: simpan UID terakhir yg tap
        'nfc_uid' => $uid,
    ]);

    // 4) Update alarm OPEN terakhir -> IN_PROGRESS
    $alarm = FactoryAlarm::where('factory_machine_id', $machine->id)
        ->where('status', 'open')
        ->latest()
        ->first();

    if ($alarm) {
        $alarm->update([
            'status'           => 'in_progress',
            'handled_by_role'  => $card->role,   // ✅ role otomatis dari UID
            'nfc_uid'          => $uid,          // kalau kolom ini ada di factory_alarms
            'in_progress_at'   => now(),
        ]);
    }

    return response()->json([
        'ok' => true,
        'device_id' => $machine->esp_device_id,
        'machine_code' => $machine->code,
        'status' => 'in_progress',
        'handled_by_role' => $card->role,
        'nfc_uid' => $uid,
    ]);
}


    public function status(Request $request)
{
    $data = $request->validate([
        'device_id' => 'required',
    ]);

    $machine = FactoryMachine::where('esp_device_id', $data['device_id'])->first();

    if (!$machine) {
        return response()->json([
            'ok' => false,
            'message' => 'Device not registered'
        ], 404);
    }

    return response()->json([
    'ok' => true,
    'device_id' => $machine->esp_device_id,
    'machine_code' => $machine->code,
    'name' => $machine->name, // ✅ tambah ini
    'status' => $machine->status,
    'required_role' => optional(
        \App\Models\FactoryAlarm::where('factory_machine_id', $machine->id)
            ->where('status', 'open')
            ->latest()
            ->first()
    )->required_role, // ✅ kalau kamu mau required_role dari alarm open terakhir
    'last_alarm_at' => optional($machine->last_alarm_at)->toDateTimeString(),
]);

}

public function requireRole(Request $request)
{
    $data = $request->validate([
        'device_id' => 'required',
        'machine_code' => 'required',
        'required_role' => 'required|in:tech,maint',
        'note' => 'nullable',
    ]);

    $machine = FactoryMachine::where('esp_device_id', $data['device_id'])
        ->where('code', $data['machine_code'])
        ->firstOrFail();

    // Ambil alarm OPEN terakhir
    $alarm = FactoryAlarm::where('factory_machine_id', $machine->id)
        ->where('status', 'open')
        ->latest()
        ->firstOrFail();

    $alarm->update([
        'required_role' => $data['required_role'],
        'note' => $data['note'] ?? $alarm->note,
    ]);

    return response()->json(['ok' => true]);
}


}
