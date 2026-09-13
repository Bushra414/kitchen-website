<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\ShippingRate;
use Illuminate\Support\Facades\Cache;

class ShippingService
{
    /**
     * Default governorates map for initialization.
     */
    public const GOVERNORATES = [
        ['code' => 'Cairo', 'name_en' => 'Cairo', 'name_ar' => 'القاهرة', 'fee' => 50.00, 'min_days' => 1, 'max_days' => 2],
        ['code' => 'Giza', 'name_en' => 'Giza', 'name_ar' => 'الجيزة', 'fee' => 50.00, 'min_days' => 1, 'max_days' => 2],
        ['code' => 'Alexandria', 'name_en' => 'Alexandria', 'name_ar' => 'الإسكندرية', 'fee' => 65.00, 'min_days' => 2, 'max_days' => 3],
        ['code' => 'Qalyubia', 'name_en' => 'Qalyubia', 'name_ar' => 'القليوبية', 'fee' => 65.00, 'min_days' => 1, 'max_days' => 3],
        ['code' => 'Sharqia', 'name_en' => 'Sharqia', 'name_ar' => 'الشرقية', 'fee' => 65.00, 'min_days' => 2, 'max_days' => 3],
        ['code' => 'Dakahlia', 'name_en' => 'Dakahlia', 'name_ar' => 'الدقهلية', 'fee' => 65.00, 'min_days' => 2, 'max_days' => 3],
        ['code' => 'Gharbia', 'name_en' => 'Gharbia', 'name_ar' => 'الغربية', 'fee' => 65.00, 'min_days' => 2, 'max_days' => 3],
        ['code' => 'Monufia', 'name_en' => 'Monufia', 'name_ar' => 'المنوفية', 'fee' => 65.00, 'min_days' => 2, 'max_days' => 3],
        ['code' => 'Beheira', 'name_en' => 'Beheira', 'name_ar' => 'البحيرة', 'fee' => 65.00, 'min_days' => 2, 'max_days' => 3],
        ['code' => 'Kafr El Sheikh', 'name_en' => 'Kafr El Sheikh', 'name_ar' => 'كفر الشيخ', 'fee' => 65.00, 'min_days' => 2, 'max_days' => 3],
        ['code' => 'Damietta', 'name_en' => 'Damietta', 'name_ar' => 'دمياط', 'fee' => 65.00, 'min_days' => 2, 'max_days' => 3],
        ['code' => 'Port Said', 'name_en' => 'Port Said', 'name_ar' => 'بورسعيد', 'fee' => 70.00, 'min_days' => 2, 'max_days' => 3],
        ['code' => 'Ismailia', 'name_en' => 'Ismailia', 'name_ar' => 'الإسماعيلية', 'fee' => 70.00, 'min_days' => 2, 'max_days' => 3],
        ['code' => 'Suez', 'name_en' => 'Suez', 'name_ar' => 'السويس', 'fee' => 70.00, 'min_days' => 2, 'max_days' => 3],
        ['code' => 'Red Sea', 'name_en' => 'Red Sea / Hurghada', 'name_ar' => 'البحر الأحمر', 'fee' => 90.00, 'min_days' => 3, 'max_days' => 5],
        ['code' => 'South Sinai', 'name_en' => 'South Sinai / Sharm', 'name_ar' => 'جنوب سيناء', 'fee' => 90.00, 'min_days' => 3, 'max_days' => 5],
        ['code' => 'Faiyum', 'name_en' => 'Faiyum', 'name_ar' => 'الفيوم', 'fee' => 80.00, 'min_days' => 2, 'max_days' => 4],
        ['code' => 'Beni Suef', 'name_en' => 'Beni Suef', 'name_ar' => 'بني سويف', 'fee' => 80.00, 'min_days' => 2, 'max_days' => 4],
        ['code' => 'Minya', 'name_en' => 'Minya', 'name_ar' => 'المنيا', 'fee' => 85.00, 'min_days' => 2, 'max_days' => 4],
        ['code' => 'Asyut', 'name_en' => 'Asyut', 'name_ar' => 'أسيوط', 'fee' => 85.00, 'min_days' => 2, 'max_days' => 4],
        ['code' => 'Sohag', 'name_en' => 'Sohag', 'name_ar' => 'سوهاج', 'fee' => 90.00, 'min_days' => 3, 'max_days' => 5],
        ['code' => 'Qena', 'name_en' => 'Qena', 'name_ar' => 'قنا', 'fee' => 90.00, 'min_days' => 3, 'max_days' => 5],
        ['code' => 'Luxor', 'name_en' => 'Luxor', 'name_ar' => 'الأقصر', 'fee' => 95.00, 'min_days' => 3, 'max_days' => 5],
        ['code' => 'Aswan', 'name_en' => 'Aswan', 'name_ar' => 'أسوان', 'fee' => 95.00, 'min_days' => 3, 'max_days' => 5],
        ['code' => 'Matrouh', 'name_en' => 'Matrouh', 'name_ar' => 'مطروح', 'fee' => 90.00, 'min_days' => 3, 'max_days' => 5],
        ['code' => 'Other', 'name_en' => 'Other Governorates', 'name_ar' => 'باقي المحافظات', 'fee' => 75.00, 'min_days' => 2, 'max_days' => 4],
    ];

