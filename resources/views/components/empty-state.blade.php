@props([
    'icon' => 'bi-inbox',
    'title' => 'Tidak ada data',
    'message' => 'Data tidak tersedia.',
    'actionUrl' => null,
    'actionLabel' => 'Kembali'
])

<div class="empty-state text-center py-5">
    <div class="empty-state-icon mb-3">
        <i class="{{ $icon }}"></i>
    </div>
    <h5 class="empty-state-title">{{ $title }}</h5>
    <p class="empty-state-message text-muted mb-4">{{ $message }}</p>
    
    @if($actionUrl)
        <a href="{{ $actionUrl }}" class="btn btn-primary">
            <i class="bi bi-arrow-left me-2"></i>{{ $actionLabel }}
        </a>
    @endif
</div>

<style>
.empty-state {
    padding: 3rem 1.5rem;
}

.empty-state-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(14, 165, 233, 0.1));
}

.empty-state-icon i {
    font-size: 2.5rem;
    color: var(--ct-primary, #3b82f6);
}

.empty-state-title {
    font-weight: 600;
    color: var(--ct-text, #0f172a);
    margin-bottom: 0.5rem;
}

.empty-state-message {
    font-size: 0.9375rem;
    max-width: 400px;
    margin-left: auto;
    margin-right: auto;
}

[data-theme="dark"] .empty-state-icon {
    background: linear-gradient(135deg, rgba(124, 107, 255, 0.15), rgba(78, 163, 255, 0.15));
}

[data-theme="dark"] .empty-state-icon i {
    color: #a78bfa;
}

[data-theme="dark"] .empty-state-title {
    color: #e2e8f0;
}

[data-theme="dark"] .empty-state-message {
    color: #94a3b8 !important;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 767.98px) {
    .empty-state {
        padding: 2rem 1rem;
    }
    .empty-state-icon {
        width: 64px;
        height: 64px;
    }
    .empty-state-icon i {
        font-size: 2rem;
    }
}
@media (max-width: 575.98px) {
    .empty-state {
        padding: 1.5rem 0.75rem;
    }
    .empty-state-icon {
        width: 56px;
        height: 56px;
    }
    .empty-state-icon i {
        font-size: 1.75rem;
    }
    .empty-state-title {
        font-size: 1rem;
    }
    .empty-state-message {
        font-size: 0.875rem;
    }
}
</style>
