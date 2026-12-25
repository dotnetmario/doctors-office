<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
    'completed_at',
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

    public function patientRecords(): HasMany
    {
        return $this->hasMany(PatientRecord::class, 'appointment_id', 'id');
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
        $html = '<span class="badge-custom appointment-status-' . $this->status . '"';
        // tooltip info
        $html .= 'data-bs-toggle="tooltip" data-bs-title="' . trans('app.appointment-status-' . $this->status . '-info') . '">';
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
        $html = '<span class="badge-custom appointment-type-' . $this->appointment_type . '"';
        $html .= 'data-bs-toggle="tooltip" data-bs-title="' . trans('app.appointment-type-' . $this->appointment_type . '-info') . '">';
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
        $html .= trans('app.booking-type-' . $this->booking_type . '-lang');
        $html .= '</span>';

        return Attribute::get(
            fn() => $html
        );
    }

    // format dates
    /**
     * @return Attribute
     */
    protected function startsAtFormatted(): Attribute
    {
        $date = '--';
        if ($this->starts_at) {
            $date = \Carbon\Carbon::parse($this->starts_at)->format('d M Y | H:i');
        }

        return Attribute::get(
            fn() => $date
        );
    }
    protected function endsAtFormatted(): Attribute
    {
        $date = '--';
        if ($this->ends_at) {
            $date = \Carbon\Carbon::parse($this->ends_at)->format('d M Y | H:i');
        }

        return Attribute::get(
            fn() => $date
        );
    }
    /**
     * @return Attribute
     */
    protected function startsAtTime(): Attribute
    {
        $date = '--';
        if ($this->starts_at) {
            $date = \Carbon\Carbon::parse($this->starts_at)->format('H:i');
        }

        return Attribute::get(
            fn() => $date
        );
    }
    protected function endsAtTime(): Attribute
    {
        $date = '--';
        if ($this->ends_at) {
            $date = \Carbon\Carbon::parse($this->ends_at)->format('H:i');
        }

        return Attribute::get(
            fn() => $date
        );
    }
    protected function appointmentDay(): Attribute
    {
        $date = '--';
        if ($this->starts_at) {
            $date = \Carbon\Carbon::parse($this->starts_at)->format('d M Y');
        }

        return Attribute::get(
            fn() => $date
        );
    }
    protected function cancelledAtFormatted(): Attribute
    {
        $date = '--';
        if ($this->cancelled_at) {
            $date = \Carbon\Carbon::parse($this->cancelled_at)->format('d M Y | H:i');
        }

        return Attribute::get(
            fn() => $date
        );
    }
    protected function confirmedAtFormatted(): Attribute
    {
        $date = '--';
        if ($this->confirmed_at) {
            $date = \Carbon\Carbon::parse($this->confirmed_at)->format('d M Y | H:i');
        }

        return Attribute::get(
            fn() => $date
        );
    }
    protected function completedAtFormatted(): Attribute
    {
        $date = '--';
        if ($this->completed_at) {
            $date = \Carbon\Carbon::parse($this->completed_at)->format('d M Y | H:i');
        }

        return Attribute::get(
            fn() => $date
        );
    }
    protected function createdAtFormatted(): Attribute
    {
        $date = '--';
        if ($this->created_at) {
            $date = \Carbon\Carbon::parse($this->created_at)->format('d M Y | H:i');
        }

        return Attribute::get(
            fn() => $date
        );
    }



    // 'doctor' => trim($a->doctor?->first_name . ' ' . $a->doctor?->last_name),
    // 'doctor_email' => trim($a->doctor?->email),

    // 'created_by' => trim($a->createdBy?->first_name . ' ' . $a->createdBy?->last_name),
    // 'created_by_email' => trim($a->createdBy?->email),

    // 'confirmed_by' => trim($a->confirmedBy?->first_name . ' ' . $a->confirmedBy?->last_name),
    // 'confirmed_by_email' => trim($a->confirmedBy?->email),

    // 'cancelled_by' => trim($a->cancelledBy?->first_name . ' ' . $a->cancelledBy?->last_name),
    // 'cancelled_by_email' => trim($a->cancelledBy?->email),
    protected function doctorNameFormatted(): Attribute
    {
        $name = '--';
        if ($this->doctor?->first_name && $this->doctor?->last_name) {
            $name = trim($this->doctor?->first_name . ' ' . $this->doctor?->last_name);
        }

        return Attribute::get(
            fn() => $name
        );
    }
    protected function createdByNameFormatted(): Attribute
    {
        $name = '--';
        if ($this->createdBy?->first_name && $this->createdBy?->last_name) {
            $name = trim($this->createdBy?->first_name . ' ' . $this->createdBy?->last_name);
        }

        return Attribute::get(
            fn() => $name
        );
    }
    protected function confirmedByNameFormatted(): Attribute
    {
        $name = '--';
        if ($this->confirmedBy?->first_name && $this->confirmedBy?->last_name) {
            $name = trim($this->confirmedBy?->first_name . ' ' . $this->confirmedBy?->last_name);
        }

        return Attribute::get(
            fn() => $name
        );
    }
    protected function cancelledByNameFormatted(): Attribute
    {
        $name = '--';
        if ($this->cancelledBy?->first_name && $this->cancelledBy?->last_name) {
            $name = trim($this->cancelledBy?->first_name . ' ' . $this->cancelledBy?->last_name);
        }

        return Attribute::get(
            fn() => $name
        );
    }

}
