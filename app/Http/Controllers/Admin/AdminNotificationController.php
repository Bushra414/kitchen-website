<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{
    public function index()
    {
        $notifications = AppNotification::latest()->paginate(20);
        return view('admin.notifications.index', compact('notifications'));
    }

    public function markAsRead(int $id)
    {
        $notification = AppNotification::findOrFail($id);
        $notification->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllAsRead()
    {
        AppNotification::where('is_read', false)->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'All notifications marked as read.');
    }

    public function getUnreadCount()
    {
        $count = AppNotification::where('is_read', false)->count();
        $recent = AppNotification::where('is_read', false)->latest()->take(5)->get();

        return response()->json([
            'count' => $count,
            'notifications' => $recent,
        ]);
    }
}
