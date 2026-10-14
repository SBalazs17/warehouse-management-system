<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PartnerResource extends JsonResource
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
            'name' => $this->name,
            'contact_person' => $this->contact_person,
            'type' => $this->type,
            'email' => $this->email,
            'phone' => $this->phone,
            'country' => $this->country,
            'postcode' => $this->postcode,
            'city' => $this->city,
            'street' => $this->street,
            'house_number' => $this->house_number,
            'tax_number' => $this->tax_number,
            'is_active' => (bool) $this->is_active,
            'notes' => $this->notes,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'stock_movements' => StockMovementResource::collection($this->whenLoaded('stockMovements')),
            'orders' => OrderResource::collection($this->whenLoaded('orders')),
        ];
    }
}
