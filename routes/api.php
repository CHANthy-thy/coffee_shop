<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CoffeeTableController;
use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\Api\IngredientController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OrderItemController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\RecipeController;
use Illuminate\Support\Facades\Route;

Route::apiResource('categories', CategoryController::class);
Route::apiResource('products', ProductController::class);
Route::apiResource('tables', CoffeeTableController::class);
Route::apiResource('orders', OrderController::class);
Route::apiResource('ingredients', IngredientController::class);
Route::apiResource('expenses', ExpenseController::class);

Route::get('order-items', [OrderItemController::class, 'index']);
Route::post('order-items', [OrderItemController::class, 'store']);
Route::get('order-items/{orderId}/{productId}/{size}', [OrderItemController::class, 'show']);
Route::put('order-items/{orderId}/{productId}/{size}', [OrderItemController::class, 'update']);
Route::patch('order-items/{orderId}/{productId}/{size}', [OrderItemController::class, 'update']);
Route::delete('order-items/{orderId}/{productId}/{size}', [OrderItemController::class, 'destroy']);

Route::get('recipes', [RecipeController::class, 'index']);
Route::post('recipes', [RecipeController::class, 'store']);
Route::get('recipes/{productId}/{ingredientId}', [RecipeController::class, 'show']);
Route::put('recipes/{productId}/{ingredientId}', [RecipeController::class, 'update']);
Route::patch('recipes/{productId}/{ingredientId}', [RecipeController::class, 'update']);
Route::delete('recipes/{productId}/{ingredientId}', [RecipeController::class, 'destroy']);
