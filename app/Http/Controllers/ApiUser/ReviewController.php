<?php

namespace App\Http\Controllers\ApiUser;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function store(Request $request, $product)
    {
        $user = $request->user();

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        $review = DB::transaction(function () use ($validated, $user, $product) {
            $record = Review::updateOrCreate(
                ['user_id' => $user->id, 'product_id' => $product],
                [
                    'rating' => (int) $validated['rating'],
                    'comment' => (string) ($validated['comment'] ?? ''),
                ]
            );

            $record->load('user');

            return [
                'id' => $record->id,
                'product_id' => $record->product_id,
                'user_id' => $record->user_id,
                'rating' => $record->rating,
                'comment' => $record->comment,
                'created_at' => $record->created_at,
                'user' => $record->user,
                'user_name' => $record->user?->name,
            ];
        });

        return response()->json(['data' => $review], 201);
    }

    public function update(Request $request, $product, $id)
    {
        $user = $request->user();

        $review = Review::where('id', $id)
            ->where('product_id', $product)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $validated = $request->validate([
            'rating' => ['integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        if (isset($validated['rating'])) {
            $review->rating = (int) $validated['rating'];
        }

        if (array_key_exists('comment', $validated)) {
            $review->comment = (string) ($validated['comment'] ?? '');
        }

        $review->save();
        $review->load('user');

        return response()->json([
            'data' => [
                'id' => $review->id,
                'product_id' => $review->product_id,
                'user_id' => $review->user_id,
                'rating' => $review->rating,
                'comment' => $review->comment,
                'created_at' => $review->created_at,
                'user' => $review->user,
                'user_name' => $review->user?->name,
            ],
        ]);
    }

    public function destroy(Request $request, $product, $id)
    {
        $user = $request->user();

        $review = Review::where('id', $id)
            ->where('product_id', $product)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $review->delete();

        return response()->json(['message' => 'Review deleted']);
    }
}
