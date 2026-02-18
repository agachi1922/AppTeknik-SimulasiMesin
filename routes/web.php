<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\MachineController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\Admin\MachineAlarmController;
use App\Http\Controllers\Teknisi\LaporanHarianController;
use App\Http\Controllers\Teknisi\TroubleshootingController;
use App\Http\Controllers\Maintenance\PerbaikanHarianController;
use App\Http\Controllers\Maintenance\SuhuMesinController;
use App\Http\Controllers\Maintenance\DashboardPreventiveController;
use App\Http\Controllers\Factory\FactoryMachineController;
use App\Http\Controllers\Factory\RfidCardController;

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

Route::get('/admin/factory/machines/{machine}/detail', [FactoryMachineController::class, 'detail'])
    ->name('admin.factory.machines.detail');

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {

  Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->name('dashboard');

  Route::prefix('mesin-pabrik')->name('factory.machines.')->group(function () {
    Route::get('/', [FactoryMachineController::class, 'index'])->name('index');
    Route::get('/feed', [FactoryMachineController::class, 'feed'])->name('feed');

    // JSON detail untuk modal
    Route::get('/{machine}/detail', [FactoryMachineController::class, 'detail'])->name('detail');

    // UPDATE dari modal (AJAX)
    Route::put('/{machine}', [FactoryMachineController::class, 'update'])->name('update');

    // CLOSE
    Route::post('/{machine}/close', [FactoryMachineController::class, 'close'])->name('close');
  });

});

Route::prefix('admin')
  ->name('admin.')
  ->middleware(['auth'])
  ->group(function () {

    Route::prefix('mesin-pabrik')
      ->name('factory.machines.')
      ->group(function () {

        Route::get('/', [FactoryMachineController::class, 'index'])->name('index');
        Route::get('/feed', [FactoryMachineController::class, 'feed'])->name('feed');
        Route::get('/{machine}/detail', [FactoryMachineController::class, 'detail'])->name('detail');

        // ✅ INI YANG KURANG
        Route::post('/', [FactoryMachineController::class, 'store'])->name('store');

        Route::put('/{machine}', [FactoryMachineController::class, 'update'])->name('update');
        Route::post('/{machine}/close', [FactoryMachineController::class, 'close'])->name('close');
      });
  });

