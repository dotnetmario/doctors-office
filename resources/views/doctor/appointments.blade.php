@extends('doctor.doctorlayout')

@section('custom-page-css')
    <link rel="stylesheet" href="{{ asset('css/fullcalendar/skeleton.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fullcalendar/themes//monarch/theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fullcalendar/themes//monarch/palettes/purple.css') }}">
    {{-- ovveride for the css color themes --}}
    <link rel="stylesheet" href="{{ asset('css/calendar-overrides.css') }}">
@endsection

@section('custom-page-js')
    <script src="{{ asset('js/fullcalendar/global.js') }}"></script>
    <script src="{{ asset('js/fullcalendar/themes/monarch/global.js') }}"></script>
    <script src="{{ asset('js/calendar.js') }}"></script>

    {{-- preview --}}
    <script src="{{ asset('js/jszip.js') }}"></script>
    <script src="{{ asset('js/docx-preview.js') }}"></script>
    <script src="{{ asset('js/preview.js') }}"></script>
@endsection

@section('title')
    <div>
        <h4 class="mb-1">{{ auth()->user()->currentOrgName() }} {{ __('app.workspace-appointment') }}</h4>
        <p class="text-muted-custom mb-0">
            {{ __('app.manage-appointments') }}
        </p>
    </div>

    <button class="btn btn-primary-custom" id="create-appointment">
        <i class="bi bi-plus-lg"></i>
        {{ __('app.create-appointment') }}
    </button>
    {{-- <input type="hidden" id="createPatientRoute" value="{{ route('patients.create') }}"> --}}

    <input type="hidden" id="appointmentCalendarRoute" value="{{ route('appointments.calendar') }}">
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card-custom patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon teal">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div class="stat-value">{{ $statistics['todayAppointments'] ?? 0 }}</div>
                </div>
                <div class="stat-label">{{ __('app.today-appointments') }}</div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card-custom patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon green">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="stat-value">{{ $statistics['confirmedAppointments'] ?? 0 }}</div>
                </div>
                <div class="stat-label">{{ __('app.confirmed-appointments') }}</div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card-custom patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon orange">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="stat-value">{{ $statistics['pendingAppointments'] ?? 0 }}</div>
                </div>
                <div class="stat-label">{{ __('app.pending-appointments') }}</div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card-custom patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon blue">
                        <i class="bi bi-clipboard-check"></i>
                    </div>
                    <div class="stat-value">{{ $statistics['completedAppointments'] ?? 0 }}</div>
                </div>
                <div class="stat-label">{{ __('app.completed-appointments') }}</div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card-custom patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon disabled">
                        <i class="bi bi-x-octagon"></i>
                    </div>
                    <div class="stat-value">{{ $statistics['cancelledAppointments'] ?? 0 }}</div>
                </div>
                <div class="stat-label">{{ __('app.cancelled-appointments') }}</div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card-custom patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon danger">
                        <i class="bi bi-slash-circle"></i>
                    </div>
                    <div class="stat-value">{{ $statistics['rejectedAppointments'] ?? 0 }}</div>
                </div>
                <div class="stat-label">{{ __('app.rejected-appointments') }}</div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card-custom patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon orange">
                        <i class="bi bi-person-fill-slash"></i>
                    </div>
                    <div class="stat-value">{{ $statistics['no_showAppointments'] ?? 0 }}</div>
                </div>
                <div class="stat-label">{{ __('app.no_show-appointments') }}</div>
            </div>
        </div>
    </div>

    <div class="row g-0 mb-4">

        <div class="col-12 col-md-6 p-3">
            <div class="fw-bold fs-6 mb-3 text-center">{{ __('app.appointment-types') }}</div>

            <span class="badge-custom appointment-type-consultation d-inline-block m-1" data-bs-toggle="tooltip"
                data-bs-title="{{ __('app.appointment-type-consultation-info') }}">
                {{ __('app.appointment-type-consultation') }}
            </span>
            <span class="badge-custom appointment-type-follow_up d-inline-block m-1" data-bs-toggle="tooltip"
                data-bs-title="{{ __('app.appointment-type-follow_up-info') }}">
                {{ __('app.appointment-type-follow_up') }}
            </span>
            <span class="badge-custom appointment-type-checkup d-inline-block m-1" data-bs-toggle="tooltip"
                data-bs-title="{{ __('app.appointment-type-checkup-info') }}">
                {{ __('app.appointment-type-checkup') }}
            </span>
            <span class="badge-custom appointment-type-emergency d-inline-block m-1" data-bs-toggle="tooltip"
                data-bs-title="{{ __('app.appointment-type-emergency-info') }}">
                {{ __('app.appointment-type-emergency') }}
            </span>
            <span class="badge-custom appointment-type-other d-inline-block m-1" data-bs-toggle="tooltip"
                data-bs-title="{{ __('app.appointment-type-other-info') }}">
                {{ __('app.appointment-type-other') }}
            </span>
        </div>

        <div class="col-12 col-md-6 p-3">
            <div class="fw-bold fs-6 mb-3 text-center">{{ __('app.appointment-statuses') }}</div>

            <span class="badge-custom appointment-status-pending m-1 d-inline-block" data-bs-toggle="tooltip"
                data-bs-title="{{ __('app.appointment-status-pending-info') }}">
                <span class="appointment-status-pending-dot"></span>
                {{ __('app.appointment-status-pending') }}
            </span>
            <span class="badge-custom appointment-status-confirmed m-1 d-inline-block" data-bs-toggle="tooltip"
                data-bs-title="{{ __('app.appointment-status-confirmed-info') }}">
                <span class="appointment-status-confirmed-dot"></span>
                {{ __('app.appointment-status-confirmed') }}
            </span>
            <span class="badge-custom appointment-status-cancelled m-1 d-inline-block" data-bs-toggle="tooltip"
                data-bs-title="{{ __('app.appointment-status-cancelled-info') }}">
                <span class="appointment-status-cancelled-dot"></span>
                {{ __('app.appointment-status-cancelled') }}
            </span>
            <span class="badge-custom appointment-status-rejected m-1 d-inline-block" data-bs-toggle="tooltip"
                data-bs-title="{{ __('app.appointment-status-rejected-info') }}">
                <span class="appointment-status-rejected-dot"></span>
                {{ __('app.appointment-status-rejected') }}
            </span>
            <span class="badge-custom appointment-status-completed m-1 d-inline-block" data-bs-toggle="tooltip"
                data-bs-title="{{ __('app.appointment-status-completed-info') }}">
                <span class="appointment-status-completed-dot"></span>
                {{ __('app.appointment-status-completed') }}
            </span>
            <span class="badge-custom appointment-status-no_show m-1 d-inline-block" data-bs-toggle="tooltip"
                data-bs-title="{{ __('app.appointment-status-no_show-info') }}">
                <span class="appointment-status-no_show-dot"></span>
                {{ __('app.appointment-status-no_show') }}
            </span>
        </div>
    </div>



    <div id="appointmentCalendar" class=""></div>


    {{-- quick appointment view --}}
    @include('doctor.modals.view-appointment-modal')
    {{-- manage appointments --}}
    @include('doctor.modals.manage-appointment-modal')
    {{-- preview record modal --}}
    @include('doctor.modals.preview-record-modal')
@endsection