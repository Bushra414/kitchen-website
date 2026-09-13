<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deal;
use App\Models\Product;
use App\Services\DealService;
use Illuminate\Http\Request;

class AdminDealController extends Controller
{
    public function index(Request $request)
    {
        // Automatically sync promo prices to ensure expired deals are cleared
        DealService::syncAllPromoPrices();

        $deals = Deal::with('products')->latest()->paginate(15)->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html'  => view('admin.deals._table', compact('deals'))->render(),
                'total' => $deals->total(),
            ]);
        }

        return view('admin.deals.index', compact('deals'));
    }

    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name_en')->get();
        return view('admin.deals.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'badge_en' => 'nullable|string|max:100',
            'badge_ar' => 'nullable|string|max:100',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'is_active' => 'nullable|boolean',
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'exists:products,id',
        ]);

        $deal = Deal::create([
            'title_en' => $validated['title_en'],
            'title_ar' => $validated['title_ar'],
            'badge_en' => $validated['badge_en'] ?? null,
            'badge_ar' => $validated['badge_ar'] ?? null,
            'description_en' => $validated['description_en'] ?? null,
            'description_ar' => $validated['description_ar'] ?? null,
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        if (!empty($validated['product_ids'])) {
            $deal->products()->sync($validated['product_ids']);
        }

        DealService::syncAllPromoPrices();

        return redirect()->route('admin.deals.index')->with('success', "Deal '{$deal->title_en}' created successfully.");
    }

    public function edit(int $id)
    {
        $deal = Deal::with('products')->findOrFail($id);
        $products = Product::where('is_active', true)->orderBy('name_en')->get();
        return view('admin.deals.edit', compact('deal', 'products'));
    }

    public function update(Request $request, int $id)
    {
        $deal = Deal::findOrFail($id);

        $validated = $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'badge_en' => 'nullable|string|max:100',
            'badge_ar' => 'nullable|string|max:100',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'is_active' => 'nullable|boolean',
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'exists:products,id',
        ]);

        $deal->update([
            'title_en' => $validated['title_en'],
            'title_ar' => $validated['title_ar'],
            'badge_en' => $validated['badge_en'] ?? null,
            'badge_ar' => $validated['badge_ar'] ?? null,
            'description_en' => $validated['description_en'] ?? null,
            'description_ar' => $validated['description_ar'] ?? null,
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        $deal->products()->sync($validated['product_ids'] ?? []);

        DealService::syncAllPromoPrices();

        return redirect()->route('admin.deals.index')->with('success', "Deal '{$deal->title_en}' updated successfully.");
    }

    public function destroy(int $id)
    {
        $deal = Deal::findOrFail($id);
        $deal->products()->detach();
        $deal->delete();

        DealService::syncAllPromoPrices();

        return redirect()->route('admin.deals.index')->with('success', "Deal deleted successfully.");
    }
}
