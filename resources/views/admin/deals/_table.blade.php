<div class="admin-table-responsive">
    <table class="admin-table">
        <thead>
            <tr>
                <th>{{ __('admin.deals.th_title') }}</th>
                <th>{{ __('admin.deals.th_badge') }}</th>
                <th>{{ __('admin.deals.th_discount') }}</th>
                <th>{{ __('admin.deals.th_associated_products') }}</th>
                <th>{{ __('admin.deals.th_schedule') }}</th>
                <th>{{ __('admin.deals.th_status') }}</th>
                <th style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};">{{ __('admin.deals.th_actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($deals as $deal)
                <tr>
                    <td>
                        <div style="font-weight: 600; color: var(--ink);">{{ $deal->title_en }}</div>
                        <div style="font-size: 0.75rem; color: var(--ink-3); font-family: 'Cairo', sans-serif;">
                            {{ $deal->title_ar }}</div>
                    </td>
                    <td>
                        @if ($deal->badge_en)
                            <span class="badge badge-curated">{{ app()->getLocale() === 'ar' && $deal->badge_ar ? $deal->badge_ar : $deal->badge_en }}</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-sale tabular">
                            {{ $deal->discount_type === 'percentage' ? $deal->discount_value . '% ' . __('admin.deals.off') : (app()->getLocale() === 'ar' ? $deal->discount_value . ' ج.م ' . __('admin.deals.off') : 'EGP ' . $deal->discount_value . ' OFF') }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-neutral tabular">{{ __('admin.deals.items_count', ['count' => $deal->products->count()]) }}</span>
                    </td>
                    <td style="font-size: 0.75rem; color: var(--ink-3);" class="tabular">
                        @if ($deal->starts_at && $deal->ends_at)
                            {{ $deal->starts_at->format('M d') }} – {{ $deal->ends_at->format('M d, Y') }}
                        @else
                            {{ __('admin.deals.ongoing') }}
                        @endif
                    </td>
                    <td>
                        @if (!$deal->is_active)
                            <span class="badge badge-neutral">
                                {{ __('admin.deals.status_inactive') }}
                            </span>
                        @elseif ($deal->starts_at && now()->lt($deal->starts_at))
                            <span class="badge badge-curated" title="{{ $deal->starts_at->diffForHumans() }}">
                                ⏰ {{ __('admin.deals.status_scheduled') }}
                            </span>
                        @elseif ($deal->ends_at && now()->gt($deal->ends_at))
                            <span class="badge badge-neutral" style="opacity: 0.75;">
                                ⌛ {{ __('admin.deals.status_expired') }}
                            </span>
                        @else
                            <span class="badge badge-success">
                                ✦ {{ __('admin.deals.status_running') }}
                            </span>
                        @endif
                    </td>
                    <td style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};">
                        <div style="display: inline-flex; gap: 0.35rem;">
                            <a href="{{ route('admin.deals.edit', $deal->id) }}" class="btn-icon"
                                title="{{ __('admin.deals.edit_deal') }}" style="width: 32px; height: 32px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                </svg>
                            </a>
                            <form method="POST" action="{{ route('admin.deals.destroy', $deal->id) }}"
                                onsubmit="return confirm('{{ __('admin.deals.delete_confirm', ['name' => addslashes($deal->title_en)]) }}');"
                                style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon" title="{{ __('admin.deals.delete_deal') }}"
                                    style="width: 32px; height: 32px; color: var(--terracotta);">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M3 6h18" />
                                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 2rem; color: var(--ink-3);">{{ __('admin.deals.no_deals') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($deals->hasPages())
    <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--border-subtle);">
        {{ $deals->links() }}
    </div>
@endif
