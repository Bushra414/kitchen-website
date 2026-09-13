<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->where('is_active', true);

        // Filter: Category
        if ($request->filled('cat')) {
            $catSlug = $request->get('cat');
            $query->whereHas('category', function ($q) use ($catSlug) {
                $q->where('slug', $catSlug);
            });
        }

        // Filter: Material
        if ($request->filled('material')) {
            $materials = is_array($request->get('material')) ? $request->get('material') : explode(',', $request->get('material'));
            $query->where(function ($q) use ($materials) {
                foreach ($materials as $m) {
                    $q->orWhere('material_en', 'LIKE', "%{$m}%")
                      ->orWhere('material_ar', 'LIKE', "%{$m}%");
                }
            });
        }

        // Filter: Brand
        if ($request->filled('brand')) {
            $brands = is_array($request->get('brand')) ? $request->get('brand') : explode(',', $request->get('brand'));
            $query->whereIn('brand_en', $brands)->orWhereIn('brand_ar', $brands);
        }

        // Filter: Price Range
        if ($request->filled('min_price')) {
            $query->where('sale_price', '>=', (float)$request->get('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('sale_price', '<=', (float)$request->get('max_price'));
        }

        // Filter: Sale (Active Deal Promo Price)
        if ($request->boolean('sale')) {
            $query->whereNotNull('promo_price')
                  ->where('promo_price', '>', 0)
                  ->whereColumn('promo_price', '<', 'sale_price');
        }

        // Filter: In Stock Only
        if ($request->boolean('in_stock')) {
            $query->where('stock', '>', 0);
        }

        // Filter: Minimum Rating
        if ($request->filled('rating')) {
            $query->where('rating', '>=', (float)$request->get('rating'));
        }

        // Search Query
        if ($request->filled('q')) {
            $searchTerm = $request->get('q');
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name_en', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('name_ar', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description_en', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description_ar', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('brand_en', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('material_en', 'LIKE', "%{$searchTerm}%");
            });
        }

        // Sorting
        $sort = $request->get('sort', 'relevance');
        match ($sort) {
            'newest' => $query->latest('id'),
            'price-asc' => $query->orderBy('sale_price', 'ASC'),
            'price-desc' => $query->orderBy('sale_price', 'DESC'),
            'rating' => $query->orderByDesc('rating')->orderByDesc('review_count'),
            default => $query->orderByDesc('is_featured')->latest('id'),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->withCount('products')->orderBy('sort_order')->get();
        $totalProductsCount = Product::where('is_active', true)->count();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'products' => $products->items(),
                'pagination' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'total' => $products->total(),
                    'per_page' => $products->perPage(),
                ],
                'html' => view('components.product-grid-items', compact('products'))->render(),
            ]);
        }

        return view('products', compact('products', 'categories', 'totalProductsCount', 'sort'));
    }

    public function show(string $slug)
    {
        $product = Product::with(['category', 'reviews' => function ($q) {
            $q->with('user')->latest();
        }])->where('slug', $slug)->firstOrFail();

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        $userReview = auth()->check() ? $product->reviews->firstWhere('user_id', auth()->id()) : null;
        $hasPurchased = auth()->check() ? auth()->user()->hasPurchasedProduct($product->id) : false;
        $ratingBreakdown = $product->rating_breakdown;

        return view('product-detail', compact('product', 'relatedProducts', 'userReview', 'hasPurchased', 'ratingBreakdown'));
    }

    public function quickView(int $id)
    {
        $product = Product::with('category')->findOrFail($id);
        
        return response()->json([
            'id' => $product->id,
            'slug' => $product->slug,
            'name_en' => $product->name_en,
            'name_ar' => $product->name_ar,
            'name' => $product->name,
            'description' => $product->description,
            'price' => (float)$product->sale_price,
            'sale_price' => (float)$product->sale_price,
            'effective_price' => (float)$product->sale_price,
            'is_on_sale' => false,
            'discount_percentage' => null,
            'brand' => $product->brand,
            'material' => $product->material,
            'category_name' => $product->category?->name ?? 'Culinary',
            'stock' => $product->stock,
            'in_stock' => $product->stock > 0,
            'rating' => (float)$product->rating,
            'review_count' => $product->review_count,
            'badge' => $product->badge,
            'image' => $product->image_url,
            'gallery' => $product->gallery ?: [$product->image_url],
            'specs' => $product->specs,
        ]);
    }

    public function liveSearch(Request $request)
    {
        $q = trim($request->get('q', ''));
        if (strlen($q) < 2) {
            return response()->json(['results' => []]);
        }

        $locale = app()->getLocale();
        $cacheKey = 'live_search_' . $locale . '_' . md5(mb_strtolower($q));

        $results = Cache::remember($cacheKey, 60, function () use ($q) {
            return Product::with('category')
                ->where('is_active', true)
                ->where(function ($query) use ($q) {
                    $query->where('name_en', 'LIKE', "%{$q}%")
                          ->orWhere('name_ar', 'LIKE', "%{$q}%")
                          ->orWhere('brand_en', 'LIKE', "%{$q}%")
                          ->orWhere('material_en', 'LIKE', "%{$q}%");
                })
                ->take(8)
                ->get()
                ->map(function ($p) {
                    return [
                        'id' => $p->id,
                        'name' => $p->name,
                        'price' => $p->effective_price,
                        'old_price' => null,
                        'image' => $p->image_url,
                        'category' => $p->category?->name ?? '',
                        'url' => route('products.show', $p->slug),
                    ];
                })
                ->all();
        });

        return response()->json(['results' => $results]);
    }
}
