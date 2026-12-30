<div class="modal fade" id="patientDetailsModal" tabindex="-1" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="patient-detail-avatar patient-avatar"></div>
                    <div>
                        <h5 class="modal-title fw-bold mb-1 patient-fullname"></h5>
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted-custom patient-reference"></span>
                            <div class="patient-status"></div>
                        </div>
                    </div>
                </div>
                <button class="btn-close fs-4" data-bs-dismiss="modal"></button>
            </div>


            <div class="modal-body">
                <!-- QUICK ACTIONS -->
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <button class="btn btn-primary-custom edit-patient-action" id="patientDetailsModalEdit">
                        <i class="bi bi-pencil me-1"></i>
                        {{ __('app.edit-patient') }}
                    </button>
                    <button class="btn btn-primary-custom" id="patientDetailsModalCreateAppointment"
                        data-create-appointment-route="">
                        <i class="bi bi-calendar-plus me-1"></i>
                        {{ __('app.create-appointment') }}
                    </button>
                    <button class="btn btn-primary-custom commingsoon" id="patientDetailsModalCreateInvoice">
                        <i class="bi bi-receipt me-1"></i>
                        {{ __('app.create-invoice') }}
                    </button>
                </div>

                <!-- DETAIL TABS -->
                <div class="detail-tabs">
                    <button class="detail-tab active fs-6" data-detail-tab="overview" id="detail-overview-tab-action">
                        {{ __('app.overview') }}
                    </button>
                    <button class="detail-tab fs-6" data-detail-tab="appointments-history"
                        id="detail-appointments-history-tab-action">
                        {{ __('app.appointments') }}
                    </button>
                    <button class="detail-tab fs-6" data-detail-tab="patient-records" id="detail-patient-records-tab-action">
                        {{ __('app.patient-records') }}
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
                <div class="detail-tab-content" id="detail-appointments-history">
                    <h6 class="fw-bold mb-3 fs-4 text-center">{{ __('app.appointments-history') }}</h6>
                    <input type="hidden" class="patient-appointments-history">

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


                <!-- PATIENT RECORDS -->
                <div class="detail-tab-content" id="detail-patient-records">
                    <h6 class="fw-bold mb-3 fs-4 text-center">{{ __('app.patient-records') }}</h6>
                    <input type="hidden" id="patient-records-route">

                    <div id="patient-records-list" class="row"></div>

                    <div id="patient-records-spinner" class="d-flex justify-content-center py-4">
                        <div class="spinner-border text-success" role="status" style="width: 5rem;height: 5rem;">
                        </div>
                    </div>


                    <div id="patient-records-empty-state" class="empty-state d-none">
                        <i class="bi bi-file-text"></i>
                        <h6 class="fw-bold">{{ __('app.no-patient-records-found') }}</h6>
                    </div>
                </div>


                <!-- BILLING -->
                {{-- <div class="detail-tab-content" id="detail-billing">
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