<div class="modal fade" id="archivePatientRecordModal" tabindex="-1" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-3">
                    <h5 class="modal-title fw-bold mb-1">{{ __('app.delete-patient-record') }}</h5>
                    {{-- <div class="patient-detail-avatar patient-avatar"></div>
                    <div>
                        <h5 class="modal-title fw-bold mb-1 patient-fullname"></h5>
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted-custom patient-reference"></span>
                            <div class="patient-status-html"></div>
                        </div>
                    </div> --}}
                </div>
                <button class="btn-close fs-4" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <form id="archivePatientRecordForm" method="POST" action="">
                    @csrf
                    <input type="hidden" name="_method" value="DELETE">
                </form>

                <p class="text-danger text-center p-0 m-0 display-1">
                    <i class="bi bi-exclamation-octagon-fill"></i>
                </p>
                <h5 class="modal-title fw-bold delete-patient-title fs-1 text-center">
                    {{ __('app.delete-patient-record') }} :
                </h5>
                <h5 class="fs-1 text-center">
                    <span class="fw-bold patient-record-title d-inline-block"></span>
                </h5>
                {{-- <h5 class="fs-3 text-center">
                    {{ __('app.ref') }}: <span class="patient-reference d-inline-block"></span>
                </h5> --}}

                <div class="row my-5 align-items-center">
                    <div class="col-md-6 p-3 text-md-end">
                        <button type="button" class="btn btn-primary-custom fs-5" data-bs-dismiss="modal">
                            {{ __('app.cancel') }}
                        </button>
                    </div>
                    <div class="col-md-6 p-3 text-md-start">
                        <button type="submit" class="btn btn-danger-custom fs-5" form="archivePatientRecordForm">
                            <i class="bi bi-trash-fill"></i>
                            {{ __('app.confirm-process') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>