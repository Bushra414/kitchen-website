<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminPromotionController extends Controller
{
    public function index(Request $request)
    {
        $promotions = Promotion::latest()->paginate(15)->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html'  => view('admin.promotions._table', compact('promotions'))->render(),
                'total' => $promotions->total(),
            ]);
        }

        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        return view('admin.promotions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'subtitle_en' => 'nullable|string|max:255',
            'subtitle_ar' => 'nullable|string|max:255',
            'code' => 'nullable|string|max:50|unique:promotions,code',
            'discount_percent' => 'nullable|integer|min:0|max:100',
            'target_url' => 'nullable|string|max:255',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'image_url' => 'nullable|url|max:500',
            'is_active' => 'nullable|boolean',
        ]);

        $imagePath = null;
        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('promotions', 'public');
        } elseif (!empty($validated['image_url'])) {
            $imagePath = $validated['image_url'];
        }

        Promotion::create([
            'title_en' => $validated['title_en'],
            'title_ar' => $validated['title_ar'],
            'subtitle_en' => $validated['subtitle_en'] ?? null,
            'subtitle_ar' => $validated['subtitle_ar'] ?? null,
            'code' => !empty($validated['code']) ? strtoupper($validated['code']) : null,
            'discount_percent' => $validated['discount_percent'] ?? null,
            'banner_image' => $imagePath,
            'target_url' => $validated['target_url'] ?? '/products',
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.promotions.index')->with('success', "Promotion '{$validated['title_en']}' created successfully.");
    }

    public function edit(int $id)
    {
        $promotion = Promotion::findOrFail($id);
        return view('admin.promotions.edit', compact('promotion'));
    }

    public function update(Request $request, int $id)
    {
        $promotion = Promotion::findOrFail($id);

        $validated = $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'subtitle_en' => 'nullable|string|max:255',
            'subtitle_ar' => 'nullable|string|max:255',
            'code' => 'nullable|string|max:50|unique:promotions,code,' . $promotion->id,
            'discount_percent' => 'nullable|integer|min:0|max:100',
            'target_url' => 'nullable|string|max:255',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'image_url' => 'nullable|url|max:500',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image_file')) {
            if ($promotion->banner_image && !Str::startsWith($promotion->banner_image, ['http://', 'https://'])) {
                Storage::disk('public')->delete($promotion->banner_image);
            }
            $promotion->banner_image = $request->file('image_file')->store('promotions', 'public');
        } elseif (!empty($validated['image_url'])) {
            $promotion->banner_image = $validated['image_url'];
        }

        $promotion->update([
            'title_en' => $validated['title_en'],
            'title_ar' => $validated['title_ar'],
            'subtitle_en' => $validated['subtitle_en'] ?? null,
            'subtitle_ar' => $validated['subtitle_ar'] ?? null,
            'code' => !empty($validated['code']) ? strtoupper($validated['code']) : null,
            'discount_percent' => $validated['discount_percent'] ?? null,
            'target_url' => $validated['target_url'] ?? '/products',
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.promotions.index')->with('success', "Promotion '{$promotion->title_en}' updated successfully.");
    }

    public function destroy(int $id)
    {
        $promotion = Promotion::findOrFail($id);
        $promotion->delete();
        return redirect()->route('admin.promotions.index')->with('success', "Promotion deleted successfully.");
    }
}
