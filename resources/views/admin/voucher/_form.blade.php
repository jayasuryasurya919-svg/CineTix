@csrf

<div class="mb-3">
    <label for="name" class="form-label">Nama Voucher <span class="text-danger">*</span></label>
    <input type="text" name="name" id="name" 
           class="form-control @error('name') is-invalid @enderror" 
           value="{{ old('name', $voucher->name ?? '') }}" 
           required maxlength="100">
    <div class="form-text">Nama deskriptif untuk voucher (contoh: Diskon Event 50%)</div>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="code" class="form-label">Kode Voucher <span class="text-danger">*</span></label>

        <input type="text" name="code" id="code" 
               class="form-control @error('code') is-invalid @enderror" 
               value="{{ old('code', $voucher->code ?? '') }}" 
               required maxlength="50" style="text-transform: uppercase;">
        <div class="form-text">Kode unik untuk voucher (contoh: EVENT50)</div>
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="type" class="form-label">Tipe Diskon <span class="text-danger">*</span></label>
        <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
            <option value="percentage" {{ (old('type', $voucher->type ?? '') === 'percentage') ? 'selected' : '' }}>
                Persentase (%)
            </option>
            <option value="fixed" {{ (old('type', $voucher->type ?? '') === 'fixed') ? 'selected' : '' }}>
                Nominal Tetap (Rp)
            </option>
        </select>
        @error('type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="value" class="form-label">Nilai Diskon <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text" id="value-prefix">%</span>
            <input type="number" name="value" id="value" 
                   class="form-control @error('value') is-invalid @enderror" 
                   value="{{ old('value', $voucher->value ?? '') }}" 
                   required min="0" step="0.01">
        </div>
        <div class="form-text" id="value-help">Persentase diskon (1-100)</div>
        @error('value')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="usage_limit" class="form-label">Limit Penggunaan <span class="text-danger">*</span></label>
        <input type="number" name="usage_limit" id="usage_limit" 
               class="form-control @error('usage_limit') is-invalid @enderror" 
               value="{{ old('usage_limit', $voucher->usage_limit ?? 100) }}" 
               required min="1">
        <div class="form-text">Berapa kali voucher bisa digunakan</div>
        @error('usage_limit')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="min_purchase" class="form-label">Minimal Pembelian</label>
        <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input type="number" name="min_purchase" id="min_purchase" 
                   class="form-control @error('min_purchase') is-invalid @enderror" 
                   value="{{ old('min_purchase', $voucher->min_purchase ?? 0) }}" 
                   min="0" step="0.01">
        </div>
        <div class="form-text">Minimal total pembelian untuk menggunakan voucher</div>
        @error('min_purchase')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3" id="max_discount_container">
        <label for="max_discount" class="form-label">Maksimal Diskon</label>
        <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input type="number" name="max_discount" id="max_discount" 
                   class="form-control @error('max_discount') is-invalid @enderror" 
                   value="{{ old('max_discount', $voucher->max_discount ?? '') }}" 
                   min="0" step="0.01">
        </div>
        <div class="form-text">Batas maksimal diskon (untuk tipe persentase)</div>
        @error('max_discount')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="valid_from" class="form-label">Valid Dari <span class="text-danger">*</span></label>
        <input type="datetime-local" name="valid_from" id="valid_from" 
               class="form-control @error('valid_from') is-invalid @enderror" 
               value="{{ old('valid_from', isset($voucher) ? $voucher->valid_from->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}" 
               required>
        @error('valid_from')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="valid_until" class="form-label">Valid Sampai <span class="text-danger">*</span></label>
        <input type="datetime-local" name="valid_until" id="valid_until" 
               class="form-control @error('valid_until') is-invalid @enderror" 
               value="{{ old('valid_until', isset($voucher) ? $voucher->valid_until->format('Y-m-d\TH:i') : now()->addDays(30)->format('Y-m-d\TH:i')) }}" 
               required>
        @error('valid_until')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi</label>
    <textarea name="description" id="description" rows="3" 
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $voucher->description ?? '') }}</textarea>
    <div class="form-text">Deskripsi singkat tentang voucher ini</div>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <div class="form-check">
        <input type="checkbox" name="is_active" id="is_active" value="1" 
               class="form-check-input" 
               {{ old('is_active', $voucher->is_active ?? true) ? 'checked' : '' }}>
        <label class="form-check-label" for="is_active">
            Voucher Aktif
        </label>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const valuePrefix = document.getElementById('value-prefix');
    const valueHelp = document.getElementById('value-help');
    const maxDiscountContainer = document.getElementById('max_discount_container');
    
    function updateFields() {
        const type = typeSelect.value;
        if (type === 'percentage') {
            valuePrefix.textContent = '%';
            valueHelp.textContent = 'Persentase diskon (1-100)';
            maxDiscountContainer.style.display = 'block';
        } else {
            valuePrefix.textContent = 'Rp';
            valueHelp.textContent = 'Nominal diskon dalam Rupiah';
            maxDiscountContainer.style.display = 'none';
        }
    }
    
    typeSelect.addEventListener('change', updateFields);
    updateFields(); // Initial call
});
</script>
