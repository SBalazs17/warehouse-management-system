<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWarehouseRequest;
use App\Http\Requests\UpdateWarehouseRequest;
use App\Http\Resources\WarehouseResource;
use App\Models\ActivityLog;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return WarehouseResource::collection(Warehouse::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWarehouseRequest $request)
    {
        $data = $request->validated();

        $warehouse = Warehouse::create($data);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'warehouse_id' => $warehouse->id,
            'action' => 'created',
            'model_type' => 'Warehouse',
            'model_id' => $warehouse->id,
            'new_values' => $data,
            'description' => 'Created warehouse: ' . $warehouse->name,
        ]);

        return new WarehouseResource($warehouse);
    }

    /**
     * Display the specified resource.
     */
    public function show(Warehouse $warehouse)
    {
        return new WarehouseResource($warehouse->load('locations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateWarehouseRequest $request, Warehouse $warehouse)
    {
        $data = $request->validated();
        $oldValues = $warehouse->only(['name', 'address']);

        $warehouse->update($data);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'warehouse_id' => $warehouse->id,
            'action' => 'updated',
            'model_type' => 'Warehouse',
            'model_id' => $warehouse->id,
            'old_values' => $oldValues,
            'new_values' => $data,
            'description' => 'Updated warehouse: ' . $warehouse->name,
        ]);

        return new WarehouseResource($warehouse);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Warehouse $warehouse)
    {
        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'deleted',
            'model_type' => 'Warehouse',
            'model_id' => $warehouse->id,
            'old_values' => $warehouse->only(['name', 'address']),
            'description' => 'Deleted warehouse: ' . $warehouse->name,
        ]);

        $warehouse->delete();

        return response()->json(null, 204);
    }

    public function capacity(Warehouse $warehouse)
    {
        $zones = $warehouse->locations()->get()->groupBy('zone');

        $stats = [];

        foreach ($zones as $zone => $locations) {
            $total = $locations->count();
            $occupied = $locations->where('is_occupied', true)->count();

            $stats[] = [
                'zone' => $zone,
                'total' => $total,
                'occupied' => $occupied,
                'percent' => $total > 0 ? round($occupied / $total * 100) : 0,
            ];
        }

        return response()->json([
            'warehouse_id' => $warehouse->id,
            'zones' => $stats,
        ]);
    }
}
