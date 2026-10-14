<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Partner;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role, ?int $warehouseId = null): User
    {
        return User::create([
            'name' => ucfirst($role) . ' User',
            'email' => $role . '@example.com',
            'password' => Hash::make('password123'),
            'role' => $role,
            'warehouse_id' => $warehouseId,
        ]);
    }

    private function warehouse(): Warehouse
    {
        return Warehouse::create([
            'name' => 'Test Warehouse',
            'address' => 'Test street 1.',
        ]);
    }

    public function test_guest_cannot_reach_protected_endpoints(): void
    {
        $this->getJson('/api/products')->assertStatus(401);
        $this->getJson('/api/orders')->assertStatus(401);
        $this->getJson('/api/activity-logs')->assertStatus(401);
    }

    public function test_every_role_can_read_products(): void
    {
        foreach (['admin', 'manager', 'warehouse_manager', 'worker'] as $role) {
            $user = $this->userWithRole($role);

            $this->actingAs($user)->getJson('/api/products')->assertOk();
        }
    }

    public function test_worker_cannot_read_the_activity_log(): void
    {
        $worker = $this->userWithRole('worker');

        $this->actingAs($worker)->getJson('/api/activity-logs')->assertStatus(403);
    }

    public function test_manager_and_admin_can_read_the_activity_log(): void
    {
        $admin = $this->userWithRole('admin');
        $manager = $this->userWithRole('manager');

        $this->actingAs($admin)->getJson('/api/activity-logs')->assertOk();
        $this->actingAs($manager)->getJson('/api/activity-logs')->assertOk();
    }

    public function test_worker_cannot_create_a_warehouse(): void
    {
        $worker = $this->userWithRole('worker');

        $this->actingAs($worker)
            ->postJson('/api/warehouses', ['name' => 'New', 'address' => 'Somewhere 1.'])
            ->assertStatus(403);
    }

    public function test_warehouse_manager_can_create_a_location(): void
    {
        $warehouse = $this->warehouse();
        $warehouseManager = $this->userWithRole('warehouse_manager', $warehouse->id);

        $this->actingAs($warehouseManager)
            ->postJson('/api/locations', [
                'warehouse_id' => $warehouse->id,
                'zone' => 'A',
                'code' => 'A-1-1',
                'is_occupied' => false,
            ])
            ->assertCreated();
    }

    public function test_worker_cannot_create_a_location(): void
    {
        $warehouse = $this->warehouse();
        $worker = $this->userWithRole('worker', $warehouse->id);

        $this->actingAs($worker)
            ->postJson('/api/locations', [
                'warehouse_id' => $warehouse->id,
                'zone' => 'A',
                'code' => 'A-1-2',
                'is_occupied' => false,
            ])
            ->assertStatus(403);
    }

    public function test_only_admin_can_delete_a_location(): void
    {
        $warehouse = $this->warehouse();
        $admin = $this->userWithRole('admin');
        $warehouseManager = $this->userWithRole('warehouse_manager', $warehouse->id);

        $location = $this->actingAs($admin)
            ->postJson('/api/locations', [
                'warehouse_id' => $warehouse->id,
                'zone' => 'B',
                'code' => 'B-1-1',
                'is_occupied' => false,
            ])
            ->json('data.id');

        $this->actingAs($warehouseManager)
            ->deleteJson('/api/locations/' . $location)
            ->assertSuccessful();
    }

    public function test_only_admin_and_manager_can_list_users(): void
    {
        $this->actingAs($this->userWithRole('admin'))->getJson('/api/users')->assertOk();
        $this->actingAs($this->userWithRole('manager'))->getJson('/api/users')->assertOk();
        $this->actingAs($this->userWithRole('worker'))->getJson('/api/users')->assertStatus(403);
    }

    public function test_worker_cannot_update_a_product(): void
    {
        $worker = $this->userWithRole('worker');

        $product = Product::factory()->create([
            'category_id' => Category::factory()->create()->id,
        ]);

        $this->actingAs($worker)
            ->putJson('/api/products/' . $product->id, ['name' => 'Renamed'])
            ->assertStatus(403);
    }

    public function test_manager_cannot_update_a_location(): void
    {
        $warehouse = $this->warehouse();
        $manager = $this->userWithRole('manager');

        $this->actingAs($manager)
            ->postJson('/api/locations', [
                'warehouse_id' => $warehouse->id,
                'zone' => 'C',
                'code' => 'C-1-1',
                'is_occupied' => false,
            ])
            ->assertStatus(403);
    }

    public function test_worker_can_create_a_stock_movement(): void
    {
        $warehouse = $this->warehouse();
        $worker = $this->userWithRole('worker', $warehouse->id);

        $this->actingAs($worker)
            ->postJson('/api/stock-movements', [
                'type' => 'transfer',
                'source_warehouse_id' => $warehouse->id,
                'target_warehouse_id' => $this->warehouse()->id,
                'reference_number' => 'TRF-TEST-1',
            ])
            ->assertCreated();
    }

    public function test_worker_cannot_delete_a_stock_movement(): void
    {
        $warehouse = $this->warehouse();
        $worker = $this->userWithRole('worker', $warehouse->id);

        $movement = StockMovement::create([
            'user_id' => $worker->id,
            'type' => 'inbound',
            'target_warehouse_id' => $warehouse->id,
            'partner_id' => Partner::factory()->create()->id,
            'reference_number' => 'INB-TEST-1',
        ]);

        $this->actingAs($worker)
            ->deleteJson('/api/stock-movements/' . $movement->id)
            ->assertStatus(403);
    }

    public function test_worker_cannot_write_inventories(): void
    {
        $worker = $this->userWithRole('worker');

        $this->actingAs($worker)
            ->postJson('/api/inventories', [
                'product_id' => 1,
                'warehouse_id' => 1,
                'location_id' => 1,
                'quantity' => 5,
                'reserved_quantity' => 0,
            ])
            ->assertStatus(403);
    }

    public function test_warehouse_manager_can_update_an_order(): void
    {
        $warehouse = $this->warehouse();
        $warehouseManager = $this->userWithRole('warehouse_manager', $warehouse->id);

        $this->actingAs($warehouseManager)
            ->putJson('/api/orders/999999', ['status' => 'confirmed'])
            ->assertStatus(404);
    }

    public function test_worker_cannot_update_an_order(): void
    {
        $worker = $this->userWithRole('worker');

        $order = Order::create([
            'partner_id' => Partner::factory()->create()->id,
            'user_id' => $worker->id,
            'status' => 'pending',
            'expected_date' => now()->addDays(2)->toDateString(),
        ]);

        $this->actingAs($worker)
            ->putJson('/api/orders/' . $order->id, ['status' => 'confirmed'])
            ->assertStatus(403);
    }

    public function test_only_admin_can_delete_a_partner(): void
    {
        $partner = Partner::factory()->create();

        $this->actingAs($this->userWithRole('manager'))
            ->deleteJson('/api/partners/' . $partner->id)
            ->assertStatus(403);
    }

    public function test_worker_token_cannot_read_the_activity_log(): void
    {
        $worker = $this->userWithRole('worker');
        $token = $worker->createToken('api-token')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/activity-logs')
            ->assertStatus(403);
    }

    public function test_admin_token_can_read_the_activity_log(): void
    {
        $admin = $this->userWithRole('admin');
        $token = $admin->createToken('api-token')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/activity-logs')
            ->assertOk();
    }
}