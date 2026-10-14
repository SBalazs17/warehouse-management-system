<?php

namespace Database\Factories;

use App\Models\Partner;
use App\Models\User;
use App\Models\Warehouse;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StockMovement>
 */
class StockMovementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(['inbound', 'outbound', 'transfer', 'return']);

        $userId = User::inRandomOrder()->first()?->id
            ?? User::factory()->create()->id;

        $partnerId = null;
        $sourceWarehouseId = null;
        $targetWarehouseId = null;

        $notes = [
            'inbound' => [
                'Supplier delivery received.',
                'New stock received from supplier.',
                'Purchase order successfully received.',
            ],
            'outbound' => [
                'Customer order shipped.',
                'Products dispatched via courier.',
                'Goods picked for customer order.',
            ],
            'transfer' => [
                'Stock transferred between warehouses.',
                'Inventory rebalanced between locations.',
                'Internal warehouse transfer completed.',
            ],
            'return' => [
                'Customer return received.',
                'Returned items awaiting inspection.',
                'Returned products added back to inventory.',
            ],
        ];

        if ($type === 'inbound') {
            $partnerId = Partner::where('type', 'supplier')->inRandomOrder()->first()?->id
                ?? Partner::factory()->create(['type' => 'supplier'])->id;

            $targetWarehouseId = Warehouse::inRandomOrder()->first()?->id
                ?? Warehouse::factory()->create()->id;
        } elseif ($type === 'outbound') {
            $partnerId = Partner::where('type', 'customer')->inRandomOrder()->first()?->id
                ?? Partner::factory()->create(['type' => 'customer'])->id;

            $sourceWarehouseId = Warehouse::inRandomOrder()->first()?->id
                ?? Warehouse::factory()->create()->id;
        } elseif ($type === 'return') {
            $partnerId = Partner::where('type', 'customer')->inRandomOrder()->first()?->id
                ?? Partner::factory()->create(['type' => 'customer'])->id;

            $targetWarehouseId = Warehouse::inRandomOrder()->first()?->id
                ?? Warehouse::factory()->create()->id;
        } elseif ($type === 'transfer') {
            $warehouses = Warehouse::inRandomOrder()->take(2)->get();

            if ($warehouses->count() === 2) {
                $sourceWarehouseId = $warehouses[0]->id;
                $targetWarehouseId = $warehouses[1]->id;
            } else {
                $source = Warehouse::factory()->create();
                $target = Warehouse::factory()->create();
                $sourceWarehouseId = $source->id;
                $targetWarehouseId = $target->id;
            }
        }

        $prefix = match ($type) {
            'inbound' => 'INB',
            'outbound' => 'OUT',
            'transfer' => 'TRF',
            'return' => 'RET',
        };

        $referenceNumber = $prefix . '-' . fake()->unique()->numberBetween(1000, 9999);

        $createdAt = fake()->dateTimeBetween('-1 year', '-2 months')->format('Y-m-d 12:00:00');
        $updatedAt = fake()->dateTimeBetween($createdAt, 'now')->format('Y-m-d 12:00:00');

        return [
            'partner_id' => $partnerId,
            'user_id' => $userId,
            'source_warehouse_id' => $sourceWarehouseId,
            'target_warehouse_id' => $targetWarehouseId,
            'reference_number' => $referenceNumber,
            'type' => $type,
            'notes' => fake()->boolean(70) ? fake()->randomElement($notes[$type]) : null,
            'created_at' => $createdAt,
            'updated_at' => $updatedAt,
        ];
    }
}
