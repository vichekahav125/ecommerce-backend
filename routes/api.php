<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\RegisterController;
use App\Http\Controllers\Admin\OrderAlertController;
use App\Http\Controllers\ApiUser\AuthController as UserAuthController;
use App\Http\Controllers\ApiUser\RegisterController as ApiUserRegisterController;
use App\Http\Controllers\ApiPublic\StorefrontController;

use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return response()->json([
        'message' => 'Laravel API is working',
    ]);
});

use App\Http\Controllers\ApiUser\CartController;
use App\Http\Controllers\ApiUser\NotificationController;
use App\Http\Controllers\ApiUser\OrderController;
use App\Http\Controllers\ApiUser\ProfileController;
use App\Http\Controllers\ApiUser\ReviewController;
use App\Http\Controllers\ApiUser\WishlistController;

// Public storefront APIs (no auth)
Route::prefix('')->group(function () {
    Route::get('/categories', [StorefrontController::class, 'categories']);
    Route::get('/products', [StorefrontController::class, 'products']);
    Route::get('/products/{id}', [StorefrontController::class, 'productDetails']);
    Route::get('/products/search', [StorefrontController::class, 'productSearch']);
    Route::get('/products/{id}/reviews', [StorefrontController::class, 'productReviews']);
});

// Public user authentication (token-based)
Route::prefix('user')->group(function () {
    Route::post('/register', [UserAuthController::class, 'register']);
    Route::post('/login', [UserAuthController::class, 'login']);
});

// Protected user endpoints (token auth)
Route::middleware('user.api')->prefix('user')->group(function () {
    Route::get('/me', function (\Illuminate\Http\Request $request) {
        return response()->json(['user' => $request->user()]);
    });

    // profile
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);

    // wishlist
    Route::get('/wishlist', [WishlistController::class, 'index']);
    Route::post('/wishlist', [WishlistController::class, 'store']);
    Route::delete('/wishlist/{productId}', [WishlistController::class, 'destroy']);

    // cart
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'store']);
    Route::put('/cart/{productId}', [CartController::class, 'update']);
    Route::delete('/cart/{productId}', [CartController::class, 'destroy']);

    // checkout / orders
    Route::post('/checkout', [OrderController::class, 'store']);
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);

    // notifications
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead']);

    // reviews
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store']);
    Route::put('/products/{product}/reviews/{id}', [ReviewController::class, 'update']);
    Route::delete('/products/{product}/reviews/{id}', [ReviewController::class, 'destroy']);
    Route::post('/logout', function (\Illuminate\Http\Request $request) {
        $user = $request->user();
        if ($user) {
            $user->remember_token = null;
            $user->save();
        }

        return response()->json(['message' => 'Logged out']);
    });
});

// Public admin authentication (token-based)
Route::prefix('admin')->group(function () {
    Route::post('/register', [RegisterController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected admin CRUD endpoints
Route::middleware('admin.api')->prefix('admin')->group(function () {
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

    Route::get('/products', [App\Http\Controllers\Admin\ProductController::class, 'index']);
    Route::post('/products', [App\Http\Controllers\Admin\ProductController::class, 'store']);
    Route::get('/products/{id}', [App\Http\Controllers\Admin\ProductController::class, 'show']);
    Route::put('/products/{id}', [App\Http\Controllers\Admin\ProductController::class, 'update']);
    Route::delete('/products/{id}', [App\Http\Controllers\Admin\ProductController::class, 'destroy']);

    Route::get('/orders/alerts', [OrderAlertController::class, 'index']);
    Route::get('/orders/alerts/{id}', [OrderAlertController::class, 'show']);
});
