<?php

use App\Http\Controllers\AppointmentsController;
use App\Http\Controllers\Doctor\DashboardController;
use App\Http\Controllers\Doctor\PatientsController;
use App\Http\Controllers\OrganizationsController;
use App\Http\Middleware\EnsureActiveOrganization;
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
    // organizations
    Route::prefix('organizations')->name('organizations.')->group(function () {
        Route::get('/', [OrganizationsController::class, 'index'])->name('index');
        // choose organization
        Route::post('/choose', [OrganizationsController::class, 'choose'])->name('choose');
        Route::post('/switch', [OrganizationsController::class, 'switch'])->name('switch');
    });


    Route::middleware([EnsureActiveOrganization::class])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // patients
        Route::prefix('patients')->name('patients.')->group(function () {
            Route::get('/', [PatientsController::class, 'index'])->name('index');
            Route::post('/create', [PatientsController::class, 'create'])->name('create');
            Route::post('/{id}/edit', [PatientsController::class, 'update'])->name('update');
            Route::delete('/{id}', [PatientsController::class, 'destroy'])->name('destroy');
            Route::get('/search', [PatientsController::class, 'search'])->name('search');
        });

        // appointments
        Route::prefix('appointments')->name('appointments.')->group(function () {
            Route::get('/', [AppointmentsController::class, 'index'])->name('index');
            Route::post('/create', [AppointmentsController::class, 'create'])->name('create');

            Route::post('/{appointment}/edit', [AppointmentsController::class, 'update'])->name('update');


            Route::delete('/{id}', [AppointmentsController::class, 'destroy'])->name('destroy');
            // calendar routes
            Route::get('/calendar', [AppointmentsController::class, 'calendar'])->name('calendar');
            Route::get('/{patient_id}/history', [AppointmentsController::class, 'history'])->name('history');
            Route::patch('/{id}/reschedule', [AppointmentsController::class, 'reschedule'])->name('reschedule');
        });
    });
});


