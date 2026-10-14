<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockAlertResource extends JsonResource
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
            'message'=>$this->message,
            'is_resolved'=>$this->is_resolved==0?false:true,
            'created_at'=>$this->created_at,
            'updated_at'=>$this->updated_at,
            'product'=>new ProductResource($this->whenLoaded('product')),
            'warehouse'=>new WarehouseResource($this->whenLoaded('warehouse'))
        ];
    }
}
