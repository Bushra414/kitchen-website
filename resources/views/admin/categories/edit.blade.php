@extends('admin.layout')

@section('title', __('admin.categories.edit_title', ['name' => $category->name_en]))
@section('page_title', __('admin.categories.edit_page_title'))

@section('admin_content')
    <div class="admin-form-container" style="max-width: 720px;">

        <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" enctype="multipart/form-data"
            class="admin-panel">
            @csrf
            @method('PUT')

            <h3 class="admin-panel-title" style="margin-bottom: 1.5rem;">{{ __('admin.categories.info_heading_edit') }}</h3>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="name_en">{{ __('admin.categories.name_en_label') }}</label>
                    <input type="text" id="name_en" name="name_en" value="{{ old('name_en', $category->name_en) }}"
                        class="form-input" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="name_ar">{{ __('admin.categories.name_ar_label') }}</label>
                    <input type="text" id="name_ar" name="name_ar" value="{{ old('name_ar', $category->name_ar) }}"
                        class="form-input" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="slug">{{ __('admin.categories.slug_edit_label') }}</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $category->slug) }}"
                        class="form-input" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="sort_order">{{ __('admin.categories.sort_order_label') }}</label>
                    <input type="number" id="sort_order" name="sort_order"
                        value="{{ old('sort_order', $category->sort_order) }}" class="form-input">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="badge_en">{{ __('admin.categories.badge_edit_label') }}</label>
                <input type="text" id="badge_en" name="badge_en" value="{{ old('badge_en', $category->badge_en) }}"
                    class="form-input">
            </div>

            <div class="form-group">
                <label class="form-label" for="description_en">{{ __('admin.categories.desc_en_label') }}</label>
                <textarea id="description_en" name="description_en" rows="2" class="form-input">{{ old('description_en', $category->description_en) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="description_ar">{{ __('admin.categories.desc_ar_label') }}</label>
                <textarea id="description_ar" name="description_ar" rows="2" class="form-input">{{ old('description_ar', $category->description_ar) }}</textarea>
            </div>

            @if ($category->image)
                <div style="margin-bottom: 1rem;">
                    <div style="font-size: 0.8125rem; color: var(--ink-3); margin-bottom: 0.5rem;">{{ __('admin.categories.current_image') }}</div>
                    <img src="{{ $category->image }}" alt="" style="max-height: 120px; border-radius: 0.5rem;">
                </div>
            @endif

            <div class="form-group">
                <label class="form-label" for="image_file">{{ __('admin.categories.replace_cover') }}</label>
                <input type="file" id="image_file" name="image_file" class="form-input" accept="image/*">
            </div>

            <div class="form-group">
                <label class="form-label" for="image_url">{{ __('admin.categories.or_image_url') }}</label>
                <input type="url" id="image_url" name="image_url" value="{{ old('image_url', $category->image) }}"
                    class="form-input">
            </div>

            <div style="margin-top: 1rem;">
                <label class="filter-checkbox-label" style="cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1"
                        {{ old('is_active', $category->is_active) ? 'checked' : '' }} class="filter-input">
                    <span class="custom-checkbox"></span>
                    <span class="filter-opt-name">{{ __('admin.categories.active_checkbox') }}</span>
                </label>
            </div>

            <div class="admin-form-actions">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary btn-lg">{{ __('admin.categories.cancel') }}</a>
                <button type="submit" class="btn btn-primary btn-lg">{{ __('admin.categories.update_category') }}</button>
            </div>

        </form>

    </div>
@endsection
