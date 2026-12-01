<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
require __DIR__.'/admin.php';

Route::get('/', PortfolioController::class)->name('portfolio');

Route::get('/login', function () {
    return view('login');
});