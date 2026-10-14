<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LocationResource extends JsonResource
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
            'zone'=>$this->zone,
            'code'=>$this->code,
            'is_occupied'=>$this->is_occupied,
            'warehouse_id'=>$this->warehouse_id,
            'warehouse'=>new WarehouseResource($this->whenLoaded('warehouse')),
        ];
    }
}
