<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderItemRequest;
use App\Http\Requests\UpdateOrderItemRequest;
use App\Http\Resources\OrderItemResource;
use App\Models\ActivityLog;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return OrderItemResource::collection(OrderItem::with(['product', 'order', 'inventory', 'complaints'])->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderItemRequest $request)
    {
        $data = $request->validated();

        $orderItem = DB::transaction(
            function () use ($data, $request) {

                $order = Order::findOrFail($data['order_id']);

                if ($order->status !== 'pending') {
                    abort(422, 'Order item can only be added to a pending order.');
                }

                $inventory = Inventory::query()
                    ->with('location')
                    ->where('product_id', $data['product_id'])
                    ->whereRaw(
                        'quantity - reserved_quantity >= ?',
                        [$data['quantity']]
                    )
                    ->lockForUpdate()
                    ->first();

                if (!$inventory) {
                    abort(422, 'Not enough available stock for this product.');
                }

                $inventory->increment(
                    'reserved_quantity',
                    $data['quantity']
                );

                $product = Product::findOrFail($data['product_id']);

                $orderItem = OrderItem::create([
                    'order_id' => $data['order_id'],
                    'product_id' => $data['product_id'],
                    'inventory_id' => $inventory->id,
                    'quantity' => $data['quantity'],
                    'unit_price' => $product->unit_price,
                ]);

                ActivityLog::create([
                    'user_id' => $request->user()?->id ?? 1,
                    'warehouse_id' =>  $inventory->location->warehouse_id,
                    'action' => 'created',
                    'model_type' => 'OrderItem',
                    'model_id' => $orderItem->id,
                    'old_values' => null,
                    'new_values' => $orderItem->toArray(),
                    'description' => 'Created order item #' . $orderItem->id .
                        ' for Order #' . $orderItem->order_id .
                        ' (Product ID: ' . $orderItem->product_id .
                        ', Quantity: ' . $orderItem->quantity . ')',
                ]);

                return $orderItem;
            }
        );
        return new OrderItemResource($orderItem->load(['product', 'order', 'inventory']));
    }

    /**
     * Display the specified resource.
     */
    public function show(OrderItem $orderItem)
    {
        return new OrderItemResource($orderItem->load(['product', 'order', 'inventory', 'complaints']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrderItemRequest $request, OrderItem $orderItem)
    {
        $oldValues = $orderItem->toArray();
        $data = $request->validated();

        $orderItem = DB::transaction(
            function () use ($data, $request, $orderItem, $oldValues) {

                $order = Order::query()
                    ->whereKey($orderItem->order_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($order->status !== 'pending') {
                    abort(422, 'Order item can only be modified while the order is pending.');
                }

                if (array_key_exists('quantity', $data)) {
                    $oldQuantity = $orderItem->quantity;
                    $newQuantity = $data['quantity'];
                    $difference = $newQuantity - $oldQuantity;

                    if ($difference > 0) {
                        $inventory = Inventory::query()
                            ->whereKey($orderItem->inventory_id)
                            ->whereRaw(
                                'quantity - reserved_quantity >= ?',
                                [$difference]
                            )
                            ->lockForUpdate()
                            ->first();
                        if (!$inventory) {
                            abort(422, 'Not enough available stock for this quantity increase.');
                        }

                        $inventory->increment('reserved_quantity', $difference);
                    } elseif ($difference < 0) {
                        $inventory = Inventory::query()
                            ->whereKey($orderItem->inventory_id)
                            ->lockForUpdate()
                            ->firstOrFail();

                        $inventory->decrement('reserved_quantity', abs($difference));
                    }
                }

                $orderItem->update($data);

                $inventory = $orderItem->inventory()->with('location')->first();

                ActivityLog::create([
                    'user_id' => $request->user()->id,
                    'warehouse_id' => $inventory?->location?->warehouse_id,
                    'action' => 'updated',
                    'model_type' => 'OrderItem',
                    'model_id' => $orderItem->id,
                    'old_values' => $oldValues,
                    'new_values' => $orderItem->toArray(),
                    'description' =>  'Updated order item #' . $orderItem->id .
                        ' (Quantity: ' . $orderItem->quantity . ')',
                ]);
                return $orderItem;
            }
        );
        return new OrderItemResource($orderItem->load(['product', 'order', 'inventory']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, OrderItem $orderItem)
    {
        $oldValues = $orderItem->toArray();

        DB::transaction(function () use ($request, $orderItem, $oldValues) {
            $order = Order::query()
                ->whereKey($orderItem->order_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status !== 'pending') {
                abort(422, 'Order item can only be removed while the order is pending.');
            }

            $inventory = Inventory::query()
                ->whereKey($orderItem->inventory_id)
                ->lockForUpdate()
                ->firstOrFail();

            $inventory->decrement('reserved_quantity', $orderItem->quantity);

            $orderItem->delete();

            ActivityLog::create([
                'user_id' => $request->user()->id,
                'warehouse_id' => $inventory->location?->warehouse_id,
                'action' => 'deleted',
                'model_type' => 'OrderItem',
                'model_id' => $orderItem->id,
                'old_values' => $oldValues,
                'new_values' => null,
                'description' => 'Deleted order item #' . $orderItem->id .
                    ' from Order #' . $orderItem->order_id .
                    ' (Released quantity: ' . $orderItem->quantity . ')',
            ]);

            if ($order->orderItems()->count() === 0) {
                $orderOldValues = $order->toArray();
                $order->delete();

                ActivityLog::create([
                    'user_id' => $request->user()->id,
                    'warehouse_id' => null,
                    'action' => 'deleted',
                    'model_type' => 'Order',
                    'model_id' => $order->id,
                    'old_values' => $orderOldValues,
                    'new_values' => null,
                    'description' => 'Deleted order #' . $order->id . ' (no remaining order items).',
                ]);
            }
        });

        return response()->noContent();
    }
}
