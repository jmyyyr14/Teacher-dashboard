<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\LeaderboardApiController;

// Route testing sebelumnya
Route::get('/halo', function () {
    return response()->json(['pesan' => 'Halo dari API Laravel 12 🎉']);
});
Route::get('/materi', [MateriController::class, 'apiIndex']);

// ======= API untuk menerima leaderboard dari Flutter =======
Route::post('/leaderboard', [LeaderboardApiController::class, 'store']);
// Endpoint API untuk Flutter, misal: http://192.168.1.7:8000/api/leaderboard
Route::get('/leaderboard', [LeaderboardController::class, 'apiIndex']);
