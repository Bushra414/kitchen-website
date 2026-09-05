@extends('admin.layout')

@section('title', 'Maison & Co. — Management Dashboard')
@section('page_title', 'Store Overview & Analytics')

@section('admin_content')
<div class="admin-dashboard-container">

    <!-- KPI Metric Cards Grid -->
    <div class="admin-kpi-grid">
        
        <!-- Total Products Card -->
        <div class="admin-kpi-card">
            <div class="admin-kpi-header">
                <span class="admin-kpi-title">Active Products</span>
                <span class="admin-kpi-icon">📦</span>
            </div>
            <div class="admin-kpi-val tabular">{{ $activeProducts }} <span style="font-size: 0.875rem; color: var(--ink-3);">/ {{ $totalProducts }} total</span></div>
            <div class="admin-kpi-sub">
                <a href="{{ route('admin.products.index') }}" style="color: var(--gold); text-decoration: underline;">Manage catalog →</a>
            </div>
        </div>

        <!-- Orders & Sales Card -->
        <div class="admin-kpi-card">
            <div class="admin-kpi-header">
                <span class="admin-kpi-title">Total Orders</span>
                <span class="admin-kpi-icon">🛒</span>
            </div>
            <div class="admin-kpi-val tabular">{{ $totalOrders }}</div>
            <div class="admin-kpi-sub">
                <span style="color: {{ $pendingOrders > 0 ? '#f59e0b' : '#10b981' }}; font-weight: 600;">{{ $pendingOrders }} pending fulfillment</span>
            </div>
        </div>

        <!-- Revenue Card -->
        <div class="admin-kpi-card">
            <div class="admin-kpi-header">
                <span class="admin-kpi-title">This Month's Revenue</span>
                <span class="admin-kpi-icon">💰</span>
            </div>
            <div class="admin-kpi-val tabular" style="color: var(--gold);">EGP {{ number_format($monthRevenue, 0) }}</div>
            <div class="admin-kpi-sub">
                <span style="color: var(--ink-3);">Lifetime: EGP {{ number_format($totalRevenue, 0) }}</span>
            </div>
        </div>

        <!-- Active Deals & Promos -->
        <div class="admin-kpi-card">
            <div class="admin-kpi-header">
                <span class="admin-kpi-title">Deals &amp; Promos</span>
                <span class="admin-kpi-icon">✦</span>
            </div>
            <div class="admin-kpi-val tabular">{{ $activeDeals + $activePromotions }} <span style="font-size: 0.875rem; color: var(--ink-3);">active campaigns</span></div>
            <div class="admin-kpi-sub">
                <span>{{ $activeDeals }} flash deals · {{ $activePromotions }} promo codes</span>
            </div>
        </div>

    </div>

    <!-- Quick Actions Toolbar -->
    <div class="admin-quick-toolbar" style="display: flex; gap: 0.75rem; margin-bottom: 2rem; flex-wrap: wrap;">
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
            <span>+ Create New Product</span>
        </a>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-secondary btn-sm">
            <span>+ New Category</span>
        </a>
        <a href="{{ route('admin.deals.create') }}" class="btn btn-secondary btn-sm">
            <span>+ Launch Deal</span>
        </a>
        <a href="{{ route('admin.promotions.create') }}" class="btn btn-secondary btn-sm">
            <span>+ Add Promo Code</span>
        </a>
    </div>

    <!-- Main Dashboard Split: Recent Orders & Status Analytics -->
    <div class="admin-dashboard-split">

        <!-- Left: Recent Orders Table -->
        <div class="admin-panel" style="flex: 1.8;">
            <div class="admin-panel-header">
                <div>
                    <h3 class="admin-panel-title">Recent Orders</h3>
                    <p class="admin-panel-desc">Latest customer purchases and fulfillment status.</p>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">View All Orders</a>
            </div>

            <div class="admin-table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order->id) }}" style="font-family: var(--font-mono); font-weight: 700; color: var(--gold);">
                                        {{ $order->order_number }}
                                    </a>
                                </td>
                                <td>
                                    <div style="font-weight: 600;">{{ $order->customer_name }}</div>
                                    <div style="font-size: 0.75rem; color: var(--ink-3);">{{ $order->city }}</div>
                                </td>
                                <td class="tabular">{{ $order->items->sum('quantity') }} items</td>
                                <td class="tabular" style="font-weight: 600;">EGP {{ number_format($order->total, 2) }}</td>
                                <td>
                                    <span class="badge {{ $order->status_badge_class }}">
                                        {{ $order->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <span style="font-size: 0.75rem; text-transform: uppercase;" class="tabular">
                                        {{ $order->payment_method }} ({{ $order->payment_status }})
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-secondary btn-sm" style="padding: 0.25rem 0.6rem; font-size: 0.75rem;">
                                        Manage
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 2rem; color: var(--ink-3);">
                                    No orders placed yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right: Order Breakdown Chart & Low Stock Alerts -->
        <div class="admin-panel-column" style="flex: 1; display: flex; flex-direction: column; gap: 1.5rem;">
            
            <!-- Order Distribution Chart -->
            <div class="admin-panel">
                <h3 class="admin-panel-title" style="margin-bottom: 1rem;">Order Status Breakdown</h3>
                <div style="position: relative; height: 200px; width: 100%;">
                    <canvas id="orderStatusChart"></canvas>
                </div>
            </div>

            <!-- Low Stock Warnings -->
            <div class="admin-panel">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <h3 class="admin-panel-title" style="font-size: 1.0625rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span style="color: #f59e0b;">⚠</span>
                        <span>Inventory Alerts ({{ $lowStockProducts->count() }})</span>
                    </h3>
                </div>

                @if($lowStockProducts->isNotEmpty())
                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        @foreach($lowStockProducts->take(4) as $lsp)
                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.5rem 0.75rem; background: var(--bg-alt); border-radius: 0.5rem; font-size: 0.8125rem;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; overflow: hidden;">
                                    <img src="{{ $lsp->image_url }}" alt="" style="width: 28px; height: 28px; object-fit: cover; border-radius: 4px;">
                                    <span style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 130px;">{{ $lsp->name_en }}</span>
                                </div>
                                <span class="badge badge-warning tabular" style="font-size: 0.6875rem;">{{ $lsp->stock }} left</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p style="color: var(--ink-3); font-size: 0.8125rem; margin: 0;">All inventory levels are healthy.</p>
                @endif
            </div>

        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('orderStatusChart');
        if (ctx) {
            const counts = @json($orderStatusCounts);
            const getLegendColor = () => document.documentElement.getAttribute('data-theme') === 'light' ? '#475569' : '#94a3b8';
            
            const chart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Pending', 'Confirmed', 'Processing', 'Shipped', 'Delivered', 'Cancelled'],
                    datasets: [{
                        data: [
                            counts.pending || 0,
                            counts.confirmed || 0,
                            counts.processing || 0,
                            counts.shipped || 0,
                            counts.delivered || 0,
                            counts.cancelled || 0
                        ],
                        backgroundColor: [
                            '#f59e0b',
                            '#3b82f6',
                            '#8b5cf6',
                            '#06b6d4',
                            '#10b981',
                            '#ef4444'
                        ],
                        borderWidth: 0,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: getLegendColor(),
                                font: { size: 11, family: 'Plus Jakarta Sans' },
                                boxWidth: 10,
                                padding: 12
                            }
                        }
                    },
                    cutout: '70%'
                }
            });

            // Re-render chart legend text color when theme is toggled
            const observer = new MutationObserver(() => {
                if (chart && chart.options && chart.options.plugins && chart.options.plugins.legend) {
                    chart.options.plugins.legend.labels.color = getLegendColor();
                    chart.update();
                }
            });
            observer.observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
        }
    });
</script>
@endpush
