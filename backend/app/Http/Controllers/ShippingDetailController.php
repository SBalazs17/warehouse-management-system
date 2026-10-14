<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShippingDetailRequest;
use App\Http\Requests\UpdateShippingDetailRequest;
use App\Http\Resources\ShippingDetailResource;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\ShippingDetail;
use Illuminate\Http\Request;

class ShippingDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreShippingDetailRequest $request, Order $order)
    {
        if ($order->shippingDetail()->exists()) {
            abort(422, 'This order already has shipping details. Use update instead.');
        }

        $data = $request->validated();
        $data['order_id'] = $order->id;
        $shippingDetail = ShippingDetail::create($data);

        ActivityLog::create([
            'user_id' => $request->user()?->id ?? 1,
            'warehouse_id' => null,
            'action' => 'created',
            'model_type' => 'ShippingDetail',
            'model_id' => $shippingDetail->id,
            'old_values' => null,
            'new_values' => $data,
            'description' => 'Created shipping details for order ORD-' . $shippingDetail->order_id,
        ]);

        return new ShippingDetailResource($shippingDetail);
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $shippingDetail = $order->shippingDetail()->firstOrFail();

        return new ShippingDetailResource($shippingDetail);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateShippingDetailRequest $request, Order $order)
    {
        $shippingDetail = $order->shippingDetail()->firstOrFail();
        $data = $request->validated();
        $oldValues = $shippingDetail->toArray();
        $shippingDetail->update($data);

        ActivityLog::create([
            'user_id' => $request->user()?->id ?? 1,
            'warehouse_id' => null,
            'action' => 'updated',
            'model_type' => 'ShippingDetail',
            'model_id' => $shippingDetail->id,
            'old_values' => $oldValues,
            'new_values' => $data,
            'description' => 'Updated shipping details for order ORD-' . $shippingDetail->order_id,
        ]);

        return new ShippingDetailResource($shippingDetail);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Order $order)
    {
        $shippingDetail = $order->shippingDetail()->firstOrFail();
        $oldValues = $shippingDetail->toArray();
        $shippingDetail->delete();

        ActivityLog::create([
            'user_id' => $request->user()?->id ?? 1,
            'warehouse_id' => null,
            'action' => 'deleted',
            'model_type' => 'ShippingDetail',
            'model_id' => $shippingDetail->id,
            'old_values' => $oldValues,
            'new_values' => null,
            'description' => 'Deleted shipping details for order ORD-' . $order->id,
        ]);

        return response()->noContent();
    }
}
