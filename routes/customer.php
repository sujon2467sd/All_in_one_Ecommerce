<?php

use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware(['customer'])->group(function () {
    Route::get('/customer/dashboard', [CustomerController::class, 'index']);
});