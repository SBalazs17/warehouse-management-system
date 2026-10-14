<?php

namespace Database\Seeders;

use App\Models\Inventory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $inventories = [
            [
                'product_id' => 1,
                'warehouse_id' => 1,
                'location_id' => 1,
                'quantity' => 15,
                'reserved_quantity' => 2,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
            [
                'product_id' => 2,
                'warehouse_id' => 1,
                'location_id' => 2,
                'quantity' => 8,
                'reserved_quantity' => 0,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
            [
                'product_id' => 3,
                'warehouse_id' => 1,
                'location_id' => 4,
                'quantity' => 20,
                'reserved_quantity' => 5,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
            [
                'product_id' => 4,
                'warehouse_id' => 1,
                'location_id' => 6,
                'quantity' => 45,
                'reserved_quantity' => 12,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
            [
                'product_id' => 5,
                'warehouse_id' => 1,
                'location_id' => 9,
                'quantity' => 10,
                'reserved_quantity' => 1,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
            [
                'product_id' => 6,
                'warehouse_id' => 1,
                'location_id' => 10,
                'quantity' => 30,
                'reserved_quantity' => 0,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
            [
                'product_id' => 7,
                'warehouse_id' => 1,
                'location_id' => 11,
                'quantity' => 12,
                'reserved_quantity' => 3,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
            [
                'product_id' => 8,
                'warehouse_id' => 1,
                'location_id' => 12,
                'quantity' => 25,
                'reserved_quantity' => 4,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
            [
                'product_id' => 9,
                'warehouse_id' => 1,
                'location_id' => 12,
                'quantity' => 25,
                'reserved_quantity' => 4,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
            [
                'product_id' => 10,
                'warehouse_id' => 1,
                'location_id' => 13,
                'quantity' => 14,
                'reserved_quantity' => 2,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
              [
                'product_id' => 11,
                'warehouse_id' => 1,
                'location_id' => 13,
                'quantity' => 14,
                'reserved_quantity' => 2,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
            [
                'product_id' => 12,
                'warehouse_id' => 1,
                'location_id' => 13,
                'quantity' => 14,
                'reserved_quantity' => 2,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
            [
                'product_id' => 13,
                'warehouse_id' => 1,
                'location_id' => 15,
                'quantity' => 7,
                'reserved_quantity' => 1,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
            [
                'product_id' => 14,
                'warehouse_id' => 1,
                'location_id' => 16,
                'quantity' => 50,
                'reserved_quantity' => 8,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
            [
                'product_id' => 15,
                'warehouse_id' => 1,
                'location_id' => 20,
                'quantity' => 18,
                'reserved_quantity' => 3,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
            [
                'product_id' => 16,
                'warehouse_id' => 1,
                'location_id' => 20,
                'quantity' => 18,
                'reserved_quantity' => 3,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
            [
                'product_id' => 17,
                'warehouse_id' => 2,
                'location_id' => 25,
                'quantity' => 40,
                'reserved_quantity' => 10,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
            [
                'product_id' => 18,
                'warehouse_id' => 2,
                'location_id' => 25,
                'quantity' => 40,
                'reserved_quantity' => 10,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
            [
                'product_id' => 19,
                'warehouse_id' => 2,
                'location_id' => 27,
                'quantity' => 22,
                'reserved_quantity' => 5,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
             [
                'product_id' => 20,
                'warehouse_id' => 2,
                'location_id' => 31,
                'quantity' => 15,
                'reserved_quantity' => 0,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
            [
                'product_id' => 21,
                'warehouse_id' => 2,
                'location_id' => 31,
                'quantity' => 15,
                'reserved_quantity' => 0,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
            [
                'product_id' => 22,
                'warehouse_id' => 2,
                'location_id' => 31,
                'quantity' => 15,
                'reserved_quantity' => 0,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
             [
                'product_id' => 23,
                'warehouse_id' => 2,
                'location_id' => 31,
                'quantity' => 15,
                'reserved_quantity' => 0,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
             [
                'product_id' => 24,
                'warehouse_id' => 1,
                'location_id' => 20,
                'quantity' => 18,
                'reserved_quantity' => 3,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
            ],
        ];
         
        foreach ($inventories as $inventory) {
            Inventory::create($inventory);
        }
        Inventory::factory()->count(2)->create([
            'created_at' => fake()->dateTimeBetween('-2 years', '-2 months')->format('Y-m-d 12:00:00'),
            'updated_at' => fake()->dateTimeBetween('-2 months', 'now')->format('Y-m-d 12:00:00'),
        ]);
    }
}
