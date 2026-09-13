<div class="admin-table-responsive">
    <table class="admin-table">
        <thead>
            <tr>
                <th style="width: 60px;">{{ __('admin.products.th_image') }}</th>
                <th>{{ __('admin.products.th_name') }}</th>
                <th>{{ __('admin.products.th_category') }}</th>
                <th>{{ __('admin.products.th_price') }}</th>
                <th>{{ __('admin.products.th_profit') }}</th>
                <th>{{ __('admin.products.th_stock') }}</th>
                <th>{{ __('admin.products.th_rating') }}</th>
                <th>{{ __('admin.products.th_status') }}</th>
                <th style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};">{{ __('admin.products.th_actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>
                        <img src="{{ $product->image_url }}" alt="{{ $product->name_en }}"
                            class="admin-table-thumb">
                    </td>
                    <td>
                        <div style="font-weight: 600; font-size: 0.875rem; color: var(--ink);">
                            <a href="{{ route('admin.products.edit', $product->id) }}" style="color: inherit;">
                                {{ $product->name_en }}
                            </a>
                        </div>
                        <div style="font-size: 0.75rem; color: var(--ink-3); font-family: 'Cairo', sans-serif;">
                            {{ $product->name_ar }}
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-neutral" style="font-size: 0.75rem;">
                            {{ app()->getLocale() === 'ar' ? ($product->category?->name_ar ?: $product->category?->name_en ?: __('admin.products.unassigned')) : ($product->category?->name_en ?? __('admin.products.unassigned')) }}
                        </span>
                    </td>
                    <td>
                        <div class="tabular" style="font-weight: 600;">
                            EGP {{ number_format($product->effective_price, 0) }}
                        </div>
                        @if ($product->purchase_price > 0)
                            <div class="tabular" style="font-size: 0.6875rem; color: var(--ink-3);">
                                {{ __('admin.products.cost_prefix') }}: EGP {{ number_format($product->purchase_price, 0) }}
                            </div>
                        @endif
                    </td>
                    <td>
                        @if ($product->purchase_price > 0)
                            <div class="tabular" style="font-weight: 600; color: #10b981; font-size: 0.8125rem;">
                                +EGP {{ number_format($product->profit_per_unit, 0) }}
                            </div>
                            @if ($product->profit_margin_percentage !== null)
                                <span class="badge badge-success tabular" style="font-size: 0.6875rem; padding: 2px 6px;">
                                    {{ $product->profit_margin_percentage }}%
                                </span>
                            @endif
                        @else
                            <span style="font-size: 0.75rem; color: var(--ink-3);">—</span>
                        @endif
                    </td>
                    <td style="width: max-content;">
                        @if ($product->stock > 10)
                            <span class="badge badge-success tabular" style="padding: 7px; border-radius:50%">{{ $product->stock }}</span>
                        @elseif($product->stock > 0)
                            <span class="badge badge-warning tabular" style="padding: 7px; border-radius:50%">{{ $product->stock }} {{ __('admin.products.stock_low') }}</span>
                        @else
                            <span class="badge badge-danger tabular" style="padding: 7px; border-radius:50%">0 {{ __('admin.products.stock_out') }}</span>
                        @endif
                    </td>
                    <td>
                        <span class="tabular" style="font-size: 0.8125rem;">★
                            {{ number_format($product->rating, 1) }}</span>
                    </td>
                    <td>
                        @if($product->trashed())
                            <span class="badge badge-danger" style="border-radius: 5px; padding: 5px;">
                                {{ __('admin.products.status_trashed') }}
                            </span>
                        @else
                            <span class="badge {{ $product->is_active ? 'badge-success' : 'badge-neutral' }}" style="border-radius: 5px; padding:5px;">
                                {{ $product->is_active ? __('admin.products.status_active') : __('admin.products.status_draft') }}
                            </span>
                        @endif
                    </td>
                    <td style="text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};">
                        <div style="display: inline-flex; gap: 0.35rem;">
                            @if($product->trashed())
                                <form method="POST" action="{{ route('admin.products.restore', $product->id) }}" style="display: inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn-icon" title="{{ __('admin.products.restore_product') }}"
                                        style="width: 32px; height: 32px; color: #10b981;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="1 4 1 10 7 10"/>
                                            <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/>
                                        </svg>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.products.force-delete', $product->id) }}"
                                    onsubmit="return confirm('{{ __('admin.products.force_delete_confirm', ['name' => addslashes($product->name_en)]) }}');"
                                    style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon" title="{{ __('admin.products.force_delete_product') }}"
                                        style="width: 32px; height: 32px; color: var(--terracotta);">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6"/>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                            <line x1="10" y1="11" x2="10" y2="17"/>
                                            <line x1="14" y1="11" x2="14" y2="17"/>
                                        </svg>
                                    </button>
                                </form>
                            @else
                                <a href="{{ loc_route('products.show', $product->slug) }}" target="_blank"
                                    class="btn-icon" title="{{ __('admin.products.view_in_store') }}" style="width: 32px; height: 32px;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                                        <polyline points="15 3 21 3 21 9" />
                                        <line x1="10" y1="14" x2="21" y2="3" />
                                    </svg>
                                </a>
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-icon"
                                    title="{{ __('admin.products.edit_product') }}" style="width: 32px; height: 32px;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}"
                                    onsubmit="return confirm('{{ __('admin.products.delete_confirm', ['name' => addslashes($product->name_en)]) }}');"
                                    style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon" title="{{ __('admin.products.delete_product') }}"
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
                    <td colspan="9" style="text-align: center; padding: 3rem; color: var(--ink-3);">
                        {{ __('admin.products.no_products_found') }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($products->hasPages())
    <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--border-subtle);">
        {{ $products->links() }}
    </div>
@endif
