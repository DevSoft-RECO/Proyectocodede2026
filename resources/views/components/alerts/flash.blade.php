@php
    $types = [
        'success' => ['bg' => 'bg-success text-white', 'icon' => '<svg class="me-2" width="20" fill="currentColor" viewBox="0 0 16 16"><path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM7 11.414l5.707-5.707-1.414-1.414L7 8.586 4.707 6.293 3.293 7.707 7 11.414z"/></svg>'],
        'error'   => ['bg' => 'bg-danger text-white', 'icon' => '<svg class="me-2" width="20" fill="currentColor" viewBox="0 0 16 16"><path d="M8.982 1.566a1.13 1.13 0 0 0-1.964 0L.165 13.233A1.13 1.13 0 0 0 1.13 15h13.74a1.13 1.13 0 0 0 .964-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1-2.002 0 1 1 0 0 1 2.002 0z"/></svg>'],
        'info'    => ['bg' => 'bg-info text-white', 'icon' => '<svg class="me-2" width="20" fill="currentColor" viewBox="0 0 16 16"><path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zM7 4a1 1 0 1 1 2 0 1 1 0 0 1-2 0zm1 2a1 1 0 0 0-1 1v5a1 1 0 0 0 2 0V7a1 1 0 0 0-1-1z"/></svg>'],
        'warning' => ['bg' => 'bg-warning text-dark', 'icon' => '<svg class="me-2" width="20" fill="currentColor" viewBox="0 0 16 16"><path d="M8.982 1.566a1.13 1.13 0 0 0-1.964 0L.165 13.233A1.13 1.13 0 0 0 1.13 15h13.74a1.13 1.13 0 0 0 .964-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1-2.002 0 1 1 0 0 1 2.002 0z"/></svg>'],
    ];
@endphp

<div class="position-fixed top-0 end-0 m-4 z-50" style="min-width: 320px; max-width: 400px;">
    @foreach ($types as $type => $style)
        @if (session($type))
            <div class="alert {{ $style['bg'] }} alert-dismissible fade show shadow rounded-3 px-4 py-3 elegant-alert mb-3"
                 role="alert" style="animation: fadeIn 0.4s ease-out;">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0">
                        {!! $style['icon'] !!}
                    </div>
                    <div class="flex-grow-1 pe-3" style="word-wrap: break-word;">
                        {{ session($type) }}
                    </div>
                    <button type="button" class="btn-close btn-close-white flex-shrink-0 align-self-start" 
                            data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            </div>
        @endif
    @endforeach
</div>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .elegant-alert {
        transition: all 0.5s ease;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const alerts = document.querySelectorAll('.elegant-alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => alert.remove(), 500);
            }, 5000);
        });
    });
</script>