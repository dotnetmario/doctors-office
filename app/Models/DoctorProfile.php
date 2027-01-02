<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

#[Fillable([
    'slug',
    'professional_title',
    'license_number',
    'biography',
    'years_experience',
    'profile_pic',
    'location',
    'services',
    'education',
    'languages',
    'verification_status',
    'verified_at'
])]
class DoctorProfile extends Model
{
    use SoftDeletes;


    protected function casts(): array
    {
        return [
            'services' => 'array',
            'education' => 'array',
            'languages' => 'array'
        ];
    }

    /**
     * RELATIONS
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    /**
     * Generate a dooctor slug identifier
     * @param string $name
     * @return string
     */
    public static function generateSlug(string $name): string
    {
        $base = Str::slug($name); // "Dr. Ahmed Al-Rashid" → "ahmed-al-rashid"
        $slug = $base;
        $suffix = 2;

        while (static::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
