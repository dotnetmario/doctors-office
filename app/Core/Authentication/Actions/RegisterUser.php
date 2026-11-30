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
            // 'status' => ['required', 'string', Rule::in(['active', 'suspended', 'pending'])],
            'password' => ['required', 'string', Password::default(), 'confirmed'],
            'terms_and_privacy' => ['required', 'accepted']
        ])->validate();

        // normalize the phone number
        $phone = null;
        if (!empty($input['phone'])) {
            $phone = preg_replace('/\s+/', '', $input['phone']);

            if (str_starts_with($phone, '0')) {
                $phone = '+212' . substr($phone, 1);
            }
        }

        return User::create([
            'first_name' => $input['first_name'],
            'last_name' => $input['last_name'],
            'email' => $input['email'],
            'phone' => $phone,
            'status' => $input['status'] ?? 'pending',
            'password' => Hash::make($input['password']),
            'terms_and_privacy' => true
        ]);
    }
}