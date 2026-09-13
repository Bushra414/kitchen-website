<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminReportsController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'this_month');
        $customStart = $request->get('start_date');
        $customEnd = $request->get('end_date');

        $startDate = null;
        $endDate = null;

        $now = Carbon::now();

        switch ($period) {
            case 'today':
                $startDate = $now->copy()->startOfDay();
                $endDate = $now->copy()->endOfDay();
                break;
            case 'yesterday':
                $startDate = $now->copy()->subDay()->startOfDay();
                $endDate = $now->copy()->subDay()->endOfDay();
                break;
            case 'this_week':
                $startDate = $now->copy()->startOfWeek();
                $endDate = $now->copy()->endOfWeek();
                break;
            case 'this_month':
                $startDate = $now->copy()->startOfMonth();
                $endDate = $now->copy()->endOfMonth();
                break;
            case 'last_month':
                $startDate = $now->copy()->subMonth()->startOfMonth();
                $endDate = $now->copy()->subMonth()->endOfMonth();
                break;
            case 'this_year':
                $startDate = $now->copy()->startOfYear();
                $endDate = $now->copy()->endOfYear();
                break;
            case 'custom':
                if ($customStart && $customEnd) {
                    $startDate = Carbon::parse($customStart)->startOfDay();
                    $endDate = Carbon::parse($customEnd)->endOfDay();
                } else {
                    $period = 'this_month';
                    $startDate = $now->copy()->startOfMonth();
                    $endDate = $now->copy()->endOfMonth();
                }
                break;
            case 'all':
            default:
                if ($period !== 'all') {
                    $period = 'this_month';
                    $startDate = $now->copy()->startOfMonth();
                    $endDate = $now->copy()->endOfMonth();
                }
                break;
        }

        // 1. Core KPIs
        $ordersBase = Order::query()
            ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            });

        $totalOrders = (clone $ordersBase)->count();
        $paidOrders = (clone $ordersBase)->where('payment_status', 'paid')->count();
        $pendingOrders = (clone $ordersBase)->where('status', 'pending')->count();
        $cancelledOrders = (clone $ordersBase)->where('status', 'cancelled')->count();

        $totalRevenue = (clone $ordersBase)->where('payment_status', 'paid')->sum('total') ?? 0.0;
        $totalDiscounts = (clone $ordersBase)->where('payment_status', 'paid')->sum('discount') ?? 0.0;

        // Total Cost of Goods Sold (COGS) for paid orders
        $totalCost = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.payment_status', 'paid')
            ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                $q->whereBetween('orders.created_at', [$startDate, $endDate]);
            })
            ->selectRaw('SUM(COALESCE(products.purchase_price, 0) * order_items.quantity) as total_cost')
            ->value('total_cost') ?? 0.0;

        // Gross Profit Calculation
        $grossMargin = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.payment_status', 'paid')
            ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                $q->whereBetween('orders.created_at', [$startDate, $endDate]);
            })
            ->selectRaw('SUM((order_items.price - COALESCE(products.purchase_price, 0)) * order_items.quantity) as gross')
            ->value('gross') ?? 0.0;

        $netProfit = max(0.0, (float) $grossMargin - (float) $totalDiscounts);
        $profitMarginPct = $totalRevenue > 0 ? round(($netProfit / $totalRevenue) * 100, 1) : 0;
        $averageOrderValue = $paidOrders > 0 ? round($totalRevenue / $paidOrders, 2) : 0;

        // 50/50 Profit Split (Visible to both admin and super_admin)
        $adminShare = $netProfit * 0.5;
        $superAdminShare = $netProfit * 0.5;

        // 2. Timeline chart data
        $chartData = $this->buildTimelineChartData($startDate, $endDate, $period);

        // 3. Top 10 Performing Products
        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->where('orders.payment_status', 'paid')
            ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                $q->whereBetween('orders.created_at', [$startDate, $endDate]);
            })
            ->selectRaw('
                order_items.product_id,
                products.name_en,
                products.name_ar,
                products.image,
                categories.name_en as category_name_en,
                categories.name_ar as category_name_ar,
                SUM(order_items.quantity) as units_sold,
                SUM(order_items.price * order_items.quantity) as sales_revenue,
                SUM((order_items.price - COALESCE(products.purchase_price, 0)) * order_items.quantity) as product_profit
            ')
            ->groupBy(
                'order_items.product_id',
                'products.name_en',
                'products.name_ar',
                'products.image',
                'categories.name_en',
                'categories.name_ar'
            )
            ->orderByDesc('sales_revenue')
            ->limit(10)
            ->get();

        // 4. Category Performance Breakdown
        $categorySales = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->where('orders.payment_status', 'paid')
            ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                $q->whereBetween('orders.created_at', [$startDate, $endDate]);
            })
            ->selectRaw('
                COALESCE(categories.id, 0) as category_id,
                COALESCE(categories.name_en, "Unassigned") as name_en,
                COALESCE(categories.name_ar, "غير مصنف") as name_ar,
                SUM(order_items.quantity) as units_sold,
                SUM(order_items.price * order_items.quantity) as sales_revenue,
                SUM((order_items.price - COALESCE(products.purchase_price, 0)) * order_items.quantity) as category_profit
            ')
            ->groupBy('categories.id', 'categories.name_en', 'categories.name_ar')
            ->orderByDesc('sales_revenue')
            ->get();

        // 5. Payment Methods Breakdown
        $paymentMethods = DB::table('orders')
            ->where('payment_status', 'paid')
            ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->selectRaw('COALESCE(payment_method, "N/A") as payment_method, COUNT(*) as count, SUM(total) as revenue')
            ->groupBy('payment_method')
            ->orderByDesc('revenue')
            ->get();

        // 6. Order Status Distribution
        $statusDistribution = DB::table('orders')
            ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return view('admin.reports.index', compact(
            'period',
            'startDate',
            'endDate',
            'customStart',
            'customEnd',
            'totalOrders',
            'paidOrders',
            'pendingOrders',
            'cancelledOrders',
            'totalRevenue',
            'totalDiscounts',
            'totalCost',
            'netProfit',
            'profitMarginPct',
            'averageOrderValue',
            'adminShare',
            'superAdminShare',
            'chartData',
            'topProducts',
            'categorySales',
            'paymentMethods',
            'statusDistribution'
        ));
    }

    /**
     * Build timeline chart dataset for revenue and gross profit.
     */
    private function buildTimelineChartData(?Carbon $startDate, ?Carbon $endDate, string $period): array
    {
        $rawSales = DB::table('orders')
            ->where('payment_status', 'paid')
            ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->selectRaw('DATE(created_at) as sale_date, SUM(total) as revenue, COUNT(*) as order_count')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('sale_date', 'asc')
            ->pluck('revenue', 'sale_date')
            ->toArray();

        $rawProfits = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.payment_status', 'paid')
            ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                $q->whereBetween('orders.created_at', [$startDate, $endDate]);
            })
            ->selectRaw('DATE(orders.created_at) as profit_date, SUM((order_items.price - COALESCE(products.purchase_price, 0)) * order_items.quantity) as gross')
            ->groupBy(DB::raw('DATE(orders.created_at)'))
            ->orderBy('profit_date', 'asc')
            ->pluck('gross', 'profit_date')
            ->toArray();

        $labels = [];
        $revenueData = [];
        $profitData = [];

        if ($startDate && $endDate && $startDate->diffInDays($endDate) <= 45) {
            $current = $startDate->copy();
            while ($current <= $endDate) {
                $dateKey = $current->format('Y-m-d');
                $labels[] = $current->format('M d');
                $revenueData[] = (float) ($rawSales[$dateKey] ?? 0);
                $profitData[] = max(0.0, (float) ($rawProfits[$dateKey] ?? 0));
                $current->addDay();
            }
        } else {
            // All time or large range: use whatever dates exist or last 30 days
            $allDates = array_unique(array_merge(array_keys($rawSales), array_keys($rawProfits)));
            sort($allDates);

            if (empty($allDates)) {
                $labels = [Carbon::now()->format('M d')];
                $revenueData = [0];
                $profitData = [0];
            } else {
                foreach ($allDates as $d) {
                    $labels[] = Carbon::parse($d)->format('M d');
                    $revenueData[] = (float) ($rawSales[$d] ?? 0);
                    $profitData[] = max(0.0, (float) ($rawProfits[$d] ?? 0));
                }
            }
        }

        return [
            'labels' => $labels,
            'revenue' => $revenueData,
            'profit' => $profitData,
        ];
    }
}
