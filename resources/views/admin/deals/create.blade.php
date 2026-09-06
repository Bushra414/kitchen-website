@extends('admin.layout')

@section('title', __('admin.deals.create_title'))
@section('page_title', __('admin.deals.create_page_title'))

@section('admin_content')
    <div class="admin-form-container" style="max-width: 860px;">

        <form method="POST" action="{{ route('admin.deals.store') }}" class="admin-panel">
            @csrf

            <h3 class="admin-panel-title" style="margin-bottom: 1.5rem;">{{ __('admin.deals.info_heading') }}</h3>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="title_en">{{ __('admin.deals.title_en_label') }}</label>
                    <input type="text" id="title_en" name="title_en" value="{{ old('title_en') }}" class="form-input"
                        required placeholder="{{ __('admin.deals.title_en_ph') }}">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="title_ar">{{ __('admin.deals.title_ar_label') }}</label>
                    <input type="text" id="title_ar" name="title_ar" value="{{ old('title_ar') }}" class="form-input"
                        required placeholder="{{ __('admin.deals.title_ar_ph') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="badge_en">{{ __('admin.deals.badge_en_label') }}</label>
                    <input type="text" id="badge_en" name="badge_en" value="{{ old('badge_en') }}" class="form-input"
                        placeholder="{{ __('admin.deals.badge_en_ph') }}">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="badge_ar">{{ __('admin.deals.badge_ar_label') }}</label>
                    <input type="text" id="badge_ar" name="badge_ar" value="{{ old('badge_ar') }}" class="form-input"
                        placeholder="{{ __('admin.deals.badge_ar_ph') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="discount_type">{{ __('admin.deals.discount_type') }}</label>
                    <select id="discount_type" name="discount_type" class="form-input">
                        <option value="percentage" {{ old('discount_type') === 'percentage' ? 'selected' : '' }}>
                            {{ __('admin.deals.type_percentage') }}</option>
                        <option value="fixed" {{ old('discount_type') === 'fixed' ? 'selected' : '' }}>
                            {{ __('admin.deals.type_fixed') }}
                        </option>
                    </select>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="discount_value">{{ __('admin.deals.discount_value') }}</label>
                    <input type="number" step="0.01" min="0" id="discount_value" name="discount_value"
                        value="{{ old('discount_value', 10) }}" class="form-input" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="starts_at">{{ __('admin.deals.starts_at') }}</label>
                    <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at') }}"
                        class="form-input">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="ends_at">{{ __('admin.deals.ends_at') }}</label>
                    <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at') }}"
                        class="form-input">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="description_en">{{ __('admin.deals.desc_en') }}</label>
                <textarea id="description_en" name="description_en" rows="2" class="form-input">{{ old('description_en') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="description_ar">{{ __('admin.deals.desc_ar') }}</label>
                <textarea id="description_ar" name="description_ar" rows="2" class="form-input">{{ old('description_ar') }}</textarea>
            </div>

            <!-- Products Assignment Selector -->
            <div class="form-group" style="margin-top: 1.5rem;">
                <label class="form-label">{{ __('admin.deals.assign_products') }}</label>
                <div
                    style="max-height: 200px; overflow-y: auto; border: 1px solid var(--border); border-radius: 0.75rem; padding: 0.75rem; display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 0.5rem; background: var(--bg-alt);">
                    @foreach ($products as $prod)
                        <label class="filter-checkbox-label"
                            style="font-size: 0.8125rem; margin: 0; padding: 0.35rem; border-radius: 0.35rem; background: var(--surface);">
                            <input type="checkbox" name="product_ids[]" value="{{ $prod->id }}"
                                class="filter-input">
                            <span class="custom-checkbox"></span>
                            <span
                                style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ app()->getLocale() === 'ar' && $prod->name_ar ? $prod->name_ar : $prod->name_en }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div style="margin-top: 1rem;">
                <label class="filter-checkbox-label" style="cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}
                        class="filter-input">
                    <span class="custom-checkbox"></span>
                    <span class="filter-opt-name">{{ __('admin.deals.active_campaign') }}</span>
                </label>
            </div>

            <div class="admin-form-actions">
                <a href="{{ route('admin.deals.index') }}" class="btn btn-secondary btn-lg">{{ __('admin.deals.cancel') }}</a>
                <button type="submit" class="btn btn-primary btn-lg">{{ __('admin.deals.save_deal') }}</button>
            </div>

        </form>

    </div>
@endsection
