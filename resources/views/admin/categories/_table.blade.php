<div class="admin-table-responsive">
    <table class="admin-table">
        <thead>
            <tr>
                <th style="width: 60px;">{{ __('admin.categories.th_image') }}</th>
                <th>{{ __('admin.categories.th_name') }}</th>
                <th>{{ __('admin.categories.th_slug') }}</th>
                <th>{{ __('admin.categories.th_products_count') }}</th>
                <th>{{ __('admin.categories.th_sort_order') }}</th>
                <th>{{ __('admin.categories.th_status') }}</th>
                <th style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};">{{ __('admin.categories.th_actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>
                        <img src="{{ $category->image ?? 'https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=100&q=80' }}"
                            alt="{{ $category->name_en }}" class="admin-table-thumb">
                    </td>
                    <td>
                        <div style="font-weight: 600; color: var(--ink);">{{ $category->name_en }}</div>
                        <div style="font-size: 0.75rem; color: var(--ink-3); font-family: 'Cairo', sans-serif;">
                            {{ $category->name_ar }}</div>
                    </td>
                    <td>
                        <span class="tabular"
                            style="font-family: var(--font-mono); font-size: 0.75rem; color: var(--gold);">{{ $category->slug }}</span>
                    </td>
                    <td class="tabular">
                        <span class="badge badge-neutral">{{ __('admin.categories.products_count_val', ['count' => $category->products_count]) }}</span>
                    </td>
                    <td class="tabular">{{ $category->sort_order }}</td>
                    <td>
                        <span class="badge {{ $category->is_active ? 'badge-success' : 'badge-neutral' }}">
                            {{ $category->is_active ? __('admin.categories.status_active') : __('admin.categories.status_hidden') }}
                        </span>
                    </td>
                    <td style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};">
                        <div style="display: inline-flex; gap: 0.35rem;">
                            <a href="{{ loc_route('products.index', ['cat' => $category->slug]) }}" target="_blank"
                                class="btn-icon" title="{{ __('admin.categories.view_catalog') }}"
                                style="width: 32px; height: 32px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                                    <polyline points="15 3 21 3 21 9" />
                                    <line x1="10" y1="14" x2="21" y2="3" />
                                </svg>
                            </a>
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn-icon"
                                title="{{ __('admin.categories.edit_category') }}" style="width: 32px; height: 32px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                </svg>
                            </a>
                            <form method="POST"
                                action="{{ route('admin.categories.destroy', $category->id) }}"
                                onsubmit="return confirm('{{ __('admin.categories.delete_confirm', ['name' => addslashes($category->name_en)]) }}');"
                                style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon" title="{{ __('admin.categories.delete_category') }}"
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
                    <td colspan="7" style="text-align: center; padding: 2rem; color: var(--ink-3);">
                        {{ __('admin.categories.no_categories') }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($categories->hasPages())
    <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--border-subtle);">
        {{ $categories->links() }}
    </div>
@endif
