<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\ActivityLog;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::with('parent', 'creates')->get();
        return CategoryResource::collection($categories);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = Auth::user()->id;
        $category = Category::create($data);
        ActivityLog::create([
                        'user_id' => $category->created_by,
                        'warehouse_id' => null,
                        'action' => 'created',
                        'model_type' => 'Category',
                        'model_id' => $category->id,
                        'new_values' => $data,
                        'description' => 'Created category: ' . $category->name,
                ]);

        return new CategoryResource($category->load('parent', 'creates'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return new CategoryResource($category->load('parent', 'creates'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $data = $request->validated();
        $data['created_by'] = Auth::user()->id;
        $oldValues = $category->toArray();
        $category->update($data);

        ActivityLog::create([
                        'user_id' => $category->created_by,
                        'warehouse_id' => null,
                        'action' => 'updated',
                        'model_type' => 'Category',
                        'model_id' => $category->id,
                        'old_values' => $oldValues,
                        'new_values' => $data,
                        'description' => 'Updated category: ' . $category->name,
                ]);

        return new CategoryResource($category->load('parent', 'creates'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $oldValues = $category->toArray();
        ActivityLog::create([
                        'user_id' => $category->created_by,
                        'warehouse_id' => null,
                        'action' => 'deleted',
                        'model_type' => 'Category',
                        'model_id' => $category->id,
                        'old_values' => $oldValues,
                        'description' => 'Deleted category: ' . $category->name,
        ]);
        return $category->delete()?response()->json([
                'message' => __('messages.deleted_successfully')
        ]): abort(500);
    }
}
