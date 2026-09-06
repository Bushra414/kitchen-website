<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($sq) use ($q) {
                $sq->where('name_en', 'LIKE', "%{$q}%")
                   ->orWhere('name_ar', 'LIKE', "%{$q}%")
                   ->orWhere('sku', 'LIKE', "%{$q}%")
                   ->orWhere('brand_en', 'LIKE', "%{$q}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->get('category'));
        }

        if ($request->filled('stock_status')) {
            if ($request->get('stock_status') === 'low') {
                $query->where('stock', '<=', 10)->where('stock', '>', 0);
            } elseif ($request->get('stock_status') === 'out') {
                $query->where('stock', '<=', 0);
            }
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->get('status') === '1');
        }

        $sortField = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_dir', 'desc');
        $query->orderBy($sortField, $sortOrder);

        $products = $query->paginate(5)->withQueryString();
        $categories = Category::orderBy('name_en')->get();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('admin.products._table', compact('products', 'categories'))->render(),
                'total' => $products->total(),
            ]);
        }

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name_en')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'sku' => 'nullable|string|max:50|unique:products,sku',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'material_en' => 'nullable|string|max:100',
            'material_ar' => 'nullable|string|max:100',
            'brand_en' => 'nullable|string|max:100',
            'brand_ar' => 'nullable|string|max:100',
            'badge_en' => 'nullable|string|max:100',
            'badge_ar' => 'nullable|string|max:100',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'image_url' => 'nullable|url|max:500',
            'is_featured' => 'nullable|boolean',
            'is_atelier' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $imagePath = null;
        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('products', 'public');
        } elseif (!empty($validated['image_url'])) {
            $imagePath = $validated['image_url'];
        }

        $sku = !empty($validated['sku']) ? $validated['sku'] : 'MC-' . strtoupper(Str::random(6));
        $slug = Str::slug($validated['name_en']) . '-' . Str::lower(Str::random(4));

        $product = Product::create([
            'category_id' => $validated['category_id'] ?? null,
            'name_en' => $validated['name_en'],
            'name_ar' => $validated['name_ar'],
            'slug' => $slug,
            'sku' => $sku,
            'price' => $validated['price'],
            'sale_price' => $validated['sale_price'] ?? null,
            'stock' => $validated['stock'],
            'material_en' => $validated['material_en'] ?? null,
            'material_ar' => $validated['material_ar'] ?? null,
            'brand_en' => $validated['brand_en'] ?? 'Ebadah Company',
            'brand_ar' => $validated['brand_ar'] ?? 'شركة عباده للأجهزة الكهربائية',
            'badge_en' => $validated['badge_en'] ?? null,
            'badge_ar' => $validated['badge_ar'] ?? null,
            'description_en' => $validated['description_en'] ?? null,
            'description_ar' => $validated['description_ar'] ?? null,
            'image' => $imagePath,
            'is_featured' => $request->boolean('is_featured'),
            'is_atelier' => $request->boolean('is_atelier'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.products.index')->with('success', "Product '{$product->name_en}' created successfully.");
    }

    public function edit(int $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::orderBy('name_en')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, int $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'sku' => 'required|string|max:50|unique:products,sku,' . $product->id,
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'material_en' => 'nullable|string|max:100',
            'material_ar' => 'nullable|string|max:100',
            'brand_en' => 'nullable|string|max:100',
            'brand_ar' => 'nullable|string|max:100',
            'badge_en' => 'nullable|string|max:100',
            'badge_ar' => 'nullable|string|max:100',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'image_url' => 'nullable|url|max:500',
            'is_featured' => 'nullable|boolean',
            'is_atelier' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image_file')) {
            if ($product->image && !Str::startsWith($product->image, ['http://', 'https://'])) {
                Storage::disk('public')->delete($product->image);
            }
            $product->image = $request->file('image_file')->store('products', 'public');
        } elseif (!empty($validated['image_url'])) {
            $product->image = $validated['image_url'];
        }

        $product->update([
            'category_id' => $validated['category_id'] ?? null,
            'name_en' => $validated['name_en'],
            'name_ar' => $validated['name_ar'],
            'sku' => $validated['sku'],
            'price' => $validated['price'],
            'sale_price' => $validated['sale_price'] ?? null,
            'stock' => $validated['stock'],
            'material_en' => $validated['material_en'] ?? null,
            'material_ar' => $validated['material_ar'] ?? null,
            'brand_en' => $validated['brand_en'] ?? 'Ebadah Company',
            'brand_ar' => $validated['brand_ar'] ?? 'شركة عباده للأجهزة الكهربائية',
            'badge_en' => $validated['badge_en'] ?? null,
            'badge_ar' => $validated['badge_ar'] ?? null,
            'description_en' => $validated['description_en'] ?? null,
            'description_ar' => $validated['description_ar'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'is_atelier' => $request->boolean('is_atelier'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.products.index')->with('success', "Product '{$product->name_en}' updated successfully.");
    }

    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);
        $productName = $product->name_en;
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', "Product '{$productName}' deleted successfully.");
    }
}
