@extends('admin.layout')

@section('title', 'Create Category — Maison & Co.')
@section('page_title', 'Create Category Division')

@section('admin_content')
<div class="admin-form-container" style="max-width: 720px;">

    <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="admin-panel">
        @csrf

        <h3 class="admin-panel-title" style="margin-bottom: 1.5rem;">Category Information</h3>

        <div class="form-row">
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="name_en">Category Name (English) *</label>
                <input type="text" id="name_en" name="name_en" value="{{ old('name_en') }}" class="form-input" required placeholder="e.g. Cookware & Pots">
            </div>
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="name_ar">اسم القسم (العربية) *</label>
                <input type="text" id="name_ar" name="name_ar" value="{{ old('name_ar') }}" class="form-input" required placeholder="مثال: أواني الطهي والحلل">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="slug">URL Slug (Optional)</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug') }}" class="form-input" placeholder="e.g. cookware">
            </div>
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="sort_order">Display Sort Order</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}" class="form-input">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="badge_en">Promotional Badge (Optional)</label>
            <input type="text" id="badge_en" name="badge_en" value="{{ old('badge_en') }}" class="form-input" placeholder="e.g. Heirloom, Artisanal, Bestseller">
        </div>

        <div class="form-group">
            <label class="form-label" for="description_en">Description (English)</label>
            <textarea id="description_en" name="description_en" rows="2" class="form-input" placeholder="Short division summary...">{{ old('description_en') }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label" for="description_ar">الوصف (العربية)</label>
            <textarea id="description_ar" name="description_ar" rows="2" class="form-input" placeholder="نبذة مختصرة عن القسم...">{{ old('description_ar') }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label" for="image_file">Upload Category Cover Photo</label>
            <input type="file" id="image_file" name="image_file" class="form-input" accept="image/*">
        </div>

        <div class="form-group">
            <label class="form-label" for="image_url">Or Image URL</label>
            <input type="url" id="image_url" name="image_url" value="{{ old('image_url') }}" class="form-input" placeholder="https://images.unsplash.com/...">
        </div>

        <div style="margin-top: 1rem;">
            <label class="filter-checkbox-label" style="cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }} class="filter-input">
                <span class="custom-checkbox"></span>
                <span class="filter-opt-name">Active / Display in Storefront</span>
            </label>
        </div>

        <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 2rem;">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary btn-lg">Cancel</a>
            <button type="submit" class="btn btn-primary btn-lg">Save Category</button>
        </div>

    </form>

</div>
@endsection
