<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ClothingTypeController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\PaymentController;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
});

// Midtrans webhook notification 
Route::post('midtrans/notification', [PaymentController::class, 'notification'])->name('midtrans.notification');

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('customers', CustomerController::class)->only(['index', 'create', 'store', 'show']);
    Route::resource('clothing-types', ClothingTypeController::class);
    Route::get('transactions/data', [TransactionController::class, 'data'])->name('transactions.data');
    Route::patch('transactions/{transaction}/status', [TransactionController::class, 'updateStatus'])->name('transactions.updateStatus');
    Route::resource('transactions', TransactionController::class)->only(['index', 'create', 'store', 'show']);

    Route::get('transactions/{transaction}/payment', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('transactions/{transaction}/payment/snap', [PaymentController::class, 'snap'])->name('payments.snap');
    Route::post('transactions/{transaction}/payment/verify', [PaymentController::class, 'verify'])->name('payments.verify');
    Route::get('transactions/{transaction}/receipt/pdf', [TransactionController::class, 'receiptPdf'])->name('transactions.receipt.pdf');

    // Admin only
    Route::middleware('admin')->group(function () {
        Route::resource('customers', CustomerController::class)->only(['edit', 'update', 'destroy']);
        Route::get('register', [RegisterController::class, 'create'])->name('register');
        Route::post('register', [RegisterController::class, 'store']);
        Route::get('users/{user}/edit', [RegisterController::class, 'edit'])->name('users.edit');
        Route::put('users/{user}', [RegisterController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [RegisterController::class, 'destroy'])->name('users.destroy');
        Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('admin.activity-logs.index');
        Route::get('activity-logs/data', [ActivityLogController::class, 'data'])->name('admin.activity-logs.data');
        Route::get('activity-logs/{activityLog}', [ActivityLogController::class, 'show'])
            ->whereNumber('activityLog')
            ->name('admin.activity-logs.show');
    });
});
