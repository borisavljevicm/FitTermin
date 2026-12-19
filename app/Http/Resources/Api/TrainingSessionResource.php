<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrainingSessionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'training_type_id' => $this->training_type_id,
            'room_id' => $this->room_id,
            'trainer_id' => $this->trainer_id,
            'starts_at' => $this->starts_at,
            'ends_at' => $this->ends_at,
            'capacity' => $this->capacity,
            'bookings' => BookingCollection::make($this->whenLoaded('bookings')),
        ];
    }
}
