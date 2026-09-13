<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ app()->getLocale() === 'ar' ? 'فاتورة طلب #' . $order->order_number : 'Invoice #' . $order->order_number }} — Ebadah Company</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Cormorant+Garamond:wght@500;600;700&family=DM+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css'])
    
    <style>
        :root {
            --inv-bg: #fcfbf9;
            --inv-surface: #ffffff;
            --inv-ink: #141312;
            --inv-ink-2: #5c5854;
            --inv-ink-3: #8a8580;
            --inv-border: #eae6df;
            --inv-gold: #c5a059;
        }

        body {
            background: var(--inv-bg);
            color: var(--inv-ink);
            font-family: {{ app()->getLocale() === 'ar' ? "'Cairo', sans-serif" : "'Plus Jakarta Sans', sans-serif" }};
            margin: 0;
            padding: 2rem 1rem;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .invoice-actions-bar {
            width: 100%;
            max-width: 800px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .invoice-sheet {
            width: 100%;
            max-width: 800px;
            background: var(--inv-surface);
            border: 1px solid var(--inv-border);
            border-radius: 1rem;
            padding: 2.5rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
            box-sizing: border-box;
        }

        .inv-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid var(--inv-border);
            padding-bottom: 1.5rem;
            margin-bottom: 1.5rem;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .inv-brand-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--inv-ink);
            margin: 0 0 0.25rem 0;
        }

        .inv-brand-sub {
            font-size: 0.8125rem;
            color: var(--inv-ink-2);
            margin: 0;
        }

        .inv-meta-block {
            text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};
        }

        .inv-number {
            font-family: 'DM Mono', monospace;
            font-weight: 700;
            font-size: 1.125rem;
            color: var(--inv-gold);
            margin: 0 0 0.25rem 0;
        }

        .inv-date {
            font-size: 0.8125rem;
            color: var(--inv-ink-2);
            margin: 0;
        }

        .inv-grid-two {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
            background: #faf8f5;
            padding: 1.25rem;
            border-radius: 0.75rem;
            border: 1px solid var(--inv-border);
        }

        .inv-col-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--inv-ink-3);
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .inv-person-name {
            font-weight: 600;
            font-size: 0.9375rem;
            margin-bottom: 0.25rem;
        }

        .inv-person-detail {
            font-size: 0.8125rem;
            color: var(--inv-ink-2);
            line-height: 1.5;
            margin: 0;
        }

        .inv-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
        }

        .inv-table th {
            text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--inv-ink-3);
            border-bottom: 1px solid var(--inv-border);
            padding: 0.75rem 0.5rem;
        }

        .inv-table td {
            padding: 1rem 0.5rem;
            border-bottom: 1px solid var(--inv-border);
            font-size: 0.875rem;
            vertical-align: middle;
        }

        .inv-thumb {
            width: 44px;
            height: 44px;
            border-radius: 0.375rem;
            object-fit: cover;
            border: 1px solid var(--inv-border);
        }

        .inv-totals-box {
            max-width: 340px;
            margin-inline-start: auto;
            background: #faf8f5;
            border: 1px solid var(--inv-border);
            border-radius: 0.75rem;
            padding: 1.25rem;
        }

        .inv-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.875rem;
            margin-bottom: 0.6rem;
            color: var(--inv-ink-2);
        }

        .inv-total-row.grand-total {
            border-top: 1px dashed var(--inv-border);
            padding-top: 0.75rem;
            margin-top: 0.75rem;
            margin-bottom: 0;
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--inv-ink);
        }

        .inv-grand-price {
            color: var(--inv-gold);
            font-family: 'DM Mono', monospace;
            font-size: 1.25rem;
        }

        .inv-footer {
            margin-top: 2.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--inv-border);
            text-align: center;
            font-size: 0.75rem;
            color: var(--inv-ink-3);
            line-height: 1.6;
        }

        @media (max-width: 640px) {
            body {
                padding: 1rem 0.5rem;
            }
            .invoice-sheet {
                padding: 1.25rem 1rem;
                border-radius: 0.75rem;
            }
            .inv-grid-two {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            .inv-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .inv-meta-block {
                text-align: inherit;
                width: 100%;
                border-top: 1px dashed var(--inv-border);
                padding-top: 0.75rem;
            }
            .inv-totals-box {
                max-width: 100%;
            }
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .invoice-actions-bar {
                display: none !important;
            }
            .invoice-sheet {
                border: none;
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="invoice-actions-bar">
        <a href="{{ loc_route('account') }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 0.5rem;">
            <span>←</span>
            <span>{{ app()->getLocale() === 'ar' ? 'العودة لبوابة الحساب' : 'Back to Account' }}</span>
        </a>

        <div style="display: flex; gap: 0.5rem;">
            <button onclick="window.print()" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 6 2 18 2 18 9"></polyline>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                    <rect x="6" y="14" width="12" height="8"></rect>
                </svg>
                <span>{{ app()->getLocale() === 'ar' ? 'طباعة الفاتورة' : 'Print Invoice' }}</span>
            </button>
        </div>
    </div>

    <div class="invoice-sheet">
        <!-- Header -->
        <div class="inv-header">
            <div>
                <h1 class="inv-brand-name">EBADAH COMPANY</h1>
                <p class="inv-brand-sub">{{ app()->getLocale() === 'ar' ? 'شركة عباده للأجهزة الكهربائية وأدوات المطبخ الفاخرة' : 'Culinary Arts & Heirloom Kitchen Appliances' }}</p>
                <p class="inv-brand-sub">Cairo, Egypt · contact@ebadahcompany.com · +20 100 000 0000</p>
            </div>
            <div class="inv-meta-block">
                <div class="inv-number">{{ $order->order_number }}</div>
                <div class="inv-date">{{ $order->created_at->format('F d, Y') }}</div>
                <div style="margin-top: 0.5rem; display: flex; flex-direction: column; gap: 0.25rem; align-items: flex-end;">
                    <span class="badge {{ $order->status_badge_class }}" style="padding: 0.25rem 0.6rem; font-size: 0.75rem;">
                        {{ $order->isCompleted() ? '✓ ' : '' }}{{ $order->status_label }}
                    </span>
                    @if($order->isCompleted())
                        <span style="font-size: 0.7rem; color: #10b981; font-weight: 700;">
                            ✓ {{ app()->getLocale() === 'ar' ? 'معاملة مسددة بالكامل' : 'Transaction Settled & Paid' }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Customer & Order Meta -->
        <div class="inv-grid-two">
            <div>
                <div class="inv-col-title">{{ app()->getLocale() === 'ar' ? 'بيانات العميل والتوصيل' : 'Billed & Shipped To' }}</div>
                <div class="inv-person-name">{{ $order->customer_name }}</div>
                <p class="inv-person-detail">{{ $order->shipping_address }}</p>
                <p class="inv-person-detail">{{ $order->city }}, {{ $order->governorate }}</p>
                <p class="inv-person-detail">{{ $order->customer_phone }} · {{ $order->customer_email }}</p>
            </div>
            <div>
                <div class="inv-col-title">{{ app()->getLocale() === 'ar' ? 'تفاصيل الدفع والشحن' : 'Payment & Delivery Info' }}</div>
                <div class="inv-person-detail"><strong>{{ app()->getLocale() === 'ar' ? 'طريقة الدفع:' : 'Payment Method:' }}</strong> {{ $order->payment_method_label }}</div>
                <div class="inv-person-detail"><strong>{{ app()->getLocale() === 'ar' ? 'حالة الدفع:' : 'Payment Status:' }}</strong> {{ $order->payment_status_label }}</div>
                @if($order->tracking_number)
                    <div class="inv-person-detail" style="margin-top: 0.35rem;"><strong>{{ app()->getLocale() === 'ar' ? 'رقم التتبع:' : 'Tracking #:' }}</strong> <span style="font-family: monospace;">{{ $order->tracking_number }}</span> ({{ $order->carrier_name ?: 'Courier' }})</div>
                @endif
                @if($order->notes)
                    <div class="inv-person-detail" style="margin-top: 0.35rem;"><strong>{{ app()->getLocale() === 'ar' ? 'ملاحظات:' : 'Notes:' }}</strong> {{ $order->notes }}</div>
                @endif
            </div>
        </div>

        <!-- Items Table -->
        <table class="inv-table">
            <thead>
                <tr>
                    <th style="width: 50px;"></th>
                    <th>{{ app()->getLocale() === 'ar' ? 'المنتج' : 'Product' }}</th>
                    <th style="text-align: center;">{{ app()->getLocale() === 'ar' ? 'الكمية' : 'Qty' }}</th>
                    <th style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};">{{ app()->getLocale() === 'ar' ? 'سعر الوحدة' : 'Unit Price' }}</th>
                    <th style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};">{{ app()->getLocale() === 'ar' ? 'الإجمالي' : 'Subtotal' }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>
                            <img src="{{ $item->image_url }}" alt="" class="inv-thumb" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=80&q=80'">
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $item->product_name }}</div>
                            @if(app()->getLocale() === 'ar' && $item->product_name_en)
                                <div style="font-size: 0.75rem; color: var(--inv-ink-3);">{{ $item->product_name_en }}</div>
                            @endif
                        </td>
                        <td style="text-align: center; font-weight: 600;">{{ $item->quantity }}</td>
                        <td style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }}; font-family: 'DM Mono', monospace;">EGP {{ number_format($item->price, 2) }}</td>
                        <td style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }}; font-weight: 600; font-family: 'DM Mono', monospace;">EGP {{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals Calculation Block -->
        <div class="inv-totals-box">
            <div class="inv-total-row">
                <span>{{ app()->getLocale() === 'ar' ? 'المجموع الفرعي للمنتجات' : 'Items Subtotal' }}</span>
                <span style="font-family: 'DM Mono', monospace;">EGP {{ number_format($order->subtotal, 2) }}</span>
            </div>
            
            @if($order->discount > 0)
                <div class="inv-total-row" style="color: #10b981;">
                    <span>{{ app()->getLocale() === 'ar' ? 'الخصم الترويجي' : 'Promotional Discount' }}</span>
                    <span style="font-family: 'DM Mono', monospace;">-EGP {{ number_format($order->discount, 2) }}</span>
                </div>
            @endif

            <div class="inv-total-row">
                <span>{{ app()->getLocale() === 'ar' ? 'رسوم الشحن والتوصيل' : 'Shipping & Handling' }}</span>
                <span style="font-family: 'DM Mono', monospace;">
                    @if($order->shipping_fee == 0)
                        <span style="color: #10b981; font-weight: 600;">{{ app()->getLocale() === 'ar' ? 'شحن مجاني' : 'Free' }}</span>
                    @else
                        EGP {{ number_format($order->shipping_fee, 2) }}
                    @endif
                </span>
            </div>

            <div class="inv-total-row">
                <span>{{ app()->getLocale() === 'ar' ? 'ضريبة القيمة المضافة (مشمولة)' : 'Taxes / VAT (Included)' }}</span>
                <span style="font-family: 'DM Mono', monospace;">EGP 0.00</span>
            </div>

            <div class="inv-total-row grand-total">
                <span>{{ app()->getLocale() === 'ar' ? 'الإجمالي النهائي' : 'Final Total' }}</span>
                <span class="inv-grand-price">EGP {{ number_format($order->total, 2) }}</span>
            </div>
        </div>

        <!-- Footer -->
        <div class="inv-footer">
            <p>{{ app()->getLocale() === 'ar' ? 'نشكركم لاختياركم شركة عباده. للأجهزة الكهربائية وأواني الطهي الفاخرة.' : 'Thank you for your business with Ebadah Company. Haute Cuisine & Culinary Arts.' }}</p>
            <p>{{ app()->getLocale() === 'ar' ? 'إذا كان لديكم أي استفسار، يرجى زيارة بوابة الدعم الفني من حسابكم أو مراسلتنا عبر البريد الإلكتروني.' : 'For any inquiries or returns, please reach out via your Customer Account Support Hub or contact us directly.' }}</p>
        </div>
    </div>

</body>
</html>
