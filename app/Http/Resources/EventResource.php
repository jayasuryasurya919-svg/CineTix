<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transform Event model to JSON API format.
 */
class EventResource extends JsonResource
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
            'judul' => $this->judul,
            'genre' => $this->genre,
            'durasi' => $this->durasi,
            'rating' => $this->rating,
            'deskripsi' => $this->deskripsi,
            'poster_url' => $this->poster_url,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            
            // Relationships
            'jadwals_count' => $this->whenCounted('jadwals', $this->jadwals_count),
            'reviews_count' => $this->whenCounted('reviews', $this->reviews_count),
        ];
    }
}
