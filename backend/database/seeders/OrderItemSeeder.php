<?php

namespace Database\Seeders;

use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $orders = Order::all();

        foreach ($orders as $order) {

            $products = Product::inRandomOrder()
                ->take(rand(1, 5))
                ->get();

            foreach ($products as $product) {

                $inventory = Inventory::where('product_id', $product->id)
                    ->first();

                if ($inventory && $inventory->quantity > 0) {

                    $quantity = rand(1, $inventory->quantity);

                    OrderItem::factory()->create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'unit_price' => $product->unit_price,
                    ]);
                }
            }
        }
    }
}
