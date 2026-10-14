<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\ActivityLog;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::with('category', 'inventories.location', 'inventories.warehouse');

        if($request->filled("sku"))
        {
            $query->where("sku", "LIKE", "%" . $request->query("sku") . "%");
        }

        if($request->filled("name"))
        {
            $query->where("name", "LIKE", "%" . $request->query("name") . "%");
        }

        if($request->filled("unit_price"))
        {
            $query->where("unit_price", "=", $request->query("unit_price"));
        }

        if($request->has("is_active"))
        {
            $query->where("is_active", "=", $request->boolean("is_active"));
        }

        if($request->filled("min_stock"))
        {
            $query->where("min_stock", "=", $request->query("min_stock"));
        }

        return ProductResource::collection($query->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();

        $product = Product::create($data);

        ActivityLog::create([
                        'user_id' => $request->user()->id,
                        'warehouse_id' => null,
                        'action' => 'created',
                        'model_type' => 'Product',
                        'model_id' => $product->id,
                        'new_values' => $data,
                        'description' => 'Created product: ' . $product->name,
                ]);

        return new ProductResource($product->load('category'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return new ProductResource($product->load('category', 'inventories.location', 'inventories.warehouse'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $oldValues = $product->toArray();
        $product->update($data);

        ActivityLog::create([
                        'user_id' => $request->user()->id,
                        'warehouse_id' => null,
                        'action' => 'deleted',
                        'model_type' => 'Product',
                        'model_id' => $product->id,
                        'old_values' => $oldValues,
                        'description' => 'Deleted product: ' . $product->name,
        ]);

        return new ProductResource($product->load('category'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,Product $product)
    {
        $oldValues = $product->toArray();
        ActivityLog::create([
                        'user_id' => $request->user()->id,
                        'warehouse_id' => null,
                        'action' => 'deleted',
                        'model_type' => 'Product',
                        'model_id' => $product->id,
                        'old_values' => $oldValues,
                        'description' => 'Deleted product: ' . $product->name,
        ]);
        return $product->delete()? response()->json([
                'message' => __('messages.deleted_successfully')
            ]) : abort(500);
    }
}
