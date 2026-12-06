<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['professional_title', 'license_number', 'biography', 'years_experience', 'verification_status', 'verified_at'])]


class DoctorProfile extends Model
{
    //


    /**
     * RELATIONS
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
