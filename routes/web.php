<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('/grades',GradeController::class);

Route::resource('/academics',AcademicController::class);

Route::resource('/students',StudentController::class);

Route::resource('/payments',PaymentController::class);

Route::get('/get-payments/{student}', [PaymentController::class, 'getPayments']);

Route::get('/get-payments/report', [PaymentController::class, 'getPaymentsReport'])
    ->name('payments.report');