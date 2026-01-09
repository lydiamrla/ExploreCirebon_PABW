<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DestinasiController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\Settings\ProfileController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/destinasi', [DestinasiController::class, 'index']);
Route::get('/destinasi/{id}', [DestinasiController::class, 'show']);

Route::middleware(['auth:sanctum'])->group(function () {
    
    Route::get('/user', function (Request $request) {
        
        return $request->user();
    });
    Route::middleware('auth:sanctum')->post('/ulasan', [UlasanController::class, 'storeUlasan']);
    Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');

    Route::get('/settings/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/settings/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::post('/logout', [AuthController::class, 'logout']);
});