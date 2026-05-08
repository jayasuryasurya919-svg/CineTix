<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transform Booking (Pemesanan) model to JSON API format.
 */
class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'jadwal_id' => $this->jadwal_id,
            'nama_pemesan' => $this->nama_pemesan,
            'no_hp' => $this->no_hp,
            'total_tiket' => $this->total_tiket,
            'subtotal_tiket' => $this->subtotal_tiket_amount,
            'voucher_discount' => (int) ($this->voucher_discount ?? 0),
            'service_fee' => $this->service_fee_amount,
            'platform_fee' => $this->platform_fee_amount,
            'vendor_payout' => $this->vendor_payout_amount,
            'grand_total' => $this->grand_total_amount,
            'total_harga' => $this->total_harga,
            'status' => $this->status,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            
            // Relationships
            'jadwal' => new JadwalResource($this->whenLoaded('jadwal')),
            'detail_pemesanans' => DetailPemesananResource::collection($this->whenLoaded('detailPemesanans')),
        ];
    }
}
