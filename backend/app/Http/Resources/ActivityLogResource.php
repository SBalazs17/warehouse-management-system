<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityLogResource extends JsonResource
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
            'action'=>$this->action,
            'model_type'=>$this->model_type,
            'model_id'=>$this->model_id,
            'old_values'=>$this->old_values,
            'new_values'=>$this->new_values,
            'warehouse_id'=>$this->warehouse_id,
            'description'=>$this->description,
            'created_at'=>$this->created_at,
            'user'=>new UserResource($this->whenLoaded('user')),
        ];
    }
}
