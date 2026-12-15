@extends('doctor.doctorlayout')

@section('custom-page-css')
    <link rel="stylesheet" href="{{ asset('css/fullcalendar/skeleton.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fullcalendar/themes//monarch/theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fullcalendar/themes//monarch/palettes/purple.css') }}">
@endsection

@section('custom-page-js')
    <script src="{{ asset('js/fullcalendar/global.js') }}"></script>
    <script src="{{ asset('js/fullcalendar/themes/monarch/global.js') }}"></script>
    <script src="{{ asset('js/calendar.js') }}"></script>
@endsection

@section('title')
    <div>
        <h4 class="mb-1">{{ __('app.workspace-patients') }}</h4>
        <p class="text-muted-custom mb-0">
            {{ __('app.manage-appointments') }}
        </p>
    </div>

    <button class="btn btn-primary-custom create-patient">
        <i class="bi bi-plus-lg"></i>
        {{ __('app.add-appointment') }}
    </button>
    {{-- <input type="hidden" id="createPatientRoute" value="{{ route('patients.create') }}"> --}}

    <input type="hidden" id="appointmentCalendarRoute" value="{{ route('appointments.calendar') }}">
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card-custom patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon teal">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div class="stat-value">--</div>
                </div>
                <div class="stat-label">{{ __('app.today-appointments') }}</div>
                <div class="stat-caption">{{ __('app.today-appointments-info') }}</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card-custom patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon green">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="stat-value">--</div>
                </div>
                <div class="stat-label">{{ __('app.confirmed-appointments') }}</div>
                <div class="stat-caption">{{ __('app.confirmed-appointments-info') }}</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card-custom patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon orange">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="stat-value">--</div>
                </div>
                <div class="stat-label">{{ __('app.pending-appointments') }}</div>
                <div class="stat-caption">{{ __('app.pending-appointments-info') }}</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card-custom patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon blue">
                        <i class="bi bi-clipboard-check"></i>
                    </div>
                    <div class="stat-value">--</div>
                </div>
                <div class="stat-label">{{ __('app.completed-appointments') }}</div>
                <div class="stat-caption">{{ __('app.completed-appointments-info') }}</div>
            </div>
        </div>
    </div>


    <div id="appointmentCalendar" class=""></div>


    {{-- quick appointment view --}}
    @include('doctor.modals.view-appointment-modal')
    {{-- quick patient view --}}
    @include('doctor.modals.view-patient-modal')
@endsection