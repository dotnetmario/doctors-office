<?php

use App\Http\Controllers\AppointmentsController;
use App\Http\Controllers\Doctor\DashboardController;
use App\Http\Controllers\Doctor\DoctorsController;
use App\Http\Controllers\Doctor\PatientsController;
use App\Http\Controllers\OrganizationsController;
use App\Http\Controllers\PatientRecordsController;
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


Route::get('/doctor/{slug}', [DoctorsController::class, 'profile'])->name('doctors.profile');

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

            // patientRecords
            Route::get('/{id}/records', [PatientRecordsController::class, 'patientRecords'])->name('records');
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

            // patient records
            Route::get('/{id}/records', [PatientRecordsController::class, 'appointmentRecords'])->name('records');

        });

        // patient records
        Route::prefix('patient-records')->name('patient-records.')->group(function () {
            Route::get('/', [PatientRecordsController::class, 'index'])->name('index');
            Route::delete('/{id}', [PatientRecordsController::class, 'destroy'])->name('destroy');
            Route::post('/create', [PatientRecordsController::class, 'create'])->name('create');
        });
    });


    Route::get('/files/{path}', function ($path) {
        // dd($path);
        // $fullPath = storage_path('app/public/' . $path);

        // //////////////////////////////////////////
        // ============== Test files ================
        // //////////////////////////////////////////
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        // ['pdf', 'jpg', 'docx'];
        if ($ext == 'jpg') {
            $fullPath = storage_path('app/public/patient_records/test_record_image.jpg');
        } else if ($ext == 'pdf') {
            $fullPath = storage_path('app/public/patient_records/test_record_pdf.pdf');
        } else if ($ext == 'docx') {
            $fullPath = storage_path('app/public/patient_records/test_record_docx.docx');
        }
        // dd($ext, $fullPath);
        // //////////////////////////////////////////
        // //////////////////////////////////////////

        if (!file_exists($fullPath)) {
            abort(404);
        }

        return response()->file($fullPath, [
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    })->where('path', '.*')->name('servefile');

    Route::get('/download/{path}', function ($path) {
        // $fullPath = storage_path('app/public/' . $path);
        // dd('here');

        // //////////////////////////////////////////
        // ============== Test files ================
        // //////////////////////////////////////////
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        // ['pdf', 'jpg', 'docx'];
        if ($ext == 'jpg') {
            $fullPath = storage_path('app/public/patient_records/test_record_image.jpg');
        } else if ($ext == 'pdf') {
            $fullPath = storage_path('app/public/patient_records/test_record_pdf.pdf');
        } else if ($ext == 'docx') {
            $fullPath = storage_path('app/public/patient_records/test_record_docx.docx');
        }
        // dd($ext, $fullPath);
        // //////////////////////////////////////////
        // //////////////////////////////////////////

        if (!file_exists($fullPath)) {
            abort(404);
        }

        return response()->download($fullPath);
    })->where('path', '.*')->name('downloadfile');
});


