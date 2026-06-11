<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;

// Public routes (tanpa auth)
Route::post('register', [AuthController::class, 'register']);
Route::post('login',    [AuthController::class, 'login']);

// Protected routes (wajib login)
Route::middleware('auth:sanctum')->group(function () {

    // Semua method kecuali delete — bisa diakses semua user
    Route::apiResource('produks', ProdukController::class)
        ->except(['destroy']);

    // Delete hanya bisa dilakukan oleh admin
    Route::delete('produks/{produk}', [ProdukController::class, 'destroy'])
        ->middleware('role:admin');
});