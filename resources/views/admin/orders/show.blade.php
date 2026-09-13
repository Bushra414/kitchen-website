@extends('admin.layout')

@section('title', __('admin.orders.detail_title', ['number' => $order->order_number]))
@section('page_title', __('admin.orders.detail_page_title', ['number' => $order->order_number]))

@section('admin_content')
    <div class="admin-order-detail-page">

        <div
            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">{{ __('admin.orders.back_to_orders') }}</a>
                <span class="badge {{ $order->status_badge_class }}" style="font-size: 0.875rem; padding: 0.35rem 0.85rem;">
                    {{ $order->status_label }}
                </span>
            </div>
            <div style="color: var(--ink-3); font-size: 0.875rem;" class="tabular">
                {{ __('admin.orders.placed_on_date', ['date' => $order->created_at->format('F d, Y \a\t H:i')]) }}
            </div>
        </div>

        <div class="admin-dashboard-split">

            <!-- Left: Line Items & Totals -->
            <div class="admin-panel" style="flex: 1.8;">
                <h3 class="admin-panel-title" style="margin-bottom: 1.25rem;">{{ __('admin.orders.line_items_heading', ['count' => $order->items->sum('quantity')]) }}</h3>

                <div class="admin-table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th style="width: 50px;">{{ __('admin.orders.th_item') }}</th>
                                <th>{{ __('admin.orders.th_product_name') }}</th>
                                <th>{{ __('admin.orders.th_unit_price') }}</th>
                                <th>{{ __('admin.orders.th_quantity') }}</th>
                                <th style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};">{{ __('admin.orders.th_subtotal') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>
                                        <img src="{{ $item->image ?? 'https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=80&q=80' }}"
                                            alt="" class="admin-table-thumb">
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; font-size: 0.875rem;">{{ $item->product_name_en }}
                                        </div>
                                        <div
                                            style="font-size: 0.75rem; color: var(--ink-3); font-family: 'Cairo', sans-serif;">
                                            {{ $item->product_name_ar }}</div>
                                    </td>
                                    <td class="tabular">EGP {{ number_format($item->price, 2) }}</td>
                                    <td class="tabular">{{ $item->quantity }}</td>
                                    <td class="tabular" style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }}; font-weight: 600;">EGP
                                        {{ number_format($item->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Totals Block -->
                <div
                    style="max-width: 320px; {{ app()->getLocale() === 'ar' ? 'margin-right: auto;' : 'margin-left: auto;' }} margin-top: 1.5rem; border-top: 1px solid var(--border-subtle); padding-top: 1rem;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.875rem;">
                        <span style="color: var(--ink-3);">{{ __('admin.orders.subtotal') }}</span>
                        <span class="tabular">EGP {{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.875rem;">
                        <span style="color: var(--ink-3);">{{ __('admin.orders.discount') }}</span>
                        <span class="tabular">-EGP {{ number_format($order->discount, 2) }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.875rem;">
                        <span style="color: var(--ink-3);">{{ __('admin.orders.shipping_fee') }}</span>
                        <span
                            class="tabular">{{ $order->shipping_fee > 0 ? 'EGP ' . number_format($order->shipping_fee, 2) : __('admin.orders.free_shipping') }}</span>
                    </div>
                    <div
                        style="display: flex; justify-content: space-between; margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--border); font-size: 1.125rem; font-weight: 700;">
                        <span>{{ __('admin.orders.grand_total') }}</span>
                        <span class="tabular" style="color: var(--gold);">EGP {{ number_format($order->total, 2) }}</span>
                    </div>
                </div>

                @if ($order->notes)
                    <div
                        style="margin-top: 1.5rem; padding: 1rem; background: var(--bg-alt); border-radius: 0.75rem; {{ app()->getLocale() === 'ar' ? 'border-right: 3px solid var(--gold);' : 'border-left: 3px solid var(--gold);' }} font-size: 0.875rem;">
                        <strong>{{ __('admin.orders.special_instructions') }}</strong>
                        <p style="margin: 0.25rem 0 0 0; color: var(--ink-2);">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>

            <!-- Right: Status Update & Customer Profile -->
            <div class="admin-panel-column" style="flex: 1; display: flex; flex-direction: column; gap: 1.5rem;">

                <!-- Transaction Completion Banner -->
                @if($order->isCompleted())
                    <div style="padding: 1rem 1.25rem; border-radius: 0.75rem; background: oklch(68% 0.14 140 / 0.15); border: 1px solid #10b981; color: var(--ink); font-size: 0.875rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem;">
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <span style="font-size: 1.25rem; color: #10b981;">✓</span>
                            <div>
                                <div style="font-weight: 700;">{{ app()->getLocale() === 'ar' ? 'اكتمل التوصيل والمعاملة المالية بنجاح' : 'Delivery & Transaction Completed' }}</div>
                                <div style="font-size: 0.75rem; color: var(--ink-3);">{{ app()->getLocale() === 'ar' ? 'تم تسليم الشحنة وتحصيل وسداد كامل القيمة' : 'Delivered & full payment settled in full.' }}</div>
                            </div>
                        </div>
                        <span class="badge badge-success" style="font-size: 0.75rem;">{{ app()->getLocale() === 'ar' ? 'مسدد ومكتمل' : 'Settled' }}</span>
                    </div>
                @endif

                <!-- Update Order Status Panel -->
                <div class="admin-panel">
                    <h3 class="admin-panel-title" style="margin-bottom: 1.25rem;">{{ __('admin.orders.update_status_heading') }}</h3>

                    <form method="POST" action="{{ route('admin.orders.status', $order->id) }}">
                        @csrf
                        @method('PATCH')

                        @if(!$order->isCompleted())
                            <button type="button" class="btn btn-secondary btn-sm" onclick="completeDeliveryAndTransaction()" style="width: 100%; margin-bottom: 1rem; border-color: #10b981; color: #10b981; font-weight: 600; padding: 0.6rem;">
                                <span>✓ {{ app()->getLocale() === 'ar' ? 'إتمام التوصيل والمعاملة (توصيل + دفع)' : 'Complete Delivery & Transaction (1-Click)' }}</span>
                            </button>
                        @endif

                        <div class="form-group">
                            <label class="form-label" for="status">{{ __('admin.orders.fulfillment_status') }}</label>
                            <select id="status" name="status" class="form-input">
                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>{{ __('admin.orders.status_pending_opt') }}</option>
                                <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>{{ __('admin.orders.status_confirmed_opt') }}</option>
                                <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>{{ __('admin.orders.status_processing_opt') }}</option>
                                <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>{{ __('admin.orders.status_shipped_opt') }}</option>
                                <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>{{ __('admin.orders.status_delivered_opt') }}</option>
                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>{{ __('admin.orders.status_cancelled_opt') }}</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="payment_status">{{ __('admin.orders.payment_status') }}</label>
                            <select id="payment_status" name="payment_status" class="form-input">
                                <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>{{ __('admin.orders.pay_pending_opt') }}</option>
                                <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>{{ __('admin.orders.pay_paid_opt') }}</option>
                                <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>{{ __('admin.orders.pay_failed_opt') }}</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm"
                            style="width: 100%; height: 42px; margin-top: 0.5rem;">
                            <span>{{ __('admin.orders.save_status_changes') }}</span>
                        </button>
                    </form>
                </div>

                <script>
                    function completeDeliveryAndTransaction() {
                        const statusSelect = document.getElementById('status');
                        const paySelect = document.getElementById('payment_status');
                        if (statusSelect) statusSelect.value = 'delivered';
                        if (paySelect) paySelect.value = 'paid';
                        if (statusSelect && statusSelect.form) {
                            statusSelect.form.submit();
                        }
                    }
                </script>

                <!-- Customer Destination Profile -->
                <div class="admin-panel">
                    <h3 class="admin-panel-title" style="margin-bottom: 1rem;">{{ __('admin.orders.customer_destination') }}</h3>

                    <div style="font-size: 0.875rem; line-height: 1.7;">
                        <div style="font-weight: 700; font-size: 1rem; color: var(--ink); margin-bottom: 0.25rem;">
                            {{ $order->customer_name }}</div>
                        <div style="color: var(--ink-3);">✉ {{ $order->customer_email }}</div>
                        <div style="color: var(--ink-3);" class="tabular">📞 {{ $order->customer_phone }}</div>
                        <div style="margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--border-subtle);">
                            <strong>{{ __('admin.orders.delivery_address') }}</strong>
                            <p style="margin: 0.25rem 0 0 0; color: var(--ink-2);">
                                {{ $order->shipping_address }}<br>{{ $order->city }}, {{ $order->governorate }}, {{ __('admin.orders.egypt') }}
                            </p>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>
@endsection
