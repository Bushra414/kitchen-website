<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        if (!auth()->check()) {
            $isAr = app()->getLocale() === 'ar';
            return redirect()->to(loc_route('login'))->with('info', $isAr 
                ? 'يرجى تسجيل الدخول للوصول إلى حقيبة التسوق ومتابعة الطلب.' 
                : 'Please sign in to access your shopping bag and proceed to checkout.');
        }

        return view('checkout');
    }

    public function process(Request $request)
    {
        if (!auth()->check()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['error' => 'Authentication required'], 401);
            }
            return redirect()->to(loc_route('login'));
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:30',
            'shipping_address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'governorate' => 'required|string|max:100',
            'payment_method' => 'required|in:cod,card,meeza',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $subtotal = 0;
            $orderItemsData = [];

            foreach ($validated['items'] as $cartItem) {
                $product = Product::lockForUpdate()->find($cartItem['id']);
                if (!$product) continue;

                $qty = (int)$cartItem['quantity'];
                $itemPrice = $product->effective_price;
                $itemSubtotal = $itemPrice * $qty;
                $subtotal += $itemSubtotal;

                // Decrement stock if available
                if ($product->stock >= $qty) {
                    $product->decrement('stock', $qty);
                }

                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'product_name_en' => $product->name_en,
                    'product_name_ar' => $product->name_ar,
                    'sku' => $product->sku,
                    'price' => $itemPrice,
                    'quantity' => $qty,
                    'subtotal' => $itemSubtotal,
                    'image' => $product->image_url,
                ];
            }

            // Free shipping over EGP 1000 in Egypt
            $shippingFee = $subtotal >= 1000 ? 0.00 : 75.00;
            $discount = 0.00;
            $total = $subtotal - $discount + $shippingFee;

            $order = Order::create([
                'user_id' => auth()->id() ?? null,
                'order_number' => 'MC-' . date('Y') . '-' . strtoupper(Str::random(5)),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'shipping_address' => $validated['shipping_address'],
                'city' => $validated['city'],
                'governorate' => $validated['governorate'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping_fee' => $shippingFee,
                'total' => $total,
                'payment_method' => $validated['payment_method'],
                'payment_status' => $validated['payment_method'] === 'card' ? 'paid' : 'pending',
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($orderItemsData as $item) {
                $item['order_id'] = $order->id;
                OrderItem::create($item);
            }

            // Generate Admin System Notification
            AppNotification::create([
                'type' => 'new_order',
                'title_en' => "New Order #{$order->order_number} received",
                'title_ar' => "تم استلام طلب جديد #{$order->order_number}",
                'message_en' => "{$order->customer_name} placed an order for EGP " . number_format($order->total, 2),
                'message_ar' => "قام العميل {$order->customer_name} بطلب شراء بقيمة " . number_format($order->total, 2) . " ج.م",
                'link' => "/admin/orders/{$order->id}",
                'is_read' => false,
            ]);

            DB::commit();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'order_number' => $order->order_number,
                    'redirect_url' => route('checkout.confirmed', $order->order_number),
                ]);
            }

            return redirect()->route('checkout.confirmed', $order->order_number);

        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Unable to place order: ' . $e->getMessage()], 422);
            }
            return back()->with('error', 'Unable to place order. Please try again.');
        }
    }

    public function confirmed(string $order_number)
    {
        $order = Order::with('items.product')->where('order_number', $order_number)->firstOrFail();
        return view('order-confirmed', compact('order'));
    }
}
