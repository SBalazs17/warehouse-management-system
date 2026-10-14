<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            PartnerSeeder::class,
            WarehouseSeeder::class,
            ProductSeeder::class,
            LocationSeeder::class,
            StockMovementSeeder::class,
            StockMovementItemSeeder::class,
            StockAlertSeeder::class,
            InventorySeeder::class,
            OrderSeeder::class,
            OrderItemSeeder::class,
            ShippingDetailSeeder::class,
        ]);
    }
}
