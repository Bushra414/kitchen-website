@extends('admin.layout')

@section('title', __('admin.products.edit_title', ['name' => $product->name_en]))
@section('page_title', __('admin.products.edit_page_title'))

@section('admin_content')
    <div class="admin-form-container" style="max-width: 960px;">

        <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data"
            class="admin-form-grid">
            @csrf
            @method('PUT')

            <div class="admin-panel" style="margin-bottom: 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
                    <h3 class="admin-panel-title">{{ __('admin.products.sec_identity_short') }}</h3>
                    <span class="tabular"
                        style="font-family: var(--font-mono); color: var(--gold); font-size: 0.8125rem;">{{ __('admin.products.id_label', ['id' => $product->id]) }}</span>
                </div>

                <div class="form-row">
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="name_en">{{ __('admin.products.title_en_label') }}</label>
                        <input type="text" id="name_en" name="name_en" value="{{ old('name_en', $product->name_en) }}"
                            class="form-input" required>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="name_ar">{{ __('admin.products.title_ar_label') }}</label>
                        <input type="text" id="name_ar" name="name_ar" value="{{ old('name_ar', $product->name_ar) }}"
                            class="form-input" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="category_id">{{ __('admin.products.category_label') }}</label>
                    <select id="category_id" name="category_id" class="form-input">
                        <option value="">{{ __('admin.products.select_category') }}</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name_en }} ({{ $cat->name_ar }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="material_en">{{ __('admin.products.material_en_label') }}</label>
                        <input type="text" id="material_en" name="material_en"
                            value="{{ old('material_en', $product->material_en) }}" class="form-input">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="material_ar">{{ __('admin.products.material_ar_label') }}</label>
                        <input type="text" id="material_ar" name="material_ar"
                            value="{{ old('material_ar', $product->material_ar) }}" class="form-input">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="brand_en">{{ __('admin.products.brand_label') }}</label>
                        <input type="text" id="brand_en" name="brand_en"
                            value="{{ old('brand_en', $product->brand_en) }}" class="form-input">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="badge_en">{{ __('admin.products.badge_edit_label') }}</label>
                        <input type="text" id="badge_en" name="badge_en"
                            value="{{ old('badge_en', $product->badge_en) }}" class="form-input">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description_en">{{ __('admin.products.desc_en_label') }}</label>
                    <textarea id="description_en" name="description_en" rows="3" class="form-input">{{ old('description_en', $product->description_en) }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description_ar">{{ __('admin.products.desc_ar_label') }}</label>
                    <textarea id="description_ar" name="description_ar" rows="3" class="form-input">{{ old('description_ar', $product->description_ar) }}</textarea>
                </div>
            </div>

            <!-- 2. Pricing & Stock -->
            <div class="admin-panel" style="margin-bottom: 1.5rem;">
                <h3 class="admin-panel-title" style="margin-bottom: 1.25rem;">{{ __('admin.products.sec_pricing_edit') }}</h3>

                <div class="form-row">
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="purchase_price">{{ __('admin.products.purchase_price_label') }}</label>
                        <input type="number" step="0.01" min="0" id="purchase_price" name="purchase_price"
                            value="{{ old('purchase_price', $product->purchase_price) }}" class="form-input" placeholder="{{ __('admin.products.purchase_price_ph') }}">
                        <p style="font-size: 0.75rem; color: var(--ink-3); margin-top: 0.25rem;">{{ __('admin.products.purchase_price_hint') }}</p>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="sale_price">{{ __('admin.products.sale_price_label') }} <span style="color: var(--terracotta);">*</span></label>
                        <input type="number" step="0.01" min="0" id="sale_price" name="sale_price"
                            value="{{ old('sale_price', $product->effective_price) }}" class="form-input" required>
                        <p style="font-size: 0.75rem; color: var(--ink-3); margin-top: 0.25rem;">{{ __('admin.products.sale_price_hint') }}</p>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="stock">{{ __('admin.products.stock_label') }} <span style="color: var(--terracotta);">*</span></label>
                        <input type="number" min="0" id="stock" name="stock"
                            value="{{ old('stock', $product->stock) }}" class="form-input" required>
                    </div>
                </div>

                <div style="display: flex; gap: 2rem; margin-top: 1rem; flex-wrap: wrap;">
                    <label class="filter-checkbox-label" style="cursor: pointer;">
                        <input type="checkbox" name="is_featured" value="1"
                            {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="filter-input">
                        <span class="custom-checkbox"></span>
                        <span class="filter-opt-name">{{ __('admin.products.feat_homepage') }}</span>
                    </label>
                    <label class="filter-checkbox-label" style="cursor: pointer;">
                        <input type="checkbox" name="is_atelier" value="1"
                            {{ old('is_atelier', $product->is_atelier) ? 'checked' : '' }} class="filter-input">
                        <span class="custom-checkbox"></span>
                        <span class="filter-opt-name">{{ __('admin.products.feat_atelier') }}</span>
                    </label>
                    <label class="filter-checkbox-label" style="cursor: pointer;">
                        <input type="checkbox" name="is_active" value="1"
                            {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="filter-input">
                        <span class="custom-checkbox"></span>
                        <span class="filter-opt-name">{{ __('admin.products.feat_active') }}</span>
                    </label>
                </div>
            </div>

            <!-- 3. Photography & Media -->
            <div class="admin-panel" style="margin-bottom: 1.5rem;">
                <h3 class="admin-panel-title" style="margin-bottom: 1.25rem;">{{ __('admin.products.sec_photography') }}</h3>

                @if ($product->image)
                    <div style="margin-bottom: 1rem;">
                        <div style="font-size: 0.8125rem; color: var(--ink-3); margin-bottom: 0.5rem;">{{ __('admin.products.current_image') }}</div>
                        <img src="{{ $product->image_url }}" alt="{{ $product->name_en }}"
                            style="max-height: 150px; border-radius: 0.75rem; border: 1px solid var(--border);">
                    </div>
                @endif

                <div class="form-group">
                    <label class="form-label" for="image_file">{{ __('admin.products.replace_image_label') }}</label>
                    <input type="file" id="image_file" name="image_file" class="form-input" accept="image/*">
                </div>

                <div class="form-group">
                    <label class="form-label" for="image_url">{{ __('admin.products.or_image_url') }}</label>
                    <input type="url" id="image_url" name="image_url"
                        value="{{ old('image_url', Str::startsWith($product->image, 'http') ? $product->image : '') }}"
                        class="form-input">
                </div>
            </div>

            <div class="admin-form-actions">
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-lg">{{ __('admin.products.cancel') }}</a>
                <button type="submit" class="btn btn-primary btn-lg">
                    <span>{{ __('admin.products.update_product') }}</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M5 12h14m-7-7 7 7-7 7" />
                    </svg>
                </button>
            </div>

        </form>

    </div>
@endsection
