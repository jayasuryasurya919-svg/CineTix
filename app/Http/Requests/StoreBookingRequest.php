<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'jadwal_id' => ['required', 'exists:jadwals,id'],
            'nama_pemesan' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\-\'\.]+$/u'],
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^[0-9\+\-\(\)\s]+$/'],
            'seat_class' => ['required', 'string', 'max:30', Rule::in(['Economy', 'Regular', 'VIP', 'VVIP'])],
            'qty' => ['required', 'integer', 'min:1', 'max:10'],
            'voucher_code' => ['nullable', 'string', 'max:50'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'jadwal_id.required' => 'Sesi event wajib dipilih.',
            'jadwal_id.exists' => 'Sesi event tidak ditemukan.',
            'nama_pemesan.required' => 'Nama pemesan wajib diisi.',
            'nama_pemesan.regex' => 'Nama pemesan hanya boleh mengandung huruf, spasi, dan tanda baca dasar.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex' => 'Format nomor HP tidak valid.',
            'seat_class.required' => 'Kelas tiket wajib dipilih.',
            'seat_class.in' => 'Kelas tiket tidak valid. Pilihan: Economy, Regular, VIP, VVIP.',
            'qty.required' => 'Jumlah tiket wajib diisi.',
            'qty.min' => 'Minimal pemesanan 1 tiket.',
            'qty.max' => 'Maksimal pemesanan 10 tiket per transaksi.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'seat_class' => ucfirst(strtolower($this->input('seat_class', 'Regular'))),
        ]);
    }
}
