<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

// ==============================
// Halaman Utama
// ==============================
Route::get('/', function () {
    return view('welcome');
});

// ==============================
// Redirect Dashboard Berdasarkan Role
// ==============================
Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    return match ($role) {
        'admin' => redirect()->route('admin.dashboard'),
        'pegawai'  => redirect()->route('pegawai.dashboard'),
        'pelanggan' => redirect()->route('pelanggan.dashboard'),
        default => abort(403, 'Role tidak dikenal'),
    };

})->middleware(['auth'])->name('dashboard');

// ==============================
// PROFILE USER (SEMUA ROLE)
// ==============================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==============================
// ADMIN AREA
// ==============================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [UserManagementController::class, 'index'])
            ->name('dashboard');

        Route::resource('users', UserManagementController::class);

        Route::patch('/users/{user}/role', [UserManagementController::class, 'updateRole'])
            ->name('users.updateRole');


        Route::resource('pegawai', PegawaiController::class);
        Route::resource('nilai', NilaiController::class);

    });


// ==============================
// pegawai AREA
// ==============================
Route::middleware(['auth','role:pegawai'])->group(function () {
    Route::get('/dashboard/pegawai', function () {
        return view('dashboard.pegawai');
    })->name('pegawai.dashboard');
});

// ==============================
// pelanggan AREA
// ==============================
Route::middleware(['auth','role:pelanggan'])->group(function () {
    Route::get('/dashboard/pelanggan', function () {
        return view('dashboard.pelanggan');
    })->name('pelanggan.dashboard');
});

require __DIR__.'/auth.php';