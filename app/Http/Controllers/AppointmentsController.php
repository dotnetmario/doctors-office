<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Models\Appointment;
use App\Models\PatientRecord;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;

class AppointmentsController extends Controller
{
    public function index(Request $request)
    {
        $organizationId = $this->currentOrganizationId();
        $doctorUserId = auth()->user()->id;

        $organizationDoctors = User::inOrganization($organizationId)
            ->select('id', 'first_name', 'last_name', 'email')
            ->get();

        $baseQuery = Appointment::where('doctor_user_id', $doctorUserId)
            ->where('organization_id', $organizationId)
            ->whereBetween('starts_at', [
                \Carbon\Carbon::now()->setTime(0, 0),
                \Carbon\Carbon::now()->setTime(23, 59)
            ]);

        $statistics = (clone $baseQuery)
            ->selectRaw('
                    COUNT(*) as todayAppointments,
                    SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pendingAppointments,
                    SUM(CASE WHEN status = "confirmed" THEN 1 ELSE 0 END) as confirmedAppointments,
                    SUM(CASE WHEN status = "cancelled" THEN 1 ELSE 0 END) as cancelledAppointments,
                    SUM(CASE WHEN status = "rejected" THEN 1 ELSE 0 END) as rejectedAppointments,
                    SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completedAppointments,
                    SUM(CASE WHEN status = "no_show" THEN 1 ELSE 0 END) as no_showAppointments
            ')
            ->first();

        return view('doctor.appointments', compact('organizationDoctors', 'statistics'));
    }

    public function calendar(Request $request)
    {
        $organizationId = $this->currentOrganizationId();
        $authId = auth()->user()->id;

        $appointments = Appointment::where('organization_id', $organizationId)
            ->where('doctor_user_id', $authId)
            ->where('starts_at', '>=', $request->start)
            ->where('ends_at', '<=', $request->end)
            ->with(
                'patient',
                'patient.organization',
                'doctor:id,first_name,last_name,email',
                'createdBy:id,first_name,last_name,email',
                'confirmedBy:id,first_name,last_name,email',
                'cancelledBy:id,first_name,last_name,email',
            )
            ->get()
            ->map(fn($a) => [
                'id' => $a->id,
                'title' => $a->patient->first_name . ' ' . $a->patient->last_name . ' | ' . $a->patient->reference,
                'start' => \Carbon\Carbon::parse($a->starts_at)->toIso8601String(),
                'end' => \Carbon\Carbon::parse($a->ends_at)->toIso8601String(),
                'className' => 'appointment-card appointment-type-card-' . $a->appointment_type,
                'editable' => true,
                'color' => '#ffffff',
                'contrastColor' => '#000000',
                'extendedProps' => [
                    'id' => $a->id,
                    'patient_id' => $a->patient->id,
                    'name' => $a->patient->name,
                    'phone' => $a->patient->phone,
                    'email' => $a->patient->email,
                    'age' => $a->patient->ageFormatted,
                    'gender' => trans('app.gender-' . $a->patient->gender),
                    'reference' => $a->patient->reference,
                    'preferred_contact' => trans('app.contact-' . $a->patient->preferred_contact),
                    'insurance' => $a->patient->insurance,
                    'insurance_number' => $a->patient->insurance_number,
                    // ======================================================
                    'doctor_user_id' => $a->doctor_user_id,
                    'doctor' => $a->doctorNameFormatted,
                    'doctor_email' => trim($a->doctor?->email),

                    'created_by' => $a->createdByNameFormatted,
                    'created_by_email' => trim($a->createdBy?->email),

                    'confirmed_by' => $a->confirmedByNameFormatted,
                    'confirmed_by_email' => trim($a->confirmedBy?->email),

                    'cancelled_by' => $a->cancelledByNameFormatted,
                    'cancelled_by_email' => trim($a->cancelledBy?->email),
                    // appointment status
                    'booking_typeHtml' => $a->bookingTypeHtml,
                    'booking_type' => $a->appointment_type,
                    'statushtml' => $a->statusHtml,
                    'status' => $a->status,
                    'appointment_type' => $a->appointment_type,
                    'appointment_typeHtml' => $a->appointmentTypeHtml,
                    'cancellation_reason' => $a->cancellation_reason ?? '--',
                    'notes' => $a->notes,
                    // dates
                    'starts_atFormatted' => $a->startsAtFormatted,
                    'ends_atFormatted' => $a->endsAtFormatted,
                    'starts_at' => $a->starts_at,
                    'ends_at' => $a->ends_at,
                    'cancelled_atFormatted' => $a->cancelledAtFormatted,
                    'confirmed_atFormatted' => $a->confirmedAtFormatted,
                    'created_atFormatted' => $a->createdAtFormatted,

                    // appointments history route: appointments.history
                    'appointments_history_route' => route('appointments.history', ['patient_id' => $a->patient->id]),
                    // appointment update route
                    'appointments_update_route' => route('appointments.update', ['appointment' => $a->id]),
                    // appointment records route
                    'appointments_records_route' => route('appointments.records', ['id' => $a->id]),
                ]
            ]);

        return response()->json($appointments);

    }

    public function history(Request $request, int $patient_id)
    {
        $organizationId = $this->currentOrganizationId();

        $appointmentsHistory = Appointment::where('practice_patient_id', $patient_id)
            ->where('organization_id', $organizationId)
            ->orderBy('starts_at', 'desc')
            ->with('doctor:id,first_name,last_name,email')
            ->limit(20) // limit the amount of the appointments to the latest 20
            ->select([
                'doctor_user_id',
                'status',
                'appointment_type',
                'booking_type',
                'starts_at',
                'ends_at'
            ])
            // ->first()
            ->get()
            ->map(fn($a) => [
                'doctor' => $a->doctor->name,
                'doctorEmail' => $a->doctor->email,

                'status' => $a->status,
                'statusHtml' => $a->statusHtml,

                'appointment_type' => $a->appointment_type,
                'appointment_typeHtml' => $a->appointmentTypeHtml,

                'booking_type' => $a->booking_type,
                'booking_typeHtml' => $a->bookingTypeHtml,

                'starts_atFormatted' => $a->startsAtTime,
                'ends_atFormatted' => $a->endsAtTime,
                'appointmentDay' => $a->appointmentDay
            ])
        ;

        return response()->json($appointmentsHistory);
    }


    public function create(StoreAppointmentRequest $request)
    {
        try {
            // request is valid
            $validated = $request->validated();

            $organizationId = $this->currentOrganizationId();

            $authId = auth()->user()->id;
            $status = $validated['status'];
            // format the start and end time
            $now = \Carbon\Carbon::now();
            $startsAt = \Carbon\Carbon::parse($validated['date'] . ' ' . $validated['starts_at']);
            $endsAt = \Carbon\Carbon::parse($validated['date'] . ' ' . $validated['ends_at']);

            $appointment = Appointment::create([
                'organization_id' => $organizationId,
                'doctor_user_id' => $validated['doctor_user_id'],
                'practice_patient_id' => $validated['practice_patient_id'],
                'created_by' => $authId,
                'confirmed_by' => ($status === 'confirmed') ? $authId : null,
                'cancelled_by' => ($status === 'cancelled') ? $authId : null,

                'booking_type' => 'manual',
                'status' => $status,
                'appointment_type' => $validated['appointment_type'],
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'notes' => $validated['notes'],

                'cancelled_at' => ($status === 'cancelled') ? $now : null,
                'cancellation_reason' => null,
                'confirmed_at' => ($status === 'confirmed') ? $now : null,
                'completed_at' => ($status === 'completed') ? $now : null
            ]);


            // store the appointments records
            $titles = $request->input('appointment_patient_record_title', []);
            $notes = $request->input('appointment_patient_record_notes', []);
            $files = $request->file('appointment_patient_record_file', []);

            foreach ($files as $i => $file) {
                if (!$file) {
                    continue; // skip empty slots
                }

                $filePath = PatientRecord::getRecordPath($organizationId, (int) $validated['practice_patient_id']);
                $path = $file->store(
                    $filePath,
                    'public'
                );

                $documentType = match ($file->getMimeType()) {
                    'application/pdf' => 'pdf',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
                    'image/png' => 'image',
                    'image/jpeg' => 'image',
                    'image/webp' => 'image',
                    default => 'image',
                };

                PatientRecord::create([
                    'organization_id' => $organizationId,
                    'practice_patient_id' => $validated['practice_patient_id'],
                    'appointment_id' => $appointment->id,
                    'uploaded_by' => $authId,
                    'title' => $titles[$i] ?? null,
                    'original_name' => $file->getClientOriginalName(),
                    'storage_path' => $path,
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                    'document_type' => $documentType,
                    'notes' => $notes[$i] ?? null,
                ]);
            }

            return redirect()
                ->back(fallback: route('appointments.index'))
                ->with('appointment-create-success', trans('app.appointment-successfully-created'));


        } catch (Exception $e) {
            return redirect()
                ->back(fallback: route('appointments.index'))
                ->with('create-appointment', true)
                ->with('appointment-create-fail', trans('app.appointment-create-fail'))
                ->withInput();
        }
    }


    public function update(UpdateAppointmentRequest $request, Appointment $appointment)
    {
        try {
            $validated = $request->validated();
            // dd($request->all());

            $organizationId = $this->currentOrganizationId();
            $authId = auth()->user()->id;
            $status = $validated['status'];
            // format the start and end time
            $now = \Carbon\Carbon::now();
            $startsAt = \Carbon\Carbon::parse($validated['date'] . ' ' . $validated['starts_at']);
            $endsAt = \Carbon\Carbon::parse($validated['date'] . ' ' . $validated['ends_at']);


            if (empty($appointment->id)) {
                return response()->json([
                    'error' => true,
                    'message' => trans('app.appointment-does-not-exist')
                ], 404);
            }

            $appointment->update([
                'doctor_user_id' => $validated['doctor_user_id'],
                'practice_patient_id' => $validated['practice_patient_id'],
                'created_by' => $authId,
                'confirmed_by' => ($status === 'confirmed') ? $authId : null,
                'cancelled_by' => ($status === 'cancelled') ? $authId : null,

                'booking_type' => 'manual',
                'status' => $status,
                'appointment_type' => $validated['appointment_type'],
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'notes' => $validated['notes'],

                'cancelled_at' => ($status === 'cancelled') ? $now : null,
                'cancellation_reason' => null,
                'confirmed_at' => ($status === 'confirmed') ? $now : null,
                'completed_at' => ($status === 'completed') ? $now : null
            ]);

            // store the appointments records
            $titles = $request->input('appointment_patient_record_title', []);
            $notes = $request->input('appointment_patient_record_notes', []);
            $files = $request->file('appointment_patient_record_file', []);

            foreach ($files as $i => $file) {
                if (!$file) {
                    continue; // skip empty slots
                }

                $filePath = PatientRecord::getRecordPath($organizationId, (int) $validated['practice_patient_id']);
                $path = $file->store(
                    $filePath,
                    'public'
                );

                $documentType = match ($file->getMimeType()) {
                    'application/pdf' => 'pdf',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
                    'image/png' => 'image',
                    'image/jpeg' => 'image',
                    'image/webp' => 'image',
                    default => 'image',
                };

                PatientRecord::create([
                    'organization_id' => $organizationId,
                    'practice_patient_id' => $validated['practice_patient_id'],
                    'appointment_id' => $appointment->id,
                    'uploaded_by' => $authId,
                    'title' => $titles[$i] ?? null,
                    'original_name' => $file->getClientOriginalName(),
                    'storage_path' => $path,
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                    'document_type' => $documentType,
                    'notes' => $notes[$i] ?? null,
                ]);
            }


            return redirect()
                ->back(fallback: route('appointments.index'))
                ->with('appointment-update-success', trans('app.appointment-successfully-updated'));

        } catch (Exception $e) {
            return redirect()
                ->back(fallback: route('appointments.index'))
                ->with('edit-appointment', $appointment?->id)
                ->with('appointment-update-fail', trans('app.appointment-update-fail'))
                ->withInput();
        }
    }


    public function reschedule(Request $request, int $id)
    {
        $organizationId = $this->currentOrganizationId();
        $authId = auth()->user()->id;

        $request->validate([
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
        ]);

        $starts_at = \Carbon\Carbon::parse($request->starts_at);
        $ends_at = \Carbon\Carbon::parse($request->ends_at);

        $appointment = Appointment::where('id', $id)
            ->where('doctor_user_id', $authId)
            ->where('organization_id', $organizationId)
            ->first();

        if (empty($appointment->id)) {
            return response()->json([
                'error' => true,
                'message' => trans('app.appointment-does-not-exist')
            ], 404);
        }

        // Check for overlap with other appointments for the same doctor
        $overlap = Appointment::where('doctor_user_id', $appointment->doctor_user_id)
            ->where('organization_id', $organizationId)
            ->where('id', '!=', $id)
            ->where('starts_at', '<', $ends_at)
            ->where('ends_at', '>', $starts_at)
            ->exists();

        if ($overlap) {
            return response()->json([
                'error' => true,
                'message' => trans('app.appointment-overlap-another-one')
            ], 409);
        }


        $appointment->update([
            'starts_at' => $starts_at,
            'ends_at' => $ends_at,
        ]);

        return response()->json([
            'success' => true,
            'message' => trans('app.appointment-time-updated-succeess')
        ], 200);
    }
}
