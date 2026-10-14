<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            ['warehouse_id' => 1, 'zone' => 'A', 'code' => 'A-1-1', 'is_occupied' => true],
            ['warehouse_id' => 1, 'zone' => 'A', 'code' => 'A-1-2', 'is_occupied' => true],
            ['warehouse_id' => 1, 'zone' => 'A', 'code' => 'A-1-3', 'is_occupied' => false],
            ['warehouse_id' => 1, 'zone' => 'A', 'code' => 'A-1-4', 'is_occupied' => true],
            ['warehouse_id' => 1, 'zone' => 'A', 'code' => 'A-2-1', 'is_occupied' => false],
            ['warehouse_id' => 1, 'zone' => 'A', 'code' => 'A-2-2', 'is_occupied' => true],
            ['warehouse_id' => 1, 'zone' => 'A', 'code' => 'A-2-3', 'is_occupied' => false],
            ['warehouse_id' => 1, 'zone' => 'A', 'code' => 'A-2-4', 'is_occupied' => false],
            ['warehouse_id' => 1, 'zone' => 'B', 'code' => 'B-1-1', 'is_occupied' => true],
            ['warehouse_id' => 1, 'zone' => 'B', 'code' => 'B-1-2', 'is_occupied' => true],
            ['warehouse_id' => 1, 'zone' => 'B', 'code' => 'B-1-3', 'is_occupied' => true],
            ['warehouse_id' => 1, 'zone' => 'B', 'code' => 'B-1-4', 'is_occupied' => true],
            ['warehouse_id' => 1, 'zone' => 'B', 'code' => 'B-2-1', 'is_occupied' => true],
            ['warehouse_id' => 1, 'zone' => 'B', 'code' => 'B-2-2', 'is_occupied' => false],
            ['warehouse_id' => 1, 'zone' => 'B', 'code' => 'B-2-3', 'is_occupied' => true],
            ['warehouse_id' => 1, 'zone' => 'B', 'code' => 'B-2-4', 'is_occupied' => true],
            ['warehouse_id' => 1, 'zone' => 'C', 'code' => 'C-1-1', 'is_occupied' => false],
            ['warehouse_id' => 1, 'zone' => 'C', 'code' => 'C-1-2', 'is_occupied' => false],
            ['warehouse_id' => 1, 'zone' => 'C', 'code' => 'C-1-3', 'is_occupied' => false],
            ['warehouse_id' => 1, 'zone' => 'C', 'code' => 'C-1-4', 'is_occupied' => true],
            ['warehouse_id' => 1, 'zone' => 'C', 'code' => 'C-2-1', 'is_occupied' => false],
            ['warehouse_id' => 1, 'zone' => 'C', 'code' => 'C-2-2', 'is_occupied' => false],
            ['warehouse_id' => 1, 'zone' => 'C', 'code' => 'C-2-3', 'is_occupied' => false],
            ['warehouse_id' => 1, 'zone' => 'C', 'code' => 'C-2-4', 'is_occupied' => false],
            ['warehouse_id' => 2, 'zone' => 'D', 'code' => 'D-1-1', 'is_occupied' => true],
            ['warehouse_id' => 2, 'zone' => 'D', 'code' => 'D-1-2', 'is_occupied' => false],
            ['warehouse_id' => 2, 'zone' => 'D', 'code' => 'D-1-3', 'is_occupied' => true],
            ['warehouse_id' => 2, 'zone' => 'D', 'code' => 'D-2-1', 'is_occupied' => false],
            ['warehouse_id' => 2, 'zone' => 'D', 'code' => 'D-2-2', 'is_occupied' => false],
            ['warehouse_id' => 2, 'zone' => 'D', 'code' => 'D-2-3', 'is_occupied' => false],
            ['warehouse_id' => 2, 'zone' => 'E', 'code' => 'E-1-1', 'is_occupied' => true],
            ['warehouse_id' => 2, 'zone' => 'E', 'code' => 'E-1-2', 'is_occupied' => false],
            ['warehouse_id' => 2, 'zone' => 'E', 'code' => 'E-1-3', 'is_occupied' => false],
            ['warehouse_id' => 2, 'zone' => 'E', 'code' => 'E-2-1', 'is_occupied' => false],
        ];

        foreach ($locations as $location) {
            Location::create($location);
        }
    }
}
