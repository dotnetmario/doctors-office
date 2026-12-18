<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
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

    /**
     * SCOPES
     */

    public function scopeActiveInOrganization($query, $organizationId)
    {
        return $query
            ->where('status', 'active')
            ->whereHas('organizationMembers', function ($q) use ($organizationId) {
                $q->where('organization_id', $organizationId);
            })
        ;
    }
}
