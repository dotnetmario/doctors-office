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
            // ->first();
            // dd($events, $events->doctor);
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

                    // 'avatarhtml' => $a->patient->avatarHtmlCode(true),
                    // 'first_name' => $a->patient->first_name,
                    // 'last_name' => $a->patient->last_name,
                    'name' => $a->patient->name,
                    'phone' => $a->patient->phone,
                    'email' => $a->patient->email,
                    'age' => $a->patient->ageFormatted,
                    'gender' => trans('app.gender-' . $a->patient->gender),
                    'reference' => $a->patient->reference,
                    'preferred_contact' => trans('app.contact-' . $a->patient->preferred_contact),
                    'insurance' => $a->patient->insurance,
                    'insurance_number' => $a->patient->insurance_number,

                    // 'address' => $a->patient->address,
                    // 'created' => \Carbon\Carbon::parse($a->patient->created_at)->format('d M Y | H:i'),
                    // 'date_of_birth' => $a->patient->date_of_birth,
                    // 'patient_statushtml' => $a->patient->statusHtml,
                    // 'first_visit_at' => \Carbon\Carbon::parse($a->patient->first_visit_at)->format('d M Y | H:i'),
                    // 'last_visit_at' => \Carbon\Carbon::parse($a->patient->last_visit_at)->format('d M Y | H:i'),
                    // 'organization_name' => $a->patient->organization->name,
                    // ======================================================
                    // doctorNameFormatted
                    // createdByNameFormatted
                    // confirmedByNameFormatted
                    // cancelledByNameFormatted
                    'doctor' => $a->doctorNameFormatted,
                    'doctor_email' => trim($a->doctor?->email),

                    'created_by' => $a->createdByNameFormatted,
                    'created_by_email' => trim($a->createdBy?->email),

                    'confirmed_by' => $a->confirmedByNameFormatted,
                    'confirmed_by_email' => trim($a->confirmedBy?->email),

                    'cancelled_by' => $a->cancelledByNameFormatted,
                    'cancelled_by_email' => trim($a->cancelledBy?->email),

                    // startsAtFormatted
                    // endsAtFormatted
                    // cancelledAtFormatted
                    // confirmedAtFormatted

                    'booking_type' => $a->booking_type,
                    'booking_typeHtml' => $a->bookingTypeHtml,
                    'status' => $a->status,
                    'statushtml' => $a->statusHtml,
                    'appointment_type' => $a->appointment_type,
                    'appointment_typeHtml' => $a->appointmentTypeHtml,
                    'cancellation_reason' => $a->cancellation_reason ?? '--',
                    'notes' => $a->notes,
                    // dates
                    'starts_at' => $a->starts_at,
                    'starts_atFormatted' => $a->startsAtFormatted,

                    'ends_at' => $a->ends_at,
                    'ends_atFormatted' => $a->endsAtFormatted,

                    'cancelled_at' => $a->cancelled_at,
                    'cancelled_atFormatted' => $a->cancelledAtFormatted,

                    'confirmed_at' => $a->confirmed_at,
                    'confirmed_atFormatted' => $a->confirmedAtFormatted,

                    'completed_at' => $a->completed_at,
                    'completed_atFormatted' => $a->completedAtFormatted,

                    'created_at' => $a->created_at,
                    'created_atFormatted' => $a->createdAtFormatted,

                    // appointments history route: appointments.history
                    'appointments_history_route' => route('appointments.history', ['patient_id' => $a->patient->id])
                ]
                // 'url' => route('appointments.show', $a->id), // optional: click opens this URL
            ]);

        return response()->json($appointments);

    }


    //  "id": 474,
    // "organization_id": 1,
    // "doctor_user_id": 1,
    // "practice_patient_id": 53,
    // "created_by": 1,
    // "confirmed_by": null,
    // "cancelled_by": null,
    // "booking_type": "manual",
    // ///////////////////////////////////////////////
    // "status": "no_show",
    // "appointment_type": "follow_up",
    // "starts_at": "2026-12-08 15:00:00",
    // "ends_at": "2026-12-08 16:00:00",
    // 'statushtml' => $a->statusHtml,
    // //////////////////////////////////////////////////
    // "cancelled_at": null,
    // "cancellation_reason": null,
    // "confirmed_at": null,
    // "completed_at": null,
    // "notes": "Molestiae labore sit et fuga voluptate vel modi. Magni nam nulla molestias vero expedita eos quisquam. Quae excepturi dignissimos id eligendi provident voluptas quam.\n\nAliquid quia cupiditate alias ut cum aspernatur porro voluptas. Quis ut eveniet iure aut. Aut iste non possimus quibusdam quas. Explicabo voluptatem quod maxime sit vero.",
    // "created_at": "2026-12-16T11:21:01.000000Z",
    // "updated_at": "2026-12-16T11:21:01.000000Z",
    // "deleted_at": null
    public function history(Request $request, int $patient_id)
    {
        $organizationId = auth()->user()->organizationMembers()->value('organization_id');

        $appointmentsHistory = Appointment::where('practice_patient_id', $patient_id)
            ->where('organization_id', $organizationId)
            // ->where('id', '!=', $appointment->id)
            // ->where('starts_at', '<', $appointment->starts_at)
            ->orderBy('starts_at', 'asc')
            ->limit(20) // limit the amount of the appointments to the latest 20
            // ->with('doctor:id,first_name,last_name')
            // "status": "no_show",
            // "appointment_type": "follow_up",
            // "starts_at": "2026-12-08 15:00:00",
            // "ends_at": "2026-12-08 16:00:00",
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
            ])
        ;

        return response()->json($appointmentsHistory);
    }
}
