<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'id',
        'name',
        'description',
        'parent_category_id',
        'created_by',
    ];
    public function creates(): BelongsTo
    {
       return $this->belongsTo(User::class, 'created_by', 'id');
    }
    public function products(): HasMany
    {
       return $this->hasMany(Product::class, 'category_id', 'id');
    }
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_category_id');
    }
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_category_id');
    }
}
