<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'tour_departure_id' => $this->tour_departure_id,
            'booking_code' => $this->booking_code,
            'group_size' => $this->group_size,
            'total_amount' => (float) $this->total_amount,
            'status' => $this->status,
            'departure' => new TourDepartureResource($this->whenLoaded('departure')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
