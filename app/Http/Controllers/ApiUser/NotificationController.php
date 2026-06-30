<?php

namespace App\Http\Controllers\ApiUser;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Order;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $items = Notification::query()
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->get();

        return response()->json(['data' => $items]);
    }

    public function unreadCount(Request $request)
    {
        $user = $request->user();

        $count = Notification::query()
            ->where('user_id', $user->id)
            ->where('status', 'unread')
            ->count();

        return response()->json(['data' => ['count' => (int) $count]]);
    }

    public function markRead(Request $request, $id)
    {
        $user = $request->user();

        $item = Notification::query()
            ->where('user_id', $user->id)
            ->findOrFail($id);

        $item->status = 'read';
        $item->read_at = now();
        $item->save();

        return response()->json(['data' => $item]);
    }
}
