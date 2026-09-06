<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Display search results with filters, facets, and suggestions.
     */
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $query = Product::with('category')->where('is_active', true);

        // Keyword Search across multiple attributes & relations
        if ($q !== '') {
            $words = array_filter(preg_split('/\s+/', $q), fn($w) => mb_strlen($w) >= 2);

            $query->where(function ($sub) use ($q, $words) {
                // Exact phrase / substring matches
                $sub->where('name_en', 'LIKE', "%{$q}%")
                    ->orWhere('name_ar', 'LIKE', "%{$q}%")
                    ->orWhere('description_en', 'LIKE', "%{$q}%")
                    ->orWhere('description_ar', 'LIKE', "%{$q}%")
                    ->orWhere('sku', 'LIKE', "%{$q}%")
                    ->orWhere('brand_en', 'LIKE', "%{$q}%")
                    ->orWhere('brand_ar', 'LIKE', "%{$q}%")
                    ->orWhere('material_en', 'LIKE', "%{$q}%")
                    ->orWhere('material_ar', 'LIKE', "%{$q}%")
                    ->orWhereHas('category', function ($catQuery) use ($q) {
                        $catQuery->where('name_en', 'LIKE', "%{$q}%")
                                 ->orWhere('name_ar', 'LIKE', "%{$q}%")
                                 ->orWhere('slug', 'LIKE', "%{$q}%");
                    });

                // Match individual significant words if multiple words were provided
                if (count($words) > 1) {
                    foreach ($words as $word) {
                        $sub->orWhere('name_en', 'LIKE', "%{$word}%")
                            ->orWhere('name_ar', 'LIKE', "%{$word}%")
                            ->orWhere('brand_en', 'LIKE', "%{$word}%")
                            ->orWhere('brand_ar', 'LIKE', "%{$word}%")
                            ->orWhere('material_en', 'LIKE', "%{$word}%")
                            ->orWhere('material_ar', 'LIKE', "%{$word}%");
                    }
                }
            });
        }

        // Filter: Category slug
        if ($request->filled('cat')) {
            $catSlug = $request->get('cat');
            $query->whereHas('category', function ($cq) use ($catSlug) {
                $cq->where('slug', $catSlug);
            });
        }

        // Filter: Material
        if ($request->filled('material')) {
            $materials = is_array($request->get('material'))
                ? $request->get('material')
                : explode(',', $request->get('material'));

            $query->where(function ($mq) use ($materials) {
                foreach ($materials as $m) {
                    $mq->orWhere('material_en', 'LIKE', "%{$m}%")
                       ->orWhere('material_ar', 'LIKE', "%{$m}%");
                }
            });
        }

        // Filter: Brand
        if ($request->filled('brand')) {
            $brands = is_array($request->get('brand'))
                ? $request->get('brand')
                : explode(',', $request->get('brand'));

            $query->where(function ($bq) use ($brands) {
                $bq->whereIn('brand_en', $brands)
                   ->orWhereIn('brand_ar', $brands);
            });
        }

        // Filter: Price Range
        if ($request->filled('min_price')) {
            $query->where(function ($pq) use ($request) {
                $min = (float) $request->get('min_price');
                $pq->where('price', '>=', $min)
                   ->orWhere(function ($sp) use ($min) {
                       $sp->whereNotNull('sale_price')->where('sale_price', '>=', $min);
                   });
            });
        }

        if ($request->filled('max_price')) {
            $query->where(function ($pq) use ($request) {
                $max = (float) $request->get('max_price');
                $pq->where('price', '<=', $max)
                   ->orWhere(function ($sp) use ($max) {
                       $sp->whereNotNull('sale_price')->where('sale_price', '<=', $max);
                   });
            });
        }

        // Filter: Sale
        if ($request->boolean('sale')) {
            $query->whereNotNull('sale_price')->whereColumn('sale_price', '<', 'price');
        }

        // Filter: In Stock Only
        if ($request->boolean('in_stock')) {
            $query->where('stock', '>', 0);
        }

        // Filter: Minimum Rating
        if ($request->filled('rating')) {
            $query->where('rating', '>=', (float) $request->get('rating'));
        }

        // Sorting
        $sort = $request->get('sort', 'relevance');
        match ($sort) {
            'newest' => $query->latest('id'),
            'price-asc' => $query->orderByRaw('COALESCE(sale_price, price) ASC'),
            'price-desc' => $query->orderByRaw('COALESCE(sale_price, price) DESC'),
            'rating' => $query->orderByDesc('rating')->orderByDesc('review_count'),
            'discount' => $query->whereNotNull('sale_price')->orderByRaw('((price - sale_price) / price) DESC'),
            default => $query->orderByDesc('is_featured')->latest('id'),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->withCount('products')->orderBy('sort_order')->get();
        $totalCatalogCount = Product::where('is_active', true)->count();

        // Popular search tags for quick suggestions
        $popularSearches = [
            ['ar' => 'أواني طهي جرانيت', 'en' => 'Granite Cookware', 'q' => 'granite'],
            ['ar' => 'سكاكين شيف', 'en' => 'Chef Knives', 'q' => 'knife'],
            ['ar' => 'برطمانات زجاج بوروسيليكات', 'en' => 'Borosilicate Jars', 'q' => 'borosilicate'],
            ['ar' => 'أواني حديد زهر', 'en' => 'Cast Iron', 'q' => 'cast iron'],
            ['ar' => 'قوالب خبز', 'en' => 'Bakeware', 'q' => 'baking'],
            ['ar' => 'استانلس ستيل', 'en' => 'Stainless Steel', 'q' => 'stainless steel'],
        ];

        // Fallback recommendations if zero results
        $suggestedProducts = ($products->total() === 0)
            ? Product::with('category')->where('is_active', true)->where('is_featured', true)->take(4)->get()
            : collect();

        // If no featured products found for suggestion, get latest products
        if ($products->total() === 0 && $suggestedProducts->isEmpty()) {
            $suggestedProducts = Product::with('category')->where('is_active', true)->latest('id')->take(4)->get();
        }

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

        return view('search', compact(
            'products',
            'q',
            'categories',
            'totalCatalogCount',
            'sort',
            'popularSearches',
            'suggestedProducts'
        ));
    }
}
