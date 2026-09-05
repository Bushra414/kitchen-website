@extends('admin.layout')

@section('title', "Edit {$deal->title_en} — Maison & Co.")
@section('page_title', 'Edit Deal Campaign')

@section('admin_content')
<div class="admin-form-container" style="max-width: 860px;">

    <form method="POST" action="{{ route('admin.deals.update', $deal->id) }}" class="admin-panel">
        @csrf
        @method('PUT')

        <h3 class="admin-panel-title" style="margin-bottom: 1.5rem;">Edit Deal</h3>

        <div class="form-row">
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="title_en">Deal Title (English) *</label>
                <input type="text" id="title_en" name="title_en" value="{{ old('title_en', $deal->title_en) }}" class="form-input" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="title_ar">عنوان العرض (العربية) *</label>
                <input type="text" id="title_ar" name="title_ar" value="{{ old('title_ar', $deal->title_ar) }}" class="form-input" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="badge_en">Campaign Badge (English)</label>
                <input type="text" id="badge_en" name="badge_en" value="{{ old('badge_en', $deal->badge_en) }}" class="form-input">
            </div>
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="badge_ar">شارة العرض (العربية)</label>
                <input type="text" id="badge_ar" name="badge_ar" value="{{ old('badge_ar', $deal->badge_ar) }}" class="form-input">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="discount_type">Discount Type</label>
                <select id="discount_type" name="discount_type" class="form-input">
                    <option value="percentage" {{ old('discount_type', $deal->discount_type) === 'percentage' ? 'selected' : '' }}>Percentage Discount (%)</option>
                    <option value="fixed" {{ old('discount_type', $deal->discount_type) === 'fixed' ? 'selected' : '' }}>Fixed Amount (EGP)</option>
                </select>
            </div>
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="discount_value">Discount Value *</label>
                <input type="number" step="0.01" min="0" id="discount_value" name="discount_value" value="{{ old('discount_value', $deal->discount_value) }}" class="form-input" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="starts_at">Start Date &amp; Time</label>
                <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at', $deal->starts_at ? $deal->starts_at->format('Y-m-d\TH:i') : '') }}" class="form-input">
            </div>
            <div class="form-group" style="flex: 1;">
                <label class="form-label" for="ends_at">End Date &amp; Time</label>
                <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at', $deal->ends_at ? $deal->ends_at->format('Y-m-d\TH:i') : '') }}" class="form-input">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="description_en">Description (English)</label>
            <textarea id="description_en" name="description_en" rows="2" class="form-input">{{ old('description_en', $deal->description_en) }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label" for="description_ar">الوصف (العربية)</label>
            <textarea id="description_ar" name="description_ar" rows="2" class="form-input">{{ old('description_ar', $deal->description_ar) }}</textarea>
        </div>

        @php $assignedProductIds = $deal->products->pluck('id')->toArray(); @endphp
        <div class="form-group" style="margin-top: 1.5rem;">
            <label class="form-label">Assign Products to this Deal</label>
            <div style="max-height: 200px; overflow-y: auto; border: 1px solid var(--border); border-radius: 0.75rem; padding: 0.75rem; display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 0.5rem; background: var(--bg-alt);">
                @foreach($products as $prod)
                    <label class="filter-checkbox-label" style="font-size: 0.8125rem; margin: 0; padding: 0.35rem; border-radius: 0.35rem; background: var(--surface);">
                        <input type="checkbox" name="product_ids[]" value="{{ $prod->id }}" {{ in_array($prod->id, $assignedProductIds) ? 'checked' : '' }} class="filter-input">
                        <span class="custom-checkbox"></span>
                        <span style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $prod->name_en }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div style="margin-top: 1rem;">
            <label class="filter-checkbox-label" style="cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $deal->is_active) ? 'checked' : '' }} class="filter-input">
                <span class="custom-checkbox"></span>
                <span class="filter-opt-name">Active Campaign</span>
            </label>
        </div>

        <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 2rem;">
            <a href="{{ route('admin.deals.index') }}" class="btn btn-secondary btn-lg">Cancel</a>
            <button type="submit" class="btn btn-primary btn-lg">Update Deal</button>
        </div>

    </form>

</div>
@endsection
