<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ClothingTypeController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PublicTrackingController;

// Public Landing Page (website statis interaktif pengenalan Laundry-Pos)
Route::view('/', 'landing')->name('landing');

// Alias singkat ke portal pelacakan pelanggan
Route::redirect('lacak', '/tracking');
Route::redirect('cek', '/tracking');

// Public Customer Tracking Portal (terpisah dari mesin kasir, read-only tanpa login)
Route::prefix('tracking')->middleware('throttle:60,1')->group(function () {
    Route::get('/', [PublicTrackingController::class, 'index'])->name('tracking.index');
    Route::post('/', [PublicTrackingController::class, 'search'])->name('tracking.search');
    Route::get('{transactionNumber}/receipt/pdf', [PublicTrackingController::class, 'receiptPdf'])
        ->where('transactionNumber', '[A-Za-z0-9_-]+')
        ->name('tracking.receipt.pdf');
});

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->middleware('throttle:30,1')->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:20,1');
});

// Midtrans webhook notification 
Route::post('midtrans/notification', [PaymentController::class, 'notification'])->name('midtrans.notification');

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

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
