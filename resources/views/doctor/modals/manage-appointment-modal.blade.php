{{-- reopen the create/edit modal in case the user have made a validation error --}}
@if(session('edit-appointment') || session('create-appointment') || request('create-appointment'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('manageAppointmentModal')).show();
        });
    </script>
@endif

<div class="modal fade" id="manageAppointmentModal" tabindex="-1" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="appointment-icon patient-detail-avatar fs-2 icon-green">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div>
                        <h5
                            class="modal-title fw-bold mb-1 update-appointment-title {{ session('edit-appointment') ? '' : 'd-none' }}">
                            {{ __('app.update-appointment') }}
                        </h5>

                        <h5
                            class="modal-title fw-bold mb-1 create-appointment-title {{ session('edit-appointment') ? 'd-none' : '' }}">
                            {{ __('app.create-appointment') }}
                        </h5>
                    </div>
                </div>
                <button class="btn-close fs-4" data-bs-dismiss="modal"></button>
            </div>


            <div class="modal-body">
                <form method="post" id="manageAppointmentForm" enctype="multipart/form-data"
                    action="{{ session('edit-appointment') ? route('appointments.update', ['appointment' => session('edit-appointment')]) : route('appointments.create') }}">
                    @csrf

                    <div class="mb-4 row">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-person text-primary-custom me-2"></i>
                            {{ __('app.personal-information') }}
                        </h6>

                        <div class="col-md-6 col-12 mb-3">
                            <label class="form-label">
                                {{ __('app.patient') }} <span class="text-danger">*</span>
                            </label>

                            <div class="position-relative">
                                <input type="hidden" id="patientSearchRoute" value="{{ route('patients.search') }}">
                                <input type="text" class="form-control" id="patientSearch"
                                    placeholder="{{ __('app.search-patient-block-info') }}">

                                <div class="list-group position-absolute w-100 shadow d-none" id="patientResults"
                                    style="z-index: 1050;max-height: 250px;overflow-y: scroll;"></div>

                                <div class="empty-state p-1 d-none" id="patientResultsEmptyState">
                                    <i class="bi bi-people text-success m-0"></i>
                                    <h6 class="fw-bold">{{ __('app.no-patients-found') }}</h6>
                                    <a class="btn btn-primary-custom" href="{{ route('patients.create') }}">
                                        {{ __('app.create-patient') }}
                                    </a>
                                </div>
                            </div>

                            <div
                                class="list-group-item list-group-item-action appointment-patient-search-info py-3 fw-bold fs-6 {{ (session('edit-appointment') || session('create-appointment') || request('create-appointment')) ? '' : 'd-none' }}">
                                <span class="fw-bold w-100 mb-2 d-block">
                                    <i class="bi bi-person-fill text-success"></i>
                                    <span
                                        class="patient-name">{{ old('practice_patient_name') ?? request('practice_patient_name') ?? '' }}</span>
                                </span>
                                <span class="d-flex justify-content-between text-secondary">
                                    <span>
                                        <i class="bi bi-person-vcard-fill text-success"></i>
                                        <span
                                            class="patient-reference">{{ old('practice_patient_reference') ?? request('practice_patient_reference') ?? '' }}</span>
                                    </span>
                                    <span>
                                        <i class="bi bi-telephone-fill text-success"></i>
                                        <span
                                            class="patient-phone">{{ old('practice_patient_phone') ?? request('practice_patient_phone') ?? '' }}</span>
                                    </span>
                                </span>
                            </div>

                            <input type="hidden" class="patient-name" name="practice_patient_name"
                                value="{{ old('practice_patient_name') ?? request('practice_patient_name') ?? '' }}">
                            <input type="hidden" class="patient-reference" name="practice_patient_reference"
                                value="{{ old('practice_patient_reference') ?? request('practice_patient_reference') ?? '' }}">
                            <input type="hidden" class="patient-phone" name="practice_patient_phone"
                                value="{{ old('practice_patient_phone') ?? request('practice_patient_phone') ?? '' }}">

                            <input type="hidden" name="practice_patient_id" id="selectedPatientId"
                                value="{{ old('practice_patient_id') ?? request('practice_patient_id') ?? '' }}">

                            @error('practice_patient_id')
                                <span class="text-danger error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6 col-12 mb-3">
                            <label class="form-label">
                                {{ __('app.doctor') }} <span class="text-danger">*</span>
                            </label>

                            <select class="form-select" name="doctor_user_id" id="doctor_user_id" required>
                                <option value="">{{ __('app.select-doctor') }}</option>
                                @foreach ($organizationDoctors as $doctor)
                                    <option value="{{ $doctor->id }}" {{ old('doctor_user_id') == $doctor->id ? 'selected' : '' }}>
                                        {{ $doctor->name }} | {{ $doctor->email }}
                                    </option>
                                @endforeach
                            </select>

                            @error('doctor_user_id')
                                <span class="text-danger error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6 col-12 mb-3">
                            <label class="form-label">
                                {{ __('app.appointment-type') }} <span class="text-danger">*</span>
                            </label>

                            <select class="form-select" name="appointment_type" class="appointment_type"
                                id="appointment_type">
                                <option value="">{{ __('app.select-appointment-type') }}</option>
                                <option value="consultation" {{ old('appointment_type') === 'consultation' ? 'selected' : '' }}>
                                    {{ __('app.appointment-type-consultation') }}
                                </option>
                                <option value="follow_up" {{ old('appointment_type') === 'follow_up' ? 'selected' : '' }}>
                                    {{ __('app.appointment-type-follow_up') }}
                                </option>
                                <option value="checkup" {{ old('appointment_type') === 'checkup' ? 'selected' : '' }}>
                                    {{ __('app.appointment-type-checkup') }}
                                </option>
                                <option value="emergency" {{ old('appointment_type') === 'emergency' ? 'selected' : '' }}>
                                    {{ __('app.appointment-type-emergency') }}
                                </option>
                                <option value="other" {{ old('appointment_type') === 'other' ? 'selected' : '' }}>
                                    {{ __('app.appointment-type-other') }}
                                </option>
                            </select>

                            @error('appointment_type')
                                <span class="text-danger error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6 col-12 mb-3">
                            <label class="form-label">
                                {{ __('app.appointment-status') }} <span class="text-danger">*</span>
                            </label>

                            <select class="form-select" name="status" class="appointment_status" id="appointment_status"
                                required>
                                <option value="">{{ __('app.select-appointment-status') }}</option>
                                <option value="confirmed" {{ old('status') === 'confirmed' ? 'selected' : '' }}>
                                    {{ __('app.appointment-status-confirmed') }}
                                </option>
                                <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>
                                    {{ __('app.appointment-status-pending') }}
                                </option>
                                <option value="cancelled" {{ old('status') === 'cancelled' ? 'selected' : '' }}>
                                    {{ __('app.appointment-status-cancelled') }}
                                </option>
                                <option value="rejected" {{ old('status') === 'rejected' ? 'selected' : '' }}>
                                    {{ __('app.appointment-status-rejected') }}
                                </option>
                                <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>
                                    {{ __('app.appointment-status-completed') }}
                                </option>
                                <option value="no_show" {{ old('status') === 'no_show' ? 'selected' : '' }}>
                                    {{ __('app.appointment-status-no_show') }}
                                </option>
                            </select>

                            @error('status')
                                <span class="text-danger error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-12 mb-3">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">
                                        {{ __('app.appointment-date') }} <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" class="form-control" name="date" id="appointment_date"
                                        required="" value="{{ old('date') }}">

                                    @error('date')
                                        <span class="text-danger error-message">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6 col-12">
                                    <label class="form-label">
                                        {{ __('app.appointment-start-time') }} <span class="text-danger">*</span>
                                    </label>
                                    <input type="time" class="form-control" name="starts_at" id="appointment_start"
                                        required="" value="{{ old('starts_at') }}">

                                    @error('starts_at')
                                        <span class="text-danger error-message">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6 col-12">
                                    <label class="form-label">
                                        {{ __('app.appointment-end-time') }} <span class="text-danger">*</span>
                                    </label>
                                    <input type="time" class="form-control" name="ends_at" id="appointment_end"
                                        required="" value="{{ old('ends_at') }}">

                                    @error('ends_at')
                                        <span class="text-danger error-message">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label">
                                {{ __('app.appointment-notes') }}
                            </label>

                            <textarea class="form-control appointment_notes" name="notes" id="appointment_notes"
                                rows="3" placeholder="{{ __('app.notes-info') }}">{{ old('notes') }}</textarea>

                            @error('notes')
                                <span class="text-danger error-message">{{ $message }}</span>
                            @enderror
                        </div>


                        <div id="appointment-patient-records-block-wrapper" class="col-12 mt-4">
                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-file-text text-primary-custom me-2"></i>
                                {{ __('app.appointment-patient-records') }}
                            </h6>

                            <div id="appointment-patient-records-block">
                                <div class="appointment-patient-record-item mb-3 p-3">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <label class="form-label mb-0">{{ __('app.title') }}</label>
                                            <button
                                                class="remove-appointment-patient-records-item btn btn-danger-soft m-2">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                        <input type="text" class="form-control w-100 mb-3"
                                            name="appointment_patient_record_title[]"
                                            placeholder="{{ __('app.patient-record-title-info') }}" required>
                                    </div>
                                    <div>
                                        <label class="form-label">{{ __('app.notes') }}</label>
                                        <textarea class="form-control w-100 mb-3"
                                            name="appointment_patient_record_notes[]" rows="3"
                                            placeholder="{{ __('app.notes-info') }}"></textarea>
                                    </div>

                                    <div class="upload-zone">
                                        <input type="file" class="upload-zone-input"
                                            name="appointment_patient_record_file[]"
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


                            <button class="btn btn-outline-custom w-100" id="add-appointment-patient-record">
                                <i class="bi bi-plus-circle mx-2 fs-5"></i>
                                {{ __('app.add-appointment-record') }}
                            </button>
                        </div>

                    </div>
                </form>
            </div>

            <div class="modal-footer mt-3">
                <button class="btn btn-primary-custom" type="submit" form="manageAppointmentForm">
                    <span class="update-appointment-title {{ session('edit-appointment') ? '' : 'd-none' }}">
                        {{ __('app.update-appointment') }}
                    </span>
                    <span class="create-appointment-title {{ session('edit-appointment') ? 'd-none' : '' }}">
                        {{ __('app.create-appointment') }}
                    </span>
                </button>
                <button class="btn btn-danger-soft" data-bs-dismiss="modal">
                    {{ __('app.close') }}
                </button>
            </div>
        </div>
    </div>
</div>