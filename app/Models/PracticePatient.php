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
    'created_by',
    'first_name',
    'last_name',
    'phone',
    'gender',
    'address',
    'date_of_birth',
    'email',
    'reference',
    'status',
    'preferred_contact',
    'insurance',
    'insurance_number',
    'first_visit_at',
    'last_visit_at'
])]
class PracticePatient extends Model
{
    use SoftDeletes;

    /**
     * RELATIONS
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'practice_patient_id', 'id');
    }

    public function patientRecords(): HasMany
    {
        return $this->hasMany(PatientRecord::class, 'practice_patient_id', 'id');
    }

    /**
     * ATTRIBUTES
     */
    /**
     * Return the full name of the user
     * @return Attribute
     */
    protected function name(): Attribute
    {
        return Attribute::get(
            fn() => trim($this->first_name . ' ' . $this->last_name)
        );
    }

    /**
     * Displays the Html that corresponds to the status
     * @return Attribute
     */
    protected function statusHtml(): Attribute
    {
        $html = '<span class="badge-custom ';
        if ($this->status === 'active') {
            $html .= 'badge-success-custom">' . trans('app.status-' . $this->status) . '</span>';
        } else if ($this->status === 'archived') {
            $html .= 'badge-danger-custom">' . trans('app.status-' . $this->status) . '</span>';
        }

        return Attribute::get(
            fn() => $html
        );
    }

    /**
     * Displays an avatar logo based on the user first and last name
     * with a background color
     * @return Attribute
     */
    protected function avatarHtml($big = false): Attribute
    {
        return Attribute::get(
            fn() => $this->avatarHtmlCode()
        );
    }

    protected function ageFormatted(): Attribute
    {
        return Attribute::get(function () {
            $dob = \Carbon\Carbon::parse($this->date_of_birth);
            $diff = $dob->diff(\Carbon\Carbon::now());

            $parts = [];
            if ($diff->y > 0) {
                $l = $diff->y === 1 ? trans('app.year') : trans('app.years');
                $parts[] = $diff->y . ' ' . $l;
            }
            // display months if it's still a child
            if ($diff->m > 0 && $diff->y < 5) {
                $l = $diff->m === 1 ? trans('app.month') : trans('app.months');
                $parts[] = $diff->m . ' ' . $l;
            }
            // if years and months are 0
            if ($diff->y === 0 && $diff->m === 0) {
                $l = $diff->d === 1 ? trans('app.day') : trans('app.days');
                $parts[] = $diff->d . ' ' . $l;
            }

            return $parts ? implode(' ', $parts) : '';
        });
    }

    public function avatarHtmlCode(bool $big = false): string
    {
        $initials = strtoupper(substr($this->first_name, 0, 1) . substr($this->last_name, 0, 1));
        $color = substr($this->reference, strrpos($this->reference, '-') + 1);
        $lightColor = $this->lightBg($color);

        $html = '<div class="patient-avatar text-dark';
        if ($big) {
            $html .= ' patient-detail-avatar fs-3';
        }
        $html .= '" style="background-color: #' . $lightColor . ';">' . $initials . '</div>';

        return $html;
    }
    /**
     * Returns a lighter color based on a hex color provided
     * @param string $hex
     * @return string
     */
    private function lightBg(string $hex): string
    {
        $hex = ltrim($hex, '#');
        $r = hexdec(substr($hex, 0, 2)) / 255;
        $g = hexdec(substr($hex, 2, 2)) / 255;
        $b = hexdec(substr($hex, 4, 2)) / 255;

        // RGB → HSL
        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        $l = ($max + $min) / 2;

        if ($max === $min) {
            $h = $s = 0;
        } else {
            $d = $max - $min;
            $s = $l > 0.5 ? $d / (2 - $max - $min) : $d / ($max + $min);
            match ($max) {
                $r => $h = (($g - $b) / $d + ($g < $b ? 6 : 0)),
                $g => $h = (($b - $r) / $d + 2),
                $b => $h = (($r - $g) / $d + 4),
            };
            $h /= 6;
        }

        // Clamp lightness to 85–95%, reduce saturation for subtlety
        $l = max(0.85, min(0.95, $l));
        $s = min($s, 0.4); // cap saturation so it's not too vivid

        // HSL → RGB
        $c = (1 - abs(2 * $l - 1)) * $s;
        $x = $c * (1 - abs(fmod($h * 6, 2) - 1));
        $m = $l - $c / 2;

        [$r1, $g1, $b1] = match (true) {
            $h < 1 / 6 => [$c, $x, 0],
            $h < 2 / 6 => [$x, $c, 0],
            $h < 3 / 6 => [0, $c, $x],
            $h < 4 / 6 => [0, $x, $c],
            $h < 5 / 6 => [$x, 0, $c],
            default => [$c, 0, $x],
        };

        return sprintf(
            '%02x%02x%02x',
            round(($r1 + $m) * 255),
            round(($g1 + $m) * 255),
            round(($b1 + $m) * 255)
        );
    }

    /**
     * Create a unique reference for patient
     * avoiding visually confusing chars like 0/O and 1/I
     */
    public static function createUniqueReference(): string
    {
        $chars = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        do {
            $ref = 'PAT-';
            for ($i = 0; $i < 6; $i++) {
                $ref .= $chars[random_int(0, strlen($chars) - 1)];
            }
        } while (static::where('reference', $ref)->exists());

        return $ref;
    }


}
