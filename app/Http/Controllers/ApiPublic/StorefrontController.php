<?php

namespace App\Http\Controllers\ApiPublic;

use App\Http\Controllers\Controller;


use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    public function categories(Request $request)
    {
        $categories = Category::query()
            ->where('status', true)
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'data' => $categories,
        ]);
    }

    public function products(Request $request)
    {
        $keyword = $request->string('keyword')->trim();
        $categoryId = $request->input('category_id');

        $query = Product::query()->with('category');

        if ($keyword->isNotEmpty()) {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', '%' . $keyword . '%')
                    ->orWhere('description', 'like', '%' . $keyword . '%');
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->orderByDesc('id')->paginate((int) ($request->input('per_page') ?? 12));

        return response()->json([
            'data' => $products,
        ]);
    }

    public function productDetails($id)
    {
        $product = Product::query()
            ->where('id', $id)
            ->with(['category'])
            ->firstOrFail();

        return response()->json([
            'data' => $product,
        ]);
    }

    public function productSearch(Request $request)
    {
        $keyword = $request->string('keyword')->trim();

        $query = Product::query()->where('status', true)->with('category');

        if ($keyword->isNotEmpty()) {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', '%' . $keyword . '%')
                    ->orWhere('description', 'like', '%' . $keyword . '%');
            });
        }

        $products = $query->orderByDesc('id')->paginate((int) ($request->input('per_page') ?? 12));

        return response()->json([
            'data' => $products,
        ]);
    }

    public function productReviews($id)
    {
        $product = Product::query()->where('status', true)->findOrFail($id);

        $reviews = Review::query()
            ->where('product_id', $product->id)
            ->with('user')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'data' => $reviews,
        ]);
    }
}

