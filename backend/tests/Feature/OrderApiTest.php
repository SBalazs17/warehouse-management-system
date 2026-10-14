<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Partner;
use App\Models\Product;
use App\Models\User;
use Database\Factories\CategoryFactory;
use Database\Factories\ProductFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use ReflectionProperty;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Partner $customer;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'role' => 'admin',
        ]);
        $this->actingAs($this->user, 'sanctum');

        (new ReflectionProperty(CategoryFactory::class, 'users'))->setValue(null, null);
        (new ReflectionProperty(ProductFactory::class, 'categories'))->setValue(null, null);

        $this->category = Category::factory()->create([
            'name' => 'electronics',
            'parent_category_id' => null,
            'created_by' => $this->user->id,
        ]);

        $this->customer = Partner::factory()->create([
            'type' => 'customer',
            'is_active' => true,
        ]);
    }

    private function createOrder(array $attributes = []): Order
    {
        return Order::factory()->create(array_merge([
            'partner_id' => $this->customer->id,
            'user_id' => $this->user->id,
            'status' => 'pending',
        ], $attributes));
    }

    private function createProduct(): Product
    {
        return Product::factory()->create([
            'category_id' => $this->category->id,
            'is_active' => true,
        ]);
    }

    private function validOrderData(array $overrides = []): array
    {
        return array_merge([
            'partner_id' => $this->customer->id,
            'expected_date' => now()->addDays(7)->toDateString(),
            'notes' => 'Teszt rendelés',
            'items' => [
                ['product_id' => $this->createProduct()->id, 'quantity' => 5],
            ],
        ], $overrides);
    }


    public function test_can_list_orders(): void
    {
        $this->createOrder();
        $this->createOrder();
        $this->createOrder();

        $response = $this->getJson('/api/orders');

        $response->assertStatus(200);
        $response->assertJsonCount(3, 'data');
    }

    public function test_can_filter_orders_by_status(): void
    {
        $this->createOrder(['status' => 'pending']);
        $this->createOrder(['status' => 'confirmed']);

        $response = $this->getJson('/api/orders?status=confirmed');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
    }

    public function test_can_show_order(): void
    {
        $order = $this->createOrder();

        $response = $this->getJson("/api/orders/{$order->id}");

        $response->assertStatus(200);
        $response->assertJsonFragment(['id' => $order->id]);
    }

    public function test_can_confirm_pending_order(): void
    {
        $order = $this->createOrder();

        $response = $this->putJson("/api/orders/{$order->id}", [
            'status' => 'confirmed',
            'notes' => 'Modified notes',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'confirmed',
            'notes' => 'Modified notes',
        ]);
    }

    public function test_can_cancel_pending_order(): void
    {
        $order = $this->createOrder();

        $response = $this->putJson("/api/orders/{$order->id}", ['status' => 'cancelled']);

        $response->assertStatus(200);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'cancelled']);
    }

    public function test_order_update_creates_activity_log(): void
    {
        $order = $this->createOrder();

        $this->putJson("/api/orders/{$order->id}", ['status' => 'confirmed'])->assertStatus(200);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'updated',
            'model_type' => 'Order',
            'model_id' => $order->id,
        ]);
    }

    public function test_can_delete_pending_order(): void
    {
        $order = $this->createOrder();

        $response = $this->deleteJson("/api/orders/{$order->id}");

        $response->assertStatus(204);
        $this->assertSoftDeleted('orders', ['id' => $order->id]);
    }


    public function test_cannot_create_order_without_required_fields(): void
    {
        $response = $this->postJson('/api/orders', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['partner_id', 'expected_date', 'items']);
    }

    public function test_cannot_create_order_for_supplier(): void
    {
        $supplier = Partner::factory()->create(['type' => 'supplier', 'is_active' => true]);

        $response = $this->postJson('/api/orders', $this->validOrderData([
            'partner_id' => $supplier->id,
        ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['partner_id']);
    }

    public function test_cannot_create_order_for_inactive_customer(): void
    {
        $inactive = Partner::factory()->create(['type' => 'customer', 'is_active' => false]);

        $response = $this->postJson('/api/orders', $this->validOrderData([
            'partner_id' => $inactive->id,
        ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['partner_id']);
    }

    public function test_cannot_create_order_with_past_expected_date(): void
    {
        $response = $this->postJson('/api/orders', $this->validOrderData([
            'expected_date' => now()->subDay()->toDateString(),
        ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['expected_date']);
    }

    public function test_cannot_create_order_without_items(): void
    {
        $response = $this->postJson('/api/orders', $this->validOrderData([
            'items' => [],
        ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['items']);
    }

    public function test_cannot_create_order_with_zero_quantity(): void
    {
        $payload = $this->validOrderData();
        $payload['items'][0]['quantity'] = 0;

        $response = $this->postJson('/api/orders', $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['items.0.quantity']);
    }

    public function test_cannot_create_order_with_non_existent_product(): void
    {
        $response = $this->postJson('/api/orders', $this->validOrderData([
            'items' => [
                ['product_id' => 999999, 'quantity' => 1],
            ],
        ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['items.0.product_id']);
    }

    public function test_cannot_create_order_without_stock(): void
    {
        $response = $this->postJson('/api/orders', $this->validOrderData());

        $response->assertStatus(422);
        $this->assertDatabaseCount('orders', 0);
    }


    public function test_cannot_skip_status_from_pending_to_done(): void
    {
        $order = $this->createOrder();

        $response = $this->putJson("/api/orders/{$order->id}", ['status' => 'done']);

        $response->assertStatus(422);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'pending']);
    }

    public function test_cannot_change_status_of_done_order(): void
    {
        $order = $this->createOrder(['status' => 'done']);

        $response = $this->putJson("/api/orders/{$order->id}", ['status' => 'cancelled']);

        $response->assertStatus(422);
    }

    public function test_cannot_change_status_of_cancelled_order(): void
    {
        $order = $this->createOrder(['status' => 'cancelled']);

        $response = $this->putJson("/api/orders/{$order->id}", ['status' => 'confirmed']);

        $response->assertStatus(422);
    }

    public function test_cannot_start_picking_without_shipping_details(): void
    {
        $order = $this->createOrder(['status' => 'confirmed']);

        $response = $this->putJson("/api/orders/{$order->id}", ['status' => 'picking']);

        $response->assertStatus(422);
    }

    public function test_cannot_change_partner_of_confirmed_order(): void
    {
        $order = $this->createOrder(['status' => 'confirmed']);
        $otherCustomer = Partner::factory()->create(['type' => 'customer', 'is_active' => true]);

        $response = $this->putJson("/api/orders/{$order->id}", [
            'partner_id' => $otherCustomer->id,
        ]);

        $response->assertStatus(422);
    }

    public function test_cannot_update_order_with_invalid_status(): void
    {
        $order = $this->createOrder();

        $response = $this->putJson("/api/orders/{$order->id}", ['status' => 'shipped']);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['status']);
    }

    public function test_cannot_update_order_to_supplier_partner(): void
    {
        $order = $this->createOrder();
        $supplier = Partner::factory()->create(['type' => 'supplier']);

        $response = $this->putJson("/api/orders/{$order->id}", [
            'partner_id' => $supplier->id,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['partner_id']);
    }

    public function test_cannot_delete_confirmed_order(): void
    {
        $order = $this->createOrder(['status' => 'confirmed']);

        $response = $this->deleteJson("/api/orders/{$order->id}");

        $response->assertStatus(422);
        $this->assertNotSoftDeleted('orders', ['id' => $order->id]);
    }


    public function test_returns_404_when_order_not_found(): void
    {
        $this->getJson('/api/orders/999999')->assertStatus(404);
    }

    public function test_returns_404_when_updating_non_existent_order(): void
    {
        $this->putJson('/api/orders/999999', ['notes' => 'Ghost'])->assertStatus(404);
    }

    public function test_returns_404_when_deleting_non_existent_order(): void
    {
        $this->deleteJson('/api/orders/999999')->assertStatus(404);
    }


    public function test_worker_can_list_orders(): void
    {
        $worker = User::factory()->create(['role' => 'worker']);

        $this->actingAs($worker, 'sanctum')->getJson('/api/orders')->assertStatus(200);
    }

    public function test_warehouse_manager_can_update_order(): void
    {
        $warehouseManager = User::factory()->create(['role' => 'warehouse_manager']);
        $order = $this->createOrder();

        $response = $this->actingAs($warehouseManager, 'sanctum')
            ->putJson("/api/orders/{$order->id}", ['status' => 'confirmed']);

        $response->assertStatus(200);
    }

    public function test_manager_can_update_order(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $order = $this->createOrder();

        $response = $this->actingAs($manager, 'sanctum')
            ->putJson("/api/orders/{$order->id}", ['status' => 'confirmed']);

        $response->assertStatus(200);
    }

    public function test_worker_cannot_create_order(): void
    {
        $worker = User::factory()->create(['role' => 'worker']);

        $response = $this->actingAs($worker, 'sanctum')->postJson('/api/orders', $this->validOrderData());

        $response->assertStatus(403);
    }

    public function test_warehouse_manager_cannot_create_order(): void
    {
        $warehouseManager = User::factory()->create(['role' => 'warehouse_manager']);

        $response = $this->actingAs($warehouseManager, 'sanctum')->postJson('/api/orders', $this->validOrderData());

        $response->assertStatus(403);
    }

    public function test_worker_cannot_update_order(): void
    {
        $worker = User::factory()->create(['role' => 'worker']);
        $order = $this->createOrder();

        $response = $this->actingAs($worker, 'sanctum')
            ->putJson("/api/orders/{$order->id}", ['status' => 'confirmed']);

        $response->assertStatus(403);
    }

    public function test_manager_cannot_delete_order(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $order = $this->createOrder();

        $response = $this->actingAs($manager, 'sanctum')->deleteJson("/api/orders/{$order->id}");

        $response->assertStatus(403);
    }

    public function test_warehouse_manager_cannot_delete_order(): void
    {
        $warehouseManager = User::factory()->create(['role' => 'warehouse_manager']);
        $order = $this->createOrder();

        $response = $this->actingAs($warehouseManager, 'sanctum')->deleteJson("/api/orders/{$order->id}");

        $response->assertStatus(403);
    }


    public function test_worker_can_update_status_of_own_order(): void
    {
        $worker = User::factory()->create(['role' => 'worker']);
        $order = $this->createOrder(['user_id' => $worker->id]);

        $response = $this->actingAs($worker, 'sanctum')
            ->patchJson("/api/orders/{$order->id}/status", ['status' => 'confirmed']);

        $response->assertStatus(200);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'confirmed']);
    }

    public function test_worker_cannot_update_status_of_other_users_order(): void
    {
        $worker = User::factory()->create(['role' => 'worker']);
        $order = $this->createOrder();

        $response = $this->actingAs($worker, 'sanctum')
            ->patchJson("/api/orders/{$order->id}/status", ['status' => 'confirmed']);

        $response->assertStatus(403);
    }

    public function test_manager_cannot_use_status_endpoint(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $order = $this->createOrder();

        $response = $this->actingAs($manager, 'sanctum')
            ->patchJson("/api/orders/{$order->id}/status", ['status' => 'confirmed']);

        $response->assertStatus(403);
    }
}
