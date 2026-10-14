<?php

namespace App\Http\Resources;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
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
            'status' => $this->status,
            'expected_date' => $this->expected_date ? (new Carbon($this->expected_date))->format('Y.m.d') : null,
            'notes' => $this->notes,
            'created_at' => $this->created_at?->format('Y.m.d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y.m.d H:i:s'),
            'items_count' => $this->whenCounted('orderItems'),
            'total_quantity' => $this->total_quantity ?? 0,
            'total' => round($this->total ?? 0, 2),
            'partner' => new PartnerResource($this->whenLoaded('partner')),
            'user' => new UserResource($this->whenLoaded('user')),
            'items' => OrderItemResource::collection($this->whenLoaded('orderItems')),
            'shipping_detail' => new ShippingDetailResource($this->whenLoaded('shippingDetail')),
        ];
    }
}
