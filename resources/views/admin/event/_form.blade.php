@php
    $event = $event ?? null;
    $ticketLogoPreviewUrl = old('ticket_logo_url');

    if (blank($ticketLogoPreviewUrl)) {
        $ticketLogoPreviewUrl = $event?->ticket_logo_asset_url;
    } elseif (!preg_match('/^https?:\/\//i', (string) $ticketLogoPreviewUrl) && !str_starts_with((string) $ticketLogoPreviewUrl, 'data:')) {
        $ticketLogoPreviewUrl = \App\Support\PublicAsset::url($ticketLogoPreviewUrl);
    }

    $value = function ($key, $default = '') use ($event) {
        return old($key, $event?->{$key} ?? $default);
    };

    $genreOptions = [
        'Konser',
        'Seminar',
        'Workshop',
        'Stand Up Comedy',
        'Cosplay & Komunitas',
        'Pernikahan & Expo',
        'Festival Kuliner',
        'Esports',
        'Teknologi',
        'Musik',
        'Pameran',
    ];
    $ratingOptions = ['SU', 'Semua Umur', '7+', '13+', '17+', '18+'];

    $genreValue = (string) $value('genre');
    $ratingValue = (string) $value('rating');
    $selectedGenre = in_array($genreValue, $genreOptions, true) ? $genreValue : ($genreValue !== '' ? '__other' : '');
    $selectedRating = in_array($ratingValue, $ratingOptions, true) ? $ratingValue : ($ratingValue !== '' ? '__other' : '');
@endphp

