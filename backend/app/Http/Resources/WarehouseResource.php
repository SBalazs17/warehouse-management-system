<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WarehouseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=>$this->id,
            'name'=>$this->name,
            'address'=>$this->address,
            'total_locations'=>$this->locations()->count(),
            'free_locations'=>$this->freeLocationsCount(),
            'locations'=>LocationResource::collection($this->whenLoaded('locations')),
        ];
    }
}
