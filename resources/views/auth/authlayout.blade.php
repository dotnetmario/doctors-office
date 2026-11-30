<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="shortcut icon" href="assets/images/favicon.svg" type="image/x-icon">
    
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="{{ asset('js/bootstrap.js') }}"></script>
    <script src="{{ asset('js/jquery.js') }}"></script>
</head>

<body>
    <div class="auth-wrapper">

        <div class="auth-decoration one"></div>
        <div class="auth-decoration two"></div>

        <div class="auth-container">

            <!-- BRAND -->
            <div class="text-center">
                <a href="#" class="auth-brand">
                    <div class="brand-icon">
                        <i class="bi bi-heart-pulse-fill"></i>
                    </div>
                    <div class="brand-name">Medi<span>Care</span></div>
                </a>
            </div>

            <div class="auth-card" id="authCard">
                @yield('content')
            </div>

            <div class="auth-bottom">
                <div class="mb-2">
                    {{-- <a href="#">{{ __('app.help-center') }}</a> --}}
                    <a href="{{ route('privacy_policy') }}">{{ __('app.privacy') }}</a>
                    <a href="{{ route('terms_of_service') }}">{{ __('app.terms') }}</a>
                </div>

                <div>
                    © <span id="currentYear"></span> {{ config('app.name') }}. {{ __('app.all-rights-reserved') }}
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/custom.js') }}"></script>
</body>

</html>