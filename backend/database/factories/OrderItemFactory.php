<?php

namespace Database\Factories;

use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $inventory = Inventory::query()
            ->whereColumn('quantity', '>', 'reserved_quantity')
            ->inRandomOrder()
            ->first();

        $inventory = $inventory ?? Inventory::inRandomOrder()->first();
        $availableQuantity = max(1, $inventory->quantity - $inventory->reserved_quantity);
        $quantity = min(rand(1, 5), $availableQuantity);


        return [
            'order_id' => Order::factory(),
            'product_id' => $inventory->product->id,
            'inventory_id' => $inventory->id,
            'quantity' => $quantity,
            'unit_price' => $inventory->product->unit_price,
        ];
    }
}
