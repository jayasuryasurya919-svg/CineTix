<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transform Jadwal (Schedule) model to JSON API format.
 */
class JadwalResource extends JsonResource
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
            'event_id' => $this->event_id,
            'studio_id' => $this->studio_id,
            'tanggal' => $this->tanggal?->toDateString(),
            'jam_mulai' => $this->jam_mulai,
            'jam_selesai' => $this->jam_selesai,
            'harga_tiket' => $this->harga_tiket,
            'max_tiket_regular' => $this->max_tiket_regular,
            'is_past' => $this->isPast(),
            'is_sold_out' => $this->isSoldOut(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            
            // Relationships
            'event' => new EventResource($this->whenLoaded('event')),
            'studio' => new StudioResource($this->whenLoaded('studio')),
        ];
    }
}
