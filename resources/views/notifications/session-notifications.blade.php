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
<div class="toast-container" id="toastContainer" aria-live="polite" aria-atomic="false"></div>


@if(session('email-verification-success'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            showToast('success', @json(session('email-verification-success')));
        });
    </script>
@endif