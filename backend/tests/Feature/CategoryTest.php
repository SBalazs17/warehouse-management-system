<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CategoryTest extends TestCase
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
    public function test_can_list_categories(): void
    {
        $admin = $this->createAdmin();
        Category::factory()->count(3)->create([ 'created_by' => $admin->id, ]);
        $response = $this->actingAs($admin, 'sanctum')->getJson("/api/categories");
        $response->assertStatus(200);
        $response->assertJsonCount(3, 'data');
        $response->assertJsonStructure([ 'data' => [ '*' => [ 'id', 'name', 'description', 'parent', 'creates', ], ], ]);
    }
    public function test_can_create_category(): void
    {
        $admin = $this->createAdmin();
        $payload = [ 'name' => 'Teszt kategória', 'description' => 'Teszt kategória leírása', 'created_by' => $admin->id, ];
        $response = $this ->actingAs($admin, 'sanctum')->postJson('/api/categories', $payload);
        $response->assertStatus(201);
        $response->assertJsonFragment([ 'name' => 'Teszt kategória', 'description' => 'Teszt kategória leírása' ]);
        $response->assertJsonPath('data.creates.id',$admin->id);
        $this->assertDatabaseHas('categories', [ 'name' => 'Teszt kategória', 'description' => 'Teszt kategória leírása', 'created_by' => $admin->id, ]);
    }
    public function test_can_create_child_category(): void
    {
        $admin = $this->createAdmin();
        $parentCategory = Category::factory()->create([ 'created_by' => $admin->id, ]);
        $payload = [ 'name' => 'Alkategória', 'description' => 'Teszt alkategória', 'parent_category_id' => $parentCategory->id, 'created_by' => $admin->id, ];
        $response = $this ->actingAs($admin)->postJson('/api/categories', $payload);
        $response->assertStatus(201);
        $response->assertJsonFragment([ 'name' => 'Alkategória', 'description' => 'Teszt alkategória', ]);
        $response->assertJsonPath('data.parent.id', $parentCategory->id);
        $this->assertDatabaseHas('categories', [ 'name' => 'Alkategória', 'parent_category_id' => $parentCategory->id, 'created_by' => $admin->id, ]);
    }
    public function test_can_show_category(): void
    {
        $admin = $this->createAdmin();
        $category = Category::factory()->create(['created_by' => $admin->id,]);
        $response = $this->actingAs($admin)->getJson("/api/categories/{$category->id}");
        $response->assertStatus(200);
        $response->assertJson(['data' => ['id' => $category->id,'name' => $category->name,'description' => $category->description,'parent' => null,],]);
        $response->assertJsonPath('data.creates.id',$admin->id);
    }
    public function test_can_update_category(): void
    {
        $admin = $this->createAdmin();
        $category = Category::factory()->create([ 'created_by' => $admin->id, ]); $updatedData = [ 'name' => 'Módosított kategória', 'description' => 'Módosított leírás', 'created_by'=> $admin->id, ];
        $response = $this ->actingAs($admin) ->putJson( "/api/categories/{$category->id}", $updatedData );
        $response->assertStatus(200);
        $this->assertDatabaseHas('categories', [ 'id' => $category->id, 'name' => 'Módosított kategória', 'description' => 'Módosított leírás', ]);
    }
    public function test_can_delete_category(): void
    {
        $admin = $this->createAdmin();
        $category = Category::factory()->create([ 'created_by' => $admin->id, ]);
        $response = $this ->actingAs($admin) ->deleteJson("/api/categories/{$category->id}"); $response->assertStatus(200);
        $response->assertJson([ 'message' => 'Deleted successfully.', ]);
        $this->assertSoftDeleted('categories', [ 'id' => $category->id, ]);
    }
    public function test_returns_404_when_category_not_found(): void
    {
        $admin = $this->createAdmin();
        $response = $this ->actingAs($admin) ->getJson('/api/categories/999999'); $response->assertStatus(404);
    }
    public function test_returns_404_when_updating_non_existent_category(): void
    {
        $admin = $this->createAdmin();
        $payload = [ 'name' => 'Szellem kategória', ];
        $response = $this ->actingAs($admin) ->putJson('/api/categories/999999', $payload);
        $response->assertStatus(404);
    }
    public function test_returns_404_when_deleting_non_existent_category(): void
    {
        $admin = $this->createAdmin();
        $response = $this ->actingAs($admin)->deleteJson('/api/categories/999999');
        $response->assertStatus(404);
    }
    public function test_guest_cannot_list_categories(): void
    {
        $response = $this->getJson('/api/categories');
        $response->assertStatus(401);
    }
    public function test_guest_cannot_create_category(): void
    {
        $response = $this->postJson('/api/categories', [ 'name' => 'Teszt kategória',]);
        $response->assertStatus(401);
    }
}
