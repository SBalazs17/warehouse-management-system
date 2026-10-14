<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductTest extends TestCase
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
        return User::factory()->create([ 'role' => 'admin', ]);
    }

    private function createCategory(User $admin): Category
    {
        return Category::factory()->create([ 'created_by' => $admin->id, ]);
    }

    public function test_can_list_products(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory($admin);
        Product::factory()->count(3)->create(['category_id' => $category->id,]);
        $response = $this->actingAs($admin, 'sanctum')->getJson("/api/products");
        $response->assertStatus(200);
        $response->assertJsonCount(3, 'data');
        $response->assertJsonStructure([ 'data' => [ '*' => [ 'id','sku','ean','name','description','unit_price','unit','min_stock','is_active','category', ], ], ]);
    }
    public function test_can_create_product(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory($admin);
        $payload = ['sku' => 'TEST-000001','ean'=>1234444444444,'name' => 'Teszt termék','description' => 'Teszt termék leírása','category_id' => $category->id,'unit_price' => 1999.99,'unit' => 'db','min_stock' => 10,'is_active' => true,];
        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/products', $payload);
        $response->assertStatus(201);
        $response->assertJsonFragment(['sku' => 'TEST-000001','ean'=>1234444444444,'name' => 'Teszt termék','description' => 'Teszt termék leírása','unit_price' => 1999.99,'unit' => 'db','min_stock' => 10,'is_active' => true,]);
        $response->assertJsonPath('data.category.id',$category->id);
        $this->assertDatabaseHas('products', ['sku' => 'TEST-000001','ean'=>1234444444444,'name' => 'Teszt termék','description' => 'Teszt termék leírása','category_id' => $category->id,'unit_price' => 1999.99,'unit' => 'db','min_stock' => 10,'is_active' => true,]);
    }
     public function test_can_show_product(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory($admin);
        $product = Product::factory()->create(['category_id' => $category->id,]);
        $response = $this->actingAs($admin, 'sanctum')->getJson("/api/products/{$product->id}");
        $response->assertStatus(200);
        $response->assertJson(['data' => ['id' => $product->id,'sku' => $product->sku, 'ean'=> $product->ean,'name' => $product->name,'description' => $product->description,'unit' => $product->unit,'min_stock' => $product->min_stock,'is_active' => $product->is_active,],]);
        $response->assertJsonPath('data.category.id',$category->id);
    }

    public function test_can_update_product(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory($admin);
        $product = Product::factory()->create(['category_id' => $category->id,]);
        $updatedData = ['sku' => 'TEST-000002','ean'=>1234444444445,'name' => 'Módosított termék','description' => 'Módosított leírás','unit_price' => 2999.99,'unit' => 'kg','min_stock' => 20,'is_active' => false,'category_id' => $category->id,];
        $response = $this->actingAs($admin, 'sanctum')->putJson("/api/products/{$product->id}",$updatedData);
        $response->assertStatus(200);
        $this->assertDatabaseHas('products', ['id' => $product->id,'sku'=> 'TEST-000002','ean'=> 1234444444445,'name' => 'Módosított termék','description' => 'Módosított leírás','unit_price' => 2999.99,'unit' => 'kg','min_stock' => 20,'is_active' => false,]);
    }

    public function test_can_delete_product(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory($admin);
        $product = Product::factory()->create(['category_id' => $category->id,]);
        $response = $this->actingAs($admin, 'sanctum')->deleteJson("/api/products/{$product->id}");
        $response->assertStatus(200);
        $response->assertJson([ 'message' => 'Deleted successfully.', ]);
        $this->assertSoftDeleted('products', ['id' => $product->id,]);
    }

    public function test_can_filter_products_by_name(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory($admin);
        Product::factory()->create(['category_id' => $category->id,'name' => 'Laptop',]);
        Product::factory()->create(['category_id' => $category->id,'name' => 'Monitor',]);
        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/products?name=Laptop');
        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonFragment(['name' => 'Laptop',]);
    }

    public function test_can_filter_products_by_unit_price(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory($admin);
        Product::factory()->create(['category_id' => $category->id,'unit_price' => 1000.00,]);
        Product::factory()->create(['category_id' => $category->id,'unit_price' => 2000.00,]);
        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/products?unit_price=1000');
        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
    }

    public function test_can_filter_products_by_sku(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory($admin);
        Product::factory()->create(['category_id' => $category->id,'sku' => 'HTR-LOG-02147',]);
        Product::factory()->create(['category_id' => $category->id,'sku' => 'DER-COR-85005',]);
        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/products?sku=DER-COR-85005');
        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
    }

    public function test_can_filter_products_by_min_stock(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory($admin);
        Product::factory()->create(['category_id' => $category->id,'min_stock' => 10,]);
        Product::factory()->create(['category_id' => $category->id,'min_stock' => 20,]);
        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/products?min_stock=10');
        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
    }
    public function test_returns_404_when_product_not_found(): void
    {
        $admin = $this->createAdmin();
        $response = $this->actingAs($admin)->getJson('/api/products/999999');
        $response->assertStatus(404);
    }
    public function test_returns_404_when_updating_non_existent_product(): void
    {
        $admin = $this->createAdmin();
        $payload = [ 'name' => 'Szellem kategória', ];
        $response = $this->actingAs($admin)->putJson('/api/products/999999', $payload);
        $response->assertStatus(404);
    }
    public function test_returns_404_when_deleting_non_existent_product(): void
    {
        $admin = $this->createAdmin();
        $response = $this->actingAs($admin)->deleteJson('/api/products/999999');
        $response->assertStatus(404);
    }
    public function test_guest_cannot_list_products(): void
    {
        $response = $this->getJson('/api/products');
        $response->assertStatus(401);
    }
    public function test_guest_cannot_create_product(): void
    {
        $response = $this->postJson('/api/products', [ 'name' => 'Teszt kategória', ]);
        $response->assertStatus(401);
    }
}
