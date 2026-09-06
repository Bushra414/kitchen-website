@extends('admin.layout')

@section('title', __('admin.categories.create_title'))
@section('page_title', __('admin.categories.create_page_title'))

@section('admin_content')
    <div class="admin-form-container" style="max-width: 720px;">

        <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="admin-panel">
            @csrf

            <h3 class="admin-panel-title" style="margin-bottom: 1.5rem;">{{ __('admin.categories.info_heading') }}</h3>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="name_en">{{ __('admin.categories.name_en_label') }}</label>
                    <input type="text" id="name_en" name="name_en" value="{{ old('name_en') }}" class="form-input"
                        required placeholder="{{ __('admin.categories.name_en_ph') }}">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="name_ar">{{ __('admin.categories.name_ar_label') }}</label>
                    <input type="text" id="name_ar" name="name_ar" value="{{ old('name_ar') }}" class="form-input"
                        required placeholder="{{ __('admin.categories.name_ar_ph') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="slug">{{ __('admin.categories.slug_label') }}</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug') }}" class="form-input"
                        placeholder="{{ __('admin.categories.slug_ph') }}">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="sort_order">{{ __('admin.categories.sort_order_label') }}</label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}"
                        class="form-input">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="badge_en">{{ __('admin.categories.badge_label') }}</label>
                <input type="text" id="badge_en" name="badge_en" value="{{ old('badge_en') }}" class="form-input"
                    placeholder="{{ __('admin.categories.badge_ph') }}">
            </div>

            <div class="form-group">
                <label class="form-label" for="description_en">{{ __('admin.categories.desc_en_label') }}</label>
                <textarea id="description_en" name="description_en" rows="2" class="form-input"
                    placeholder="{{ __('admin.categories.desc_en_ph') }}">{{ old('description_en') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="description_ar">{{ __('admin.categories.desc_ar_label') }}</label>
                <textarea id="description_ar" name="description_ar" rows="2" class="form-input"
                    placeholder="{{ __('admin.categories.desc_ar_ph') }}">{{ old('description_ar') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="image_file">{{ __('admin.categories.upload_cover') }}</label>
                <input type="file" id="image_file" name="image_file" class="form-input" accept="image/*">
            </div>

            <div class="form-group">
                <label class="form-label" for="image_url">{{ __('admin.categories.or_image_url') }}</label>
                <input type="url" id="image_url" name="image_url" value="{{ old('image_url') }}" class="form-input"
                    placeholder="{{ __('admin.categories.image_url_ph') }}">
            </div>

            <div style="margin-top: 1rem;">
                <label class="filter-checkbox-label" style="cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}
                        class="filter-input">
                    <span class="custom-checkbox"></span>
                    <span class="filter-opt-name">{{ __('admin.categories.active_checkbox') }}</span>
                </label>
            </div>

            <div class="admin-form-actions">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary btn-lg">{{ __('admin.categories.cancel') }}</a>
                <button type="submit" class="btn btn-primary btn-lg">{{ __('admin.categories.save_category') }}</button>
            </div>

        </form>

    </div>
@endsection
