@extends('auth.authlayout')

@section('content')
    <section class="auth-page active" id="registerPage">

        <div class="auth-heading">
            <div class="auth-icon">
                <i class="bi bi-person-plus"></i>
            </div>

            <h1>{{ __('auth.register-title') }}</h1>
            <p>{{ __('auth.register-subtitle') }}</p>
        </div>

        <form id="registerForm" method="post" action="{{ route('register') }}" novalidate>
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('auth.firstname') }}</label>
                    <input type="text" class="form-control @error('first_name') border border-danger @enderror"
                        name="first_name" placeholder="Ahmed" autocomplete="firstname" required
                        value="{{ old('first_name') ?? 'mario' }}">
                    @error('first_name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('auth.lastname') }}</label>
                    <input type="text" class="form-control @error('last_name') border border-danger @enderror"
                        name="last_name" placeholder="Alaoui" autocomplete="lastname" required
                        value="{{ old('last_name') ?? 'mario' }}">
                    @error('last_name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">{{ __('auth.email') }}</label>
                    <input type="email" class="form-control @error('email') border border-danger @enderror" name="email"
                        placeholder="doctor@example.com" autocomplete="email" required
                        value="{{ old('email') ?? 'mario@email.com' }}">
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">{{ __('auth.phone') }}</label>
                    <input type="tel" class="form-control @error('phone') border border-danger @enderror" name="phone"
                        placeholder="+212 6 XX XXX XXX" autocomplete="tel" value="{{ old('phone') }}">
                    @error('phone')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>


                <div class="col-12">
                    <div class="mb-3">
                        <label class="form-label">{{ __('auth.i-am') }}</label>
                        <select class="form-select" id="registerRole" name="role">
                            <option value="patient">{{ __('auth.patient') }}</option>
                            <option value="doctor">{{ __('auth.doctor') }}</option>
                            <option value="receptionist">{{ __('auth.receptionist') }}</option>
                            <option value="nurse">{{ __('auth.nurse') }}</option>
                            {{-- <option value="secretary">{{ __('auth.secretary') }}</option> --}}
                        </select>
                    </div>
                </div>
                {{-- professional_title license_number --}}

                <div class="col-12 d-none" id="doctorInfo">
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label">{{ __('auth.professional-title') }}</label>
                            <input type="text"
                                class="form-control @error('professional_title') border border-danger @enderror"
                                name="professional_title" placeholder="{{ __('auth.professional-title') }}"
                                autocomplete="professional-title" value="{{ old('professional_title') ?? 'Cardiologist Specialist' }}">
                            @error('professional_title')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label">{{ __('auth.license-number') }}</label>
                            <input type="text"
                                class="form-control @error('license_number') border border-danger @enderror"
                                name="license_number" placeholder="{{ __('auth.license-number') }}"
                                autocomplete="license-number" value="{{ old('license_number') ?? 'AEWRF123' }}">
                            @error('license_number')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>


                <div class="col-md-6">
                    <label class="form-label">{{ __('auth.password') }}</label>
                    <div class="input-group">
                        <input type="password"
                            class="form-control password-strength-input @error('password') border border-danger @enderror"
                            name="password" placeholder="{{ __('auth.create-password') }}" autocomplete="new-password"
                            required minlength="8" value="password">
                        <button type="button" class="password-toggle" aria-label="Toggle password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('auth.confirm-password') }}</label>
                    <div class="input-group">
                        <input type="password" class="form-control @error('password') border border-danger @enderror"
                            placeholder="{{ __('auth.repeat-password') }}" name="password_confirmation"
                            autocomplete="new-password" required minlength="8" value="password">
                        <button type="button" class="password-toggle" aria-label="Toggle password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                @error('password')
                    <span class="text-danger">{{ $message }}</span>
                @enderror

                <div class="password-strength" id="registerStrength">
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



            </div>


            <div class="form-check mt-4 mb-4">
                <input class="form-check-input @error('terms_and_privacy') text-danger @enderror" type="checkbox"
                    name="terms_and_privacy" id="acceptTerms" required checked>
                <label class="form-check-label @error('terms_and_privacy') text-danger @enderror" for="acceptTerms">
                    {!! __('auth.agree_terms', ['terms' => '<a href="' . route('terms_of_service') . '">' . __('auth.terms_of_service') . '</a>', 'privacy' => '<a href="' . route('privacy_policy') . '">' . __('auth.privacy_policy') . '</a>']) !!}
                </label>

                @error('terms_and_privacy')
                    <span class="text-danger d-block">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn-auth">
                {{ __('auth.create-account') }}
                <i class="bi bi-arrow-right"></i>
            </button>
        </form>

        <div class="auth-footer">
            {{ __('auth.already-have-account') }}
            <a href="{{ route('login') }}">{{ __('auth.sign-in') }}</a>
        </div>
    </section>
@endsection