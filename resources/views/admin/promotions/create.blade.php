@extends('admin.layout')

@section('title', __('admin.promotions.create_title'))
@section('page_title', __('admin.promotions.create_page_title'))

@section('admin_content')
    <div class="admin-form-container" style="max-width: 760px;">

        <form method="POST" action="{{ route('admin.promotions.store') }}" enctype="multipart/form-data" class="admin-panel">
            @csrf

            <h3 class="admin-panel-title" style="margin-bottom: 1.5rem;">{{ __('admin.promotions.info_heading') }}</h3>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="title_en">{{ __('admin.promotions.title_en_label') }}</label>
                    <input type="text" id="title_en" name="title_en" value="{{ old('title_en') }}" class="form-input"
                        required placeholder="{{ __('admin.promotions.title_en_ph') }}">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="title_ar">{{ __('admin.promotions.title_ar_label') }}</label>
                    <input type="text" id="title_ar" name="title_ar" value="{{ old('title_ar') }}" class="form-input"
                        required placeholder="{{ __('admin.promotions.title_ar_ph') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="code">{{ __('admin.promotions.code_label') }}</label>
                    <input type="text" id="code" name="code" value="{{ old('code') }}" class="form-input"
                        placeholder="{{ __('admin.promotions.code_ph') }}">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="discount_percent">{{ __('admin.promotions.discount_pct_label') }}</label>
                    <input type="number" min="0" max="100" id="discount_percent" name="discount_percent"
                        value="{{ old('discount_percent', 10) }}" class="form-input">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="subtitle_en">{{ __('admin.promotions.subtitle_en_label') }}</label>
                    <input type="text" id="subtitle_en" name="subtitle_en" value="{{ old('subtitle_en') }}"
                        class="form-input" placeholder="{{ __('admin.promotions.subtitle_en_ph') }}">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="subtitle_ar">{{ __('admin.promotions.subtitle_ar_label') }}</label>
                    <input type="text" id="subtitle_ar" name="subtitle_ar" value="{{ old('subtitle_ar') }}"
                        class="form-input" placeholder="{{ __('admin.promotions.subtitle_ar_ph') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="starts_at">{{ __('admin.promotions.starts_at') }}</label>
                    <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at') }}"
                        class="form-input">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="ends_at">{{ __('admin.promotions.ends_at') }}</label>
                    <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at') }}"
                        class="form-input">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="target_url">{{ __('admin.promotions.target_url') }}</label>
                <input type="text" id="target_url" name="target_url" value="{{ old('target_url', '/products') }}"
                    class="form-input">
            </div>

            <div class="form-group">
                <label class="form-label" for="image_file">{{ __('admin.promotions.upload_banner') }}</label>
                <input type="file" id="image_file" name="image_file" class="form-input" accept="image/*">
            </div>

            <div style="margin-top: 1rem;">
                <label class="filter-checkbox-label" style="cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}
                        class="filter-input">
                    <span class="custom-checkbox"></span>
                    <span class="filter-opt-name">{{ __('admin.promotions.active_promo') }}</span>
                </label>
            </div>

            <div class="admin-form-actions">
                <a href="{{ route('admin.promotions.index') }}" class="btn btn-secondary btn-lg">{{ __('admin.promotions.cancel') }}</a>
                <button type="submit" class="btn btn-primary btn-lg">{{ __('admin.promotions.save_promo') }}</button>
            </div>

        </form>

    </div>
@endsection
