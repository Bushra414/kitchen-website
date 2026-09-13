<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Store or update a customer review for a product.
     */
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:150',
            'comment' => 'nullable|string|max:2000',
        ]);

        $user = Auth::user();
        $isVerified = $user->hasPurchasedProduct($product->id);

        $orderItem = OrderItem::where('product_id', $product->id)
            ->whereHas('order', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->first();

        $review = ProductReview::updateOrCreate(
            [
                'user_id' => $user->id,
                'product_id' => $product->id,
            ],
            [
                'order_id' => $orderItem?->order_id,
                'rating' => $validated['rating'],
                'title' => $validated['title'] ?? null,
                'comment' => $validated['comment'] ?? null,
                'is_verified_purchase' => $isVerified,
            ]
        );

        // Notify admins about the new review
        try {
            app(\App\Services\FcmService::class)->sendToAdmins(
                "✦ New Product Review ({$review->rating}★)",
                "{$user->name} reviewed \"{$product->name_en}\": \"" . \Illuminate\Support\Str::limit($review->comment ?: 'No comment provided', 60) . "\"",
                [
                    'type' => 'new_review',
                    'product_id' => (string) $product->id,
                    'review_id' => (string) $review->id,
                    'rating' => (string) $review->rating,
                ],
                asset('favicon.ico'),
                route('admin.reviews.index')
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("FCM Review notification dispatch failed: " . $e->getMessage());
        }

        $isAr = app()->getLocale() === 'ar';

        $starLabels = [
            1 => $isAr ? 'تم تسجيل تقييمك (١★)' : 'Rating saved: 1★ (Poor)',
            2 => $isAr ? 'تم تسجيل تقييمك (٢★)' : 'Rating saved: 2★ (Fair)',
            3 => $isAr ? 'تم تسجيل تقييمك (٣★)' : 'Rating saved: 3★ (Good)',
            4 => $isAr ? 'تم تسجيل تقييمك (٤★ ممتاز)' : 'Rating saved: 4★ (Great)',
            5 => $isAr ? 'تم تسجيل تقييمك (٥★ استثنائي)' : 'Rating saved: 5★ (Exceptional)',
        ];

        $message = $starLabels[$review->rating] ?? ($isAr ? 'تم حفظ التقييم بنجاح.' : 'Rating saved successfully.');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'rating' => $review->rating,
                'review' => $review,
                'product_rating' => $product->fresh()->rating,
                'review_count' => $product->fresh()->review_count,
            ]);
        }

        return redirect()->to(url()->previous() . '#reviews')->with('review_success', $message);
    }

    /**
     * Update an existing review.
     */
    public function update(Request $request, ProductReview $review)
    {
        abort_unless($review->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:150',
            'comment' => 'nullable|string|max:2000',
        ]);

        $user = Auth::user();
        $isVerified = $user->hasPurchasedProduct($review->product_id);

        $review->update([
            'rating' => $validated['rating'],
            'title' => $validated['title'] ?? null,
            'comment' => $validated['comment'] ?? null,
            'is_verified_purchase' => $isVerified,
        ]);

        $isAr = app()->getLocale() === 'ar';
        $message = $isAr
            ? 'تم تحديث تقييمك ورأيك بنجاح.'
            : 'Your rating and review have been updated successfully.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'review' => $review,
            ]);
        }

        return redirect()->to(url()->previous() . '#reviews')->with('review_success', $message);
    }

    /**
     * Delete an existing review.
     */
    public function destroy(ProductReview $review)
    {
        $user = Auth::user();
        abort_unless($review->user_id === $user->id || $user->isAdmin(), 403);

        $review->delete();

        $isAr = app()->getLocale() === 'ar';
        $message = $isAr
            ? 'تم حذف التقييم بنجاح.'
            : 'Your review has been removed successfully.';

        return redirect()->to(url()->previous() . '#reviews')->with('review_success', $message);
    }
}
