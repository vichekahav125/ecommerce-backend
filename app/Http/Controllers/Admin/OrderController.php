<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::query()
            ->with('user')
            ->orderByDesc('id')
            ->paginate(20);

        // Summaries for status chips on top
        $statusCounts = Order::query()
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $allowedStatuses = ['Pending', 'Processing', 'Shipping', 'Completed', 'Cancelled'];

        return view('admin.orders.index', [
            'orders' => $orders,
            'statusCounts' => $statusCounts,
            'allowedStatuses' => $allowedStatuses,
        ]);
    }

    public function show($id)
    {
        $order = Order::with(['user', 'items.product.category'])->findOrFail($id);

        return view('admin.orders.show', [
            'order' => $order,
            'allowedStatuses' => ['Pending', 'Processing', 'Shipping', 'Completed', 'Cancelled'],
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Pending,Processing,Shipping,Completed,Cancelled'],
        ]);

        $order->status = $validated['status'];
        $order->save();

        return redirect()->back()->with('success', 'Order status updated.');
    }
}
