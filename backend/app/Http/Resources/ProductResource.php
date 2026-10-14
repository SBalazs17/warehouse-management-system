<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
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
            'sku'=>$this->sku,
            'ean'=>$this->ean,
            'name'=>$this->name,
            'description'=>$this->description,
            'unit_price'=>$this->unit_price,
            'unit'=>$this->unit,
            'min_stock'=>$this->min_stock,
            'is_active'=>$this->is_active==0?false:true,
            'category'=>new CategoryResource($this->whenLoaded('category')),
            'available_quantity' => $this->whenLoaded('inventories', function () {
            return $this->inventories->max(fn ($inventory) => $inventory->quantity - $inventory->reserved_quantity);}),
            'inventories' => $this->whenLoaded('inventories', function () {
            return $this->inventories->map(function ($inventory) {
                return [
                    'id' => $inventory->id,
                    'quantity' => $inventory->quantity,
                    'warehouse' => $inventory->warehouse ? [
                        'id' => $inventory->warehouse->id,
                        'name' => $inventory->warehouse->name,
                    ] : null,
                    'location' => $inventory->location ? [
                        'id' => $inventory->location->id,
                        'code' => $inventory->location->code,
                    ] : null,
                ];
            });
         }),
        ];
    }
}
