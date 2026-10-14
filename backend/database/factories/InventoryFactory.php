<?php

namespace Database\Factories;

use App\Models\Location;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inventory>
 */
class InventoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
       $location = Location::inRandomOrder()->first();
        return [
            'product_id'=> Product::inRandomOrder()->value('id'),
            'warehouse_id'=>$location->warehouse_id,
            'location_id'=>$location->id,
            'quantity'=>fake()->randomNumber(3, true),
            'reserved_quantity'=> fn(array $attributes) => (fake()->numberBetween(1, $attributes['quantity'])),
        ];
    }
}
