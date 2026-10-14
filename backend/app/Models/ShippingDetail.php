<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShippingDetail extends Model
{
    /** @use HasFactory<\Database\Factories\ShippingDetailFactory> */
    use HasFactory;

    protected $fillable = [
        'order_id',
        'delivery_method',
        'pickup_point_code',
        'name',
        'phone',
        'email',
        'country',
        'city',
        'postcode',
        'street',
        'house_number',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
