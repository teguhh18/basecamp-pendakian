<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KolomPendakiController;
use App\Http\Controllers\Admin\MasterBarangBawaanController;
use App\Http\Controllers\Admin\PendakianController as AdminPendakianController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TrashController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Penjaga\DashboardController as PenjagaDashboardController;
use App\Http\Controllers\Penjaga\PendakianController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Redirect root to login or dashboard based on auth status
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('penjaga.dashboard');
    }
    return redirect()->route('login');
});

// Redirect /dashboard based on role
Route::get('/dashboard', function () {
    return auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('penjaga.dashboard');
})->middleware(['auth'])->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==========================================
// ADMIN ROUTES
// ==========================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Pendakian Management (Admin)
    Route::get('pendakian', [AdminPendakianController::class, 'index'])->name('pendakian.index');
    Route::get('pendakian/create', [AdminPendakianController::class, 'create'])->name('pendakian.create');
    Route::post('pendakian', [AdminPendakianController::class, 'store'])->name('pendakian.store');
    Route::get('pendakian/{pendakian}', [AdminPendakianController::class, 'show'])->name('pendakian.show');
    Route::post('pendakian/{pendakian}/checkout', [AdminPendakianController::class, 'checkout'])->name('pendakian.checkout');

    // Master Data: Kolom Pendaki
    Route::resource('kolom-pendaki', KolomPendakiController::class);
    Route::patch('kolom-pendaki/{kolom_pendaki}/toggle', [KolomPendakiController::class, 'toggleActive'])->name('kolom-pendaki.toggle');

    // Master Data: Barang Bawaan
    Route::resource('master-barang', MasterBarangBawaanController::class);
    Route::patch('master-barang/{master_barang}/toggle', [MasterBarangBawaanController::class, 'toggleActive'])->name('master-barang.toggle');

    // Trash
    Route::get('trash', [TrashController::class, 'index'])->name('trash.index');
    Route::post('trash/{model}/{id}/restore', [TrashController::class, 'restore'])->name('trash.restore');
    Route::delete('trash/{model}/{id}', [TrashController::class, 'forceDelete'])->name('trash.forceDelete');

    // Activity Log
    Route::get('activity-log', [ActivityLogController::class, 'index'])->name('activity-log.index');

    // User Management
    Route::resource('users', UserController::class)->except(['show']);
    Route::put('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.resetPassword');

    // Settings
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});

// ==========================================
// PENJAGA ROUTES
// ==========================================
Route::middleware(['auth', 'penjaga'])->prefix('penjaga')->name('penjaga.')->group(function () {
    Route::get('/dashboard', [PenjagaDashboardController::class, 'index'])->name('dashboard');

    // Pendakian
    Route::get('pendakian/create', [PendakianController::class, 'create'])->name('pendakian.create');
    Route::post('pendakian', [PendakianController::class, 'store'])->name('pendakian.store');
    Route::get('pendakian/{pendakian}', [PendakianController::class, 'show'])->name('pendakian.show');
    Route::post('pendakian/{pendakian}/checkout', [PendakianController::class, 'checkout'])->name('pendakian.checkout');
});

require __DIR__.'/auth.php';