    /**
     * Calculate shipping fee for given governorate and subtotal.
     *
     * @param string|null $governorate
     * @param float $subtotal
     * @return array{fee: float, is_free: bool, threshold: float, rate: ?ShippingRate, estimated_days: string}
     */
    public static function calculate(?string $governorate, float $subtotal = 0.0): array
    {
        $defaultFee = (float) Setting::get('default_shipping_fee', 75.00);
        $freeShippingThreshold = (float) Setting::get('free_shipping_threshold', 1000.00);
        $enableFreeShipping = (bool) Setting::get('enable_free_shipping', true);

        $rate = null;
        $fee = $defaultFee;
        $estimatedDays = app()->getLocale() === 'ar' ? '٢-٤ أيام عمل' : '2-4 business days';

        if (!empty($governorate)) {
            try {
                $rate = ShippingRate::where('governorate_code', $governorate)->first();
                if ($rate && $rate->is_active) {
                    $fee = (float) $rate->fee;
                    $estimatedDays = $rate->estimated_delivery;
                    if ($rate->free_shipping_threshold !== null && $rate->free_shipping_threshold > 0) {
                        $freeShippingThreshold = (float) $rate->free_shipping_threshold;
                    }
                }
            } catch (\Exception $e) {
                // Fallback to defaults
            }
        }

        $isFree = false;
        if ($enableFreeShipping && $subtotal > 0 && $subtotal >= $freeShippingThreshold) {
            $fee = 0.00;
            $isFree = true;
        }

        return [
            'fee' => $fee,
            'is_free' => $isFree,
            'threshold' => $freeShippingThreshold,
            'enable_free_shipping' => $enableFreeShipping,
            'rate' => $rate,
            'estimated_days' => $estimatedDays,
        ];
    }

    /**
     * Get all shipping rates as an associative dictionary for fast client-side lookup.
     */
    public static function getRatesMap(): array
    {
        return Cache::remember('shipping_rates_map', 3600, function () {
            $defaultFee = (float) Setting::get('default_shipping_fee', 75.00);
            $freeThreshold = (float) Setting::get('free_shipping_threshold', 1000.00);
            $enableFree = (bool) Setting::get('enable_free_shipping', true);

            $rates = [];
            try {
                $dbRates = ShippingRate::all()->keyBy('governorate_code');
                foreach (self::GOVERNORATES as $gov) {
                    $dbRate = $dbRates->get($gov['code']);
                    $rates[$gov['code']] = [
                        'code' => $gov['code'],
                        'name_en' => $gov['name_en'],
                        'name_ar' => $gov['name_ar'],
                        'fee' => $dbRate ? (float) $dbRate->fee : (float) $gov['fee'],
                        'is_active' => $dbRate ? (bool) $dbRate->is_active : true,
                        'estimated_days_min' => $dbRate ? (int) $dbRate->estimated_days_min : (int) $gov['min_days'],
                        'estimated_days_max' => $dbRate ? (int) $dbRate->estimated_days_max : (int) $gov['max_days'],
                    ];
                }
            } catch (\Exception $e) {
                foreach (self::GOVERNORATES as $gov) {
                    $rates[$gov['code']] = [
                        'code' => $gov['code'],
                        'name_en' => $gov['name_en'],
                        'name_ar' => $gov['name_ar'],
                        'fee' => (float) $gov['fee'],
                        'is_active' => true,
                        'estimated_days_min' => (int) $gov['min_days'],
                        'estimated_days_max' => (int) $gov['max_days'],
                    ];
                }
            }

            return [
                'default_fee' => $defaultFee,
                'free_threshold' => $freeThreshold,
                'enable_free_shipping' => $enableFree,
                'rates' => $rates,
            ];
        });
    }

    /**
     * Clear shipping rates and calculation cache.
     */
    public static function clearCache(): void
    {
        Cache::forget('shipping_rates_map');
        Cache::forget('app_setting_default_shipping_fee');
        Cache::forget('app_setting_free_shipping_threshold');
        Cache::forget('app_setting_enable_free_shipping');
    }

    /**
     * Seed or reset default shipping rates in the database.
     */
    public static function seedDefaults(bool $force = false): void
    {
        try {
            if ($force || ShippingRate::count() === 0) {
                foreach (self::GOVERNORATES as $gov) {
                    ShippingRate::updateOrCreate(
                        ['governorate_code' => $gov['code']],
                        [
                            'name_en' => $gov['name_en'],
                            'name_ar' => $gov['name_ar'],
                            'fee' => $gov['fee'],
                            'free_shipping_threshold' => null,
                            'is_active' => true,
                            'estimated_days_min' => $gov['min_days'],
                            'estimated_days_max' => $gov['max_days'],
                        ]
                    );
                }
                self::clearCache();
            }
        } catch (\Exception $e) {}
    }

    /**
     * Ensure default rates exist in the database.
     */
    public static function seedDefaultsIfEmpty(): void
    {
        self::seedDefaults(false);
    }
}
