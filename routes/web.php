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
// Action	    Route name
// List	        patients.index
// Create form	patients.create
// Store	    patients.store
// Show	        patients.show
// Edit form	patients.edit
// Update	    patients.update
// Delete	    patients.destroy


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/patients', [PatientsController::class, 'index'])->name('patients.index');
    Route::post('/patients/create', [PatientsController::class, 'create'])->name('patients.create');
    Route::post('/patients/{id}/edit', [PatientsController::class, 'update'])->name('patients.update');


    Route::patch('/patients/{id}/archive', [PatientsController::class, 'archive'])->name('patients.archive');
    Route::patch('/patients/{id}/restore', [PatientsController::class, 'restore'])->name('patients.restore');
    Route::delete('/patients/{id}', [PatientsController::class, 'destroy'])->name('patients.destroy');


    // Route::get('/patients/create', [PatientController::class, 'create'])->name('patients.create');
    // Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');
    // Route::get('/patients/{id}/edit', [PatientController::class, 'edit'])->name('patients.edit');
    // Route::put('/patients/{id}', [PatientController::class, 'update'])->name('patients.update');
});


