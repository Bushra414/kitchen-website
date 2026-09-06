@extends('admin.layout')

@section('title', __('admin.orders.title'))
@section('page_title', __('admin.orders.page_title'))

@section('admin_content')
    <div class="admin-orders-page">

        <div class="admin-header-actions"
            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h3
                    style="font-family: var(--font-display); font-size: 1.625rem; font-weight: 600; color: var(--ink); margin: 0; display: flex; align-items: center;">
                    <span>{{ __('admin.orders.heading') }}</span>
                    <span class="admin-count-pill" id="admin-count-pill">{{ $orders->total() }}</span>
                </h3>
                <p style="color: var(--ink-3); font-size: 0.875rem; margin: 0.25rem 0 0 0;">{{ __('admin.orders.subheading') }}</p>
            </div>
        </div>

        <!-- Status Filter Pills Tabs -->
        <div class="admin-status-tabs" style="display: flex; gap: 0.5rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
            <a href="{{ route('admin.orders.index') }}"
                class="btn {{ !request('status') ? 'btn-primary' : 'btn-secondary' }} btn-sm admin-status-tab"
                style="height: 38px;"
                data-ajax-nav="true"
                data-status="">
                {{ __('admin.orders.tab_all', ['count' => $statusCounts['all']]) }}
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
                class="btn {{ request('status') === 'pending' ? 'btn-primary' : 'btn-secondary' }} btn-sm admin-status-tab"
                style="height: 38px;"
                data-ajax-nav="true"
                data-status="pending">
                {{ __('admin.orders.tab_pending', ['count' => $statusCounts['pending']]) }}
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'confirmed']) }}"
                class="btn {{ request('status') === 'confirmed' ? 'btn-primary' : 'btn-secondary' }} btn-sm admin-status-tab"
                style="height: 38px;"
                data-ajax-nav="true"
                data-status="confirmed">
                {{ __('admin.orders.tab_confirmed', ['count' => $statusCounts['confirmed']]) }}
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}"
                class="btn {{ request('status') === 'processing' ? 'btn-primary' : 'btn-secondary' }} btn-sm admin-status-tab"
                style="height: 38px;"
                data-ajax-nav="true"
                data-status="processing">
                {{ __('admin.orders.tab_processing', ['count' => $statusCounts['processing']]) }}
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'shipped']) }}"
                class="btn {{ request('status') === 'shipped' ? 'btn-primary' : 'btn-secondary' }} btn-sm admin-status-tab"
                style="height: 38px;"
                data-ajax-nav="true"
                data-status="shipped">
                {{ __('admin.orders.tab_shipped', ['count' => $statusCounts['shipped']]) }}
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'delivered']) }}"
                class="btn {{ request('status') === 'delivered' ? 'btn-primary' : 'btn-secondary' }} btn-sm admin-status-tab"
                style="height: 38px;"
                data-ajax-nav="true"
                data-status="delivered">
                {{ __('admin.orders.tab_delivered', ['count' => $statusCounts['delivered']]) }}
            </a>
        </div>

        <!-- Search Toolbar -->
        <form method="GET" action="{{ route('admin.orders.index') }}" class="admin-filter-toolbar admin-datatable-form">
            <div class="admin-search-wrapper" style="flex: 1; min-width: 260px;">
                <svg class="admin-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" name="q" value="{{ request('q') }}"
                    placeholder="{{ __('admin.orders.search_placeholder') }}" class="admin-form-input">
            </div>

            <input type="hidden" name="status" id="admin-order-status-input" value="{{ request('status') }}">

            <button type="submit" class="btn btn-secondary btn-sm" style="height: 42px; min-height: 42px; padding: 0 1.25rem;">{{ __('admin.orders.search_btn') }}</button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost btn-sm admin-reset-btn" style="height: 42px; min-height: 42px; {{ request()->hasAny(['q', 'status']) ? '' : 'display: none;' }}">{{ __('admin.orders.clear_btn') }}</a>
        </form>

        <!-- Orders Table -->
        <div class="admin-panel" id="admin-table-container" style="padding: 0; overflow: hidden; margin-top: 1.5rem; transition: opacity 0.2s ease;">
            @include('admin.orders._table')
        </div>

    </div>
@endsection
