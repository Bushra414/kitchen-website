@extends('admin.layout')

@section('title', 'Create Promotion — Maison & Co.')
@section('page_title', 'Create Promo Code / Banner')

@section('admin_content')
<div class="admin-form-container" style="max-width: 760px;">

    <form method="POST" action="{{ route('admin.promotions.store') }}" enctype="multipart/form-data" class="admin-panel">
        @csrf

        <h3 class="admin-panel-title" style="margin-bottom: 1.5rem;">Promotion Details</h3>

        <div class="form-row">
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="title_en">Promotion Title (English) *</label>
                <input type="text" id="title_en" name="title_en" value="{{ old('title_en') }}" class="form-input" required placeholder="e.g. Welcome to Maison & Co.">
            </div>
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="title_ar">عنوان العرض (العربية) *</label>
                <input type="text" id="title_ar" name="title_ar" value="{{ old('title_ar') }}" class="form-input" required placeholder="مثال: مرحباً بك في ميزون آند كو">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="code">Coupon Promo Code (e.g. MAISON10)</label>
                <input type="text" id="code" name="code" value="{{ old('code') }}" class="form-input" placeholder="MAISON10">
            </div>
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="discount_percent">Discount Percentage (%)</label>
                <input type="number" min="0" max="100" id="discount_percent" name="discount_percent" value="{{ old('discount_percent', 10) }}" class="form-input">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="subtitle_en">Subtitle / Description (English)</label>
                <input type="text" id="subtitle_en" name="subtitle_en" value="{{ old('subtitle_en') }}" class="form-input" placeholder="e.g. Enjoy 10% off your first order">
            </div>
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="subtitle_ar">الوصف الفرعي (العربية)</label>
                <input type="text" id="subtitle_ar" name="subtitle_ar" value="{{ old('subtitle_ar') }}" class="form-input" placeholder="مثال: استمتع بخصم ١٠٪ على أول طلب">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="starts_at">Start Date &amp; Time</label>
                <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at') }}" class="form-input">
            </div>
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="ends_at">End Date &amp; Time</label>
                <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at') }}" class="form-input">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="target_url">Target Redirect URL</label>
            <input type="text" id="target_url" name="target_url" value="{{ old('target_url', '/products') }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label" for="image_file">Upload Banner Image (Optional)</label>
            <input type="file" id="image_file" name="image_file" class="form-input" accept="image/*">
        </div>

        <div style="margin-top: 1rem;">
            <label class="filter-checkbox-label" style="cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }} class="filter-input">
                <span class="custom-checkbox"></span>
                <span class="filter-opt-name">Active Promotion</span>
            </label>
        </div>

        <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 2rem;">
            <a href="{{ route('admin.promotions.index') }}" class="btn btn-secondary btn-lg">Cancel</a>
            <button type="submit" class="btn btn-primary btn-lg">Save Promotion</button>
        </div>

    </form>

</div>
@endsection
