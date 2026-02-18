<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        return response()->json(
            Order::with(['table', 'orderItems.product'])->get()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'table_id' => ['required', 'integer', 'exists:tables,id'],
            'total_price' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', 'in:pending,paid,cancelled'],
            'payment_type' => ['nullable', 'in:cash,card,qr'],
            'created_at' => ['nullable', 'date'],
        ]);

        $order = Order::create($data);

        return response()->json($order->load('table'), 201);
    }

    public function show(Order $order)
    {
        return response()->json($order->load(['table', 'orderItems.product']));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'table_id' => ['sometimes', 'required', 'integer', 'exists:tables,id'],
            'total_price' => ['sometimes', 'numeric', 'min:0'],
            'status' => ['sometimes', 'in:pending,paid,cancelled'],
            'payment_type' => ['nullable', 'in:cash,card,qr'],
            'created_at' => ['sometimes', 'date'],
        ]);

        $order->update($data);

        return response()->json($order->load(['table', 'orderItems.product']));
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return response()->noContent();
    }
}
