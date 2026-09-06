<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\Request;

class AdminReviewController extends Controller
{
    /**
     * Display a listing of product reviews.
     */
    public function index(Request $request)
    {
        $query = ProductReview::with(['user', 'product', 'order']);

        // Search
        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($sq) use ($q) {
                $sq->where('title', 'LIKE', "%{$q}%")
                   ->orWhere('comment', 'LIKE', "%{$q}%")
                   ->orWhereHas('user', function ($uq) use ($q) {
                       $uq->where('name', 'LIKE', "%{$q}%")
                          ->orWhere('email', 'LIKE', "%{$q}%");
                   })
                   ->orWhereHas('product', function ($pq) use ($q) {
                       $pq->where('name_en', 'LIKE', "%{$q}%")
                          ->orWhere('name_ar', 'LIKE', "%{$q}%")
                          ->orWhere('sku', 'LIKE', "%{$q}%");
                   });
            });
        }

        // Filter by Rating
        if ($request->filled('rating')) {
            $query->where('rating', (int) $request->get('rating'));
        }

        // Filter by Verified Purchase
        if ($request->filled('verified')) {
            $query->where('is_verified_purchase', $request->get('verified') === '1');
        }

        // Filter by Product
        if ($request->filled('product_id')) {
            $query->where('product_id', (int) $request->get('product_id'));
        }

        // Sorting
        $sortField = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_dir', 'desc');

        if (in_array($sortField, ['id', 'rating', 'created_at'])) {
            $query->orderBy($sortField, $sortOrder === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest();
        }

        $reviews = $query->paginate(10)->withQueryString();
        $products = Product::orderBy('name_en')->select('id', 'name_en', 'name_ar')->get();

        // Metrics for summary cards
        $totalReviews = ProductReview::count();
        $avgRating = $totalReviews > 0 ? round((float) ProductReview::avg('rating'), 1) : 0;
        $verifiedCount = ProductReview::where('is_verified_purchase', true)->count();
        $fiveStarCount = ProductReview::where('rating', 5)->count();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('admin.reviews._table', compact('reviews'))->render(),
                'total' => $reviews->total(),
            ]);
        }

        return view('admin.reviews.index', compact(
            'reviews',
            'products',
            'totalReviews',
            'avgRating',
            'verifiedCount',
            'fiveStarCount'
        ));
    }

    /**
     * Remove the specified review from storage.
     */
    public function destroy(Request $request, ProductReview $review)
    {
        $review->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('admin.reviews.deleted_success'),
            ]);
        }

        return redirect()->route('admin.reviews.index')
            ->with('success', __('admin.reviews.deleted_success'));
    }
}
