<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StockAlert>
 */
class StockAlertFactory extends Factory
{
    protected static ?array $products = null;
    protected static ?array $warehouses = null;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $names = ['There are not enough machines.', 'There are not enough monitors.', 'There are not enough monitors.', 'There are not enough laptops.', 'There are not enough headsets.'];
        $name = fake()->randomElement($names);
        $messages = ['Machine stock is below the minimum level.', 'Monitor stock is running low.', 'Keyboard stock is below the required level.', 'Laptop stock needs to be replenished.', 'Headset stock is too low.'];
        $message = fake()->randomElement($messages);
        if (is_null(self::$products)) {
            self::$products = Product::pluck("id")->toArray();
        }

        if (is_null(self::$warehouses)) {
            self::$warehouses = Warehouse::pluck("id")->toArray();
        }

        return [
            'name' => $name,
            'product_id' => fake()->randomElement(self::$products),
            'warehouse_id' => fake()->randomElement(self::$warehouses),
            'message' => $message,
            'is_resolved' => fake()->boolean(),
        ];
    }
}
