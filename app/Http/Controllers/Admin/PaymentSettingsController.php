<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentSettingsController extends Controller
{
    /**
     * @return array<string, string>
     */
    public static function defaultSettings(): array
    {
        return [
            'payment_dana_name' => 'Eventix Official',
            'payment_dana_number' => '0812-7000-1122',
            'payment_gopay_name' => 'Eventix GoPay Bisnis',
            'payment_gopay_number' => '0812-7000-2233',
            'payment_shopeepay_name' => 'Eventix ShopeePay',
            'payment_shopeepay_number' => '0812-7000-3344',
            'payment_bank_name' => 'PT Eventix Indonesia',
            'payment_bank_number' => 'BCA 1234567890',
            'payment_bank_note' => 'Gunakan nama pemesan sebagai berita transfer bila memungkinkan.',
            'platform_service_fee' => '5000',
            'platform_fee_percent' => '5',
        ];
    }

    public function edit(): View
    {
        $settings = AppSetting::getValues(self::defaultSettings());

        return view('admin.settings.payment', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [
            'payment_bank_note' => ['nullable', 'string', 'max:200'],
            'platform_service_fee' => ['required', 'integer', 'min:0', 'max:1000000'],
            'platform_fee_percent' => ['required', 'numeric', 'min:0', 'max:100'],
        ];

        // Terapkan validasi standar untuk semua field nama dan nomor
        foreach (array_keys(self::defaultSettings()) as $key) {
            if (in_array($key, ['payment_bank_note', 'platform_service_fee', 'platform_fee_percent'], true)) continue;
            $rules[$key] = ['required', 'string', 'max:120'];
        }

        $validated = $request->validate($rules);

        AppSetting::putValues($validated);

        return redirect()
            ->route('admin.settings.payment.edit')
            ->with('success', 'Pengaturan pembayaran berhasil diperbarui.');
    }
}
