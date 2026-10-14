<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockMovementItemResource extends JsonResource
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
            'quantity' => $this->quantity,
            'unit_price' => $this->unit_price,
            'line_total' => round($this->quantity * $this->unit_price, 2),
            'stock_movement' => new StockMovementResource($this->whenLoaded('stockMovement')),
            'product' => new ProductResource($this->whenLoaded('product')),
        ];
    }
}
