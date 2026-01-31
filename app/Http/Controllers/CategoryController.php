<?php

namespace App\Http\Controllers;

use App\Http\Resources\PostResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CategoryController extends Controller
{
    /**
     * List all categories
     */

    use TraitCategory;

    public function index()
    {
        $categories = PostResource::collection(Category::all());
        return $this->apiResponse($categories, 'Categories fetched successfully', 200);
    }

    /**
     * Show single category
     */
    public function show($id)
    {
        $category = Category::find($id);
        if ($category) {
            return $this->apiresponse(new PostResource($category), 'ok', 200);
        }
        return $this->apiresponse(null, 'not found', 401);
    }


    /**
     * Create a new category
     */
    public function store(Request $request)
    {
        // نستخدم try-catch بدل الـ global handler
        try {
            $validated = $request->validate(Category::rules());

            $validated['slug'] = Str::slug($validated['name']);

            $category = Category::create($validated);


            return $this->apiResponse(new PostResource($category), 'Category created successfully', 201);
        } catch (ValidationException $e) {

            return $this->apiResponse($e->errors(), 'Validation failed', 400);
        }
    }

    public function update(Request $request, $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return $this->apiresponse(null, 'not found', 401);
        }

        try {
            $validated = $request->validate(Category::rules($id));

            if (isset($validated['name'])) {
                $validated['slug'] = Str::slug($validated['name']);
            }

            $category->update($validated);
            return $this->apiResponse(new PostResource($category), 'Category updated successfully', 201);
        } catch (ValidationException $e) {


            return $this->apiResponse($e->errors(), 'Validation failed', 400);
        }
    }

    /**
     * Delete a category
     */
    public function destroy($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return $this->apiresponse(null, 'Category not found', 401);
        }

        $category->delete();
        return $this->apiresponse(null, 'Category deleted successfully', 200);
    }
}
