<?php

namespace App\Http\Controllers\ApiUser;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $items = Wishlist::query()
            ->where('user_id', $user->id)
            ->with('product')
            ->orderByDesc('id')
            ->get();

        // Flatten product fields for easier frontend consumption.
        $data = $items->map(function (Wishlist $item) {
            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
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
        ]);

        $productId = (int) $validated['product_id'];

        $existing = Wishlist::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if ($existing) {
            return response()->json(['message' => 'Already in wishlist'], 200);
        }

        $wishlist = Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $productId,
        ]);

        $wishlist->load('product');

        return response()->json([
            'data' => [
                'id' => $wishlist->id,
                'product_id' => $wishlist->product_id,
                'name' => $wishlist->product?->name,
                'price' => $wishlist->product?->price,
                'image' => $wishlist->product?->image,
                'product' => $wishlist->product,
            ],
        ], 201);
    }

    public function destroy(Request $request, $productId)
    {
        $user = $request->user();

        $wishlist = Wishlist::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->firstOrFail();

        $wishlist->delete();

        return response()->json(['message' => 'Removed from wishlist']);
    }
}
