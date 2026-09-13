<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Deal;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $lowStockProducts = Product::where('stock', '<=', 10)->where('is_active', true)->get();
        $outOfStockCount = Product::where('stock', '<=', 0)->count();

        $totalCategories = Category::count();
        $activeDeals = Deal::where('is_active', true)->count();
        $activePromotions = Promotion::where('is_active', true)->count();

        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total');
        $monthRevenue = Order::where('payment_status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total');

        $recentOrders = Order::with('items.product')->latest()->take(8)->get();

        // Calculate Actual Normal Profit across paid orders via direct SQL aggregates
        // (Avoids hydrating all paid order models and line items into PHP memory)
        $grossProfit = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.payment_status', 'paid')
            ->selectRaw('SUM((order_items.price - COALESCE(products.purchase_price, 0)) * order_items.quantity) as gross')
            ->value('gross') ?? 0.0;

        $totalDiscounts = Order::where('payment_status', 'paid')->sum('discount') ?? 0.0;
        $totalNormalProfit = max(0.0, (float) $grossProfit - (float) $totalDiscounts);

        $monthGrossProfit = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.payment_status', 'paid')
            ->whereMonth('orders.created_at', now()->month)
            ->whereYear('orders.created_at', now()->year)
            ->selectRaw('SUM((order_items.price - COALESCE(products.purchase_price, 0)) * order_items.quantity) as gross')
            ->value('gross') ?? 0.0;

        $monthDiscounts = Order::where('payment_status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('discount') ?? 0.0;

        $monthNormalProfit = max(0.0, (float) $monthGrossProfit - (float) $monthDiscounts);

        // 50/50 Profit Split (Admin share vs Super Admin share)
        $adminShare = $totalNormalProfit * 0.5;
        $superAdminShare = $totalNormalProfit * 0.5;
        $monthAdminShare = $monthNormalProfit * 0.5;
        $monthSuperAdminShare = $monthNormalProfit * 0.5;

        // Order status breakdown for purposeful Chart.js visual (single grouped query)
        $statusCountsRaw = Order::selectRaw('status, count(*) as count')->groupBy('status')->pluck('count', 'status')->toArray();
        $orderStatusCounts = [
            'pending' => $statusCountsRaw['pending'] ?? 0,
            'confirmed' => $statusCountsRaw['confirmed'] ?? 0,
            'processing' => $statusCountsRaw['processing'] ?? 0,
            'shipped' => $statusCountsRaw['shipped'] ?? 0,
            'delivered' => $statusCountsRaw['delivered'] ?? 0,
            'cancelled' => $statusCountsRaw['cancelled'] ?? 0,
        ];

        return view('admin.dashboard', compact(
            'totalProducts',
            'activeProducts',
            'lowStockProducts',
            'outOfStockCount',
            'totalCategories',
            'activeDeals',
            'activePromotions',
            'totalOrders',
            'pendingOrders',
            'totalRevenue',
            'monthRevenue',
            'totalNormalProfit',
            'monthNormalProfit',
            'adminShare',
            'superAdminShare',
            'monthAdminShare',
            'monthSuperAdminShare',
            'recentOrders',
            'orderStatusCounts'
        ));
    }
}
