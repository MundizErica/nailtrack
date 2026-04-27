<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {

    // Services
    Route::resource('services', ServiceController::class)
        ->except(['show']);

    // Appointments
    Route::resource('appointments', AppointmentController::class)
        ->only(['index', 'create', 'store', 'destroy']);

    // Payments
    Route::get('/payments', [PaymentController::class, 'index'])
        ->name('payments.index');
    Route::patch('/payments/{payment}/paid',
        [PaymentController::class, 'markPaid'])->name('payments.markPaid');
    Route::patch('/payments/{payment}/unpaid',
        [PaymentController::class, 'markUnpaid'])->name('payments.markUnpaid');

});
