<div class="modal fade" id="appointmentDetailsModal" tabindex="-1" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-3">
                    {{-- <div class="patient-detail-avatar patient-avatar"></div> --}}
                    {{-- <div class="patient-detail-avatar appointment-icon text-success- fs-2"> --}}
                        <div class="appointment-icon patient-detail-avatar fs-2">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-1">
                                {{ __('app.appointment-title') }} : <span class="appointment-title"></span>
                            </h5>
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-muted-custom appointment-type"></span>
                                <div class="appointment-status"></div>
                                <div class="appointment-booking-type"></div>

                                {{-- ============== --}}
                                {{-- <div class="availability-status">
                                    <span class="availability-dot"></span>
                                    Available for new appointments
                                </div> --}}
                                {{-- ============== --}}
                                {{-- <div class="availability-status">

                                    <span class="badge-custom badge-warning-custom">
                                        <span class="status-success-dot d-inline-block"></span>
                                        Pending
                                    </span>
                                </div> --}}

                            </div>
                        </div>
                    </div>
                    <button class="btn-close fs-4" data-bs-dismiss="modal"></button>
                </div>


                <div class="modal-body">
                    <!-- QUICK ACTIONS -->
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <button class="btn btn-primary-custom edit-appointment-action" id="appointmentDetailsModalEdit">
                            <i class="bi bi-pencil me-1"></i>
                            {{ __('app.edit-appointment') }}
                        </button>
                        {{-- <button class="btn btn-primary-custom commingsoon"
                            id="patientDetailsModalCreateAppointment">
                            <i class="bi bi-calendar-plus me-1"></i>
                            {{ __('app.new-appointment') }}
                        </button>
                        <button class="btn btn-primary-custom commingsoon" id="patientDetailsModalCreateInvoice">
                            <i class="bi bi-receipt me-1"></i>
                            {{ __('app.create-invoice') }}
                        </button> --}}
                    </div>

                    <!-- DETAIL TABS -->
                    <div class="detail-tabs">
                        <button class="detail-tab active" id="detail-overview-tab-action" data-detail-tab="overview">
                            {{ __('app.overview') }}
                        </button>
                        <button class="detail-tab" id="detail-appointments-history-tab-action"
                            data-detail-tab="appointments-history">
                            {{ __('app.appointments-history') }}
                        </button>
                        {{-- <button class="detail-tab" data-detail-tab="billing">
                            {{ __('app.billing') }}
                        </button> --}}
                    </div>


                    <!-- OVERVIEW -->
                    <div class="detail-tab-content active" id="detail-overview">
                        <div class="detail-section">
                            <h6 class="fw-bold mb-3">{{ __('app.appointment-information') }}</h6>
                            <div class="row g-0">

                                <div class="detail-box row g-0 col-12 my-2">
                                    <div class="col-sm-6">
                                        <div class="p-2">
                                            <div class="detail-label my-1">
                                                {{ __('app.appointment-assigned-doctor') }}
                                            </div>
                                            <div class="detail-value my-1">
                                                <span class="appointment-assigned-doctor d-block"></span>
                                                <span class="appointment-assigned-doctor-email d-block"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <div class="p-2">
                                            <div class="detail-label my-1">
                                                {{ __('app.appointment-created-by') }}
                                            </div>
                                            <div class="detail-value my-1">
                                                <span class="appointment-created-by d-block"></span>
                                                <span class="appointment-created-by-email d-block"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="p-2">
                                            <div class="detail-label my-1">{{ __('app.appointment-created-at') }}</div>
                                            <div class="detail-value my-1">
                                                <span class="appointment-created-at d-block"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="detail-box row g-0 col-12 my-2">
                                    <div class="col-sm-6">
                                        <div class="p-2">
                                            <div class="detail-label my-1">{{ __('app.appointment-starts-at') }}</div>
                                            <div class="detail-value my-1">
                                                <span class="appointment-starts-at d-block"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="p-2">
                                            <div class="detail-label my-1">{{ __('app.appointment-ends-at') }}</div>
                                            <div class="detail-value my-1">
                                                <span class="appointment-ends-at d-block"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="p-2">
                                            <div class="detail-label my-1">
                                                {{ __('app.appointment-confirmed-by') }}
                                            </div>
                                            <div class="detail-value my-1">
                                                <span class="appointment-confirmed-by d-block"></span>
                                                <span class="appointment-confirmed-by-email d-block"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="p-2">
                                            <div class="detail-label my-1">
                                                {{ __('app.appointment-confirmed-at') }}
                                            </div>
                                            <div class="detail-value my-1">
                                                <span class="appointment-confirmed-at d-block"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="detail-box row g-0 col-12 my-2 appointment-cancellation-block">
                                    <div class="col-sm-6">
                                        <div class="p-2">
                                            <div class="detail-label my-1">
                                                {{ __('app.appointment-cancelled-by') }}
                                            </div>
                                            <div class="detail-value my-1">
                                                <span class="appointment-cancelled-by d-block"></span>
                                                <span class="appointment-cancelled-by-email d-block"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <div class="p-2">
                                            <div class="detail-label my-1">
                                                {{ __('app.appointment-cancelled-at') }}
                                            </div>
                                            <div class="detail-value my-1">
                                                <span class="appointment-cancelled-at d-block"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <div class="p-2">
                                            <div class="detail-label my-1">
                                                {{ __('app.appointment-cancellation-reason') }}
                                            </div>
                                            <div class="detail-value my-1">
                                                <span class="appointment-cancellation-reason d-block"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="detail-box row g-0 col-12 my-2">
                                    <div class="col-12">
                                        <div class="p-2">
                                            <div class="detail-label my-1">{{ __('app.appointment-notes') }}</div>
                                            <div class="detail-value my-1">
                                                <span class="appointment-notes d-block"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="detail-section">
                            <h6 class="fw-bold mb-3">{{ __('app.appointment-patient-information') }}</h6>

                            <div class="detail-box row g-0 col-12 my-2">
                                <div class="col-sm-6">
                                    <div class="p-2">
                                        <div class="detail-label my-1">{{ __('app.name') }}</div>
                                        <div class="detail-value my-1">
                                            <span class="patient-name d-block"></span>
                                            <span class="patient-reference d-block"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2">
                                        <div class="detail-label my-1">{{ __('app.age-and-gender') }}</div>
                                        <div class="detail-value my-1">
                                            <span class="patient-age d-block"></span>
                                            <span class="patient-gender d-block"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2">
                                        <div class="detail-label my-1">{{ __('app.contact') }}</div>
                                        <div class="detail-value my-1">
                                            <span class="patient-phone d-block"></span>
                                            <span class="patient-email d-block"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2">
                                        <div class="detail-label my-1">{{ __('app.preferred-contact') }}</div>
                                        <div class="detail-value my-1">
                                            <span class="patient-preferred-contact d-block"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2">
                                        <div class="detail-label my-1">{{ __('app.insurance-provider') }}</div>
                                        <div class="detail-value my-1">
                                            <span class="patient-insurance d-block"></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="p-2">
                                        <div class="detail-label my-1">{{ __('app.insurance-number') }}</div>
                                        <div class="detail-value my-1">
                                            <span class="patient-insurance-number d-block"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>


                    <!-- APPOINTMENTS -->
                    <div class="detail-tab-content" id="detail-appointments-history">
                        <input type="hidden" id="appointments-history-route" value="">
                        <h6 class="fw-bold m-4 text-center fs-3">
                            {{ __('app.appointments-history-of') }}
                            <span class="patient-name d-inline-block"></span>
                        </h6>

                        <div id="appointments-history-list" class="row"></div>

                        <div id="detail-appointments-history-spinner" class="d-flex justify-content-center py-4">
                            <div class="spinner-border text-success" role="status" style="width: 5rem;height: 5rem;">
                            </div>
                        </div>


                        <div id="detail-appointments-history-empty-state" class="empty-state d-none">
                            <i class="bi bi-calendar-check"></i>
                            <h6 class="fw-bold">{{ __('app.no-appointments-found') }}</h6>
                        </div>
                    </div>
                </div>

                <div class="modal-footer mt-3">
                    {{-- data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Tooltip on top" --}}
                    {{-- 
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted-custom appointment-type">
                                <span class="badge-custom appointment-type-other">Unspecified appointment</span>
                            </span>
                            
                            <div class="appointment-status">
                                <span class="badge-custom appointment-status-pending">
                                    <span class="appointment-status-pending-dot"></span>
                                    Pending
                                </span>
                            </div>

                            <div class="appointment-booking-type">
                                <span class="badge-custom appointment-booking-type-manual">Booking type: Manual</span>
                            </div>
                        </div> 
                    --}}
                    



                    <button class="btn btn-danger-soft" data-bs-dismiss="modal">
                        {{ __('app.close') }}
                    </button>
                </div>
            </div>
        </div>
    </div>