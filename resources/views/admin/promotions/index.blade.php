@extends('admin.layout')

@section('title', __('admin.promotions.title'))
@section('page_title', __('admin.promotions.page_title'))

@section('admin_content')
    <div class="admin-promotions-page">

        <div class="admin-header-actions"
            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h3
                    style="font-family: var(--font-display); font-size: 1.625rem; font-weight: 600; color: var(--ink); margin: 0; display: flex; align-items: center;">
                    <span>{{ __('admin.promotions.heading') }}</span>
                    <span class="admin-count-pill" id="admin-count-pill">{{ $promotions->total() }}</span>
                </h3>
                <p style="color: var(--ink-3); font-size: 0.875rem; margin: 0.25rem 0 0 0;">{{ __('admin.promotions.subheading') }}</p>
            </div>
            <a href="{{ route('admin.promotions.create') }}" class="btn btn-primary btn-sm" style="height: 42px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                <span>{{ __('admin.promotions.create_new') }}</span>
            </a>
        </div>

        <div class="admin-panel" id="admin-table-container" style="padding: 0; overflow: hidden; transition: opacity 0.2s ease;">
            @include('admin.promotions._table')
        </div>

    </div>
@endsection
