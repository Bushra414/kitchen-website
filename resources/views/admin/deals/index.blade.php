@extends('admin.layout')

@section('title', 'Manage Deals — Maison & Co.')
@section('page_title', 'Deals &amp; Flash Discounts')

@section('admin_content')
<div class="admin-deals-page">

    <div class="admin-header-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h3 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 600; color: var(--ink); margin: 0;">Campaign Deals ({{ $deals->count() }})</h3>
            <p style="color: var(--ink-3); font-size: 0.8125rem; margin: 0;">Create limited-time promotions and assign specific kitchen products.</p>
        </div>
        <a href="{{ route('admin.deals.create') }}" class="btn btn-primary btn-sm">
            <span>+ Create New Deal</span>
        </a>
    </div>

    <div class="admin-panel" style="padding: 0; overflow: hidden;">
        <div class="admin-table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Title (EN / AR)</th>
                        <th>Badge</th>
                        <th>Discount</th>
                        <th>Associated Products</th>
                        <th>Schedule</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($deals as $deal)
                        <tr>
                            <td>
                                <div style="font-weight: 600; color: var(--ink);">{{ $deal->title_en }}</div>
                                <div style="font-size: 0.75rem; color: var(--ink-3); font-family: 'Cairo', sans-serif;">{{ $deal->title_ar }}</div>
                            </td>
                            <td>
                                @if($deal->badge_en)
                                    <span class="badge badge-curated">{{ $deal->badge_en }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-sale tabular">
                                    {{ $deal->discount_type === 'percentage' ? $deal->discount_value . '% OFF' : 'EGP ' . $deal->discount_value . ' OFF' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-neutral tabular">{{ $deal->products->count() }} items</span>
                            </td>
                            <td style="font-size: 0.75rem; color: var(--ink-3);" class="tabular">
                                @if($deal->starts_at && $deal->ends_at)
                                    {{ $deal->starts_at->format('M d') }} – {{ $deal->ends_at->format('M d, Y') }}
                                @else
                                    Ongoing
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $deal->is_currently_running ? 'badge-success' : 'badge-neutral' }}">
                                    {{ $deal->is_currently_running ? 'Running' : 'Inactive' }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 0.35rem;">
                                    <a href="{{ route('admin.deals.edit', $deal->id) }}" class="btn-icon" title="Edit Deal" style="width: 32px; height: 32px;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.deals.destroy', $deal->id) }}" onsubmit="return confirm('Delete deal \'{{ addslashes($deal->title_en) }}\'?');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon" title="Delete Deal" style="width: 32px; height: 32px; color: var(--terracotta);">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 2rem; color: var(--ink-3);">No promotional deals created.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
