<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Category;
use App\Models\Deal;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Http\Request;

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
        $recentNotifications = AppNotification::latest()->take(6)->get();
        $unreadNotificationsCount = AppNotification::where('is_read', false)->count();

        // Order status breakdown for purposeful Chart.js visual
        $orderStatusCounts = [
            'pending' => Order::where('status', 'pending')->count(),
            'confirmed' => Order::where('status', 'confirmed')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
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
            'recentOrders',
            'recentNotifications',
            'unreadNotificationsCount',
            'orderStatusCounts'
        ));
    }
}
