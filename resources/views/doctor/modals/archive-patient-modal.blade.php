<div class="modal fade" id="archivePatientModal" tabindex="-1" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold archive-patient-title d-none">{{ __('app.archive-patient') }} : <span class="archive-patient-reference"></span> </h5>
                    <h5 class="modal-title fw-bold restore-patient-title d-none">{{ __('app.restore-patient') }} : <span class="archive-patient-reference"></span> </h5>
                    <h5 class="modal-title fw-bold delete-patient-title d-none">{{ __('app.delete-patient') }} : <span class="archive-patient-reference"></span></h5>
                    {{-- <p class="section-description mb-0">{{ __('app.manage-patient-info') }}</p> --}}
                </div>

                <button class="btn-close fs-4" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="archivePatientForm" method="POST" action="">
                    @csrf
                    @method('PATCH')

                    {{-- <button type="submit" class="btn btn-warning">{{ __('app.confirm-process') }}</button> --}}
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-danger-soft" data-bs-dismiss="modal">
                    {{ __('app.cancel') }}
                </button>

                <button type="submit" class="btn btn-primary-custom" form="archivePatientForm">
                    <i class="bi bi-check2 me-1"></i>
                    {{ __('app.confirm-process') }}
                </button>
            </div>
        </div>
    </div>
</div>