// =====================
// AUTHENTICATED ROUTES (ADMIN + OPERATOR)
// =====================
Route::middleware(['auth'])->group(function () {

    // Operator dashboard (admin juga bisa akses, tapi home diarahkan ke admin.dashboard)
    Route::get('/dashboard', [DashboardController::class, 'operator'])->name('dashboard');
    Route::get('/admin/dashboard/feed', [AdminDashboardController::class, 'feed'])
        ->name('admin.dashboard.feed');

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


Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    // ✅ feed auto refresh
    Route::get('/dashboard/feed', [DashboardController::class, 'feed'])->name('dashboard.feed');

    // ✅ modal detail (HTML partial via JSON)
    Route::get('/andon/machines/{machine}/modal', [DashboardController::class, 'machineModal'])
        ->name('andon.machines.modal');
});

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/feed', [DashboardController::class, 'feed'])->name('dashboard.feed');

    // ✅ endpoint untuk isi modal detail (HTML partial)
    Route::get('/andon/machines/{machine}/modal', [DashboardController::class, 'machineModal'])
        ->name('andon.machines.modal');

    // manual alarm
    Route::post('/machines/{machine}/alarm/on',  [MachineAlarmController::class, 'on'])->name('machines.alarm.on');
    Route::post('/machines/{machine}/alarm/off', [MachineAlarmController::class, 'off'])->name('machines.alarm.off');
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

        // Factory Machines
        Route::get('/mesin-pabrik', [FactoryMachineController::class, 'index'])->name('factory.machines.index');
        Route::get('/mesin-pabrik/feed', [FactoryMachineController::class, 'feed'])->name('factory.machines.feed');
        Route::get('/mesin-pabrik/{machine}', [FactoryMachineController::class, 'show'])->name('factory.machines.show');
        Route::post('/mesin-pabrik/{machine}/close', [FactoryMachineController::class, 'close'])->name('factory.machines.close');
        
        // RFID Cards
        Route::resource('rfid-cards', RfidCardController::class)->names('rfid-cards');

});


    // ======= TEKNISI =======
    Route::prefix('teknisi')->name('teknisi.')->group(function () {

      Route::get('/laporan-harian', [LaporanHarianController::class, 'index'])
        ->name('laporan-harian.index');
      Route::get('/laporan-harian/create', [LaporanHarianController::class, 'create'])
        ->name('laporan-harian.create');
      Route::post('/laporan-harian', [LaporanHarianController::class, 'store'])
        ->name('laporan-harian.store');
      Route::get('/laporan-harian/{report}', [LaporanHarianController::class, 'show'])
        ->name('laporan-harian.show');
      Route::get('/laporan-harian/{report}/edit', [LaporanHarianController::class, 'edit'])
        ->name('laporan-harian.edit');
      Route::put('/laporan-harian/{report}', [LaporanHarianController::class, 'update'])
        ->name('laporan-harian.update');
      Route::get('/laporan-harian/{report}/print', [LaporanHarianController::class, 'print'])
      ->name('laporan-harian.print');
      Route::get('/teknisi/laporan-harian/{report}/export', [\App\Http\Controllers\Teknisi\LaporanHarianController::class, 'export'])
      ->name('teknisi.laporan-harian.export');

      Route::get('/troubleshooting', [TroubleshootingController::class, 'index'])
        ->name('troubleshooting.index');
      Route::get('/troubleshooting/create', [TroubleshootingController::class, 'create'])
        ->name('troubleshooting.create');
      Route::post('/troubleshooting', [TroubleshootingController::class, 'store'])
        ->name('troubleshooting.store');
      Route::get('/troubleshooting/{log}', [TroubleshootingController::class, 'show'])
        ->name('troubleshooting.show');
      Route::get('/troubleshooting/{log}/edit', [TroubleshootingController::class, 'edit'])
        ->name('troubleshooting.edit');
      Route::put('/troubleshooting/{log}', [TroubleshootingController::class, 'update'])
        ->name('troubleshooting.update');
      Route::get('/troubleshooting/{log}/print', [TroubleshootingController::class, 'print'])
        ->name('troubleshooting.print');
        Route::get('/troubleshooting/{log}/json',
            [TroubleshootingController::class, 'showJson']
        )->name('troubleshooting.json');

    });


    // ======= MAINTENANCE =======
    Route::prefix('maintenance')->name('maintenance.')->group(function () {

      Route::get('/laporan-perbaikan-harian', [PerbaikanHarianController::class, 'index'])
        ->name('perbaikan-harian.index');
      Route::get('/laporan-perbaikan-harian/create', [PerbaikanHarianController::class, 'create'])
        ->name('perbaikan-harian.create');
      Route::post('/laporan-perbaikan-harian', [PerbaikanHarianController::class, 'store'])
        ->name('perbaikan-harian.store');
      Route::get('/laporan-perbaikan-harian/{log}', [PerbaikanHarianController::class, 'show'])
        ->name('perbaikan-harian.show');
      Route::get('/laporan-perbaikan-harian/{log}/edit', [PerbaikanHarianController::class, 'edit'])
        ->name('perbaikan-harian.edit');
      Route::put('/laporan-perbaikan-harian/{log}', [PerbaikanHarianController::class, 'update'])
        ->name('perbaikan-harian.update');
      Route::get('/laporan-perbaikan-harian/{log}/print', [PerbaikanHarianController::class, 'print'])
        ->name('perbaikan-harian.print');
      Route::get('/laporan-perbaikan-harian/{log}/json', [PerbaikanHarianController::class, 'showJson'])
        ->name('perbaikan-harian.json');

      Route::get('/laporan-suhu', [SuhuMesinController::class, 'index'])
        ->name('suhu.index');
      Route::get('/laporan-suhu/create', [SuhuMesinController::class, 'create'])
        ->name('suhu.create');
      Route::post('/laporan-suhu', [SuhuMesinController::class, 'store'])
        ->name('suhu.store');
      Route::get('/laporan-suhu/{log}', [SuhuMesinController::class, 'show'])
        ->name('suhu.show');
      Route::get('/laporan-suhu/{log}/print', [SuhuMesinController::class, 'print'])
        ->name('suhu.print');
      Route::get('/laporan-suhu', [SuhuMesinController::class, 'index'])->name('suhu.index');
      Route::post('/laporan-suhu', [SuhuMesinController::class, 'store'])->name('suhu.store');

      Route::get('/dashboard-preventive', [DashboardPreventiveController::class, 'index'])
        ->name('dashboard.index');
    });


require __DIR__ . '/auth.php';
