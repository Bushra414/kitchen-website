<div class="admin-table-responsive">
    <table class="admin-table">
        <thead>
            <tr>
                <th>{{ __('admin.orders.th_order_num') }}</th>
                <th>{{ __('admin.orders.th_customer_details') }}</th>
                <th>{{ __('admin.orders.th_destination') }}</th>
                <th>{{ __('admin.orders.th_items_count') }}</th>
                <th>{{ __('admin.orders.th_total_amount') }}</th>
                <th>{{ __('admin.orders.th_payment') }}</th>
                <th>{{ __('admin.orders.th_status') }}</th>
                <th>{{ __('admin.orders.th_placed_on') }}</th>
                <th style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};">{{ __('admin.orders.th_action') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>
                        <a href="{{ route('admin.orders.show', $order->id) }}"
                            style="font-family: var(--font-mono); font-weight: 700; color: var(--gold);">
                            {{ $order->order_number }}
                        </a>
                    </td>
                    <td>
                        <div style="font-weight: 600; font-size: 0.875rem; color: var(--ink);">
                            {{ $order->customer_name }}</div>
                        <div style="font-size: 0.75rem; color: var(--ink-3);" class="tabular">
                            {{ $order->customer_phone }}</div>
                    </td>
                    <td>
                        <div style="font-size: 0.8125rem;">{{ $order->city }}, {{ $order->governorate }}
                        </div>
                    </td>
                    <td class="tabular">
                        <span class="badge badge-neutral">{{ __('admin.orders.pcs', ['count' => $order->items->sum('quantity')]) }}</span>
                    </td>
                    <td>
                        <span class="tabular" style="font-weight: 700; color: var(--ink);">EGP
                            {{ number_format($order->total, 2) }}</span>
                    </td>
                    <td>
                        <span
                            class="badge {{ $order->payment_status === 'paid' ? 'badge-success' : 'badge-warning' }}"
                            style="font-size: 0.6875rem; text-transform: uppercase;">
                            {{ $order->payment_status === 'paid' ? '✓ ' : '' }}{{ $order->payment_method }} · {{ $order->payment_status }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $order->status_badge_class }}">
                            {{ $order->isCompleted() ? '✓ ' : '' }}{{ $order->status_label }}
                        </span>
                    </td>
                    <td style="font-size: 0.75rem; color: var(--ink-3);" class="tabular">
                        {{ $order->created_at->format('M d, H:i') }}
                    </td>
                    <td style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-secondary btn-sm"
                            style="padding: 0.25rem 0.65rem; font-size: 0.75rem;">
                            {{ __('admin.orders.view_update') }}
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 3rem; color: var(--ink-3);">
                        {{ __('admin.orders.no_orders') }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($orders->hasPages())
    <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--border-subtle);">
        {{ $orders->links() }}
    </div>
@endif
