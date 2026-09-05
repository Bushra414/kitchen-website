@extends('admin.layout')

@section('title', 'Manage Categories — Maison & Co.')
@section('page_title', 'Product Categories')

@section('admin_content')
<div class="admin-categories-page">

    <div class="admin-header-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h3 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 600; color: var(--ink); margin: 0;">Curated Store Divisions ({{ $categories->count() }})</h3>
            <p style="color: var(--ink-3); font-size: 0.8125rem; margin: 0;">Organize catalog structure, imagery, and bilingual naming.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">
            <span>+ Create New Category</span>
        </a>
    </div>

    <div class="admin-panel" style="padding: 0; overflow: hidden;">
        <div class="admin-table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">Image</th>
                        <th>Name (English / Arabic)</th>
                        <th>Slug</th>
                        <th>Products Count</th>
                        <th>Sort Order</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>
                                <img src="{{ $category->image ?? 'https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=100&q=80' }}" alt="{{ $category->name_en }}" class="admin-table-thumb">
                            </td>
                            <td>
                                <div style="font-weight: 600; color: var(--ink);">{{ $category->name_en }}</div>
                                <div style="font-size: 0.75rem; color: var(--ink-3); font-family: 'Cairo', sans-serif;">{{ $category->name_ar }}</div>
                            </td>
                            <td>
                                <span class="tabular" style="font-family: var(--font-mono); font-size: 0.75rem; color: var(--gold);">{{ $category->slug }}</span>
                            </td>
                            <td class="tabular">
                                <span class="badge badge-neutral">{{ $category->products_count }} products</span>
                            </td>
                            <td class="tabular">{{ $category->sort_order }}</td>
                            <td>
                                <span class="badge {{ $category->is_active ? 'badge-success' : 'badge-neutral' }}">
                                    {{ $category->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 0.35rem;">
                                    <a href="{{ route('products.index', ['cat' => $category->slug]) }}" target="_blank" class="btn-icon" title="View catalog filtered" style="width: 32px; height: 32px;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                    </a>
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn-icon" title="Edit category" style="width: 32px; height: 32px;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}" onsubmit="return confirm('Delete category \'{{ addslashes($category->name_en) }}\'?');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon" title="Delete category" style="width: 32px; height: 32px; color: var(--terracotta);">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 2rem; color: var(--ink-3);">No categories created.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
