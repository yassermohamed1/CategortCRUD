<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    use TraitCategory;
    public function index()
    {
        $data = Product::with('category')->get();
        if ($data) {
            return $this->apiresponse($data, "All Products", 200);
        }
        return $this->apiresponse(null, "not found Products", 401);
    }

    // عرض منتج واحد
    public function show($id)
    {
        $data = Product::with('category')->find($id);
        if ($data) {
            return $this->apiresponse($data, "ok", 200);
        }
        return $this->apiresponse(null, "id not found", 401);
    }

    // إنشاء منتج جديد
    public function store(Request $request)
    {
        // نستخدم try-catch بدل الـ global handler
        try {
            $validated = $request->validate(Product::rules());

            $validated['slug'] = Str::slug($validated['name']);

            $product = Product::create($validated);

            return $this->apiresponse($product, "product created successfully", 201);
        } catch (ValidationException $e) {
            return $this->apiresponse($e->errors(), 'Validation failed', 422);
        }
    }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'product not found'], 404);
        }

        try {
            $validated = $request->validate(Product::rules($id));

            if (isset($validated['name'])) {
                $validated['slug'] = Str::slug($validated['name']);
            }

            $product->update($validated);

            return $this->apiresponse($product, "product updated successfully", 201);
        } catch (ValidationException $e) {
            return $this->apiresponse($e->errors(), 'Validation failed', 422);
        }
    }


    // حذف منتج
    public function destroy($id)
    {
        $product = Product::findOrFail($id)->delete();

        return $this->apiresponse(null, "'Product deleted successfully'", 201);
    }
}
