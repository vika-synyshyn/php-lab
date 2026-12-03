<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TourResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'duration_days' => $this->duration_days,
            'base_price' => (float) $this->base_price,
            'status' => $this->status,
            'owner_id' => $this->manager_id,

            'category' => $this->whenLoaded('category', fn () => [
                'id' => $this->category->id,
                'name' => $this->category->name,
            ]),

            'destination' => $this->whenLoaded('destination', fn () => [
                'id' => $this->destination->id,
                'country' => $this->destination->country,
                'region' => $this->destination->region,
                'city' => $this->destination->city,
            ]),

            'hotels' => $this->whenLoaded('hotels', fn () => $this->hotels->map(fn ($hotel) => [
                'id' => $hotel->id,
                'name' => $hotel->name,
                'stars' => $hotel->stars,
            ])
            ),

            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
