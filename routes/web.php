<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/customers');
})->name('home');

// Customers
Route::get('/customers', function () {
    return view('customers.index');
})->name('customers.list');

Route::get('/customers/create', function () {
    return view('customers.form');
})->name('customers.create');

Route::get('/customers/{id}/edit', function ($id) {
    return view('customers.form', compact('id'));
})->name('customers.edit');

// Orders
Route::get('/orders', function () {
    return view('orders.index');
})->name('orders.list');

Route::get('/orders/create', function () {
    return view('orders.form');
})->name('orders.create');

Route::get('/orders/{id}/edit', function ($id) {
    return view('orders.form', compact('id'));
})->name('orders.edit');