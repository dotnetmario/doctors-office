@extends('doctor.doctorlayout')

@section('title')
    <div>
        <h4 class="mb-1">{{ __('app.workspace-patients') }}</h4>
        <p class="text-muted-custom mb-0">
            {{ __('app.manage-patients') }}
        </p>
    </div>

    <button class="btn btn-primary" id="openCreatePatient">
        <i class="bi bi-plus-lg"></i>
        {{ __('app.add-patients') }}
    </button>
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
                <div class="stat-value" id="totalPatients">1,248</div>
                <div class="stat-label">Total patients</div>
                <div class="stat-caption">All registered patients</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon green">
                        <i class="bi bi-person-check"></i>
                    </div>
                </div>
                <div class="stat-value" id="activePatients">1,102</div>
                <div class="stat-label">Active patients</div>
                <div class="stat-caption">Patients with ongoing activity</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon blue">
                        <i class="bi bi-person-plus"></i>
                    </div>
                </div>
                <div class="stat-value" id="newPatients">32</div>
                <div class="stat-label">New patients</div>
                <div class="stat-caption">Registered this month</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="patient-card hoverable">
                <div class="stat-top">
                    <div class="stat-icon orange">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>
                <div class="stat-value">18</div>
                <div class="stat-label">Appointments today</div>
                <div class="stat-caption">Scheduled patient visits</div>
            </div>
        </div>

    </div>
@endsection