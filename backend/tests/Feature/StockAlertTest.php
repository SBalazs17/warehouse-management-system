<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\StockAlert;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class StockAlertTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    private function createCategory(User $admin): Category
    {
        return Category::factory()->create([ 'created_by' => $admin->id, ]);
    }

    private function createProduct(Category $category)
    {
        return Product::factory()->create([ 'category_id' => $category->id, ]);
    }
    private function createWarehouse(): Warehouse
    {
       return Warehouse::create([
            'name' => 'Central Warehouse',
            'address' => '1117 Budapest, Raktár utca 1.',
        ]);
    }
    public function test_can_list_stock_alerts(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory($admin);
        $product = $this->createProduct($category);
        $warehouse = $this->createWarehouse();

        StockAlert::factory()
            ->count(3)
            ->create([
                'product_id' => $product->id,
                'warehouse_id' => $warehouse->id,
            ]);

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->getJson('/api/stock_alerts');

        $response->assertStatus(200);

        $response->assertJsonCount(3, 'data');

        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'message',
                    'is_resolved',
                    'product',
                    'warehouse',
                ],
            ],
        ]);
    }

    public function test_can_create_stock_alert(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory($admin);
        $product = $this->createProduct($category);
        $warehouse = $this->createWarehouse();

        $payload = [
            'name' => 'Alacsony készlet',
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'message' => 'A termék készlete a minimum szint alá csökkent.',
            'is_resolved' => false,
        ];

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->postJson('/api/stock_alerts', $payload);

        $response->assertStatus(201);

        $response->assertJsonFragment([
            'name' => 'Alacsony készlet',
            'message' => 'A termék készlete a minimum szint alá csökkent.',
            'is_resolved' => false,
        ]);

        $response->assertJsonPath(
            'data.product.id',
            $product->id
        );

        $response->assertJsonPath(
            'data.warehouse.id',
            $warehouse->id
        );

        $this->assertDatabaseHas('stock_alerts', [
            'name' => 'Alacsony készlet',
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'message' => 'A termék készlete a minimum szint alá csökkent.',
            'is_resolved' => false,
        ]);
    }

    public function test_can_show_stock_alert(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory($admin);
        $product = $this->createProduct($category);
        $warehouse = $this->createWarehouse();

        $stockAlert = StockAlert::factory()->create([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
        ]);

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->getJson("/api/stock_alerts/{$stockAlert->id}");

        $response->assertStatus(200);

        $response->assertJson([
            'data' => [
                'id' => $stockAlert->id,
                'name' => $stockAlert->name,
                'message' => $stockAlert->message,
                'is_resolved' => $stockAlert->is_resolved,
            ],
        ]);

        $response->assertJsonPath(
            'data.product.id',
            $product->id
        );

        $response->assertJsonPath(
            'data.warehouse.id',
            $warehouse->id
        );
    }

    public function test_can_update_stock_alert(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory($admin);
        $product = $this->createProduct($category);
        $warehouse = $this->createWarehouse();

        $stockAlert = StockAlert::factory()->create([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
        ]);

        $updatedData = [
            'name' => 'Megoldott készlet riasztás',
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'message' => 'A készlet probléma megoldva.',
            'is_resolved' => true,
        ];

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->putJson(
                "/api/stock_alerts/{$stockAlert->id}",
                $updatedData
            );

        $response->assertStatus(200);

        $this->assertDatabaseHas('stock_alerts', [
            'id' => $stockAlert->id,
            'name' => 'Megoldott készlet riasztás',
            'message' => 'A készlet probléma megoldva.',
            'is_resolved' => true,
        ]);
    }

    public function test_can_delete_stock_alert(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory($admin);
        $product = $this->createProduct($category);
        $warehouse = $this->createWarehouse();

        $stockAlert = StockAlert::factory()->create([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
        ]);

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->deleteJson("/api/stock_alerts/{$stockAlert->id}");

        $response->assertStatus(200);

        $response->assertJson([
                'message' => 'Deleted successfully.',
        ]);

        $this->assertDatabaseMissing('stock_alerts', [
            'id' => $stockAlert->id,
        ]);
    }

    public function test_returns_404_when_stock_alert_not_found(): void
    {
        $admin = $this->createAdmin();

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->getJson('/api/stock_alerts/999999');

        $response->assertStatus(404);
    }

    public function test_returns_404_when_updating_non_existent_stock_alert(): void
    {
        $admin = $this->createAdmin();

        $payload = [
            'name' => 'Szellem riasztás',
            'is_resolved' => true,
        ];

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->putJson('/api/stock_alerts/999999', $payload);

        $response->assertStatus(404);
    }

    public function test_returns_404_when_deleting_non_existent_stock_alert(): void
    {
        $admin = $this->createAdmin();

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->deleteJson('/api/stock_alerts/999999');

        $response->assertStatus(404);
    }

    public function test_guest_cannot_list_stock_alerts(): void
    {
        $response = $this->getJson('/api/stock_alerts');

        $response->assertStatus(401);
    }

    public function test_guest_cannot_create_stock_alert(): void
    {
        $response = $this
            ->postJson('/api/stock_alerts', [
                'name' => 'Teszt riasztás',
            ]);

        $response->assertStatus(401);
    }
}
