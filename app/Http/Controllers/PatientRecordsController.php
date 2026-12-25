<?php

namespace App\Http\Controllers;

use App\Models\PatientRecord;
use App\Models\PracticePatient;
use Illuminate\Http\Request;

use App\Models\Appointment;

class PatientRecordsController extends Controller
{
    //
    // // Save the audio file to local storage
    // $path = "tts/$filename";
    // // Storage::disk('local')
    // Storage::disk('public')
    //     ->put($path, $audioContent);
    public function index()
    {
        return view('doctor.patient-records');
    }



    public function appointmentRecords(Request $request, int $appointment_id)
    {
        $organizationId = $this->currentOrganizationId();

        $appointment = Appointment::where('id', $appointment_id)
            ->where('organization_id', $organizationId)
            ->with('patientRecords')
            ->first();

        if (empty($appointment->id)) {
            return response()->json([
                'error' => true,
                'message' => trans('app.appointment-does-not-exists')
            ], 409);
        }

        // dd([
        //     'appointment' => $appointment,
        //     'records' => $appointment->patientRecords
        // ]);

        $records = $appointment->patientRecords;

        if (empty($records) || count($records) == 0) {
            return response()->json([
                'error' => true,
                'message' => trans('app.appointment-have-no-patient-records')
            ], 409);
        }

        return response()->json([
            'success' => true,
            'records' => $records,
            'message' => trans('app.appointment-records')
        ], 200);
    }

    public function patientRecords(Request $request, int $patient_id)
    {
        $organizationId = $this->currentOrganizationId();

        $patient = PracticePatient::where('id', $patient_id)
            ->where('organization_id', $organizationId)
            ->with('patientRecords')
            ->first();

        if (empty($patient->id)) {
            return response()->json([
                'error' => true,
                'message' => trans('app.patient-does-not-exists')
            ], 409);
        }

        // dd([
        //     'patient' => $patient,
        //     'records' => $patient->patientRecords
        // ]);

        $records = $patient->patientRecords;

        if (empty($records)) {
            return response()->json([
                'error' => true,
                'message' => trans('app.patient-have-no-records')
            ], 409);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'records' => $records
            ],
            'message' => trans('app.patient-records')
        ], 200);
    }
}
