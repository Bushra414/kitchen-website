@extends('layouts.app')

@section('title', "Order #{$order->order_number} Confirmed — Ebadah Company")

@section('content')
    <div class="order-confirmed-page section">
        <div class="container" style="max-width: 860px;">

            <div class="confirmed-hero-card reveal-up">
                <div class="confirmed-check-icon">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                </div>

                <span class="section-label"
                    style="margin-bottom: 0.25rem;">{{ app()->getLocale() === 'ar' ? 'تم تأكيد طلبك بنجاح' : 'Order Received & Confirmed' }}</span>
                <h1 class="confirmed-title">
                    {{ app()->getLocale() === 'ar' ? 'شكراً لثقتك في شركة عباده للأجهزة الكهربائية' : 'Thank you for your order' }}
                </h1>
                <p class="confirmed-sub">
                    {{ app()->getLocale() === 'ar'
                        ? "تم تسجيل طلبك بنجاح برقم #{$order->order_number}. سنقوم بإرسال تفاصيل الشحنة والتتبع إلى بريدك الإلكتروني {$order->customer_email}."
                        : "Your culinary order #{$order->order_number} has been registered. We are preparing your heirloom items for express dispatch." }}
                </p>

                <div class="confirmed-status-pill">
                    <span class="dot"></span>
                    <span>{{ app()->getLocale() === 'ar' ? "حالة الطلب: {$order->status_label}" : "Order Status: {$order->status_label}" }}</span>
                </div>
            </div>

            <!-- Order Details Card -->
            <div class="confirmed-details-card reveal-up">

                <div class="confirmed-meta-grid">
                    <div>
                        <span class="meta-label">{{ app()->getLocale() === 'ar' ? 'رقم الطلب' : 'Order Number' }}</span>
                        <strong class="meta-value tabular" style="color: var(--gold);">{{ $order->order_number }}</strong>
                    </div>
                    <div>
                        <span class="meta-label">{{ app()->getLocale() === 'ar' ? 'تاريخ الطلب' : 'Order Date' }}</span>
                        <strong class="meta-value tabular">{{ $order->created_at->format('M d, Y · H:i') }}</strong>
                    </div>
                    <div>
                        <span class="meta-label">{{ app()->getLocale() === 'ar' ? 'طريقة الدفع' : 'Payment Method' }}</span>
                        <strong
                            class="meta-value uppercase">{{ $order->payment_method === 'cod' ? 'Cash on Delivery (نقداً)' : ($order->payment_method === 'card' ? 'Credit Card (بطاقة)' : 'Meeza (ميزة)') }}</strong>
                    </div>
                    <div>
                        <span
                            class="meta-label">{{ app()->getLocale() === 'ar' ? 'عنوان التوصيل' : 'Delivery Destination' }}</span>
                        <strong class="meta-value">{{ $order->customer_name }} — {{ $order->city }},
                            {{ $order->governorate }}</strong>
                    </div>
                </div>

                <!-- Items Table -->
                <div style="margin-top: 2rem;">
                    <h4
                        style="font-family: var(--font-display); font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem; color: var(--ink);">
                        {{ app()->getLocale() === 'ar' ? 'القطع المطلوبة' : 'Purchased Masterpieces' }}
                    </h4>

                    <div class="confirmed-items-list">
                        @foreach ($order->items as $item)
                            <div class="confirmed-item-row">
                                <img src="{{ $item->image ?? 'https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=100&q=80' }}"
                                    alt="{{ $item->product_name }}" class="confirmed-item-img">
                                <div class="confirmed-item-info">
                                    <h5 class="confirmed-item-title">{{ $item->product_name }}</h5>
                                    <span class="confirmed-item-sku tabular">SKU: {{ $item->sku }} · Qty:
                                        {{ $item->quantity }}</span>
                                </div>
                                <div class="confirmed-item-price tabular">
                                    EGP {{ number_format($item->subtotal, 2) }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Totals -->
                    <div class="confirmed-totals-box">
                        <div class="confirmed-totals-row">
                            <span>{{ app()->getLocale() === 'ar' ? 'المجموع الفرعي' : 'Subtotal' }}</span>
                            <span class="tabular">EGP {{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        <div class="confirmed-totals-row">
                            <span>{{ app()->getLocale() === 'ar' ? 'مصاريف الشحن' : 'Shipping Fee' }}</span>
                            <span
                                class="tabular">{{ $order->shipping_fee > 0 ? 'EGP ' . number_format($order->shipping_fee, 2) : (app()->getLocale() === 'ar' ? 'مجاني 🎉' : 'Free 🎉') }}</span>
                        </div>
                        <div class="confirmed-totals-row grand-total">
                            <span>{{ app()->getLocale() === 'ar' ? 'الإجمالي المدفوع' : 'Total Amount' }}</span>
                            <span class="tabular" style="color: var(--gold); font-weight: 700; font-size: 1.25rem;">EGP
                                {{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 2.5rem; flex-wrap: wrap;">
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                        <span>{{ app()->getLocale() === 'ar' ? 'متابعة التسوق واستكشاف المزيد' : 'Continue Exploring Collection' }}</span>
                    </a>
                    @auth
                        <a href="{{ route('account') }}" class="btn btn-secondary btn-lg">
                            <span>{{ app()->getLocale() === 'ar' ? 'عرض طلباتي في الحساب' : 'View in Account' }}</span>
                        </a>
                    @endauth
                </div>

            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        try {
            localStorage.removeItem('ebadah_cart');
            localStorage.removeItem('maison_cart');
            if (typeof renderCart === 'function') renderCart();
        } catch (e) {}
    </script>
@endpush
