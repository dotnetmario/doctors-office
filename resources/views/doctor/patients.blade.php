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


        <!-- TABLE -->

        {{-- <div class="table-responsive">

            <table class="table" id="patientsTable">

                <thead>
                    <tr>
                        <th>{{ __('app.patient') }}</th>
                        <th>{{ __('app.contact') }}</th>
                        <th>{{ __('app.age') }}</th>
                        <th>{{ __('app.last-visit') }}</th>
                        <th>{{ __('app.next-appointment') }}</th>
                        <th>{{ __('app.status') }}</th>
                        <th>{{ __('app.actions') }}</th>
                    </tr>
                </thead>

                <tbody id="patientsTableBody">
                    <!-- DEMO PATIENT 2 -->

                    <tr data-id="PAT-1002" data-name="Sara Mansouri" data-phone="0622334455" data-email="sara@example.test"
                        data-age="28" data-gender="female" data-status="active" data-created="2026-11-08"
                        data-last="2026-11-18" data-next="2026-11-22" data-city="Salé">

                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="patient-avatar avatar-blue">SM</div>
                                <div>
                                    <div class="patient-name">Sara Mansouri</div>
                                    <div class="patient-meta">PAT-1002</div>
                                </div>
                            </div>
                        </td>

                        <td>
                            <div>06 22 33 44 55</div>
                            <div class="patient-meta">sara@example.test</div>
                        </td>

                        <td>28 years</td>
                        <td>18 Nov 2026</td>
                        <td>22 Nov 2026</td>
                        <td><span class="status status-active">Active</span></td>

                        <td>
                            <button class="table-action view-patient"><i class="bi bi-eye"></i></button>
                            <button class="table-action edit-patient"><i class="bi bi-pencil"></i></button>
                            <button class="table-action archive-patient"><i class="bi bi-archive"></i></button>
                        </td>

                    </tr>


                </tbody>

            </table>

            <div class="empty-state d-none" id="emptyPatients">
                <i class="bi bi-people"></i>
                <h6 class="fw-bold">No patients found</h6>
                <p class="small mb-0">Try changing your search or filters.</p>
            </div>

        </div> --}}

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
                            <tr class="expandable-row" data-bs-target="#patientDetails-{{ $key }}"
                                data-first-name="{{ $patient->first_name }}" data-last-name="{{ $patient->last_name }}"
                                data-patient-reference="{{ $patient->reference_number }}" data-phone="{{ $patient->phone }}"
                                data-email="{{ $patient->email }}"
                                data-age="{{ \Carbon\Carbon::parse($patient->date_of_birth)->age }}"
                                data-gender="{{ __('app.gender-' . $patient->gender) }}"
                                data-statushtml="{{ $patient->statusHtml }}" data-avatarhtml="{{ $patient->avatarHtml }}"
                                data-organization-name="{{ $patient->organization->name }}"
                                data-first-visit="{{\Carbon\Carbon::parse($patient->first_visit_at)->format('d M Y | H:i') }}"
                                data-last-visit="{{\Carbon\Carbon::parse($patient->last_visit_at)->format('d M Y | H:i') }}"
                                data-created="{{\Carbon\Carbon::parse($patient->created_at)->format('d M Y | H:i') }}"
                                data-address="{{ $patient->address }}" data-preferred-contact="{{ $patient->preferred_contact }}"
                                data-insurance="{{ $patient->insurance }}" data-insurance-number="{{ $patient->insurance_number }}">

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="d-none d-md-block">
                                            {!! $patient->avatarHtml !!}
                                        </div>
                                        <div>
                                            <div class="fw-semibold fs-6">{{ $patient->first_name }} {{ $patient->last_name }}</div>
                                            <small class="text-muted-custom fs-6">{{ $patient->reference_number }}</small>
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
                                    <button class="btn btn-soft btn-icon view-patient m-1" title="{{ __('app.view') }}"
                                        data-patient-reference="{{ $patient->reference_number }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn btn-soft btn-icon text-warning edit-patient m-1" title="{{ __('app.edit') }}"
                                        data-patient-reference="{{ $patient->reference_number }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-soft btn-icon text-danger archive-patient m-1"
                                        title="{{ __('app.archive') }}" data-patient-reference="{{ $patient->reference_number }}">
                                        <i class="bi bi-archive"></i>
                                    </button>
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
                                                    <div class="detail-value fs-6">{{ $patient->preferred_contact }}</div>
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
    <div class="modal fade" id="patientDetailsModal" tabindex="-1" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-3">
                        {{-- <div class="patient-detail-avatar" id="detailAvatar">AB</div> --}}
                        <div class="patient-detail-avatar patient-avatar"></div>
                        <div>
                            <h5 class="modal-title fw-bold mb-1 patient-fullname"></h5>
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-muted-custom patient-reference"></span>
                                <div class="patient-status"></div>
                                {{-- <span class="status status-active" id="detailStatus">Active</span> --}}
                            </div>
                        </div>
                    </div>
                    <button class="btn-close fs-4" data-bs-dismiss="modal"></button>
                </div>


                <div class="modal-body">
                    <!-- QUICK ACTIONS -->
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <button class="btn btn-outline-custom commingsoon" id="detailEditButton">
                            <i class="bi bi-pencil me-1"></i>
                            {{ __('app.edit-patient') }}
                        </button>
                        <button class="btn btn-outline-custom commingsoon">
                            <i class="bi bi-calendar-plus me-1"></i>
                            {{ __('app.new-appointment') }}
                        </button>
                        <button class="btn btn-outline-custom commingsoon">
                            <i class="bi bi-receipt me-1"></i>
                            {{ __('app.create-invoice') }}
                        </button>
                    </div>

                    <!-- DETAIL TABS -->
                    <div class="detail-tabs">
                        <button class="detail-tab active" data-detail-tab="overview">
                            {{ __('app.overview') }}
                        </button>
                        <button class="detail-tab" data-detail-tab="appointments">
                            {{ __('app.appointments') }}
                        </button>
                        <button class="detail-tab" data-detail-tab="billing">
                            {{ __('app.billing') }}
                        </button>
                    </div>


                    <!-- OVERVIEW -->
                    <div class="detail-tab-content active" id="detail-overview">
                        <div class="detail-section">
                            <h6 class="fw-bold mb-3">{{ __('app.personal-information') }}</h6>
                            <div class="row g-3">
                                <div class="col-6 col-md-3">
                                    <div class="detail-box">
                                        <div class="detail-label">{{ __('app.age') }}</div>
                                        <div class="detail-value patient-age"></div>
                                    </div>
                                </div>

                                <div class="col-6 col-md-3">
                                    <div class="detail-box">
                                        <div class="detail-label">{{ __('app.gender') }}</div>
                                        <div class="detail-value patient-gender"></div>
                                    </div>
                                </div>

                                <div class="col-6 col-md-3">
                                    <div class="detail-box">
                                        <div class="detail-label">{{ __('app.address') }}</div>
                                        <div class="detail-value patient-address"></div>
                                    </div>
                                </div>

                                <div class="col-6 col-md-3">
                                    <div class="detail-box">
                                        <div class="detail-label">{{ __('app.created') }}</div>
                                        <div class="detail-value patient-created"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="detail-section">
                            <h6 class="fw-bold mb-3">{{ __('app.contact-information') }}</h6>
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <div class="detail-label">{{ __('app.phone-number') }}</div>
                                    <div class="detail-value patient-phone"></div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="detail-label">{{ __('app.email-address') }}</div>
                                    <div class="detail-value patient-email"></div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="detail-label">{{ __('app.preferred-contact') }}</div>
                                    <div class="detail-value patient-preferred-contact"></div>
                                </div>
                            </div>
                        </div>

                        <div class="detail-section">
                            <h6 class="fw-bold mb-3">{{ __('app.visit-summary') }}</h6>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="detail-box">
                                        <div class="detail-label">{{ __('app.first-visit') }}</div>
                                        <div class="detail-value patient-first-visit"></div>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="detail-box">
                                        <div class="detail-label">{{ __('app.last-visit') }}</div>
                                        <div class="detail-value patient-last-visit"></div>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="detail-box">
                                        <div class="detail-label">{{ __('app.next-appointment') }}</div>
                                        <div class="detail-value patient-next-appointment">--</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="detail-section">
                            <h6 class="fw-bold mb-3">{{ __('app.administrative-information') }}</h6>
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <div class="detail-label">{{ __('app.establishment') }}</div>
                                    <div class="detail-value patient-organization"></div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="detail-label">{{ __('app.insurance-provider') }}</div>
                                    <div class="detail-value patient-insurance"></div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="detail-label">{{ __('app.insurance-number') }}</div>
                                    <div class="detail-value patient-insurance-number"></div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- APPOINTMENTS -->

                    <div class="detail-tab-content" id="detail-appointments">
                        <h6 class="fw-bold mb-3">{{ __('app.appointment-history') }}</h6>

                        <div class="d-flex justify-content-between align-items-center p-3 rounded-3 mb-2"
                            style="background:var(--primary-soft);">

                            <div>
                                <div class="fw-bold" style="font-size:12px;">COMMING SOON</div>
                                <div class="text-muted-custom" style="font-size:10px;">COMMING SOON</div>
                            </div>

                            <span class="status status-active">Completed</span>

                        </div>

                        {{-- <div class="d-flex justify-content-between align-items-center p-3 rounded-3 mb-2"
                            style="background:#FAFCFD;">

                            <div>
                                <div class="fw-bold" style="font-size:12px;">Follow-up</div>
                                <div class="text-muted-custom" style="font-size:10px;">25 Nov 2026 · 11:30</div>
                            </div>

                            <span class="status status-info" style="background:var(--info-light);color:var(--info);">
                                Upcoming
                            </span>

                        </div> --}}

                        <button class="btn btn-soft btn-sm mt-2 commingsoon">
                            <i class="bi bi-calendar-plus me-1"></i>
                            {{ __('app.schedule-appointment') }}
                        </button>

                    </div>


                    <!-- BILLING -->

                    <div class="detail-tab-content" id="detail-billing">

                        <h6 class="fw-bold mb-3">{{ __('app.billing-summary') }}</h6>

                        <div class="row g-3 mb-3">
                            <h4>COMMING SOON</h4>

                            {{-- <div class="col-4">
                                <div class="detail-box">
                                    <div class="detail-label">Invoiced</div>
                                    <div class="detail-value">1,200 MAD</div>
                                </div>
                            </div>

                            <div class="col-4">
                                <div class="detail-box">
                                    <div class="detail-label">Paid</div>
                                    <div class="detail-value text-success">900 MAD</div>
                                </div>
                            </div>

                            <div class="col-4">
                                <div class="detail-box">
                                    <div class="detail-label">Balance</div>
                                    <div class="detail-value text-warning">300 MAD</div>
                                </div>
                            </div>

                        </div>

                        <div class="text-muted-custom" style="font-size:11px;">
                            Billing information is a demonstration. Connect this section to the actual invoice and
                            payment records.
                        </div> --}}

                    </div>

                </div>

                <div class="modal-footer mt-3">
                    <button class="btn btn-danger-soft" data-bs-dismiss="modal">
                        {{ __('app.close') }}
                    </button>
                </div>

            </div>

        </div>

    </div>
@endsection