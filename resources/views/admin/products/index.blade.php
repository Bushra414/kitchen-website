@extends('admin.layout')

@section('title', __('admin.products.title'))
@section('page_title', __('admin.products.page_title'))

@section('admin_content')
    <div class="admin-products-page">

        <!-- Header Actions Bar -->
        <div class="admin-header-actions"
            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h3
                    style="font-family: var(--font-display); font-size: 1.625rem; font-weight: 600; color: var(--ink); margin: 0; display: flex; align-items: center;">
                    <span>{{ request('status') === 'trashed' ? __('admin.products.trash_title') : __('admin.products.catalog_title') }}</span>
                    <span class="admin-count-pill" id="admin-count-pill">{{ $products->total() }}</span>
                </h3>
                <p style="color: var(--ink-3); font-size: 0.875rem; margin: 0.25rem 0 0 0;">
                    {{ request('status') === 'trashed' ? __('admin.products.trash_desc') : __('admin.products.catalog_desc') }}
                </p>
            </div>
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <div style="display: flex; background: var(--bg-alt); padding: 4px; border-radius: 0.5rem; gap: 4px;">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-sm {{ request('status') !== 'trashed' ? 'btn-primary' : 'btn-ghost' }}" style="height: 34px; padding: 0 0.85rem; font-size: 0.8125rem;">
                        {{ __('admin.products.tab_active') }}
                    </a>
                    <a href="{{ route('admin.products.index', ['status' => 'trashed']) }}" class="btn btn-sm {{ request('status') === 'trashed' ? 'btn-primary' : 'btn-ghost' }}" style="height: 34px; padding: 0 0.85rem; font-size: 0.8125rem;">
                        {{ __('admin.products.tab_trash') }}
                        @if(isset($trashedCount) && $trashedCount > 0)
                            <span class="badge badge-danger" style="margin-inline-start: 0.35rem; padding: 2px 6px; font-size: 0.6875rem;">{{ $trashedCount }}</span>
                        @endif
                    </a>
                </div>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm" style="height: 42px;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    <span>{{ __('admin.products.create_new') }}</span>
                </a>
            </div>
        </div>

        <!-- Filter & Search Toolbar -->
        <form method="GET" action="{{ route('admin.products.index') }}" class="admin-filter-toolbar admin-datatable-form">
            @if(request('status') === 'trashed')
                <input type="hidden" name="status" value="trashed">
            @endif
            <div class="admin-search-wrapper" style="flex: 1; min-width: 260px;">
                <svg class="admin-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" name="q" value="{{ request('q') }}"
                    placeholder="{{ __('admin.products.search_placeholder') }}" class="admin-form-input">
            </div>

            <div class="admin-select-wrapper" style="min-width: 190px;">
                <select name="category" class="admin-form-select" onchange="this.form.requestSubmit ? this.form.requestSubmit() : this.form.submit()">
                    <option value="">{{ __('admin.products.all_categories') }}</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? ($cat->name_ar ?: $cat->name_en) : $cat->name_en }}</option>
                    @endforeach
                </select>
                <svg class="admin-select-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </div>

            <div class="admin-select-wrapper" style="min-width: 170px;">
                <select name="stock_status" class="admin-form-select" onchange="this.form.requestSubmit ? this.form.requestSubmit() : this.form.submit()">
                    <option value="">{{ __('admin.products.all_stock_levels') }}</option>
                    <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>{{ __('admin.products.low_stock_option') }}</option>
                    <option value="out" {{ request('stock_status') === 'out' ? 'selected' : '' }}>{{ __('admin.products.out_of_stock_option') }}</option>
                </select>
                <svg class="admin-select-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </div>

            <button type="submit" class="btn btn-secondary btn-sm" style="height: 42px; min-height: 42px; padding: 0 1.25rem;">{{ __('admin.products.filter_btn') }}</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-ghost btn-sm admin-reset-btn" style="height: 42px; min-height: 42px; {{ request()->hasAny(['q', 'category', 'stock_status']) ? '' : 'display: none;' }}">{{ __('admin.products.reset_btn') }}</a>
        </form>

        <!-- Products Data Table -->
        <div class="admin-panel" id="admin-table-container" style="padding: 0; overflow: hidden; margin-top: 1.5rem; transition: opacity 0.2s ease;">
            @include('admin.products._table')
        </div>

    </div>
@endsection
