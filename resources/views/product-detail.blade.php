@extends('layouts.app')

@section('title', "{$product->name} — Maison & Co.")
@section('meta_description', Str::limit(strip_tags($product->description), 155))

@section('content')
<div class="product-detail-page section">
    <div class="container">

        <!-- Breadcrumb -->
        <nav class="breadcrumb-nav" aria-label="Breadcrumb">
            <ol class="breadcrumb-list">
                <li><a href="{{ loc_route('home') }}" class="breadcrumb-link">{{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home' }}</a></li>
                <li class="breadcrumb-separator">/</li>
                <li><a href="{{ loc_route('products.index') }}" class="breadcrumb-link">{{ app()->getLocale() === 'ar' ? 'المنتجات' : 'Products' }}</a></li>
                @if($product->category)
                    <li class="breadcrumb-separator">/</li>
                    <li><a href="{{ loc_route('products.index', ['cat' => $product->category->slug]) }}" class="breadcrumb-link">{{ $product->category->name }}</a></li>
                @endif
                <li class="breadcrumb-separator">/</li>
                <li class="breadcrumb-current" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>

        <!-- Main Product Detail Grid -->
        <div class="product-detail-grid">

            <!-- Left: Gallery Viewport -->
            <div class="product-detail-gallery">
                <div class="gallery-main-view">
                    <img id="detail-main-image" src="{{ $product->image_url }}" alt="{{ $product->name }}" class="gallery-active-img" fetchpriority="high">
                    @if($product->is_on_sale)
                        <span class="badge badge-sale detail-badge">-{{ $product->discount_percentage }}%</span>
                    @endif
                </div>

                @php $galleryImages = $product->gallery ?: [$product->image_url]; @endphp
                @if(count($galleryImages) > 1)
                    <div class="gallery-thumbs-row">
                        @foreach($galleryImages as $thumb)
                            <button type="button" class="gallery-thumb-btn {{ $loop->first ? 'active' : '' }}" onclick="document.getElementById('detail-main-image').src = '{{ $thumb }}'; document.querySelectorAll('.gallery-thumb-btn').forEach(b => b.classList.remove('active')); this.classList.add('active');">
                                <img src="{{ $thumb }}" alt="Thumbnail" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Right: Product Specifications & Commerce Panel -->
            <div class="product-detail-info">
                
                <div class="product-meta-row">
                    <span class="product-card-category">{{ $product->category?->name ?? 'Culinary Arts' }}</span>
                    <span class="product-sku-tag tabular">SKU: {{ $product->sku }}</span>
                </div>

                <h1 class="detail-title">{{ $product->name }}</h1>

                <div class="detail-specs-bar">
                    <div class="detail-rating-wrap">
                        <span class="stars-gold">★★★★★</span>
                        <span class="detail-rating-text tabular"><strong>{{ number_format($product->rating, 1) }}</strong> ({{ $product->review_count }} {{ app()->getLocale() === 'ar' ? 'تقييم موثق' : 'reviews' }})</span>
                    </div>
                    <span>·</span>
                    <span>{{ app()->getLocale() === 'ar' ? 'الماركة:' : 'Brand:' }} <strong>{{ $product->brand }}</strong></span>
                    <span>·</span>
                    <span>{{ app()->getLocale() === 'ar' ? 'المادة:' : 'Material:' }} <strong>{{ $product->material }}</strong></span>
                </div>

                <!-- Price Row -->
                <div class="detail-price-box">
                    <span class="detail-price-curr tabular">EGP {{ number_format($product->effective_price, 2) }}</span>
                    @if($product->is_on_sale)
                        <span class="product-price-old tabular">EGP {{ number_format($product->price, 2) }}</span>
                        <span class="discount-pill">{{ app()->getLocale() === 'ar' ? 'وفر' : 'Save' }} EGP {{ number_format($product->price - $product->sale_price, 0) }}</span>
                    @endif
                </div>

                <p class="detail-description">
                    {{ $product->description }}
                </p>

                <!-- Stock Indicator -->
                <div class="quick-view-stock-badge" style="margin-bottom: 1.5rem;">
                    <span class="stock-dot" style="background-color: {{ $product->stock > 0 ? '#10b981' : '#ef4444' }};"></span>
                    <span>
                        @if($product->stock > 10)
                            {{ app()->getLocale() === 'ar' ? 'متوفر في المخزن — جاهز للشحن السريع خلال ٢٤-٤٨ ساعة' : 'In Stock — Ready for Express Dispatch in Egypt' }}
                        @elseif($product->stock > 0)
                            {{ app()->getLocale() === 'ar' ? "تبقى {$product->stock} قطع فقط في المخزن" : "Only {$product->stock} units left in stock" }}
                        @else
                            {{ app()->getLocale() === 'ar' ? 'نفد من المخزن حالياً' : 'Currently Out of Stock' }}
                        @endif
                    </span>
                </div>

                <!-- Technical Specs Table -->
                @if(!empty($product->specs) && is_array($product->specs))
                    <div class="detail-specs-table-wrap">
                        <h4 class="specs-table-title">{{ app()->getLocale() === 'ar' ? 'المواصفات الفنية' : 'Technical Specifications' }}</h4>
                        <table class="specs-table">
                            <tbody>
                                @foreach($product->specs as $spec)
                                    <tr>
                                        <td class="spec-key">{{ app()->getLocale() === 'ar' ? ($spec['key_ar'] ?? $spec['key_en']) : ($spec['key_en'] ?? $spec['key_ar']) }}</td>
                                        <td class="spec-val tabular">{{ app()->getLocale() === 'ar' ? ($spec['val_ar'] ?? $spec['val_en']) : ($spec['val_en'] ?? $spec['val_ar']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <!-- Actions: Counter + Add to Bag + Wishlist (or Admin Manage) -->
                @php
                    $isAdmin = auth()->check() && auth()->user()->hasRole('admin');
                @endphp

                @if($isAdmin)
                    <div class="detail-actions-row" style="margin-top: 1.5rem; margin-bottom: 2rem;">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary btn-lg" style="flex: 1; height: 52px;">
                            <span>⚡ {{ app()->getLocale() === 'ar' ? 'تعديل هذا المنتج في لوحة الإدارة' : 'Edit Product in Admin Portal' }}</span>
                        </a>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-lg" style="height: 52px;">
                            <span>{{ app()->getLocale() === 'ar' ? 'إدارة الكتالوج' : 'All Products' }}</span>
                        </a>
                    </div>
                @elseif(auth()->check())
                    <div class="detail-actions-row">
                        <div class="qty-counter-box" style="height: 52px;">
                            <button type="button" class="qty-btn" id="page-qty-dec">−</button>
                            <span class="qty-num" id="page-qty-val">1</span>
                            <button type="button" class="qty-btn" id="page-qty-inc">+</button>
                        </div>

                        <button type="button" class="btn btn-primary btn-lg add-cart-btn" data-id="{{ $product->id }}" id="page-add-cart-btn" style="flex: 1; height: 52px;" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                            <span>{{ app()->getLocale() === 'ar' ? 'أضف إلى حقيبة التسوق' : 'Add to Shopping Bag' }}</span>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                        </button>

                        <button type="button" class="btn-icon card-wishlist-toggle" data-id="{{ $product->id }}" aria-label="Save to Wishlist" style="width: 52px; height: 52px; flex-shrink: 0;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                        </button>
                    </div>
                @else
                    <div class="detail-guest-box" style="margin-top: 1.5rem; padding: 1.25rem 1.5rem; background: var(--surface-2); border: 1px solid var(--border-subtle); border-radius: var(--radius-md);">
                        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                            <span style="color: var(--gold); font-size: 1.15rem;">✦</span>
                            <h4 style="margin: 0; font-size: 1rem; font-weight: 600; color: var(--ink);">
                                {{ app()->getLocale() === 'ar' ? 'تسجيل الدخول مطلوب للشراء والمفضلة' : 'Sign in to Purchase & Save' }}
                            </h4>
                        </div>
                        <p style="margin: 0 0 1rem 0; font-size: 0.875rem; color: var(--ink-2); line-height: 1.5;">
                            {{ app()->getLocale() === 'ar' ? 'حقيبة التسوق وقائمة المفضلة متاحة حصرياً للأعضاء المسجلين. يرجى تسجيل الدخول أو إنشاء حساب جديد لمتابعة الشراء.' : 'Shopping bag and wishlist features are exclusive to registered clients. Please sign in or create an account to purchase.' }}
                        </p>
                        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                            <a href="{{ loc_route('login') }}" class="btn btn-primary btn-md" style="flex: 1; height: 46px;">
                                <span>{{ app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Sign In to Purchase' }}</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                            </a>
                            <a href="{{ loc_route('register') }}" class="btn btn-secondary btn-md" style="height: 46px;">
                                <span>{{ app()->getLocale() === 'ar' ? 'إنشاء حساب جديد' : 'Create Account' }}</span>
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Trust Guarantees Row -->
                <div class="detail-trust-row">
                    <div class="trust-pill">
                        <span>🔒</span>
                        <span>{{ app()->getLocale() === 'ar' ? 'منتج أصلي ١٠٠٪' : '100% Genuine Certified' }}</span>
                    </div>
                    <div class="trust-pill">
                        <span>🚚</span>
                        <span>{{ app()->getLocale() === 'ar' ? 'شحن سريع لجميع المحافظات' : 'Express Delivery across Egypt' }}</span>
                    </div>
                    <div class="trust-pill">
                        <span>✦</span>
                        <span>{{ app()->getLocale() === 'ar' ? 'إرجاع مجاني لمدة ٣٠ يوماً' : '30-Day Hassle-Free Returns' }}</span>
                    </div>
                </div>

            </div>

        </div>

        <!-- Related Products Section -->
        @if($relatedProducts->isNotEmpty())
            <div class="related-section" style="margin-top: 6rem;">
                <div class="section-header">
                    <span class="section-label">{{ app()->getLocale() === 'ar' ? 'قطع مكملة' : 'Curated Complements' }}</span>
                    <h2 class="section-title">
                        <span>{{ app()->getLocale() === 'ar' ? 'منتجات ذات ' : 'Related ' }}</span>
                        <em>{{ app()->getLocale() === 'ar' ? 'صلة' : 'Creations' }}</em>
                    </h2>
                </div>

                <div class="plp-products-grid grid-cols-3">
                    @foreach($relatedProducts as $rp)
                        <x-product-card :product="$rp" />
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
