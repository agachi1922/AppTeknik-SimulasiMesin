<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DeviceEventController;
use App\Http\Controllers\Api\DeviceCommandApiController;
use App\Http\Controllers\AlarmIngestController;
use App\Http\Controllers\Api\Factory\FactoryDeviceController;

// sanity
Route::get('/ping', function () {
    return response()->json(['ok' => true, 'ts' => now()->toDateTimeString()]);
});

// ====== DEVICE EVENTS (ESP receiver -> Laravel) ======
Route::post('/device/events', [DeviceEventController::class, 'store']);

// kalau kamu juga pakai ingest /alarm (opsional)
Route::post('/alarm', [AlarmIngestController::class, 'ingest']);
// Route::post('/api/factory/ping', [FactoryPingController::class, 'ping']);

// ====== DEVICE COMMANDS (Laravel -> ESP receiver) ======
// pakai SATU set route, SATU controller, param konsisten {deviceId} & {cmdId}
Route::get('/devices/{deviceId}/commands/next', [DeviceCommandApiController::class, 'next']);
Route::post('/devices/{deviceId}/commands/{cmdId}/ack', [DeviceCommandApiController::class, 'ack']);
Route::post('/devices/{deviceId}/commands/{cmdId}/done', [DeviceCommandApiController::class, 'done']);

Route::prefix('factory')->group(function () {
    Route::post('/alarm/open', [FactoryDeviceController::class, 'open']);
    Route::post('/alarm/in-progress', [FactoryDeviceController::class, 'inProgress']);
    // ✅ NEW: polling status
    Route::get('/device/status',     [FactoryDeviceController::class, 'status']);
});
