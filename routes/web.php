<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KelasController;

// Route yang cuma bisa diakses kalau sudah login
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Materi (CRUD Admin)
    Route::resource('/admin/materi', MateriController::class)->names([
        'index' => 'materi.index',
        'create' => 'materi.create',
        'store' => 'materi.store',
        'show' => 'materi.show',
        'edit' => 'materi.edit',
        'update' => 'materi.update',
        'destroy' => 'materi.destroy',
    ]);

    Route::resource('/admin/kelas', KelasController::class)->names([
        'index' => 'kelas.index',
        'create' => 'kelas.create',
        'store' => 'kelas.store',
        'show' => 'kelas.show',
        'edit' => 'kelas.edit',
        'update' => 'kelas.update',
        'destroy' => 'kelas.destroy',
    ]);

    // Leaderboard (CRUD)
    Route::get('/admin/leaderboard/export', [LeaderboardController::class, 'export'])->name('leaderboard.export');
    Route::resource('/admin/leaderboard', LeaderboardController::class)->names([
        'index' => 'leaderboard.index',
        'create' => 'leaderboard.create',
        'store' => 'leaderboard.store',
        'show' => 'leaderboard.show',
        'edit' => 'leaderboard.edit',
        'update' => 'leaderboard.update',
        'destroy' => 'leaderboard.destroy',
    ]);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Route login & register (cuma bisa diakses kalau belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Default redirect ke login kalau root diakses
Route::get('/', function () {
    return redirect()->route('login');
});
