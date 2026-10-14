<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ShippingDetail>
 */
class ShippingDetailFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $pickupMethods = ['GLS_BOX', 'FOXPOST_BOX', 'PACKETA_ZBOX', 'PACKETA_PICKUP_POINT'];
        $deliveryMethod = fake()->randomElement([...$pickupMethods, 'HOME_DELIVERY']);
        $isPickupPoint = in_array($deliveryMethod, $pickupMethods);

        $cities = [
            'Budapest' => '1011',
            'Debrecen' => '4025',
            'Szeged' => '6720',
            'Pécs' => '7621',
            'Győr' => '9021',
        ];
        $streets = ['Kossuth utca', 'Petőfi utca', 'Rákóczi út', 'Dózsa György út', 'Bartók Béla út'];

        $city = fake()->randomElement(array_keys($cities));
        $postcode = $cities[$city];

        $createdAt = fake()->dateTimeBetween('-2 months', 'now')->format('Y-m-d 12:00:00');

        return [
            'order_id' => Order::factory(),
            'delivery_method' => $deliveryMethod,
            'pickup_point_code' => $isPickupPoint
                ? strtoupper(fake()->bothify('??####'))
                : null,
            'name' => fake('hu_HU')->name(),
            'phone' => fake()->numerify('+36-##-###-####'),
            'email' => fake()->unique()->safeEmail(),
            'country' => $isPickupPoint ? null : 'Hungary',
            'postcode' => $isPickupPoint ? null : $postcode,
            'city' => $isPickupPoint ? null : $city,
            'street' => $isPickupPoint ? null : fake()->randomElement($streets),
            'house_number' => $isPickupPoint ? null : (string) fake()->numberBetween(1, 150),
            'created_at' => $createdAt,
            'updated_at' => fake()->dateTimeBetween($createdAt, 'now')->format('Y-m-d 12:00:00'),
        ];
    }
}
