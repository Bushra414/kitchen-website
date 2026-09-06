<div class="admin-table-responsive">
    <table class="admin-table">
        <thead>
            <tr>
                <th style="width: 200px;">{{ __('admin.reviews.th_product') }}</th>
                <th>{{ __('admin.reviews.th_customer') }}</th>
                <th>{{ __('admin.reviews.th_rating') }}</th>
                <th>{{ __('admin.reviews.th_review') }}</th>
                <th>{{ __('admin.reviews.th_verified') }}</th>
                <th>{{ __('admin.reviews.th_date') }}</th>
                <th style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};">{{ __('admin.reviews.th_actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reviews as $rev)
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            @if($rev->product)
                                <img src="{{ $rev->product->image_url }}" alt="{{ $rev->product->name_en }}"
                                    class="admin-table-thumb" style="width: 44px; height: 44px; border-radius: 6px; object-fit: cover; flex-shrink: 0;">
                                <div>
                                    <div style="font-weight: 600; font-size: 0.8125rem; color: var(--ink);">
                                        <a href="{{ route('admin.products.edit', $rev->product->id) }}" style="color: inherit;">
                                            {{ $rev->product->name_en }}
                                        </a>
                                    </div>
                                    <div style="font-size: 0.6875rem; color: var(--ink-3); font-family: 'Cairo', sans-serif;">
                                        {{ $rev->product->name_ar }}
                                    </div>
                                    <div class="tabular" style="font-size: 0.6875rem; color: var(--gold); font-family: var(--font-mono);">
                                        {{ $rev->product->sku }}
                                    </div>
                                </div>
                            @else
                                <span style="color: var(--ink-3); font-size: 0.8125rem;">{{ __('admin.reviews.product_deleted') }}</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div style="font-weight: 600; font-size: 0.875rem; color: var(--ink);">
                            {{ $rev->user?->name ?? __('admin.reviews.anonymous') }}
                        </div>
                        <div style="font-size: 0.75rem; color: var(--ink-3);">
                            {{ $rev->user?->email }}
                        </div>
                    </td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 0.35rem;">
                            <span class="tabular" style="font-weight: 700; color: #f59e0b; font-size: 0.9375rem;">
                                {{ $rev->rating }}.0
                            </span>
                            <span class="stars-gold" style="font-size: 0.875rem;">
                                @for($i = 1; $i <= 5; $i++)
                                    <span style="color: {{ $i <= $rev->rating ? '#f59e0b' : 'var(--border)' }};">★</span>
                                @endfor
                            </span>
                        </div>
                    </td>
                    <td style="max-width: 320px;">
                        @if($rev->title)
                            <div style="font-weight: 600; font-size: 0.8125rem; color: var(--ink); margin-bottom: 0.2rem;">
                                {{ $rev->title }}
                            </div>
                        @endif
                        @if($rev->comment)
                            <div style="font-size: 0.8125rem; color: var(--ink-2); line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $rev->comment }}
                            </div>
                        @else
                            <span style="color: var(--ink-3); font-size: 0.75rem; font-style: italic;">
                                {{ __('admin.reviews.rating_only_no_text') }}
                            </span>
                        @endif
                    </td>
                    <td>
                        @if($rev->is_verified_purchase)
                            <span class="badge badge-success" style="font-size: 0.75rem; display: inline-flex; align-items: center; gap: 0.25rem;">
                                <span>✓</span>
                                <span>{{ __('admin.reviews.verified') }}</span>
                            </span>
                        @else
                            <span class="badge badge-neutral" style="font-size: 0.75rem;">
                                {{ __('admin.reviews.unverified') }}
                            </span>
                        @endif
                    </td>
                    <td>
                        <div class="tabular" style="font-size: 0.8125rem; color: var(--ink);">
                            {{ $rev->created_at->format('M d, Y') }}
                        </div>
                        <div style="font-size: 0.6875rem; color: var(--ink-3);">
                            {{ $rev->created_at->diffForHumans() }}
                        </div>
                    </td>
                    <td style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};">
                        <form method="POST" action="{{ route('admin.reviews.destroy', $rev->id) }}"
                            onsubmit="return confirm('{{ __('admin.reviews.confirm_delete') }}');"
                            style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-ghost btn-sm"
                                title="{{ __('admin.reviews.delete_btn') }}"
                                style="color: #ef4444; width: 34px; height: 34px; padding: 0; display: inline-flex; align-items: center; justify-content: center;">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M3 6h18" />
                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                </svg>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 3.5rem 1.5rem;">
                        <div style="font-size: 2rem; margin-bottom: 0.75rem; color: var(--gold);">✦</div>
                        <div style="font-weight: 600; font-size: 1rem; color: var(--ink); margin-bottom: 0.25rem;">
                            {{ __('admin.reviews.no_reviews_found') }}
                        </div>
                        <div style="font-size: 0.875rem; color: var(--ink-3);">
                            {{ __('admin.reviews.no_reviews_matching') }}
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($reviews->hasPages())
    <div class="admin-pagination-wrapper">
        <div class="admin-pagination-info">
            {{ __('admin.reviews.pagination_showing', ['first' => $reviews->firstItem() ?? 0, 'last' => $reviews->lastItem() ?? 0, 'total' => $reviews->total()]) }}
        </div>
        <div class="admin-pagination-links">
            {{ $reviews->links('vendor.pagination.custom-admin') }}
        </div>
    </div>
@endif
