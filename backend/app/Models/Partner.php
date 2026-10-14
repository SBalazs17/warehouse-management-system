<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Partner extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'contact_person',
        'type',
        'email',
        'phone',
        'country',
        'postcode',
        'city',
        'street',
        'house_number',
        'tax_number',
        'is_active',
        'notes',
    ];

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isForeign(): bool
    {
        if (empty($this->country)) {
            return false;
        }

        $domesticCountries = ['hungary', 'magyarország', 'magyarorszag'];

        return ! in_array(strtolower($this->country), $domesticCountries);
    }

    public function isSupplier(): bool
    {
        return $this->type === 'supplier';
    }

    public function isCustomer(): bool
    {
        return $this->type === 'customer';
    }

    public function hasValidStatus(): bool
    {
        if ($this->is_active === false && (is_null($this->notes) || trim($this->notes) === '')) {
            return false;
        }

        return true;
    }
}
