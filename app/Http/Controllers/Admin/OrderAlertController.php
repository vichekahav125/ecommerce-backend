<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderAlertController extends Controller
{
    public function index(Request $request)
    {
        $alerts = Order::query()
            ->with('user')
            ->orderByDesc('id')
            ->get()
            ->map(fn ($order) => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'user_name' => $order->user?->name,
                'user_email' => $order->user?->email,
                'total_amount' => (string) $order->total_amount,
                'status' => $order->status,
                'created_at' => optional($order->created_at)->toDateTimeString(),
            ])
            ->values();

        return response()->json(['data' => $alerts]);
    }

    public function show(Request $request, $id)
    {
        $order = Order::query()->with('user')->findOrFail($id);

        return response()->json([
            'data' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'user' => [
                    'name' => $order->user?->name,
                    'email' => $order->user?->email,
                ],
                'total_amount' => (string) $order->total_amount,
                'status' => $order->status,
                'created_at' => optional($order->created_at)->toDateTimeString(),
            ],
        ]);
    }
}
