<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::factory()->create([
            'sku' => 'HTR-LOG-02147',
            'ean' => '5099206104342',
            'name' => 'Logitech G Pro X Superlight 2 Gaming Mouse',
            'description' => 'Ultra-lightweight wireless gaming mouse with sub-micron precision HERO 2 sensor and hybrid optical-mechanical switches.',
            'category_id' => 1,
            'unit_price' => 59900.00,
            'unit' => 'pcs',
            'min_stock' => 5,
            'is_active' => 0,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        Product::factory()->create([
            'sku' => 'WAS-ASU-45080',
            'ean' => '4711081543210',
            'name' => 'ASUS ROG Strix GeForce RTX 5080 16GB GDDR7',
            'description' => 'Next-generation high-end graphics card featuring advanced cooling architecture and DLSS 4.0 support for extreme gaming.',
            'category_id' => 3,
            'unit_price' => 489000.00,
            'unit' => 'pcs',
            'min_stock' => 2,
            'is_active' => 1,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        Product::factory()->create([
            'sku' => 'DER-COR-85005',
            'ean' => '0840006604111',
            'name' => 'Corsair RM850x 850W 80 Plus Gold Modular PSU',
            'description' => 'Fully modular power supply unit with magnetic levitation fan, delivering quiet and highly efficient power to desktop systems.',
            'category_id' => 3,
            'unit_price' => 54900.00,
            'unit' => 'pcs',
            'min_stock' => 8,
            'is_active' => 1,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        Product::factory()->create([
            'sku' => 'TRU-CRU-70025',
            'ean' => '0649528929456',
            'name' => 'Crucial T700 2TB PCIe Gen5 NVMe M.2 SSD',
            'description' => 'Ultra-fast NVMe solid-state drive offering sequential read speeds up to 12400 MB/s for ultimate storage performance.',
            'category_id' => 3,
            'unit_price' => 112000.00,
            'unit' => 'pcs',
            'min_stock' => 4,
            'is_active' => 1,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        Product::factory()->create([
            'sku' => 'ASD-APP-17110',
            'ean' => '0194253900124',
            'name' => 'Apple iPhone 17 Pro Max 256GB (Space Black)',
            'description' => 'Premium smartphone with titanium chassis, advanced telephoto camera system, and the latest high-performance A-series chip.',
            'category_id' => 1,
            'unit_price' => 619000.00,
            'unit' => 'pcs',
            'min_stock' => 3,
            'is_active' => 0,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        Product::factory()->create([
            'sku' => 'TRD-KIN-64412',
            'ean' => '0740617325412',
            'name' => 'Kingston FURY Beast 64GB (2x32GB) DDR5 5600MHz',
            'description' => 'High-capacity desktop memory kit optimized for Intel XMP and AMD Expo profiles to enhance multitasking workflows.',
            'category_id' => 3,
            'unit_price' => 78900.00,
            'unit' => 'pcs',
            'min_stock' => 6,
            'is_active' => 1,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        Product::factory()->create([
            'sku' => 'HTR-MSI-65014',
            'ean' => '4719072998765',
            'name' => 'MSI MAG B650 TOMAHAWK WIFI Motherboard',
            'description' => 'ATX motherboard designed for AMD AM5 processors, featuring robust power delivery, DDR5 support, and Wi-Fi 6E.',
            'category_id' => 3,
            'unit_price' => 84900.00,
            'unit' => 'pcs',
            'min_stock' => 5,
            'is_active' => 1,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        Product::factory()->create([
            'sku' => 'JOE-NOC-15578',
            'ean' => '9009012001234',
            'name' => 'Noctua NH-D15 chromax.black CPU Cooler',
            'description' => 'Elite dual-tower CPU heatsink with dual NF-A15 PWM fans, providing premium quiet cooling performance.',
            'category_id' => 3,
            'unit_price' => 45900.00,
            'unit' => 'pcs',
            'min_stock' => 10,
            'is_active' => 0,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        Product::factory()->create([
            'sku' => 'LOT-SON-10005',
            'ean' => '4548736132543',
            'name' => 'Sony WH-1000XM5 Wireless Headphones',
            'description' => 'Premium over-ear noise-canceling headphones with industry-leading sound quality and smart ambient listening functions.',
            'category_id' => 1,
            'unit_price' => 129900.00,
            'unit' => 'pcs',
            'min_stock' => 5,
            'is_active' => 1,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        Product::factory()->create([
            'sku' => 'KLT-INT-91490',
            'ean' => '5032037278945',
            'name' => 'Intel Core i9-14900K Desktop Processor',
            'description' => 'High-performance 24-core unlocked desktop processor designed for enthusiast gamers and professional creators.',
            'category_id' => 3,
            'unit_price' => 239000.00,
            'unit' => 'pcs',
            'min_stock' => 3,
            'is_active' => 0,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        Product::factory()->create([
            'sku' => 'ZRE-SAM-99015',
            'ean' => '8806094725314',
            'name' => 'Samsung 990 PRO 1TB M.2 NVMe SSD',
            'description' => 'Top-tier PCIe 4.0 internal solid-state drive delivering extreme read/write speeds for gaming consoles and PCs.',
            'category_id' => 3,
            'unit_price' => 39900.00,
            'unit' => 'pcs',
            'min_stock' => 15,
            'is_active' => 0,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        Product::factory()->create([
            'sku' => 'ZHL-RAZ-47540',
            'ean' => '8886419345218',
            'name' => 'Razer BlackWidow V4 Pro Mechanical Keyboard',
            'description' => 'Full-size mechanical gaming keyboard featuring tactile green switches, per-key RGB, and dedicated macro controls.',
            'category_id' => 1,
            'unit_price' => 94900.00,
            'unit' => 'pcs',
            'min_stock' => 4,
            'is_active' => 1,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        Product::factory()->create([
            'sku' => 'HTR-GIG-79004',
            'ean' => '4719331812345',
            'name' => 'Gigabyte Z790 AORUS ELITE AX Motherboard',
            'description' => 'Premium Intel LGA1700 ATX motherboard with advanced thermal design, digital VRM, and ultra-fast networking.',
            'category_id' => 3,
            'unit_price' => 109900.00,
            'unit' => 'pcs',
            'min_stock' => 4,
            'is_active' => 1,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        Product::factory()->create([
            'sku' => 'ERL-WDB-48456',
            'ean' => '0718037856321',
            'name' => 'WD Black 4TB Performance Desktop HDD',
            'description' => 'High-capacity 3.5-inch internal hard drive designed for creative professionals, gamers, and massive media libraries.',
            'category_id' => 3,
            'unit_price' => 67900.00,
            'unit' => 'pcs',
            'min_stock' => 6,
            'is_active' => 1,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        Product::factory()->create([
            'sku' => 'FAI-LIA-O1145',
            'ean' => '4718466012356',
            'name' => 'Lian Li O11 Dynamic EVO Mid-Tower Case',
            'description' => 'Premium modular dual-chamber PC chassis with tempered glass panels, optimized for custom liquid cooling configurations.',
            'category_id' => 3,
            'unit_price' => 74900.00,
            'unit' => 'pcs',
            'min_stock' => 3,
            'is_active' => 0,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        Product::factory()->create([
            'sku' => 'ITS-NZX-74895',
            'ean' => '5060475954321',
            'name' => 'NZXT Kraken Elite 360 RGB AIO Liquid Cooler',
            'description' => 'All-in-one liquid CPU cooler featuring a customizable LCD display on the pump head and high-static pressure RGB fans.',
            'category_id' => 3,
            'unit_price' => 134900.00,
            'unit' => 'pcs',
            'min_stock' => 3,
            'is_active' => 1,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
        ]);

        Product::factory()->create([
            'sku' => 'SRE-STE-15247',
            'ean' => '5707119043214',
            'name' => 'SteelSeries Arctis Nova Pro Wireless Headset',
            'description' => 'Multi-system gaming headset with premium hi-res audio drivers, active noise cancellation, and hot-swappable batteries.',
            'category_id' => 1,
            'unit_price' => 145900.00,
            'unit' => 'pcs',
            'min_stock' => 5,
            'is_active' => 0,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
            ]);
        Product::factory()->create([
            'sku' => 'HLG-GSK-45248',
            'ean' => '4713294228945',
            'name' => 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6400MHz',
            'description' => 'High-performance desktop memory featuring sleek aluminum heatspreaders and customizable RGB lighting strips.',
            'category_id' => 3,
            'unit_price' => 52900.00,
            'unit' => 'pcs',
            'min_stock' => 12,
            'is_active' => 1,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
            ]);
        Product::factory()->create([
            'sku' => 'TRU-ELG-58412',
            'ean' => '0840006634212',
            'name' => 'Elgato Stream Deck MK.2 Studio Controller',
            'description' => 'Interface console with 15 customizable LCD keys to control apps, tools, and platforms for live streaming.',
            'category_id' => 1,
            'unit_price' => 64900.00,
            'unit' => 'pcs',
            'min_stock' => 5,
            'is_active' => 1,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
            ]);
        Product::factory()->create([
            'sku' => 'NHL-BEQ-47512',
            'ean' => '4260052189421',
            'name' => 'Be Quiet! Straight Power 12 1000W Platinum',
            'description' => 'ATX 3.0 compatible premium modular power supply unit providing efficient, stable energy for multi-GPU setups.',
            'category_id' => 3,
            'unit_price' => 89900.00,
            'unit' => 'pcs',
            'min_stock' => 3,
            'is_active' => 0,
            'created_at' => '2024-03-15 10:30:00',
            'updated_at' => '2026-07-04 14:15:00',
            ]);
            Product::factory()->create([
                'sku' => 'FTZ-HYP-47528',
                'ean' => '0196188043214',
                'name' => 'HyperX QuadCast S USB Condenser Microphone',
                'description' => 'Standalone multi-pattern USB microphone with dynamic RGB lighting effects and anti-vibration shock mount.',
                'category_id' => 1,
                'unit_price' => 58900.00,
                'unit' => 'pcs',
                'min_stock' => 6,
                'is_active' => 1,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
                ]);
            Product::factory()->create([
                'sku' => 'TIS-SAN-15128',
                'ean' => '0619659184321',
                'name' => 'SanDisk Extreme Pro 128GB microSDXC Card',
                'description' => 'High-durability flash memory card suitable for 4K video recording in smartphones, drones, and action cameras.',
                'category_id' => 1,
                'unit_price' => 12900.00,
                'unit' => 'pcs',
                'min_stock' => 20,
                'is_active' => 1,
                'created_at' => '2024-03-15 10:30:00',
                'updated_at' => '2026-07-04 14:15:00',
                ]);
        Product::factory()->count(2)->create([
            'created_at' => fake()->dateTimeBetween('-2 years', '-2 months')->format('Y-m-d 12:00:00'),
            'updated_at' => fake()->dateTimeBetween('-2 months', 'now')->format('Y-m-d 12:00:00'),
        ]);
    }
}
