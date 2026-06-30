<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;



class DashboardController extends Controller
{

    public function index()
    {
        $totalCategories = Category::query()->count();
        $totalProducts = Product::query()->count();
        $totalOrders = Order::query()->count();
        $totalUsers = \App\Models\User::query()->count();


        $pendingOrders = Order::query()->where('status', 'Pending')->count();
        $completedOrders = Order::query()->where('status', 'Completed')->count();

        $totalRevenue = Order::query()
            ->where('status', 'Completed')
            ->sum('total_amount');

        $recentOrders = Order::query()
            ->with('user')
            ->orderByDesc('id')
            ->limit(7)
            ->get();

        // Basic low-stock threshold; update if you have a configurable value.
        $lowStockThreshold = 5;
        $lowStockProducts = Product::query()
            ->where('stock', '<=', $lowStockThreshold)
            ->with('category')
            ->orderBy('stock')
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalCategories',
            'totalProducts',
            'totalOrders',
            'totalUsers',
            'pendingOrders',
            'completedOrders',
            'totalRevenue',
            'recentOrders',
            'lowStockProducts',
            'lowStockThreshold'
        ));
    }
}

