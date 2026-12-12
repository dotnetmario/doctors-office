@extends('doctor.doctorlayout')

@section('title')
    <div>
        <h4 class="mb-1">{{ __('app.workspace-patients') }}</h4>
        <p class="text-muted-custom mb-0">
            {{ __('app.manage-patients') }}
        </p>
    </div>

    <button class="btn btn-primary-custom create-patient">
        <i class="bi bi-plus-lg"></i>
        {{ __('app.add-patients') }}
    </button>
    <input type="hidden" id="createPatientRoute" value="{{ route('patients.create') }}">
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon teal">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
                <div class="stat-value" id="totalPatients">{{ $statistics['total'] ?? '--' }}</div>
                <div class="stat-label">{{ __('app.total-patients') }}</div>
                <div class="stat-caption">{{ __('app.registred-patients') }}</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon green">
                        <i class="bi bi-person-check"></i>
                    </div>
                </div>
                <div class="stat-value" id="activePatients">{{ $statistics['active'] ?? '--' }}</div>
                <div class="stat-label">{{ __('app.active-patients') }}</div>
                <div class="stat-caption">{{ __('app.ongoing-activity-patients') }}</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon blue">
                        <i class="bi bi-person-plus"></i>
                    </div>
                </div>
                <div class="stat-value" id="newPatients">{{ $statistics['new'] ?? '--' }}</div>
                <div class="stat-label">{{ __('app.new-patients') }}</div>
                <div class="stat-caption">{{ __('app.registred-this-month') }}</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon orange">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>
                <div class="stat-value">--</div>
                <div class="stat-label">{{ __('app.appointment-today') }}</div>
                <div class="stat-caption">{{ __('app.scheduled-patient-visit') }}</div>
            </div>
        </div>
    </div>




    <div class="patient-card-table">
        <div class="section-header">
            <div>
                <h5 class="section-heading">{{ __('app.patient-directory') }}</h5>
                <p class="section-description">
                    {{ __('app.patient-directory-info') }}
                </p>
            </div>

            <button class="btn btn-outline-custom commingsoon">
                <i class="bi bi-download me-1"></i>
                {{ __('app.export') }}
            </button>
        </div>


        <!-- SEARCH AND FILTERS -->
        <div class="d-flex flex-wrap gap-2 mb-3">
            <div class="input-group search-box">
                <span class="input-group-text btn btn-outline-custom">
                    <i class="bi bi-search"></i>
                </span>
                <input type="search" id="patientSearch" class="form-control search-field-group"
                    placeholder="{{ __('app.searchable-fields') }}">
            </div>

            <select class="form-select" id="statusFilter" style="width:145px;">
                <option value="">{{ __('app.all-statuses') }}</option>
                <option value="active">{{ __('app.active') }}</option>
                <option value="inactive">{{ __('app.archived') }}</option>
            </select>

            <select class="form-select" id="genderFilter" style="width:145px;">
                <option value="">{{ __('app.all-genders') }}</option>
                <option value="female">{{ __('app.gender-female') }}</option>
                <option value="male">{{ __('app.gender-male') }}</option>
            </select>

            <button class="btn btn-outline-custom commingsoon" id="resetFilters">
                <i class="bi bi-arrow-counterclockwise me-1"></i>
                {{ __('app.reset') }}
            </button>
        </div>


        <!-- RESULTS SUMMARY -->

        <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="text-muted-custom" style="font-size:11px;">
                {{-- {{ __('app.showing') }} <strong id="visibleCount">15</strong> {{ __('app.patients') }} --}}
            </div>

            <select class="form-select" id="sortPatients" style="width:155px;">
                <option value="">{{ __('app.sort-by') }}</option>
                <option value="first_name">{{ __('app.name') }}</option>
                <option value="last_visit_at">{{ __('app.last-visit') }}</option>
                <option value="next_appointment">{{ __('app.next-appointment') }}</option>
            </select>
        </div>

        <div class="table-responsive">
            @if($patients->isNotEmpty())
                <table class="table align-middle custom-table">
                    <colgroup>
                        <col style="width: 25%">
                        <col style="width: 25%">
                        <col style="width: 15%">
                        <col style="width: 15%">
                        <col style="width: 20%">
                        {{--
                        <col style="width: 10%"> --}}
                    </colgroup>
                    <thead>
                        <tr>
                            <th>{{ __('app.patient') }}</th>
                            <th>{{ __('app.contact') }}</th>
                            <th>{{ __('app.age') }}</th>
                            <th>{{ __('app.status') }}</th>
                            <th>{{ __('app.actions') }}</th>
                            {{-- <th class="text-end">{{ __('app.details') }}</th> --}}
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($patients as $key => $patient)
                            <tr class="expandable-row" data-bs-target="#patientDetails-{{ $key }}" data-id="{{ $patient->id }}"
                                data-first-name="{{ $patient->first_name }}" data-last-name="{{ $patient->last_name }}"
                                data-patient-reference="{{ $patient->reference }}" data-phone="{{ $patient->phone }}"
                                data-email="{{ $patient->email }}" data-dateofbirth="{{ $patient->date_of_birth }}"
                                data-age="{{ \Carbon\Carbon::parse($patient->date_of_birth)->age }}"
                                data-gender="{{ $patient->gender }}" data-genderlang="{{ __('app.gender-' . $patient->gender) }}"
                                data-status="{{ $patient->status }}" data-statushtml="{{ $patient->statusHtml }}"
                                data-avatarhtml="{{ $patient->avatarHtml }}"
                                data-organization-name="{{ $patient->organization->name }}"
                                data-first-visit="{{\Carbon\Carbon::parse($patient->first_visit_at)->format('d M Y | H:i') }}"
                                data-last-visit="{{\Carbon\Carbon::parse($patient->last_visit_at)->format('d M Y | H:i') }}"
                                data-created="{{\Carbon\Carbon::parse($patient->created_at)->format('d M Y | H:i') }}"
                                data-address="{{ $patient->address }}" data-preferred-contact="{{ $patient->preferred_contact }}"
                                data-preferred-contact-lang="{{ __('app.contact-' . $patient->preferred_contact) }}"
                                data-insurance="{{ $patient->insurance }}" data-insurance-number="{{ $patient->insurance_number }}"
                                data-update-patient-route={{ route('patients.update', ['id' => $patient->id]) }}
                                {{-- data-archive-patient-route={{ route('patients.archive', ['id' => $patient->id]) }}
                                data-restore-patient-route={{ route('patients.restore', ['id' => $patient->id]) }} --}}
                                data-destroy-patient-route={{ route('patients.destroy', ['id' => $patient->id]) }}>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="d-none d-md-block">
                                            {!! $patient->avatarHtml !!}
                                        </div>
                                        <div>
                                            <div class="fw-semibold fs-6">{{ $patient->first_name }} {{ $patient->last_name }}</div>
                                            <small class="text-muted-custom fs-6">{{ $patient->reference }}</small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="fw-semibold fs-6">{{ $patient->phone }}</div>
                                    <small class="text-muted-custom fs-6">{{ $patient->email }}</small>
                                </td>

                                <td>
                                    <div class="fw-semibold fs-6">{{ \Carbon\Carbon::parse($patient->date_of_birth)->age }}</div>
                                    <small class="text-muted-custom fs-6">{{ __('app.gender-' . $patient->gender) }}</small>
                                </td>

                                <td>
                                    {!! $patient->statusHtml !!}
                                </td>

                                <td>
                                    <button class="btn btn-primary-custom btn-icon fs-6 view-patient m-1" title="{{ __('app.view') }}"
                                        data-patient-reference="{{ $patient->reference }}">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>
                                    <button id="edit-patient-{{ $patient->id }}"
                                        {{-- class="btn btn-soft btn-icon fs-4 text-warning edit-patient m-1" --}}
                                        class="btn btn-warning-custom btn-icon fs-6 text-warning edit-patient m-1"
                                        title="{{ __('app.edit') }}" data-patient-reference="{{ $patient->reference }}">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    {{-- <button class="btn btn-soft btn-icon fs-4 text-danger destroy-patient m-1" --}}
                                    <button class="btn btn-danger-custom btn-icon fs-6 text-danger destroy-patient m-1"
                                        title="{{ __('app.delete') }}" data-patient-reference="{{ $patient->reference }}">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                    {{-- @if($patient->status === 'active')
                                    <button class="btn btn-soft btn-icon fs-4 text-danger archive-patient m-1"
                                        title="{{ __('app.archive') }}" data-patient-reference="{{ $patient->reference }}">
                                        <i class="bi bi-archive-fill"></i>
                                    </button>
                                    @else
                                    <button class="btn btn-soft btn-icon fs-4 text-danger restore-patient m-1"
                                        title="{{ __('app.restore') }}" data-patient-reference="{{ $patient->reference }}">
                                        <i class="bi bi-archive-fill"></i>
                                    </button>
                                    @endif --}}
                                </td>
                                {{-- <td class="text-end">
                                    <button class="expand-btn" type="button" aria-label="Expand patient details">
                                        <i class="bi bi-chevron-down"></i>
                                    </button>
                                </td> --}}
                            </tr>

                            <!-- Hidden details row -->
                            <tr class="details-row">
                                <td colspan="6" class="p-0 border-0">
                                    <div class="collapse" id="patientDetails-{{ $key }}">
                                        <div class="details-content">
                                            <div class="details-heading">
                                                <i class="bi bi-person-lines-fill"></i>
                                                {{ __('app.additional-patient-info') }}
                                            </div>

                                            <div class="row g-3">
                                                <div class="col-md-4">
                                                    <div class="detail-label fs-6">{{ __('app.establishment') }}</div>
                                                    <div class="detail-value fs-6">{{ $patient->organization->name }}</div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="detail-label fs-6">{{ __('app.first-visit') }}</div>
                                                    <div class="detail-value fs-6">
                                                        {{\Carbon\Carbon::parse($patient->first_visit_at)->format('d M Y | H:i') }}
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="detail-label fs-6">{{ __('app.last-visit') }}</div>
                                                    <div class="detail-value fs-6">
                                                        {{\Carbon\Carbon::parse($patient->last_visit_at)->format('d M Y | H:i') }}
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="detail-label fs-6">{{ __('app.address') }}</div>
                                                    <div class="detail-value fs-6">{{ $patient->address }}</div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="detail-label fs-6">{{ __('app.preferred-contact') }}</div>
                                                    <div class="detail-value fs-6">
                                                        {{ __('app.contact-' . $patient->preferred_contact) }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {!! $patients->links() !!}
            @else
                <div class="empty-state">
                    <i class="bi bi-people"></i>
                    <h6 class="fw-bold">{{ __('app.no-patients-found') }}</h6>
                    <p class="small mb-0">{{ __('app.no-patients-found-info') }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- quick patient view --}}
    @include('doctor.modals.view-patient-modal')
    {{-- create / update patient view --}}
    @include('doctor.modals.manage-patient-modal')
    {{-- archive / restore / destroy --}}
    @include('doctor.modals.archive-patient-modal')
@endsection