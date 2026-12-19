<?php

use Illuminate\Support\Facades\Route;
use Modules\Loans\Http\Controllers\LoanController;

// Halaman Inertia peminjaman — wajib login session
Route::get('/loans', fn () => inertia('Loans/Index'))
    ->middleware('auth')
    ->name('loans.index');
