<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use Modules\Loans\Http\Controllers\LoanController;

// Auth API — register, login, logout dengan token Sanctum
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('api.auth.register');
    Route::post('/login',    [AuthController::class, 'login'])->name('api.auth.login');
    Route::post('/logout',   [AuthController::class, 'logout'])->middleware('auth:sanctum')->name('api.auth.logout');
    Route::get('/me',        [AuthController::class, 'me'])->middleware('auth:sanctum')->name('api.auth.me');
});

// Loans API — wajib login dengan token Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/loans',          [LoanController::class, 'index'])->name('loans.api.index');
    Route::post('/loans',         [LoanController::class, 'store'])->name('loans.api.store');
    Route::post('/loans/{loan}',  [LoanController::class, 'update'])->name('loans.api.update');
    Route::delete('/loans/{loan}',[LoanController::class, 'destroy'])->name('loans.api.destroy');
});
