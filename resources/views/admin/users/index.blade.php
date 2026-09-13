@extends('admin.layout')

@section('title', __('admin.users.title'))
@section('page_title', __('admin.users.page_title'))

@section('admin_content')
    <div class="admin-products-page">

        <!-- Header Actions Bar -->
        <div class="admin-header-actions"
            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h3
                    style="font-family: var(--font-display); font-size: 1.625rem; font-weight: 600; color: var(--ink); margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                    <span>{{ __('admin.users.list_title') }}</span>
                    <span class="admin-count-pill" id="admin-count-pill">{{ $users->total() }}</span>
                </h3>
                <p style="color: var(--ink-3); font-size: 0.875rem; margin: 0.25rem 0 0 0;">{{ __('admin.users.list_desc') }}</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm" style="height: 42px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                <span>{{ __('admin.users.create_new') }}</span>
            </a>
        </div>

        <!-- Filter & Search Toolbar -->
        <form method="GET" action="{{ route('admin.users.index') }}" class="admin-filter-toolbar admin-datatable-form">
            <div class="admin-search-wrapper" style="flex: 1; min-width: 260px;">
                <svg class="admin-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" name="q" value="{{ request('q') }}"
                    placeholder="{{ __('admin.users.search_placeholder') }}" class="admin-form-input">
            </div>

            <div class="admin-select-wrapper" style="min-width: 190px;">
                <select name="role" class="admin-form-select" onchange="this.form.requestSubmit ? this.form.requestSubmit() : this.form.submit()">
                    <option value="">{{ __('admin.users.all_roles') }}</option>
                    <option value="super_admin" {{ request('role') === 'super_admin' ? 'selected' : '' }}>{{ __('admin.users.role_super_admin') }}</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>{{ __('admin.users.role_admin') }}</option>
                </select>
                <svg class="admin-select-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </div>

            <button type="submit" class="btn btn-secondary btn-sm" style="height: 42px;">{{ __('admin.products.filter_btn') }}</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm admin-reset-btn"
                style="height: 42px; {{ request()->hasAny(['q', 'role']) ? '' : 'display: none;' }}">{{ __('admin.products.reset_btn') }}</a>
        </form>

        <!-- Admin Table Panel -->
        <div class="admin-panel" id="admin-table-container" style="padding: 0; overflow: hidden;">
            <div class="admin-table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>{{ __('admin.users.th_name') }}</th>
                            <th>{{ __('admin.users.th_username') }}</th>
                            <th>{{ __('admin.users.th_email') }}</th>
                            <th>{{ __('admin.users.th_role') }}</th>
                            <th>{{ __('admin.users.th_phone') }}</th>
                            <th>{{ __('admin.users.th_created_at') }}</th>
                            <th style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};">{{ __('admin.products.th_actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <div class="admin-avatar" style="width: 36px; height: 36px; font-size: 0.8125rem;">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 600; color: var(--ink);">
                                                {{ $user->name }}
                                                @if ($user->id === auth()->id())
                                                    <span class="badge badge-neutral" style="font-size: 0.6875rem; margin-inline-start: 0.35rem;">{{ __('admin.users.you') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-family: var(--font-mono); font-size: 0.8125rem; color: var(--gold); font-weight: 600;">
                                        {{ $user->username ? '@' . $user->username : '—' }}
                                    </span>
                                </td>
                                <td>
                                    <span style="font-family: var(--font-mono); font-size: 0.8125rem; color: var(--ink-2);">
                                        {{ $user->email }}
                                    </span>
                                </td>
                                <td>
                                    @if ($user->hasRole('super_admin'))
                                        <span class="badge" style="background: oklch(68% 0.14 75 / 0.2); color: var(--gold); border: 1px solid var(--gold);">
                                            ✦ {{ __('admin.users.role_super_admin') }}
                                        </span>
                                    @else
                                        <span class="badge badge-primary">
                                            {{ __('admin.users.role_admin') }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="tabular" style="font-size: 0.8125rem; color: var(--ink-3);">
                                        {{ $user->phone ?? '—' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="tabular" style="font-size: 0.8125rem; color: var(--ink-3);">
                                        {{ $user->created_at ? $user->created_at->format('M d, Y') : '—' }}
                                    </span>
                                </td>
                                <td style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};">
                                    <div style="display: inline-flex; gap: 0.35rem;">
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-icon"
                                            title="{{ __('admin.users.edit_user') }}" style="width: 32px; height: 32px;">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2">
                                                <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                            </svg>
                                        </a>
                                        @if ($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}"
                                                onsubmit="return confirm('{{ __('admin.users.delete_confirm', ['name' => addslashes($user->name)]) }}');"
                                                style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-icon" title="{{ __('admin.users.delete_user') }}"
                                                    style="width: 32px; height: 32px; color: var(--terracotta);">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2">
                                                        <path d="M3 6h18" />
                                                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 3rem; color: var(--ink-3);">
                                    {{ __('admin.users.no_users_found') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--border-subtle);">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

    </div>
@endsection
