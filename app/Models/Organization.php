<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;


#[Fillable(['name', 'slug', 'type', 'email', 'phone', 'address', 'city', 'status'])]
class Organization extends Model
{
    use SoftDeletes;


    /**
     * RELATIONS
     */

    public function practicePatients(): HasMany
    {
        return $this->hasMany(PracticePatient::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function organizationMembers(): HasMany
    {
        return $this->hasMany(OrganizationMember::class);
    }
    public function doctors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'organization_members')
            ->withPivot('title', 'status', 'joined_at')
            ->withTimestamps();
    }
    public function patientRecords(): HasMany
    {
        return $this->hasMany(PatientRecord::class);
    }
    public function availability(): HasMany
    {
        return $this->hasMany(Availability::class, 'organization_id', 'id');
    }
    public function availabilityException(): HasMany
    {
        return $this->hasMany(AvailabilityException::class, 'organization_id', 'id');
    }
}
