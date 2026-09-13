<div class="admin-table-responsive">
    <table class="admin-table">
        <thead>
            <tr>
                <th>{{ __('admin.promotions.th_title') }}</th>
                <th>{{ __('admin.promotions.th_coupon_code') }}</th>
                <th>{{ __('admin.promotions.th_discount_pct') }}</th>
                <th>{{ __('admin.promotions.th_target_url') }}</th>
                <th>{{ __('admin.promotions.th_schedule') }}</th>
                <th>{{ __('admin.promotions.th_status') }}</th>
                <th style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};">{{ __('admin.promotions.th_actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($promotions as $promo)
                <tr>
                    <td>
                        <div style="font-weight: 600; color: var(--ink);">{{ $promo->title_en }}</div>
                        <div style="font-size: 0.75rem; color: var(--ink-3); font-family: 'Cairo', sans-serif;">
                            {{ $promo->title_ar }}</div>
                    </td>
                    <td>
                        @if ($promo->code)
                            <code
                                style="font-family: var(--font-mono); color: var(--gold); font-weight: 700; background: var(--bg-alt); padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.8125rem;">
                                {{ $promo->code }}
                            </code>
                        @else
                            <span style="color: var(--ink-3);">{{ __('admin.promotions.banner_only') }}</span>
                        @endif
                    </td>
                    <td class="tabular">
                        {{ $promo->discount_percent ? $promo->discount_percent . '%' : 'N/A' }}
                    </td>
                    <td style="font-size: 0.75rem; color: var(--ink-3);">
                        {{ $promo->target_url }}
                    </td>
                    <td style="font-size: 0.75rem; color: var(--ink-3);" class="tabular">
                        @if ($promo->starts_at && $promo->ends_at)
                            {{ $promo->starts_at->format('M d') }} – {{ $promo->ends_at->format('M d, Y') }}
                        @else
                            {{ __('admin.promotions.permanent') }}
                        @endif
                    </td>
                    <td>
                        @if (!$promo->is_active)
                            <span class="badge badge-neutral">
                                {{ __('admin.promotions.status_disabled') }}
                            </span>
                        @elseif ($promo->starts_at && now()->lt($promo->starts_at))
                            <span class="badge badge-curated" title="{{ $promo->starts_at->diffForHumans() }}">
                                ⏰ {{ __('admin.promotions.status_scheduled') }}
                            </span>
                        @elseif ($promo->ends_at && now()->gt($promo->ends_at))
                            <span class="badge badge-neutral" style="opacity: 0.75;">
                                ⌛ {{ __('admin.promotions.status_expired') }}
                            </span>
                        @else
                            <span class="badge badge-success">
                                ✦ {{ __('admin.promotions.status_active') }}
                            </span>
                        @endif
                    </td>
                    <td style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};">
                        <div style="display: inline-flex; gap: 0.35rem;">
                            <a href="{{ route('admin.promotions.edit', $promo->id) }}" class="btn-icon"
                                title="{{ __('admin.promotions.edit_promo') }}" style="width: 32px; height: 32px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                </svg>
                            </a>
                            <form method="POST" action="{{ route('admin.promotions.destroy', $promo->id) }}"
                                onsubmit="return confirm('{{ __('admin.promotions.delete_confirm', ['name' => addslashes($promo->title_en)]) }}');"
                                style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon" title="{{ __('admin.promotions.delete_promo') }}"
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
                    <td colspan="7" style="text-align: center; padding: 2rem; color: var(--ink-3);">{{ __('admin.promotions.no_promotions') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($promotions->hasPages())
    <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--border-subtle);">
        {{ $promotions->links() }}
    </div>
@endif
