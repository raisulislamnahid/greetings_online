<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $admin = auth()->guard('admin')->user();
        $notifications = $admin->notifications()->latest()->take(10)->get();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $admin->unreadNotifications->count(),
        ]);
    }

    public function markAsRead(Request $request)
    {
        $admin = auth()->guard('admin')->user();
        $admin->unreadNotifications->markAsRead();
        return response()->json(['success' => true]);
    }
}
