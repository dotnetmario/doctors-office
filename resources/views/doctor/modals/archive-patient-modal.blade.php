<div class="modal fade" id="archivePatientModal" tabindex="-1" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="patient-detail-avatar patient-avatar"></div>
                    <div>
                        <h5 class="modal-title fw-bold mb-1 patient-fullname"></h5>
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted-custom patient-reference"></span>
                            <div class="patient-status-html"></div>
                        </div>
                    </div>
                </div>
                <button class="btn-close fs-4" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <form id="archivePatientForm" method="POST" action="">
                    @csrf
                    <input type="hidden" name="_method" id="archivePatientMethod" value="">
                </form>

                <p class="text-danger text-center p-0 m-0 display-1">
                    <i class="bi bi-exclamation-octagon-fill"></i>
                </p>
                <h5 class="modal-title fw-bold delete-patient-title fs-1 text-center d-none">
                    {{ __('app.delete-patient') }} :
                </h5>
                <h5 class="fs-1 text-center">
                    <span class="fw-bold patient-fullname d-inline-block"></span>
                </h5>
                <h5 class="fs-3 text-center">
                    {{ __('app.ref') }}: <span class="patient-reference d-inline-block"></span>
                </h5>

                <div class="row my-5 align-items-center">
                    <div class="col-md-6 p-3 text-md-end">
                        <button type="button" class="btn btn-primary-custom fs-5" data-bs-dismiss="modal">
                            {{ __('app.cancel') }}
                        </button>
                    </div>
                    <div class="col-md-6 p-3 text-md-start">
                        <button type="submit" class="btn btn-danger-custom fs-5" form="archivePatientForm">
                            <i class="bi bi-trash-fill"></i>
                            {{ __('app.confirm-process') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>