<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;


#[Fillable([
    'practice_patient_id',
    'uploaded_by',
    'appointment_id',
    'title',
    'original_name',
    'storage_path',
    'mime_type',
    'file_size',
    'document_type',
    'notes'
])]
class PatientRecord extends Model
{
    use SoftDeletes;


    /**
     * RELATIONS
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(PracticePatient::class, 'practice_patient_id', 'id');
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by', 'id');
    }
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class, 'appointment_id', 'id');
    }

}
