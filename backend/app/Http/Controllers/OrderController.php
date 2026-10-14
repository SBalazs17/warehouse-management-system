<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Requests\UpdateStatusRequest;
use App\Http\Resources\OrderResource;
use App\Models\ActivityLog;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\StockMovementItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Order::with(['partner', 'user'])->withCount('orderItems')
            ->withSum('orderItems as total_quantity', 'quantity')->withSum('orderItems as total', DB::raw('quantity * unit_price'));

        if ($request->filled('partner_id')) {
            $query->where('partner_id', '=', $request->query('partner_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', '=', $request->query('status'));
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', '=', $request->query('user_id'));
        }

        if ($request->filled('expected_date_from')) {
            $query->whereDate('expected_date', '>=', $request->query('expected_date_from'));
        }

        if ($request->filled('search')) {
            $search = '%' . $request->query('search') . '%';

            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', $search)
                    ->orWhere(DB::raw("CONCAT('ORD-', id)"), 'like', $search)
                    ->orWhereHas('partner', function ($partnerQuery) use ($search) {
                        $partnerQuery->where('name', 'like', $search);
                    });
            });
        }

        $allowedSortFields = ['id', 'partner_name', 'items', 'quantity', 'status', 'total', 'expected_date', 'created_by', 'created_at'];
        $sortField = $request->get('sort_by');
        if (!in_array($sortField, $allowedSortFields)) {
            $sortField = 'created_at';
        }

        $sortOrder = $request->get('sort', 'desc') === 'desc' ? 'desc' : 'asc';

        if ($sortField === 'partner_name') {
            $query->join('partners', 'orders.partner_id', '=', 'partners.id')
                ->orderBy('partners.name', $sortOrder);
        } elseif ($sortField === 'created_by') {
            $query->join('users', 'orders.user_id', '=', 'users.id')
                ->orderBy('users.name', $sortOrder);
        } elseif ($sortField === 'items') {
            $query->orderBy('order_items_count', $sortOrder);
        } elseif ($sortField === 'quantity') {
            $query->orderBy('total_quantity', $sortOrder);
        } else {
            $query->orderBy($sortField, $sortOrder);
        }
        return OrderResource::collection($query->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderRequest $request)
    {
        $data = $request->validated();
        $items = $data['items'];
        unset($data['items']);

        $data['user_id'] = $request->user()?->id ?? 1;
        $data['status'] = 'pending';

        $order = DB::transaction(function () use ($data, $items, $request) {
            $order = Order::create($data);

            foreach ($items as $item) {
                $product = Product::findOrFail($item['product_id']);

                $inventory = Inventory::query()
                    ->where('product_id', $item['product_id'])
                    ->whereRaw('quantity - reserved_quantity >= ?', [$item['quantity']])
                    ->lockForUpdate()
                    ->first();

                if (!$inventory) {
                    $availableQuantity = (int) Inventory::query()
                        ->where('product_id', $item['product_id'])
                        ->lockForUpdate()
                        ->get()
                        ->sum(fn($inv) => max(0, $inv->quantity - $inv->reserved_quantity));

                    if ($availableQuantity <= 0) {
                        abort(422, "No stock available for \"{$product->name}\".");
                    }

                    abort(422, "Insufficient stock for \"{$product->name}\" (available: {$availableQuantity}).");
                }

                $inventory->increment('reserved_quantity', $item['quantity']);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'inventory_id' => $inventory->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->unit_price,
                ]);
            }

            ActivityLog::create([
                'user_id' => $request->user()?->id ?? 1,
                'warehouse_id' => null,
                'action' => 'created',
                'model_type' => 'Order',
                'model_id' => $order->id,
                'old_values' => null,
                'new_values' => $order->toArray(),
                'description' => 'Created order #' . $order->id . ' (Status: ' . $order->status . ')',
            ]);

            return $order;
        });

        return new OrderResource($order->load(['partner', 'user', 'orderItems.product']));
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        return new OrderResource($order->load(['partner', 'user', 'orderItems.product', 'orderItems.inventory.location', 'orderItems.inventory.warehouse', 'shippingDetail']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrderRequest $request, Order $order)
    {
        $oldValues = $order->toArray();
        $data = $request->validated();

        $order = DB::transaction(
            function () use ($request, $order, $data, $oldValues) {
                $oldStatus = $order->status;
                $newStatus = array_key_exists('status', $data)
                    ? $data['status']
                    : $oldStatus;

                if ($oldStatus !== 'pending' && (
                    (array_key_exists('partner_id', $data) && $data['partner_id'] != $order->partner_id)
                )) {
                    abort(422, 'Order details can only be modified while the order is pending.');
                }

                if (array_key_exists('status', $data) && $data['status'] !== $oldStatus) {

                    if (in_array($oldStatus, ['done', 'cancelled'])) {
                        abort(422, 'Order status cannot be changed anymore.');
                    }

                    if ($oldStatus === 'pending' && !in_array($newStatus, ['confirmed', 'cancelled'])) {
                        abort(422, 'Invalid order status transition.');
                    }

                    if ($oldStatus === 'confirmed' && !in_array($newStatus, ['picking', 'cancelled'])) {
                        abort(422, 'Invalid order status transition.');
                    }

                    if ($oldStatus === 'picking' && !in_array($newStatus, ['done', 'confirmed'])) {
                        abort(422, 'Invalid order status transition.');
                    }

                    if ($newStatus === 'picking' && !$order->shippingDetail()->exists()) {
                        abort(422, 'Cannot start picking: order has no shipping details yet.');
                    }
                }

                if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
                    $order->load('orderItems');
                    foreach ($order->orderItems as $orderItem) {
                        $inventory = Inventory::query()
                            ->whereKey($orderItem->inventory_id)
                            ->lockForUpdate()
                            ->first();

                        if ($inventory) {
                            $inventory->decrement(
                                'reserved_quantity',
                                $orderItem->quantity
                            );
                        }
                    }
                }

                if ($newStatus === 'done' && $oldStatus !== 'done') {
                    $order->load('orderItems');

                    if ($order->orderItems->isEmpty()) {
                        abort(422, 'Cannot complete an order with no items.');
                    }
                    $firstInventory = Inventory::query()
                        ->whereKey($order->orderItems->first()->inventory_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    do {
                        $referenceNumber = 'OUT-' . random_int(1000, 9999);
                    } while (StockMovement::where('reference_number', $referenceNumber)->exists());

                    $stockMovement = StockMovement::create([
                        'partner_id' => $order->partner_id,
                        'user_id' => $request->user()->id,
                        'source_warehouse_id' => $firstInventory->warehouse_id,
                        'target_warehouse_id' => null,
                        'reference_number' => $referenceNumber,
                        'type' => 'outbound',
                        'notes' => 'Outbound movement for Order #' . $order->id,
                    ]);

                    foreach ($order->orderItems as $orderItem) {
                        StockMovementItem::create([
                            'stock_movement_id' => $stockMovement->id,
                            'product_id' => $orderItem->product_id,
                            'quantity' => $orderItem->quantity,
                            'unit_price' => $orderItem->unit_price,
                        ]);
                        $remaining = $orderItem->quantity;

                        $reserved = Inventory::query()
                            ->whereKey($orderItem->inventory_id)
                            ->lockForUpdate()
                            ->firstOrFail();

                        $candidates = Inventory::query()
                            ->where('product_id', $orderItem->product_id)
                            ->where('warehouse_id', $reserved->warehouse_id)
                            ->orderByRaw('id = ? desc', [$reserved->id])
                            ->orderByDesc('quantity')
                            ->lockForUpdate()
                            ->get();

                        foreach ($candidates as $inventory) {
                            if ($remaining <= 0) {
                                break;
                            }

                            $take = min($remaining, $inventory->quantity);

                            if ($take <= 0) {
                                continue;
                            }

                            $releaseReserved = min($take, $inventory->reserved_quantity);

                            $inventory->decrement('quantity', $take);

                            if ($releaseReserved > 0) {
                                $inventory->decrement('reserved_quantity', $releaseReserved);
                            }

                            $remaining -= $take;
                        }

                        if ($remaining > 0) {
                            abort(422, 'Not enough inventory quantity in the warehouse.');
                        }
                    }
                }

                $order->update($data);

                ActivityLog::create([
                    'user_id' => $request->user()?->id ?? 1,
                    'warehouse_id' => null,
                    'action' => 'updated',
                    'model_type' => 'Order',
                    'model_id' => $order->id,
                    'old_values' => $oldValues,
                    'new_values' => $order->toArray(),
                    'description' => 'Updated order #' . $order->id .
                        ' (Status: ' . $order->status . ')',
                ]);
                return $order;
            }
        );

        return new OrderResource($order->load(['partner', 'user', 'orderItems.product']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Order $order)
    {
        $oldValues = $order->toArray();

        $order = DB::transaction(
            function () use ($request, $order, $oldValues) {

                if ($order->status !== 'pending') {
                    abort(422, 'Only pending orders can be deleted.');
                }

                $order->load('orderItems');

                foreach ($order->orderItems as $orderItem) {
                    $inventory = Inventory::query()
                        ->whereKey($orderItem->inventory_id)
                        ->lockForUpdate()
                        ->first();

                    if ($inventory) {
                        $inventory->decrement(
                            'reserved_quantity',
                            $orderItem->quantity
                        );
                    }
                }

                $order->orderItems()->delete();
                $order->delete();

                ActivityLog::create([
                    'user_id' => $request->user()->id,
                    'warehouse_id' => null,
                    'action' => 'deleted',
                    'model_type' => 'Order',
                    'model_id' => $order->id,
                    'old_values' => $oldValues,
                    'new_values' => null,
                    'description' => 'Deleted order ORD-' . $order->id,
                ]);
                return $order;
            }
        );
        return response()->noContent();
    }

    public function updateStatus(UpdateStatusRequest $request, Order $order)
    {
        $data = $request->validated();
        $user = $request->user();

        if ($user->role === 'worker' && $order->user_id !== $user->id) {
            abort(403, 'This order is not assigned to you.');
        }

        $order = DB::transaction(
            function () use ($request, $order, $data) {
                $oldValues = $order->toArray();
                $oldStatus = $order->status;
                $newStatus = $data['status'];

                if ($oldStatus !== $newStatus) {

                    if (in_array($oldStatus, ['done', 'cancelled'])) {
                        abort(422, 'Order status cannot be changed anymore.');
                    }

                    if ($oldStatus === 'pending' && !in_array($newStatus, ['confirmed', 'cancelled'])) {
                        abort(422, 'Invalid order status transition.');
                    }

                    if ($oldStatus === 'confirmed' && !in_array($newStatus, ['picking', 'cancelled'])) {
                        abort(422, 'Invalid order status transition.');
                    }

                    if ($oldStatus === 'picking' && !in_array($newStatus, ['done', 'confirmed'])) {
                        abort(422, 'Invalid order status transition.');
                    }

                    if ($newStatus === 'picking' && !$order->shippingDetail()->exists()) {
                        abort(422, 'Cannot start picking: order has no shipping details yet.');
                    }
                }

                if ($newStatus === 'cancelled') {
                    $order->load('orderItems');

                    foreach ($order->orderItems as $orderItem) {
                        $inventory = Inventory::query()
                            ->whereKey($orderItem->inventory_id)
                            ->lockForUpdate()
                            ->first();

                        if ($inventory) {
                            $inventory->decrement('reserved_quantity', $orderItem->quantity);
                        }
                    }
                }

                if ($newStatus === 'done') {
                    $order->load('orderItems');

                    if ($order->orderItems->isEmpty()) {
                        abort(422, 'Cannot complete an order with no items.');
                    }

                    $firstInventory  = Inventory::query()
                        ->whereKey($order->orderItems->first()->inventory_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    do {
                        $referenceNumber = 'OUT-' . random_int(1000, 9999);
                    } while (StockMovement::where('reference_number', $referenceNumber)->exists());

                    $stockMovement = StockMovement::create([
                        'partner_id' => $order->partner_id,
                        'user_id' => $request->user()->id,
                        'source_warehouse_id' => $firstInventory->warehouse_id,
                        'target_warehouse_id' => null,
                        'reference_number' => $referenceNumber,
                        'type' => 'outbound',
                        'notes' => 'Outbound movement for Order #' . $order->id,
                    ]);

                    foreach ($order->orderItems as $orderItem) {
                        StockMovementItem::create([
                            'stock_movement_id' => $stockMovement->id,
                            'product_id' => $orderItem->product_id,
                            'quantity' => $orderItem->quantity,
                            'unit_price' => $orderItem->unit_price,
                        ]);

                        $inventory = Inventory::query()
                            ->whereKey($orderItem->inventory_id)
                            ->lockForUpdate()
                            ->firstOrFail();

                        if ($inventory->quantity < $orderItem->quantity) {
                            abort(422, 'Not enough inventory quantity.');
                        }

                        if ($inventory->reserved_quantity < $orderItem->quantity) {
                            abort(422, 'Not enough reserved inventory quantity.');
                        }

                        $inventory->decrement('quantity', $orderItem->quantity);
                        $inventory->decrement('reserved_quantity', $orderItem->quantity);
                    }
                }

                $order->update([
                    'status' => $newStatus,
                    'notes' => $data['notes'] ?? $order->notes,
                ]);

                ActivityLog::create([
                    'user_id' => $request->user()?->id ?? 1,
                    'warehouse_id' => null,
                    'action' => 'updated',
                    'model_type' => 'Order',
                    'model_id' => $order->id,
                    'old_values' => $oldValues,
                    'new_values' => $order->toArray(),
                    'description' => 'Updated order #' . $order->id . ' (Status: ' . $order->status . ')',
                ]);

                return $order;
            }
        );

        return new OrderResource($order->load(['partner', 'user', 'orderItems.product']));
    }
}
