<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Deal;
use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        
        $featuredProducts = Product::with('category')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->take(8)
            ->get();

        $atelierProducts = Product::with('category')
            ->where('is_active', true)
            ->where('is_atelier', true)
            ->take(3)
            ->get();

        if ($atelierProducts->isEmpty()) {
            $atelierProducts = Product::with('category')->where('is_active', true)->take(3)->get();
        }

        $activeDeals = Deal::with(['products' => function ($q) {
            $q->where('is_active', true);
        }])
            ->currentlyRunning()
            ->get();

        $activePromotions = Promotion::currentlyRunning()->get();

        $totalProductCount = Product::where('is_active', true)->count();

        return view('welcome', compact(
            'categories',
            'featuredProducts',
            'atelierProducts',
            'activeDeals',
            'activePromotions',
            'totalProductCount'
        ));
    }
}
