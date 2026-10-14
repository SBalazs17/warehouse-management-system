<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreComplaintRequest;
use App\Http\Requests\UpdateComplaintRequest;
use App\Http\Resources\ComplaintResource;
use App\Models\ActivityLog;
use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Complaint::with(['partner', 'order', 'orderItem.product', 'user']);

        if ($request->filled('partner_id')) {
            $query->where('partner_id', '=', $request->query('partner_id'));
        }

        if ($request->filled('order_id')) {
            $query->where('order_id', '=', $request->query('order_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', '=', $request->query('status'));
        }

        if ($request->filled('type')) {
            $query->where('type', '=', $request->query('type'));
        }

        if ($request->filled('search')) {
            $search = '%' . $request->query('search') . '%';

            $query->whereAny(
                ['subject', 'description'],
                'like',
                $search
            );
        }

        $sortOrder = $request->query('sort', 'desc') === 'asc'
            ? 'asc'
            : 'desc';

        $query->orderBy('created_at', $sortOrder);

        return ComplaintResource::collection($query->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreComplaintRequest $request)
    {
        $data = $request->validated();

        $data['user_id'] = $request->user()->id;
        $data['status'] = 'open';

        $complaint = Complaint::create($data);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'warehouse_id' => null,
            'action' => 'created',
            'model_type' => 'Complaint',
            'model_id' => $complaint->id,
            'old_values' => null,
            'new_values' => $complaint->toArray(),
            'description' => 'Created complaint #' . $complaint->id .
                ': ' . $complaint->subject,
        ]);
        return new ComplaintResource($complaint->load(['partner', 'order', 'orderItem.product', 'user']));
    }

    /**
     * Display the specified resource.
     */
    public function show(Complaint $complaint)
    {
        return new ComplaintResource($complaint->load(['partner', 'order', 'orderItem.product', 'user']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateComplaintRequest $request, Complaint $complaint)
    {
        $oldValues = $complaint->toArray();
        $data = $request->validated();

        $complaint->update($data);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'warehouse_id' => null,
            'action' => 'updated',
            'model_type' => 'Complaint',
            'model_id' => $complaint->id,
            'old_values' => $oldValues,
            'new_values' => $complaint->toArray(),
            'description' => 'Updated complaint #' . $complaint->id .
                ' (Status: ' . $complaint->status . ')',
        ]);

        return new ComplaintResource($complaint->load(['partner', 'order', 'orderItem.product', 'user']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Complaint $complaint)
    {
        $oldValues = $complaint->toArray();

        $complaint->delete();

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'warehouse_id' => null,
            'action' => 'deleted',
            'model_type' => 'Complaint',
            'model_id' => $complaint->id,
            'old_values' => $oldValues,
            'new_values' => null,
            'description' => 'Deleted complaint #' . $complaint->id,
        ]);

        return response()->noContent();
    }
}
