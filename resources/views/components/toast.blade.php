{{-- Toast Component - Reusable --}}
{{-- Usage: @include('components.toast', ['type' => 'success', 'message' => 'Your message']) --}}

<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">
    <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true" 
         data-bs-autohide="true" data-bs-delay="5000">
        <div class="toast-header {{ $type ?? 'success' }}">
            @switch($type ?? 'success')
                @case('success')
                    <i class="bi bi-check-circle-fill me-2 text-success"></i>
                    <strong class="me-auto">Berhasil</strong>
                    @break
                @case('error')
                    <i class="bi bi-x-circle-fill me-2 text-danger"></i>
                    <strong class="me-auto">Error</strong>
                    @break
                @case('warning')
                    <i class="bi bi-exclamation-triangle-fill me-2 text-warning"></i>
                    <strong class="me-auto">Peringatan</strong>
                    @break
                @case('info')
                @default
                    <i class="bi bi-info-circle-fill me-2 text-info"></i>
                    <strong class="me-auto">Informasi</strong>
            @endswitch
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            {{ $message ?? '' }}
            @if(isset($description))
                <small class="text-muted d-block mt-1">{{ $description }}</small>
            @endif
        </div>
</div>

<style>
.toast {
    background: var(--ct-surface, #fff);
    border: 1px solid var(--ct-border, #e5e7eb);
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    min-width: 300px;
}

.toast-header {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid var(--ct-border, #e5e7eb);
    border-radius: 12px 12px 0 0;
    background: transparent;
}

.toast-header.success {
    background: rgba(16, 185, 129, 0.1);
}

.toast-header.error {
    background: rgba(239, 68, 68, 0.1);
}

.toast-header.warning {
    background: rgba(245, 158, 11, 0.1);
}

.toast-header.info {
    background: rgba(59, 130, 246, 0.1);
}

.toast-body {
    padding: 1rem;
    font-size: 0.9375rem;
}

.btn-close {
    opacity: 0.5;
}

.btn-close:hover {
    opacity: 1;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 767.98px) {
    .toast-container {
        left: 0.75rem;
        right: 0.75rem;
        padding: 0.75rem;
    }
    .toast {
        min-width: auto;
        width: 100%;
    }
    .toast-body {
        padding: 0.875rem;
        font-size: 0.875rem;
    }
}
@media (max-width: 575.98px) {
    .toast-container {
        left: 0.5rem;
        right: 0.5rem;
        padding: 0.5rem;
    }
    .toast-header {
        padding: 0.625rem 0.875rem;
    }
    .toast-body {
        padding: 0.75rem;
        font-size: 0.8125rem;
    }
}
</style>
