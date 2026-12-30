{{-- @if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', () => {
        showToast('success', @json(session('success')));
    });
</script>
@endif

@if(session('error'))
<script>
    document.addEventListener('DOMContentLoaded', () => {
        showToast('error', @json(session('error')));
    });
</script>
@endif

@if(session('warning'))
<script>
    document.addEventListener('DOMContentLoaded', () => {
        showToast('warning', @json(session('warning')));
    });
</script>
@endif

@if(session('info'))
<script>
    document.addEventListener('DOMContentLoaded', () => {
        showToast('info', @json(session('info')));
    });
</script>
@endif --}}

{{-- Toast possible statuses [success, error, warning, info] --}}
<div class="toast-container" id="toastContainer" aria-live="polite" aria-atomic="false"></div>

{{-- auth --}}
@if(session('email-verification-success'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            showToast('success', @json(session('email-verification-success')));
        });
    </script>
@endif

{{-- patients --}}
@if(session('patient-update-success'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            showToast('success', @json(session('patient-update-success')));
        });
    </script>
@endif

@if(session('patient-update-fail'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            showToast('error', @json(session('patient-update-fail')));
        });
    </script>
@endif

@if(session('patient-create-fail'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            showToast('error', @json(session('patient-create-fail')));
        });
    </script>
@endif

@if(session('patient-delete-success'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            showToast('info', @json(session('patient-delete-success')));
        });
    </script>
@endif

@if(session('patient-delete-fail'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            showToast('info', @json(session('patient-delete-success')));
        });
    </script>
@endif


{{-- appointments --}}
@if(session('appointment-create-fail'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            showToast('error', @json(session('appointment-create-fail')));
        });
    </script>
@endif
@if(session('appointment-create-success'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            showToast('success', @json(session('appointment-create-success')));
        });
    </script>
@endif
@if(session('appointment-update-fail'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            showToast('error', @json(session('appointment-update-fail')));
        });
    </script>
@endif
@if(session('appointment-update-success'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            showToast('success', @json(session('appointment-update-success')));
        });
    </script>
@endif


{{-- patient records --}}
@if(session('patient-record-delete-success'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            showToast('success', @json(session('patient-record-delete-success')));
        });
    </script>
@endif
@if(session('patient-record-delete-fail'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            showToast('error', @json(session('patient-record-delete-fail')));
        });
    </script>
@endif
