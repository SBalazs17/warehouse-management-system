<?php

namespace Database\Seeders;

use App\Models\Partner;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class StockMovementSeeder extends Seeder
{
    private array $movements = [
        [
            'reference_number' => 'INB-2026-001',
            'type' => 'inbound',
            'partner' => 'Wiegand Kft.',
            'source_warehouse' => null,
            'target_warehouse' => 'Central Warehouse',
            'notes' => 'Initial bulk stock delivery from primary supplier.',
            'created_at' => '2026-01-15 09:05:00',
            'updated_at' => '2026-03-22 15:18:00',
        ],
        [
            'reference_number' => 'OUT-2026-001',
            'type' => 'outbound',
            'partner' => 'TechSolutions GmbH',
            'source_warehouse' => 'North Depot',
            'target_warehouse' => null,
            'notes' => 'Export order shipment via DHL.',
            'created_at' => '2026-02-20 14:45:00',
            'updated_at' => '2026-04-05 15:40:00',
        ],
        [
            'reference_number' => 'TRF-2026-001',
            'type' => 'transfer',
            'partner' => null,
            'source_warehouse' => 'Central Warehouse',
            'target_warehouse' => 'North Depot',
            'notes' => 'Stock rebalancing between locations due to high demand.',
            'created_at' => '2026-03-10 11:20:00',
            'updated_at' => '2026-06-25 12:05:00',
        ],
        [
            'reference_number' => 'RET-2026-001',
            'type' => 'return',
            'partner' => 'Kovács & Társa Bt.',
            'source_warehouse' => null,
            'target_warehouse' => 'Central Warehouse',
            'notes' => 'Wrong item size returned by customer. Restocking under evaluation.',
            'created_at' => '2026-05-12 10:10:00',
            'updated_at' => '2026-07-05 10:00:00',
        ],
        [
            'reference_number' => 'INB-2026-002',
            'type' => 'inbound',
            'partner' => 'Kubík s.r.o.',
            'source_warehouse' => null,
            'target_warehouse' => 'North Depot',
            'notes' => 'Component restock from Slovak supplier.',
            'created_at' => '2026-01-28 08:30:00',
            'updated_at' => '2026-01-28 08:30:00',
        ],
        [
            'reference_number' => 'OUT-2026-002',
            'type' => 'outbound',
            'partner' => 'Ofner GmbH',
            'source_warehouse' => 'Central Warehouse',
            'target_warehouse' => null,
            'notes' => 'Customer order shipped.',
            'created_at' => '2026-02-05 13:15:00',
            'updated_at' => '2026-02-05 16:00:00',
        ],
        [
            'reference_number' => 'TRF-2026-002',
            'type' => 'transfer',
            'partner' => null,
            'source_warehouse' => 'North Depot',
            'target_warehouse' => 'Central Warehouse',
            'notes' => 'Internal warehouse transfer completed.',
            'created_at' => '2026-03-18 09:40:00',
            'updated_at' => '2026-03-18 12:10:00',
        ],
        [
            'reference_number' => 'INB-2026-003',
            'type' => 'inbound',
            'partner' => 'Gerhard Plank e.U.',
            'source_warehouse' => null,
            'target_warehouse' => 'Central Warehouse',
            'notes' => 'Packaging materials received.',
            'created_at' => '2026-04-02 10:00:00',
            'updated_at' => '2026-04-02 10:00:00',
        ],
        [
            'reference_number' => 'OUT-2026-003',
            'type' => 'outbound',
            'partner' => 'Steiner GmbH',
            'source_warehouse' => 'Central Warehouse',
            'target_warehouse' => null,
            'notes' => 'Products dispatched via courier.',
            'created_at' => '2026-04-18 11:25:00',
            'updated_at' => '2026-04-19 09:00:00',
        ],
        [
            'reference_number' => 'RET-2026-002',
            'type' => 'return',
            'partner' => 'Sommer KG',
            'source_warehouse' => null,
            'target_warehouse' => 'North Depot',
            'notes' => 'Returned items awaiting inspection.',
            'created_at' => '2026-05-30 14:50:00',
            'updated_at' => '2026-06-01 09:20:00',
        ],
        [
            'reference_number' => 'TRF-2026-003',
            'type' => 'transfer',
            'partner' => null,
            'source_warehouse' => 'Central Warehouse',
            'target_warehouse' => 'North Depot',
            'notes' => 'Inventory rebalanced between locations.',
            'created_at' => '2026-06-14 08:15:00',
            'updated_at' => '2026-06-14 10:30:00',
        ],
        [
            'reference_number' => 'INB-2026-004',
            'type' => 'inbound',
            'partner' => 'Enache S.C.S.',
            'source_warehouse' => null,
            'target_warehouse' => 'North Depot',
            'notes' => 'Cooling components delivered.',
            'created_at' => '2026-07-09 09:00:00',
            'updated_at' => '2026-07-09 09:00:00',
        ],
        [
            'reference_number' => 'OUT-2026-004',
            'type' => 'outbound',
            'partner' => 'Nussbaumer AG',
            'source_warehouse' => 'North Depot',
            'target_warehouse' => null,
            'notes' => 'Goods picked for customer order.',
            'created_at' => '2026-07-22 15:35:00',
            'updated_at' => '2026-07-23 08:10:00',
        ],
        [
            'reference_number' => 'RET-2026-003',
            'type' => 'return',
            'partner' => 'Biró Nyrt.',
            'source_warehouse' => null,
            'target_warehouse' => 'Central Warehouse',
            'notes' => 'Returned products added back to inventory.',
            'created_at' => '2026-09-04 12:40:00',
            'updated_at' => '2026-09-05 09:15:00',
        ],
        [
            'reference_number' => 'INB-2026-005',
            'type' => 'inbound',
            'partner' => 'Bachmann GmbH',
            'source_warehouse' => null,
            'target_warehouse' => 'Central Warehouse',
            'notes' => 'Purchase order successfully received.',
            'created_at' => '2026-09-19 10:20:00',
            'updated_at' => '2026-09-19 10:20:00',
        ],
    ];
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $user = User::first();

        if (! $user) {
            $this->command?->warn('No user found, skipping StockMovementSeeder.');
            return;
        }

        foreach ($this->movements as $data) {
            $partnerId = $data['partner']
                ? Partner::where('name', $data['partner'])->first()?->id
                : null;

            if ($data['partner'] && ! $partnerId) {
                $this->command?->warn("Partner \"{$data['partner']}\" not found, skipping movement {$data['reference_number']}.");
                continue;
            }

            $sourceWarehouseId = $data['source_warehouse']
                ? Warehouse::where('name', $data['source_warehouse'])->first()?->id
                : null;

            $targetWarehouseId = $data['target_warehouse']
                ? Warehouse::where('name', $data['target_warehouse'])->first()?->id
                : null;

            StockMovement::create([
                'partner_id' => $partnerId,
                'user_id' => $user->id,
                'source_warehouse_id' => $sourceWarehouseId,
                'target_warehouse_id' => $targetWarehouseId,
                'reference_number' => $data['reference_number'],
                'type' => $data['type'],
                'notes' => $data['notes'],
                'created_at' => $data['created_at'],
                'updated_at' => $data['updated_at'],
            ]);
        }
        StockMovement::factory(2)->create();
    }
}
