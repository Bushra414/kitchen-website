@extends('admin.layout')

@section('title', "Order #{$order->order_number} — Maison & Co.")
@section('page_title', "Order #{$order->order_number}")

@section('admin_content')
<div class="admin-order-detail-page">

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">← Back to Orders</a>
            <span class="badge {{ $order->status_badge_class }}" style="font-size: 0.875rem; padding: 0.35rem 0.85rem;">
                {{ $order->status_label }}
            </span>
        </div>
        <div style="color: var(--ink-3); font-size: 0.875rem;" class="tabular">
            Placed on {{ $order->created_at->format('F d, Y \a\t H:i') }}
        </div>
    </div>

    <div class="admin-dashboard-split">

        <!-- Left: Line Items & Totals -->
        <div class="admin-panel" style="flex: 1.8;">
            <h3 class="admin-panel-title" style="margin-bottom: 1.25rem;">Order Line Items ({{ $order->items->sum('quantity') }} items)</h3>

            <div class="admin-table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">Item</th>
                            <th>Product Name</th>
                            <th>SKU</th>
                            <th>Unit Price</th>
                            <th>Quantity</th>
                            <th style="text-align: right;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <img src="{{ $item->image ?? 'https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=80&q=80' }}" alt="" class="admin-table-thumb">
                                </td>
                                <td>
                                    <div style="font-weight: 600; font-size: 0.875rem;">{{ $item->product_name_en }}</div>
                                    <div style="font-size: 0.75rem; color: var(--ink-3); font-family: 'Cairo', sans-serif;">{{ $item->product_name_ar }}</div>
                                </td>
                                <td>
                                    <span class="tabular" style="font-family: var(--font-mono); font-size: 0.75rem; color: var(--gold);">{{ $item->sku }}</span>
                                </td>
                                <td class="tabular">EGP {{ number_format($item->price, 2) }}</td>
                                <td class="tabular">{{ $item->quantity }}</td>
                                <td class="tabular" style="text-align: right; font-weight: 600;">EGP {{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Totals Block -->
            <div style="max-width: 320px; margin-left: auto; margin-top: 1.5rem; border-top: 1px solid var(--border-subtle); padding-top: 1rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.875rem;">
                    <span style="color: var(--ink-3);">Subtotal:</span>
                    <span class="tabular">EGP {{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.875rem;">
                    <span style="color: var(--ink-3);">Discount:</span>
                    <span class="tabular">-EGP {{ number_format($order->discount, 2) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.875rem;">
                    <span style="color: var(--ink-3);">Shipping Fee:</span>
                    <span class="tabular">{{ $order->shipping_fee > 0 ? 'EGP ' . number_format($order->shipping_fee, 2) : 'FREE' }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--border); font-size: 1.125rem; font-weight: 700;">
                    <span>Grand Total:</span>
                    <span class="tabular" style="color: var(--gold);">EGP {{ number_format($order->total, 2) }}</span>
                </div>
            </div>

            @if($order->notes)
                <div style="margin-top: 1.5rem; padding: 1rem; background: var(--bg-alt); border-radius: 0.75rem; border-left: 3px solid var(--gold); font-size: 0.875rem;">
                    <strong>Customer Special Instructions:</strong>
                    <p style="margin: 0.25rem 0 0 0; color: var(--ink-2);">{{ $order->notes }}</p>
                </div>
            @endif
        </div>

        <!-- Right: Status Update & Customer Profile -->
        <div class="admin-panel-column" style="flex: 1; display: flex; flex-direction: column; gap: 1.5rem;">
            
            <!-- Update Order Status Panel -->
            <div class="admin-panel">
                <h3 class="admin-panel-title" style="margin-bottom: 1.25rem;">Update Order Status</h3>

                <form method="POST" action="{{ route('admin.orders.status', $order->id) }}">
                    @csrf
                    @method('PATCH')

                    <div class="form-group">
                        <label class="form-label" for="status">Fulfillment Status</label>
                        <select id="status" name="status" class="form-input">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending (قيد الانتظار)</option>
                            <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>Confirmed (تم التأكيد)</option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing / Packing (جاري التحضير)</option>
                            <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped (تم الشحن)</option>
                            <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered (تم التوصيل)</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled (ملغي)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="payment_status">Payment Status</label>
                        <select id="payment_status" name="payment_status" class="form-input">
                            <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Failed / Refunded</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm" style="width: 100%; height: 42px; margin-top: 0.5rem;">
                        <span>Save Status Changes</span>
                    </button>
                </form>
            </div>

            <!-- Customer Destination Profile -->
            <div class="admin-panel">
                <h3 class="admin-panel-title" style="margin-bottom: 1rem;">Customer Destination</h3>
                
                <div style="font-size: 0.875rem; line-height: 1.7;">
                    <div style="font-weight: 700; font-size: 1rem; color: var(--ink); margin-bottom: 0.25rem;">{{ $order->customer_name }}</div>
                    <div style="color: var(--ink-3);">✉ {{ $order->customer_email }}</div>
                    <div style="color: var(--ink-3);" class="tabular">📞 {{ $order->customer_phone }}</div>
                    <div style="margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--border-subtle);">
                        <strong>Delivery Address:</strong>
                        <p style="margin: 0.25rem 0 0 0; color: var(--ink-2);">{{ $order->shipping_address }}<br>{{ $order->city }}, {{ $order->governorate }}, Egypt</p>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
