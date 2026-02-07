<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\MachineController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\Admin\MachineAlarmController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| - Operator: /dashboard + read-only produksi/mesin
| - Admin: prefix /admin + full access + tickets + alarm manual ON/OFF
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (!auth()->check()) return redirect()->route('login');

    return auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('dashboard');
});

// =====================
// AUTHENTICATED ROUTES (ADMIN + OPERATOR)
// =====================
Route::middleware(['auth'])->group(function () {

    // Operator dashboard (admin juga bisa akses, tapi home diarahkan ke admin.dashboard)
    Route::get('/dashboard', [DashboardController::class, 'operator'])->name('dashboard');

    // OPERATOR: Data Produksi READ ONLY
    Route::resource('data', ProductionController::class)
        ->only(['index', 'show']);

    // OPERATOR: Mesin READ ONLY (return JSON di show)
    Route::resource('mesin', MachineController::class)
        ->only(['index', 'show'])
        ->parameters(['mesin' => 'machine']); // {machine}

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =====================
// ADMIN ONLY ROUTES (FULL ACCESS)
// =====================
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Admin dashboard
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        // ADMIN: FULL CRUD Data Produksi
        Route::resource('data', ProductionController::class)->names('data');

        // ADMIN: FULL CRUD Master Mesin
        Route::resource('mesin', MachineController::class)
            ->names('mesin')
            ->parameters(['mesin' => 'machine']);

        // Tickets
        Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
        Route::post('/tickets/{ticket}/take', [TicketController::class, 'take'])->name('tickets.take');
        Route::post('/tickets/{ticket}/done', [TicketController::class, 'done'])->name('tickets.done');

        // Manual alarm control -> send command to receiver
        Route::post('/machines/{machine}/alarm/on',  [MachineAlarmController::class, 'on'])
            ->name('machines.alarm.on');

        Route::post('/machines/{machine}/alarm/off', [MachineAlarmController::class, 'off'])
            ->name('machines.alarm.off');
    });

require __DIR__ . '/auth.php';
