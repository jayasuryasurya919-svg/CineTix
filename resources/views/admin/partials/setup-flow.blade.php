@php
    $current = $current ?? 1;
    $steps = [
        ['number' => 1, 'icon' => 'bi-building', 'title' => 'Tempat Acara', 'desc' => 'Lokasi utama acara'],
        ['number' => 2, 'icon' => 'bi-easel', 'title' => 'Ruang / Panggung', 'desc' => 'Area di dalam lokasi'],
        ['number' => 3, 'icon' => 'bi-calendar-event', 'title' => 'Acara', 'desc' => 'Isi pertunjukan atau program'],
        ['number' => 4, 'icon' => 'bi-clock-history', 'title' => 'Jadwal', 'desc' => 'Waktu tampil dan tiket'],
    ];
@endphp

<div class="card-surface p-4 mb-4 setup-flow-card">
    <div class="d-flex justify-content-between align-items-center gap-3 mb-3 flex-wrap">
        <div>
            <div class="setup-flow-kicker">Panduan Singkat</div>
            <h2 class="h6 mb-0">Urutan pembuatan data event</h2>
        </div>
        <div class="text-muted small">Ikuti dari kiri ke kanan agar data tersusun rapi</div>
    </div>

    <div class="setup-flow-grid">
        @foreach ($steps as $step)
            <div class="setup-flow-step {{ $current === $step['number'] ? 'is-current' : ($current > $step['number'] ? 'is-done' : '') }}">
                <div class="setup-flow-badge">
                    <i class="bi {{ $step['icon'] }}"></i>
                </div>
                <div class="setup-flow-copy">
                    <div class="setup-flow-title">
                        <span class="setup-flow-number">Langkah {{ $step['number'] }}</span>
                        <span>{{ $step['title'] }}</span>
                    </div>
                    <div class="setup-flow-desc">{{ $step['desc'] }}</div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<style>
    .setup-flow-card {
        background:
            radial-gradient(circle at top right, rgba(59, 130, 246, 0.1), transparent 28%),
            linear-gradient(160deg, color-mix(in srgb, var(--adm-surface) 96%, #1d4ed8 4%), var(--adm-surface));
    }
    .setup-flow-kicker {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--adm-muted);
        margin-bottom: 0.35rem;
    }
    .setup-flow-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.9rem;
    }
    .setup-flow-step {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 1rem;
        border-radius: 16px;
        border: 1px solid var(--adm-border);
        background: color-mix(in srgb, var(--adm-surface) 94%, transparent);
        min-height: 100%;
    }
    .setup-flow-step.is-current {
        border-color: rgba(59, 130, 246, 0.45);
        box-shadow: 0 12px 28px rgba(59, 130, 246, 0.16);
        background: rgba(59, 130, 246, 0.12);
    }
    .setup-flow-step.is-done {
        border-color: rgba(16, 185, 129, 0.28);
        background: rgba(16, 185, 129, 0.08);
    }
    .setup-flow-badge {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        flex: 0 0 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(15, 23, 42, 0.08);
        color: var(--adm-text);
        border: 1px solid rgba(148, 163, 184, 0.24);
    }
    .setup-flow-step.is-current .setup-flow-badge {
        background: linear-gradient(135deg, var(--adm-accent), var(--adm-accent-2));
        color: #fff;
        border-color: transparent;
    }
    .setup-flow-step.is-done .setup-flow-badge {
        background: rgba(16, 185, 129, 0.16);
        color: #059669;
        border-color: rgba(16, 185, 129, 0.3);
    }
    .setup-flow-copy {
        min-width: 0;
    }
    .setup-flow-title {
        display: flex;
        flex-direction: column;
        gap: 0.2rem;
        font-weight: 700;
        color: var(--adm-text);
        line-height: 1.2;
    }
    .setup-flow-number {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--adm-muted);
        font-weight: 700;
    }
    .setup-flow-desc {
        margin-top: 0.38rem;
        font-size: 0.84rem;
        color: var(--adm-muted);
        line-height: 1.45;
    }
    @media (max-width: 991.98px) {
        .setup-flow-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 575.98px) {
        .setup-flow-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
