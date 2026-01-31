<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentUiController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ReportController;
Route::get('/', function () {
    return 'OK - web routes loaded';
});

Route::get('/payments/create', [PaymentUiController::class, 'create'])->name('payments.create');
Route::post('/payments', [PaymentUiController::class, 'store'])->name('payments.store');
Route::get('/payments/{payment}', [PaymentUiController::class, 'show'])->name('payments.show');
Route::resource('patients', PatientController::class)->except(['show']);
Route::resource('appointments', AppointmentController::class)->except(['show']);
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');