<?php

namespace Database\Seeders;

use App\Models\StockMovement;
use App\Models\StockMovementItem;
use Illuminate\Database\Seeder;

class StockMovementItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StockMovement::all()->each(function (StockMovement $movement) {
            $itemCount = rand(1, 4);

            StockMovementItem::factory()
                ->count($itemCount)
                ->create([
                    'stock_movement_id' => $movement->id,
                    'created_at' => $movement->created_at,
                    'updated_at' => $movement->updated_at,
                ]);
        });
    }
}
