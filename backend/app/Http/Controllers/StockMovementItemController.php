<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStockMovementItemRequest;
use App\Http\Requests\UpdateStockMovementItemRequest;
use App\Http\Resources\StockMovementItemResource;
use App\Models\StockMovementItem;

class StockMovementItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        return StockMovementItemResource::collection(StockMovementItem::with(['product', 'stockMovement'])->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStockMovementItemRequest $request)
    {
        $data = $request->validated();
        $stockMovementItem = StockMovementItem::create($data);
        return new StockMovementItemResource($stockMovementItem->load(['stockMovement', 'product']));
    }

    /**
     * Display the specified resource.
     */
    public function show(StockMovementItem $stockMovementItem)
    {
        return new StockMovementItemResource($stockMovementItem->load(['stockMovement', 'product']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStockMovementItemRequest $request, StockMovementItem $stockMovementItem)
    {
        $data = $request->validated();
        $stockMovementItem->update($data);
        return new StockMovementItemResource($stockMovementItem->load(['stockMovement', 'product']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockMovementItem $stockMovementItem)
    {
        return $stockMovementItem->delete() ? response()->noContent() : abort(500);
    }
}
