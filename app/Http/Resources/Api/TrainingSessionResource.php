<?php

namespace App\Http\Resources\Api;

use App\Services\BookingRules;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrainingSessionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        $bookedCount = (int) $this->booked_count;

        return [
            'id' => $this->id,
            'training_type' => [
                'id' => $this->trainingType->id,
                'name' => $this->trainingType->name,
            ],
            'room' => [
                'id' => $this->room->id,
                'name' => $this->room->name,
            ],
            'trainer' => [
                'id' => $this->trainer->id,
                'name' => $this->trainer->name,
            ],
            'starts_at' => $this->starts_at->toIso8601String(),
            'ends_at' => $this->ends_at->toIso8601String(),
            'capacity' => $this->capacity,
            'booked_count' => $bookedCount,
            'available_spots' => BookingRules::availableSpots($this->capacity, $bookedCount),
        ];
    }
}
