{{-- reopen the create/edit modal in case the user have made a validation error --}}
@if(session('edit-patient') || session('create-patient'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('managePatientModal')).show();
        });
    </script>
@endif


<div class="modal fade" id="managePatientModal" tabindex="-1" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="patient-detail-avatar patient-avatar">
                        @if(session('edit-patient-avatarhtml'))
                            {!! session('edit-patient-avatarhtml') !!}
                        @else
                            <i class="bi bi-person-plus-fill patient-detail-avatar fs-2"></i>
                        @endif
                    </div>
                    {{-- add new patient --}}
                    <div class="create-patient-title-block @if(session('edit-patient')) d-none @endif()">
                        <h5 class="modal-title fw-bold create-patient-title">{{ __('app.add-new-patient') }}</h5>
                    </div>
                    {{-- update patient --}}
                    <div class="edit-patient-title-block @if(!session('edit-patient')) d-none @endif()">
                        <h5 class="modal-title fw-bold edit-patient-title">
                            {{ __('app.edit-patient') }} :
                            <span class="modal-title fw-bold mb-1 patient-fullname">
                                {{ session('edit-patient-name') ? session('edit-patient-name') : '' }}
                            </span>
                        </h5>
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted-custom patient-reference">
                                {{ session('edit-patient-reference') ? session('edit-patient-reference') : '' }}
                            </span>

                            <div class="patient-status-html">
                                {!! session('edit-patient-statushtml') ? session('edit-patient-statushtml') : '' !!}
                            </div>
                        </div>
                    </div>
                </div>
                <button class="btn-close fs-4" data-bs-dismiss="modal"></button>
            </div>


            <div class="modal-body">
                <form method="POST" id="managePatientForm" enctype="multipart/form-data"
                    action="{{ session('edit-patient') ? route('patients.update', ['id' => session('edit-patient')]) : route('patients.create') }}">
                    @csrf
                    <!-- PERSONAL INFO -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-person text-primary-custom me-2"></i>
                            {{ __('app.personal-information') }}
                        </h6>

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label">
                                    {{ __('auth.firstname') }}
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                    class="form-control patient-firstname @error('first_name') border border-danger @enderror"
                                    name="first_name" placeholder="{{ __('auth.firstname') }}" autocomplete="firstname"
                                    value="{{ old('first_name') }}" required>

                                @error('first_name')
                                    <span class="text-danger error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">
                                    {{ __('auth.lastname') }}
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                    class="form-control patient-lastname @error('last_name') border border-danger @enderror"
                                    name="last_name" placeholder="{{ __('auth.lastname') }}" autocomplete="lastname"
                                    value="{{ old('last_name') }}" required>

                                @error('last_name')
                                    <span class="text-danger error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">
                                    {{ __('app.gender') }}
                                    <span class="text-danger">*</span>
                                </label>

                                <select
                                    class="form-select patient-gender @error('gender') border border-danger @enderror"
                                    name="gender" required>
                                    <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>
                                        {{ __('app.gender-male') }}
                                    </option>
                                    <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>
                                        {{ __('app.gender-female') }}
                                    </option>
                                </select>

                                @error('gender')
                                    <span class="text-danger error-message">{{ $message }}</span>
                                @enderror
                            </div>


                            <div class="col-12 col-md-6">
                                <label class="form-label">{{ __('app.date-of-birth') }}</label>

                                <input type="date"
                                    class="form-control patient-dateofbirth @error('date_of_birth') border border-danger @enderror"
                                    name="date_of_birth" placeholder="{{ __('app.address') }}"
                                    autocomplete="date_of_birth" value="{{ old('date_of_birth') }}">

                                @error('date_of_birth')
                                    <span class="text-danger error-message">{{ $message }}</span>
                                @enderror
                            </div>


                            <div class="col-12 col-md-6">
                                <label class="form-label">
                                    {{ __('app.status') }}
                                    <span class="text-danger">*</span>
                                </label>

                                <select
                                    class="form-select patient-status @error('status') border border-danger @enderror"
                                    name="status" required>
                                    <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>
                                        {{ __('app.active') }}
                                    </option>
                                    <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>
                                        {{ __('app.archived') }}
                                    </option>
                                </select>

                                @error('status')
                                    <span class="text-danger error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>


                    <!-- CONTACT -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-telephone text-primary-custom me-2"></i>
                            {{ __('app.contact-information') }}
                        </h6>

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label">{{ __('auth.phone') }}</label>

                                <input type="text"
                                    class="form-control patient-phone @error('phone') border border-danger @enderror"
                                    name="phone" placeholder="{{ __('auth.phone') }}" autocomplete="phone"
                                    value="{{ old('phone') }}">

                                @error('phone')
                                    <span class="text-danger error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">{{ __('auth.email') }}</label>

                                <input type="email"
                                    class="form-control patient-email @error('email') border border-danger @enderror"
                                    name="email" placeholder="{{ __('auth.email') }}" autocomplete="email"
                                    value="{{ old('email') }}">

                                @error('email')
                                    <span class="text-danger error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">{{ __('app.preferred-contact') }}</label>

                                <select
                                    class="form-select patient-preferred-contact @error('preferred_contact') border border-danger @enderror"
                                    name="preferred_contact" required>
                                    <option value="phone" {{ old('preferred_contact') === 'phone' ? 'selected' : '' }}>
                                        {{ __('app.contact-phone') }}
                                    </option>
                                    <option value="email" {{ old('preferred_contact') === 'email' ? 'selected' : '' }}>
                                        {{ __('app.contact-email') }}
                                    </option>
                                    <option value="sms" {{ old('preferred_contact') === 'sms' ? 'selected' : '' }}>
                                        {{ __('app.contact-sms') }}
                                    </option>
                                    <option value="whatsapp" {{ old('preferred_contact') === 'whatsapp' ? 'selected' : '' }}>{{ __('app.contact-whatsapp') }}</option>
                                </select>

                                @error('preferred_contact')
                                    <span class="text-danger error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">{{ __('app.address') }}</label>

                                <input type="text"
                                    class="form-control patient-address @error('address') border border-danger @enderror"
                                    name="address" placeholder="{{ __('app.address') }}" autocomplete="address"
                                    value="{{ old('address') }}">

                                @error('address')
                                    <span class="text-danger error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>


                    <!-- ADMINISTRATIVE -->
                    <div class="mb-3">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-clipboard-check text-primary-custom me-2"></i>
                            {{ __('app.administrative-information') }}
                        </h6>

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label">{{ __('app.insurance-provider') }}</label>

                                <input type="text"
                                    class="form-control patient-insurance @error('insurance') border border-danger @enderror"
                                    name="insurance" placeholder="{{ __('app.insurance-provider') }}"
                                    autocomplete="insurance" value="{{ old('insurance') }}">

                                @error('insurance')
                                    <span class="text-danger error-message">{{ $message }}</span>
                                @enderror
                            </div>


                            <div class="col-12 col-md-6">
                                <label class="form-label">{{ __('app.insurance-number') }}</label>

                                <input type="text"
                                    class="form-control patient-insurance-number @error('insurance_number') border border-danger @enderror"
                                    name="insurance_number" placeholder="{{ __('app.insurance-number') }}"
                                    autocomplete="insurance_number" value="{{ old('insurance_number') }}">

                                @error('insurance_number')
                                    <span class="text-danger error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>


                    <div id="patient-records-block-wrapper" class="col-12 my-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-file-text text-primary-custom me-2"></i>
                            {{ __('app.patient-records') }}
                        </h6>

                        <div id="patient-records-block">
                            <div class="patient-record-item mb-3 p-3">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <label class="form-label mb-0">{{ __('app.title') }}</label>
                                        <button class="remove-patient-records-item btn btn-danger-soft m-2">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                    <input type="text" class="form-control w-100 mb-3"
                                        name="patient_record_title[]"
                                        placeholder="{{ __('app.patient-record-title-info') }}" required>
                                </div>
                                <div>
                                    <label class="form-label">{{ __('app.notes') }}</label>
                                    <textarea class="form-control w-100 mb-3" name="patient_record_notes[]"
                                        rows="3" placeholder="{{ __('app.notes-info') }}"></textarea>
                                </div>

                                <div class="upload-zone">
                                    <input type="file" class="upload-zone-input"
                                        name="patient_record_file[]"
                                        accept=".pdf,.doc,.docx,.png,.jpg,.jpeg,.webp" required>
                                    <div class="upload-zone__inner">
                                        <i class="bi bi-upload upload-zone__icon fs-1"></i>
                                        <p class="upload-zone__text">
                                            <span class="upload-zone__text-file-name d-block"></span>
                                            {{ __('app.upload-instructions') }}
                                            <span class="upload-zone__browse">{{ __('app.browse') }}</span>
                                        </p>
                                        <small class="upload-zone__hint">{{ __('app.upload-files-hint') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <button class="btn btn-outline-custom w-100" id="add-patient-record">
                            <i class="bi bi-plus-circle mx-2 fs-5"></i>
                            {{ __('app.add-patient-record') }}
                        </button>
                    </div>







                    <div class="p-3 rounded-3" style="background:var(--primary-soft);">
                        <div class="d-flex gap-2">
                            <i class="bi bi-shield-check text-primary-custom fs-5"></i>
                            <div>
                                <div class="fw-bold" style="font-size:11px;">{{ __('app.patient-privacy') }}</div>
                                <div class="text-muted-custom" style="font-size:10px;">
                                    {{ __('app.patient-privacy-info') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>


            <div class="modal-footer">
                <button type="button" class="btn btn-danger-soft" data-bs-dismiss="modal">
                    {{ __('app.cancel') }}
                </button>

                <button type="submit" class="btn btn-primary-custom" form="managePatientForm">
                    <i class="bi bi-check2 me-1"></i>
                    {{ __('app.save-patient') }}
                </button>
            </div>
        </div>
    </div>
</div>