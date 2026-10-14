<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStockMovementRequest;
use App\Http\Requests\UpdateStockMovementRequest;
use App\Http\Resources\StockMovementResource;
use App\Models\ActivityLog;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with(['user', 'partner', 'sourceWarehouse', 'targetWarehouse', 'items.product'])
            ->withCount('items');

        if ($request->filled('type')) {
            $query->where('stock_movements.type', '=', $request->query('type'));
        }

        if ($request->filled('source_warehouse_id')) {
            $query->where('source_warehouse_id', '=', $request->query('source_warehouse_id'));
        }

        if ($request->filled('target_warehouse_id')) {
            $query->where('target_warehouse_id', '=', $request->query('target_warehouse_id'));
        }

        if ($request->filled('partner_id')) {
            $query->where('partner_id', '=', $request->query('partner_id'));
        }

        if ($request->filled('search')) {
            $search = '%' . $request->query('search') . '%';
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', $search)
                    ->orWhere('stock_movements.type', 'like', $search);
            });
        }

        $allowedSortFields = ['reference_number', 'created_at', 'type', 'source_warehouse_id', 'target_warehouse_id', 'partner_name', 'items', 'created_by', 'total'];
        $sortField = $request->get('sort_by');
        if (!in_array($sortField, $allowedSortFields)) {
            $sortField = 'created_at';
        }

        $sortOrder = $request->get('sort', 'desc') === 'desc' ? 'desc' : 'asc';

        if ($sortField === 'partner_name') {
            $query->join('partners', 'stock_movements.partner_id', '=', 'partners.id')
                ->select('stock_movements.*')
                ->orderBy('partners.name', $sortOrder);
        } elseif ($sortField === 'created_by') {
            $query->join('users', 'stock_movements.user_id', '=', 'users.id')
                ->select('stock_movements.*')
                ->orderBy('users.name', $sortOrder);
        } elseif ($sortField === 'items') {
            $query->orderBy('items_count', $sortOrder);
        } elseif ($sortField !== 'total') {
            $query->orderBy('stock_movements.' . $sortField, $sortOrder);
        }

        $movements = $query->get();

        if ($sortField === 'total') {
            $movements = $movements->sortBy(function ($movement) {
                return $movement->items->sum(fn($item) => $item->quantity * $item->unit_price);
            }, SORT_REGULAR, $sortOrder === 'desc')->values();
        }

        return StockMovementResource::collection($movements);
    }

    public function store(StoreStockMovementRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::user()->id;

        $stockMovement = StockMovement::create($data);

        ActivityLog::create([
            'user_id' => $request->user()?->id ?? 1,
            'warehouse_id' => $stockMovement->source_warehouse_id ?? $stockMovement->target_warehouse_id,
            'action' => 'created',
            'model_type' => 'StockMovement',
            'model_id' => $stockMovement->id,
            'old_values' => null,
            'new_values' => $data,
            'description' => 'Updated stock movement #' . $stockMovement->id . ' (Ref: ' . $stockMovement->reference_number . ')',
        ]);

        return new StockMovementResource($stockMovement->load(['user', 'partner', 'sourceWarehouse', 'targetWarehouse', 'items.product']));
    }

    /**
     * Display the specified resource.
     */
    public function show(StockMovement $stockMovement)
    {
        return new StockMovementResource($stockMovement->load(['user', 'partner', 'sourceWarehouse', 'targetWarehouse', 'items.product']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStockMovementRequest $request, StockMovement $stockMovement)
    {
        $oldValues = $stockMovement->toArray();
        $data = $request->validated();
        $stockMovement->update($data);

        ActivityLog::create([
            'user_id' => $request->user()?->id ?? 1,
            'warehouse_id' => $stockMovement->source_warehouse_id ?? $stockMovement->target_warehouse_id,
            'action' => 'updated',
            'model_type' => 'StockMovement',
            'model_id' => $stockMovement->id,
            'old_values' => $oldValues,
            'new_values' => $data,
            'description' => 'Updated stock movement #' . $stockMovement->id . ' (Ref: ' . $stockMovement->reference_number . ')',
        ]);

        return new StockMovementResource($stockMovement->load(['user', 'partner', 'sourceWarehouse', 'targetWarehouse', 'items.product']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, StockMovement $stockMovement): Response
    {
        $oldValues = $stockMovement->toArray();
        $stockMovement->delete();

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'warehouse_id' => $oldValues['source_warehouse_id'] ?? $oldValues['target_warehouse_id'],
            'action' => 'deleted',
            'model_type' => 'StockMovement',
            'model_id' => $stockMovement->id,
            'old_values' => $oldValues,
            'new_values' => null,
            'description' => 'Deleted stock movement #' . $stockMovement->id . ' (Ref: ' . ($oldValues['reference_number'] ?? 'N/A') . ')',
        ]);

        return response()->noContent();
    }
}
