@extends('doctor.doctorlayout')

@section('title')
    <div>
        <h4 class="mb-1">{{ auth()->user()->currentOrgName() }} {{ __('app.workspace-patients') }}</h4>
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

@section('custom-page-js')
    {{-- preview --}}
    <script src="{{ asset('js/jszip.js') }}"></script>
    <script src="{{ asset('js/docx-preview.js') }}"></script>
    <script src="{{ asset('js/preview.js') }}"></script>
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card-custom patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon teal">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="stat-value" id="totalPatients">{{ $statistics['total'] ?? '--' }}</div>
                </div>
                <div class="stat-label">{{ __('app.total-patients') }}</div>
                <div class="stat-caption">{{ __('app.registred-patients') }}</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card-custom patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon green">
                        <i class="bi bi-person-check"></i>
                    </div>
                    <div class="stat-value" id="activePatients">{{ $statistics['active'] ?? '--' }}</div>
                </div>
                <div class="stat-label">{{ __('app.active-patients') }}</div>
                <div class="stat-caption">{{ __('app.ongoing-activity-patients') }}</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card-custom patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon blue">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <div class="stat-value" id="newPatients">{{ $statistics['new'] ?? '--' }}</div>
                </div>
                <div class="stat-label">{{ __('app.new-patients') }}</div>
                <div class="stat-caption">{{ __('app.registred-this-month') }}</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card-custom patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon orange">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div class="stat-value">{{ $todayAppointments ?? '--' }}</div>
                </div>
                <div class="stat-label">{{ __('app.appointment-today') }}</div>
                <div class="stat-caption">{{ __('app.scheduled-patient-visit') }}</div>
            </div>
        </div>
    </div>




    <div class="patient-card-table">
        <div class="section-header">
            <div>
                <h2 class="section-heading fs-4 text-start">
                    <i class="bi bi-people-fill mx-2 text-success"></i>
                    {{ __('app.patient-directory') }}
                </h2>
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
        <div>
            <form action="{{ route('patients.index') }}" method="get"
                class="row g-2 mb-4 py-3 px-1 px-sm-2 px-md-4 bg-light rounded search-block">
                <div class="col-12 row g-0 my-2">
                    <div class="col-12 col-md-6 my-1 px-md-2">
                        <input type="text" class="form-control" id="searchSearchFilter"
                            placeholder="{{ __('app.searchable-fields') }}" name="search" autocomplete="search"
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-6 col-md-3 my-1 pe-1 pe-sm-2 px-md-2">
                        <select class="form-select" name="status" id="searchStatusFilter">
                            <option value="">{{ __('app.all-statuses') }}</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                                {{ __('app.active') }}
                            </option>
                            <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>
                                {{ __('app.archived') }}
                            </option>
                        </select>
                    </div>

                    <div class="col-6 col-md-3 my-1 ps-1 ps-sm-2 px-md-2">
                        <select class="form-select" name="gender" id="searchGenderFilter">
                            <option value="">{{ __('app.all-genders') }}</option>
                            <option value="male" {{ request('gender') === 'male' ? 'selected' : '' }}>
                                {{ __('app.gender-male') }}
                            </option>
                            <option value="female" {{ request('gender') === 'female' ? 'selected' : '' }}>
                                {{ __('app.gender-female') }}
                            </option>
                        </select>
                    </div>
                </div>

                <div class="col-12 row g-0 my-2 ">
                    <div class="col-12 col-md-6 my-1 px-md-2">
                        <select name="date_filter" class="form-select" id="searchDateFilter">
                            <option value="">{{ __('app.select-range-condition') }}</option>
                            <option value="between" {{ request('date_filter') === 'between' ? 'selected' : '' }}>
                                {{ __('app.between') }}
                            </option>
                            <option value="before" {{ request('date_filter') === 'before' ? 'selected' : '' }}>
                                {{ __('app.before') }}
                            </option>
                            <option value="after" {{ request('date_filter') === 'after' ? 'selected' : '' }}>
                                {{ __('app.after') }}
                            </option>
                        </select>
                        <p id="searchDateFilterHint" class="section-description fw-bold d-none">
                            <i class="bi bi-info-circle mx-1"></i>
                            {{ __('app.select-range-condition-info') }}
                        </p>
                    </div>
                    <div class="col-12 col-md-3 my-1 px-md-2">
                        <input type="date" name="date_from" class="form-control" id="searchDateFilterFrom"
                            value="{{ request('date_from') }}" disabled>
                        <p class="section-description fw-bold">
                            <i class="bi bi-calendar mx-1"></i>
                            {{ __('app.start-date') }}
                        </p>
                    </div>
                    <div class="col-12 col-md-3 my-1 px-md-2">
                        <input type="date" name="date_to" class="form-control" id="searchDateFilterTo"
                            value="{{ request('date_to') }}" disabled>
                        <p class="section-description fw-bold">
                            <i class="bi bi-calendar-check mx-1"></i>
                            {{ __('app.end-date') }}
                        </p>
                    </div>
                </div>

                <div class="col-12 my-2">
                    <div class="float-end">
                        <button class="btn btn-primary-custom my-2 mx-3 float-end" type="submit">
                            <i class="bi bi-search"></i>
                            {{ __('app.search') }}
                        </button>
                        <a href="{{ route('patients.index') }}" class="btn btn-outline-custom my-2 mx-3 float-end">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            {{ __('app.reset') }}
                        </a>
                    </div>
                </div>
            </form>
        </div>

        @php
            $sort = request('sort') ? request('sort') : 'created_at';
            $direction = request('direction') ? request('direction') : 'desc';
            $sortLink = function ($column, $label) use ($sort, $direction) {
                $newDirection = ($sort === $column && $direction === 'desc') ? 'asc' : 'desc';
                $icon = '';
                if ($sort === $column) {
                    $icon = $direction === 'desc' ? ' <i class="bi bi-caret-down-fill"></i>' : ' <i class="bi bi-caret-up-fill"></i>';
                }
                $url = request()->fullUrlWithQuery([
                    'sort' => $column,
                    'direction' => $newDirection,
                ]);
                return '<a href="' . $url . '" class="text-decoration-none">' . $label . $icon . '</a>';
            };
        @endphp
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
                            <th>{!! $sortLink('first_name', __('app.patient')) !!}</th>
                            <th>{!! $sortLink('email', __('app.contact')) !!}</th>
                            <th>{!! $sortLink('date_of_birth', __('app.age')) !!}</th>
                            <th>{!! $sortLink('status', __('app.status')) !!}</th>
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
                                data-age-formatted="{{ $patient->ageFormatted }}" data-gender="{{ $patient->gender }}"
                                data-genderlang="{{ __('app.gender-' . $patient->gender) }}" data-status="{{ $patient->status }}"
                                data-statushtml="{{ $patient->statusHtml }}" data-avatarhtml="{{ $patient->avatarHtml }}"
                                data-organization-name="{{ $patient->organization->name }}"
                                data-first-visit="{{\Carbon\Carbon::parse($patient->first_visit_at)->format('d M Y | H:i') }}"
                                data-last-visit="{{\Carbon\Carbon::parse($patient->last_visit_at)->format('d M Y | H:i') }}"
                                data-created="{{\Carbon\Carbon::parse($patient->created_at)->format('d M Y | H:i') }}"
                                data-address="{{ $patient->address }}" data-preferred-contact="{{ $patient->preferred_contact }}"
                                data-preferred-contact-lang="{{ __('app.contact-' . $patient->preferred_contact) }}"
                                data-insurance="{{ $patient->insurance }}" data-insurance-number="{{ $patient->insurance_number }}"
                                data-update-patient-route="{{ route('patients.update', ['id' => $patient->id]) }}"
                                data-destroy-patient-route="{{ route('patients.destroy', ['id' => $patient->id]) }}"
                                data-appointment-history-route="{{ route('appointments.history', ['patient_id' => $patient->id]) }}"
                                data-appointment-create-route="{{ route('appointments.index', ['create-appointment' => true, 'practice_patient_id' => $patient->id, 'practice_patient_name' => $patient->name, 'practice_patient_reference' => $patient->reference, 'practice_patient_phone' => $patient->phone]) }}"
                                data-patient-records-route="{{ route('patients.records', ['id' => $patient->id]) }}"
                                >
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="d-none d-md-block">
                                            {!! $patient->avatarHtml !!}
                                        </div>
                                        <div>
                                            <div class="fw-semibold fs-6">{{ $patient->first_name }} {{ $patient->last_name }}
                                            </div>
                                            <small class="text-muted-custom fs-6">{{ $patient->reference }}</small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="fw-semibold fs-6">{{ $patient->phone ?? '--' }}</div>
                                    <small class="text-muted-custom fs-6">{{ $patient->email ?? '--' }}</small>
                                </td>

                                <td>
                                    <div class="fw-semibold fs-6">{{ $patient->ageFormatted }}</div>
                                    <small class="text-muted-custom fs-6">{{ __('app.gender-' . $patient->gender) }}</small>
                                </td>

                                <td>
                                    {!! $patient->statusHtml !!}
                                </td>

                                <td>
                                    <button class="btn btn-primary-custom btn-icon fs-6 view-patient m-1"
                                        title="{{ __('app.view') }}" data-patient-reference="{{ $patient->reference }}">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>
                                    <button id="edit-patient-{{ $patient->id }}"
                                        class="btn btn-warning-custom btn-icon fs-6 text-warning edit-patient m-1"
                                        title="{{ __('app.edit') }}" data-patient-reference="{{ $patient->reference }}">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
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
                                                    <div class="detail-value fs-6">{{ $patient->address ?? '--' }}</div>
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
    {{-- preview patient records --}}
    @include('doctor.modals.preview-record-modal')
@endsection