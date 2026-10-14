<?php

namespace Database\Seeders;

use App\Models\StockAlert;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StockAlertSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StockAlert::factory()->create([
            'name'=>'There is too little cpu.',
            'product_id'=>1,
            'is_resolved'=>1,
            'message'=>'There is not enough CPU power.',
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        StockAlert::factory()->create([
            'name'=>'Ran out of RAM.',
            'product_id'=>2,
            'is_resolved'=>0,
            'message'=>'There is not enough RAM power.',
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        StockAlert::factory()->create([
            'name'=>'The phones are selling fast.',
            'product_id'=>3,
            'is_resolved'=>0,
            'message'=>'There are not enough phones power.',
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        StockAlert::factory()->create([
            'name'=>'There are not enough machines.',
            'product_id'=>4,
            'is_resolved'=>1,
            'message'=>'There are not enough machines power.',
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        StockAlert::factory()->count(6)->create([
            'created_at' => fake()->dateTimeBetween('-2 years', '-2 months')->format('Y-m-d 12:00:00'),
            'updated_at' => fake()->dateTimeBetween('-2 months', 'now')->format('Y-m-d 12:00:00'),
        ]);
    }
}
