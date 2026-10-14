<?php

namespace Tests\Feature;

use App\Models\Partner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartnerApiTest extends TestCase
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
    }

    private function validPartnerData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Teszt Partner Kft.',
            'contact_person' => 'Teszt Anna',
            'type' => 'customer',
            'email' => 'info@tesztpartner.hu',
            'phone' => '+36-20-123-4567',
            'country' => 'Hungary',
            'postcode' => '1052',
            'city' => 'Budapest',
            'street' => 'Magyar utca',
            'house_number' => '2',
            'tax_number' => 'HU12345678',
            'is_active' => true,
            'notes' => null,
        ], $overrides);
    }

    public function test_can_list_partners(): void
    {
        Partner::factory()->count(3)->create();

        $response = $this->getJson('/api/partners');

        $response->assertStatus(200);
        $response->assertJsonCount(3, 'data');
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'contact_person',
                    'type',
                    'email',
                    'phone',
                    'country',
                    'postcode',
                    'city',
                    'street',
                    'house_number',
                    'tax_number',
                    'is_active',
                    'notes',
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);
    }

    public function test_can_create_partner(): void
    {
        $payload = [
            'name' => 'Teszt Partner Kft.',
            'contact_person' => 'Teszt Anna',
            'type' => 'customer',
            'email' => 'info@tesztpartner.hu',
            'phone' => '+36-20-123-4567',
            'country' => 'Hungary',
            'postcode' => '1052',
            'city' => 'Budapest',
            'street' => 'Magyar utca',
            'house_number' => '2',
            'tax_number' => 'HU12345678',
            'is_active' => true,
            'notes' => null,
        ];

        $response = $this->postJson('/api/partners', $payload);

        $response->assertStatus(201);
        $response->assertJsonFragment([
            'name' => 'Teszt Partner Kft.',
            'email' => 'info@tesztpartner.hu',
        ]);
        $this->assertDatabaseHas('partners', $payload);
    }

    public function test_can_show_partner(): void
    {
        $partner = Partner::factory()->create();

        $response = $this->getJson("/api/partners/{$partner->id}");

        $response->assertStatus(200);

        $response->assertJsonFragment([
            'id' => $partner->id,
            'name' => $partner->name,
            'email' => $partner->email,
        ]);

        $response->assertJsonStructure([
            'data' => [
                'stock_movements',
            ],
        ]);
    }

    public function test_can_update_partner(): void
    {
        $partner = Partner::factory()->create();
        $updatedData = $this->validPartnerData([
            'name' => 'Modified Partner Name',
            'type' => $partner->type,
            'email' => 'newemail@tesztpartner.hu',
        ]);

        $response = $this->putJson("/api/partners/{$partner->id}", $updatedData);

        $response->assertStatus(200);
        $this->assertDatabaseHas('partners', [
            'id' => $partner->id,
            'name' => 'Modified Partner Name',
            'email' => 'newemail@tesztpartner.hu',
        ]);
    }

    public function test_can_delete_partner(): void
    {
        $partner = Partner::factory()->create();

        $response = $this->deleteJson("/api/partners/{$partner->id}");

        $response->assertStatus(204);
        $this->assertSoftDeleted($partner);
    }

    public function test_cannot_create_partner_without_required_fields(): void
    {
        $response = $this->postJson('/api/partners', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'type', 'email']);
    }

    public function test_cannot_create_partner_with_existing_email(): void
    {
        Partner::factory()->create(['email' => 'existing@test.hu']);

        $response = $this->postJson('/api/partners', $this->validPartnerData([
            'email' => 'existing@test.hu',
        ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_cannot_create_partner_with_existing_tax_number(): void
    {
        Partner::factory()->create(['tax_number' => 'HU12345678']);

        $response = $this->postJson('/api/partners', $this->validPartnerData([
            'tax_number' => 'HU12345678',
        ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['tax_number']);
    }

    public function test_returns_404_when_partner_not_found(): void
    {
        $response = $this->getJson('/api/partners/999999');
        $response->assertStatus(404);
    }

    public function test_returns_404_when_updating_non_existent_partner(): void
    {
        $payload = ['name' => 'Ghost Ltd.', 'type' => 'customer', 'email' => 'ghost@partner.hu'];
        $response = $this->putJson('/api/partners/999999', $payload);
        $response->assertStatus(404);
    }

    public function test_returns_404_when_deleting_non_existent_partner(): void
    {
        $response = $this->deleteJson('/api/partners/999999');
        $response->assertStatus(404);
    }

    public function test_worker_can_list_partners(): void
    {
        $worker = User::factory()->create(['role' => 'worker']);
        $response = $this->actingAs($worker, 'sanctum')->getJson('/api/partners');
        $response->assertStatus(200);
    }

    public function test_worker_cannot_create_partner(): void
    {
        $worker = User::factory()->create(['role' => 'worker']);

        $response = $this->actingAs($worker, 'sanctum')->postJson('/api/partners', [
            'name' => 'Unauthorized Kft.',
            'type' => 'supplier',
            'email' => 'unauth@partner.hu',
            'is_active' => true,
        ]);

        $response->assertStatus(403);
    }
    public function test_worker_cannot_update_partner(): void
    {
        $worker = User::factory()->create(['role' => 'worker']);
        $partner = Partner::factory()->create();

        $response = $this->actingAs($worker, 'sanctum')->putJson(
            "/api/partners/{$partner->id}",
            $this->validPartnerData(['type' => $partner->type])
        );

        $response->assertStatus(403);
    }

    public function test_worker_cannot_delete_partner(): void
    {
        $worker = User::factory()->create(['role' => 'worker']);
        $partner = Partner::factory()->create();

        $response = $this->actingAs($worker, 'sanctum')->deleteJson("/api/partners/{$partner->id}");

        $response->assertStatus(403);
    }

    public function test_partner_creation_creates_activity_log(): void
    {
        $response = $this->postJson('/api/partners', $this->validPartnerData([
            'name' => 'Test Partner Kft.',
        ]));

        $response->assertStatus(201);
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'created',
            'model_type' => 'Partner',
            'description' => 'Created partner: Test Partner Kft.',
        ]);
    }

    public function test_partner_update_creates_activity_log(): void
    {
        $partner = Partner::factory()->create(['name' => 'Original Name Kft.']);

        $response = $this->putJson("/api/partners/{$partner->id}", $this->validPartnerData([
            'name' => 'Modified Name Kft.',
            'type' => $partner->type,
            'email' => 'new@email.hu',
        ]));

        $response->assertStatus(200);
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'updated',
            'model_type' => 'Partner',
            'model_id' => $partner->id,
            'description' => 'Updated partner: Modified Name Kft.',
        ]);
    }

    public function test_partner_deletion_creates_activity_log(): void
    {
        $partner = Partner::factory()->create(['name' => 'Deleted Partner Kft.']);

        $response = $this->deleteJson("/api/partners/{$partner->id}");

        $response->assertStatus(204);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'deleted',
            'model_type' => 'Partner',
            'model_id' => $partner->id,
            'description' => 'Deleted partner: Deleted Partner Kft.',
        ]);
    }

    public function test_can_filter_partners_by_type(): void
    {
        Partner::factory()->create(['type' => 'supplier']);
        Partner::factory()->create(['type' => 'customer']);

        $response = $this->getJson('/api/partners?type=supplier');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonFragment(['type' => 'supplier']);
    }

    public function test_can_filter_partners_by_country(): void
    {
        Partner::factory()->create(['country' => 'Austria']);
        Partner::factory()->create(['country' => 'Hungary']);

        $response = $this->getJson('/api/partners?country=Austria');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonFragment(['country' => 'Austria']);
    }

    public function test_can_filter_active_partners(): void
    {
        Partner::factory()->create(['name' => 'Active Partner', 'is_active' => true]);
        Partner::factory()->create(['name' => 'Inactive Partner', 'is_active' => false]);

        $response = $this->getJson('/api/partners?is_active=true');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonFragment(['name' => 'Active Partner']);
        $response->assertJsonMissing(['name' => 'Inactive Partner']);
    }

    public function test_can_search_partner_by_name(): void
    {
        Partner::factory()->create(['name' => 'UniqueName International']);
        Partner::factory()->create(['name' => 'Common Company']);

        $response = $this->getJson('/api/partners?search=UniqueName');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonFragment(['name' => 'UniqueName International']);
    }

    public function test_can_search_partner_by_contact_person(): void
    {
        Partner::factory()->create(['contact_person' => 'Kovács János']);
        Partner::factory()->create(['contact_person' => 'Szabó Péter']);

        $response = $this->getJson('/api/partners?search=Kovács');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonFragment(['contact_person' => 'Kovács János']);
    }

    public function test_can_search_partner_by_email(): void
    {
        Partner::factory()->create(['email' => 'unique@test.hu']);
        Partner::factory()->create(['email' => 'other@test.hu']);
        $response = $this->getJson('/api/partners?search=unique');
        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonFragment(['email' => 'unique@test.hu']);
    }

    public function test_can_search_partner_by_city(): void
    {
        Partner::factory()->create(['city' => 'Budapest']);
        Partner::factory()->create(['city' => 'Debrecen']);

        $response = $this->getJson('/api/partners?search=Budapest');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonFragment(['city' => 'Budapest']);
    }

    public function test_can_filter_supplier_in_austria(): void
    {
        Partner::factory()->create(['type' => 'supplier', 'country' => 'Austria']);
        Partner::factory()->create(['type' => 'customer', 'country' => 'Austria']);
        $response = $this->getJson('/api/partners?type=supplier&country=Austria');
        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
    }

    public function test_manager_can_list_partners(): void
    {
        Partner::factory()->create();

        $manager = User::factory()->create([
            'role' => 'manager',
        ]);

        $response = $this->actingAs($manager, 'sanctum')
            ->getJson('/api/partners');

        $response->assertStatus(200);
    }

    public function test_warehouse_manager_can_list_partners(): void
    {
        Partner::factory()->create();

        $warehouseManager = User::factory()->create([
            'role' => 'warehouse_manager',
        ]);

        $response = $this->actingAs($warehouseManager, 'sanctum')
            ->getJson('/api/partners');

        $response->assertStatus(200);
    }

    public function test_manager_can_create_partner(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $response = $this->actingAs($manager, 'sanctum')->postJson('/api/partners', $this->validPartnerData());
        $response->assertStatus(201);
    }

    public function test_manager_can_update_partner(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $partner = Partner::factory()->create();

        $response = $this->actingAs($manager, 'sanctum')->putJson(
            "/api/partners/{$partner->id}",
            $this->validPartnerData(['type' => $partner->type])
        );

        $response->assertStatus(200);
    }

    public function test_warehouse_manager_cannot_create_partner(): void
    {
        $warehouseManager = User::factory()->create(['role' => 'warehouse_manager']);
        $response = $this->actingAs($warehouseManager, 'sanctum')->postJson('/api/partners', $this->validPartnerData());
        $response->assertStatus(403);
    }


    public function test_manager_cannot_delete_partner(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $partner = Partner::factory()->create();

        $response = $this->actingAs($manager, 'sanctum')->deleteJson("/api/partners/{$partner->id}");

        $response->assertStatus(403);
    }

    public function test_warehouse_manager_cannot_update_partner(): void
    {
        $warehouseManager = User::factory()->create(['role' => 'warehouse_manager']);
        $partner = Partner::factory()->create();

        $response = $this->actingAs($warehouseManager, 'sanctum')->putJson("/api/partners/{$partner->id}", [
            'name' => 'WH Manager Edit Attempt',
            'type' => $partner->type,
            'email' => 'wh_edit@partner.hu',
            'is_active' => true,
        ]);

        $response->assertStatus(403);
    }

    public function test_warehouse_manager_cannot_delete_partner(): void
    {
        $warehouseManager = User::factory()->create(['role' => 'warehouse_manager']);
        $partner = Partner::factory()->create();

        $response = $this->actingAs($warehouseManager, 'sanctum')->deleteJson("/api/partners/{$partner->id}");

        $response->assertStatus(403);
    }
    public function test_cannot_update_partner_with_other_partners_tax_number(): void
    {
        Partner::factory()->create(['email' => 'first@test.hu', 'tax_number' => 'HU11111111']);
        $partner = Partner::factory()->create();

        $response = $this->putJson("/api/partners/{$partner->id}", $this->validPartnerData([
            'tax_number' => 'HU11111111',
        ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['tax_number']);
    }
    public function test_can_filter_inactive_partners(): void
    {
        Partner::factory()->create(['name' => 'Active Partner', 'is_active' => true]);
        Partner::factory()->create(['name' => 'Inactive Partner', 'is_active' => false]);

        $response = $this->getJson('/api/partners?is_active=false');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonFragment(['name' => 'Inactive Partner']);
        $response->assertJsonMissing(['name' => 'Active Partner']);
    }

    public function test_cannot_filter_partners_with_invalid_is_active_value(): void
    {
        $response = $this->getJson('/api/partners?is_active=maybe');

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['is_active']);
    }

    public function test_cannot_filter_partners_with_invalid_type(): void
    {
        $response = $this->getJson('/api/partners?type=both');

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['type']);
    }

    public function test_cannot_list_partners_with_invalid_per_page(): void
    {
        $response = $this->getJson('/api/partners?per_page=7');

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['per_page']);
    }

    public function test_cannot_sort_partners_by_invalid_field(): void
    {
        $response = $this->getJson('/api/partners?sort_by=password');

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['sort_by']);
    }
}
