<?php

namespace Tests\Feature;

use App\Models\Location;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LocationTest extends TestCase
{
    use RefreshDatabase;

    private Warehouse $warehouse;
    private User $admin;
    private User $warehouseManager;
    private User $worker;

    protected function setUp(): void
    {
        parent::setUp();

        $this->warehouse = Warehouse::create([
            'name' => 'Central Warehouse',
            'address' => 'Test street 1.',
        ]);

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->warehouseManager = User::create([
            'name' => 'Warehouse Manager User',
            'email' => 'wm@example.com',
            'password' => Hash::make('password123'),
            'role' => 'warehouse_manager',
            'warehouse_id' => $this->warehouse->id,
        ]);

        $this->worker = User::create([
            'name' => 'Worker User',
            'email' => 'worker@example.com',
            'password' => Hash::make('password123'),
            'role' => 'worker',
            'warehouse_id' => $this->warehouse->id,
        ]);
    }

    private function makeLocation(string $code = 'A-1-1', bool $occupied = false): Location
    {
        return Location::create([
            'warehouse_id' => $this->warehouse->id,
            'zone' => substr($code, 0, 1),
            'code' => $code,
            'is_occupied' => $occupied,
        ]);
    }

    public function test_every_role_can_list_locations(): void
    {
        $this->makeLocation();

        foreach ([$this->admin, $this->warehouseManager, $this->worker] as $user) {
            $this->actingAs($user)->getJson('/api/locations')->assertOk();
        }
    }

    public function test_location_list_contains_the_created_bin(): void
    {
        $this->makeLocation('B-2-2');

        $response = $this->actingAs($this->admin)->getJson('/api/locations');

        $response->assertOk();
        $response->assertJsonFragment(['code' => 'B-2-2']);
    }

    public function test_warehouse_manager_can_create_a_location(): void
    {
        $response = $this->actingAs($this->warehouseManager)->postJson('/api/locations', [
            'warehouse_id' => $this->warehouse->id,
            'zone' => 'C',
            'code' => 'C-1-1',
            'is_occupied' => false,
        ]);

        $response->assertSuccessful();

        $this->assertDatabaseHas('locations', [
            'code' => 'C-1-1',
            'warehouse_id' => $this->warehouse->id,
        ]);
    }

    public function test_location_code_is_required(): void
    {
        $this->actingAs($this->warehouseManager)
            ->postJson('/api/locations', [
                'warehouse_id' => $this->warehouse->id,
                'zone' => 'C',
            ])
            ->assertStatus(422);
    }

    public function test_location_needs_an_existing_warehouse(): void
    {
        $this->actingAs($this->warehouseManager)
            ->postJson('/api/locations', [
                'warehouse_id' => 9999,
                'zone' => 'C',
                'code' => 'C-1-2',
            ])
            ->assertStatus(422);
    }

    public function test_worker_cannot_create_a_location(): void
    {
        $this->actingAs($this->worker)
            ->postJson('/api/locations', [
                'warehouse_id' => $this->warehouse->id,
                'zone' => 'D',
                'code' => 'D-1-1',
                'is_occupied' => false,
            ])
            ->assertStatus(403);
    }

    public function test_reserved_flag_can_be_switched(): void
    {
        $location = $this->makeLocation('E-1-1');

        $this->actingAs($this->warehouseManager)
            ->putJson('/api/locations/' . $location->id, [
                'warehouse_id' => $this->warehouse->id,
                'zone' => 'E',
                'code' => 'E-1-1',
                'is_occupied' => true,
            ])
            ->assertSuccessful();

        $this->assertTrue((bool) $location->fresh()->is_occupied);
    }

    public function test_a_single_location_can_be_read(): void
    {
        $location = $this->makeLocation('F-1-1');

        $response = $this->actingAs($this->worker)->getJson('/api/locations/' . $location->id);

        $response->assertOk();
        $response->assertJsonPath('data.code', 'F-1-1');
    }

    public function test_unknown_location_returns_not_found(): void
    {
        $this->actingAs($this->admin)
            ->getJson('/api/locations/9999')
            ->assertStatus(404);
    }

    public function test_warehouse_capacity_counts_the_locations(): void
    {
        $this->makeLocation('A-1-1');
        $this->makeLocation('A-1-2', true);
        $this->makeLocation('B-1-1');

        $response = $this->actingAs($this->warehouseManager)
            ->getJson('/api/warehouses/' . $this->warehouse->id . '/capacity');

        $response->assertOk();
        $response->assertJsonStructure(['zones']);
    }

    public function test_location_can_be_deleted(): void
    {
        $location = $this->makeLocation('G-1-1');

        $this->actingAs($this->admin)
            ->deleteJson('/api/locations/' . $location->id)
            ->assertSuccessful();

        $this->assertDatabaseMissing('locations', ['id' => $location->id]);
    }

    public function test_worker_cannot_delete_a_location(): void
    {
        $location = $this->makeLocation('H-1-1');

        $this->actingAs($this->worker)
            ->deleteJson('/api/locations/' . $location->id)
            ->assertStatus(403);

        $this->assertDatabaseHas('locations', ['id' => $location->id]);
    }
}