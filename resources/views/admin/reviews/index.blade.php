@extends('admin.layout')

@section('title', __('admin.reviews.title'))
@section('page_title', __('admin.reviews.page_title'))

@section('admin_content')
    <div class="admin-reviews-page">

        <!-- KPI Metrics Grid -->
        <div class="admin-kpi-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem; margin-bottom: 1.75rem;">
            
            <div class="admin-kpi-card" style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-md); padding: 1.25rem; box-shadow: var(--shadow-sm);">
                <div style="font-size: 0.8125rem; font-weight: 500; color: var(--ink-3); margin-bottom: 0.35rem;">
                    {{ __('admin.reviews.kpi_total_reviews') }}
                </div>
                <div class="tabular" style="font-size: 1.75rem; font-weight: 700; color: var(--ink); font-family: var(--font-display);">
                    {{ number_format($totalReviews) }}
                </div>
            </div>

            <div class="admin-kpi-card" style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-md); padding: 1.25rem; box-shadow: var(--shadow-sm);">
                <div style="font-size: 0.8125rem; font-weight: 500; color: var(--ink-3); margin-bottom: 0.35rem;">
                    {{ __('admin.reviews.kpi_avg_rating') }}
                </div>
                <div style="display: flex; align-items: baseline; gap: 0.5rem;">
                    <span class="tabular" style="font-size: 1.75rem; font-weight: 700; color: #f59e0b; font-family: var(--font-display);">
                        {{ number_format($avgRating, 1) }}
                    </span>
                    <span style="color: #f59e0b; font-size: 1.125rem;">★</span>
                </div>
            </div>

            <div class="admin-kpi-card" style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-md); padding: 1.25rem; box-shadow: var(--shadow-sm);">
                <div style="font-size: 0.8125rem; font-weight: 500; color: var(--ink-3); margin-bottom: 0.35rem;">
                    {{ __('admin.reviews.kpi_verified_purchases') }}
                </div>
                <div class="tabular" style="font-size: 1.75rem; font-weight: 700; color: #10b981; font-family: var(--font-display);">
                    {{ number_format($verifiedCount) }}
                </div>
            </div>

            <div class="admin-kpi-card" style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-md); padding: 1.25rem; box-shadow: var(--shadow-sm);">
                <div style="font-size: 0.8125rem; font-weight: 500; color: var(--ink-3); margin-bottom: 0.35rem;">
                    {{ __('admin.reviews.kpi_five_stars') }}
                </div>
                <div class="tabular" style="font-size: 1.75rem; font-weight: 700; color: var(--gold); font-family: var(--font-display);">
                    {{ number_format($fiveStarCount) }}
                </div>
            </div>

        </div>

        <!-- Header Actions Bar -->
        <div class="admin-header-actions"
            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h3
                    style="font-family: var(--font-display); font-size: 1.625rem; font-weight: 600; color: var(--ink); margin: 0; display: flex; align-items: center;">
                    <span>{{ __('admin.reviews.management_title') }}</span>
                    <span class="admin-count-pill" id="admin-count-pill">{{ $reviews->total() }}</span>
                </h3>
                <p style="color: var(--ink-3); font-size: 0.875rem; margin: 0.25rem 0 0 0;">{{ __('admin.reviews.management_desc') }}</p>
            </div>
        </div>

        <!-- Filter & Search Toolbar -->
        <form method="GET" action="{{ route('admin.reviews.index') }}" class="admin-filter-toolbar admin-datatable-form">
            <div class="admin-search-wrapper" style="flex: 1; min-width: 240px;">
                <svg class="admin-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" name="q" value="{{ request('q') }}"
                    placeholder="{{ __('admin.reviews.search_placeholder') }}" class="admin-form-input">
            </div>

            <div class="admin-select-wrapper" style="min-width: 150px;">
                <select name="rating" class="admin-form-select" onchange="this.form.requestSubmit ? this.form.requestSubmit() : this.form.submit()">
                    <option value="">{{ __('admin.reviews.all_ratings') }}</option>
                    <option value="5" {{ request('rating') === '5' ? 'selected' : '' }}>5 ★★★★★</option>
                    <option value="4" {{ request('rating') === '4' ? 'selected' : '' }}>4 ★★★★☆</option>
                    <option value="3" {{ request('rating') === '3' ? 'selected' : '' }}>3 ★★★☆☆</option>
                    <option value="2" {{ request('rating') === '2' ? 'selected' : '' }}>2 ★★☆☆☆</option>
                    <option value="1" {{ request('rating') === '1' ? 'selected' : '' }}>1 ★☆☆☆☆</option>
                </select>
                <svg class="admin-select-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </div>

            <div class="admin-select-wrapper" style="min-width: 170px;">
                <select name="verified" class="admin-form-select" onchange="this.form.requestSubmit ? this.form.requestSubmit() : this.form.submit()">
                    <option value="">{{ __('admin.reviews.all_purchases') }}</option>
                    <option value="1" {{ request('verified') === '1' ? 'selected' : '' }}>{{ __('admin.reviews.verified_only') }}</option>
                    <option value="0" {{ request('verified') === '0' ? 'selected' : '' }}>{{ __('admin.reviews.unverified_only') }}</option>
                </select>
                <svg class="admin-select-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </div>

            <div class="admin-select-wrapper" style="min-width: 190px;">
                <select name="product_id" class="admin-form-select" onchange="this.form.requestSubmit ? this.form.requestSubmit() : this.form.submit()">
                    <option value="">{{ __('admin.reviews.all_products') }}</option>
                    @foreach ($products as $prod)
                        <option value="{{ $prod->id }}" {{ request('product_id') == $prod->id ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? ($prod->name_ar ?: $prod->name_en) : $prod->name_en }}
                        </option>
                    @endforeach
                </select>
                <svg class="admin-select-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </div>

            <button type="submit" class="btn btn-secondary btn-sm" style="height: 42px; min-height: 42px; padding: 0 1.25rem;">{{ __('admin.reviews.filter_btn') }}</button>
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-ghost btn-sm admin-reset-btn" style="height: 42px; min-height: 42px; {{ request()->hasAny(['q', 'rating', 'verified', 'product_id']) ? '' : 'display: none;' }}">{{ __('admin.reviews.reset_btn') }}</a>
        </form>

        <!-- Reviews Data Table Container -->
        <div class="admin-panel" id="admin-table-container" style="padding: 0; overflow: hidden; margin-top: 1.5rem; transition: opacity 0.2s ease;">
            @include('admin.reviews._table')
        </div>

    </div>
@endsection
