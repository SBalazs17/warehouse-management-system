<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Location;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class InventoryTest extends TestCase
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
        return Category::factory()->create([
            'created_by' => $admin->id,
        ]);
    }

    private function createProduct(Category $category)
    {
        return Product::factory()->create([
            'category_id' => $category->id,
        ]);
    }

    private function createWarehouse(): Warehouse
    {
        return Warehouse::create([
            'name' => 'Central Warehouse',
            'address' => '1117 Budapest, Raktár utca 1.',
        ]);
    }

    private function createLocation(Warehouse $warehouse): Location
    {
        return Location::create([
            'warehouse_id' => $warehouse->id,
            'zone' => 'A',
            'code' => 'A-1-1',
            'is_occupied' => true,
        ]);
    }

    public function test_can_list_inventories(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory($admin);
        $product = $this->createProduct($category);
        $warehouse = $this->createWarehouse();
        $location = $this->createLocation($warehouse);
        Inventory::factory()->count(3)->create(['product_id' => $product->id,'warehouse_id' => $warehouse->id,'location_id' => $location->id,]);
        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/inventories');
        $response->assertStatus(200);
        $response->assertJsonCount(3, 'data');
        $response->assertJsonStructure(['data' => ['*' => ['id','product','warehouse','location','quantity', 'reserved_quantity',],],]);
    }

    public function test_can_create_inventory(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory($admin);
        $product = $this->createProduct($category);
        $warehouse = $this->createWarehouse();
        $location = $this->createLocation($warehouse);
        $payload = ['product_id' => $product->id,'warehouse_id' => $warehouse->id,'location_id' => $location->id,'quantity' => 100, 'reserved_quantity' => 50];
        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/inventories', $payload);
        $response->assertStatus(201);
        $response->assertJsonFragment(['quantity' => 100, 'reserved_quantity' => 50, ]);
        $response->assertJsonPath('data.product.id',$product->id);
        $response->assertJsonPath('data.warehouse.id',$warehouse->id);
        $response->assertJsonPath('data.location.id',$location->id);
        $this->assertDatabaseHas('inventories', ['product_id' => $product->id,'warehouse_id' => $warehouse->id,'location_id' => $location->id,'quantity' => 100, 'reserved_quantity' => 50,]);
    }

    public function test_can_show_inventory(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory($admin);
        $product = $this->createProduct($category);
        $warehouse = $this->createWarehouse();
        $location = $this->createLocation($warehouse);
        $inventory = Inventory::factory()->create(['product_id' => $product->id,'warehouse_id' => $warehouse->id,'location_id' => $location->id,]);
        $response = $this->actingAs($admin, 'sanctum')->getJson("/api/inventories/{$inventory->id}");
        $response->assertStatus(200);
        $response->assertJson(['data' => ['id' => $inventory->id,'quantity' => $inventory->quantity, 'reserved_quantity' => $inventory->reserved_quantity],]);
        $response->assertJsonPath('data.product.id',$product->id);
        $response->assertJsonPath('data.warehouse.id',$warehouse->id);
        $response->assertJsonPath('data.location.id',$location->id);
    }

    public function test_can_update_inventory(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory($admin);
        $product = $this->createProduct($category);
        $warehouse = $this->createWarehouse();
        $location = $this->createLocation($warehouse);
        $inventory = Inventory::factory()->create(['product_id' => $product->id,'warehouse_id' => $warehouse->id,'location_id' => $location->id,]);
        $updatedData = ['product_id' => $product->id,'warehouse_id' => $warehouse->id,'location_id' => $location->id,'quantity' => 250, 'reserved_quantity' => 150,];
        $response = $this->actingAs($admin, 'sanctum')->putJson("/api/inventories/{$inventory->id}",$updatedData);
        $response->assertStatus(200);
        $this->assertDatabaseHas('inventories', ['id' => $inventory->id,'quantity' => 250, 'reserved_quantity' => 150,]);
    }

    public function test_can_delete_inventory(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory($admin);
        $product = $this->createProduct($category);
        $warehouse = $this->createWarehouse();
        $location = $this->createLocation($warehouse);
        $inventory = Inventory::factory()->create(['product_id' => $product->id,'warehouse_id' => $warehouse->id,'location_id' => $location->id,]);
        $response = $this->actingAs($admin, 'sanctum')->deleteJson("/api/inventories/{$inventory->id}");
        $response->assertStatus(200);
        $response->assertJson([ 'message' => 'Deleted successfully.', ]);
        $this->assertDatabaseMissing('inventories', ['id' => $inventory->id,]);
    }

    public function test_returns_404_when_inventory_not_found(): void
    {
        $admin = $this->createAdmin();
        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/inventories/999999');
        $response->assertStatus(404);
    }

    public function test_returns_404_when_updating_non_existent_inventory(): void
    {
        $admin = $this->createAdmin();
        $payload = ['name' => 'Szellem készlet','quantity' => 10,];
        $response = $this->actingAs($admin, 'sanctum')->putJson('/api/inventories/999999', $payload);
        $response->assertStatus(404);
    }

    public function test_returns_404_when_deleting_non_existent_inventory(): void
    {
        $admin = $this->createAdmin();
        $response = $this->actingAs($admin, 'sanctum')->deleteJson('/api/inventories/999999');
        $response->assertStatus(404);
    }

    public function test_guest_cannot_list_inventories(): void
    {
        $response = $this->getJson('/api/inventories');
        $response->assertStatus(401);
    }

    public function test_guest_cannot_create_inventory(): void
    {
        $response = $this->postJson('/api/inventories', ['name' => 'Teszt készlet',]);
        $response->assertStatus(401);
    }
}
