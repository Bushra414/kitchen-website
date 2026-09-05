@extends('admin.layout')

@section('title', 'Manage Orders — Maison & Co.')
@section('page_title', 'Orders &amp; Sales Management')

@section('admin_content')
<div class="admin-orders-page">

    <div class="admin-header-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h3 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 600; color: var(--ink); margin: 0;">Customer Orders ({{ $orders->total() }})</h3>
            <p style="color: var(--ink-3); font-size: 0.8125rem; margin: 0;">Track shipments, verify payments, and manage fulfillment workflows.</p>
        </div>
    </div>

    <!-- Status Filter Pills Tabs -->
    <div style="display: flex; gap: 0.5rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
        <a href="{{ route('admin.orders.index') }}" class="btn {{ !request('status') ? 'btn-primary' : 'btn-secondary' }} btn-sm">
            All ({{ $statusCounts['all'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="btn {{ request('status') === 'pending' ? 'btn-primary' : 'btn-secondary' }} btn-sm">
            Pending ({{ $statusCounts['pending'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'confirmed']) }}" class="btn {{ request('status') === 'confirmed' ? 'btn-primary' : 'btn-secondary' }} btn-sm">
            Confirmed ({{ $statusCounts['confirmed'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" class="btn {{ request('status') === 'processing' ? 'btn-primary' : 'btn-secondary' }} btn-sm">
            Processing ({{ $statusCounts['processing'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'shipped']) }}" class="btn {{ request('status') === 'shipped' ? 'btn-primary' : 'btn-secondary' }} btn-sm">
            Shipped ({{ $statusCounts['shipped'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'delivered']) }}" class="btn {{ request('status') === 'delivered' ? 'btn-primary' : 'btn-secondary' }} btn-sm">
            Delivered ({{ $statusCounts['delivered'] }})
        </a>
    </div>

    <!-- Search Toolbar -->
    <form method="GET" action="{{ route('admin.orders.index') }}" class="admin-filter-toolbar">
        <div style="flex: 1; min-width: 260px;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by order #, customer name, email, phone..." class="form-input" style="height: 40px; font-size: 0.875rem;">
        </div>

        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif

        <button type="submit" class="btn btn-secondary btn-sm" style="height: 40px;">Search</button>
        @if(request()->hasAny(['q', 'status']))
            <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost btn-sm" style="height: 40px;">Clear</a>
        @endif
    </form>

    <!-- Orders Table -->
    <div class="admin-panel" style="padding: 0; overflow: hidden; margin-top: 1.5rem;">
        <div class="admin-table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer Details</th>
                        <th>Destination</th>
                        <th>Items Count</th>
                        <th>Total Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Placed On</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('admin.orders.show', $order->id) }}" style="font-family: var(--font-mono); font-weight: 700; color: var(--gold);">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td>
                                <div style="font-weight: 600; font-size: 0.875rem; color: var(--ink);">{{ $order->customer_name }}</div>
                                <div style="font-size: 0.75rem; color: var(--ink-3);" class="tabular">{{ $order->customer_phone }}</div>
                            </td>
                            <td>
                                <div style="font-size: 0.8125rem;">{{ $order->city }}, {{ $order->governorate }}</div>
                            </td>
                            <td class="tabular">
                                <span class="badge badge-neutral">{{ $order->items->sum('quantity') }} pcs</span>
                            </td>
                            <td>
                                <span class="tabular" style="font-weight: 700; color: var(--ink);">EGP {{ number_format($order->total, 2) }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $order->payment_status === 'paid' ? 'badge-success' : 'badge-warning' }}" style="font-size: 0.6875rem; text-transform: uppercase;">
                                    {{ $order->payment_method }} · {{ $order->payment_status }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $order->status_badge_class }}">
                                    {{ $order->status_label }}
                                </span>
                            </td>
                            <td style="font-size: 0.75rem; color: var(--ink-3);" class="tabular">
                                {{ $order->created_at->format('M d, H:i') }}
                            </td>
                            <td style="text-align: right;">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-secondary btn-sm" style="padding: 0.25rem 0.65rem; font-size: 0.75rem;">
                                    View / Update
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 3rem; color: var(--ink-3);">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--border-subtle);">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
