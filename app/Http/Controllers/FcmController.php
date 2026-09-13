<?php

namespace App\Http\Controllers;

use App\Models\PushNotification;
use App\Services\FcmService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FcmController extends Controller
{
    protected FcmService $fcmService;

    public function __construct(FcmService $fcmService)
    {
        $this->fcmService = $fcmService;
    }

    /**
     * Register or update an FCM token for the device.
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => 'required|string|max:500',
            'device_type' => 'nullable|string|max:50',
        ]);

        $userId = Auth::id();
        $token = $this->fcmService->registerToken(
            $userId,
            $validated['token'],
            $validated['device_type'] ?? 'web'
        );

        return response()->json([
            'success' => true,
            'message' => 'Device successfully registered for push notifications.',
            'data' => [
                'token_id' => $token->id,
                'user_id' => $token->user_id,
            ],
        ]);
    }

    /**
     * Unregister an FCM token.
     */
    public function unregister(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => 'required|string|max:500',
        ]);

        $this->fcmService->unregisterToken($validated['token']);

        return response()->json([
            'success' => true,
            'message' => 'Device unregistered from push notifications.',
        ]);
    }

    /**
     * Retrieve recent notifications for the bell dropdown/panel.
     */
    public function getNotifications(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'notifications' => [],
                'unread_count' => 0,
            ]);
        }

        $isAdmin = $user->isAdmin();

        $query = PushNotification::query()
            ->where('is_read', false)
            ->latest();

        if ($isAdmin) {
            $query->where(function ($q) use ($user) {
                $q->whereNull('user_id')
                  ->orWhere('user_id', $user->id);
            });
        } else {
            $query->where('user_id', $user->id);
        }

        $unreadCount = (clone $query)->count();

        $notifications = $query->take(20)->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'title' => $item->title,
                'body' => $item->body,
                'icon' => $item->icon,
                'click_url' => $item->click_url,
                'data' => $item->data,
                'is_read' => (bool) $item->is_read,
                'time_ago' => $item->created_at ? $item->created_at->diffForHumans() : '',
                'created_at' => $item->created_at ? $item->created_at->toIso8601String() : '',
            ];
        });

        return response()->json([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }

    /**
     * Mark a single notification as read.
     */
    public function markAsRead(Request $request, int $id): JsonResponse
    {
        $user = Auth::user();
        $notification = PushNotification::find($id);

        if (!$notification) {
            return response()->json(['success' => false, 'message' => 'Notification not found.'], 404);
        }

        // Authorization check
        if ($notification->user_id !== null && (!$user || $notification->user_id !== $user->id)) {
            if (!$user || !$user->isAdmin()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
            }
        }

        $notification->markAsRead();

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read.',
        ]);
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllRead(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 401);
        }

        $isAdmin = $user->isAdmin();

        $query = PushNotification::where('is_read', false);

        if ($isAdmin) {
            $query->where(function ($q) use ($user) {
                $q->whereNull('user_id')
                  ->orWhere('user_id', $user->id);
            });
        } else {
            $query->where('user_id', $user->id);
        }

        $query->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read.',
        ]);
    }

    /**
     * Send a test push notification (Admin only or testing).
     */
    public function testPush(Request $request): JsonResponse
    {
        $user = Auth::user();
        $isAr = app()->getLocale() === 'ar';

        $title = $isAr ? '✦ إشعار تجريبي من إبادة' : '✦ Ebadah Store — Live Notification';
        $body = $isAr
            ? 'نظام الإشعارات الفورية Firebase يعمل بنجاح على هذا المتصفح!'
            : 'Firebase Cloud Messaging real-time push is active and operating perfectly!';

        $clickUrl = route('admin.dashboard');

        $sentCount = $this->fcmService->sendToAdmins(
            $title,
            $body,
            ['type' => 'test_push', 'timestamp' => (string) time()],
            asset('favicon.ico'),
            $clickUrl
        );

        return response()->json([
            'success' => true,
            'message' => "Test push dispatched to {$sentCount} device(s).",
            'sent_count' => $sentCount,
        ]);
    }
}
