<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('customer');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('orderNumber', 'like', "%{$search}%");
        }

        $orders = $query->get();

        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customerId' => 'required|exists:customers,id',
            'orderNumber' => 'required|string|unique:orders',
            'status' => 'required|in:CREATED,PAID,CANCELLED',
            'totalAmount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $order = Order::create($validated);

        return response()->json($order->load('customer'), 201);
    }

    public function show(Order $order)
    {
        return response()->json($order->load('customer'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'customerId' => 'sometimes|required|exists:customers,id',
            'orderNumber' => 'sometimes|required|string|unique:orders,orderNumber,'.$order->id,
            'status' => 'sometimes|required|in:CREATED,PAID,CANCELLED',
            'totalAmount' => 'sometimes|required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $order->update($validated);

        return response()->json($order->load('customer'));
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return response()->json(null, 204);
    }
}
