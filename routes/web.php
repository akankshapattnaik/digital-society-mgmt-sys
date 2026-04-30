<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\SocietyController;
use App\Http\Controllers\Admin\TowerController;
use App\Http\Controllers\Admin\WingController;
use App\Http\Controllers\Admin\FlatController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Authenticated User Dashboard
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN PANEL (IMPORTANT)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Society Module
    Route::resource('society', SocietyController::class);

    // Future modules
    Route::resource('tower', TowerController::class);
    Route::resource('wing', WingController::class);
    Route::resource('flat', FlatController::class);
});

/*
|--------------------------------------------------------------------------
| Resident Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:resident'])->group(function () {
    Route::get('/resident-dashboard', [DashboardController::class, 'residentDashboard'])->name('resident.dashboard');
});

/*
|--------------------------------------------------------------------------
| Security Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:security'])->group(function () {
    Route::get('/security-dashboard', [DashboardController::class, 'securityDashboard'])->name('security.dashboard');
});

require __DIR__.'/auth.php';