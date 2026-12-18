<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;

class AppointmentsController extends Controller
{
    public function index(Request $request)
    {
        $organizationId = auth()->user()->organizationMembers()->value('organization_id');

        $organizationDoctors = User::activeInOrganization($organizationId)
            ->select('id', 'first_name', 'last_name', 'email')
            ->get();

        return view('doctor.appointments', compact('organizationDoctors'));
    }

    public function calendar(Request $request)
    {
        $organizationId = auth()->user()->organizationMembers()->value('organization_id');

        $appointments = Appointment::where('organization_id', $organizationId)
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
                    'statushtml' => $a->statusHtml,
                    'appointment_type' => $a->appointment_type,
                    'appointment_typeHtml' => $a->appointmentTypeHtml,
                    'cancellation_reason' => $a->cancellation_reason ?? '--',
                    'notes' => $a->notes,
                    // dates
                    'starts_atFormatted' => $a->startsAtFormatted,
                    'ends_atFormatted' => $a->endsAtFormatted,
                    'cancelled_atFormatted' => $a->cancelledAtFormatted,
                    'confirmed_atFormatted' => $a->confirmedAtFormatted,
                    'created_atFormatted' => $a->createdAtFormatted,

                    // appointments history route: appointments.history
                    'appointments_history_route' => route('appointments.history', ['patient_id' => $a->patient->id])
                ]
            ]);

        return response()->json($appointments);

    }

    public function history(Request $request, int $patient_id)
    {
        $organizationId = auth()->user()->organizationMembers()->value('organization_id');

        $appointmentsHistory = Appointment::where('practice_patient_id', $patient_id)
            ->where('organization_id', $organizationId)
            ->orderBy('starts_at', 'asc')
            ->limit(20) // limit the amount of the appointments to the latest 20
            ->select([
                'status',
                'appointment_type',
                'booking_type',
                'starts_at',
                'ends_at'
            ])
            ->get()
            ->map(fn($a) => [
                'status' => $a->status,
                'statusHtml' => $a->statusHtml,

                'appointment_type' => $a->appointment_type,
                'appointment_typeHtml' => $a->appointmentTypeHtml,

                'booking_type' => $a->booking_type,
                'booking_typeHtml' => $a->bookingTypeHtml,

                'starts_atFormatted' => $a->startsAtFormatted,
                'ends_atFormatted' => $a->endsAtFormatted
            ]);

        return response()->json($appointmentsHistory);
    }

    // organization_id
    // doctor_user_id
    // practice_patient_id
    // created_by
    // confirmed_by
    // cancelled_by
    // booking_type
    // status
    // appointment_type
    // starts_at
    // ends_at
    // cancelled_at
    // cancellation_reason
    // confirmed_at
    // completed_at
    // notes
    public function create(StoreAppointmentRequest $request)
    {
        // "practice_patient_id" => "46"
        // "doctor_user_id" => "1"
        // "appointment_type" => "consultation"
        // "status" => "confirmed"
        // "date" => "2026-12-18"
        // "starts_at" => "15:00"
        // "ends_at" => "15:31"
        // "notes" => "notes"
        // dd($request->all());
        $request->validated();
        // try {
        //     $request->validated();
        //     // $request->validate([
        //     //     'practice_patient_id' => ['required', 'string'],
        //     //     'last_name' => ['required', 'string', 'max:255'],
        //     //     'gender' => ['required', 'string', Rule::in(['male', 'female'])],
        //     //     'date_of_birth' => ['nullable', 'date', 'before:today', 'after:1900-01-01'],
        //     //     'status' => ['required', 'string', Rule::in(['active', 'archived'])],
        //     //     'phone' => ['nullable', 'string', 'regex:/^(?:\+212|0)( )?[67](?: ?\d){8}$/'],
        //     //     'email' => ['nullable', 'string', 'email', 'max:255'],
        //     //     'preferred_contact' => ['nullable', 'string', Rule::in(['phone', 'email', 'sms', 'whatsapp'])],
        //     //     'address' => ['nullable', 'string'],
        //     //     'insurance' => ['nullable', 'string', 'max:255'],
        //     //     'insurance_number' => ['nullable', 'string', 'max:255'],
        //     // ], [
        //     //     'phone.regex' => trans('auth.phone_format'),
        //     // ]);
        // } catch (\Illuminate\Validation\ValidationException $e) {
        //     return redirect()
        //         ->back(fallback: route('appointments.index'))
        //         ->with('create-appointment', true)
        //         ->with('appointment-create-fail', trans('app.appointment-create-fail'))
        //         ->withErrors($e->errors())
        //         ->withInput();
        // }

        dd('appointment validation error!!!!!!', $request->all());


    }
}
