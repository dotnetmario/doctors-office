<div class="modal fade" id="previewRecordModal" tabindex="-1" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-xxl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="appointment-icon patient-detail-avatar text-success fs-1">
                        <i class="bi bi-file-text"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-1">{{ __('app.preview-title') }}</h5>
                    </div>
                </div>
                <button class="btn-close fs-4" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div id="preview-records-spinner" class="d-flex justify-content-center py-4">
                    <div class="spinner-border text-success" role="status" style="width: 5rem;height: 5rem;">
                    </div>
                </div>

                <div id="preview-record-box"></div>
            </div>

            <div class="modal-footer mt-3">
                <button class="btn btn-danger-soft" data-bs-dismiss="modal">
                    {{ __('app.close') }}
                </button>
            </div>
        </div>
    </div>
</div>