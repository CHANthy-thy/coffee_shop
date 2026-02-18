<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function index()
    {
        return response()->json(Recipe::with(['product', 'ingredient'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'ingredient_id' => ['required', 'integer', 'exists:ingredients,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        $recipe = Recipe::create($data);

        return response()->json($recipe->load(['product', 'ingredient']), 201);
    }

    public function show(int $productId, int $ingredientId)
    {
        $recipe = Recipe::where('product_id', $productId)
            ->where('ingredient_id', $ingredientId)
            ->firstOrFail();

        return response()->json($recipe->load(['product', 'ingredient']));
    }

    public function update(Request $request, int $productId, int $ingredientId)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        $recipe = Recipe::where('product_id', $productId)
            ->where('ingredient_id', $ingredientId)
            ->firstOrFail();

        $recipe->update($data);

        return response()->json($recipe->load(['product', 'ingredient']));
    }

    public function destroy(int $productId, int $ingredientId)
    {
        $recipe = Recipe::where('product_id', $productId)
            ->where('ingredient_id', $ingredientId)
            ->firstOrFail();

        $recipe->delete();

        return response()->noContent();
    }
}
