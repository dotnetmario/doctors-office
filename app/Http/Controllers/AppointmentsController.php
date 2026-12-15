<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentsController extends Controller
{
    public function index(Request $request)
    {
        return view('doctor.appointments');
    }


    // 'organization_id', 'doctor_user_id', 'practice_patient_id', 
    // 'created_by', 'confirmed_by', 'cancelled_by',
    // 'booking_type', 'status', 'appointment_type', 'starts_at', 'ends_at',
    // 'cancelled_at', 'cancellation_reason', 'confirmed_at', 'notes',

    // 'booking_type', ['request', 'instant', 'manual']
    // 'status', ['pending', 'confirmed', 'cancelled', 'rejected', 'completed', 'no_show']
    // 'appointment_type', ['consultation', 'follow_up', 'checkup', 'emergency', 'other']

    // booking_type

    // Value	Background	Text
    // request	#e0e7ff	#4338ca
    // instant	#d1fae5	#059669
    // manual	#dbeafe	#2563eb

    // status

    // Value	Background	Text
    // pending	#fef3c7	#b45309
    // confirmed	#d1fae5	#059669
    // cancelled	#e5e7eb	#6b7280
    // rejected	#fee2e2	#dc2626
    // completed	#ccfbf1	#0d9488
    // no_show	#ffedd5	#ea580c

    // appointment_type

    // Value	Background	Text
    // consultation	#ede9fe	#7c3aed
    // follow_up	#cffafe	#0891b2
    // checkup	#dcfce7	#16a34a
    // emergency	#fee2e2	#dc2626
    // other	#f1f5f9	#64748b
    public function calendar(Request $request)
    {
        // default Calendar data    
        // ->map(fn($a) => [
        //     'id'              => $a->id,
        //     'title'           => $a->patient->first_name . ' ' . $a->patient->last_name,
        //     'start'           => $a->start_date->toIso8601String(),
        //     'end'             => $a->end_date->toIso8601String(),
        //     'color'           => '#4f46e5',           // background color
        //     'contrastColor'   => '#ffffff',           // text color
        //     'className'       => 'appointment-card',  // custom CSS class
        //     'display'         => 'block',             // 'block' | 'background' | 'inverse-background'
        //     'editable'        => true,               // allows drag + resize
        //     'startEditable'   => true,               // allows drag to move
        //     'durationEditable'=> true,               // allows resize to change duration
        //     'overlap'         => false,              // prevents overlapping other events
        //     'extendedProps'   => [                   // ← your custom data
        //         'patient_id'    => $a->patient_id,
        //         'type'          => $a->type,
        //         'status'        => $a->status,
        //         'doctor_id'     => $a->doctor_id,
        //     ],
        // ]);
        // dd($request->all());

        // 'organization_id',
        // 'doctor_user_id',
        // 'practice_patient_id',
        // 'created_by',
        // 'confirmed_by',
        // 'cancelled_by',

        // 'booking_type',
        // 'status',
        // 'appointment_type',
        // 'starts_at',
        // 'ends_at',
        // 'cancelled_at',
        // 'cancellation_reason',
        // 'confirmed_at',
        // 'notes',
        $organizationId = auth()->user()->organizationMembers()->value('organization_id');


        $events = Appointment::where('organization_id', $organizationId)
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

            // ->first();
            // dd($events, $events->doctor);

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
                    'avatarhtml' => $a->patient->avatarHtmlCode(true),
                    'first_name' => $a->patient->first_name,
                    'last_name' => $a->patient->last_name,
                    'phone' => $a->patient->phone,
                    'gender' => trans('app.gender-' . $a->patient->gender),
                    'address' => $a->patient->address,
                    'created' => \Carbon\Carbon::parse($a->patient->created_at)->format('d M Y | H:i'),
                    'date_of_birth' => $a->patient->date_of_birth,
                    'age' => $a->patient->ageFormatted,
                    'email' => $a->patient->email,
                    'reference' => $a->patient->reference,
                    'patient_statushtml' => $a->patient->statusHtml,
                    'preferred_contact' => trans('app.contact-' . $a->patient->preferred_contact),
                    'insurance' => $a->patient->insurance,
                    'insurance_number' => $a->patient->insurance_number,
                    'first_visit_at' => \Carbon\Carbon::parse($a->patient->first_visit_at)->format('d M Y | H:i'),
                    'last_visit_at' => \Carbon\Carbon::parse($a->patient->last_visit_at)->format('d M Y | H:i'),
                    'organization_name' => $a->patient->organization->name,
                    // ======================================================
                    'doctor' => trim($a->doctor?->first_name . ' ' . $a->doctor?->last_name),
                    'doctor_email' => trim($a->doctor?->email),
                    'created_by' => trim($a->createdBy?->first_name . ' ' . $a->createdBy?->last_name),
                    'created_by_email' => trim($a->createdBy?->email),
                    'confirmed_by' => trim($a->confirmedBy?->first_name . ' ' . $a->confirmedBy?->last_name),
                    'confirmed_by_email' => trim($a->confirmedBy?->email),
                    'cancelled_by' => trim($a->cancelledBy?->first_name . ' ' . $a->cancelledBy?->last_name),
                    'cancelled_by_email' => trim($a->cancelledBy?->email),

                    'booking_type' => $a->booking_type,
                    'booking_typeHtml' => $a->bookingTypeHtml,
                    'status' => $a->status,
                    'statushtml' => $a->statusHtml,
                    'appointment_type' => $a->appointment_type,
                    'appointment_typeHtml' => $a->appointmentTypeHtml,
                    'starts_at' => $a->starts_at,
                    'ends_at' => $a->ends_at,
                    'cancelled_at' => $a->cancelled_at,
                    'cancellation_reason' => $a->cancellation_reason,
                    'confirmed_at' => $a->confirmed_at,
                    'notes' => $a->notes,
                ]
                // 'url' => route('appointments.show', $a->id), // optional: click opens this URL
            ]);

        return response()->json($events);

    }
}
