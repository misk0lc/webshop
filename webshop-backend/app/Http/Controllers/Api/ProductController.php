<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Lista az összes termékről (kategóriával együtt)
     * GET /api/products
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Kategória szűrés
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // Ár szerinti szűrés
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->orderBy('created_at', 'desc')->get();
        return response()->json($products);
    }

    /**
     * Új termék létrehozása
     * POST /api/products
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'image_url' => 'nullable|string|max:500',
        ]);

        $product = Product::create($validated);

        return response()->json([
            'message' => 'Termék sikeresen létrehozva.',
            'product' => $product->load('category'),
        ], 201);
    }

    /**
     * Egy termék részletei
     * GET /api/products/{id}
     */
    public function show(string $id)
    {
        $product = Product::with('category')->findOrFail($id);
        return response()->json($product);
    }

    /**
     * Termék frissítése
     * PUT /api/products/{id}
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'image_url' => 'nullable|string|max:500',
        ]);

        $product->update($validated);

        return response()->json([
            'message' => 'Termék sikeresen frissítve.',
            'product' => $product->load('category'),
        ]);
    }

    /**
     * Termék törlése
     * DELETE /api/products/{id}
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json([
            'message' => 'Termék sikeresen törölve.',
        ]);
    }
}
