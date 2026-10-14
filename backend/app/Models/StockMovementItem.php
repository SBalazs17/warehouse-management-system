<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockMovementItem extends Model
{
    /** @use HasFactory<\Database\Factories\StockMovementItemFactory> */
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'stock_movement_id',
        'product_id',
        'quantity',
        'unit_price',
    ];

    public function stockMovement(): BelongsTo
    {
        return $this->belongsTo(StockMovement::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
