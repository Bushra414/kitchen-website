@extends('admin.layout')

@section('title', __('admin.reports.title'))
@section('page_title', __('admin.reports.page_title'))

@section('admin_content')
<div class="admin-reports-container" style="display: flex; flex-direction: column; gap: 1.75rem;">

    <!-- Filter Toolbar & Date Range Controls -->
    <div class="admin-panel" style="padding: 1.25rem 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h3 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 700; color: var(--ink); margin: 0;">
                    {{ __('admin.reports.report_period_title') }}
                </h3>
                <p style="color: var(--ink-3); font-size: 0.8125rem; margin: 0.25rem 0 0 0;">
                    @if($startDate && $endDate)
                        {{ __('admin.reports.showing_data_from') }} <strong style="color: var(--gold);">{{ $startDate->format('M d, Y') }}</strong> {{ __('admin.reports.to') }} <strong style="color: var(--gold);">{{ $endDate->format('M d, Y') }}</strong>
                    @else
                        {{ __('admin.reports.showing_all_time') }}
                    @endif
                </p>
            </div>

            <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                <!-- Period Quick Selector -->
                <div style="display: flex; background: var(--bg-alt); padding: 4px; border-radius: 0.5rem; gap: 4px; flex-wrap: wrap;">
                    <a href="{{ route('admin.reports.index', ['period' => 'today']) }}"
                       class="btn btn-sm {{ $period === 'today' ? 'btn-primary' : 'btn-ghost' }}"
                       style="padding: 0.35rem 0.75rem; font-size: 0.75rem;">
                       {{ __('admin.reports.period_today') }}
                    </a>
                    <a href="{{ route('admin.reports.index', ['period' => 'yesterday']) }}"
                       class="btn btn-sm {{ $period === 'yesterday' ? 'btn-primary' : 'btn-ghost' }}"
                       style="padding: 0.35rem 0.75rem; font-size: 0.75rem;">
                       {{ __('admin.reports.period_yesterday') }}
                    </a>
                    <a href="{{ route('admin.reports.index', ['period' => 'this_week']) }}"
                       class="btn btn-sm {{ $period === 'this_week' ? 'btn-primary' : 'btn-ghost' }}"
                       style="padding: 0.35rem 0.75rem; font-size: 0.75rem;">
                       {{ __('admin.reports.period_this_week') }}
                    </a>
                    <a href="{{ route('admin.reports.index', ['period' => 'this_month']) }}"
                       class="btn btn-sm {{ $period === 'this_month' ? 'btn-primary' : 'btn-ghost' }}"
                       style="padding: 0.35rem 0.75rem; font-size: 0.75rem;">
                       {{ __('admin.reports.period_this_month') }}
                    </a>
                    <a href="{{ route('admin.reports.index', ['period' => 'last_month']) }}"
                       class="btn btn-sm {{ $period === 'last_month' ? 'btn-primary' : 'btn-ghost' }}"
                       style="padding: 0.35rem 0.75rem; font-size: 0.75rem;">
                       {{ __('admin.reports.period_last_month') }}
                    </a>
                    <a href="{{ route('admin.reports.index', ['period' => 'this_year']) }}"
                       class="btn btn-sm {{ $period === 'this_year' ? 'btn-primary' : 'btn-ghost' }}"
                       style="padding: 0.35rem 0.75rem; font-size: 0.75rem;">
                       {{ __('admin.reports.period_this_year') }}
                    </a>
                    <a href="{{ route('admin.reports.index', ['period' => 'all']) }}"
                       class="btn btn-sm {{ $period === 'all' ? 'btn-primary' : 'btn-ghost' }}"
                       style="padding: 0.35rem 0.75rem; font-size: 0.75rem;">
                       {{ __('admin.reports.period_all') }}
                    </a>
                </div>

                <!-- Print Button -->
                <button type="button" onclick="window.print()" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem; height: 36px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                    </svg>
                    <span>{{ __('admin.reports.print_report') }}</span>
                </button>
            </div>
        </div>

        <!-- Custom Date Range Form -->
        <form method="GET" action="{{ route('admin.reports.index') }}" style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border-subtle); display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
            <input type="hidden" name="period" value="custom">
            
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <label style="font-size: 0.8125rem; font-weight: 600; color: var(--ink-3);">{{ __('admin.reports.from_date') }}:</label>
                <input type="date" name="start_date" value="{{ $customStart ?: ($startDate ? $startDate->format('Y-m-d') : '') }}" class="admin-form-input" style="padding: 0.35rem 0.65rem; font-size: 0.8125rem; width: auto;" required>
            </div>

            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <label style="font-size: 0.8125rem; font-weight: 600; color: var(--ink-3);">{{ __('admin.reports.to_date') }}:</label>
                <input type="date" name="end_date" value="{{ $customEnd ?: ($endDate ? $endDate->format('Y-m-d') : '') }}" class="admin-form-input" style="padding: 0.35rem 0.65rem; font-size: 0.8125rem; width: auto;" required>
            </div>

            <button type="submit" class="btn btn-secondary btn-sm" style="height: 36px; padding: 0 1rem;">
                {{ __('admin.reports.apply_filter') }}
            </button>
            @if($period === 'custom')
                <a href="{{ route('admin.reports.index') }}" class="btn btn-ghost btn-sm" style="height: 36px;">{{ __('admin.reports.reset_filter') }}</a>
            @endif
        </form>
    </div>

    <!-- Financial KPI Summary Cards -->
    <div class="admin-kpi-grid">

        <!-- Total Revenue -->
        <div class="admin-kpi-card">
            <div class="admin-kpi-header">
                <span class="admin-kpi-title">{{ __('admin.reports.kpi_total_revenue') }}</span>
                <span class="admin-kpi-icon">💰</span>
            </div>
            <div class="admin-kpi-val tabular" style="color: var(--gold);">
                EGP {{ number_format($totalRevenue, 2) }}
            </div>
            <div class="admin-kpi-sub">
                <span>{{ __('admin.reports.kpi_paid_orders_count', ['count' => $paidOrders, 'total' => $totalOrders]) }}</span>
            </div>
        </div>

        <!-- Cost of Goods Sold (COGS) -->
        <div class="admin-kpi-card">
            <div class="admin-kpi-header">
                <span class="admin-kpi-title">{{ __('admin.reports.kpi_total_cost') }}</span>
                <span class="admin-kpi-icon">🧾</span>
            </div>
            <div class="admin-kpi-val tabular" style="color: var(--ink-2);">
                EGP {{ number_format($totalCost, 2) }}
            </div>
            <div class="admin-kpi-sub">
                <span>{{ __('admin.reports.kpi_acquisition_cost') }}</span>
            </div>
        </div>

        <!-- Net Profit -->
        <div class="admin-kpi-card">
            <div class="admin-kpi-header">
                <span class="admin-kpi-title">{{ __('admin.reports.kpi_net_profit') }}</span>
                <span class="admin-kpi-icon">📈</span>
            </div>
            <div class="admin-kpi-val tabular" style="color: #10b981;">
                EGP {{ number_format($netProfit, 2) }}
            </div>
            <div class="admin-kpi-sub">
                <span>{{ __('admin.reports.kpi_discounts_deducted', ['amount' => number_format($totalDiscounts, 2)]) }}</span>
            </div>
        </div>

        <!-- Profit Margin % -->
        <div class="admin-kpi-card">
            <div class="admin-kpi-header">
                <span class="admin-kpi-title">{{ __('admin.reports.kpi_profit_margin') }}</span>
                <span class="admin-kpi-icon">📊</span>
            </div>
            <div class="admin-kpi-val tabular" style="color: #06b6d4;">
                {{ $profitMarginPct }}%
            </div>
            <div class="admin-kpi-sub">
                <span>{{ __('admin.reports.kpi_margin_formula') }}</span>
            </div>
        </div>

        <!-- Average Order Value (AOV) -->
        <div class="admin-kpi-card">
            <div class="admin-kpi-header">
                <span class="admin-kpi-title">{{ __('admin.reports.kpi_avg_order_value') }}</span>
                <span class="admin-kpi-icon">🛍</span>
            </div>
            <div class="admin-kpi-val tabular">
                EGP {{ number_format($averageOrderValue, 2) }}
            </div>
            <div class="admin-kpi-sub">
                <span>{{ __('admin.reports.kpi_per_paid_order') }}</span>
            </div>
        </div>

    </div>

    <!-- 50/50 Profit Sharing Split Card (Visible to both admin and super_admin) -->
    <div class="admin-panel" style="background: linear-gradient(135deg, var(--surface) 0%, oklch(55% 0.22 25 / 0.05) 100%); border: 1px solid var(--gold); border-radius: 1rem; padding: 1.5rem; position: relative;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.75rem;">
            <div>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span class="badge" style="background: var(--gold); color: #FFF; font-weight: 700; font-size: 0.75rem; padding: 0.2rem 0.6rem;">
                        ✦ {{ __('admin.reports.partner_split_badge') }}
                    </span>
                    <h3 style="font-family: var(--font-display); font-size: 1.35rem; font-weight: 700; color: var(--ink); margin: 0;">
                        {{ __('admin.reports.profit_sharing_title') }}
                    </h3>
                </div>
                <p style="color: var(--ink-3); font-size: 0.8125rem; margin: 0.25rem 0 0 0;">
                    {{ __('admin.reports.profit_sharing_desc') }}
                </p>
            </div>
            <div style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};">
                <span style="font-size: 0.75rem; color: var(--ink-3);">{{ __('admin.reports.period_net_profit') }}</span>
                <div class="tabular" style="font-size: 1.35rem; font-weight: 700; color: #10b981;">
                    EGP {{ number_format($netProfit, 2) }}
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1rem;">
            <!-- Admin Share Card -->
            <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 0.75rem; padding: 1.25rem; box-shadow: var(--shadow-sm);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <span style="font-weight: 600; font-size: 0.875rem; color: var(--ink);">{{ __('admin.reports.admin_share_title') }}</span>
                    <span class="badge badge-neutral" style="font-family: var(--font-mono); font-size: 0.75rem;">50%</span>
                </div>
                <div class="tabular" style="font-size: 1.5rem; font-weight: 700; color: var(--ink);">
                    EGP {{ number_format($adminShare, 2) }}
                </div>
                <div style="font-size: 0.75rem; color: var(--ink-3); margin-top: 0.35rem;">
                    {{ __('admin.reports.allocated_to_admin') }}
                </div>
            </div>

            <!-- Super Admin Share Card -->
            <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 0.75rem; padding: 1.25rem; box-shadow: var(--shadow-sm);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <span style="font-weight: 600; font-size: 0.875rem; color: var(--ink);">{{ __('admin.reports.super_admin_share_title') }}</span>
                    <span class="badge badge-neutral" style="font-family: var(--font-mono); font-size: 0.75rem;">50%</span>
                </div>
                <div class="tabular" style="font-size: 1.5rem; font-weight: 700; color: var(--gold);">
                    EGP {{ number_format($superAdminShare, 2) }}
                </div>
                <div style="font-size: 0.75rem; color: var(--ink-3); margin-top: 0.35rem;">
                    {{ __('admin.reports.allocated_to_super_admin') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue & Profit Timeline Visual Chart -->
    <div class="admin-panel" style="padding: 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.5rem;">
            <div>
                <h3 class="admin-panel-title" style="margin: 0; font-size: 1.25rem;">{{ __('admin.reports.timeline_chart_title') }}</h3>
                <p class="admin-panel-desc" style="margin: 0.25rem 0 0 0;">{{ __('admin.reports.timeline_chart_desc') }}</p>
            </div>
            <div style="display: flex; gap: 1rem; font-size: 0.75rem;">
                <span style="display: inline-flex; align-items: center; gap: 0.35rem;">
                    <span style="width: 10px; height: 10px; background: #f42b35; border-radius: 2px;"></span>
                    <span>{{ __('admin.reports.legend_revenue') }}</span>
                </span>
                <span style="display: inline-flex; align-items: center; gap: 0.35rem;">
                    <span style="width: 10px; height: 10px; background: #10b981; border-radius: 2px;"></span>
                    <span>{{ __('admin.reports.legend_profit') }}</span>
                </span>
            </div>
        </div>
        <div style="position: relative; height: 320px; width: 100%;">
            <canvas id="reportsTimelineChart"></canvas>
        </div>
    </div>

    <!-- Top Selling Products & Category Breakdown Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(460px, 1fr)); gap: 1.5rem;">

        <!-- Top Selling Products Table -->
        <div class="admin-panel" style="padding: 0; overflow: hidden;">
            <div style="padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border-subtle); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 class="admin-panel-title" style="margin: 0; font-size: 1.125rem;">{{ __('admin.reports.top_products_title') }}</h3>
                    <p class="admin-panel-desc" style="margin: 0.25rem 0 0 0;">{{ __('admin.reports.top_products_desc') }}</p>
                </div>
            </div>

            <div class="admin-table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>{{ __('admin.reports.th_product') }}</th>
                            <th>{{ __('admin.reports.th_units_sold') }}</th>
                            <th>{{ __('admin.reports.th_revenue') }}</th>
                            <th>{{ __('admin.reports.th_profit') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProducts as $tp)
                            <tr>
                                <td>
                                    <div style="font-weight: 600; font-size: 0.8125rem; color: var(--ink);">
                                        {{ app()->getLocale() === 'ar' ? ($tp->name_ar ?: $tp->name_en) : $tp->name_en }}
                                    </div>
                                    <div style="font-size: 0.6875rem; color: var(--ink-3);">
                                        {{ app()->getLocale() === 'ar' ? ($tp->category_name_ar ?: $tp->category_name_en) : $tp->category_name_en }}
                                    </div>
                                </td>
                                <td class="tabular" style="font-weight: 600;">
                                    {{ number_format($tp->units_sold) }} {{ __('admin.reports.units') }}
                                </td>
                                <td class="tabular" style="font-weight: 600; color: var(--ink);">
                                    EGP {{ number_format($tp->sales_revenue, 2) }}
                                </td>
                                <td class="tabular" style="font-weight: 600; color: #10b981;">
                                    +EGP {{ number_format($tp->product_profit, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 2.5rem; color: var(--ink-3);">
                                    {{ __('admin.reports.no_sales_data') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Category Performance Table -->
        <div class="admin-panel" style="padding: 0; overflow: hidden;">
            <div style="padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border-subtle); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 class="admin-panel-title" style="margin: 0; font-size: 1.125rem;">{{ __('admin.reports.category_sales_title') }}</h3>
                    <p class="admin-panel-desc" style="margin: 0.25rem 0 0 0;">{{ __('admin.reports.category_sales_desc') }}</p>
                </div>
            </div>

            <div class="admin-table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>{{ __('admin.reports.th_category') }}</th>
                            <th>{{ __('admin.reports.th_items_count') }}</th>
                            <th>{{ __('admin.reports.th_revenue') }}</th>
                            <th>{{ __('admin.reports.th_profit') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categorySales as $cat)
                            <tr>
                                <td>
                                    <div style="font-weight: 600; font-size: 0.8125rem; color: var(--ink);">
                                        {{ app()->getLocale() === 'ar' ? ($cat->name_ar ?: $cat->name_en) : $cat->name_en }}
                                    </div>
                                </td>
                                <td class="tabular">
                                    {{ number_format($cat->units_sold) }} {{ __('admin.reports.units') }}
                                </td>
                                <td class="tabular" style="font-weight: 600; color: var(--ink);">
                                    EGP {{ number_format($cat->sales_revenue, 2) }}
                                </td>
                                <td class="tabular" style="font-weight: 600; color: #10b981;">
                                    +EGP {{ number_format($cat->category_profit, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 2.5rem; color: var(--ink-3);">
                                    {{ __('admin.reports.no_sales_data') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Fulfillment Status & Payment Methods Summary -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">

        <!-- Order Fulfillment Status Breakdown -->
        <div class="admin-panel">
            <h3 class="admin-panel-title" style="margin-bottom: 1rem; font-size: 1.0625rem;">{{ __('admin.reports.order_fulfillment_breakdown') }}</h3>
            <div style="display: flex; flex-direction: column; gap: 0.65rem;">
                @php
                    $statuses = [
                        'pending' => ['label' => __('admin.dashboard.chart_pending'), 'color' => '#f59e0b'],
                        'confirmed' => ['label' => __('admin.dashboard.chart_confirmed'), 'color' => '#3b82f6'],
                        'processing' => ['label' => __('admin.dashboard.chart_processing'), 'color' => '#8b5cf6'],
                        'shipped' => ['label' => __('admin.dashboard.chart_shipped'), 'color' => '#06b6d4'],
                        'delivered' => ['label' => __('admin.dashboard.chart_delivered'), 'color' => '#10b981'],
                        'cancelled' => ['label' => __('admin.dashboard.chart_cancelled'), 'color' => '#ef4444'],
                    ];
                @endphp
                @foreach($statuses as $stKey => $stMeta)
                    @php $cnt = $statusDistribution[$stKey] ?? 0; @endphp
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.5rem 0.75rem; background: var(--bg-alt); border-radius: 0.5rem; font-size: 0.8125rem;">
                        <span style="display: flex; align-items: center; gap: 0.5rem;">
                            <span style="width: 8px; height: 8px; border-radius: 50%; background: {{ $stMeta['color'] }};"></span>
                            <span style="font-weight: 500;">{{ $stMeta['label'] }}</span>
                        </span>
                        <span class="tabular font-semibold" style="font-weight: 600;">
                            {{ $cnt }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Payment Methods Breakdown -->
        <div class="admin-panel">
            <h3 class="admin-panel-title" style="margin-bottom: 1rem; font-size: 1.0625rem;">{{ __('admin.reports.payment_methods_summary') }}</h3>
            <div style="display: flex; flex-direction: column; gap: 0.65rem;">
                @forelse($paymentMethods as $pm)
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.5rem 0.75rem; background: var(--bg-alt); border-radius: 0.5rem; font-size: 0.8125rem;">
                        <span style="display: flex; align-items: center; gap: 0.5rem;">
                            <span style="font-weight: 600; text-transform: uppercase;">{{ $pm->payment_method ?: 'N/A' }}</span>
                            <span style="font-size: 0.6875rem; color: var(--ink-3);">({{ $pm->count }} {{ __('admin.reports.transactions') }})</span>
                        </span>
                        <span class="tabular" style="font-weight: 600; color: var(--gold);">
                            EGP {{ number_format($pm->revenue, 2) }}
                        </span>
                    </div>
                @empty
                    <div style="text-align: center; padding: 1.5rem; color: var(--ink-3); font-size: 0.8125rem;">
                        {{ __('admin.reports.no_payment_data') }}
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('reportsTimelineChart');
        if (!ctx) return;

        const chartLabels = @json($chartData['labels']);
        const revenueData = @json($chartData['revenue']);
        const profitData = @json($chartData['profit']);

        const getTextColor = () => document.documentElement.getAttribute('data-theme') === 'dark' ? '#94a3b8' : '#64748b';
        const getGridColor = () => document.documentElement.getAttribute('data-theme') === 'dark' ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';

        const timelineChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [
                    {
                        label: @json(__('admin.reports.legend_revenue')),
                        data: revenueData,
                        borderColor: '#f42b35',
                        backgroundColor: 'rgba(244, 43, 53, 0.08)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 2.5,
                        pointRadius: 3,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#f42b35',
                    },
                    {
                        label: @json(__('admin.reports.legend_profit')),
                        data: profitData,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.08)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 2.5,
                        pointRadius: 3,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#10b981',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += 'EGP ' + new Intl.NumberFormat().format(context.parsed.y);
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: getGridColor()
                        },
                        ticks: {
                            color: getTextColor(),
                            font: {
                                size: 11,
                                family: 'Plus Jakarta Sans, Cairo, sans-serif'
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: getGridColor()
                        },
                        ticks: {
                            color: getTextColor(),
                            font: {
                                size: 11,
                                family: 'Plus Jakarta Sans, Cairo, sans-serif'
                            },
                            callback: function(value) {
                                return 'EGP ' + value;
                            }
                        }
                    }
                }
            }
        });

        // Theme change observer
        const observer = new MutationObserver(() => {
            if (timelineChart) {
                timelineChart.options.scales.x.ticks.color = getTextColor();
                timelineChart.options.scales.x.grid.color = getGridColor();
                timelineChart.options.scales.y.ticks.color = getTextColor();
                timelineChart.options.scales.y.grid.color = getGridColor();
                timelineChart.update();
            }
        });
        observer.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['data-theme']
        });
    });
</script>
@endpush
