<?php

use Illuminate\Support\Facades\Route;
use Modules\Books\Http\Controllers\BookController;

// Endpoint publik: lihat sampul buku (tidak perlu login)
Route::get('/api/books/{book}/cover', [BookController::class, 'cover'])
    ->name('books.cover');

// API: lihat daftar buku dalam format JSON (tanpa login)
Route::get('/api/books', [BookController::class, 'apiIndex'])
    ->name('books.api.index');

// Lihat daftar buku — boleh tanpa login (guest dapat akses)
Route::get('/books', [BookController::class, 'index'])
    ->name('books.index');

// Tambah, ubah, hapus buku — wajib login (session atau token) + role admin
Route::middleware(['auth:sanctum,web', 'role:admin'])->group(function () {
    Route::post('/books', [BookController::class, 'store'])
        ->name('books.store');
    Route::post('/books/{book}', [BookController::class, 'update'])
        ->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])
        ->name('books.destroy');
});
