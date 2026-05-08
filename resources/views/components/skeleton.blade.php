{{-- Skeleton Loading Component - Reusable --}}
{{-- Usage: @include('components.skeleton', ['type' => 'card', 'count' => 3]) --}}

@switch($type ?? 'card')
    @case('table')
        <div class="skeleton-table">
            @for($i = 0; $i < ($count ?? 5); $i++)
                <div class="skeleton-row">
                    <div class="skeleton-cell" style="width: 5%;">
                        <div class="skeleton skeleton-circle"></div>
                    </div>
                    <div class="skeleton-cell" style="width: 30%;">
                        <div class="skeleton skeleton-text"></div>
                        <div class="skeleton skeleton-text-sm"></div>
                    </div>
                    <div class="skeleton-cell" style="width: 20%;">
                        <div class="skeleton skeleton-text"></div>
                    </div>
                    <div class="skeleton-cell" style="width: 15%;">
                        <div class="skeleton skeleton-badge"></div>
                    </div>
                    <div class="skeleton-cell" style="width: 20%;">
                        <div class="skeleton skeleton-text"></div>
                    </div>
                    <div class="skeleton-cell" style="width: 10%;">
                        <div class="skeleton skeleton-button"></div>
                    </div>
                </div>
            @endfor
        </div>
        @break

    @case('list')
        @for($i = 0; $i < ($count ?? 4); $i++)
            <div class="skeleton-list-item">
                <div class="skeleton skeleton-rect" style="width: 60px; height: 60px; border-radius: 12px;"></div>
                <div class="skeleton-list-content">
                    <div class="skeleton skeleton-text"></div>
                    <div class="skeleton skeleton-text-sm"></div>
                    <div class="skeleton skeleton-text-xs"></div>
                </div>
            </div>
        @endfor
        @break

    @case('card')
    @default
        <div class="row g-4">
            @for($i = 0; $i < ($count ?? 4); $i++)
                <div class="col-md-6 col-lg-4">
                    <div class="skeleton-card">
                        <div class="skeleton skeleton-image"></div>
                        <div class="skeleton-card-body">
                            <div class="skeleton skeleton-title"></div>
                            <div class="skeleton skeleton-text"></div>
                            <div class="skeleton skeleton-text-sm"></div>
                            <div class="skeleton skeleton-button mt-3"></div>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
@endswitch

<style>
/* Base Skeleton Styles */
.skeleton {
    background: linear-gradient(90deg, 
        rgba(0, 0, 0, 0.06) 25%, 
        rgba(0, 0, 0, 0.1) 50%, 
        rgba(0, 0, 0, 0.06) 75%
    );
    background-size: 200% 100%;
    animation: skeleton-loading 1.5s ease-in-out infinite;
    border-radius: 6px;
}

.skeleton-text {
    height: 14px;
    width: 100%;
    margin-bottom: 8px;
}

.skeleton-text-sm {
    height: 12px;
    width: 70%;
    margin-bottom: 6px;
}

.skeleton-text-xs {
    height: 10px;
    width: 50%;
}

.skeleton-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
}

.skeleton-rect {
    height: 80px;
}

.skeleton-button {
    height: 36px;
    width: 120px;
    border-radius: 8px;
}

.skeleton-badge {
    height: 24px;
    width: 80px;
    border-radius: 12px;
}

/* Card Skeleton */
.skeleton-card {
    background: var(--ct-surface, #fff);
    border: 1px solid var(--ct-border, #e5e7eb);
    border-radius: 16px;
    overflow: hidden;
}

.skeleton-card-body {
    padding: 1.25rem;
}

.skeleton-image {
    height: 180px;
    width: 100%;
    border-radius: 0;
}

.skeleton-title {
    height: 20px;
    width: 80%;
    margin-bottom: 12px;
}

/* Table Skeleton */
.skeleton-table {
    background: var(--ct-surface, #fff);
    border: 1px solid var(--ct-border, #e5e7eb);
    border-radius: 12px;
    overflow: hidden;
}

.skeleton-row {
    display: flex;
    align-items: center;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--ct-border, #e5e7eb);
}

.skeleton-row:last-child {
    border-bottom: none;
}

.skeleton-cell {
    padding: 0 0.5rem;
}

/* List Skeleton */
.skeleton-list-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: var(--ct-surface, #fff);
    border: 1px solid var(--ct-border, #e5e7eb);
    border-radius: 12px;
    margin-bottom: 0.75rem;
}

.skeleton-list-content {
    flex: 1;
}

@keyframes skeleton-loading {
    0% {
        background-position: 200% 0;
    }
    100% {
        background-position: -200% 0;
    }
}

/* Dark mode support */
[data-theme="dark"] .skeleton {
    background: linear-gradient(90deg, 
        rgba(255, 255, 255, 0.04) 25%, 
        rgba(255, 255, 255, 0.08) 50%, 
        rgba(255, 255, 255, 0.04) 75%
    );
    background-size: 200% 100%;
}

[data-theme="dark"] .skeleton-card,
[data-theme="dark"] .skeleton-table,
[data-theme="dark"] .skeleton-list-item {
    background: rgba(30, 41, 59, 0.5);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 767.98px) {
    .skeleton-table {
        overflow-x: auto;
        display: block;
    }
    .skeleton-row {
        min-width: 600px;
        padding: 0.875rem 1rem;
    }
    .skeleton-list-item {
        padding: 0.875rem;
        gap: 0.875rem;
    }
    .skeleton-card-body {
        padding: 1rem;
    }
    .skeleton-image {
        height: 160px;
    }
    .skeleton-title {
        height: 18px;
        margin-bottom: 10px;
    }
    .skeleton-text {
        height: 12px;
        margin-bottom: 6px;
    }
    .skeleton-text-sm {
        height: 10px;
    }
    .skeleton-button {
        height: 32px;
        width: 100px;
    }
}
@media (max-width: 575.98px) {
    .skeleton-row {
        padding: 0.75rem;
    }
    .skeleton-list-item {
        padding: 0.75rem;
        gap: 0.75rem;
    }
    .skeleton-list-content {
        min-width: 0;
    }
    .skeleton-card-body {
        padding: 0.875rem;
    }
    .skeleton-image {
        height: 140px;
    }
    .skeleton-rect {
        width: 48px !important;
        height: 48px !important;
    }
}
