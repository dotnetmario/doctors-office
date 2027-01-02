<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Core\Authentication\Notifications\ResetPasswordNotification;
use App\Core\Authentication\Notifications\VerifyEmailNotification;


#[Fillable(['first_name', 'last_name', 'phone', 'status', 'email', 'password', 'terms_and_privacy'])]
#[Hidden(['password', 'remember_token', 'terms_and_privacy'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifyEmailNotification());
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
     * RELATIONS
     */
    public function doctorProfile(): HasOne
    {
        return $this->hasOne(DoctorProfile::class);
    }
    public function organizationMembers(): HasMany
    {
        return $this->hasMany(OrganizationMember::class);
    }
    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class, 'organization_members')
            ->withPivot('title', 'status', 'joined_at')
            ->withTimestamps();
    }
    public function patientsCreated(): HasMany
    {
        return $this->hasMany(PracticePatient::class, 'created_by', 'id');
    }
    public function appointmentsDoctor(): HasMany
    {
        return $this->hasMany(Appointment::class, 'doctor_user_id', 'id');
    }
    public function appointmentsCreated(): HasMany
    {
        return $this->hasMany(Appointment::class, 'created_by', 'id');
    }
    public function appointmentsConfirmed(): HasMany
    {
        return $this->hasMany(Appointment::class, 'confirmed_by', 'id');
    }
    public function appointmentsCancelled(): HasMany
    {
        return $this->hasMany(Appointment::class, 'cancelled_by', 'id');
    }
    public function patientRecords(): HasMany
    {
        return $this->hasMany(PatientRecord::class, 'uploaded_by', 'id');
    }
    public function availability(): HasMany
    {
        return $this->hasMany(Availability::class, 'user_id', 'id');
    }
    public function availabilityException(): HasMany
    {
        return $this->hasMany(AvailabilityException::class, 'user_id', 'id');
    }

    /**
     * SCOPES
     */
    public function scopeActiveInOrganization($query, $organizationId)
    {
        return $query
            ->whereHas('organizationMembers', function ($q) use ($organizationId) {
                $q->where('organization_id', $organizationId)
                    ->where('status', 'active');
            })
        ;
    }
    public function scopeInOrganization($query, $organizationId)
    {
        return $query
            ->whereHas('organizationMembers', function ($q) use ($organizationId) {
                $q->where('organization_id', $organizationId);
            })
        ;
    }


    /**
     * user greetings
     */
    public function greeting()
    {
        $time = \Carbon\Carbon::now()->format('H');
        $data = [
            'title' => $this->title(),
            'name' => $this->name
        ];
        $greeting = (int) $time > 12 ? trans('app.greeting-user-afternoon', $data) : trans('app.greeting-user-morning', $data);

        return $greeting;
    }

    public function title()
    {
        switch ($this->role) {
            case 'doctor':
                return 'Dr.';

            default:
                return '';
        }
    }

    public function titleAndName()
    {
        return $this->title() . ' ' . $this->first_name;
    }

    public function nameInitials()
    {
        // return strtoupper(substr($this->name));
        return strtoupper(
            substr($this->first_name, 0, 1)
            . '' .
            substr($this->last_name, 0, 1)
        );
    }

    public function currentOrgName()
    {
        $activeOrgId = (int) session('active_organization_id');

        $org = Organization::find($activeOrgId);

        return $org->name ?? '';
    }
}
