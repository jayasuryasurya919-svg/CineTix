@props([
    'placeholder' => 'Cari event, venue, atau jadwal...',
    'action' => route('public.search'),
    'method' => 'GET',
    'minChars' => 2
])

<form action="{{ $action }}" method="{{ $method }}" class="search-form" role="search">
    <div class="search-wrapper position-relative">
        <div class="input-group">
            <span class="input-group-text">
                <i class="bi bi-search"></i>
            </span>
            <input 
                type="search" 
                name="q"
                class="form-control search-input" 
                placeholder="{{ $placeholder }}"
                aria-label="Pencarian"
                autocomplete="off"
                data-min-chars="{{ $minChars }}"
                data-suggestions-url="{{ route('public.search.suggestions') }}"
            >
            <button class="btn btn-primary" type="submit">
                Cari
            </button>
        </div>
        
        <!-- Search Suggestions Dropdown -->
        <div class="search-suggestions position-absolute top-100 start-0 end-0 mt-2 bg-white rounded-3 shadow-lg overflow-hidden d-none" style="z-index: 1000; max-height: 400px; overflow-y: auto;">
            <!-- Content loaded via AJAX -->
        </div>
    </div>
</form>

<style>
.search-wrapper {
    max-width: 600px;
    width: 100%;
}

.search-form {
    width: 100%;
}

.search-form .input-group {
    align-items: stretch;
    width: 100%;
    border: 1px solid rgba(148, 163, 184, 0.24);
    border-radius: 22px;
    overflow: hidden;
    background: rgba(255, 255, 255, 0.98);
    box-shadow: 0 18px 36px rgba(15, 23, 42, 0.08);
}

.search-form .input-group-text,
.search-form .search-input,
.search-form .btn {
    min-height: 58px;
    border: 0;
}

.search-form .input-group-text {
    padding-inline: 1.2rem;
    background: transparent;
    color: #64748b;
}

.search-form .btn {
    min-width: 124px;
    font-weight: 700;
    border-radius: 16px !important;
    margin: 7px;
    min-height: 44px;
    box-shadow: none;
}

[data-theme="dark"] .search-form .input-group {
    border-color: rgba(148, 163, 184, 0.16);
    background: rgba(7, 14, 28, 0.92);
    box-shadow: 0 22px 44px rgba(2, 6, 23, 0.26);
}

[data-theme="dark"] .search-form .input-group-text {
    color: #94a3b8;
}

