<div class="cust-order-card" id="order-card-{{ $order->id }}">
    <!-- Order Card Header -->
    <div class="cust-order-header">
        <div class="cust-order-id-group">
            <span class="cust-order-num">#{{ $order->order_number }}</span>
            <span class="cust-order-date">📅 {{ $order->created_at->format('M d, Y · h:i A') }}</span>
        </div>
        <div class="cust-order-badges">
            <span class="badge {{ $order->payment_status_badge_class }}" style="font-size: 0.75rem;">
                {{ $order->payment_status === 'paid' ? '✓ ' : '💳 ' }}{{ $order->payment_status_label }}
            </span>
            <span class="badge {{ $order->status_badge_class }}" style="font-size: 0.75rem;">
                {{ $order->isCompleted() ? '✓ ' : '' }}{{ $order->status_label }}
            </span>
        </div>
    </div>

    <!-- Visual 5-Stage Order Tracking Progress Timeline -->
    <div class="cust-tracking-section">
        <div class="cust-timeline-track">
            @foreach ($order->tracking_timeline as $stg)
                <div
                    class="cust-timeline-step {{ $stg['is_completed'] ? 'completed' : '' }} {{ $stg['is_current'] ? 'current' : '' }} {{ $stg['is_pending'] ?? false ? 'pending' : '' }}">
                    <div class="cust-step-node">
                        @if ($stg['is_completed'])
                            <span>✓</span>
                        @elseif($stg['is_current'])
                            <span class="pulsing-dot"></span>
                        @else
                            <span class="empty-dot"></span>
                        @endif
                    </div>
                    <div class="cust-step-content">
                        <div class="cust-step-title">{{ $stg['label'] }}</div>
                        <div class="cust-step-desc">{{ $stg['desc'] }}</div>
                        @if (!empty($stg['date']))
                            <div class="cust-step-date">{{ $stg['date'] }}</div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        @if ($order->tracking_number)
            <div class="cust-tracking-meta-banner">
                <span>🚚 <strong>{{ $isAr ? 'شركة الشحن:' : 'Courier:' }}</strong>
                    {{ $order->carrier_name ?: 'Express Courier' }}</span>
                <span>·</span>
                <span><strong>{{ $isAr ? 'رقم التتبع:' : 'Tracking #:' }}</strong> <code
                        style="color: var(--gold); font-weight: 700;">{{ $order->tracking_number }}</code></span>
                @if ($order->tracking_url)
                    <span>·</span>
                    <a href="{{ $order->tracking_url }}" target="_blank" rel="noopener"
                        class="cust-tracking-link">{{ $isAr ? 'تتبع الشحنة مباشرة' : 'Live Carrier Track' }} ↗</a>
                @endif
            </div>
        @endif
    </div>

    <!-- Items List with AJAX Star Rating -->
    <div class="cust-order-items-list">
        @foreach ($order->items as $item)
            @php
                $rev = $item->product_id ? $userReviews->get($item->product_id) : null;
            @endphp
            <div class="cust-item-row">
                <div class="cust-item-info-col">
                    <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="cust-item-thumb"
                        onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=120&q=80'">
                    <div>
                        <div class="cust-item-name">
                            @if ($item->product)
                                <a href="{{ loc_route('products.show', $item->product->slug) }}"
                                    class="cust-item-link">{{ $item->product_name }}</a>
                            @else
                                {{ $item->product_name }}
                            @endif
                        </div>

                        <!-- Instant Star Rating directly underneath product name -->
                        @if ($item->product)
                            <div class="instant-rating-inline" data-product-id="{{ $item->product_id }}"
                                data-current-rating="{{ $rev ? $rev->rating : 0 }}" data-is-auth="1"
                                style="margin-top: 0.25rem; margin-bottom: 0.25rem;">
                                <div class="instant-stars-group" role="group"
                                    aria-label="{{ $isAr ? 'تقييم المنتج' : 'Rate Product' }}">
                                    @for ($s = 1; $s <= 5; $s++)
                                        <button type="button"
                                            class="instant-star-btn {{ $rev && $rev->rating >= $s ? 'is-active' : '' }}"
                                            data-star="{{ $s }}"
                                            aria-label="{{ $s }} {{ $isAr ? 'نجوم' : 'stars' }}"
                                            title="{{ $s }} {{ $isAr ? 'نجوم' : 'stars' }}">
                                            ★
                                        </button>
                                    @endfor
                                </div>
                                <span class="instant-rating-feedback">
                                    @if ($rev)
                                        <span class="rating-text-active">{{ $isAr ? 'تقييمك:' : 'Your Rating:' }}
                                            <strong class="rating-num tabular">{{ $rev->rating }}★</strong></span>
                                    @else
                                        <span
                                            class="rating-text-prompt">{{ $isAr ? 'انقر لتقييم المنتج' : 'Rate this item' }}</span>
                                    @endif
                                </span>
                            </div>
                        @endif

                        <div class="cust-item-qty-price tabular">
                            {{ $isAr ? 'الكمية:' : 'Qty:' }} {{ $item->quantity }} × EGP
                            {{ number_format($item->price, 2) }}
                        </div>
                    </div>
                </div>

                <div class="cust-item-action-col">
                    <div class="cust-item-total tabular">
                        EGP {{ number_format($item->subtotal, 2) }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Transparent Mathematical Cost Breakdown & Address -->
    <div class="cust-order-summary-footer">
        <div class="cust-order-shipping-dest">
            <div
                style="font-size: 0.75rem; text-transform: uppercase; color: var(--ink-3); font-weight: 700; margin-bottom: 0.25rem;">
                📍 {{ $isAr ? 'وجهة التوصيل' : 'Delivery Destination' }}
            </div>
            <div style="font-size: 0.875rem; color: var(--ink); font-weight: 500;">{{ $order->customer_name }}</div>
            <div style="font-size: 0.8125rem; color: var(--ink-2);">{{ $order->shipping_address }},
                {{ $order->city }}</div>
            <div style="font-size: 0.8125rem; color: var(--ink-3);">📞 {{ $order->customer_phone }} ·
                {{ $order->payment_method_label }}</div>
        </div>

        <div class="cust-order-math-breakdown">
            <div class="math-row">
                <span>{{ $isAr ? 'المجموع الفرعي:' : 'Subtotal:' }}</span>
                <span class="tabular">EGP {{ number_format($order->subtotal, 2) }}</span>
            </div>
            @if ($order->discount > 0)
                <div class="math-row discount-row">
                    <span>{{ $isAr ? 'الخصم الترويجي:' : 'Discount:' }}</span>
                    <span class="tabular">-EGP {{ number_format($order->discount, 2) }}</span>
                </div>
            @endif
            <div class="math-row">
                <span>{{ $isAr ? 'رسوم الشحن والتوصيل:' : 'Shipping:' }}</span>
                <span class="tabular">
                    @if ($order->shipping_fee == 0)
                        <span style="color: #10b981; font-weight: 600;">{{ $isAr ? 'مجاني' : 'Free' }}</span>
                    @else
                        EGP {{ number_format($order->shipping_fee, 2) }}
                    @endif
                </span>
            </div>
            <div class="math-row total-row">
                <span>{{ $isAr ? 'الإجمالي النهائي:' : 'Final Total:' }}</span>
                <span class="math-grand-total tabular">EGP {{ number_format($order->total, 2) }}</span>
            </div>
        </div>
    </div>

    <!-- Order Actions Bar -->
    <div class="cust-order-action-bar">
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <!-- Invoice Button -->
            <a href="{{ loc_route('account.orders.invoice', $order->id) }}" target="_blank"
                class="btn btn-secondary btn-sm" style="font-size: 0.75rem; padding: 0.35rem 0.75rem;">
                <span>📄 {{ $isAr ? 'عرض وطباعة الفاتورة' : 'View / Print Invoice' }}</span>
            </a>

            <!-- Need Help Button -->
            <button type="button" class="btn btn-ghost btn-sm"
                style="font-size: 0.75rem; border: 1px solid var(--border);"
                onclick="openNewSupportTicketModal('{{ $order->id }}')">
                <span>💬 {{ $isAr ? 'مساعدة في هذا الطلب' : 'Need Help with this Order?' }}</span>
            </button>
        </div>

        <div>
            <!-- Cancel Button (Only if status is pending!) -->
            @if ($order->canBeCancelled())
                <button type="button" class="btn btn-ghost btn-sm"
                    style="color: #ef4444; border: 1px solid rgba(239,68,68,0.3); font-size: 0.75rem;"
                    onclick="openCancelOrderModal('{{ $order->id }}', '{{ $order->order_number }}')">
                    <span>✕ {{ $isAr ? 'إلغاء الطلب' : 'Cancel Order' }}</span>
                </button>
            @endif
        </div>
    </div>
</div>
