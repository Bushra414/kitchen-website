@extends('admin.layout')

@section('title', __('admin.products.create_title'))
@section('page_title', __('admin.products.create_page_title'))

@section('admin_content')
    <div class="admin-form-container" style="max-width: 960px;">

        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="admin-form-grid">
            @csrf

            <div class="admin-panel" style="margin-bottom: 1.5rem;">
                <h3 class="admin-panel-title" style="margin-bottom: 1.25rem;">{{ __('admin.products.sec_identity') }}</h3>

                <div class="form-row">
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="name_en">{{ __('admin.products.title_en_label') }}</label>
                        <input type="text" id="name_en" name="name_en" value="{{ old('name_en') }}" class="form-input"
                            required placeholder="{{ __('admin.products.title_en_ph') }}">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="name_ar">{{ __('admin.products.title_ar_label') }}</label>
                        <input type="text" id="name_ar" name="name_ar" value="{{ old('name_ar') }}" class="form-input"
                            required placeholder="{{ __('admin.products.title_ar_ph') }}">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="category_id">{{ __('admin.products.category_label') }}</label>
                        <select id="category_id" name="category_id" class="form-input">
                            <option value="">{{ __('admin.products.select_category') }}</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name_en }} ({{ $cat->name_ar }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="sku">{{ __('admin.products.sku_label') }}</label>
                        <input type="text" id="sku" name="sku" value="{{ old('sku') }}" class="form-input"
                            placeholder="{{ __('admin.products.sku_ph') }}">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="material_en">{{ __('admin.products.material_en_label') }}</label>
                        <input type="text" id="material_en" name="material_en" value="{{ old('material_en') }}"
                            class="form-input" placeholder="{{ __('admin.products.material_en_ph') }}">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="material_ar">{{ __('admin.products.material_ar_label') }}</label>
                        <input type="text" id="material_ar" name="material_ar" value="{{ old('material_ar') }}"
                            class="form-input" placeholder="{{ __('admin.products.material_ar_ph') }}">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="brand_en">{{ __('admin.products.brand_label') }}</label>
                        <input type="text" id="brand_en" name="brand_en"
                            value="{{ old('brand_en', 'Ebadah Company') }}" class="form-input">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="badge_en">{{ __('admin.products.badge_label') }}</label>
                        <input type="text" id="badge_en" name="badge_en" value="{{ old('badge_en') }}"
                            class="form-input" placeholder="{{ __('admin.products.badge_ph') }}">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description_en">{{ __('admin.products.desc_en_label') }}</label>
                    <textarea id="description_en" name="description_en" rows="3" class="form-input"
                        placeholder="{{ __('admin.products.desc_en_ph') }}">{{ old('description_en') }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description_ar">{{ __('admin.products.desc_ar_label') }}</label>
                    <textarea id="description_ar" name="description_ar" rows="3" class="form-input"
                        placeholder="{{ __('admin.products.desc_ar_ph') }}">{{ old('description_ar') }}</textarea>
                </div>
            </div>

            <!-- 2. Pricing & Inventory -->
            <div class="admin-panel" style="margin-bottom: 1.5rem;">
                <h3 class="admin-panel-title" style="margin-bottom: 1.25rem;">{{ __('admin.products.sec_pricing') }}</h3>

                <div class="form-row">
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="price">{{ __('admin.products.regular_price_label') }}</label>
                        <input type="number" step="0.01" min="0" id="price" name="price"
                            value="{{ old('price') }}" class="form-input" required placeholder="{{ __('admin.products.regular_price_ph') }}">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="sale_price">{{ __('admin.products.sale_price_label') }}</label>
                        <input type="number" step="0.01" min="0" id="sale_price" name="sale_price"
                            value="{{ old('sale_price') }}" class="form-input" placeholder="{{ __('admin.products.sale_price_ph') }}">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="stock">{{ __('admin.products.stock_label') }}</label>
                        <input type="number" min="0" id="stock" name="stock"
                            value="{{ old('stock', 15) }}" class="form-input" required>
                    </div>
                </div>

                <div style="display: flex; gap: 2rem; margin-top: 1rem; flex-wrap: wrap;">
                    <label class="filter-checkbox-label" style="cursor: pointer;">
                        <input type="checkbox" name="is_featured" value="1"
                            {{ old('is_featured') ? 'checked' : '' }} class="filter-input">
                        <span class="custom-checkbox"></span>
                        <span class="filter-opt-name">{{ __('admin.products.feat_homepage') }}</span>
                    </label>
                    <label class="filter-checkbox-label" style="cursor: pointer;">
                        <input type="checkbox" name="is_atelier" value="1" {{ old('is_atelier') ? 'checked' : '' }}
                            class="filter-input">
                        <span class="custom-checkbox"></span>
                        <span class="filter-opt-name">{{ __('admin.products.feat_atelier') }}</span>
                    </label>
                    <label class="filter-checkbox-label" style="cursor: pointer;">
                        <input type="checkbox" name="is_active" value="1"
                            {{ old('is_active', '1') ? 'checked' : '' }} class="filter-input">
                        <span class="custom-checkbox"></span>
                        <span class="filter-opt-name">{{ __('admin.products.feat_active') }}</span>
                    </label>
                </div>
            </div>

            <!-- 3. Photography & Media -->
            <div class="admin-panel" style="margin-bottom: 1.5rem;">
                <h3 class="admin-panel-title" style="margin-bottom: 1.25rem;">{{ __('admin.products.sec_photography') }}</h3>

                <div class="form-group">
                    <label class="form-label" for="image_file">{{ __('admin.products.upload_image_label') }}</label>
                    <input type="file" id="image_file" name="image_file" class="form-input" accept="image/*"
                        onchange="previewImage(this)">
                    <div style="font-size: 0.75rem; color: var(--ink-3); margin-top: 0.25rem;">{{ __('admin.products.upload_hint') }}</div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="image_url">{{ __('admin.products.or_image_url') }}</label>
                    <input type="url" id="image_url" name="image_url" value="{{ old('image_url') }}"
                        class="form-input" placeholder="{{ __('admin.products.image_url_ph') }}">
                </div>

                <div id="image-preview-container" style="margin-top: 1rem; display: none;">
                    <img id="image-preview" src="" alt="Preview"
                        style="max-height: 180px; border-radius: 0.75rem; border: 1px solid var(--border);">
                </div>
            </div>

            <div class="admin-form-actions">
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-lg">{{ __('admin.products.cancel') }}</a>
                <button type="submit" class="btn btn-primary btn-lg">
                    <span>{{ __('admin.products.save_and_publish') }}</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M5 12h14m-7-7 7 7-7 7" />
                    </svg>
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
