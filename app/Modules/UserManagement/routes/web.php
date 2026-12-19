<?php
use Illuminate\Support\Facades\Route;
use Modules\UserManagement\Http\Controllers\UserController;
Route::middleware(['auth','role:admin'])->prefix('users')->group(function(){ Route::get('/',[UserController::class,'index']); Route::post('/',[UserController::class,'store']); Route::put('/{user}',[UserController::class,'update']); Route::delete('/{user}',[UserController::class,'destroy']); });
