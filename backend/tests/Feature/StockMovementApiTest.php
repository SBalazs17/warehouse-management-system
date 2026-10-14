<?php

namespace Tests\Feature;

use App\Models\Partner;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StockMovementApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($this->user, 'sanctum');

        DB::table('warehouses')->insert([
            [
                'id' => 1,
                'name' => 'Forrás Raktár',
                'address' => 'Budapest, Raktár u. 1.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Cél Raktár',
                'address' => 'Debrecen, Logisztika u. 5.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function test_can_list_stock_movements(): void
    {
        StockMovement::factory()->count(3)->create([
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
        ]);

        $response = $this->getJson('/api/stock-movements');

        $response->assertStatus(200);
        $response->assertJsonCount(3, 'data');
    }

    public function test_cannot_create_stock_movement_directly_via_api(): void
    {
        $partner = Partner::factory()->create();

        $response = $this->postJson('/api/stock-movements', [
            'partner_id' => $partner->id,
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
            'reference_number' => 'IN-2026-001',
            'type' => 'inbound',
            'notes' => 'Inbound shipment test',
            'movement_date' => now()->format('Y-m-d H:i:s'),
        ]);

        $response->assertStatus(405);
        $this->assertDatabaseMissing('stock_movements', [
            'reference_number' => 'IN-2026-001',
        ]);
    }

    public function test_can_show_stock_movement(): void
    {
        $stockMovement = StockMovement::factory()->create([
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
        ]);

        $response = $this->getJson(
            "/api/stock-movements/{$stockMovement->id}"
        );

        $response->assertStatus(200);

        $response->assertJsonFragment([
            'id' => $stockMovement->id,
            'reference_number' => $stockMovement->reference_number,
            'type' => $stockMovement->type,
        ]);
    }

    public function test_can_update_stock_movement_with_activity_log(): void
    {
        $stockMovement = StockMovement::factory()->create([
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
        ]);

        $updatedData = [
            'type' => $stockMovement->type,
            'partner_id' => $stockMovement->partner_id,
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
            'reference_number' => $stockMovement->reference_number . '-REV',
            'movement_date' => $stockMovement->movement_date,
            'notes' => 'Modified movement notes',
        ];

        $response = $this->putJson(
            "/api/stock-movements/{$stockMovement->id}",
            $updatedData
        );

        $response->assertStatus(200);

        $this->assertDatabaseHas('stock_movements', [
            'id' => $stockMovement->id,
            'reference_number' => $stockMovement->reference_number . '-REV',
            'notes' => 'Modified movement notes',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'model_type' => 'StockMovement',
            'model_id' => $stockMovement->id,
            'action' => 'updated',
        ]);
    }

    public function test_can_soft_delete_stock_movement(): void
    {
        $stockMovement = StockMovement::factory()->create([
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
        ]);

        $response = $this->deleteJson(
            "/api/stock-movements/{$stockMovement->id}"
        );

        $response->assertStatus(204);

        $this->assertDatabaseHas('stock_movements', [
            'id' => $stockMovement->id,
        ]);

        $this->assertSoftDeleted($stockMovement);

        $this->assertDatabaseHas('activity_logs', [
            'model_type' => 'StockMovement',
            'model_id' => $stockMovement->id,
            'action' => 'deleted',
        ]);
    }

    public function test_returns_404_when_stock_movement_not_found(): void
    {
        $response = $this->getJson('/api/stock-movements/999999');

        $response->assertStatus(404);
    }

    public function test_returns_404_when_updating_non_existent_stock_movement(): void
    {
        $response = $this->putJson('/api/stock-movements/999999', [
            'type' => 'inbound',
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
            'reference_number' => 'GHOST-001',
            'movement_date' => now()->format('Y-m-d H:i:s'),
        ]);

        $response->assertStatus(404);
    }

    public function test_returns_404_when_deleting_non_existent_stock_movement(): void
    {
        $response = $this->deleteJson('/api/stock-movements/999999');

        $response->assertStatus(404);
    }

    public function test_can_filter_stock_movements_by_type(): void
    {
        StockMovement::factory()->create([
            'type' => 'inbound',
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
        ]);

        StockMovement::factory()->create([
            'type' => 'outbound',
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
        ]);

        $response = $this->getJson(
            '/api/stock-movements?type=inbound'
        );

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonFragment([
            'type' => 'inbound',
        ]);
    }

    public function test_can_filter_stock_movements_by_source_warehouse(): void
    {
        StockMovement::factory()->create([
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
        ]);

        StockMovement::factory()->create([
            'source_warehouse_id' => 2,
            'target_warehouse_id' => 1,
        ]);

        $response = $this->getJson(
            '/api/stock-movements?source_warehouse_id=1'
        );

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
    }

    public function test_can_filter_stock_movements_by_target_warehouse(): void
    {
        StockMovement::factory()->create([
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
        ]);

        StockMovement::factory()->create([
            'source_warehouse_id' => 2,
            'target_warehouse_id' => 1,
        ]);

        $response = $this->getJson(
            '/api/stock-movements?target_warehouse_id=2'
        );

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
    }

    public function test_can_search_stock_movement_by_reference_number(): void
    {
        StockMovement::factory()->create([
            'reference_number' => 'UNIQUE-IN-001',
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
        ]);

        StockMovement::factory()->create([
            'reference_number' => 'OTHER-IN-002',
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
        ]);

        $response = $this->getJson(
            '/api/stock-movements?search=UNIQUE-IN'
        );

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');

        $response->assertJsonFragment([
            'reference_number' => 'UNIQUE-IN-001',
        ]);
    }

    public function test_worker_can_list_stock_movements(): void
    {
        $worker = User::factory()->create([
            'role' => 'worker',
        ]);

        $response = $this->actingAs($worker, 'sanctum')
            ->getJson('/api/stock-movements');

        $response->assertStatus(200);
    }

    public function test_worker_cannot_create_stock_movement(): void
    {
        $worker = User::factory()->create([
            'role' => 'worker',
        ]);

        $response = $this->actingAs($worker, 'sanctum')
            ->postJson('/api/stock-movements', [
                'source_warehouse_id' => 1,
                'target_warehouse_id' => 2,
                'reference_number' => 'UNAUTHORIZED-001',
                'type' => 'inbound',
                'movement_date' => now()->format('Y-m-d H:i:s'),
            ]);

        $response->assertStatus(405);
        $this->assertDatabaseMissing('stock_movements', [
            'reference_number' => 'UNAUTHORIZED-001',
        ]);
    }

    public function test_worker_cannot_update_stock_movement(): void
    {
        $worker = User::factory()->create([
            'role' => 'worker',
        ]);

        $stockMovement = StockMovement::factory()->create([
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
        ]);

        $response = $this->actingAs($worker, 'sanctum')
            ->putJson("/api/stock-movements/{$stockMovement->id}", [
                'type' => $stockMovement->type,
                'partner_id' => $stockMovement->partner_id,
                'source_warehouse_id' => 1,
                'target_warehouse_id' => 2,
                'reference_number' => 'UNAUTHORIZED-EDIT',
                'movement_date' => $stockMovement->movement_date,
                'notes' => 'Unauthorized edit',
            ]);

        $response->assertStatus(403);
    }

    public function test_worker_cannot_delete_stock_movement(): void
    {
        $worker = User::factory()->create([
            'role' => 'worker',
        ]);

        $stockMovement = StockMovement::factory()->create([
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
        ]);

        $response = $this->actingAs($worker, 'sanctum')
            ->deleteJson("/api/stock-movements/{$stockMovement->id}");

        $response->assertStatus(403);
    }

    public function test_manager_can_list_stock_movements(): void
    {
        StockMovement::factory()->create([
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
        ]);

        $manager = User::factory()->create([
            'role' => 'manager',
        ]);

        $response = $this->actingAs($manager, 'sanctum')
            ->getJson('/api/stock-movements');

        $response->assertStatus(200);
    }

    public function test_manager_cannot_update_stock_movement(): void
    {
        $manager = User::factory()->create([
            'role' => 'manager',
        ]);

        $stockMovement = StockMovement::factory()->create([
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
        ]);

        $response = $this->actingAs($manager, 'sanctum')
            ->putJson("/api/stock-movements/{$stockMovement->id}", [
                'type' => $stockMovement->type,
                'partner_id' => $stockMovement->partner_id,
                'source_warehouse_id' => 1,
                'target_warehouse_id' => 2,
                'reference_number' => 'MANAGER-EDIT',
                'movement_date' => $stockMovement->movement_date,
            ]);

        $response->assertStatus(403);
    }

    public function test_warehouse_manager_can_list_stock_movements(): void
    {
        StockMovement::factory()->create([
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
        ]);

        $warehouseManager = User::factory()->create([
            'role' => 'warehouse_manager',
        ]);

        $response = $this->actingAs($warehouseManager, 'sanctum')
            ->getJson('/api/stock-movements');

        $response->assertStatus(200);
    }

    public function test_warehouse_manager_cannot_delete_stock_movement(): void
    {
        $warehouseManager = User::factory()->create([
            'role' => 'warehouse_manager',
        ]);

        $stockMovement = StockMovement::factory()->create([
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
        ]);

        $response = $this->actingAs($warehouseManager, 'sanctum')
            ->deleteJson("/api/stock-movements/{$stockMovement->id}");

        $response->assertStatus(403);
    }
}
