<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected static ?array $categories = null;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $names = ["Logitech G432 Wired 7.1 Microphone Gaming Headset Black (981-000770)", "Barracuda Gamer PC - i5-12400F /16GB RAM / 1TB SSD / RTX 5060 8GB (CHS BAR-0211_GAMER4_3) white", "SAMSUNG ViewFinity S6 S60UD 32 QHD IPS monitor (LS32D600UAUXEN)" , "Gembird KB-MCH-05 Slim Wired Multimedia Keyboard Black US", "Lenovo V14 G5 IRL (83HD006XHV) black"];
        $name = fake()->randomElement($names);
        
        if(is_null(self::$categories))
        {
            self::$categories = Category::pluck("id")->toArray();
        }

        return [
            'sku'=>
            //AI code start
             strtoupper(fake()->bothify('???-???-#####')),
            //AI code end
            'ean'=> fake()->unique()->numerify('#############'),
            'name'=> $name,
            'description'=> match ($name)
            {
                'Logitech G432 Wired 7.1 Microphone Gaming Headset Black (981-000770)'=>'Wired gaming headset with 7.1 surround sound, integrated microphone and comfortable over-ear design. Suitable for gaming, communication and multimedia use.',
                'Barracuda Gamer PC - i5-12400F /16GB RAM / 1TB SSD / RTX 5060 8GB (CHS BAR-0211_GAMER4_3) white'=>'Gaming desktop computer equipped with an Intel Core i5 processor, 16 GB RAM, 1 TB SSD storage and a dedicated NVIDIA graphics card. Designed for gaming and demanding multimedia applications.',
                'SAMSUNG ViewFinity S6 S60UD 32 QHD IPS monitor (LS32D600UAUXEN)'=>'32-inch QHD IPS monitor designed for professional and everyday use. Provides a high-resolution display with detailed image quality and a large working area.',
                'Gembird KB-MCH-05 Slim Wired Multimedia Keyboard Black US'=>'Slim wired multimedia keyboard with a compact design and US keyboard layout. Suitable for everyday office, home and multimedia use.',
                'Lenovo V14 G5 IRL (83HD006XHV) black'=>'Compact business laptop designed for everyday office and professional tasks. Suitable for document editing, web browsing, communication and general productivity.'
            },
            'category_id'=>fake()->randomElement(self::$categories),
            'unit_price'=>fake()->randomFloat(2, 1, 50),
            'unit'=>'pcs',
            'min_stock'=>fake()->randomNumber(5, true),
            'is_active'=>fake()->boolean(),
        ];
    }
}
