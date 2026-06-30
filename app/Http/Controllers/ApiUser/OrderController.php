<?php

namespace App\Http\Controllers\ApiUser;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $orders = Order::query()
            ->where('user_id', $user->id)
            ->with('items.product')
            ->orderByDesc('id')
            ->get();

        return response()->json(['data' => $orders]);
    }

    public function show(Request $request, $id)
    {
        $user = $request->user();

        $order = Order::query()
            ->where('user_id', $user->id)
            ->with('items.product')
            ->findOrFail($id);

        return response()->json(['data' => $order]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string'],
            'phone' => ['required', 'string', 'max:255'],
            'payment_method' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        $cartItems = Cart::query()
            ->where('user_id', $user->id)
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'Your cart is empty'], 422);
        }

        $totalAmount = 0;
        foreach ($cartItems as $item) {
            if (!$item->product || !$item->product->status) {
                return response()->json(['message' => 'A product in your cart is no longer available'], 422);
            }
            $totalAmount += $item->product->price * $item->quantity;
        }

        $orderNumber = 'ORD-' . strtoupper(Str::random(10));

        $order = DB::transaction(function () use ($validated, $user, $orderNumber, $cartItems, $totalAmount) {
            $orderRecord = Order::create([
                'user_id' => $user->id,
                'order_number' => $orderNumber,
                'total_amount' => $totalAmount,
                'status' => 'Pending',
                'customer_name' => $validated['customer_name'] ?? null,
                'customer_email' => $validated['customer_email'] ?? null,
                'address' => $validated['address'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'payment_method' => $validated['payment_method'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($cartItems as $item) {
                $item->load('product');
                OrderItem::create([
                    'order_id' => $orderRecord->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);
            }

            Cart::where('user_id', $user->id)->delete();

            return $orderRecord->load('items.product');
        });

        return response()->json(['data' => $order], 201);
    }
}
