@extends('admin.layout')

@section('title', __('admin.notifications_page.title'))
@section('page_title', __('admin.notifications_page.page_title'))

@section('admin_content')
    <div class="admin-notifications-page" style="max-width: 860px;">

        <div
            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h3
                    style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 600; color: var(--ink); margin: 0;">
                    {{ __('admin.notifications_page.heading') }}</h3>
                <p style="color: var(--ink-3); font-size: 0.8125rem; margin: 0;">{{ __('admin.notifications_page.subheading') }}</p>
            </div>
            <form method="POST" action="{{ route('admin.notifications.read-all') }}">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm">{{ __('admin.notifications_page.mark_all_read') }}</button>
            </form>
        </div>

        <div class="admin-panel" style="padding: 0; overflow: hidden;">
            <div style="display: flex; flex-direction: column;">
                @forelse($notifications as $notif)
                    <div class="admin-notif-item"
                        style="display: flex; align-items: center; justify-content: space-between; padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border-subtle); background: {{ $notif->is_read ? 'transparent' : 'oklch(68% 0.14 75 / 0.04)' }}; gap: 1rem;">
                        <div style="display: flex; align-items: flex-start; gap: 1rem;">
                            <div
                                style="width: 36px; height: 36px; border-radius: 50%; background: var(--bg-alt); display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.125rem;">
                                @if ($notif->type === 'new_order')
                                    🛒
                                @elseif($notif->type === 'low_stock')
                                    ⚠
                                @elseif($notif->type === 'deal_expiring')
                                    ⏳
                                @else
                                    ✦
                                @endif
                            </div>
                            <div>
                                <div
                                    style="font-weight: {{ $notif->is_read ? '500' : '700' }}; font-size: 0.9375rem; color: var(--ink);">
                                    {{ $notif->title }}
                                </div>
                                <div style="font-size: 0.8125rem; color: var(--ink-3); margin-top: 0.25rem;">
                                    {{ $notif->message }}
                                </div>
                                <div style="font-size: 0.75rem; color: var(--ink-3); margin-top: 0.35rem;" class="tabular">
                                    {{ $notif->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>

                        <div class="admin-notif-actions" style="display: flex; align-items: center; gap: 0.5rem;">
                            @if ($notif->link)
                                <a href="{{ $notif->link }}" class="btn btn-secondary btn-sm"
                                    style="padding: 0.25rem 0.65rem; font-size: 0.75rem;">{{ __('admin.notifications_page.view') }}</a>
                            @endif
                            @if (!$notif->is_read)
                                <form method="POST" action="{{ route('admin.notifications.read', $notif->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-ghost btn-sm" title="{{ __('admin.notifications_page.mark_read') }}"
                                        style="font-size: 0.75rem;">{{ __('admin.notifications_page.mark_read') }}</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div style="text-align: center; padding: 3rem; color: var(--ink-3);">{{ __('admin.notifications_page.no_notifications') }}</div>
                @endforelse
            </div>

            @if ($notifications->hasPages())
                <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--border-subtle);">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>

    </div>
@endsection
