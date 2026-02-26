<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\OrderController;

// Rutas para Customers
Route::apiResource('customers', CustomerController::class);

// Rutas para Orders
Route::apiResource('orders', OrderController::class);