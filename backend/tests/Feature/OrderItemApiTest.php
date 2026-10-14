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

class OrderItemApiTest extends TestCase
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

        // CategoryFactory and ProductFactory cache ids in static properties
        // that survive between tests, so they are reset before every test.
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

    private function validOrderItemData(array $overrides = []): array
    {
        return array_merge([
            'order_id' => $this->createOrder()->id,
            'product_id' => $this->createProduct()->id,
            'quantity' => 2,
        ], $overrides);
    }

    // ---------- Positive cases ----------

    public function test_can_list_order_items(): void
    {
        $response = $this->getJson('/api/order-items');

        $response->assertStatus(200);
        $response->assertJsonCount(0, 'data');
    }

    public function test_worker_can_list_order_items(): void
    {
        $worker = User::factory()->create(['role' => 'worker']);

        $response = $this->actingAs($worker, 'sanctum')->getJson('/api/order-items');

        $response->assertStatus(200);
    }

    // ---------- Validation: store ----------

    public function test_cannot_create_order_item_without_required_fields(): void
    {
        $response = $this->postJson('/api/order-items', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['order_id', 'product_id', 'quantity']);
    }

    public function test_cannot_create_order_item_for_non_existent_order(): void
    {
        $response = $this->postJson('/api/order-items', $this->validOrderItemData([
            'order_id' => 999999,
        ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['order_id']);
    }

    public function test_cannot_create_order_item_with_non_existent_product(): void
    {
        $response = $this->postJson('/api/order-items', $this->validOrderItemData([
            'product_id' => 999999,
        ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['product_id']);
    }

    public function test_cannot_create_order_item_with_zero_quantity(): void
    {
        $response = $this->postJson('/api/order-items', $this->validOrderItemData([
            'quantity' => 0,
        ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['quantity']);
    }

    public function test_cannot_create_order_item_with_non_integer_quantity(): void
    {
        $response = $this->postJson('/api/order-items', $this->validOrderItemData([
            'quantity' => 'abc',
        ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['quantity']);
    }

    // ---------- Business rules: store ----------

    public function test_cannot_add_item_to_confirmed_order(): void
    {
        $order = $this->createOrder(['status' => 'confirmed']);

        $response = $this->postJson('/api/order-items', $this->validOrderItemData([
            'order_id' => $order->id,
        ]));

        $response->assertStatus(422);
        $response->assertJsonPath('message', 'Order item can only be added to a pending order.');
        $this->assertDatabaseCount('order_items', 0);
    }

    public function test_cannot_add_item_to_cancelled_order(): void
    {
        $order = $this->createOrder(['status' => 'cancelled']);

        $response = $this->postJson('/api/order-items', $this->validOrderItemData([
            'order_id' => $order->id,
        ]));

        $response->assertStatus(422);
        $response->assertJsonPath('message', 'Order item can only be added to a pending order.');
    }

    public function test_cannot_add_item_without_available_stock(): void
    {
        $response = $this->postJson('/api/order-items', $this->validOrderItemData());

        $response->assertStatus(422);
        $response->assertJsonPath('message', 'Not enough available stock for this product.');
        $this->assertDatabaseCount('order_items', 0);
    }

    // ---------- Not found ----------

    public function test_returns_404_when_order_item_not_found(): void
    {
        $this->getJson('/api/order-items/999999')->assertStatus(404);
    }

    public function test_returns_404_when_updating_non_existent_order_item(): void
    {
        $this->putJson('/api/order-items/999999', ['quantity' => 1])->assertStatus(404);
    }

    public function test_returns_404_when_deleting_non_existent_order_item(): void
    {
        $this->deleteJson('/api/order-items/999999')->assertStatus(404);
    }

    // ---------- Permissions ----------

    public function test_worker_cannot_create_order_item(): void
    {
        $worker = User::factory()->create(['role' => 'worker']);

        $response = $this->actingAs($worker, 'sanctum')
            ->postJson('/api/order-items', $this->validOrderItemData());

        $response->assertStatus(403);
        $this->assertDatabaseCount('order_items', 0);
    }

    public function test_warehouse_manager_cannot_create_order_item(): void
    {
        $warehouseManager = User::factory()->create(['role' => 'warehouse_manager']);

        $response = $this->actingAs($warehouseManager, 'sanctum')
            ->postJson('/api/order-items', $this->validOrderItemData());

        $response->assertStatus(403);
        $this->assertDatabaseCount('order_items', 0);
    }
}
