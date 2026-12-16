@extends('auth.authlayout')

@section('content')
    @if (session('status'))
        <div class="auth-alert show success" id="loginAlert">
            <i class="bi bi-check2-circle"></i>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <section class="auth-page active" id="loginPage">

        <div class="auth-heading">
            <div class="auth-icon">
                <i class="bi bi-person-lock"></i>
            </div>

            <h1>{{ __('auth.greeting') }}</h1>
            <p>{{ __('auth.call-to-signin') }}</p>
        </div>


        @if($errors->any())
            @foreach ($errors->all() as $error)
                <div class="auth-alert show error" id="loginAlert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>{{ $error }}</span>
                </div>
            @endforeach
        @endif

        <form id="loginForm" method="post" action="{{ route('login') }}" novalidate>
            @csrf
            <div class="mb-3">
                <label class="form-label">{{ __('auth.email') }}</label>
                <input type="email" class="form-control" name="email" placeholder="doctor@example.com" required
                    {{-- value="{{ old('email') ?? 'mario@email.com' }}"> --}}
                    value="{{ old('email') ?? \App\Models\User::first()->email }}">
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <label class="form-label">{{ __('auth.password') }}</label>
                    <a href="{{ route('password.request') }}" class="small fw-semibold">
                        {{ __('auth.forgot-password') }}
                    </a>
                </div>

                <div class="input-group">
                    <input type="password" class="form-control" name="password"
                        placeholder="{{ __('auth.enter-password') }}" required value="password">

                    <button type="button" class="password-toggle" aria-label="Toggle password visibility">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="rememberMe">
                    <label class="form-check-label" for="rememberMe">
                        {{ __('auth.remember-me') }}
                    </label>
                </div>

                <span class="text-muted-custom" style="font-size:11px;">
                    {{ __('auth.secure-access') }}
                </span>

            </div>

            <button type="submit" class="btn-auth">
                {{ __('auth.sign-in') }}
                <i class="bi bi-arrow-right"></i>
            </button>

        </form>

        <div class="auth-footer">
            {{ __('auth.dont-have-account') }}
            <a href="{{ route('register') }}">{{ __('auth.create-account') }}</a>
        </div>
    </section>
@endsection