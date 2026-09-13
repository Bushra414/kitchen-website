@extends('admin.layout')

@section('title', __('admin.shipping.page_title'))
@section('page_title', __('admin.shipping.page_title'))

@section('admin_content')
    <div class="admin-shipping-page">

        <!-- Top Header & Reset Action -->
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <p style="color: var(--ink-3); margin: 0; font-size: 0.875rem;">
                    {{ __('admin.shipping.subtitle') }}
                </p>
            </div>
            <div>
                <form action="{{ route('admin.shipping.reset') }}" method="POST" onsubmit="return confirm('{{ __('admin.shipping.reset_confirm') }}');">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm" style="color: var(--ink-2); font-size: 0.8125rem;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-inline-end: 0.25rem;">
                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                            <path d="M3 3v5h5"/>
                        </svg>
                        <span>{{ __('admin.shipping.reset_defaults_btn') }}</span>
                    </button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success" style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); color: #10b981; padding: 0.875rem 1.25rem; border-radius: 0.5rem; margin-bottom: 1.5rem; font-size: 0.875rem; display: flex; align-items: center; gap: 0.5rem;">
                <span>✓</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444; padding: 0.875rem 1.25rem; border-radius: 0.5rem; margin-bottom: 1.5rem; font-size: 0.875rem;">
                <ul style="margin: 0; padding-inline-start: 1.25rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Card 1: Store-Wide Global Delivery Policy & Free Shipping Threshold -->
        <div class="admin-panel" style="margin-bottom: 2rem; border-left: 4px solid var(--gold);">
            <div style="margin-bottom: 1.25rem;">
                <h3 class="admin-panel-title" style="margin-bottom: 0.25rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span>🚚</span>
                    <span>{{ __('admin.shipping.global_policy_title') }}</span>
                </h3>
                <p style="font-size: 0.8125rem; color: var(--ink-3); margin: 0;">
                    {{ __('admin.shipping.global_policy_desc') }}
                </p>
            </div>

            <form action="{{ route('admin.shipping.settings') }}" method="POST">
                @csrf

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
                    <!-- Standard Shipping Fee -->
                    <div class="form-group">
                        <label class="form-label" for="default_shipping_fee">
                            {{ __('admin.shipping.default_fee_label') }} <span style="color: var(--terracotta);">*</span>
                        </label>
                        <div style="position: relative;">
                            <span style="position: absolute; {{ app()->getLocale() === 'ar' ? 'right: 0.85rem;' : 'left: 0.85rem;' }} top: 50%; transform: translateY(-50%); color: var(--ink-3); font-family: var(--font-mono); font-size: 0.8125rem;">EGP</span>
                            <input type="number" step="0.01" min="0" id="default_shipping_fee" name="default_shipping_fee"
                                value="{{ old('default_shipping_fee', $defaultShippingFee) }}" class="form-input" required
                                style="{{ app()->getLocale() === 'ar' ? 'padding-right: 3rem;' : 'padding-left: 3rem;' }} font-family: var(--font-mono); font-weight: 700;">
                        </div>
                        <p style="font-size: 0.75rem; color: var(--ink-3); margin-top: 0.35rem;">
                            {{ __('admin.shipping.default_fee_hint') }}
                        </p>
                    </div>

                    <!-- Free Shipping Threshold -->
                    <div class="form-group">
                        <label class="form-label" for="free_shipping_threshold">
                            {{ __('admin.shipping.free_threshold_label') }} <span style="color: var(--terracotta);">*</span>
                        </label>
                        <div style="position: relative;">
                            <span style="position: absolute; {{ app()->getLocale() === 'ar' ? 'right: 0.85rem;' : 'left: 0.85rem;' }} top: 50%; transform: translateY(-50%); color: var(--ink-3); font-family: var(--font-mono); font-size: 0.8125rem;">EGP</span>
                            <input type="number" step="0.01" min="0" id="free_shipping_threshold" name="free_shipping_threshold"
                                value="{{ old('free_shipping_threshold', $freeShippingThreshold) }}" class="form-input" required
                                style="{{ app()->getLocale() === 'ar' ? 'padding-right: 3rem;' : 'padding-left: 3rem;' }} font-family: var(--font-mono); font-weight: 700;">
                        </div>
                        <p style="font-size: 0.75rem; color: var(--ink-3); margin-top: 0.35rem;">
                            {{ __('admin.shipping.free_threshold_hint') }}
                        </p>
                    </div>

                    <!-- Free Shipping Active Toggle -->
                    <div class="form-group" style="display: flex; flex-direction: column; justify-content: center;">
                        <label class="form-label" style="margin-bottom: 0.5rem;">
                            {{ __('admin.shipping.enable_free_shipping_label') }}
                        </label>
                        <label style="display: inline-flex; align-items: center; gap: 0.75rem; cursor: pointer; user-select: none;">
                            <input type="checkbox" name="enable_free_shipping" value="1" {{ old('enable_free_shipping', $enableFreeShipping) ? 'checked' : '' }}
                                style="width: 1.25rem; height: 1.25rem; accent-color: var(--gold); cursor: pointer;">
                            <span style="font-size: 0.875rem; font-weight: 600; color: var(--ink);">
                                {{ __('admin.shipping.enable_free_shipping_hint') }}
                            </span>
                        </label>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end;">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <span>{{ __('admin.shipping.save_policy_btn') }}</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Card 2: Governorate Shipping Rates Table -->
        <div class="admin-panel">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h3 class="admin-panel-title" style="margin-bottom: 0.25rem;">
                        {{ __('admin.shipping.governorate_rates_title') }}
                    </h3>
                    <p style="font-size: 0.8125rem; color: var(--ink-3); margin: 0;">
                        {{ __('admin.shipping.governorate_rates_desc') }}
                    </p>
                </div>
                <div style="width: 260px; position: relative;">
                    <input type="text" id="gov-filter-input" class="form-input" placeholder="{{ __('admin.shipping.search_placeholder') }}"
                        style="height: 36px; font-size: 0.8125rem; padding-inline-start: 2rem;">
                    <span style="position: absolute; {{ app()->getLocale() === 'ar' ? 'right: 0.65rem;' : 'left: 0.65rem;' }} top: 50%; transform: translateY(-50%); font-size: 0.8125rem; color: var(--ink-3);">🔍</span>
                </div>
            </div>

            <form action="{{ route('admin.shipping.rates') }}" method="POST" id="rates-form">
                @csrf

                <div class="admin-table-responsive" style="max-height: 540px; overflow-y: auto;">
                    <table class="admin-table" id="shipping-rates-table">
                        <thead style="position: sticky; top: 0; background: var(--surface); z-index: 2;">
                            <tr>
                                <th>{{ __('admin.shipping.th_governorate') }}</th>
                                <th style="width: 120px;">{{ __('admin.shipping.th_code') }}</th>
                                <th style="width: 170px;">{{ __('admin.shipping.th_fee') }}</th>
                                <th style="width: 200px;">{{ __('admin.shipping.th_est_days') }}</th>
                                <th style="width: 100px; text-align: center;">{{ __('admin.shipping.th_status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rates as $idx => $rate)
                                <tr class="gov-row" data-name="{{ strtolower($rate->name_en . ' ' . $rate->name_ar . ' ' . $rate->governorate_code) }}">
                                    <td>
                                        <input type="hidden" name="rates[{{ $idx }}][id]" value="{{ $rate->id }}">
                                        <div style="font-weight: 600; font-size: 0.875rem; color: var(--ink);">
                                            {{ $rate->name_en }}
                                        </div>
                                        <div style="font-size: 0.75rem; color: var(--ink-3); font-family: 'Cairo', sans-serif;">
                                            {{ $rate->name_ar }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-neutral" style="font-family: var(--font-mono); font-size: 0.75rem;">
                                            {{ $rate->governorate_code }}
                                        </span>
                                    </td>
                                    <td>
                                        <div style="position: relative; max-width: 140px;">
                                            <span style="position: absolute; {{ app()->getLocale() === 'ar' ? 'right: 0.65rem;' : 'left: 0.65rem;' }} top: 50%; transform: translateY(-50%); font-size: 0.75rem; color: var(--ink-3); font-family: var(--font-mono);">EGP</span>
                                            <input type="number" step="0.01" min="0" name="rates[{{ $idx }}][fee]"
                                                value="{{ old("rates.{$idx}.fee", $rate->fee) }}" class="form-input" required
                                                style="{{ app()->getLocale() === 'ar' ? 'padding-right: 2.5rem;' : 'padding-left: 2.5rem;' }} font-family: var(--font-mono); font-weight: 600; height: 36px; font-size: 0.8125rem;">
                                        </div>
                                    </td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 0.4rem; max-width: 180px;">
                                            <input type="number" min="1" max="30" name="rates[{{ $idx }}][estimated_days_min]"
                                                value="{{ old("rates.{$idx}.estimated_days_min", $rate->estimated_days_min) }}" class="form-input" required
                                                placeholder="{{ __('admin.shipping.days_min') }}"
                                                style="width: 60px; height: 36px; font-size: 0.8125rem; text-align: center; font-family: var(--font-mono);">
                                            <span style="color: var(--ink-3); font-size: 0.75rem;">–</span>
                                            <input type="number" min="1" max="30" name="rates[{{ $idx }}][estimated_days_max]"
                                                value="{{ old("rates.{$idx}.estimated_days_max", $rate->estimated_days_max) }}" class="form-input" required
                                                placeholder="{{ __('admin.shipping.days_max') }}"
                                                style="width: 60px; height: 36px; font-size: 0.8125rem; text-align: center; font-family: var(--font-mono);">
                                            <span style="color: var(--ink-3); font-size: 0.75rem;">{{ app()->getLocale() === 'ar' ? 'يوم' : 'd' }}</span>
                                        </div>
                                    </td>
                                    <td style="text-align: center;">
                                        <label style="display: inline-flex; align-items: center; cursor: pointer;">
                                            <input type="checkbox" name="rates[{{ $idx }}][is_active]" value="1" {{ old("rates.{$idx}.is_active", $rate->is_active) ? 'checked' : '' }}
                                                style="width: 1.125rem; height: 1.125rem; accent-color: var(--gold); cursor: pointer;">
                                        </label>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--border-subtle); flex-wrap: wrap; gap: 1rem;">
                    <div style="font-size: 0.8125rem; color: var(--ink-3);">
                        <span>{{ count($rates) }} {{ app()->getLocale() === 'ar' ? 'محافظة مسجلة' : 'governorate regions configured' }}</span>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <span>{{ __('admin.shipping.save_rates_btn') }}</span>
                    </button>
                </div>
            </form>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const filterInput = document.getElementById('gov-filter-input');
            const rows = document.querySelectorAll('.gov-row');

            if (filterInput) {
                filterInput.addEventListener('input', (e) => {
                    const q = e.target.value.toLowerCase().trim();
                    rows.forEach(row => {
                        const name = row.getAttribute('data-name');
                        if (!q || name.includes(q)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }
        });
    </script>
@endsection