.search-form .search-input {
    background: transparent;
    color: var(--ct-text, #0f172a);
    font-size: 1rem;
    padding-inline: 0.25rem 1rem;
}

.search-form .search-input::placeholder {
    color: #7c8aa0;
}

[data-theme="dark"] .search-form .search-input::placeholder {
    color: #7f8da3;
}

.search-input:focus {
    border-color: var(--ct-primary, #3b82f6);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
}

.search-suggestions {
    border: 1px solid var(--ct-border, #e2e8f0);
}

.search-suggestions .suggestion-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    text-decoration: none;
    color: var(--ct-text, #0f172a);
    transition: background-color 0.15s ease;
    border-bottom: 1px solid var(--ct-border, #e2e8f0);
}

.search-suggestions .suggestion-item:last-child {
    border-bottom: none;
}

.search-suggestions .suggestion-item:hover {
    background-color: rgba(59, 130, 246, 0.08);
}

.search-suggestions .suggestion-item i {
    font-size: 1.1rem;
    color: var(--ct-primary, #3b82f6);
}

.search-suggestions .suggestion-item .text {
    flex: 1;
}

.search-suggestions .suggestion-item .type-badge {
    font-size: 0.7rem;
    padding: 0.2rem 0.5rem;
    border-radius: 999px;
    background: rgba(59, 130, 246, 0.1);
    color: var(--ct-primary, #3b82f6);
    text-transform: uppercase;
    font-weight: 600;
}

[data-theme="dark"] .search-suggestions {
    background: rgba(15, 23, 42, 0.98);
    border-color: rgba(148, 163, 184, 0.22);
}

[data-theme="dark"] .search-suggestions .suggestion-item {
    color: #e2e8f0;
}

[data-theme="dark"] .search-suggestions .suggestion-item:hover {
    background: rgba(59, 130, 246, 0.14);
}

[data-theme="dark"] .search-suggestions .suggestion-item i {
    color: #8ab4ff;
}

[data-theme="dark"] .search-suggestions .suggestion-item .type-badge {
    background: rgba(59, 130, 246, 0.14);
    color: #8ab4ff;
}

.loading-spinner {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
}

.no-results {
    padding: 1.5rem;
    text-align: center;
    color: var(--ct-muted, #64748b);
}

@media (max-width: 575.98px) {
    .search-wrapper {
        max-width: 100%;
    }

    .search-form .input-group {
        display: flex;
        flex-wrap: wrap;
        gap: 0.6rem;
        padding: 0.65rem;
        border-radius: 24px;
    }

    .search-form .input-group-text,
    .search-form .search-input {
        min-height: 46px;
    }

    .search-form .input-group-text {
        flex: 0 0 46px;
        border-radius: 16px;
        justify-content: center;
        padding-inline: 0;
    }

    .search-form .search-input {
        flex: 1 1 0;
        min-width: 0;
        border-radius: 16px !important;
        font-size: 0.9rem;
    }

    .search-form .btn {
        flex: 1 0 100%;
        margin-top: 0;
        margin-left: 0 !important;
        min-height: 46px;
        width: 100%;
        min-width: 0;
        border-radius: 16px !important;
        font-size: 0.9rem;
        padding-inline: 0.9rem;
        margin: 0;
    }

    .search-suggestions {
        margin-top: 0.45rem !important;
        border-radius: 14px !important;
        max-height: 320px !important;
    }
}
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('.search-input');
    const suggestionsBox = document.querySelector('.search-suggestions');
    const minChars = parseInt(searchInput?.dataset?.minChars || 2);
    let debounceTimer = null;

    if (!searchInput || !suggestionsBox) return;

    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        
        clearTimeout(debounceTimer);
        
        if (query.length < minChars) {
            suggestionsBox.classList.add('d-none');
            return;
        }

        debounceTimer = setTimeout(() => {
            fetchSuggestions(query);
        }, 300);
    });

    searchInput.addEventListener('focus', function() {
        if (this.value.trim().length >= minChars && suggestionsBox.querySelector('.suggestion-item')) {
            suggestionsBox.classList.remove('d-none');
        }
    });

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.search-wrapper')) {
            suggestionsBox.classList.add('d-none');
        }
    });

    async function fetchSuggestions(query) {
        const url = searchInput.dataset.suggestionsUrl + '?q=' + encodeURIComponent(query);
        
        suggestionsBox.innerHTML = '<div class="loading-spinner"><div class="spinner-border spinner-border-sm text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';
        suggestionsBox.classList.remove('d-none');

        try {
            const response = await fetch(url);
            const suggestions = await response.json();

            if (!suggestions || suggestions.length === 0) {
                suggestionsBox.innerHTML = '<div class="no-results">Tidak ada hasil pencarian</div>';
                return;
            }

            renderSuggestions(suggestions);
        } catch (error) {
            console.error('Search error:', error);
            suggestionsBox.classList.add('d-none');
        }
    }

    function renderSuggestions(suggestions) {
        const html = suggestions.map(item => `
            <a href="${item.url}" class="suggestion-item">
                <i class="bi ${item.icon}"></i>
                <span class="text">${escapeHtml(item.text)}</span>
                <span class="type-badge">${item.type}</span>
            </a>
        `).join('');

        suggestionsBox.innerHTML = html;
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
});
</script>
@endpush

