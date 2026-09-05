@extends('admin.layout')

@section('title', "Edit {$promotion->title_en} — Maison & Co.")
@section('page_title', 'Edit Promotion')

@section('admin_content')
<div class="admin-form-container" style="max-width: 760px;">

    <form method="POST" action="{{ route('admin.promotions.update', $promotion->id) }}" enctype="multipart/form-data" class="admin-panel">
        @csrf
        @method('PUT')

        <h3 class="admin-panel-title" style="margin-bottom: 1.5rem;">Edit Promotion</h3>

        <div class="form-row">
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="title_en">Promotion Title (English) *</label>
                <input type="text" id="title_en" name="title_en" value="{{ old('title_en', $promotion->title_en) }}" class="form-input" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="title_ar">عنوان العرض (العربية) *</label>
                <input type="text" id="title_ar" name="title_ar" value="{{ old('title_ar', $promotion->title_ar) }}" class="form-input" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="code">Coupon Promo Code</label>
                <input type="text" id="code" name="code" value="{{ old('code', $promotion->code) }}" class="form-input">
            </div>
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="discount_percent">Discount Percentage (%)</label>
                <input type="number" min="0" max="100" id="discount_percent" name="discount_percent" value="{{ old('discount_percent', $promotion->discount_percent) }}" class="form-input">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="subtitle_en">Subtitle (English)</label>
                <input type="text" id="subtitle_en" name="subtitle_en" value="{{ old('subtitle_en', $promotion->subtitle_en) }}" class="form-input">
            </div>
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="subtitle_ar">الوصف الفرعي (العربية)</label>
                <input type="text" id="subtitle_ar" name="subtitle_ar" value="{{ old('subtitle_ar', $promotion->subtitle_ar) }}" class="form-input">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="starts_at">Start Date &amp; Time</label>
                <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at', $promotion->starts_at ? $promotion->starts_at->format('Y-m-d\TH:i') : '') }}" class="form-input">
            </div>
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="ends_at">End Date &amp; Time</label>
                <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at', $promotion->ends_at ? $promotion->ends_at->format('Y-m-d\TH:i') : '') }}" class="form-input">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="target_url">Target Redirect URL</label>
            <input type="text" id="target_url" name="target_url" value="{{ old('target_url', $promotion->target_url) }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label" for="image_file">Replace Banner Image</label>
            <input type="file" id="image_file" name="image_file" class="form-input" accept="image/*">
        </div>

        <div style="margin-top: 1rem;">
            <label class="filter-checkbox-label" style="cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $promotion->is_active) ? 'checked' : '' }} class="filter-input">
                <span class="custom-checkbox"></span>
                <span class="filter-opt-name">Active Promotion</span>
            </label>
        </div>

        <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 2rem;">
            <a href="{{ route('admin.promotions.index') }}" class="btn btn-secondary btn-lg">Cancel</a>
            <button type="submit" class="btn btn-primary btn-lg">Update Promotion</button>
        </div>

    </form>

</div>
@endsection
