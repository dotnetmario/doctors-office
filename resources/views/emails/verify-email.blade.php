@extends('emails.layouts.master')

@section('content')

    <h2 style="color:#0F172A;">
        Verify your email address
    </h2>

    <p>
        Hello {{ $user->name }},
    </p>

    <p>
        Thank you for registering with
        {{ config('app.name') }}.
    </p>

    <p>
        Please verify your email address to activate
        your account and continue using the platform.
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
            Verify Email Address
        </a>
    </p>

    <p>
        If you didn't create this account,
        you can safely ignore this email.
    </p>

@endsection