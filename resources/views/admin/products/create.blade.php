@extends('admin.layout')

@section('title', 'Create Product — Maison & Co.')
@section('page_title', 'Add New Culinary Product')

@section('admin_content')
<div class="admin-form-container" style="max-width: 960px;">

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="admin-form-grid">
        @csrf

        <div class="admin-panel" style="margin-bottom: 1.5rem;">
            <h3 class="admin-panel-title" style="margin-bottom: 1.25rem;">1. Product Identity (English &amp; Arabic)</h3>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="name_en">Product Title (English) *</label>
                    <input type="text" id="name_en" name="name_en" value="{{ old('name_en') }}" class="form-input" required placeholder="e.g. Heritage Cast Iron Dutch Oven (28cm)">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="name_ar">اسم المنتج (العربية) *</label>
                    <input type="text" id="name_ar" name="name_ar" value="{{ old('name_ar') }}" class="form-input" required placeholder="مثال: حلة حديد زهر فرنسية كلاسيكية (٢٨ سم)">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="category_id">Category</label>
                    <select id="category_id" name="category_id" class="form-input">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name_en }} ({{ $cat->name_ar }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="sku">SKU / Identifier (Optional - auto-generated)</label>
                    <input type="text" id="sku" name="sku" value="{{ old('sku') }}" class="form-input" placeholder="e.g. MC-CO-001">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="material_en">Material (English)</label>
                    <input type="text" id="material_en" name="material_en" value="{{ old('material_en') }}" class="form-input" placeholder="e.g. Cast Iron / Stainless Steel">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="material_ar">المادة الأساسية (العربية)</label>
                    <input type="text" id="material_ar" name="material_ar" value="{{ old('material_ar') }}" class="form-input" placeholder="مثال: حديد زهر / ستانلس ستيل">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="brand_en">Brand Name</label>
                    <input type="text" id="brand_en" name="brand_en" value="{{ old('brand_en', 'Maison & Co.') }}" class="form-input">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="badge_en">Promotional Badge (e.g. Bestseller, Heirloom)</label>
                    <input type="text" id="badge_en" name="badge_en" value="{{ old('badge_en') }}" class="form-input" placeholder="e.g. Heirloom Edition">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="description_en">Detailed Description (English)</label>
                <textarea id="description_en" name="description_en" rows="3" class="form-input" placeholder="Describe the culinary object, metallurgy, and culinary applications...">{{ old('description_en') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="description_ar">الوصف التفصيلي (العربية)</label>
                <textarea id="description_ar" name="description_ar" rows="3" class="form-input" placeholder="اشرح تفاصيل القطعة وصناعتها واستخداماتها في الطهي...">{{ old('description_ar') }}</textarea>
            </div>
        </div>

        <!-- 2. Pricing & Inventory -->
        <div class="admin-panel" style="margin-bottom: 1.5rem;">
            <h3 class="admin-panel-title" style="margin-bottom: 1.25rem;">2. Pricing &amp; Inventory</h3>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="price">Regular Price (EGP) *</label>
                    <input type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price') }}" class="form-input" required placeholder="4250.00">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="sale_price">Sale Price (EGP) — Optional</label>
                    <input type="number" step="0.01" min="0" id="sale_price" name="sale_price" value="{{ old('sale_price') }}" class="form-input" placeholder="3825.00">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="stock">Inventory Stock Quantity *</label>
                    <input type="number" min="0" id="stock" name="stock" value="{{ old('stock', 15) }}" class="form-input" required>
                </div>
            </div>

            <div style="display: flex; gap: 2rem; margin-top: 1rem; flex-wrap: wrap;">
                <label class="filter-checkbox-label" style="cursor: pointer;">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="filter-input">
                    <span class="custom-checkbox"></span>
                    <span class="filter-opt-name">Feature on Homepage Shop</span>
                </label>
                <label class="filter-checkbox-label" style="cursor: pointer;">
                    <input type="checkbox" name="is_atelier" value="1" {{ old('is_atelier') ? 'checked' : '' }} class="filter-input">
                    <span class="custom-checkbox"></span>
                    <span class="filter-opt-name">Showcase in Interactive Atelier</span>
                </label>
                <label class="filter-checkbox-label" style="cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }} class="filter-input">
                    <span class="custom-checkbox"></span>
                    <span class="filter-opt-name">Active / Published</span>
                </label>
            </div>
        </div>

        <!-- 3. Photography & Media -->
        <div class="admin-panel" style="margin-bottom: 1.5rem;">
            <h3 class="admin-panel-title" style="margin-bottom: 1.25rem;">3. Photography &amp; Images</h3>

            <div class="form-group">
                <label class="form-label" for="image_file">Upload Primary Product Image</label>
                <input type="file" id="image_file" name="image_file" class="form-input" accept="image/*" onchange="previewImage(this)">
                <div style="font-size: 0.75rem; color: var(--ink-3); margin-top: 0.25rem;">Upload JPG, PNG, or WebP up to 4MB. Saved to public storage.</div>
            </div>

            <div class="form-group">
                <label class="form-label" for="image_url">Or Image URL (Unsplash / External CDN)</label>
                <input type="url" id="image_url" name="image_url" value="{{ old('image_url') }}" class="form-input" placeholder="https://images.unsplash.com/photo-...">
            </div>

            <div id="image-preview-container" style="margin-top: 1rem; display: none;">
                <img id="image-preview" src="" alt="Preview" style="max-height: 180px; border-radius: 0.75rem; border: 1px solid var(--border);">
            </div>
        </div>

        <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 2rem;">
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-lg">Cancel</a>
            <button type="submit" class="btn btn-primary btn-lg">
                <span>Save &amp; Publish Product</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
            </button>
        </div>

    </form>

</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('image-preview').src = e.target.result;
            document.getElementById('image-preview-container').style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
