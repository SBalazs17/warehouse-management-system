<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Partner>
 */
class PartnerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $countries = [
            'Hungary' => [
                'cities' => ['Budapest' => '1011', 'Debrecen' => '4025', 'Szeged' => '6720'],
                'streets' => ['Kossuth utca', 'Petőfi utca', 'Rákóczi út'],
                'domain' => 'hu',
                'company_suffix' => ['Kft.', 'Bt.', 'Nyrt.', 'Zrt.', 'Kft.'],
                'ev_suffix' => 'e.v.',
                'phone_pattern' => '+36-##-###-####',
                'locale' => 'hu_HU',
                'tax_pattern' => 'HU########',
            ],
            'Austria' => [
                'cities' => ['Vienna' => '1010', 'Graz' => '8010', 'Salzburg' => '5020'],
                'streets' => ['Hauptstraße', 'Bahnhofstraße', 'Kärntner Straße'],
                'domain' => 'at',
                'company_suffix' => ['GmbH', 'AG', 'OG', 'KG'],
                'ev_suffix' => 'e.U.',
                'phone_pattern' => '+43-#-###-####',
                'locale' => 'de_AT',
                'tax_pattern' => 'ATU########',
            ],
            'Germany' => [
                'cities' => ['Berlin' => '10115', 'Munich' => '80331', 'Hamburg' => '20095'],
                'streets' => ['Hauptstraße', 'Bahnhofstraße', 'Schillerstraße'],
                'domain' => 'de',
                'company_suffix' => ['GmbH', 'AG', 'OHG', 'KG', 'GmbH & Co. KG'],
                'ev_suffix' => 'e.U.',
                'phone_pattern' => '+49-##-######',
                'locale' => 'de_DE',
                'tax_pattern' => 'DE#########',
            ],
            'Romania' => [
                'cities' => ['Bucharest' => '010011', 'Cluj-Napoca' => '400001'],
                'streets' => ['Str. Principala', 'Bd. Unirii'],
                'domain' => 'ro',
                'company_suffix' => ['S.R.L.', 'S.A.', 'S.C.S.', 'SRL'],
                'ev_suffix' => 'PFA',
                'phone_pattern' => '+40-###-######',
                'locale' => 'ro_RO',
                'tax_pattern' => 'RO########',
            ],
            'Slovakia' => [
                'cities' => ['Bratislava' => '81101', 'Kosice' => '04001'],
                'streets' => ['Hlavna ulica', 'Namestie SNP'],
                'domain' => 'sk',
                'company_suffix' => ['s.r.o.', 'a.s.', 'v.o.s.', 'k.s.'],
                'ev_suffix' => 'SZČO',
                'phone_pattern' => '+421-###-######',
                'locale' => 'sk_SK',
                'tax_pattern' => 'SK##########',
            ],
        ];

        $supplierNotes = [
            'Technical documentation available.',
            'Standard delivery terms apply.',
            'Primary contact confirmed.',
            'Purchase orders are required before shipment.',
            'Deliveries require advance notification.',
        ];

        $customerNotes = [
            'Orders are placed by email.',
            'Primary contact confirmed.',
            'Delivery address confirmed.',
            'Customer portal access enabled.',
        ];

        $inactiveSupplierNotes = [
            'Temporarily suspended due to quality issues.',
            'Contract terminated.',
            'Supplier no longer approved.',
        ];

        $inactiveCustomerNotes = [
            'Account suspended due to overdue payments.',
            'Contract terminated.',
            'Customer account closed.',
        ];

        $createdAt = fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d 12:00:00');
        $updatedAt = fake()->dateTimeBetween($createdAt, 'now')->format('Y-m-d 12:00:00');
        $type = fake()->randomElement(['supplier', 'customer']);
        $country = fake()->randomElement(array_keys($countries));
        $data = $countries[$country];
        $faker = fake($data['locale']);
        $cityName = fake()->randomElement(array_keys($data['cities']));
        $postcode = $data['cities'][$cityName];
        $lastName = $faker->lastName();
        $contactPerson = $faker->firstName() . ' ' . $faker->lastName();
        $isIndividual = fake()->boolean(20);
        $emailName = strtolower(
            str_replace(' ', '.', $contactPerson)
        );
        $emailName = str_replace(
            [
                'á',
                'é',
                'í',
                'ó',
                'ö',
                'ő',
                'ú',
                'ü',
                'ű',
                'Á',
                'É',
                'Í',
                'Ó',
                'Ö',
                'Ő',
                'Ú',
                'Ü',
                'Ű',
                'ä',
                'Ä',
                'ö',
                'Ö',
                'ü',
                'Ü',
                'š',
                'Š',
                'č',
                'Č',
            ],
            [
                'a',
                'e',
                'i',
                'o',
                'o',
                'o',
                'u',
                'u',
                'u',
                'A',
                'E',
                'I',
                'O',
                'O',
                'O',
                'U',
                'U',
                'U',
                'a',
                'A',
                'o',
                'O',
                'u',
                'U',
                's',
                'S',
                'c',
                'C',
            ],
            $emailName
        );
        $emailName = preg_replace('/[^a-zA-Z0-9.]/', '', $emailName);

        $cleanLastName = strtolower($lastName);

        $cleanLastName = str_replace(
            [
                'á',
                'é',
                'í',
                'ó',
                'ö',
                'ő',
                'ú',
                'ü',
                'ű',
                'Á',
                'É',
                'Í',
                'Ó',
                'Ö',
                'Ő',
                'Ú',
                'Ü',
                'Ű',
                'ä',
                'Ä',
                'ö',
                'Ö',
                'ü',
                'Ü',
                'š',
                'Š',
                'č',
                'Č',
            ],
            [
                'a',
                'e',
                'i',
                'o',
                'o',
                'o',
                'u',
                'u',
                'u',
                'A',
                'E',
                'I',
                'O',
                'O',
                'O',
                'U',
                'U',
                'U',
                'a',
                'A',
                'o',
                'O',
                'u',
                'U',
                's',
                'S',
                'c',
                'C',
            ],
            $cleanLastName
        );

        $cleanLastName = preg_replace('/[^a-z0-9]/', '', $cleanLastName);
        $suffix = fake()->randomElement($data['company_suffix']);

        if ($isIndividual) {
            $name = $contactPerson . ' ' . $data['ev_suffix'];
        } else {
            $name = $lastName . ' ' . $suffix;
        }

        $isActive = fake()->boolean(90);

        if (! $isActive) {
            $notes = fake()->randomElement(
                $type === 'supplier'
                    ? $inactiveSupplierNotes
                    : $inactiveCustomerNotes
            );
        } else {
            $notes = fake()->boolean(40)
                ? fake()->randomElement($type === 'supplier' ? $supplierNotes : $customerNotes)
                : null;
        }

        return [
            'name' => $name,
            'contact_person' => $contactPerson,
            'type' => $type,

            'email' => $isIndividual
                ? $emailName . fake()->unique()->numberBetween(1, 99) . '@gmail.com'
                : 'info@' . $cleanLastName . fake()->unique()->numberBetween(1, 99) . '.' . $data['domain'],

            'phone' => fake()->numerify($data['phone_pattern']),
            'country' => $country,
            'city' => $cityName,
            'postcode' => $postcode,
            'street' => fake()->randomElement($data['streets']),
            'house_number' => (string) fake()->numberBetween(1, 150),
            'tax_number' => fake()->unique()->numerify($data['tax_pattern']),
            'is_active' => $isActive,
            'notes' => $notes,
            'created_at' => $createdAt,
            'updated_at' => $updatedAt,
        ];
    }
}