<!-- Basic Info Section -->
<div class="form-section mb-4">
    <div class="form-section-head">
        <div>
            <div class="form-section-kicker">
                <i class="bi bi-stars"></i>
                Event Setup
            </div>
            <h6 class="form-section-title mb-0">
                <i class="bi bi-info-circle me-2 text-primary"></i>Informasi Dasar
            </h6>
        </div>
        <div class="section-status-chip">
            <i class="bi bi-lightning-charge-fill"></i>
            Wajib diisi
        </div>
    </div>
    <div class="alert alert-info mb-3">
        <strong>Urutan mudahnya:</strong> buat <strong>Tempat Acara</strong> dulu, lalu <strong>Ruang / Panggung</strong>, lalu <strong>Acara</strong>, dan terakhir atur <strong>Jadwal</strong>.
    </div>
    
    <div class="mb-3">
        <label class="form-label fw-medium">Nama Acara <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text bg-transparent border-end-0">
                <i class="bi bi-film text-muted"></i>
            </span>
            <input class="form-control border-start-0 ps-0 @error('judul') is-invalid @enderror" 
                   name="judul" value="{{ $value('judul') }}" 
                   placeholder="Masukkan nama acara atau pertunjukan" required>
            @error('judul')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-text">Contoh: Konser Akustik Senja, Seminar Digital Marketing, Stand Up Comedy Jumat Malam.</div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label fw-medium">Kategori Acara <span class="text-muted small">(Opsional)</span></label>
            <div class="preset-select-wrap">
                <div class="preset-select-label">Preset kategori</div>
                <select class="form-select preset-select @error('genre') is-invalid @enderror" name="genre_choice" id="genreChoice">
                    <option value="">Pilih kategori acara</option>
                    @foreach ($genreOptions as $option)
                        <option value="{{ $option }}" {{ $selectedGenre === $option ? 'selected' : '' }}>{{ $option }}</option>
                    @endforeach
                    <option value="__other" {{ $selectedGenre === '__other' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>
            <input class="form-control preset-other mt-2 @error('genre') is-invalid @enderror {{ $selectedGenre === '__other' ? '' : 'd-none' }}"
                id="genreOther"
                name="genre"
                value="{{ $selectedGenre === '__other' ? $genreValue : '' }}"
                placeholder="Tulis kategori acara lainnya">
            @error('genre')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            <div class="form-text">Pilih kategori yang tersedia. Jika belum ada, pilih <strong>Lainnya</strong>.</div>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label fw-medium">Durasi <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text bg-transparent border-end-0">
                    <i class="bi bi-clock text-muted"></i>
                </span>
                <input class="form-control border-start-0 ps-0 @error('durasi') is-invalid @enderror" 
                       type="number" name="durasi" min="1" 
                       value="{{ $value('durasi') }}"
                       placeholder="Dalam jam" required>
                <span class="input-group-text bg-transparent">jam</span>
                @error('durasi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-text">Isi perkiraan total lama acara berlangsung dalam jam.</div>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label fw-medium">Kategori Usia <span class="text-muted small">(Opsional)</span></label>
            <div class="preset-select-wrap">
                <div class="preset-select-label">Preset kategori usia</div>
                <select class="form-select preset-select @error('rating') is-invalid @enderror" name="rating_choice" id="ratingChoice">
                    <option value="">Pilih kategori usia</option>
                    @foreach ($ratingOptions as $option)
                        <option value="{{ $option }}" {{ $selectedRating === $option ? 'selected' : '' }}>{{ $option }}</option>
                    @endforeach
                    <option value="__other" {{ $selectedRating === '__other' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>
            <input class="form-control preset-other mt-2 @error('rating') is-invalid @enderror {{ $selectedRating === '__other' ? '' : 'd-none' }}"
                id="ratingOther"
                name="rating"
                value="{{ $selectedRating === '__other' ? $ratingValue : '' }}"
                placeholder="Tulis kategori usia lainnya">
            @error('rating')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            <div class="form-text">Pakai jika acara punya batasan umur penonton.</div>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-medium">Deskripsi</label>
        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                  name="deskripsi" rows="4" 
                  placeholder="Deskripsi singkat tentang acara...">{{ $value('deskripsi') }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">Tuliskan isi singkat acara, target peserta, atau gambaran pengalaman yang akan didapat penonton.</div>
    </div>

    <div class="mb-0">
        <label class="form-label fw-medium">Kata Sandi Undangan <span class="text-muted small">(Khusus pernikahan)</span></label>
        <div class="input-group">
            <span class="input-group-text bg-transparent border-end-0">
                <i class="bi bi-key text-muted"></i>
            </span>
            <input class="form-control border-start-0 ps-0 @error('invitation_password') is-invalid @enderror"
                   type="password"
                   name="invitation_password"
                   placeholder="Isi password tamu dari penyelenggara">
        </div>
        @error('invitation_password')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
        <div class="form-text">
            Untuk acara pernikahan, tamu wajib memasukkan kata sandi ini saat membuat undangan.
            @if ($event?->invitation_password)
                Password undangan sudah tersimpan. Kosongkan jika tidak ingin mengganti.
            @endif
        </div>
    </div>
</div>

<!-- Poster Section -->
<div class="form-section mb-4">
    <div class="form-section-head">
        <div>
            <div class="form-section-kicker">
                <i class="bi bi-image"></i>
                Visual Asset
            </div>
            <h6 class="form-section-title mb-0">
                <i class="bi bi-image me-2 text-primary"></i>Poster Event
            </h6>
        </div>
    </div>
    
    <div class="mb-3">
        <label class="form-label fw-medium">Upload Poster</label>
        <div class="file-upload-wrapper">
            <input class="form-control @error('poster') is-invalid @enderror" 
                   type="file" name="poster" accept=".jpg,.jpeg,.png,.webp"
                   id="posterInput">
            <div class="upload-helper-card mt-3">
                <div class="upload-helper-icon">
                    <i class="bi bi-cloud-arrow-up"></i>
                </div>
                <div>
                    <div class="fw-semibold">Tarik file atau pilih poster baru</div>
                    <div class="text-muted small">Gunakan visual yang jelas agar event lebih menarik di halaman publik.</div>
                </div>
            </div>
            <div class="form-text text-muted mt-2">
                <i class="bi bi-info-circle me-1"></i>Format: JPG, PNG, WEBP. Maksimal 2MB.
            </div>
            @error('poster')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        @if ($event?->poster_url)
            <div class="current-poster mt-3">
                <label class="form-label small text-muted">Poster Saat Ini</label>
                <div class="poster-preview">
                    <img src="{{ $event->poster_url }}" alt="{{ $event->judul }}">
                    <div class="poster-overlay">
                        <span class="badge bg-dark">Current</span>
                    </div>
                </div>
            </div>
        @endif
        
        <!-- New Preview -->
        <div id="newPosterPreview" class="new-poster-preview mt-3 d-none">
            <label class="form-label small text-muted">Preview Baru</label>
            <div class="poster-preview">
                <img id="previewImg" src="" alt="Preview">
            </div>
        </div>
    </div>
</div>

<!-- Status Section -->
<div class="form-section mb-4">
    <div class="form-section-head">
        <div>
            <div class="form-section-kicker">
                <i class="bi bi-toggle2-on"></i>
                Visibility
            </div>
            <h6 class="form-section-title mb-0">
                <i class="bi bi-gear me-2 text-primary"></i>Pengaturan
            </h6>
        </div>
    </div>
    
    <div class="form-check form-switch mb-3">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" 
               id="is_active" {{ $value('is_active') ? 'checked' : '' }}>
        <label class="form-check-label fw-medium" for="is_active">
            Acara Aktif
            <span class="text-muted small d-block">Tampilkan acara di halaman publik</span>
        </label>
    </div>
</div>

<!-- Ticket Design Section -->
<div class="form-section mb-4">
    <div class="form-section-head">
        <div>
            <div class="form-section-kicker">
                <i class="bi bi-ticket-perforated"></i>
                Ticket Style
            </div>
            <h6 class="form-section-title mb-0">
                <i class="bi bi-ticket-perforated me-2 text-primary"></i>Pengaturan Tiket
            </h6>
        </div>
        <div class="section-status-chip section-status-chip-muted">
            <i class="bi bi-sliders"></i>
            Opsional
        </div>
    </div>
    <p class="text-muted small mb-3">Sistem akan membuat tiket otomatis dengan desain standar. Bagian ini hanya untuk kustomisasi tambahan.</p>

    <details class="ticket-advanced">
        <summary class="ticket-advanced-summary">
            <span><i class="bi bi-sliders me-2"></i>Buka pengaturan tiket lanjutan</span>
            <span class="text-muted small">Opsional</span>
        </summary>

        <div class="ticket-advanced-body pt-3">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-medium">Template Tiket</label>
                    <select class="form-select" name="ticket_template">
                        <option value="classic" {{ $value('ticket_template', 'classic') == 'classic' ? 'selected' : '' }}>Standar</option>
                        <option value="modern" {{ $value('ticket_template') == 'modern' ? 'selected' : '' }}>Modern</option>
                        <option value="minimal" {{ $value('ticket_template') == 'minimal' ? 'selected' : '' }}>Minimal</option>
                        <option value="dark" {{ $value('ticket_template') == 'dark' ? 'selected' : '' }}>Gelap</option>
                        <option value="light" {{ $value('ticket_template') == 'light' ? 'selected' : '' }}>Terang</option>
                    </select>
                    <div class="form-text text-muted">Biarkan standar jika tidak butuh desain khusus</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-medium">Logo Tiket (URL)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="bi bi-link-45deg text-muted"></i>
                        </span>
                        <input class="form-control border-start-0 ps-0" type="url" name="ticket_logo_url" 
                               value="{{ $value('ticket_logo_url') }}" 
                               placeholder="https://example.com/logo.png">
                    </div>
                    <div class="form-text text-muted">Boleh pakai URL eksternal atau unggah file logo di bawah. Jika file diunggah, file akan diprioritaskan sebagai logo tiket.</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-medium">Upload Logo Tiket <span class="text-muted small">(Opsional)</span></label>
                    <input class="form-control @error('ticket_logo_file') is-invalid @enderror" type="file" name="ticket_logo_file" accept=".jpg,.jpeg,.png,.webp" id="ticketLogoInput">
                    @error('ticket_logo_file')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <div class="form-text text-muted">Format JPG, PNG, atau WEBP. Jika diunggah, logo ini akan dipakai pada e-ticket.</div>
                    @if (!empty($ticketLogoPreviewUrl))
                        <div class="mt-3" id="ticketLogoCurrentWrap">
                            <label class="form-label small text-muted">{{ $event?->ticket_logo_asset_url ? 'Logo Tiket Saat Ini' : 'Preview Logo Tiket' }}</label>
                            <div class="ticket-logo-preview">
                                <img src="{{ $ticketLogoPreviewUrl }}" alt="Logo tiket {{ $event->judul ?? 'event' }}">
                            </div>
                        </div>
                    @endif
                    <div class="mt-3 d-none" id="ticketLogoNewWrap">
                        <label class="form-label small text-muted">Preview Logo Baru</label>
                        <div class="ticket-logo-preview">
                            <img id="ticketLogoPreviewImg" src="" alt="Preview logo tiket baru">
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-medium">Warna Utama</label>
                    <div class="color-picker-wrapper">
                        <input class="form-control form-control-color" type="color" name="ticket_primary_color" 
                               value="{{ $value('ticket_primary_color', '#2563eb') }}">
                        <input class="form-control color-text" type="text" 
                               value="{{ $value('ticket_primary_color', '#2563eb') }}" readonly>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-medium">Warna Sekunder</label>
                    <div class="color-picker-wrapper">
                        <input class="form-control form-control-color" type="color" name="ticket_secondary_color" 
                               value="{{ $value('ticket_secondary_color', '#0ea5e9') }}">
                        <input class="form-control color-text" type="text" 
                               value="{{ $value('ticket_secondary_color', '#0ea5e9') }}" readonly>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-medium">Warna Aksen</label>
                    <div class="color-picker-wrapper">
                        <input class="form-control form-control-color" type="color" name="ticket_accent_color" 
                               value="{{ $value('ticket_accent_color', '#60a5fa') }}">
                        <input class="form-control color-text" type="text" 
                               value="{{ $value('ticket_accent_color', '#60a5fa') }}" readonly>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-medium">Warna Teks</label>
                    <div class="color-picker-wrapper">
                        <input class="form-control form-control-color" type="color" name="ticket_text_color" 
                               value="{{ $value('ticket_text_color', '#ffffff') }}">
                        <input class="form-control color-text" type="text" 
                               value="{{ $value('ticket_text_color', '#ffffff') }}" readonly>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-medium">Teks Footer Tiket</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0">
                        <i class="bi bi-text-bottom text-muted"></i>
                    </span>
                    <input class="form-control border-start-0 ps-0" type="text" name="ticket_footer_text" 
                           value="{{ $value('ticket_footer_text') }}" 
                           placeholder="Scan QR saat check-in">
                </div>
            </div>

            <div class="mb-0">
                <label class="form-label fw-medium">CSS Kustom</label>
                <textarea class="form-control font-monospace" name="ticket_custom_css" rows="4" 
                          placeholder="/* CSS kustom untuk tiket */">{{ $value('ticket_custom_css') }}</textarea>
                <div class="form-text text-muted">Untuk kebutuhan desain khusus saja</div>
            </div>
        </div>
    </details>
</div>

<style>
    .form-section {
        background: var(--adm-surface);
        border: 1px solid var(--adm-border);
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
    }
    [data-theme="dark"] .form-section {
        background:
            radial-gradient(circle at top right, rgba(59, 130, 246, 0.08), transparent 28%),
            rgba(30, 41, 59, 0.62);
        box-shadow: 0 18px 34px rgba(2, 6, 23, 0.18);
    }
    .form-section-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .form-section-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        margin-bottom: 0.45rem;
        font-size: 0.72rem;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--adm-accent);
        font-weight: 700;
    }
    .section-status-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        border-radius: 999px;
        padding: 0.45rem 0.72rem;
        background: rgba(34, 197, 94, 0.12);
        border: 1px solid rgba(34, 197, 94, 0.2);
        color: #16a34a;
        font-size: 0.72rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .section-status-chip-muted {
        background: rgba(59, 130, 246, 0.1);
        border-color: rgba(59, 130, 246, 0.18);
        color: var(--adm-accent);
    }
    .form-section-title {
        color: var(--adm-text);
        font-weight: 600;
    }
    .preset-select-wrap {
        border: 1px solid var(--adm-border);
        border-radius: 14px;
        padding: 0.75rem;
        background: color-mix(in srgb, var(--adm-surface) 96%, transparent);
    }
    .preset-select-label {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--adm-muted);
        margin-bottom: 0.45rem;
    }
    .preset-select {
        min-height: 46px;
        border-radius: 12px;
        font-weight: 600;
    }
    .preset-other {
        border-style: dashed;
    }
    .color-picker-wrapper {
        display: flex;
        gap: 0.5rem;
    }
    .form-control-color {
        width: 50px;
        height: 38px;
        padding: 2px;
        border-radius: 8px;
        cursor: pointer;
    }
    .color-text {
        flex: 1;
        font-family: monospace;
        font-size: 0.875rem;
    }
    .poster-preview {
        position: relative;
        width: 120px;
        height: 170px;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--adm-border);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }
    .poster-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .ticket-logo-preview {
        width: 120px;
        height: 120px;
        border-radius: 16px;
        border: 1px solid var(--adm-border);
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0.75rem;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }
    .ticket-logo-preview img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    .poster-overlay {
        position: absolute;
        top: 8px;
        right: 8px;
    }
    .file-upload-wrapper {
        position: relative;
    }
    .upload-helper-card {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        padding: 0.95rem 1rem;
        border-radius: 16px;
        border: 1px dashed var(--adm-border);
        background: color-mix(in srgb, var(--adm-surface) 94%, transparent);
    }
    .upload-helper-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(59, 130, 246, 0.12);
        color: var(--adm-accent);
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .form-check-input {
        width: 2.5em;
        height: 1.25em;
    }
    .form-switch .form-check-input:checked {
        background-color: var(--adm-accent);
        border-color: var(--adm-accent);
    }
    .ticket-advanced {
        border: 1px dashed var(--adm-border);
        border-radius: 18px;
        padding: 0.9rem 1rem;
        background: color-mix(in srgb, var(--adm-surface) 94%, transparent);
    }
    .ticket-advanced-summary {
        list-style: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        cursor: pointer;
        font-weight: 600;
        color: var(--adm-text);
    }
    .ticket-advanced-summary::-webkit-details-marker {
        display: none;
    }
    .ticket-advanced-summary::after {
        content: "\F282";
        font-family: bootstrap-icons;
        font-size: 0.95rem;
        transition: transform 0.2s ease;
    }
    .ticket-advanced[open] .ticket-advanced-summary::after {
        transform: rotate(180deg);
    }
    .ticket-advanced-body {
        margin-top: 0.9rem;
        border-top: 1px solid var(--adm-border);
    }
    @media (max-width: 767.98px) {
        .form-section {
            padding: 1rem;
        }
        .form-section-head {
            flex-direction: column;
        }
        .section-status-chip {
            white-space: normal;
        }
        .upload-helper-card {
            align-items: flex-start;
        }
        .color-picker-wrapper {
            flex-direction: column;
        }
        .form-control-color {
            width: 100%;
            height: 44px;
        }
        .poster-preview,
        .ticket-logo-preview {
            width: 100%;
            max-width: 180px;
        }
        .ticket-advanced {
            padding: 0.8rem 0.85rem;
        }
        .ticket-advanced-summary {
            align-items: flex-start;
        }
    }
</style>

<script>
    const bindChoiceToggle = (selectId, inputId) => {
        const select = document.getElementById(selectId);
        const input = document.getElementById(inputId);
        if (!select || !input) return;

        const sync = () => {
            if (select.value === '__other') {
                input.classList.remove('d-none');
                input.disabled = false;
            } else {
                input.classList.add('d-none');
                input.disabled = true;
                input.value = '';
            }
        };

        if (select.value !== '__other') {
            input.disabled = true;
        }

        select.addEventListener('change', sync);
        sync();
    };

    bindChoiceToggle('genreChoice', 'genreOther');
    bindChoiceToggle('ratingChoice', 'ratingOther');

    // Sync color inputs with text displays
    document.querySelectorAll('input[type="color"]').forEach(colorInput => {
        const textInput = colorInput.nextElementSibling;
        if (textInput && textInput.classList.contains('color-text')) {
            colorInput.addEventListener('input', () => {
                textInput.value = colorInput.value;
            });
        }
    });

    // Poster preview
    const posterInput = document.getElementById('posterInput');
    const newPreview = document.getElementById('newPosterPreview');
    const previewImg = document.getElementById('previewImg');
    const ticketLogoInput = document.getElementById('ticketLogoInput');
    const ticketLogoNewWrap = document.getElementById('ticketLogoNewWrap');
    const ticketLogoPreviewImg = document.getElementById('ticketLogoPreviewImg');
    const ticketLogoCurrentWrap = document.getElementById('ticketLogoCurrentWrap');

    if (posterInput) {
        posterInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    newPreview.classList.remove('d-none');
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }

    if (ticketLogoInput) {
        ticketLogoInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    ticketLogoPreviewImg.src = e.target.result;
                    ticketLogoNewWrap.classList.remove('d-none');
                    if (ticketLogoCurrentWrap) {
                        ticketLogoCurrentWrap.classList.add('opacity-50');
                    }
                };
                reader.readAsDataURL(this.files[0]);
            } else {
                ticketLogoPreviewImg.src = '';
                ticketLogoNewWrap.classList.add('d-none');
                if (ticketLogoCurrentWrap) {
                    ticketLogoCurrentWrap.classList.remove('opacity-50');
                }
            }
        });
    }
</script>
