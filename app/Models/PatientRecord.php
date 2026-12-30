<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;


#[Fillable([
    'organization_id',
    'practice_patient_id',
    'uploaded_by',
    'appointment_id',
    'title',
    'original_name',
    'storage_path',
    'mime_type',
    'file_size',
    'document_type',
    'notes',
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
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Appointment::class, 'organization_id', 'id');
    }


    /**
     * ATTRIBUTES
     */
    protected function documentTypeFormatted(): Attribute
    {
        $html = '--';

        if ($this->document_type === 'IMAGE') {
            $html = '<i class="bi bi-image"></i>';
        } else if ($this->document_type === 'PDF') {
            $html = '<i class="bi bi-filetype-pdf"></i>';
        } else if ($this->document_type === 'DOCX') {
            $html = '<i class="bi bi-file-earmark-word"></i>';

        }

        return Attribute::get(
            fn() => $html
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

    /**
     * return valid path for the record file 
     * @param int $organizationId
     * @param int $patient_id
     * @return string
     */
    public static function getRecordPath(int $organizationId, int $patient_id): string
    {
        $filePath = 'patient_records/' . $organizationId . '/patient/' . $patient_id;

        return $filePath;
    }
}
