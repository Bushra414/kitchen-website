<?php

namespace App\Services;

use App\Models\Deal;
use App\Models\Product;

class DealService
{
    /**
     * Calculate the discounted price for a given sale price and deal configuration.
     */
    public static function calculateDiscountedPrice(float $salePrice, string $discountType, float $discountValue): float
    {
        if ($salePrice <= 0) {
            return 0.0;
        }

        if ($discountType === 'percentage') {
            $discounted = $salePrice * (1 - ($discountValue / 100));
        } else {
            $discounted = max(0, $salePrice - $discountValue);
        }

        return max(0.0, round($discounted, 2));
    }

    /**
     * Synchronize the promo_price for a single product based on active, currently running deals.
     */
    public static function syncProductPromoPrice(Product $product): void
    {
        $runningDeals = $product->deals()->currentlyRunning()->get();

        if ($runningDeals->isEmpty()) {
            $product->updateQuietly(['promo_price' => null]);
            return;
        }

        $salePrice = (float) $product->sale_price;
        $bestPromoPrice = null;

        foreach ($runningDeals as $deal) {
            $discounted = self::calculateDiscountedPrice(
                $salePrice,
                $deal->discount_type,
                (float) $deal->discount_value
            );

            if ($discounted < $salePrice) {
                if ($bestPromoPrice === null || $discounted < $bestPromoPrice) {
                    $bestPromoPrice = $discounted;
                }
            }
        }

        $product->updateQuietly(['promo_price' => $bestPromoPrice]);
    }

    /**
     * Synchronize promo_price across ALL products based on active running deals.
     */
    public static function syncAllPromoPrices(): void
    {
        $products = Product::with(['deals' => function ($q) {
            $q->currentlyRunning();
        }])->get();

        foreach ($products as $product) {
            $runningDeals = $product->deals;

            if ($runningDeals->isEmpty()) {
                if ($product->promo_price !== null) {
                    $product->updateQuietly(['promo_price' => null]);
                }
                continue;
            }

            $salePrice = (float) $product->sale_price;
            $bestPromoPrice = null;

            foreach ($runningDeals as $deal) {
                $discounted = self::calculateDiscountedPrice(
                    $salePrice,
                    $deal->discount_type,
                    (float) $deal->discount_value
                );

                if ($discounted < $salePrice) {
                    if ($bestPromoPrice === null || $discounted < $bestPromoPrice) {
                        $bestPromoPrice = $discounted;
                    }
                }
            }

            if ($product->promo_price != $bestPromoPrice) {
                $product->updateQuietly(['promo_price' => $bestPromoPrice]);
            }
        }
    }
}
