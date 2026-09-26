<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ClothingTypeController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return redirect()->route('transactions.index');
});

Route::resource('customers', CustomerController::class);
Route::resource('clothing-types', ClothingTypeController::class);
Route::resource('transactions', TransactionController::class)->only(['index', 'create', 'store', 'show']);

Route::get('transactions/{transaction}/payment', [PaymentController::class, 'create'])->name('payments.create');
Route::post('transactions/{transaction}/payment', [PaymentController::class, 'store'])->name('payments.store');

