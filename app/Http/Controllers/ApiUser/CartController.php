<?php

namespace App\Http\Controllers\ApiUser;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $items = Cart::query()
            ->where('user_id', $user->id)
            ->with('product')
            ->orderByDesc('id')
            ->get();

        // Flatten product fields for easier frontend consumption.
        $data = $items->map(function (Cart $item) {
            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'name' => $item->product?->name,
                'price' => $item->product?->price,
                'image' => $item->product?->image,
                'product' => $item->product,
            ];
        });

        return response()->json(['data' => $data]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $productId = (int) $validated['product_id'];
        $quantity = (int) ($validated['quantity'] ?? 1);

        $product = Product::query()->where('id', $productId)->where('status', true)->firstOrFail();

        $cart = Cart::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if ($cart) {
            $cart->quantity = max(1, $cart->quantity + $quantity);
            $cart->save();
        } else {
            $cart = Cart::create([
                'user_id' => $user->id,
                'product_id' => $productId,
                'quantity' => $quantity,
            ]);
        }

        $cart->load('product');

        return response()->json([
            'data' => [
                'id' => $cart->id,
                'product_id' => $cart->product_id,
                'quantity' => $cart->quantity,
                'name' => $cart->product?->name,
                'price' => $cart->product?->price,
                'image' => $cart->product?->image,
                'product' => $cart->product,
            ],
        ], 201);
    }

    public function update(Request $request, $productId)
    {
        $user = $request->user();

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = Cart::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->firstOrFail();

        $cart->quantity = (int) $validated['quantity'];
        $cart->save();
        $cart->load('product');

        return response()->json([
            'data' => [
                'id' => $cart->id,
                'product_id' => $cart->product_id,
                'quantity' => $cart->quantity,
                'name' => $cart->product?->name,
                'price' => $cart->product?->price,
                'image' => $cart->product?->image,
                'product' => $cart->product,
            ],
        ]);
    }

    public function destroy(Request $request, $productId)
    {
        $user = $request->user();

        $cart = Cart::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->firstOrFail();

        $cart->delete();

        return response()->json(['message' => 'Removed from cart']);
    }
}
