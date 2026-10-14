<?php

namespace Database\Seeders;

use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = ['pending', 'confirmed', 'picking', 'done', 'cancelled'];
        $reservedStatuses = ['pending', 'confirmed', 'picking'];

        $inventories = Inventory::query()
            ->with('product')
            ->orderBy('id')
            ->get();

        if ($inventories->isEmpty()) {
            return;
        }

        Order::factory(125)
            ->create()
            ->each(function (Order $order, int $index) use ($statuses, $reservedStatuses, $inventories) {
                $status = $statuses[$index % count($statuses)];

                $itemCount = ($index % 3) + 1;

                for ($i = 0; $i < $itemCount; $i++) {
                    $inventory = $inventories[($index + $i) % $inventories->count()];

                    $availableQuantity = $inventory->quantity - $inventory->reserved_quantity;

                    $quantity = min(2, $availableQuantity);

                    if ($quantity < 1) {
                        continue;
                    }

                    OrderItem::factory()->create([
                        'order_id' => $order->id,
                        'product_id' => $inventory->product_id,
                        'inventory_id' => $inventory->id,
                        'quantity' => $quantity,
                        'unit_price' => $inventory->product->unit_price,
                    ]);

                    if (in_array($status, $reservedStatuses, true)) {
                        $inventory->increment('reserved_quantity', $quantity);
                    } elseif ($status === 'done') {
                        $inventory->decrement('quantity', $quantity);
                    }
                }

                $order->load('orderItems');

                if ($order->orderItems->isEmpty()) {
                    return;
                }

                $order->update(['status' => $status]);
            });
    }
}
