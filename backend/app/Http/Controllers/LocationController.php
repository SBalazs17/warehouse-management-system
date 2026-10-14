<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLocationRequest;
use App\Http\Requests\UpdateLocationRequest;
use App\Http\Resources\LocationResource;
use App\Models\ActivityLog;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Location::with('warehouse');

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->query('warehouse_id'));
        }

        if ($request->filled('zone')) {
            $query->where('zone', $request->query('zone'));
        }

        if ($request->filled('is_occupied')) {
            $query->where('is_occupied', $request->query('is_occupied'));
        }

        return LocationResource::collection($query->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLocationRequest $request)
    {
        $data = $request->validated();

        $location = Location::create($data);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'warehouse_id' => $location->warehouse_id,
            'action' => 'created',
            'model_type' => 'Location',
            'model_id' => $location->id,
            'new_values' => $data,
            'description' => 'Created location: ' . $location->code,
        ]);

        return new LocationResource($location->load('warehouse'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Location $location)
    {
        return new LocationResource($location->load('warehouse'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLocationRequest $request, Location $location)
    {
        $data = $request->validated();
        $oldValues = $location->only(['warehouse_id', 'zone', 'code', 'is_occupied']);

        $location->update($data);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'warehouse_id' => $location->warehouse_id,
            'action' => 'updated',
            'model_type' => 'Location',
            'model_id' => $location->id,
            'old_values' => $oldValues,
            'new_values' => $data,
            'description' => 'Updated location: ' . $location->code,
        ]);

        return new LocationResource($location->load('warehouse'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Location $location)
    {
        ActivityLog::create([
            'user_id' => $request->user()->id,
            'warehouse_id' => $location->warehouse_id,
            'action' => 'deleted',
            'model_type' => 'Location',
            'model_id' => $location->id,
            'old_values' => $location->only(['warehouse_id', 'zone', 'code', 'is_occupied']),
            'description' => 'Deleted location: ' . $location->code,
        ]);

        $location->delete();

        return response()->json(null, 204);
    }
}