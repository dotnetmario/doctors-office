@extends('auth.authlayout')

@section('content')
    {{-- Failed request --}}
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <div class="auth-alert show error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span>{{ $error }}</span>
            </div>
        @endforeach
    @endif


    <section class="auth-page active" id="forgotPage">
        {{-- email was sent successfully --}}
        @if (session('status'))
            <div class="success-state active" id="forgotSuccess">

                <div class="success-icon">
                    <i class="bi bi-envelope-check"></i>
                </div>

                <h2>{{ __('auth.check-inbox') }}</h2>

                <p>{{ __('auth.check-inbox-info') }}</p>

                <p class="small">{{ __('auth.check-inbox-spam') }}</p>

                <a href="{{ route('login') }}" class="btn-auth mt-3">
                    {{ __('auth.back-sign-in') }}
                </a>

            </div>
        @else

            <div id="forgotFormContainer">

                <div class="auth-heading">
                    <div class="auth-icon">
                        <i class="bi bi-envelope"></i>
                    </div>

                    <h1>{{ __('auth.forgot-password') }}</h1>
                    <p>{{ __('auth.forgot-password-message') }}</p>
                </div>

                <div class="auth-alert" id="forgotAlert"></div>

                <form id="forgotForm" method="POST" action="{{ route('password.email') }}" novalidate>
                    @csrf

                    <div class="mb-4">
                        <label class="form-label">{{ __('auth.email') }}</label>
                        <input type="email" name="email" class="form-control" placeholder="doctor@example.com"
                            autocomplete="email" required value="mario@email.com">
                    </div>

                    <button type="submit" class="btn-auth">
                        {{ __('auth.reset-instructions') }}
                        <i class="bi bi-send"></i>
                    </button>

                </form>

                <div class="auth-footer">
                    <a href="{{ route('login') }}">
                        <i class="bi bi-arrow-left me-1"></i>
                        {{ __('auth.back-sign-in') }}
                    </a>
                </div>
            </div>
        @endif
    </section>
@endsection