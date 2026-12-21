
@props([
    'session' => false,
])

@if ($session)
    <div class="modal fade app-modal"
        id="app-modal"
        tabindex="-1"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content app-modal__content">

                <button type="button"
                    class="app-modal__close"
                    data-bs-dismiss="modal"
                    aria-label="Затвори">
                    &times;
                </button>

                <div class="modal-body app-modal__body">
                    {{ $slot }}
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalElement = document.getElementById('app-modal');

            document.body.appendChild(modalElement);

            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        });
    </script>
@endif
