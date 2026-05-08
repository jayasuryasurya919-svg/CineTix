<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transform DetailPemesanan (BookingDetail) model to JSON API format.
 */
class DetailPemesananResource extends JsonResource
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
            'pemesanan_id' => $this->pemesanan_id,
            'jadwal_id' => $this->jadwal_id,
            'nama_tiket' => $this->nama_tiket,
            'kelas' => $this->kelas,
            'jumlah' => $this->jumlah,
            'harga_satuan' => $this->harga_satuan,
            'subtotal' => $this->subtotal,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
