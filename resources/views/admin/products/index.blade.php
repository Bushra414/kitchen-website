@extends('admin.layout')

@section('title', 'Manage Products — Maison & Co.')
@section('page_title', 'Products Management')

@section('admin_content')
<div class="admin-products-page">

    <!-- Header Actions Bar -->
    <div class="admin-header-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h3 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 600; color: var(--ink); margin: 0;">Product Catalog ({{ $products->total() }})</h3>
            <p style="color: var(--ink-3); font-size: 0.8125rem; margin: 0;">Create, edit, upload photography, and manage inventory.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
            <span>+ Create New Product</span>
        </a>
    </div>

    <!-- Filter & Search Toolbar -->
    <form method="GET" action="{{ route('admin.products.index') }}" class="admin-filter-toolbar">
        <div style="flex: 1; min-width: 240px;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products by title, SKU, brand..." class="form-input" style="height: 40px; font-size: 0.875rem;">
        </div>

        <div style="min-width: 180px;">
            <select name="category" class="form-input" style="height: 40px; font-size: 0.875rem;" onchange="this.form.submit()">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name_en }}</option>
                @endforeach
            </select>
        </div>

        <div style="min-width: 150px;">
            <select name="stock_status" class="form-input" style="height: 40px; font-size: 0.875rem;" onchange="this.form.submit()">
                <option value="">All Stock Levels</option>
                <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>Low Stock (≤10)</option>
                <option value="out" {{ request('stock_status') === 'out' ? 'selected' : '' }}>Out of Stock (0)</option>
            </select>
        </div>

        <button type="submit" class="btn btn-secondary btn-sm" style="height: 40px;">Filter</button>
        @if(request()->hasAny(['q', 'category', 'stock_status']))
            <a href="{{ route('admin.products.index') }}" class="btn btn-ghost btn-sm" style="height: 40px;">Reset</a>
        @endif
    </form>

    <!-- Products Data Table -->
    <div class="admin-panel" style="padding: 0; overflow: hidden; margin-top: 1.5rem;">
        <div class="admin-table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">Image</th>
                        <th>Product Name (EN / AR)</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Price (EGP)</th>
                        <th>Stock</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <img src="{{ $product->image_url }}" alt="{{ $product->name_en }}" class="admin-table-thumb">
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
                                <span class="tabular" style="font-family: var(--font-mono); font-size: 0.75rem; color: var(--gold);">
                                    {{ $product->sku }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-neutral" style="font-size: 0.75rem;">
                                    {{ $product->category?->name_en ?? 'Unassigned' }}
                                </span>
                            </td>
                            <td>
                                <div class="tabular" style="font-weight: 600;">
                                    EGP {{ number_format($product->effective_price, 0) }}
                                </div>
                                @if($product->is_on_sale)
                                    <div class="tabular" style="font-size: 0.6875rem; color: var(--ink-3); text-decoration: line-through;">
                                        EGP {{ number_format($product->price, 0) }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if($product->stock > 10)
                                    <span class="badge badge-success tabular">{{ $product->stock }} in stock</span>
                                @elseif($product->stock > 0)
                                    <span class="badge badge-warning tabular">{{ $product->stock }} low</span>
                                @else
                                    <span class="badge badge-danger tabular">0 out</span>
                                @endif
                            </td>
                            <td>
                                <span class="tabular" style="font-size: 0.8125rem;">★ {{ number_format($product->rating, 1) }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $product->is_active ? 'badge-success' : 'badge-neutral' }}">
                                    {{ $product->is_active ? 'Active' : 'Draft' }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 0.35rem;">
                                    <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="btn-icon" title="View in store" style="width: 32px; height: 32px;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-icon" title="Edit product" style="width: 32px; height: 32px;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" onsubmit="return confirm('Are you sure you want to delete \'{{ addslashes($product->name_en) }}\'?');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon" title="Delete product" style="width: 32px; height: 32px; color: var(--terracotta);">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 3rem; color: var(--ink-3);">
                                No products found matching your search.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--border-subtle);">
                {{ $products->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
