<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Deal;
use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Http\Request;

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

        $activeDeals = Deal::with('products')
            ->where('is_active', true)
            ->get()
            ->filter(fn($d) => $d->is_currently_running);

        $activePromotions = Promotion::where('is_active', true)
            ->get()
            ->filter(fn($p) => $p->is_currently_running);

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
