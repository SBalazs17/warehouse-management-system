<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInventoryRequest;
use App\Http\Requests\UpdateInventoryRequest;
use App\Http\Resources\InventoryResource;
use App\Models\ActivityLog;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inventories = Inventory::with('product', 'warehouse', 'location')->get();

        return InventoryResource::collection($inventories);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreInventoryRequest $request)
    {
        $data = $request->validated();

        $inventory = Inventory::create($data);

        ActivityLog::create([
                        'user_id' => $request->user()->id,
                        'warehouse_id' => $inventory->warehouse_id,
                        'action' => 'created',
                        'model_type' => 'Inventory',
                        'model_id' => $inventory->id,
                        'new_values' => $data,
                        'description' => 'Created inventory: ' . $inventory->quantity,
                ]);

        return new InventoryResource($inventory->load('product', 'warehouse', 'location'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Inventory $inventory)
    {
        return new InventoryResource($inventory->load('product', 'warehouse', 'location'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInventoryRequest $request, Inventory $inventory)
    {
        $data = $request->validated();
        $oldValues = $inventory->toArray();
        $inventory->update($data);

        ActivityLog::create([
                        'user_id' => $request->user()->id,
                        'warehouse_id' => $inventory->warehouse_id,
                        'action' => 'updated',
                        'model_type' => 'Inventory',
                        'model_id' => $inventory->id,
                        'old_values' => $oldValues,
                        'new_values' => $data,
                        'description' => 'Updated inventory: ' . $inventory->quantity,
                ]);

        return new InventoryResource($inventory->load('product', 'warehouse', 'location'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Inventory $inventory)
    {
        // 1. Mentjük a régi értékeket a loghoz
        $oldValues = $inventory->toArray();
        try {
            // Tranzakciót használunk, hogy ha a törlés elbukik, semmi se változzon
            return DB::transaction(function () use ($request, $inventory, $oldValues) {
            // 2. Megpróbáljuk törölni az inventory-t
            $inventory->delete();
            // 3. HA SIKERES a törlés, CSAK AKKOR hozzuk létre az activity logot
            ActivityLog::create([
                'user_id' => $request->user()->id,
                'warehouse_id' => $inventory->warehouse_id,
                'action' => 'deleted',
                'model_type' => 'Inventory',
                'model_id' => $inventory->id,
                'old_values' => $oldValues,
                'description' => 'Deleted inventory: ' . $inventory->quantity,
            ]);
            return response()->json([
                'status' => 'success',
                'message' => __('messages.deleted_successfully')
            ]);
        });
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return response()->json([
                    'status' => 'error',
                    'message' => __('messages.not_delete')
                    ], 422);
                    }
            return abort(500);
            }
        }
    }
