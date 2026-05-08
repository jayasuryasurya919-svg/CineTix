<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Request validation for schedule (jadwal) creation.
 */
class StoreJadwalRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'event_id' => ['required', 'integer', 'exists:events,id'],
            'studio_id' => ['required', 'integer', 'exists:stages,id'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'date_format:H:i', 'after:jam_mulai'],
            'harga_tiket' => ['required', 'integer', 'min:0'],
            'max_tiket_regular' => ['nullable', 'integer', 'min:1'],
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
            'event_id.required' => 'Event harus dipilih.',
            'event_id.exists' => 'Event tidak valid.',
            'studio_id.required' => 'Studio/Venue harus dipilih.',
            'studio_id.exists' => 'Studio/Venue tidak valid.',
            'tanggal.required' => 'Tanggal harus diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'tanggal.after_or_equal' => 'Tanggal tidak boleh kurang dari hari ini.',
            'jam_mulai.required' => 'Jam mulai harus diisi.',
            'jam_mulai.date_format' => 'Format jam mulai tidak valid (gunakan format HH:MM).',
            'jam_selesai.date_format' => 'Format jam selesai tidak valid (gunakan format HH:MM).',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
            'harga_tiket.required' => 'Harga ticket harus diisi.',
            'harga_tiket.integer' => 'Harga ticket harus angka.',
            'harga_tiket.min' => 'Harga ticket tidak boleh negatif.',
            'max_tiket_regular.integer' => 'Kuota ticket harus angka.',
            'max_tiket_regular.min' => 'Kuota ticket minimal 1.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Add :00 seconds if not provided
        if ($this->jam_mulai && strlen($this->jam_mulai) === 5) {
            $this->merge([
                'jam_mulai' => $this->jam_mulai . ':00',
            ]);
        }

        if ($this->jam_selesai && strlen($this->jam_selesai) === 5) {
            $this->merge([
                'jam_selesai' => $this->jam_selesai . ':00',
            ]);
        }
    }
}
