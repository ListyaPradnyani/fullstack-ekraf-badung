<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PublicUmkmController;
use App\Http\Controllers\UmkmController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');

// Form pendaftaran UMKM di landing page
Route::post('/umkm/daftar', [PublicUmkmController::class, 'store'])->middleware('throttle:20,1')->name('umkm.daftar');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', fn () => redirect()->route(auth()->user()->homeRouteName()))
        ->name('dashboard');

    // Form & Detail UMKM Directory (pelaku usaha: data sendiri, admin: semua)
    Route::resource('umkm', UmkmController::class);
    Route::get('/berkas/{file}', [FileController::class, 'show'])->name('files.show');

    // Kalender Agenda Internal (Sekretaris/Ibu, Tim, Admin - wajib login dulu)
    Route::middleware('internal')->group(function () {
        Route::resource('agenda', AgendaController::class);
    });

    // Panel Admin
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/umkm', [AdminController::class, 'umkm'])->name('umkm.index');
        Route::get('/umkm/export', [AdminController::class, 'export'])->name('umkm.export');
        Route::post('/umkm/bulk', [AdminController::class, 'bulk'])->name('umkm.bulk');

        // Redirect rute agenda lama agar tetap kompatibel
        Route::get('/agenda', fn () => redirect()->route('agenda.index'))->name('agenda.index');

        // CRUD Pengguna lengkap
        Route::get('/users', [AdminUserController::class, 'index'])->name('users');
        Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}', [AdminUserController::class, 'updateRole'])->name('users.role');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    });
});
