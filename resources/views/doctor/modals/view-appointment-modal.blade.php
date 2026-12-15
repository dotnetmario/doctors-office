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
                    {{-- <button class="btn btn-primary-custom commingsoon" id="patientDetailsModalCreateAppointment">
                        <i class="bi bi-calendar-plus me-1"></i>
                        {{ __('app.new-appointment') }}
                    </button>
                    <button class="btn btn-primary-custom commingsoon" id="patientDetailsModalCreateInvoice">
                        <i class="bi bi-receipt me-1"></i>
                        {{ __('app.create-invoice') }}
                    </button> --}}
                </div>

                <!-- DETAIL TABS -->
                {{-- <div class="detail-tabs">
                    <button class="detail-tab active" data-detail-tab="overview">
                        {{ __('app.overview') }}
                    </button>
                    <button class="detail-tab" data-detail-tab="appointments">
                        {{ __('app.appointments') }}
                    </button>
                    <button class="detail-tab" data-detail-tab="billing">
                        {{ __('app.billing') }}
                    </button>
                </div> --}}


                <!-- OVERVIEW -->
                {{-- <div class="detail-tab-content active" id="detail-overview"> --}}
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
                    {{--
                </div> --}}


                <!-- APPOINTMENTS -->
                {{-- <div class="detail-tab-content" id="detail-appointments">
                    <h6 class="fw-bold mb-3">{{ __('app.appointment-history') }}</h6>

                    <div class="d-flex justify-content-between align-items-center p-3 rounded-3 mb-2"
                        style="background:var(--primary-soft);">
                        <div>
                            <div class="fw-bold" style="font-size:12px;">COMMING SOON</div>
                            <div class="text-muted-custom" style="font-size:10px;">COMMING SOON</div>
                        </div>
                        <span class="status status-active">Completed</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center p-3 rounded-3 mb-2"
                        style="background:#FAFCFD;">
                        <div>
                            <div class="fw-bold" style="font-size:12px;">Follow-up</div>
                            <div class="text-muted-custom" style="font-size:10px;">25 Nov 2026 · 11:30</div>
                        </div>
                        <span class="status status-info" style="background:var(--info-light);color:var(--info);">
                            Upcoming
                        </span>
                    </div>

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

                        <div class="col-4">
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
                    </div>

                </div> --}}

            </div>

            <div class="modal-footer mt-3">
                <button class="btn btn-danger-soft" data-bs-dismiss="modal">
                    {{ __('app.close') }}
                </button>
            </div>
        </div>
    </div>
</div>