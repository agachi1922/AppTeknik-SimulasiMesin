<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\MachineController;

Route::get('/', function () {
    if (!auth()->check()) return redirect()->route('login');

    return auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('dashboard');
});

// =====================
// AUTHENTICATED ROUTES
// =====================
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'operator'])->name('dashboard');

    // Production Data (CRUD)
    Route::resource('data', ProductionController::class)
        ->names('data')
        ->parameters(['data' => 'data']); // konsisten: route('data.edit', $data)

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =====================
// ADMIN ONLY ROUTES
// =====================
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->name('admin.dashboard');

    Route::resource('admin/mesin', MachineController::class)
        ->names('admin.mesin')
        ->parameters(['mesin' => 'machine']);
});


// Auth routes (Breeze)
require __DIR__ . '/auth.php';
