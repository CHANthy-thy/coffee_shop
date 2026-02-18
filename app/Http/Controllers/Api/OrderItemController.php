<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    public function index()
    {
        return response()->json(OrderItem::with(['order', 'product'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'size' => ['required', 'in:small,medium,large'],
            'qty' => ['nullable', 'integer', 'min:1'],
        ]);

        $item = OrderItem::create($data);

        return response()->json($item->load(['order', 'product']), 201);
    }

    public function show(int $orderId, int $productId, string $size)
    {
        $item = OrderItem::where('order_id', $orderId)
            ->where('product_id', $productId)
            ->where('size', $size)
            ->firstOrFail();

        return response()->json($item->load(['order', 'product']));
    }

    public function update(Request $request, int $orderId, int $productId, string $size)
    {
        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $item = OrderItem::where('order_id', $orderId)
            ->where('product_id', $productId)
            ->where('size', $size)
            ->firstOrFail();

        $item->update($data);

        return response()->json($item->load(['order', 'product']));
    }

    public function destroy(int $orderId, int $productId, string $size)
    {
        $item = OrderItem::where('order_id', $orderId)
            ->where('product_id', $productId)
            ->where('size', $size)
            ->firstOrFail();

        $item->delete();

        return response()->noContent();
    }
}
