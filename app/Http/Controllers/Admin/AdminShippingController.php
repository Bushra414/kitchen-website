<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\ShippingRate;
use App\Services\ShippingService;
use Illuminate\Http\Request;

class AdminShippingController extends Controller
{
    /**
     * Display delivery fees and shipping management panel.
     */
    public function index()
    {
        ShippingService::seedDefaultsIfEmpty();

        $rates = ShippingRate::orderBy('id')->get();
        $defaultShippingFee = (float) Setting::get('default_shipping_fee', 75.00);
        $freeShippingThreshold = (float) Setting::get('free_shipping_threshold', 1000.00);
        $enableFreeShipping = (bool) Setting::get('enable_free_shipping', true);

        return view('admin.shipping.index', compact(
            'rates',
            'defaultShippingFee',
            'freeShippingThreshold',
            'enableFreeShipping'
        ));
    }

    /**
     * Update global store shipping & free delivery policy settings.
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'default_shipping_fee' => 'required|numeric|min:0',
            'free_shipping_threshold' => 'required|numeric|min:0',
            'enable_free_shipping' => 'nullable|boolean',
        ]);

        Setting::set('default_shipping_fee', (string) $validated['default_shipping_fee']);
        Setting::set('free_shipping_threshold', (string) $validated['free_shipping_threshold']);
        Setting::set('enable_free_shipping', $request->has('enable_free_shipping') ? '1' : '0');

        ShippingService::clearCache();

        $isAr = app()->getLocale() === 'ar';
        return back()->with('success', $isAr 
            ? 'تم حفظ إعدادات الشحن العامة وسياسة التوصيل بنجاح.' 
            : 'Global delivery fee policy and threshold updated successfully.');
    }

    /**
     * Update individual / governorate shipping rates.
     */
    public function updateRates(Request $request)
    {
        $validated = $request->validate([
            'rates' => 'required|array',
            'rates.*.id' => 'required|exists:shipping_rates,id',
            'rates.*.fee' => 'required|numeric|min:0',
            'rates.*.is_active' => 'nullable|boolean',
            'rates.*.estimated_days_min' => 'required|integer|min:1|max:30',
            'rates.*.estimated_days_max' => 'required|integer|min:1|max:30',
        ]);

        foreach ($validated['rates'] as $rateData) {
            ShippingRate::where('id', $rateData['id'])->update([
                'fee' => $rateData['fee'],
                'is_active' => !empty($rateData['is_active']),
                'estimated_days_min' => $rateData['estimated_days_min'],
                'estimated_days_max' => max($rateData['estimated_days_min'], $rateData['estimated_days_max']),
            ]);
        }

        ShippingService::clearCache();

        $isAr = app()->getLocale() === 'ar';
        return back()->with('success', $isAr 
            ? 'تم تحديث أسعار الشحن لكافة المحافظات بنجاح.' 
            : 'Governorate shipping rates and delivery times updated successfully.');
    }

    /**
     * Reset all shipping rates to factory defaults.
     */
    public function resetDefaults()
    {
        foreach (ShippingService::GOVERNORATES as $gov) {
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

        Setting::set('default_shipping_fee', '75.00');
        Setting::set('free_shipping_threshold', '1000.00');
        Setting::set('enable_free_shipping', '1');

        ShippingService::clearCache();

        $isAr = app()->getLocale() === 'ar';
        return back()->with('success', $isAr 
            ? 'تمت استعادة أسعار الشحن الافتراضية بنجاح.' 
            : 'Default shipping rates and delivery presets restored successfully.');
    }
}
