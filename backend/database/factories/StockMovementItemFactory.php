<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StockMovementItem>
 */
class StockMovementItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $stockMovement = StockMovement::inRandomOrder()->first()
            ?? StockMovement::factory()->create();

        $product = Product::inRandomOrder()->first()
            ?? Product::factory()->create();

        return [
            'stock_movement_id' => $stockMovement->id,
            'product_id' => $product->id,
            'quantity' => fake()->numberBetween(1, 100),
            'unit_price' => $product->unit_price,
            'created_at' => $stockMovement->created_at,
            'updated_at' => $stockMovement->updated_at,
        ];
    }
}
