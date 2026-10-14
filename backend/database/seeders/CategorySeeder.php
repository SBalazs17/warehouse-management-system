<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::factory()->create([
            'name' => 'electronics',
            'parent_category_id' => null,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
            ]);
        Category::factory()->create([
            'name' => 'peripheries',
            'parent_category_id' => null,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
            ]);
        Category::factory()->create([
            'name' => 'desktop computers',
            'parent_category_id' => 1,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);
        Category::factory()->create([
            'name' => 'ram',
            'parent_category_id' => 3,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);
        Category::factory()->count(6)->create([
            'created_at' => fake()->dateTimeBetween('-2 years', '-2 months')->format('Y-m-d 12:00:00'),
            'updated_at' => fake()->dateTimeBetween('-2 months', 'now')->format('Y-m-d 12:00:00'),
        ]);
    }
}
