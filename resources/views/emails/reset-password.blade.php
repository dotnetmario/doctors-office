@extends('emails.layouts.master')

@section('content')

    <h2 style="color:#0F172A; margin-bottom:15px;">
        Reset your password
    </h2>

    <p>
        Hello {{ $user->name }},
    </p>

    <p>
        We received a request to reset the password
        associated with your Medical SaaS account.
    </p>

    <p style="margin:30px 0; text-align:center;">
        <a href="{{ $url }}" style="
                display:inline-block;
                background:#0D9488;
                color:#ffffff;
                padding:14px 28px;
                border-radius:8px;
                text-decoration:none;
                font-weight:bold;
           ">
            Reset Password
        </a>
    </p>

    <p>
        This link will expire in
        {{ config('auth.passwords.users.expire') }} minutes.
    </p>

    <p>
        If you didn't request a password reset,
        you can safely ignore this email.
    </p>

@endsection