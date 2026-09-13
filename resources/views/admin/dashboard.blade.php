@extends('admin.layout')

@section('title', __('admin.dashboard.title'))
@section('page_title', __('admin.dashboard.page_title'))

@section('admin_content')
    <div class="admin-dashboard-container">

        <!-- KPI Metric Cards Grid -->
        <div class="admin-kpi-grid">

            <!-- Total Products Card -->
            <div class="admin-kpi-card">
                <div class="admin-kpi-header">
                    <span class="admin-kpi-title">{{ __('admin.dashboard.active_products') }}</span>
                    <span class="admin-kpi-icon">📦</span>
                </div>
                <div class="admin-kpi-val tabular">{{ $activeProducts }} <span
                        style="font-size: 0.875rem; color: var(--ink-3);">{{ __('admin.dashboard.total_suffix', ['total' => $totalProducts]) }}</span></div>
                <div class="admin-kpi-sub">
                    <a href="{{ route('admin.products.index') }}"
                        style="color: var(--gold); text-decoration: underline;">{{ __('admin.dashboard.manage_catalog') }}</a>
                </div>
            </div>

            <!-- Orders & Sales Card -->
            <div class="admin-kpi-card">
                <div class="admin-kpi-header">
                    <span class="admin-kpi-title">{{ __('admin.dashboard.total_orders') }}</span>
                    <span class="admin-kpi-icon">🛒</span>
                </div>
                <div class="admin-kpi-val tabular">{{ $totalOrders }}</div>
                <div class="admin-kpi-sub">
                    <span
                        style="color: {{ $pendingOrders > 0 ? '#f59e0b' : '#10b981' }}; font-weight: 600;">{{ __('admin.dashboard.pending_fulfillment', ['count' => $pendingOrders]) }}</span>
                </div>
            </div>

            <!-- Revenue Card -->
            <div class="admin-kpi-card">
                <div class="admin-kpi-header">
                    <span class="admin-kpi-title">{{ __('admin.dashboard.month_revenue') }}</span>
                    <span class="admin-kpi-icon">💰</span>
                </div>
                <div class="admin-kpi-val tabular" style="color: var(--gold);">EGP {{ number_format($monthRevenue, 0) }}
                </div>
                <div class="admin-kpi-sub">
                    <span style="color: var(--ink-3);">{{ __('admin.dashboard.lifetime_revenue', ['total' => number_format($totalRevenue, 0)]) }}</span>
                </div>
            </div>

            <!-- Normal Profit Card (All Admins) -->
            <div class="admin-kpi-card">
                <div class="admin-kpi-header">
                    <span class="admin-kpi-title">{{ __('admin.dashboard.month_profit') }}</span>
                    <span class="admin-kpi-icon">📈</span>
                </div>
                <div class="admin-kpi-val tabular" style="color: #10b981;">EGP {{ number_format($monthNormalProfit, 0) }}
                </div>
                <div class="admin-kpi-sub">
                    <span style="color: var(--ink-3);">{{ __('admin.dashboard.lifetime_profit', ['total' => number_format($totalNormalProfit, 0)]) }}</span>
                </div>
            </div>

            <!-- Active Deals & Promos -->
            <div class="admin-kpi-card">
                <div class="admin-kpi-header">
                    <span class="admin-kpi-title">{{ __('admin.dashboard.deals_and_promos') }}</span>
                    <span class="admin-kpi-icon">✦</span>
                </div>
                <div class="admin-kpi-val tabular">{{ $activeDeals + $activePromotions }} <span
                        style="font-size: 0.875rem; color: var(--ink-3);">{{ __('admin.dashboard.active_campaigns') }}</span></div>
                <div class="admin-kpi-sub">
                    <span>{{ __('admin.dashboard.deals_promo_breakdown', ['deals' => $activeDeals, 'promos' => $activePromotions]) }}</span>
                </div>
            </div>

        </div>

        @if(auth()->check() && auth()->user()->hasRole('super_admin'))
            <!-- Super Admin 50/50 Profit Split Dashboard Panel -->
            <div class="admin-panel" style="margin-bottom: 2rem; background: linear-gradient(135deg, var(--surface) 0%, oklch(68% 0.14 75 / 0.06) 100%); border: 1px solid var(--gold); border-radius: 1rem; padding: 1.5rem; position: relative; overflow: hidden;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.75rem;">
                    <div>
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <span class="badge" style="background: var(--gold); color: #000; font-weight: 700; font-size: 0.75rem; padding: 0.2rem 0.6rem;">
                                ✦ {{ __('admin.dashboard.super_admin_badge') }}
                            </span>
                            <h3 style="font-family: var(--font-display); font-size: 1.25rem; font-weight: 700; color: var(--ink); margin: 0;">
                                {{ __('admin.dashboard.profit_split_title') }}
                            </h3>
                        </div>
                        <p style="color: var(--ink-3); font-size: 0.8125rem; margin: 0.25rem 0 0 0;">
                            {{ __('admin.dashboard.profit_split_desc') }}
                        </p>
                    </div>
                    <div style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};">
                        <span style="font-size: 0.75rem; color: var(--ink-3);">{{ __('admin.dashboard.total_net_profit') }}</span>
                        <div class="tabular" style="font-size: 1.25rem; font-weight: 700; color: #10b981;">
                            EGP {{ number_format($totalNormalProfit, 2) }}
                        </div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem;">
                    <!-- Admin Share (50%) -->
                    <div style="background: var(--bg-alt); border: 1px solid var(--border-subtle); border-radius: 0.75rem; padding: 1rem 1.25rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                            <span style="font-size: 0.8125rem; font-weight: 600; color: var(--ink);">{{ __('admin.dashboard.admin_share_title') }}</span>
                            <span class="badge badge-neutral" style="font-size: 0.6875rem;">50%</span>
                        </div>
                        <div class="tabular" style="font-size: 1.5rem; font-weight: 700; color: var(--ink); margin-bottom: 0.25rem;">
                            EGP {{ number_format($adminShare, 2) }}
                        </div>
                        <div style="font-size: 0.75rem; color: var(--ink-3);">
                            {{ __('admin.dashboard.month_share', ['amount' => number_format($monthAdminShare, 2)]) }}
                        </div>
                    </div>

                    <!-- Super Admin Share (50%) -->
                    <div style="background: var(--bg-alt); border: 1px solid var(--border-subtle); border-radius: 0.75rem; padding: 1rem 1.25rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                            <span style="font-size: 0.8125rem; font-weight: 600; color: var(--gold);">{{ __('admin.dashboard.super_admin_share_title') }}</span>
                            <span class="badge" style="background: oklch(68% 0.14 75 / 0.2); color: var(--gold); border: 1px solid var(--gold); font-size: 0.6875rem;">50%</span>
                        </div>
                        <div class="tabular" style="font-size: 1.5rem; font-weight: 700; color: var(--gold); margin-bottom: 0.25rem;">
                            EGP {{ number_format($superAdminShare, 2) }}
                        </div>
                        <div style="font-size: 0.75rem; color: var(--ink-3);">
                            {{ __('admin.dashboard.month_share', ['amount' => number_format($monthSuperAdminShare, 2)]) }}
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Quick Actions Toolbar -->
        <div class="admin-quick-toolbar" style="display: flex; gap: 0.75rem; margin-bottom: 2rem; flex-wrap: wrap;">
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
                <span>{{ __('admin.dashboard.create_product') }}</span>
            </a>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-secondary btn-sm">
                <span>{{ __('admin.dashboard.new_category') }}</span>
            </a>
            <a href="{{ route('admin.deals.create') }}" class="btn btn-secondary btn-sm">
                <span>{{ __('admin.dashboard.launch_deal') }}</span>
            </a>
            <a href="{{ route('admin.promotions.create') }}" class="btn btn-secondary btn-sm">
                <span>{{ __('admin.dashboard.add_promo_code') }}</span>
            </a>
        </div>

        <!-- Main Dashboard Split: Recent Orders & Status Analytics -->
        <div class="admin-dashboard-split">

            <!-- Left: Recent Orders Table -->
            <div class="admin-panel" style="flex: 1.8;">
                <div class="admin-panel-header">
                    <div>
                        <h3 class="admin-panel-title">{{ __('admin.dashboard.recent_orders') }}</h3>
                        <p class="admin-panel-desc">{{ __('admin.dashboard.recent_orders_desc') }}</p>
                    </div>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">{{ __('admin.dashboard.view_all_orders') }}</a>
                </div>

                <div class="admin-table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>{{ __('admin.dashboard.th_order_num') }}</th>
                                <th>{{ __('admin.dashboard.th_customer') }}</th>
                                <th>{{ __('admin.dashboard.th_items') }}</th>
                                <th>{{ __('admin.dashboard.th_total') }}</th>
                                <th>{{ __('admin.dashboard.th_status') }}</th>
                                <th>{{ __('admin.dashboard.th_payment') }}</th>
                                <th>{{ __('admin.dashboard.th_action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                            style="font-family: var(--font-mono); font-weight: 700; color: var(--gold);">
                                            {{ $order->order_number }}
                                        </a>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600;">{{ $order->customer_name }}</div>
                                        <div style="font-size: 0.75rem; color: var(--ink-3);">{{ $order->city }}</div>
                                    </td>
                                    <td class="tabular">{{ __('admin.orders.pcs', ['count' => $order->items->sum('quantity')]) }}</td>
                                    <td class="tabular" style="font-weight: 600;">EGP {{ number_format($order->total, 2) }}
                                    </td>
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
                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                            class="btn btn-secondary btn-sm"
                                            style="padding: 0.25rem 0.6rem; font-size: 0.75rem;">
                                            {{ __('admin.dashboard.manage') }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 2rem; color: var(--ink-3);">
                                        {{ __('admin.dashboard.no_orders') }}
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
                    <h3 class="admin-panel-title" style="margin-bottom: 1rem;">{{ __('admin.dashboard.order_status_breakdown') }}</h3>
                    <div style="position: relative; height: 200px; width: 100%;">
                        <canvas id="orderStatusChart"></canvas>
                    </div>
                </div>

                <!-- Low Stock Warnings -->
                <div class="admin-panel">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h3 class="admin-panel-title"
                            style="font-size: 1.0625rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span style="color: #f59e0b;">⚠</span>
                            <span>{{ __('admin.dashboard.inventory_alerts', ['count' => $lowStockProducts->count()]) }}</span>
                        </h3>
                    </div>

                    @if ($lowStockProducts->isNotEmpty())
                        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                            @foreach ($lowStockProducts->take(4) as $lsp)
                                <div
                                    style="display: flex; align-items: center; justify-content: space-between; padding: 0.5rem 0.75rem; background: var(--bg-alt); border-radius: 0.5rem; font-size: 0.8125rem;">
                                    <div style="display: flex; align-items: center; gap: 0.5rem; overflow: hidden;">
                                        <img src="{{ $lsp->image_url }}" alt=""
                                            style="width: 28px; height: 28px; object-fit: cover; border-radius: 4px;">
                                        <span
                                            style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 130px;">{{ app()->getLocale() === 'ar' ? ($lsp->name_ar ?: $lsp->name_en) : $lsp->name_en }}</span>
                                    </div>
                                    <span class="badge badge-warning tabular"
                                        style="font-size: 0.6875rem;">{{ __('admin.dashboard.items_left', ['count' => $lsp->stock]) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p style="color: var(--ink-3); font-size: 0.8125rem; margin: 0;">{{ __('admin.dashboard.inventory_healthy') }}
                        </p>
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
                const getLegendColor = () => document.documentElement.getAttribute('data-theme') === 'light' ?
                    '#475569' : '#94a3b8';

                const chart = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: [
                            @json(__('admin.dashboard.chart_pending')),
                            @json(__('admin.dashboard.chart_confirmed')),
                            @json(__('admin.dashboard.chart_processing')),
                            @json(__('admin.dashboard.chart_shipped')),
                            @json(__('admin.dashboard.chart_delivered')),
                            @json(__('admin.dashboard.chart_cancelled'))
                        ],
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
                                    font: {
                                        size: 11,
                                        family: 'Plus Jakarta Sans, Cairo, sans-serif'
                                    },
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
                observer.observe(document.documentElement, {
                    attributes: true,
                    attributeFilter: ['data-theme']
                });
            }
        });
    </script>
@endpush
