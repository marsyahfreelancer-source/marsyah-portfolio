<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

Route::get('/', [PortfolioController::class, 'index']);

#Route::get('/dashboard', function () {
    #return view('dashboard');
#});