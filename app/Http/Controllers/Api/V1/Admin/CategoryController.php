<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Http\Resources\CategoryResource;

/**
 * @group admin endpoints for managing categories
 */
class CategoryController extends Controller
{
    /**
     * POST category
     *
     * Creates a new category
     *
     * @authenticated
     *
     * @response 200 shows the new category
     * @resposne 422
     */
    public function store(CategoryRequest $request)
    {
        $category = Category::create($request->validated());

        return new CategoryResource($category);
    }

    /**
     * PUT category
     *
     * Updates already existing category
     *
     * @authenticated
     *
     * @response 201
     * @response 422
     */
    public function update(Category $category, CategoryRequest $request)
    {
        $category->update($request->validated());

        return new CategoryResource($category);
    }

    /**
     * DELETE category
     *
     * Deletes already existing category
     *
     * @authenticated
     *
     * @resposne 200
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return response()->json([
            'message' => 'The category is deleted',
        ]);
    }
}
