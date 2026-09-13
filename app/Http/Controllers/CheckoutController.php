<?php

namespace App\Http\Controllers;

use App\Jobs\SendNewOrderFcmNotification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Promotion;
use App\Services\ShippingService;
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
        $savedAddresses = $user->addresses()->latest()->get();
        $shippingRatesMap = ShippingService::getRatesMap();

        return view('checkout', compact('user', 'defaultAddress', 'savedAddresses', 'shippingRatesMap'));
    }

    /**
     * Save or update customer delivery address from checkout via AJAX.
     */
    public function saveAddress(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:30',
            'shipping_address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'governorate' => 'required|string|max:100',
        ]);

        $address = auth()->user()->syncDeliveryAddress($validated);

        $isAr = app()->getLocale() === 'ar';
        return response()->json([
            'success' => true,
            'message' => $isAr 
                ? 'تم حفظ وتحديث عنوان التوصيل في حسابك بنجاح.' 
                : 'Delivery address updated and saved permanently to your account.',
            'address' => $address,
            'user' => [
                'name' => auth()->user()->name,
                'phone' => auth()->user()->phone,
                'address' => auth()->user()->address,
                'city' => auth()->user()->city,
                'governorate' => auth()->user()->governorate,
            ],
        ]);
    }

    /**
     * Calculate delivery fee for given governorate and subtotal.
     */
    public function calculateShipping(Request $request)
    {
        $governorate = $request->input('governorate', 'Cairo');
        $subtotal = (float) $request->input('subtotal', 0);
        $result = ShippingService::calculate($governorate, $subtotal);

        return response()->json([
            'success' => true,
            'governorate' => $governorate,
            'fee' => $result['fee'],
            'is_free' => $result['is_free'],
            'threshold' => $result['threshold'],
            'enable_free_shipping' => $result['enable_free_shipping'],
            'estimated_days' => $result['estimated_days'],
            'formatted_fee' => $result['is_free'] 
                ? (app()->getLocale() === 'ar' ? 'مجاني' : 'FREE') 
                : 'EGP ' . number_format($result['fee'], 2),
        ]);
    }

    /**
     * Return all available shipping rates for client-side calculations.
     */
    public function getShippingRates()
    {
        return response()->json(ShippingService::getRatesMap());
    }

    /**
     * Validate promo code via AJAX and compute discounted amount on the spot.
     */
    public function validatePromo(Request $request)
    {
        $isAr = app()->getLocale() === 'ar';

        $request->validate([
            'code' => 'required|string|max:50',
            'subtotal' => 'nullable|numeric|min:0',
            'email' => 'nullable|string|email|max:255',
        ]);

        $code = strtoupper(trim($request->input('code')));
        $subtotal = (float) $request->input('subtotal', 0);
        $email = trim((string) $request->input('email', ''));

        $promo = Promotion::where('code', $code)
            ->currentlyRunning()
            ->first();

        if (!$promo) {
            return response()->json([
                'valid' => false,
                'message' => $isAr ? 'كود الخصم غير صحيح أو منتهي الصلاحية.' : 'Invalid or expired promo code.',
            ], 422);
        }

        // Limit usage to one use per customer (by user_id or email)
        $userId = auth()->id();
        $customerEmail = !empty($email) ? $email : (auth()->check() ? auth()->user()->email : null);

        if ($promo->hasBeenUsedBy($userId, $customerEmail)) {
            return response()->json([
                'valid' => false,
                'message' => $isAr 
                    ? 'عذراً، لقد استخدمت كود الخصم هذا من قبل. الاستخدام متاح لمرة واحدة فقط لكل عميل.' 
                    : 'Sorry, you have already used this promo code. It is limited to one use per customer.',
            ], 422);
        }

        $discountPercent = (int) ($promo->discount_percent ?: 10);
        $discountAmount = round($subtotal * ($discountPercent / 100), 2);

        return response()->json([
            'valid' => true,
            'code' => $promo->code,
            'title' => $promo->title,
            'discount_percent' => $discountPercent,
            'discount_amount' => $discountAmount,
            'formatted_discount' => 'EGP ' . number_format($discountAmount, 2),
            'message' => $isAr 
                ? "تم تطبيق الكود ({$promo->code}) بنجاح! خصم {$discountPercent}%." 
                : "Promo code ({$promo->code}) applied successfully! {$discountPercent}% off.",
        ]);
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
            'promo_code' => 'nullable|string|max:50',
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
            $now = now();

            // Extract all item IDs and batch lock in a single query
            $productIds = collect($validated['items'])->pluck('id')->unique()->values()->all();
            $products = Product::lockForUpdate()
                ->whereIn('id', $productIds)
                ->get()
                ->keyBy('id');

            foreach ($validated['items'] as $cartItem) {
                $productId = (int) $cartItem['id'];
                $product = $products->get($productId);
                
                if (!$product || !$product->is_active) {
                    throw new \Exception($isAr 
                        ? 'عذراً، أحد المنتجات في حقيبتك لم يعد متوفراً حالياً.' 
                        : 'One of the items in your bag is no longer available.');
                }

                $qty = (int) $cartItem['quantity'];

                if ($product->stock < $qty) {
                    throw new \Exception($isAr 
                        ? "عذراً، الكمية المتوفرة من '{$product->name_ar}' هي {$product->stock} فقط." 
                        : "Sorry, only {$product->stock} units available for '{$product->name_en}'.");
                }

                $itemPrice = (float) $product->effective_price;
                $itemSubtotal = $itemPrice * $qty;
                $subtotal += $itemSubtotal;

                // Decrement stock
                $product->decrement('stock', $qty);

                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'product_name_en' => $product->name_en,
                    'product_name_ar' => $product->name_ar,
                    'price' => $itemPrice,
                    'quantity' => $qty,
                    'subtotal' => $itemSubtotal,
                    'image' => $product->image_url,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if (empty($orderItemsData) || $subtotal <= 0) {
                throw new \Exception($isAr ? 'حقيبة التسوق لا تحتوي على عناصر صالحة للطلب.' : 'Your cart does not contain valid order items.');
            }

            // Calculate Promo Code Discount if valid and unused by customer
            $appliedPromoCode = null;
            $discount = 0.00;
            if (!empty($validated['promo_code'])) {
                $cleanCode = strtoupper(trim($validated['promo_code']));
                $promo = Promotion::where('code', $cleanCode)->currentlyRunning()->first();
                if ($promo) {
                    $userId = auth()->id();
                    $customerEmail = trim($validated['customer_email']);

                    if ($promo->hasBeenUsedBy($userId, $customerEmail)) {
                        throw new \Exception($isAr 
                            ? 'عذراً، لقد استخدمت كود الخصم هذا من قبل. الاستخدام متاح لمرة واحدة فقط لكل عميل.' 
                            : 'Sorry, you have already used this promo code. It is limited to one use per customer.');
                    }

                    $appliedPromoCode = $promo->code;
                    $discountPercent = (int) ($promo->discount_percent ?: 10);
                    $discount = round($subtotal * ($discountPercent / 100), 2);
                }
            }

            // Dynamic Delivery Fee Calculation based on Governorate & Store Policy
            $shippingCalc = ShippingService::calculate($validated['governorate'], $subtotal);
            $shippingFee = (float) $shippingCalc['fee'];
            $total = max(0, $subtotal - $discount + $shippingFee);

            // Permanently update customer's delivery information & default address
            $user = auth()->user();
            if ($user) {
                $user->syncDeliveryAddress([
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'],
                    'shipping_address' => $validated['shipping_address'],
                    'city' => $validated['city'],
                    'governorate' => $validated['governorate'],
                ]);
            }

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
                'promo_code' => $appliedPromoCode,
                'shipping_fee' => $shippingFee,
                'total' => $total,
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            // Assign order_id to all items and perform a single batch insert
            foreach ($orderItemsData as &$item) {
                $item['order_id'] = $order->id;
            }
            unset($item);

            OrderItem::insert($orderItemsData);

            // Clear session cart upon successful order creation
            $request->session()->forget('cart');
            $request->session()->put('confirmed_order_' . $order->order_number, true);

            DB::commit();

            // Dispatch asynchronous background FCM push notification to store admins
            SendNewOrderFcmNotification::dispatch($order->id);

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

        // Authorization check to prevent IDOR:
        // 1. If admin, full access.
        // 2. If user owns the order, allowed.
        // 3. If guest/customer just placed it in this session, allowed.
        // Otherwise, forbid access.
        $isAdmin = auth()->check() && method_exists(auth()->user(), 'isAdmin') && auth()->user()->isAdmin();
        $isOwner = auth()->check() && $order->user_id && $order->user_id === auth()->id();
        $hasSessionProof = session()->has('confirmed_order_' . $order->order_number);

        if (!$isAdmin && !$isOwner && !$hasSessionProof) {
            abort(403, 'Unauthorized access to order details.');
        }

        return view('order-confirmed', compact('order'));
    }
}
