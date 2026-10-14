<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockMovementResource extends JsonResource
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
            'reference_number' => $this->reference_number,
            'type' => $this->type,
            'notes' => $this->notes,
            'created_at' => $this->created_at ? $this->created_at->setTimezone('Europe/Budapest')->format('Y.m.d. H:i') : null,
            'updated_at' => $this->updated_at ? $this->updated_at->setTimezone('Europe/Budapest')->format('Y.m.d. H:i') : null,
            'partner' => new PartnerResource($this->whenLoaded('partner')),
            'user' => new UserResource($this->whenLoaded('user')),
            'total' =>  $this->relationLoaded('items')
                ? round($this->items->sum(function ($item) {
                    return $item->quantity * $item->unit_price;
                }), 2)
                : 0.00,
            'source_warehouse' => new WarehouseResource($this->whenLoaded('sourceWarehouse')),
            'target_warehouse' => new WarehouseResource($this->whenLoaded('targetWarehouse')),
            'items' => StockMovementItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
