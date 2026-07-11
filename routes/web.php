<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SimulationController;
use App\Http\Controllers\SimulasiController;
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

Route::get('/', function () {

    if (!auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->isAdmin()
        ? redirect()->route('admin.factory.machines.index')
        : redirect()->route('factory.machines.index');

})->name('home');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    Route::get('/simulation', [SimulationController::class, 'index'])
    ->name('simulation.index');

    Route::get('/dashboard', function () {

        return auth()->user()->isAdmin()
            ? redirect()->route('admin.factory.machines.index')
            : redirect()->route('factory.machines.index');

    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | FACTORY MACHINE
    |--------------------------------------------------------------------------
    */

    Route::prefix('mesin-pabrik')
        ->name('factory.machines.')
        ->group(function () {

        Route::get('/',
            [FactoryMachineController::class, 'index'])
            ->name('index');

        Route::get('/feed',
            [FactoryMachineController::class, 'feed'])
            ->name('feed');

        Route::get('/{machine}/detail',
            [FactoryMachineController::class, 'detail'])
            ->name('detail');

        Route::put('/{machine}',
            [FactoryMachineController::class, 'update'])
            ->name('update');

        Route::post('/{machine}/close',
            [FactoryMachineController::class, 'close'])
            ->name('close');

    });

    /*
    |--------------------------------------------------------------------------
    | OPERATOR
    |--------------------------------------------------------------------------
    */

    Route::resource('data', ProductionController::class)
        ->only([
            'index',
            'show'
        ]);

    Route::resource('mesin', MachineController::class)
        ->only([
            'index',
            'show'
        ])
        ->parameters([
            'mesin' => 'machine'
        ]);

    Route::delete(
        '/admin/factory/machines/{machine}',
        [FactoryMachineController::class, 'destroy']
    )->name('admin.factory.machines.destroy');

    /*
|--------------------------------------------------------------------------
| SIMULASI MESIN
|--------------------------------------------------------------------------
*/

Route::prefix('simulasi')
    ->name('simulasi.')
    ->group(function () {

        Route::get('/', [SimulasiController::class, 'index'])
            ->name('index');

        Route::get('/realtime', [SimulasiController::class, 'realtime'])
            ->name('realtime');

        Route::post('/start', [SimulasiController::class, 'start'])
            ->name('start');

        Route::post('/pause', [SimulasiController::class, 'pause'])
            ->name('pause');

        Route::post('/reset', [SimulasiController::class, 'reset'])
            ->name('reset');

        Route::post('/alarm', [SimulasiController::class, 'alarm'])
            ->name('alarm');

        Route::post('/reset-alarm', [SimulasiController::class, 'resetAlarm'])
            ->name('resetAlarm');

    });

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile',
        [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile',
        [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile',
        [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | TEKNISI
    |--------------------------------------------------------------------------
    */

    Route::prefix('teknisi')
        ->name('teknisi.')
        ->group(function () {

        Route::get('/laporan-harian',
            [LaporanHarianController::class, 'index'])
            ->name('laporan-harian.index');

        Route::get('/laporan-harian/create',
            [LaporanHarianController::class, 'create'])
            ->name('laporan-harian.create');

        Route::post('/laporan-harian',
            [LaporanHarianController::class, 'store'])
            ->name('laporan-harian.store');

        Route::get('/laporan-harian/{report}',
            [LaporanHarianController::class, 'show'])
            ->name('laporan-harian.show');

        Route::get('/laporan-harian/{report}/edit',
            [LaporanHarianController::class, 'edit'])
            ->name('laporan-harian.edit');

        Route::put('/laporan-harian/{report}',
            [LaporanHarianController::class, 'update'])
            ->name('laporan-harian.update');

        Route::get('/laporan-harian/{report}/print',
            [LaporanHarianController::class, 'print'])
            ->name('laporan-harian.print');

        Route::get('/laporan-harian/{report}/export',
            [LaporanHarianController::class, 'export'])
            ->name('laporan-harian.export');

        Route::delete('/laporan-harian/{report}',
            [LaporanHarianController::class, 'destroy'])
            ->name('laporan-harian.destroy');

        Route::get('/troubleshooting',
            [TroubleshootingController::class, 'index'])
            ->name('troubleshooting.index');

        Route::get('/troubleshooting/create',
            [TroubleshootingController::class, 'create'])
            ->name('troubleshooting.create');

        Route::post('/troubleshooting',
            [TroubleshootingController::class, 'store'])
            ->name('troubleshooting.store');

                    Route::get('/troubleshooting/{log}',
            [TroubleshootingController::class, 'show'])
            ->name('troubleshooting.show');

        Route::get('/troubleshooting/{log}/edit',
            [TroubleshootingController::class, 'edit'])
            ->name('troubleshooting.edit');

        Route::put('/troubleshooting/{log}',
            [TroubleshootingController::class, 'update'])
            ->name('troubleshooting.update');

        Route::get('/troubleshooting/{log}/print',
            [TroubleshootingController::class, 'print'])
            ->name('troubleshooting.print');

        Route::get('/troubleshooting/{log}/json',
            [TroubleshootingController::class, 'showJson'])
            ->name('troubleshooting.json');

        Route::delete('/troubleshooting/{log}',
            [TroubleshootingController::class, 'destroy'])
            ->name('troubleshooting.destroy');

    });

    /*
    |--------------------------------------------------------------------------
    | MAINTENANCE
    |--------------------------------------------------------------------------
    */

    Route::prefix('maintenance')
        ->name('maintenance.')
        ->group(function () {

        Route::get('/laporan-perbaikan-harian',
            [PerbaikanHarianController::class, 'index'])
            ->name('perbaikan-harian.index');

        Route::get('/laporan-perbaikan-harian/create',
            [PerbaikanHarianController::class, 'create'])
            ->name('perbaikan-harian.create');

        Route::post('/laporan-perbaikan-harian',
            [PerbaikanHarianController::class, 'store'])
            ->name('perbaikan-harian.store');

        Route::get('/laporan-perbaikan-harian/{log}',
            [PerbaikanHarianController::class, 'show'])
            ->name('perbaikan-harian.show');

        Route::get('/laporan-perbaikan-harian/{log}/edit',
            [PerbaikanHarianController::class, 'edit'])
            ->name('perbaikan-harian.edit');

        Route::put('/laporan-perbaikan-harian/{log}',
            [PerbaikanHarianController::class, 'update'])
            ->name('perbaikan-harian.update');

        Route::get('/laporan-perbaikan-harian/{log}/print',
            [PerbaikanHarianController::class, 'print'])
            ->name('perbaikan-harian.print');

        Route::get('/laporan-perbaikan-harian/{log}/json',
            [PerbaikanHarianController::class, 'showJson'])
            ->name('perbaikan-harian.json');

        Route::delete('/laporan-perbaikan-harian/{log}',
            [PerbaikanHarianController::class, 'destroy'])
            ->name('perbaikan-harian.destroy');

        Route::get('/laporan-suhu',
            [SuhuMesinController::class, 'index'])
            ->name('suhu.index');

        Route::get('/laporan-suhu/create',
            [SuhuMesinController::class, 'create'])
            ->name('suhu.create');

        Route::post('/laporan-suhu',
            [SuhuMesinController::class, 'store'])
            ->name('suhu.store');

        Route::get('/laporan-suhu/{log}',
            [SuhuMesinController::class, 'show'])
            ->name('suhu.show');

        Route::get('/laporan-suhu/{log}/print',
            [SuhuMesinController::class, 'print'])
            ->name('suhu.print');

        Route::get('/laporan-suhu/{log}/json',
            [SuhuMesinController::class, 'showJson'])
            ->name('suhu.json');

        Route::get('/dashboard-preventive',
            [DashboardPreventiveController::class, 'index'])
            ->name('dashboard.index');

    });

});

/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard',
        [DashboardController::class, 'admin'])
        ->name('dashboard');

    Route::get('/dashboard/feed',
        [DashboardController::class, 'feed'])
        ->name('dashboard.feed');

    Route::prefix('mesin-pabrik')
        ->name('factory.machines.')
        ->group(function () {

        Route::get('/',
            [FactoryMachineController::class, 'index'])
            ->name('index');

        Route::get('/feed',
            [FactoryMachineController::class, 'feed'])
            ->name('feed');

        Route::get('/{machine}/detail',
            [FactoryMachineController::class, 'detail'])
            ->name('detail');

        Route::post('/',
            [FactoryMachineController::class, 'store'])
            ->name('store');

        Route::put('/{machine}',
            [FactoryMachineController::class, 'update'])
            ->name('update');

        Route::post('/{machine}/close',
            [FactoryMachineController::class, 'close'])
            ->name('close');

    });

    Route::get('/andon/machines/{machine}/modal',
        [DashboardController::class, 'machineModal'])
        ->name('andon.machines.modal');

    Route::resource('data', ProductionController::class)
        ->names('data');

    Route::resource('mesin', MachineController::class)
        ->names('mesin')
        ->parameters([
            'mesin' => 'machine'
        ]);

    Route::get('/tickets',
        [TicketController::class, 'index'])
        ->name('tickets.index');

    Route::post('/tickets/{ticket}/take',
        [TicketController::class, 'take'])
        ->name('tickets.take');

    Route::post('/tickets/{ticket}/done',
        [TicketController::class, 'done'])
        ->name('tickets.done');

    Route::post('/machines/{machine}/alarm/on',
        [MachineAlarmController::class, 'on'])
        ->name('machines.alarm.on');

    Route::post('/machines/{machine}/alarm/off',
        [MachineAlarmController::class, 'off'])
        ->name('machines.alarm.off');

});

require __DIR__.'/auth.php';