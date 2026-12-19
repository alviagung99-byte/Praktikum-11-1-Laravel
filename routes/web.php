<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => inertia('Dashboard'))->middleware('auth');

require base_path('app/Modules/Books/routes/web.php');
require base_path('app/Modules/Loans/routes/web.php');
require base_path('app/Modules/UserManagement/routes/web.php');
