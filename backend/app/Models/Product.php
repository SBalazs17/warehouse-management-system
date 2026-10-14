<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
        'id',
        'sku',
        'ean',
        'name',
        'description',
        'category_id',
        'unit_price',
        'unit',
        'min_stock',
        'is_active',
    ];
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class, 'product_id', 'id');
    }
    public function stock_alerts(): HasMany
    {
        return $this->hasMany(StockAlert::class, 'product_id', 'id');
    }
    public function stockMovementItems(): HasMany
    {
        return $this->hasMany(StockMovementItem::class);
    }
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
