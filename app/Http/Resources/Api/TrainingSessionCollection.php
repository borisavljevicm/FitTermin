<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TrainingSessionCollection extends ResourceCollection
{
    /**
     * Svaki element kolekcije se formatira kroz TrainingSessionResource.
     */
    public $collects = TrainingSessionResource::class;

    /**
     * Transform the resource collection into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection,
        ];
    }
}
