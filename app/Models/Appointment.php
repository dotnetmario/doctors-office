<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'organization_id',
    'doctor_user_id',
    'practice_patient_id',
    'created_by',
    'confirmed_by',
    'cancelled_by',

    'booking_type',
    'status',
    'appointment_type',
    'starts_at',
    'ends_at',
    'cancelled_at',
    'cancellation_reason',
    'confirmed_at',
    'notes',
])]
class Appointment extends Model
{
    use SoftDeletes;


    /**
     * RELATIONS
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
    public function patient(): BelongsTo
    {
        return $this->belongsTo(PracticePatient::class, 'practice_patient_id', 'id');
    }
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_user_id', 'id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by', 'id');
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by', 'id');
    }


    /**
     * ATTRIBUTES
     */
    /**
     * Displays the Html that corresponds to the status
     * @return Attribute
     */
    // ['pending', 'confirmed', 'cancelled', 'rejected', 'completed', 'no_show']
    protected function statusHtml(): Attribute
    {
        $html = '<span class="badge-custom appointment-status-' . $this->status . '">';
        $html .= '<span class="appointment-status-' . $this->status . '-dot"></span>';
        $html .= trans('app.appointment-status-' . $this->status);
        $html .= '</span>';

        return Attribute::get(
            fn() => $html
        );
    }

    /**
     * Displays the Html that corresponds to the appointment_type
     * @return Attribute 
     */
    // ['consultation', 'follow_up', 'checkup', 'emergency', 'other']
    protected function appointmentTypeHtml(): Attribute
    {
        $html = '<span class="badge-custom appointment-type-' . $this->appointment_type . '">';
        $html .= trans('app.appointment-type-' . $this->appointment_type);
        $html .= '</span>';

        return Attribute::get(
            fn() => $html
        );
    }

    /**
     * Displays the Html that corresponds to the booking_type
     * @return Attribute 
     */
    // ['request', 'instant', 'manual']
    protected function bookingTypeHtml(): Attribute
    {
        $html = '<span class="badge-custom appointment-booking-type-' . $this->booking_type . '">';
        $html .= trans('app.booking-type-' . $this->booking_type);
        $html .= '</span>';

        return Attribute::get(
            fn() => $html
        );
    }
}
