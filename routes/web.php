<?php

use App\Http\Controllers\Doctor\DashboardController;
use App\Http\Controllers\Doctor\PatientsController;
use Illuminate\Support\Facades\Route;



Route::get('/terms', function () {
    return '<h1>Terms of service</h1>';
})->name('terms_of_service');
Route::get('/privacy', function () {
    return '<h1>Privacy policy</h1>';
})->name('privacy_policy');




Route::get('/', function () {
    return view('landingpage');
});



Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/patients', [PatientsController::class, 'index'])->name('patients');

});


