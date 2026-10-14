<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStockAlertRequest;
use App\Http\Requests\UpdateStockAlertRequest;
use App\Http\Resources\StockAlertResource;
use App\Models\ActivityLog;
use App\Models\StockAlert;
use Illuminate\Http\Request;

class StockAlertController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stockAlerts = StockAlert::with('product','warehouse')->get();
        return StockAlertResource::collection($stockAlerts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStockAlertRequest $request)
    {
        $data = $request->validated();

        $stockAlert = StockAlert::create($data);

        ActivityLog::create([
                        'user_id' => $request->user()->id,
                        'warehouse_id' => $stockAlert->warehouse_id,
                        'action' => 'created',
                        'model_type' => 'StockAlert',
                        'model_id' => $stockAlert->id,
                        'new_values' => $data,
                        'description' => 'Created stockAlert: ' . $stockAlert->name,
                ]);

        return new StockAlertResource($stockAlert->load('product','warehouse'));
    }

    /**
     * Display the specified resource.
     */
    public function show(StockAlert $stockAlert)
    {
        return new StockAlertResource($stockAlert->load('product','warehouse'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStockAlertRequest $request, StockAlert $stockAlert)
    {
        $data = $request->validated();
        $oldValues = $stockAlert->toArray();
        $stockAlert->update($data);

         ActivityLog::create([
                        'user_id' => $request->user()->id,
                        'warehouse_id' => $stockAlert->warehouse_id,
                        'action' => 'updated',
                        'model_type' => 'StockAlert',
                        'model_id' => $stockAlert->id,
                        'old_values' => $oldValues,
                        'new_values' => $data,
                        'description' => 'Updated stockAlert: ' . $stockAlert->name,
                ]);

        return new StockAlertResource($stockAlert->load('product', 'warehouse'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,StockAlert $stockAlert)
    {
         $oldValues = $stockAlert->toArray();
         ActivityLog::create([
                        'user_id' => $request->user()->id,
                        'warehouse_id' => $stockAlert->warehouse_id,
                        'action' => 'deleted',
                        'model_type' => 'StockAlert',
                        'model_id' => $stockAlert->id,
                        'old_values' => $oldValues,
                        'description' => 'Deleted stockAlert: ' . $stockAlert->name,
        ]);
        return $stockAlert->delete()? response()->json([
                'message' => __('messages.deleted_successfully')
            ]) :abort(500);
    }
}
