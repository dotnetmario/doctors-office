@extends('auth.authlayout')

@section('content')
    @if (session('status'))
        <div class="auth-alert show success" id="loginAlert">
            <i class="bi bi-check2-circle"></i>
            <span>{{ session('status') }}</span>
        </div>
    @endif


    <section class="auth-page active" id="resetPage">

        <div id="resetFormContainer">

            <div class="auth-heading">
                <div class="auth-icon">
                    <i class="bi bi-shield-lock"></i>
                </div>

                <h1>{{ __('auth.set-new-password') }}</h1>
                <p>{{ __('auth.choose-strong-password') }}</p>
            </div>

            <div class="auth-alert" id="resetAlert"></div>

            <form id="resetForm" method="POST" action="{{ route('password.update') }}" novalidate>
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="col-12 mb-3">
                    <label class="form-label">{{ __('auth.email') }}</label>
                    <input type="email" class="form-control @error('email') border border-danger @enderror" name="email"
                        placeholder="doctor@example.com" autocomplete="email" required
                        value="{{ old('email', $request->email) }}">
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>


                <div class="mb-3">
                    <label class="form-label">{{ __('auth.new-password') }}</label>

                    <div class="input-group">
                        <input type="password" class="form-control password-strength-input"
                            placeholder="{{ __('auth.enter-password') }}" autocomplete="new-password" required minlength="8"
                            name="password" value="password1">
                        <button type="button" class="password-toggle" aria-label="Toggle password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>

                    <div class="password-strength visible" id="resetStrength">
                        <div class="strength-bars">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <div class="strength-label fs-5">{{ __('auth.password-strength') }}:
                            <strong>
                                <i class="bi bi-emoji-frown"></i>
                            </strong>
                        </div>
                    </div>

                    <div class="form-hint">{{ __('auth.password-hint') }}</div>
                </div>

                <div class="mb-4">
                    <label class="form-label">{{ __('auth.confirm-password') }}</label>

                    <div class="input-group">
                        <input type="password" class="form-control" placeholder="{{ __('auth.confirm-password') }}"
                            autocomplete="new-password" required minlength="8" value="password1"
                            name="password_confirmation">
                        <button type="button" class="password-toggle" aria-label="Toggle password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-auth">
                    {{ __('auth.reset-password') }}
                    <i class="bi bi-check2-circle"></i>
                </button>
            </form>

            <div class="auth-footer">
                <a href="{{ route('login') }}">
                    <i class="bi bi-arrow-left me-1"></i>
                    {{ __('auth.back-sign-in') }}
                </a>
            </div>
        </div>
    </section>
@endsection