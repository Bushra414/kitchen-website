<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProductReview;
use App\Models\SupportTicket;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class CustomerAccountController extends Controller
{
    /**
     * Show the main customer portal with tabs (Dashboard, Orders, Addresses, Security, Support).
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Redirect admins to admin dashboard if they visit account
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // 1. Order Statistics (Single conditional aggregate query)
        $counts = Order::where('user_id', $user->id)
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status IN ('pending', 'confirmed', 'processing', 'shipped') THEN 1 ELSE 0 END) as active,
                SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled
            ")
            ->first();

        $totalOrdersCount = (int) ($counts->total ?? 0);
        $activeOrdersCount = (int) ($counts->active ?? 0);
        $deliveredOrdersCount = (int) ($counts->delivered ?? 0);
        $cancelledOrdersCount = (int) ($counts->cancelled ?? 0);

        // 2. Filterable Orders
        $ordersQuery = Order::with('items.product')->where('user_id', $user->id);

        // Filter by tab/status
        $filter = $request->query('filter', 'all');
        if ($filter === 'active') {
            $ordersQuery->whereIn('status', ['pending', 'confirmed', 'processing', 'shipped']);
        } elseif ($filter === 'delivered') {
            $ordersQuery->where('status', 'delivered');
        } elseif ($filter === 'cancelled') {
            $ordersQuery->where('status', 'cancelled');
        }

        // Search in orders (by order number or product name)
        if ($q = $request->query('q')) {
            $ordersQuery->where(function ($sub) use ($q) {
                $sub->where('order_number', 'like', "%{$q}%")
                    ->orWhereHas('items', function ($itemQuery) use ($q) {
                        $itemQuery->where('product_name_en', 'like', "%{$q}%")
                                  ->orWhere('product_name_ar', 'like', "%{$q}%");
                    });
            });
        }

        // Sort
        $sort = $request->query('sort', 'latest');
        if ($sort === 'oldest') {
            $ordersQuery->oldest();
        } elseif ($sort === 'highest') {
            $ordersQuery->orderByDesc('total');
        } elseif ($sort === 'lowest') {
            $ordersQuery->orderBy('total');
        } else {
            $ordersQuery->latest();
        }

        $orders = $ordersQuery->paginate(10)->withQueryString();
        $recentOrders = Order::with('items.product')->where('user_id', $user->id)->latest()->take(3)->get();

        // 3. User Reviews for fast star state (selected fields)
        $userReviews = ProductReview::where('user_id', $user->id)
            ->select(['id', 'product_id', 'rating', 'user_id'])
            ->get()
            ->keyBy('product_id');

        // 4. Saved Addresses
        $addresses = $user->addresses()->latest()->get();

        // 5. Support Tickets
        $supportTickets = $user->supportTickets()->with('order')->latest()->get();

        // Active tab
        $activeTab = $request->query('tab', 'dashboard');

        return view('auth.account', compact(
            'user',
            'orders',
            'recentOrders',
            'totalOrdersCount',
            'activeOrdersCount',
            'deliveredOrdersCount',
            'cancelledOrdersCount',
            'userReviews',
            'addresses',
            'supportTickets',
            'activeTab',
            'filter'
        ));
    }

    /**
     * Update customer personal profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'city' => 'nullable|string|max:100',
            'governorate' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'preferred_locale' => 'nullable|in:ar,en',
        ]);

        $user->update($validated);

        if (!empty($validated['preferred_locale'])) {
            session(['locale' => $validated['preferred_locale']]);
            \Illuminate\Support\Facades\Cookie::queue('app_locale', $validated['preferred_locale'], 60 * 24 * 365);
            app()->setLocale($validated['preferred_locale']);
        }

        $isAr = app()->getLocale() === 'ar';
        $msg = $isAr ? 'تم تحديث معلومات الحساب بنجاح.' : 'Profile information updated successfully.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $msg]);
        }

        return back()->with('success', $msg)->with('tab', 'profile');
    }

    /**
     * Change customer account password.
     */
    public function changePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => ['required', 'string', Password::min(8)->mixedCase()->numbers(), 'confirmed'],
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            $isAr = app()->getLocale() === 'ar';
            $errMsg = $isAr ? 'كلمة المرور الحالية غير صحيحة.' : 'The provided current password does not match.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $errMsg], 422);
            }
            return back()->withErrors(['current_password' => $errMsg])->with('tab', 'security');
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        $isAr = app()->getLocale() === 'ar';
        $msg = $isAr ? 'تم تغيير كلمة المرور بنجاح.' : 'Password updated successfully.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $msg]);
        }

        return back()->with('success', $msg)->with('tab', 'security');
    }

    /**
     * Cancel an order (Allowed ONLY if status is 'pending').
     */
    public function cancelOrder(Request $request, Order $order)
    {
        $user = Auth::user();

        // Authorization check
        if ($order->user_id !== $user->id) {
            abort(403);
        }

        // Rule: Only allow cancellation when status is 'pending'
        if (!$order->canBeCancelled()) {
            $isAr = app()->getLocale() === 'ar';
            $msg = $isAr 
                ? 'عذراً، لا يمكن إلغاء الطلب بعد دخوله مرحلة التجهيز أو الشحن. يرجى التواصل مع الدعم الفني.' 
                : 'Order cannot be cancelled once it is confirmed or in processing. Please contact support.';
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->with('error', $msg)->with('tab', 'orders');
        }

        $reason = $request->input('reason', 'Cancelled by customer from account portal');

        $order->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => $reason,
        ]);

        // Restore stock
        foreach ($order->items as $item) {
            if ($item->product) {
                $item->product->increment('stock', $item->quantity);
            }
        }

        $isAr = app()->getLocale() === 'ar';
        $msg = $isAr ? "تم إلغاء الطلب #{$order->order_number} بنجاح." : "Order #{$order->order_number} has been cancelled.";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $msg]);
        }

        return back()->with('success', $msg)->with('tab', 'orders');
    }

    /**
     * Store new customer address.
     */
    public function storeAddress(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'label' => 'required|string|max:50',
            'recipient_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'address_line' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'governorate' => 'nullable|string|max:100',
            'is_default_shipping' => 'nullable|boolean',
            'is_default_billing' => 'nullable|boolean',
        ]);

        $addressCount = $user->addresses()->count();
        $isDefaultShipping = $request->boolean('is_default_shipping') || $addressCount === 0;
        $isDefaultBilling = $request->boolean('is_default_billing') || $addressCount === 0;

        if ($isDefaultShipping) {
            $user->addresses()->update(['is_default_shipping' => false]);
        }
        if ($isDefaultBilling) {
            $user->addresses()->update(['is_default_billing' => false]);
        }

        $address = $user->addresses()->create([
            'label' => $validated['label'],
            'recipient_name' => $validated['recipient_name'],
            'phone' => $validated['phone'],
            'address_line' => $validated['address_line'],
            'city' => $validated['city'],
            'governorate' => $validated['governorate'] ?? $validated['city'],
            'is_default_shipping' => $isDefaultShipping,
            'is_default_billing' => $isDefaultBilling,
        ]);

        $isAr = app()->getLocale() === 'ar';
        $msg = $isAr ? 'تم إضافة العنوان بنجاح إلى دفتر العناوين.' : 'Address saved successfully to Address Book.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $msg, 'address' => $address]);
        }

        return back()->with('success', $msg)->with('tab', 'addresses');
    }

    /**
     * Update customer address.
     */
    public function updateAddress(Request $request, UserAddress $address)
    {
        $user = Auth::user();
        if ($address->user_id !== $user->id) abort(403);

        $validated = $request->validate([
            'label' => 'required|string|max:50',
            'recipient_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'address_line' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'governorate' => 'nullable|string|max:100',
            'is_default_shipping' => 'nullable|boolean',
            'is_default_billing' => 'nullable|boolean',
        ]);

        if ($request->boolean('is_default_shipping')) {
            $user->addresses()->where('id', '!=', $address->id)->update(['is_default_shipping' => false]);
            $validated['is_default_shipping'] = true;
        }
        if ($request->boolean('is_default_billing')) {
            $user->addresses()->where('id', '!=', $address->id)->update(['is_default_billing' => false]);
            $validated['is_default_billing'] = true;
        }

        $address->update($validated);

        $isAr = app()->getLocale() === 'ar';
        $msg = $isAr ? 'تم تحديث بيانات العنوان بنجاح.' : 'Address updated successfully.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $msg, 'address' => $address]);
        }

        return back()->with('success', $msg)->with('tab', 'addresses');
    }

    /**
     * Delete customer address.
     */
    public function deleteAddress(Request $request, UserAddress $address)
    {
        $user = Auth::user();
        if ($address->user_id !== $user->id) abort(403);

        $wasDefault = $address->is_default_shipping;
        $address->delete();

        // If deleted address was default, set the latest remaining as default
        if ($wasDefault && $next = $user->addresses()->first()) {
            $next->update(['is_default_shipping' => true]);
        }

        $isAr = app()->getLocale() === 'ar';
        $msg = $isAr ? 'تم حذف العنوان بنجاح.' : 'Address deleted successfully.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $msg]);
        }

        return back()->with('success', $msg)->with('tab', 'addresses');
    }

    /**
     * Set address as default shipping / billing.
     */
    public function setDefaultAddress(Request $request, UserAddress $address, string $type)
    {
        $user = Auth::user();
        if ($address->user_id !== $user->id) abort(403);

        if ($type === 'shipping') {
            $user->addresses()->update(['is_default_shipping' => false]);
            $address->update(['is_default_shipping' => true]);
        } elseif ($type === 'billing') {
            $user->addresses()->update(['is_default_billing' => false]);
            $address->update(['is_default_billing' => true]);
        }

        $isAr = app()->getLocale() === 'ar';
        $msg = $isAr ? 'تم تعيين العنوان كافتراضي بنجاح.' : 'Default address updated successfully.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $msg]);
        }

        return back()->with('success', $msg)->with('tab', 'addresses');
    }

    /**
     * Submit customer support ticket (optionally linked to an order).
     */
    public function storeSupportTicket(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'order_id' => 'nullable|integer|exists:orders,id',
            'category' => 'required|string|in:not_received,damaged,missing,wrong_item,payment,delivery,return_refund,other',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:3000',
        ]);

        if (!empty($validated['order_id'])) {
            $order = Order::find($validated['order_id']);
            if ($order && $order->user_id !== $user->id) {
                abort(403);
            }
        }

        $ticket = SupportTicket::create([
            'user_id' => $user->id,
            'order_id' => $validated['order_id'] ?? null,
            'category' => $validated['category'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'open',
        ]);

        $isAr = app()->getLocale() === 'ar';
        $msg = $isAr 
            ? "تم تسجيل تذكرة المساعدة رقم #{$ticket->ticket_number} بنجاح. سيقوم فريق خدمة العملاء بالتواصل معك قريباً." 
            : "Support ticket #{$ticket->ticket_number} created successfully. Our team will get back to you shortly.";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $msg, 'ticket' => $ticket]);
        }

        return back()->with('success', $msg)->with('tab', 'support');
    }

    /**
     * Show clean printable web invoice for an order.
     */
    public function invoice(Order $order)
    {
        $user = Auth::user();

        // Customer or Admin Authorization
        if ($order->user_id !== $user->id && !$user->isAdmin()) {
            abort(403);
        }

        $order->load('items.product');

        return view('auth.invoice', compact('order', 'user'));
    }
}
