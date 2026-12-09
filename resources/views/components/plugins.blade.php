<div class="toast-container position-fixed end-0 p-3 service-toast-container">
    <div id="serviceToast" class="toast border-0" role="status" aria-live="polite" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

@push('js')
    <script>
        const serviceToastElement = document.getElementById('serviceToast');

        window.AppToast = {
            success: function (message) { this.show(message, 'text-bg-success'); },
            error: function (message) { this.show(message, 'text-bg-danger'); },
            show: function (message, style) {
                serviceToastElement.classList.remove('text-bg-success', 'text-bg-danger');
                serviceToastElement.classList.add(style);
                serviceToastElement.querySelector('.toast-body').textContent = message;
                bootstrap.Toast.getOrCreateInstance(serviceToastElement, { delay: 4000 }).show();
            }
        };
    </script>
@endpush
