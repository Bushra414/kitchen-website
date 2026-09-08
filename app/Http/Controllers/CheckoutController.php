<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * Show simplified checkout page (Cash on Delivery only).
     */
    public function index()
    {
        if (!auth()->check()) {
            $isAr = app()->getLocale() === 'ar';
            return redirect()->to(loc_route('login'))->with('info', $isAr 
                ? 'يرجى تسجيل الدخول للوصول إلى حقيبة التسوق ومتابعة الطلب.' 
                : 'Please sign in to access your shopping bag and proceed to checkout.');
        }

        $user = auth()->user();
        $defaultAddress = $user->defaultShippingAddress();

        return view('checkout', compact('user', 'defaultAddress'));
    }

    /**
     * Process checkout order submission strictly via Cash on Delivery (COD).
     */
    public function process(Request $request)
    {
        if (!auth()->check()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Authentication required'], 401);
            }
            return redirect()->to(loc_route('login'));
        }

        $isAr = app()->getLocale() === 'ar';

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:30',
            'shipping_address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'governorate' => 'required|string|max:100',
            'payment_method' => 'required|in:cod',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ], [
            'payment_method.in' => $isAr ? 'طريقة الدفع المتاحة حالياً هي الدفع عند الاستلام فقط.' : 'The only accepted payment method at this time is Cash on Delivery.',
            'items.required' => $isAr ? 'حقيبة التسوق فارغة.' : 'Your shopping bag is empty.',
            'items.min' => $isAr ? 'يرجى إضافة منتج واحد على الأقل للمتابعة.' : 'Please add at least one item to proceed.',
        ]);

        try {
            DB::beginTransaction();

            $subtotal = 0;
            $orderItemsData = [];

            foreach ($validated['items'] as $cartItem) {
                $product = Product::lockForUpdate()->find($cartItem['id']);
                
                if (!$product || !$product->is_active) {
                    throw new \Exception($isAr 
                        ? 'عذراً، أحد المنتجات في حقيبتك لم يعد متوفراً حالياً.' 
                        : 'One of the items in your bag is no longer available.');
                }

                $qty = (int)$cartItem['quantity'];

                if ($product->stock < $qty) {
                    throw new \Exception($isAr 
                        ? "عذراً، الكمية المتوفرة من '{$product->name_ar}' هي {$product->stock} فقط." 
                        : "Sorry, only {$product->stock} units available for '{$product->name_en}'.");
                }

                $itemPrice = (float)$product->effective_price;
                $itemSubtotal = $itemPrice * $qty;
                $subtotal += $itemSubtotal;

                // Decrement stock
                $product->decrement('stock', $qty);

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

            if (empty($orderItemsData) || $subtotal <= 0) {
                throw new \Exception($isAr ? 'حقيبة التسوق لا تحتوي على عناصر صالحة للطلب.' : 'Your cart does not contain valid order items.');
            }

            // Free express shipping over EGP 1,000 in Egypt
            $shippingFee = $subtotal >= 1000 ? 0.00 : 75.00;
            $discount = 0.00;
            $total = $subtotal - $discount + $shippingFee;

            $order = Order::create([
                'user_id' => auth()->id(),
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
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($orderItemsData as $item) {
                $item['order_id'] = $order->id;
                OrderItem::create($item);
            }

            // Clear session cart upon successful order creation
            $request->session()->forget('cart');

            DB::commit();

            // Trigger real-time FCM notification to store admins
            try {
                app(\App\Services\FcmService::class)->sendToAdmins(
                    "✦ New Order #{$order->order_number}",
                    "{$order->customer_name} placed an order for EGP " . number_format($order->total, 2) . " ({$order->items()->count()} items).",
                    [
                        'type' => 'new_order',
                        'order_id' => (string) $order->id,
                        'order_number' => $order->order_number,
                        'total' => (string) $order->total,
                    ],
                    asset('favicon.ico'),
                    route('admin.orders.show', $order->id)
                );
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning("FCM Order notification dispatch failed: " . $e->getMessage());
            }

            $redirectUrl = route('checkout.confirmed', $order->order_number);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'order_number' => $order->order_number,
                    'redirect_url' => $redirectUrl,
                    'clear_cart' => true,
                ]);
            }

            return redirect()->to($redirectUrl);

        } catch (\Exception $e) {
            DB::rollBack();
            
            $errorMessage = $e->getMessage() ?: ($isAr ? 'حدث خطأ أثناء إتمام الطلب، يرجى المحاولة مرة أخرى.' : 'Unable to complete order. Please try again.');

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $errorMessage], 422);
            }

            return back()->withInput()->with('error', $errorMessage);
        }
    }

    /**
     * Show order confirmed receipt page.
     */
    public function confirmed(string $order_number)
    {
        $order = Order::with('items.product')->where('order_number', $order_number)->firstOrFail();
        return view('order-confirmed', compact('order'));
    }
}
