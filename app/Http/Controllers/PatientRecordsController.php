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

        $request->validate([
            'practice_patient_id' => 'required|exists:patients,id',
            'appointment_id' => 'nullable|exists:patients,id',
            'file' => [
                'required',
                'file',
                'mimes:pdf,docx,png,jpg,jpeg,webp',
                'max:10240', // 10 MB
            ],
            'title' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            // 'document_type' => 'nullable|string|max:50',
        ]);

        $userId = auth()->user()->id;
        $organizationId = $this->currentOrganizationId();

        $practicePatient = PracticePatient::where('id', $request->practice_patient_id)
            ->where('organization_id', $organizationId);

        // check if the patient exists in the same organization
        if (empty($practicePatient->id)) {
            return redirect()
                ->back(fallback: route('patient-records.index'))
                ->with('patient-record-create-fail', trans('app.patient-record-create-fail'));
        }

        // validate the appointment
        if (!empty($request->appointment_id)) {
            $appointmentExists = Appointment::where('id', $request->appointment_id)
                ->where('organization_id', $organizationId)
                ->exists();

            if ($appointmentExists == false) {
                return redirect()
                    ->back(fallback: route('patient-records.index'))
                    ->with('patient-record-create-fail', trans('app.patient-record-create-fail'));
            }
        }


        $file = $request->file('file');

        // Auto-detect document_type from MIME
        $documentType = match ($file->getMimeType()) {
            'application/pdf' => 'pdf',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            'image/png' => 'image',
            'image/jpeg' => 'image',
            'image/webp' => 'image',
            default => 'image',
        };

        $filePath = PatientRecord::getRecordPath($organizationId, $request->practice_patient_id);
        $path = $file->store(
            $filePath,
            'public'
        );

        // create the record
        $data = [
            'organization_id' => $organizationId,
            'practice_patient_id' => $request->practice_patient_id,
            'uploaded_by' => $userId,
            'title' => $request->title ?? pathinfo($request->file('file')->getClientOriginalName(), PATHINFO_FILENAME),
            'original_name' => $request->file('file')->getClientOriginalName(),
            'storage_path' => $path,
            'mime_type' => $request->file('file')->getMimeType(),
            'file_size' => $request->file('file')->getSize(),
            'document_type' => $documentType,
            'notes' => $request->notes,
        ];

        if (!empty($request->appointment_id)) {
            $data['appointment_id'] = $request->appointment_id;
        }

        PatientRecord::create($data);

        return redirect()
            ->back(fallback: route('patient-records.index'))
            ->with('patient-record-create-success', trans('app.patient-record-successfully-created'));
    }

    public function destroy(Request $request, int $id)
    {
        $organizationId = $this->currentOrganizationId();

        $patientRecord = PatientRecord::where('id', $id)
            ->where('organization_id', $organizationId)
            ->first();

        if (empty($patientRecord->id)) {
            return redirect()
                ->back(fallback: route('patient-records.index'))
                ->with('patient-record-delete-fail', trans('app.patient-record-delete-fail'));
        }

        $patientRecord->delete();

        return redirect()
            ->back(fallback: route('patient-records.index'))
            ->with('patient-record-delete-success', trans('app.patient-record-successfully-deleted'));
    }
    public function appointmentRecords(Request $request, int $appointment_id)
    {
        $organizationId = $this->currentOrganizationId();

        $appointment = Appointment::where('id', $appointment_id)
            ->where('organization_id', $organizationId)
            ->with([
                'patientRecords' => function ($q) {
                    $q->orderBy('created_at', 'desc');
                }
            ])
            ->first();

        if (empty($appointment->id)) {
            return response()->json([
                'error' => true,
                'message' => trans('app.appointment-does-not-exists')
            ], 409);
        }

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
            ->with([
                'patientRecords' => function ($q) {
                    $q->orderBy('created_at', 'desc');
                }
            ])
            ->first();

        if (empty($patient->id)) {
            return response()->json([
                'error' => true,
                'message' => trans('app.patient-does-not-exists')
            ], 409);
        }

        $records = $patient->patientRecords;

        if (empty($records) || count($records) == 0) {
            return response()->json([
                'error' => true,
                'message' => trans('app.patient-have-no-records')
            ], 409);
        }

        return response()->json([
            'success' => true,
            'records' => $records,
            'message' => trans('app.patient-records')
        ], 200);
    }
}
