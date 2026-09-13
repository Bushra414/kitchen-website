@props(['product'])

@php
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
    $isArabic = app()->getLocale() === 'ar';
    $isOutOfStock = ($product->stock ?? 0) <= 0;
@endphp

<article class="product-card" data-product-id="{{ $product->id }}">
    <div class="product-card-shell">
        <div class="product-card-inner">

            <!-- Media Container with strict 1:1 ratio & overflow containment -->
            <div class="product-media-wrap">
                <a href="{{ loc_route('products.show', $product->slug) }}" class="product-img-link" aria-label="{{ $product->name }}">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="product-primary-img" loading="lazy">
                </a>

                <!-- Badges (Logical Start Corner) -->
                <div class="product-badges-wrap">
                    @if($isOutOfStock)
                        <span class="badge badge-sold-out">{{ $isArabic ? 'نفد من المخزن' : 'Sold Out' }}</span>
                    @elseif($product->is_on_sale)
                        <span class="badge badge-sale">-{{ $product->discount_percentage }}%</span>
                    @endif

                    @if($product->badge && !$isOutOfStock)
                        <span class="badge badge-curated">{{ $product->badge }}</span>
                    @endif
                </div>

                <!-- Floating Quick Actions (Logical End Corner) -->
                <div class="product-quick-actions">
                    <button type="button" class="btn-icon card-quick-view-btn" data-id="{{ $product->id }}" aria-label="Quick View" title="{{ $isArabic ? 'نظرة سريعة' : 'Quick View' }}">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/></svg>
                    </button>
                    @auth
                        @if(!$isAdmin)
                            <button type="button" class="btn-icon card-wishlist-toggle" data-id="{{ $product->id }}" aria-label="Save to Wishlist" title="{{ $isArabic ? 'حفظ في المفضلة' : 'Save to Wishlist' }}">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                            </button>
                        @endif
                    @else
                        <a href="{{ loc_route('login') }}" class="btn-icon card-wishlist-guest" aria-label="Sign in to save wishlist" title="{{ $isArabic ? 'تسجيل الدخول لحفظ المفضلة' : 'Sign in to save wishlist' }}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Content Area with uniform vertical rhythm -->
            <div class="product-info-wrap">
                <div class="product-meta-row">
                    <span class="product-card-category">{{ $product->category?->name ?? 'Culinary Arts' }}</span>
                    <div class="product-rating-inline">
                        <span class="stars-gold">★</span>
                        <span class="rating-val tabular">{{ number_format($product->rating, 1) }}</span>
                    </div>
                </div>

                <h3 class="product-card-title">
                    <a href="{{ loc_route('products.show', $product->slug) }}" title="{{ $product->name }}">{{ $product->name }}</a>
                </h3>

                <div class="product-card-material">
                    <span>{{ $product->material }}</span>
                    @if($product->brand)
                        <span>· {{ $product->brand }}</span>
                    @endif
                </div>

                <!-- Anchored Price & Action Row -->
                <div class="product-card-bottom-row">
                    <div class="product-price-block" style="display: flex; align-items: baseline; gap: 0.35rem; flex-wrap: wrap;">
                        <span class="product-price-curr tabular">EGP {{ number_format($product->effective_price, 0) }}</span>
                        @if ($product->is_on_sale)
                            <span class="product-price-old tabular" style="text-decoration: line-through; color: var(--ink-3); font-size: 0.75rem;">
                                EGP {{ number_format($product->sale_price, 0) }}
                            </span>
                        @endif
                    </div>

                    @if($isAdmin)
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-secondary btn-sm" title="Edit in Management Portal">
                            <span class="btn-text">{{ $isArabic ? 'تعديل ↗' : 'Edit ↗' }}</span>
                        </a>
                    @elseif($isOutOfStock)
                        <button type="button" class="btn btn-secondary btn-sm" disabled style="opacity: 0.6; cursor: not-allowed;">
                            <span class="btn-text">{{ $isArabic ? 'غير متوفر' : 'Sold Out' }}</span>
                        </button>
                    @elseif(auth()->check())
                        <button type="button" class="btn btn-primary btn-sm add-cart-btn" data-id="{{ $product->id }}" aria-label="{{ $isArabic ? 'أضف إلى حقيبة التسوق' : 'Add to Shopping Bag' }}">
                            <span class="btn-text">{{ $isArabic ? 'أضف +' : 'Add +' }}</span>
                        </button>
                    @else
                        <a href="{{ loc_route('login') }}" class="btn btn-secondary btn-sm card-signin-btn" title="{{ $isArabic ? 'سجل الدخول للشراء' : 'Sign in to purchase' }}">
                            <span class="btn-text">{{ $isArabic ? 'تسجيل الدخول' : 'Sign In' }}</span>
                        </a>
                    @endif
                </div>

            </div>

        </div>
    </div>
</article>
