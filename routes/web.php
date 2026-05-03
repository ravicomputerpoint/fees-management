<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\BusFeesController;
use App\Http\Controllers\BusPaymentController;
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

Route::resource('/bus-payments',BusPaymentController::class);

Route::get('/get-payments/{student}', [PaymentController::class, 'getPayments']);

Route::get('/get-bus-payments/{student}', [BusPaymentController::class, 'getPayments']);

Route::get('/get-reports', [PaymentController::class, 'getReports'])
    ->name('get.reports');

Route::get('/get-bus-reports', [BusPaymentController::class, 'getReports'])
    ->name('get.bus.reports');

Route::get('/print-reports/{academic_id}/{grade_id}', [PaymentController::class, 'printReports']);

Route::get('/print-bus-reports/{academic_id}/{grade_id}', [BusPaymentController::class, 'printReports']);

Route::resource('bus-fees',BusFeesController::class);