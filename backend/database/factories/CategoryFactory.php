<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    protected static ?array $users = null;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories_name= ["electronics","desktop computers", "phones", "peripheries", "headphone", "mouse"];
        $category_name = fake()->randomElement($categories_name);

        $electronicsId = Category::where('name', 'electronics')->value('id');
        $peripheriesId = Category::where('name', 'peripheries')->value('id');

        if(is_null(self::$users))
        {
            self::$users = User::pluck("id")->toArray();
        }

        return [
            'name'=>$category_name,
            'description'=>fake()->paragraph(1, true),
            'parent_category_id' =>
            match ($category_name)
            {
                'electronics', 'peripheries' => null,
                'desktop computers', 'phones' => $electronicsId,
                'headphone', 'mouse' => $peripheriesId,
            },
            'created_by'=>fake()->randomElement(self::$users),
        ];
    }
}
