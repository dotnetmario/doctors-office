@extends('doctor.doctorlayout')

@section('title')
    <div>
        <h4 class="mb-1">{{ auth()->user()->currentOrgName() }} {{ __('app.workspace-patient-records') }}</h4>
        <p class="text-muted-custom mb-0">
            {{ __('app.manage-appointments') }}
        </p>
    </div>

    {{-- <button class="btn btn-primary-custom" id="create-appointment">
        <i class="bi bi-plus-lg"></i>
        {{ __('app.create-appointment') }}
    </button> --}}

    {{-- <input type="hidden" id="appointmentCalendarRoute" value="{{ route('appointments.calendar') }}"> --}}
@endsection

@section('content')
    

@endsection