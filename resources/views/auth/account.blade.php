@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'حسابي وطلباتي — شركة عباده للأجهزة الكهربائية' : 'My Account & Orders —
    Ebadah Company')

@section('content')
    <div class="account-page section">
        <div class="container">

            <div class="account-header reveal-up">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <span
                            class="section-label">{{ app()->getLocale() === 'ar' ? 'بوابة العميل' : 'Client Profile' }}</span>
                        <h1
                            style="font-family: var(--font-display); font-size: 2.25rem; font-weight: 600; color: var(--ink);">
                            {{ app()->getLocale() === 'ar' ? 'مرحباً، ' : 'Welcome, ' }} {{ $user->name }}</h1>
                        <p style="color: var(--ink-3); font-size: 0.875rem;">{{ $user->email }} · Member since
                            {{ $user->created_at->format('M Y') }}</p>
                    </div>
                    <div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-secondary btn-sm">
                                <span>{{ app()->getLocale() === 'ar' ? 'تسجيل الخروج' : 'Sign Out' }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success"
                    style="margin-bottom: 1.5rem; padding: 0.875rem 1.25rem; border-radius: 0.75rem; background: oklch(68% 0.14 75 / 0.15); border: 1px solid var(--gold); color: var(--ink); font-size: 0.875rem;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="account-grid" style="display: grid; grid-template-columns: 1fr; gap: 2rem; margin-top: 2rem;">
                @media (min-width: 1024px) {
                .account-grid {
                grid-template-columns: 1.8fr 1fr;
                }
                }

                <!-- Left: Order History List -->
                <div class="account-orders-card"
                    style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.25rem; padding: 2rem; box-shadow: var(--shadow-sm);">
                    <h3
                        style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 600; margin-bottom: 1.5rem; color: var(--ink);">
                        {{ app()->getLocale() === 'ar' ? 'سجل الطلبات والمشتريات' : 'Order History & Status' }}
                        ({{ $orders->count() }})
                    </h3>

                    @forelse($orders as $ord)
                        <div class="account-order-row"
                            style="border: 1px solid var(--border-subtle); border-radius: 1rem; padding: 1.25rem; margin-bottom: 1.25rem; background: var(--bg-alt);">
                            <div
                                style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1rem; border-bottom: 1px dashed var(--border); padding-bottom: 0.75rem;">
                                <div>
                                    <span
                                        style="font-family: var(--font-mono); font-weight: 700; color: var(--gold); font-size: 1rem;">#{{ $ord->order_number }}</span>
                                    <span
                                        style="font-size: 0.8125rem; color: var(--ink-3); margin-left: 0.5rem;">{{ $ord->created_at->format('M d, Y') }}</span>
                                </div>
                                <div>
                                    <span class="badge {{ $ord->status_badge_class }}"
                                        style="padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase;">
                                        {{ $ord->status_label }}
                                    </span>
                                </div>
                            </div>

                            <!-- Items in Order -->
                            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                                @foreach ($ord->items as $item)
                                    @php
                                        $rev = $item->product_id ? $userReviews->get($item->product_id) : null;
                                    @endphp
                                    <div
                                        style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
                                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                                            <img src="{{ $item->image ?? 'https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=80&q=80' }}"
                                                alt="{{ $item->product_name }}"
                                                style="width: 44px; height: 44px; object-fit: cover; border-radius: 0.5rem;">
                                            <div>
                                                <div style="font-weight: 500; font-size: 0.875rem;">
                                                    {{ $item->product_name }}</div>
                                                <div style="font-size: 0.75rem; color: var(--ink-3);" class="tabular">Qty:
                                                    {{ $item->quantity }} × EGP {{ number_format($item->price, 0) }}</div>
                                            </div>
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 1rem;">
                                            @if($item->product)
                                                @if($rev)
                                                    <a href="{{ loc_route('products.show', $item->product->slug) . '#reviews' }}" class="account-rate-btn rated" style="display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.75rem; color: #f59e0b; text-decoration: none; font-weight: 600; padding: 0.25rem 0.6rem; background: rgba(245, 158, 11, 0.12); border-radius: 6px;">
                                                        <span>★ {{ $rev->rating }}/5</span>
                                                        <span style="color: var(--ink-2); font-size: 0.7rem;">({{ app()->getLocale() === 'ar' ? 'تم التقييم' : 'Rated' }})</span>
                                                    </a>
                                                @else
                                                    <a href="{{ loc_route('products.show', $item->product->slug) . '#reviews' }}" class="account-rate-btn" style="display: inline-flex; align-items: center; gap: 0.3rem; font-size: 0.75rem; color: var(--gold); text-decoration: none; font-weight: 600; padding: 0.25rem 0.6rem; border: 1px solid var(--border); border-radius: 6px; background: var(--surface); transition: all 0.2s;">
                                                        <span>★</span>
                                                        <span>{{ app()->getLocale() === 'ar' ? 'تقييم المنتج' : 'Rate Product' }}</span>
                                                    </a>
                                                @endif
                                            @endif
                                            <div class="tabular" style="font-weight: 600; font-size: 0.875rem;">
                                                EGP {{ number_format($item->subtotal, 0) }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div
                                style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem; padding-top: 0.75rem; border-top: 1px solid var(--border-subtle); font-size: 0.875rem;">
                                <span style="color: var(--ink-3);">{{ $ord->shipping_address }},
                                    {{ $ord->city }}</span>
                                <span class="tabular"
                                    style="font-weight: 700; color: var(--gold); font-size: 1.125rem;">Total: EGP
                                    {{ number_format($ord->total, 2) }}</span>
                            </div>
                        </div>
                    @empty
                        <div style="text-align: center; padding: 3rem 1rem;">
                            <p style="color: var(--ink-3); margin-bottom: 1.5rem;">
                                {{ app()->getLocale() === 'ar' ? 'لم تقم بطلب أي منتجات بعد.' : "You haven't placed any orders yet." }}
                            </p>
                            <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">
                                <span>{{ app()->getLocale() === 'ar' ? 'استكشف الكتالوج الآن' : 'Explore Catalog' }}</span>
                            </a>
                        </div>
                    @endforelse
                </div>

                <!-- Right: Profile Settings Card -->
                <div class="account-profile-card"
                    style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.25rem; padding: 2rem; box-shadow: var(--shadow-sm); height: fit-content;">
                    <h3
                        style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 600; margin-bottom: 1.5rem; color: var(--ink);">
                        {{ app()->getLocale() === 'ar' ? 'المعلومات الشخصية' : 'Personal Details' }}
                    </h3>

                    <form method="POST" action="{{ route('account.profile') }}">
                        @csrf
                        <div class="form-group">
                            <label class="form-label"
                                for="name">{{ app()->getLocale() === 'ar' ? 'الاسم' : 'Name' }}</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                                class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label"
                                for="email">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}</label>
                            <input type="email" id="email" value="{{ $user->email }}" class="form-input" disabled
                                style="opacity: 0.7; cursor: not-allowed;">
                        </div>

                        <div class="form-group">
                            <label class="form-label"
                                for="phone">{{ app()->getLocale() === 'ar' ? 'رقم الهاتف' : 'Phone' }}</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                                class="form-input" placeholder="+20 10 ...">
                        </div>

                        <div class="form-group">
                            <label class="form-label"
                                for="city">{{ app()->getLocale() === 'ar' ? 'المدينة' : 'City' }}</label>
                            <input type="text" id="city" name="city" value="{{ old('city', $user->city) }}"
                                class="form-input">
                        </div>

                        <div class="form-group">
                            <label class="form-label"
                                for="address">{{ app()->getLocale() === 'ar' ? 'عنوان التوصيل' : 'Delivery Address' }}</label>
                            <textarea id="address" name="address" rows="2" class="form-input">{{ old('address', $user->address) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm"
                            style="width: 100%; height: 44px; margin-top: 0.5rem;">
                            <span>{{ app()->getLocale() === 'ar' ? 'حفظ التغييرات' : 'Save Changes' }}</span>
                        </button>
                    </form>
                </div>

            </div>

        </div>
    </div>
@endsection
