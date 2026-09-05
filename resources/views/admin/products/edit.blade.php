@extends('admin.layout')

@section('title', "Edit {$product->name_en} — Maison & Co.")
@section('page_title', 'Edit Product')

@section('admin_content')
<div class="admin-form-container" style="max-width: 960px;">

    <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data" class="admin-form-grid">
        @csrf
        @method('PUT')

        <div class="admin-panel" style="margin-bottom: 1.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
                <h3 class="admin-panel-title">1. Product Identity</h3>
                <span class="tabular" style="font-family: var(--font-mono); color: var(--gold); font-size: 0.8125rem;">ID #{{ $product->id }}</span>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="name_en">Product Title (English) *</label>
                    <input type="text" id="name_en" name="name_en" value="{{ old('name_en', $product->name_en) }}" class="form-input" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="name_ar">اسم المنتج (العربية) *</label>
                    <input type="text" id="name_ar" name="name_ar" value="{{ old('name_ar', $product->name_ar) }}" class="form-input" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="category_id">Category</label>
                    <select id="category_id" name="category_id" class="form-input">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name_en }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="sku">SKU Code *</label>
                    <input type="text" id="sku" name="sku" value="{{ old('sku', $product->sku) }}" class="form-input" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="material_en">Material (English)</label>
                    <input type="text" id="material_en" name="material_en" value="{{ old('material_en', $product->material_en) }}" class="form-input">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="material_ar">المادة (العربية)</label>
                    <input type="text" id="material_ar" name="material_ar" value="{{ old('material_ar', $product->material_ar) }}" class="form-input">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="brand_en">Brand Name</label>
                    <input type="text" id="brand_en" name="brand_en" value="{{ old('brand_en', $product->brand_en) }}" class="form-input">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="badge_en">Promotional Badge</label>
                    <input type="text" id="badge_en" name="badge_en" value="{{ old('badge_en', $product->badge_en) }}" class="form-input">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="description_en">Detailed Description (English)</label>
                <textarea id="description_en" name="description_en" rows="3" class="form-input">{{ old('description_en', $product->description_en) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="description_ar">الوصف التفصيلي (العربية)</label>
                <textarea id="description_ar" name="description_ar" rows="3" class="form-input">{{ old('description_ar', $product->description_ar) }}</textarea>
            </div>
        </div>

        <!-- 2. Pricing & Stock -->
        <div class="admin-panel" style="margin-bottom: 1.5rem;">
            <h3 class="admin-panel-title" style="margin-bottom: 1.25rem;">2. Pricing &amp; Stock</h3>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="price">Regular Price (EGP) *</label>
                    <input type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price', $product->price) }}" class="form-input" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="sale_price">Sale Price (EGP)</label>
                    <input type="number" step="0.01" min="0" id="sale_price" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" class="form-input">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="stock">Inventory Stock Quantity *</label>
                    <input type="number" min="0" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" class="form-input" required>
                </div>
            </div>

            <div style="display: flex; gap: 2rem; margin-top: 1rem; flex-wrap: wrap;">
                <label class="filter-checkbox-label" style="cursor: pointer;">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="filter-input">
                    <span class="custom-checkbox"></span>
                    <span class="filter-opt-name">Feature on Homepage</span>
                </label>
                <label class="filter-checkbox-label" style="cursor: pointer;">
                    <input type="checkbox" name="is_atelier" value="1" {{ old('is_atelier', $product->is_atelier) ? 'checked' : '' }} class="filter-input">
                    <span class="custom-checkbox"></span>
                    <span class="filter-opt-name">Showcase in Atelier</span>
                </label>
                <label class="filter-checkbox-label" style="cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="filter-input">
                    <span class="custom-checkbox"></span>
                    <span class="filter-opt-name">Active / Published</span>
                </label>
            </div>
        </div>

        <!-- 3. Photography & Media -->
        <div class="admin-panel" style="margin-bottom: 1.5rem;">
            <h3 class="admin-panel-title" style="margin-bottom: 1.25rem;">3. Photography &amp; Images</h3>

            @if($product->image)
                <div style="margin-bottom: 1rem;">
                    <div style="font-size: 0.8125rem; color: var(--ink-3); margin-bottom: 0.5rem;">Current Product Image:</div>
                    <img src="{{ $product->image_url }}" alt="{{ $product->name_en }}" style="max-height: 150px; border-radius: 0.75rem; border: 1px solid var(--border);">
                </div>
            @endif

            <div class="form-group">
                <label class="form-label" for="image_file">Replace with New File Upload</label>
                <input type="file" id="image_file" name="image_file" class="form-input" accept="image/*">
            </div>

            <div class="form-group">
                <label class="form-label" for="image_url">Or Image URL</label>
                <input type="url" id="image_url" name="image_url" value="{{ old('image_url', Str::startsWith($product->image, 'http') ? $product->image : '') }}" class="form-input">
            </div>
        </div>

        <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 2rem;">
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-lg">Cancel</a>
            <button type="submit" class="btn btn-primary btn-lg">
                <span>Update Changes</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
            </button>
        </div>

    </form>

</div>
@endsection
