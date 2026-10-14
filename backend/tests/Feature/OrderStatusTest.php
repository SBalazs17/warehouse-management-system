<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Location;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Partner;
use App\Models\Product;
use App\Models\ShippingDetail;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OrderStatusTest extends TestCase
{
    use RefreshDatabase;

    private Warehouse $warehouse;
    private User $worker;
    private User $warehouseManager;
    private Product $product;
    private Inventory $inventory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->warehouse = Warehouse::create([
            'name' => 'Central Warehouse',
            'address' => 'Test street 1.',
        ]);

        $location = Location::create([
            'warehouse_id' => $this->warehouse->id,
            'zone' => 'A',
            'code' => 'A-1-1',
            'is_occupied' => false,
        ]);

        $this->worker = User::create([
            'name' => 'Worker User',
            'email' => 'worker@example.com',
            'password' => Hash::make('password123'),
            'role' => 'worker',
            'warehouse_id' => $this->warehouse->id,
        ]);

        $this->warehouseManager = User::create([
            'name' => 'Warehouse Manager User',
            'email' => 'wm@example.com',
            'password' => Hash::make('password123'),
            'role' => 'warehouse_manager',
            'warehouse_id' => $this->warehouse->id,
        ]);

        $category = Category::factory()->create();

        $this->product = Product::factory()->create([
            'category_id' => $category->id,
        ]);

        $this->inventory = Inventory::create([
            'product_id' => $this->product->id,
            'warehouse_id' => $this->warehouse->id,
            'location_id' => $location->id,
            'quantity' => 100,
            'reserved_quantity' => 10,
        ]);
    }

    private function makeOrder(string $status, int $quantity = 10, bool $withShipping = true): Order
    {
        $partner = Partner::factory()->create(['type' => 'customer']);

        $order = Order::create([
            'partner_id' => $partner->id,
            'user_id' => $this->worker->id,
            'status' => $status,
            'expected_date' => now()->addDays(3)->toDateString(),
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $this->product->id,
            'inventory_id' => $this->inventory->id,
            'quantity' => $quantity,
            'unit_price' => 100,
        ]);

        if ($withShipping) {
            ShippingDetail::factory()->create([
                'order_id' => $order->id,
            ]);
        }

        return $order->fresh();
    }

    private function makeSecondBin(int $quantity, int $reserved): Inventory
    {
        $location = Location::create([
            'warehouse_id' => $this->warehouse->id,
            'zone' => 'A',
            'code' => 'A-1-2',
            'is_occupied' => false,
        ]);

        return Inventory::create([
            'product_id' => $this->product->id,
            'warehouse_id' => $this->warehouse->id,
            'location_id' => $location->id,
            'quantity' => $quantity,
            'reserved_quantity' => $reserved,
        ]);
    }

    public function test_worker_can_start_picking_a_confirmed_order(): void
    {
        $order = $this->makeOrder('confirmed');

        $this->actingAs($this->worker)
            ->patchJson('/api/orders/' . $order->id . '/status', ['status' => 'picking'])
            ->assertOk();

        $this->assertSame('picking', $order->fresh()->status);
    }

    public function test_picking_cannot_start_without_shipping_details(): void
    {
        $order = $this->makeOrder('confirmed', 10, false);

        $this->actingAs($this->worker)
            ->patchJson('/api/orders/' . $order->id . '/status', ['status' => 'picking'])
            ->assertStatus(422);

        $this->assertSame('confirmed', $order->fresh()->status);
    }

    public function test_done_order_cannot_be_changed(): void
    {
        $order = $this->makeOrder('done');

        $this->actingAs($this->worker)
            ->patchJson('/api/orders/' . $order->id . '/status', ['status' => 'picking'])
            ->assertStatus(422);
    }

    public function test_finishing_an_order_decreases_the_stock(): void
    {
        $order = $this->makeOrder('picking');

        $this->actingAs($this->worker)
            ->patchJson('/api/orders/' . $order->id . '/status', ['status' => 'done'])
            ->assertOk();

        $inventory = $this->inventory->fresh();

        $this->assertSame(90, $inventory->quantity);
        $this->assertSame(0, $inventory->reserved_quantity);
    }

    public function test_finishing_an_order_creates_an_outbound_movement(): void
    {
        $order = $this->makeOrder('picking');

        $this->actingAs($this->worker)
            ->patchJson('/api/orders/' . $order->id . '/status', ['status' => 'done'])
            ->assertOk();

        $movement = StockMovement::where('type', 'outbound')->first();

        $this->assertNotNull($movement);
        $this->assertSame($this->warehouse->id, $movement->source_warehouse_id);
        $this->assertDatabaseHas('stock_movement_items', [
            'stock_movement_id' => $movement->id,
            'product_id' => $this->product->id,
            'quantity' => 10,
        ]);
    }

    public function test_finishing_an_order_only_uses_the_reserved_bin(): void
    {
        $secondBin = $this->makeSecondBin(80, 0);
        $order = $this->makeOrder('picking', 150);

        $this->actingAs($this->worker)
            ->patchJson('/api/orders/' . $order->id . '/status', ['status' => 'done'])
            ->assertStatus(422);

        $this->assertSame(100, $this->inventory->fresh()->quantity);
        $this->assertSame(80, $secondBin->fresh()->quantity);
        $this->assertSame('picking', $order->fresh()->status);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_finishing_an_order_does_not_use_stock_reserved_for_other_orders(): void
    {
        $secondBin = $this->makeSecondBin(80, 60);
        $order = $this->makeOrder('picking', 150);

        $this->actingAs($this->worker)
            ->patchJson('/api/orders/' . $order->id . '/status', ['status' => 'done'])
            ->assertStatus(422);

        $this->assertSame(100, $this->inventory->fresh()->quantity);
        $this->assertSame(80, $secondBin->fresh()->quantity);
        $this->assertSame(60, $secondBin->fresh()->reserved_quantity);
    }

    public function test_order_cannot_be_finished_without_enough_stock_in_the_warehouse(): void
    {
        $order = $this->makeOrder('picking', 150);

        $this->actingAs($this->worker)
            ->patchJson('/api/orders/' . $order->id . '/status', ['status' => 'done'])
            ->assertStatus(422);

        $this->assertSame(100, $this->inventory->fresh()->quantity);
        $this->assertSame(10, $this->inventory->fresh()->reserved_quantity);
    }

    public function test_status_must_be_a_known_value(): void
    {
        $order = $this->makeOrder('confirmed');

        $this->actingAs($this->worker)
            ->patchJson('/api/orders/' . $order->id . '/status', ['status' => 'flying'])
            ->assertStatus(422);
    }

    public function test_status_change_is_written_to_the_activity_log(): void
    {
        $order = $this->makeOrder('confirmed');

        $this->actingAs($this->worker)
            ->patchJson('/api/orders/' . $order->id . '/status', ['status' => 'picking']);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->worker->id,
            'action' => 'updated',
            'model_type' => 'Order',
            'model_id' => $order->id,
        ]);
    }
}