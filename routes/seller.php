<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Seller\SellerController;
use Illuminate\Support\Facades\Route;

Route::middleware(['seller'])->group(function () {
    Route::get('/seller/dashboard', [SellerController::class, 'index']);
});