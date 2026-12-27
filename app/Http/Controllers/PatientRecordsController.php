<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\PatientRecord;
use App\Models\PracticePatient;
use Illuminate\Http\Request;

use App\Models\Appointment;

class PatientRecordsController extends Controller
{
    public function index(Request $request)
    {
        $organizationId = $this->currentOrganizationId();

        // Base patient query
        $baseQuery = PatientRecord::query()
            ->where('patient_records.organization_id', $organizationId);

        $allowedSorts = [
            'patient.first_name',
            'title',
            'document_type',
            'created_at',
        ];

        $sort = in_array($request->sort, $allowedSorts) ? $request->sort : 'created_at';
        $direction = $request->direction === 'asc' ? 'asc' : 'desc';


        $organizationDoctors = Organization::find($organizationId)
            ->doctors()
            ->get();

        $patientRecords = (clone $baseQuery)
            // ----------------- search and filters -----------------
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $terms = array_filter(explode(' ', $search));

                    foreach ($terms as $term) {
                        $q->where(function ($qq) use ($term) {
                            $qq
                                ->whereHas('patient', function ($p) use ($term) {
                                    $p->where('first_name', 'LIKE', "%{$term}%")
                                        ->orWhere('last_name', 'LIKE', "%{$term}%");
                                })
                                ->orWhere('title', 'LIKE', "%{$term}%")
                                ->orWhere('original_name', 'LIKE', "%{$term}%")
                                ->orWhereHas('uploadedBy', function ($u) use ($term) {
                                    $u->where('first_name', 'LIKE', "%{$term}%")
                                        ->orWhere('last_name', 'LIKE', "%{$term}%");
                                })
                            ;
                        });
                    }
                });
            })
            ->when($request->document_type, fn($q, $v) => $q->where('document_type', $v))
            ->when($request->uploaded_by, fn($q, $v) => $q->where('uploaded_by', $v))
            ->when($request->practice_patient_id, fn($q, $v) => $q->where('practice_patient_id', $v))
            // --- Sorting by a related column ---
            ->when(
                in_array($sort, ['patient.first_name']),
                function ($query) use ($sort, $direction) {
                    $relation = explode('.', $sort)[0];   // 'patient'
                    $column = explode('.', $sort)[1];   // 'first_name'
        
                    $table = $query->getModel()->{$relation}()->getRelated()->getTable();
                    $fk = $query->getModel()->{$relation}()->getForeignKeyName();

                    // $query->orderBy("{$table}.{$column}", $direction);
                    $query->join($table, "{$table}.id", '=', "patient_records.{$fk}")
                        ->orderBy("{$table}.{$column}", $direction);
                }
            )
            ->when(
                !in_array($sort, ['patient.first_name']),
                fn($query) => $query->orderBy($sort, $direction)
            )
            // ----------------------------------
            ->select('patient_records.*')
            ->with([
                'uploadedBy:id,first_name,last_name',
                'patient:id,first_name,last_name,reference'
            ])
            ->paginate(15)
            ->withQueryString();


        return view('doctor.patient-records', compact('patientRecords', 'organizationDoctors'));
    }


    public function create(Request $request)
    {
        // valid images extensions
        // .jpg / .jpeg / .png / .webp
        // valid document file
        // .pdf / .docx / .doc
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
