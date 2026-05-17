<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;

Route::get('/', function () {
    return redirect()->route('customers.index'); // ← ini yang diperbaiki
});

// Route resource customers
Route::resource('customers', CustomerController::class);
