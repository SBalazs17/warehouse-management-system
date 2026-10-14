<?php

namespace Database\Seeders;

use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class WarehouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Warehouse::create([
            'name' => 'Central Warehouse',
            'address' => '1117 Budapest, Raktár utca 1.',
        ]);

        Warehouse::create([
            'name' => 'North Depot',
            'address' => '2600 Vác, Ipari park 5.',
        ]);
    }
}
