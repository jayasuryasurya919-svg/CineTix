@props([
    'items' => [],
    'homeIcon' => 'bi-house-door'
])

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ route('public.landing') }}" class="text-decoration-none">
                <i class="{{ $homeIcon }}"></i>
            </a>
        </li>
        
        @foreach($items as $index => $item)
            @if(!empty($item['url']) && !$loop->last)
                <li class="breadcrumb-item">
                    <a href="{{ $item['url'] }}" class="text-decoration-none">
                        {{ $item['label'] }}
                    </a>
                </li>
            @else
                <li class="breadcrumb-item active" aria-current="page">
                    {{ $item['label'] }}
                </li>
            @endif
        @endforeach
    </ol>
</nav>

<style>
.breadcrumb {
    --bs-breadcrumb-margin-bottom: 0;
    --bs-breadcrumb-divider: '';
    font-size: 0.875rem;
    padding: 0.5rem 0;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    color: var(--ct-muted, #64748b);
    font-weight: 600;
    padding: 0 0.5rem;
}

.breadcrumb-item a {
    color: var(--ct-primary, #3b82f6);
    transition: color 0.2s ease;
}

.breadcrumb-item a:hover {
    color: var(--ct-primary-2, #0ea5e9);
}

.breadcrumb-item.active {
    color: var(--ct-muted, #64748b);
    font-weight: 500;
}

[data-theme="dark"] .breadcrumb-item a {
    color: #60a5fa;
}

[data-theme="dark"] .breadcrumb-item a:hover {
    color: #93c5fd;
}

[data-theme="dark"] .breadcrumb-item.active {
    color: #94a3b8;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 767.98px) {
    .breadcrumb {
        font-size: 0.8125rem;
        flex-wrap: wrap;
        gap: 0.25rem 0;
    }
    .breadcrumb-item + .breadcrumb-item::before {
        padding: 0 0.35rem;
    }
}
@media (max-width: 575.98px) {
    .breadcrumb {
        font-size: 0.75rem;
    }
}
</style>
