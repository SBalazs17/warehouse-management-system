<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\StockMovementItem;
use App\Models\User;
use Database\Factories\CategoryFactory;
use Database\Factories\ProductFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use ReflectionProperty;
use Tests\TestCase;

class StockMovementItemApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected StockMovement $movement;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'role' => 'admin',
        ]);
        $this->actingAs($this->user, 'sanctum');

        (new ReflectionProperty(CategoryFactory::class, 'users'))->setValue(null, null);
        (new ReflectionProperty(ProductFactory::class, 'categories'))->setValue(null, null);

        $category = Category::factory()->create([
            'name' => 'electronics',
            'parent_category_id' => null,
            'created_by' => $this->user->id,
        ]);

        $this->product = Product::factory()->create([
            'category_id' => $category->id,
        ]);

        DB::table('warehouses')->insert([
            [
                'id' => 1,
                'name' => 'Test Warehouse 1',
                'address' => 'Test Address 1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Test Warehouse 2',
                'address' => 'Test Address 2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $this->movement = StockMovement::factory()->create([
            'source_warehouse_id' => 1,
            'target_warehouse_id' => 2,
        ]);
    }

    private function createItem(array $attributes = []): StockMovementItem
    {
        return StockMovementItem::factory()->create(array_merge([
            'stock_movement_id' => $this->movement->id,
            'product_id' => $this->product->id,
        ], $attributes));
    }

    private function validItemData(array $overrides = []): array
    {
        return array_merge([
            'stock_movement_id' => $this->movement->id,
            'product_id' => $this->product->id,
            'quantity' => 10,
            'unit_price' => 1500.00,
        ], $overrides);
    }


    public function test_can_create_a_new_stock_movement_item(): void
    {
        $response = $this->postJson('/api/stock-movement-items', $this->validItemData());

        $response->assertStatus(201);
        $this->assertDatabaseHas('stock_movement_items', [
            'stock_movement_id' => $this->movement->id,
            'product_id' => $this->product->id,
            'quantity' => 10,
        ]);
    }

    public function test_can_show_a_stock_movement_item(): void
    {
        $item = $this->createItem(['quantity' => 5]);

        $response = $this->getJson("/api/stock-movement-items/{$item->id}");

        $response->assertStatus(200);
        $response->assertJsonPath('data.quantity', 5);
    }

    public function test_can_update_a_stock_movement_item(): void
    {
        $item = $this->createItem(['quantity' => 5]);

        $response = $this->putJson("/api/stock-movement-items/{$item->id}", [
            'quantity' => 25,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('stock_movement_items', [
            'id' => $item->id,
            'quantity' => 25,
        ]);
    }

    public function test_can_delete_a_stock_movement_item(): void
    {
        $item = $this->createItem();

        $response = $this->deleteJson("/api/stock-movement-items/{$item->id}");

        $response->assertStatus(204);
        $this->assertNull(StockMovementItem::find($item->id));
    }


    public function test_cannot_create_stock_movement_item_without_required_fields(): void
    {
        $response = $this->postJson('/api/stock-movement-items', []);

        $response->assertStatus(422);
    }

    public function test_cannot_create_stock_movement_item_for_non_existent_movement(): void
    {
        $response = $this->postJson('/api/stock-movement-items', $this->validItemData([
            'stock_movement_id' => 999999,
        ]));

        $response->assertStatus(422);
        $this->assertDatabaseMissing('stock_movement_items', ['stock_movement_id' => 999999]);
    }

    public function test_cannot_create_stock_movement_item_for_non_existent_product(): void
    {
        $response = $this->postJson('/api/stock-movement-items', $this->validItemData([
            'product_id' => 999999,
        ]));

        $response->assertStatus(422);
        $this->assertDatabaseMissing('stock_movement_items', ['product_id' => 999999]);
    }


    public function test_returns_404_when_stock_movement_item_not_found(): void
    {
        $this->getJson('/api/stock-movement-items/999999')->assertStatus(404);
    }

    public function test_returns_404_when_updating_non_existent_stock_movement_item(): void
    {
        $this->putJson('/api/stock-movement-items/999999', ['quantity' => 1])->assertStatus(404);
    }

    public function test_returns_404_when_deleting_non_existent_stock_movement_item(): void
    {
        $this->deleteJson('/api/stock-movement-items/999999')->assertStatus(404);
    }


    public function test_worker_can_create_stock_movement_item(): void
    {
        $worker = User::factory()->create(['role' => 'worker']);

        $response = $this->actingAs($worker, 'sanctum')
            ->postJson('/api/stock-movement-items', $this->validItemData());

        $response->assertStatus(201);
    }

    public function test_manager_cannot_create_stock_movement_item(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);

        $response = $this->actingAs($manager, 'sanctum')
            ->postJson('/api/stock-movement-items', $this->validItemData(['quantity' => 77]));

        $response->assertStatus(403);
        $this->assertDatabaseMissing('stock_movement_items', ['quantity' => 77]);
    }

    public function test_warehouse_manager_can_update_stock_movement_item(): void
    {
        $warehouseManager = User::factory()->create(['role' => 'warehouse_manager']);
        $item = $this->createItem(['quantity' => 5]);

        $response = $this->actingAs($warehouseManager, 'sanctum')
            ->putJson("/api/stock-movement-items/{$item->id}", ['quantity' => 8]);

        $response->assertStatus(200);
    }

    public function test_worker_cannot_update_stock_movement_item(): void
    {
        $worker = User::factory()->create(['role' => 'worker']);
        $item = $this->createItem(['quantity' => 5]);

        $response = $this->actingAs($worker, 'sanctum')
            ->putJson("/api/stock-movement-items/{$item->id}", ['quantity' => 99]);

        $response->assertStatus(403);
        $this->assertDatabaseHas('stock_movement_items', ['id' => $item->id, 'quantity' => 5]);
    }

    public function test_warehouse_manager_cannot_delete_stock_movement_item(): void
    {
        $warehouseManager = User::factory()->create(['role' => 'warehouse_manager']);
        $item = $this->createItem();

        $response = $this->actingAs($warehouseManager, 'sanctum')
            ->deleteJson("/api/stock-movement-items/{$item->id}");

        $response->assertStatus(403);
        $this->assertNotNull(StockMovementItem::find($item->id));
    }

    public function test_worker_cannot_delete_stock_movement_item(): void
    {
        $worker = User::factory()->create(['role' => 'worker']);
        $item = $this->createItem();

        $response = $this->actingAs($worker, 'sanctum')
            ->deleteJson("/api/stock-movement-items/{$item->id}");

        $response->assertStatus(403);
        $this->assertNotNull(StockMovementItem::find($item->id));
    }
}
