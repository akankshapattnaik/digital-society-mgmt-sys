<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin-dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin-users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/admin-reports', [AdminController::class, 'reports'])->name('admin.reports');
});

// Resident Routes
Route::middleware(['auth', 'role:resident'])->group(function () {
    Route::get('/resident-dashboard', [DashboardController::class, 'residentDashboard'])->name('resident.dashboard');
});

// Security Routes
Route::middleware(['auth', 'role:security'])->group(function () {
    Route::get('/security-dashboard', [DashboardController::class, 'securityDashboard'])->name('security.dashboard');
});

require __DIR__.'/auth.php';

