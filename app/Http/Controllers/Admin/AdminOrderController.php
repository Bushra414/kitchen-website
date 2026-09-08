<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('items.product');

        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($sq) use ($q) {
                $sq->where('order_number', 'LIKE', "%{$q}%")
                   ->orWhere('customer_name', 'LIKE', "%{$q}%")
                   ->orWhere('customer_email', 'LIKE', "%{$q}%")
                   ->orWhere('customer_phone', 'LIKE', "%{$q}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->get('payment_status'));
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        $statusCounts = [
            'all' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'confirmed' => Order::where('status', 'confirmed')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        if ($request->ajax()) {
            return response()->json([
                'html'  => view('admin.orders._table', compact('orders', 'statusCounts'))->render(),
                'total' => $orders->total(),
            ]);
        }

        return view('admin.orders.index', compact('orders', 'statusCounts'));
    }

    public function show(int $id)
    {
        $order = Order::with(['items.product', 'user'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $order = Order::findOrFail($id);
        $oldStatus = $order->status;
        
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled',
            'payment_status' => 'nullable|in:pending,paid,failed',
            'tracking_number' => 'nullable|string|max:100',
            'carrier_name' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        if ($validated['status'] === 'shipped' && !$order->shipped_at) {
            $validated['shipped_at'] = now();
        }
        if ($validated['status'] === 'delivered' && !$order->delivered_at) {
            $validated['delivered_at'] = now();
        }
        if ($validated['status'] === 'cancelled' && !$order->cancelled_at) {
            $validated['cancelled_at'] = now();
        }

        $order->update($validated);

        // Notify customer via FCM push if status changed and user exists
        if ($oldStatus !== $order->status && $order->user) {
            try {
                $statusLabels = [
                    'pending' => 'Pending Confirmation',
                    'confirmed' => 'Confirmed & Approved',
                    'processing' => 'Being Prepared & Packed',
                    'shipped' => 'Shipped & Out for Delivery',
                    'delivered' => 'Delivered Successfully',
                    'cancelled' => 'Cancelled',
                ];
                $statusLabel = $statusLabels[$order->status] ?? ucfirst($order->status);

                app(\App\Services\FcmService::class)->sendToUser(
                    $order->user,
                    "✦ Order #{$order->order_number} Update",
                    "Your order status has been updated to: {$statusLabel}.",
                    [
                        'type' => 'order_status_update',
                        'order_id' => (string) $order->id,
                        'order_number' => $order->order_number,
                        'status' => $order->status,
                    ],
                    asset('favicon.ico'),
                    loc_route('account')
                );
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning("FCM Order status update dispatch failed: " . $e->getMessage());
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Order #{$order->order_number} status updated to {$order->status_label}.",
                'status_label' => $order->status_label,
                'status_badge' => $order->status_badge_class,
            ]);
        }

        return back()->with('success', "Order #{$order->order_number} updated successfully.");
    }
}

