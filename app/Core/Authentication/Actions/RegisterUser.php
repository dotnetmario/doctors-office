<?php

namespace App\Core\Authentication\Actions;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Illuminate\Validation\Rules\Password;

class RegisterUser implements CreatesNewUsers
{
    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'phone' => ['nullable', 'string', 'regex:/^(?:\+212|0)[67](?: ?\d){8}$/', Rule::unique('users', 'phone')],
            'role' => ['required', 'string', Rule::in(['patient', 'doctor', 'receptionist', 'nurse'])],
            'password' => ['required', 'string', Password::default(), 'confirmed'],
            'terms_and_privacy' => ['required', 'accepted'],
            // doctor specofic fields
            'professional_title' => ['required_if:role,doctor', 'string', 'max:255'],
            'license_number' => ['required_if:role,doctor', 'string', 'max:255']
        ])->validate();

        // normalize the phone number
        $phone = null;
        if (!empty($input['phone'])) {
            $phone = preg_replace('/\s+/', '', $input['phone']);

            if (str_starts_with($phone, '0')) {
                $phone = '+212' . substr($phone, 1);
            }
        }

        $user = User::create([
            'first_name' => $input['first_name'],
            'last_name' => $input['last_name'],
            'email' => $input['email'],
            'phone' => $phone,
            'role' => $input['role'] ?? 'patient',
            'status' => $input['status'] ?? 'pending',
            'password' => Hash::make($input['password']),
            'terms_and_privacy' => true
        ]);

        if ($input['role'] === 'doctor') {
            $doctorProfile = $user->doctorProfile()->create([
                'professional_title' => $input['professional_title'],
                'license_number' => $input['license_number']
            ]);
        }

        return $user;
    }
}