@extends('admin.layout')

@section('title', 'Manage Promo Codes — Maison & Co.')
@section('page_title', 'Promotions &amp; Coupon Codes')

@section('admin_content')
<div class="admin-promotions-page">

    <div class="admin-header-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h3 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 600; color: var(--ink); margin: 0;">Promotions &amp; Coupons ({{ $promotions->count() }})</h3>
            <p style="color: var(--ink-3); font-size: 0.8125rem; margin: 0;">Manage checkout discount vouchers, store headers, and banner announcements.</p>
        </div>
        <a href="{{ route('admin.promotions.create') }}" class="btn btn-primary btn-sm">
            <span>+ Add New Promo Code</span>
        </a>
    </div>

    <div class="admin-panel" style="padding: 0; overflow: hidden;">
        <div class="admin-table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Promo Title (EN / AR)</th>
                        <th>Coupon Code</th>
                        <th>Discount %</th>
                        <th>Destination URL</th>
                        <th>Schedule</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($promotions as $promo)
                        <tr>
                            <td>
                                <div style="font-weight: 600; color: var(--ink);">{{ $promo->title_en }}</div>
                                <div style="font-size: 0.75rem; color: var(--ink-3); font-family: 'Cairo', sans-serif;">{{ $promo->title_ar }}</div>
                            </td>
                            <td>
                                @if($promo->code)
                                    <code style="font-family: var(--font-mono); color: var(--gold); font-weight: 700; background: var(--bg-alt); padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.8125rem;">
                                        {{ $promo->code }}
                                    </code>
                                @else
                                    <span style="color: var(--ink-3);">Banner only</span>
                                @endif
                            </td>
                            <td class="tabular">
                                {{ $promo->discount_percent ? $promo->discount_percent . '%' : 'N/A' }}
                            </td>
                            <td style="font-size: 0.75rem; color: var(--ink-3);">
                                {{ $promo->target_url }}
                            </td>
                            <td style="font-size: 0.75rem; color: var(--ink-3);" class="tabular">
                                @if($promo->starts_at && $promo->ends_at)
                                    {{ $promo->starts_at->format('M d') }} – {{ $promo->ends_at->format('M d, Y') }}
                                @else
                                    Permanent
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $promo->is_currently_running ? 'badge-success' : 'badge-neutral' }}">
                                    {{ $promo->is_currently_running ? 'Active' : 'Disabled' }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 0.35rem;">
                                    <a href="{{ route('admin.promotions.edit', $promo->id) }}" class="btn-icon" title="Edit Promo" style="width: 32px; height: 32px;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.promotions.destroy', $promo->id) }}" onsubmit="return confirm('Delete promotion \'{{ addslashes($promo->title_en) }}\'?');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon" title="Delete Promo" style="width: 32px; height: 32px; color: var(--terracotta);">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 2rem; color: var(--ink-3);">No active promotions.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
