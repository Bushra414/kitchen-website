@extends('layouts.app')

@section('title', "{$product->name} — Ebadah Company")
@section('meta_description', Str::limit(strip_tags($product->description), 155))

@section('content')
    <div class="product-detail-page section">
        <div class="container">

            <!-- Breadcrumb -->
            <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                <ol class="breadcrumb-list">
                    <li><a href="{{ loc_route('home') }}"
                            class="breadcrumb-link">{{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home' }}</a></li>
                    <li class="breadcrumb-separator">/</li>
                    <li><a href="{{ loc_route('products.index') }}"
                            class="breadcrumb-link">{{ app()->getLocale() === 'ar' ? 'المنتجات' : 'Products' }}</a></li>
                    @if ($product->category)
                        <li class="breadcrumb-separator">/</li>
                        <li><a href="{{ loc_route('products.index', ['cat' => $product->category->slug]) }}"
                                class="breadcrumb-link">{{ $product->category->name }}</a></li>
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
                        <img id="detail-main-image" src="{{ $product->image_url }}" alt="{{ $product->name }}"
                            class="gallery-active-img" fetchpriority="high">
                        @if ($product->is_on_sale)
                            <span class="badge badge-sale detail-badge">-{{ $product->discount_percentage }}%</span>
                        @endif
                    </div>

                    @php $galleryImages = $product->gallery ?: [$product->image_url]; @endphp
                    @if (count($galleryImages) > 1)
                        <div class="gallery-thumbs-row">
                            @foreach ($galleryImages as $thumb)
                                <button type="button" class="gallery-thumb-btn {{ $loop->first ? 'active' : '' }}"
                                    onclick="document.getElementById('detail-main-image').src = '{{ $thumb }}'; document.querySelectorAll('.gallery-thumb-btn').forEach(b => b.classList.remove('active')); this.classList.add('active');">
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
                    </div>

                    <h1 class="detail-title">{{ $product->name }}</h1>

                    <!-- Instant Star Rating Control Directly Underneath Product Name -->
                    <div class="product-detail-rating-row">
                        <div class="instant-rating-inline instant-rating-lg" id="detail-instant-rating"
                            data-product-id="{{ $product->id }}"
                            data-current-rating="{{ $userReview ? $userReview->rating : 0 }}"
                            data-is-auth="{{ auth()->check() ? '1' : '0' }}">
                            <div class="instant-stars-group" role="group"
                                aria-label="{{ app()->getLocale() === 'ar' ? 'تقييم المنتج' : 'Rate Product' }}">
                                @for ($s = 1; $s <= 5; $s++)
                                    <button type="button"
                                        class="instant-star-btn {{ $userReview && $userReview->rating >= $s ? 'is-active' : '' }}"
                                        data-star="{{ $s }}"
                                        aria-label="{{ $s }} {{ app()->getLocale() === 'ar' ? 'نجوم' : 'stars' }}"
                                        title="{{ $s }} {{ app()->getLocale() === 'ar' ? 'نجوم' : 'stars' }}">
                                        ★
                                    </button>
                                @endfor
                            </div>
                            <div class="instant-rating-meta">
                                @if (auth()->check())
                                    <span class="instant-rating-feedback">
                                        @if ($userReview)
                                            <span
                                                class="rating-text-active">{{ app()->getLocale() === 'ar' ? 'تقييمك:' : 'Your Rating:' }}
                                                <strong
                                                    class="rating-num tabular">{{ $userReview->rating }}★</strong></span>
                                        @else
                                            <span
                                                class="rating-text-prompt">{{ app()->getLocale() === 'ar' ? 'انقر على النجوم للتقييم فوراً' : 'Click a star to rate' }}</span>
                                        @endif
                                    </span>
                                @else
                                    <a href="{{ loc_route('login') }}" class="rating-guest-prompt"
                                        style="text-decoration: none; font-size: 0.8125rem; color: var(--gold); font-weight: 500;">
                                        {{ app()->getLocale() === 'ar' ? 'سجل دخولك للتقييم' : 'Sign in to rate' }}
                                    </a>
                                @endif

                                <span class="detail-rating-aggregate">
                                    <span class="rating-divider">·</span>
                                    <a href="#reviews" class="detail-reviews-link"
                                        style="color: var(--ink-2); text-decoration: none;">
                                        <strong class="tabular"
                                            id="detail-avg-rating">{{ number_format($product->rating, 1) }}</strong>
                                        <span style="color: #f59e0b;">★</span>
                                        <span class="tabular" id="detail-review-count">({{ $product->review_count }}
                                            {{ app()->getLocale() === 'ar' ? 'تقييم' : 'reviews' }})</span>
                                    </a>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="detail-specs-bar" style="margin-top: 0.25rem;">
                        <span>{{ app()->getLocale() === 'ar' ? 'الماركة:' : 'Brand:' }}
                            <strong>{{ $product->brand }}</strong></span>
                        <span>·</span>
                        <span>{{ app()->getLocale() === 'ar' ? 'المادة:' : 'Material:' }}
                            <strong>{{ $product->material }}</strong></span>
                    </div>

                    <!-- Price Row -->
                    <div class="detail-price-box" style="display: flex; align-items: baseline; gap: 0.75rem; flex-wrap: wrap;">
                        <span class="detail-price-curr tabular">EGP
                            {{ number_format($product->effective_price, 2) }}</span>
                        @if ($product->is_on_sale)
                            <span class="detail-price-old tabular" style="text-decoration: line-through; color: var(--ink-3); font-size: 1.125rem;">
                                EGP {{ number_format($product->sale_price, 2) }}
                            </span>
                            <span class="badge badge-sale tabular" style="font-size: 0.8125rem;">
                                -{{ $product->discount_percentage }}%
                            </span>
                        @endif
                    </div>

                    <p class="detail-description">
                        {{ $product->description }}
                    </p>

                    <!-- Stock Indicator -->
                    <div class="quick-view-stock-badge" style="margin-bottom: 1.5rem;">
                        <span class="stock-dot"
                            style="background-color: {{ $product->stock > 0 ? '#10b981' : '#ef4444' }};"></span>
                        <span>
                            @if ($product->stock > 10)
                                {{ app()->getLocale() === 'ar' ? 'متوفر في المخزن — جاهز للشحن السريع خلال ٢٤-٤٨ ساعة' : 'In Stock — Ready for Express Dispatch in Egypt' }}
                            @elseif($product->stock > 0)
                                {{ app()->getLocale() === 'ar' ? "تبقى {$product->stock} قطع فقط في المخزن" : "Only {$product->stock} units left in stock" }}
                            @else
                                {{ app()->getLocale() === 'ar' ? 'نفد من المخزن حالياً' : 'Currently Out of Stock' }}
                            @endif
                        </span>
                    </div>

                    <!-- Technical Specs Table -->
                    @if (!empty($product->specs) && (is_array($product->specs) || is_iterable($product->specs)))
                        <div class="detail-specs-table-wrap">
                            <h4 class="specs-table-title">
                                {{ app()->getLocale() === 'ar' ? 'المواصفات الفنية' : 'Technical Specifications' }}</h4>
                            <table class="specs-table">
                                <tbody>
                                    @foreach ($product->specs as $specKey => $specVal)
                                        @php
                                            $isAr = app()->getLocale() === 'ar';
                                            if (is_array($specVal)) {
                                                $keyName = $isAr
                                                    ? $specVal['key_ar'] ??
                                                        ($specVal['key_en'] ??
                                                            ($specVal['key'] ?? (is_string($specKey) ? $specKey : '')))
                                                    : $specVal['key_en'] ??
                                                        ($specVal['key_ar'] ??
                                                            ($specVal['key'] ?? (is_string($specKey) ? $specKey : '')));
                                                $valueName = $isAr
                                                    ? $specVal['val_ar'] ??
                                                        ($specVal['val_en'] ??
                                                            ($specVal['val'] ?? ($specVal['value'] ?? '')))
                                                    : $specVal['val_en'] ??
                                                        ($specVal['val_ar'] ??
                                                            ($specVal['val'] ?? ($specVal['value'] ?? '')));
                                            } else {
                                                $keyName = is_string($specKey) ? $specKey : '';
                                                $valueName = (string) $specVal;
                                            }
                                        @endphp
                                        @if ($keyName !== '' || $valueName !== '')
                                            <tr>
                                                @if ($keyName !== '')
                                                    <td class="spec-key">{{ $keyName }}</td>
                                                    <td class="spec-val tabular">{{ $valueName }}</td>
                                                @else
                                                    <td class="spec-val tabular" colspan="2">{{ $valueName }}</td>
                                                @endif
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <!-- Actions: Counter + Add to Bag + Wishlist (or Admin Manage) -->
                    @php
                        $isAdmin = auth()->check() && auth()->user()->isAdmin();
                    @endphp

                    @if ($isAdmin)
                        <div class="detail-actions-row" style="margin-top: 1.5rem; margin-bottom: 2rem;">
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary btn-lg"
                                style="flex: 1; height: 52px;">
                                <span>⚡
                                    {{ app()->getLocale() === 'ar' ? 'تعديل هذا المنتج في لوحة الإدارة' : 'Edit Product in Admin Portal' }}</span>
                            </a>
                            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-lg"
                                style="height: 52px;">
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

                            <button type="button" class="btn btn-primary btn-lg add-cart-btn"
                                data-id="{{ $product->id }}" id="page-add-cart-btn" style="flex: 1; height: 52px;"
                                {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                <span>{{ app()->getLocale() === 'ar' ? 'أضف إلى حقيبة التسوق' : 'Add to Shopping Bag' }}</span>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12h14m-7-7 7 7-7 7" />
                                </svg>
                            </button>

                            <button type="button" class="btn-icon card-wishlist-toggle" data-id="{{ $product->id }}"
                                aria-label="Save to Wishlist" style="width: 52px; height: 52px; flex-shrink: 0;">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.5">
                                    <path
                                        d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                </svg>
                            </button>
                        </div>
                    @else
                        <div class="detail-guest-box"
                            style="margin-top: 1.5rem; padding: 1.25rem 1.5rem; background: var(--surface-2); border: 1px solid var(--border-subtle); border-radius: var(--radius-md);">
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
                                <a href="{{ loc_route('login') }}" class="btn btn-primary btn-md"
                                    style="flex: 1; height: 46px;">
                                    <span>{{ app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Sign In to Purchase' }}</span>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M5 12h14m-7-7 7 7-7 7" />
                                    </svg>
                                </a>
                                <a href="{{ loc_route('register') }}" class="btn btn-secondary btn-md"
                                    style="height: 46px;">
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

            <!-- Reviews & Customer Ratings Section -->
            <section id="reviews" class="product-reviews-section" style="margin-top: 5rem; scroll-margin-top: 5rem;">
                <div class="section-header" style="text-align: start; margin-bottom: 2.5rem;">
                    <span
                        class="section-label">{{ app()->getLocale() === 'ar' ? 'آراء وتقييمات العملاء' : 'Client Reviews & Ratings' }}</span>
                    <h2 class="section-title">
                        <span>{{ app()->getLocale() === 'ar' ? 'تجارب ' : 'Customer ' }}</span>
                        <em>{{ app()->getLocale() === 'ar' ? 'المشترين والعملاء' : 'Experiences' }}</em>
                    </h2>
                </div>

                @if (session('review_success'))
                    <div class="alert alert-success"
                        style="margin-bottom: 2rem; padding: 1rem 1.25rem; border-radius: var(--radius-md); background: oklch(68% 0.14 75 / 0.15); border: 1px solid var(--gold); color: var(--ink); font-size: 0.9375rem; display: flex; align-items: center; gap: 0.75rem;">
                        <span style="font-size: 1.25rem; color: var(--gold);">✓</span>
                        <span>{{ session('review_success') }}</span>
                    </div>
                @endif

                <div class="reviews-layout-grid">

                    <!-- Left: Overall Rating & Breakdown Card + Submission Form -->
                    <div class="reviews-sidebar-col">

                        <!-- Overall Rating Card -->
                        <div class="reviews-summary-card">
                            <div class="reviews-score-block">
                                <div class="reviews-big-score tabular">{{ number_format($product->rating, 1) }}</div>
                                <div class="reviews-stars-summary">
                                    <div class="stars-gold" style="font-size: 1.25rem; letter-spacing: 2px;">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <span
                                                style="color: {{ $i <= round($product->rating) ? '#f59e0b' : 'var(--border)' }};">★</span>
                                        @endfor
                                    </div>
                                    <div class="reviews-total-subtext">
                                        {{ app()->getLocale() === 'ar' ? "بناءً على {$product->review_count} تقييم" : "Based on {$product->review_count} ratings" }}
                                    </div>
                                </div>
                            </div>

                            <!-- Rating Breakdown Bars -->
                            <div class="reviews-breakdown-list">
                                @foreach ($ratingBreakdown as $star => $stat)
                                    <div class="breakdown-row">
                                        <div class="breakdown-label tabular">
                                            <span>{{ $star }}</span>
                                            <span style="color: #f59e0b;">★</span>
                                        </div>
                                        <div class="breakdown-bar-track">
                                            <div class="breakdown-bar-fill" style="width: {{ $stat['percentage'] }}%;">
                                            </div>
                                        </div>
                                        <div class="breakdown-count tabular">
                                            {{ $stat['count'] }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Write or Edit Review Form Card -->
                        <div class="review-form-card" id="write-review-box">
                            @if (auth()->check())
                                <div
                                    style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.85rem; flex-wrap: wrap; gap: 0.5rem;">
                                    <h4 style="margin: 0; font-size: 1.05rem; font-weight: 600; color: var(--ink);">
                                        {{ app()->getLocale() === 'ar' ? 'تقييمك لهذا المنتج' : 'Your Product Rating' }}
                                    </h4>
                                    @if ($hasPurchased)
                                        <span class="badge badge-verified" style="font-size: 0.75rem;">
                                            ✓ {{ app()->getLocale() === 'ar' ? 'مشترٍ موثق' : 'Verified Buyer' }}
                                        </span>
                                    @endif
                                </div>

                                <div
                                    style="background: var(--surface-2); padding: 1.25rem; border-radius: var(--radius-md); margin-bottom: 1.25rem; border: 1px solid var(--border-subtle);">
                                    <div class="instant-rating-inline instant-rating-lg"
                                        data-product-id="{{ $product->id }}"
                                        data-current-rating="{{ $userReview ? $userReview->rating : 0 }}"
                                        data-is-auth="1">
                                        <div class="instant-stars-group" role="group"
                                            aria-label="{{ app()->getLocale() === 'ar' ? 'تقييم المنتج' : 'Rate Product' }}">
                                            @for ($s = 1; $s <= 5; $s++)
                                                <button type="button"
                                                    class="instant-star-btn {{ $userReview && $userReview->rating >= $s ? 'is-active' : '' }}"
                                                    data-star="{{ $s }}"
                                                    aria-label="{{ $s }} {{ app()->getLocale() === 'ar' ? 'نجوم' : 'stars' }}"
                                                    title="{{ $s }} {{ app()->getLocale() === 'ar' ? 'نجوم' : 'stars' }}">
                                                    ★
                                                </button>
                                            @endfor
                                        </div>
                                        <span class="instant-rating-feedback">
                                            @if ($userReview)
                                                <span
                                                    class="rating-text-active">{{ app()->getLocale() === 'ar' ? 'تقييمك المسجل:' : 'Your Rating:' }}
                                                    <strong
                                                        class="rating-num tabular">{{ $userReview->rating }}★</strong></span>
                                            @else
                                                <span
                                                    class="rating-text-prompt">{{ app()->getLocale() === 'ar' ? 'انقر على أي نجمة للتقييم فوراً' : 'Click any star to rate instantly' }}</span>
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                <!-- Optional Written Review Details -->
                                <details class="review-optional-details"
                                    style="border-top: 1px dashed var(--border); padding-top: 1rem;">
                                    <summary
                                        style="cursor: pointer; font-size: 0.875rem; color: var(--gold); font-weight: 600; user-select: none;">
                                        ✍
                                        {{ app()->getLocale() === 'ar' ? 'إضافة تعليق كتابي تفصيلي (اختياري)' : 'Add optional written review' }}
                                    </summary>
                                    <form method="POST" action="{{ loc_route('reviews.store', $product->id) }}"
                                        style="margin-top: 1rem;">
                                        @csrf
                                        <input type="hidden" name="rating" id="bottom-rating-value"
                                            value="{{ $userReview ? $userReview->rating : 5 }}">

                                        <div class="form-group" style="margin-bottom: 0.85rem;">
                                            <label class="form-label"
                                                for="detail_review_title">{{ app()->getLocale() === 'ar' ? 'عنوان الرأي' : 'Headline' }}</label>
                                            <input type="text" id="detail_review_title" name="title"
                                                value="{{ old('title', $userReview?->title) }}" class="form-input"
                                                placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: جودة استثنائية وأداء مبهر' : 'e.g. Masterful quality and performance' }}">
                                        </div>

                                        <div class="form-group" style="margin-bottom: 1rem;">
                                            <label class="form-label"
                                                for="detail_review_comment">{{ app()->getLocale() === 'ar' ? 'تعليقك وتجربتك بالتفصيل' : 'Written Notes' }}</label>
                                            <textarea id="detail_review_comment" name="comment" rows="3" class="form-input"
                                                placeholder="{{ app()->getLocale() === 'ar' ? 'شاركنا تفاصيل تجربتك مع هذا المنتج...' : 'Share what you liked about this item...' }}">{{ old('comment', $userReview?->comment) }}</textarea>
                                        </div>

                                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                            @if ($userReview)
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    <span>{{ app()->getLocale() === 'ar' ? 'حفظ التعليق' : 'Save Notes' }}</span>
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    <span>{{ app()->getLocale() === 'ar' ? 'إرسال الرأي' : 'Submit Review' }}</span>
                                                </button>
                                            @endif
                                        </div>
                                    </form>
                                </details>
                            @else
                                <!-- Guest Box -->
                                <div style="text-align: center; padding: 1.5rem 1rem;">
                                    <div style="font-size: 2rem; color: var(--gold); margin-bottom: 0.5rem;">✦</div>
                                    <h4
                                        style="font-size: 1.05rem; font-weight: 600; color: var(--ink); margin-bottom: 0.5rem;">
                                        {{ app()->getLocale() === 'ar' ? 'هل جربت هذا المنتج؟' : 'Have you tried this product?' }}
                                    </h4>
                                    <p
                                        style="font-size: 0.875rem; color: var(--ink-2); line-height: 1.5; margin-bottom: 1.25rem;">
                                        {{ app()->getLocale() === 'ar' ? 'سجّل دخولك لمشاركة تقييمك من ١ إلى ٥ نجوم فوراً.' : 'Sign in to submit your 1 to 5 star rating instantly.' }}
                                    </p>
                                    <a href="{{ loc_route('login') }}" class="btn btn-primary btn-md"
                                        style="width: 100%; height: 44px;">
                                        <span>{{ app()->getLocale() === 'ar' ? 'تسجيل الدخول للتقييم' : 'Sign In to Rate' }}</span>
                                    </a>
                                </div>
                            @endif
                        </div>

                    </div>

                    <!-- Right: Individual Customer Reviews List -->
                    <div class="reviews-list-col">
                        <div class="reviews-list-header">
                            <h3 style="font-size: 1.25rem; font-weight: 600; color: var(--ink); margin: 0;">
                                {{ app()->getLocale() === 'ar' ? 'آراء المشترين' : 'Customer Reviews' }}
                                <span style="font-size: 0.9375rem; color: var(--ink-3); font-weight: 400;"
                                    class="tabular">({{ $product->reviews->count() }})</span>
                            </h3>
                        </div>

                        <div class="reviews-feed">
                            @forelse($product->reviews as $rev)
                                <div
                                    class="review-item-card {{ auth()->check() && $rev->user_id === auth()->id() ? 'is-own-review' : '' }}">
                                    <div class="review-item-header">
                                        <div class="review-user-info">
                                            <div class="review-avatar">
                                                {{ strtoupper(mb_substr($rev->user?->name ?? 'Client', 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="review-user-name">
                                                    {{ $rev->user?->name ?? (app()->getLocale() === 'ar' ? 'عميل' : 'Verified Client') }}
                                                    @if (auth()->check() && $rev->user_id === auth()->id())
                                                        <span
                                                            class="badge badge-own-review">{{ app()->getLocale() === 'ar' ? 'تقييمك' : 'You' }}</span>
                                                    @endif
                                                </div>
                                                <div class="review-date tabular">
                                                    {{ $rev->created_at->format('M d, Y') }} ·
                                                    {{ $rev->created_at->diffForHumans() }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="review-rating-badge">
                                            <div class="stars-gold" style="font-size: 0.9375rem;">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <span
                                                        style="color: {{ $i <= $rev->rating ? '#f59e0b' : 'var(--border)' }};">★</span>
                                                @endfor
                                            </div>
                                            @if ($rev->is_verified_purchase)
                                                <span class="badge badge-verified" style="margin-top: 0.25rem;">
                                                    ✓
                                                    {{ app()->getLocale() === 'ar' ? 'مشترٍ موثق' : 'Verified Purchase' }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    @if ($rev->title)
                                        <h4 class="review-title">{{ $rev->title }}</h4>
                                    @endif

                                    @if ($rev->comment)
                                        <p class="review-body">{{ $rev->comment }}</p>
                                    @endif
                                </div>
                            @empty
                                <div class="reviews-empty-state">
                                    <div style="font-size: 2.5rem; margin-bottom: 0.75rem; color: var(--gold);">✦</div>
                                    <h4
                                        style="font-size: 1.125rem; font-weight: 600; color: var(--ink); margin-bottom: 0.5rem;">
                                        {{ app()->getLocale() === 'ar' ? 'لا توجد تقييمات لهذا المنتج بعد' : 'No Reviews Yet' }}
                                    </h4>
                                    <p
                                        style="font-size: 0.9375rem; color: var(--ink-2); max-width: 400px; margin: 0 auto 1.5rem auto; line-height: 1.5;">
                                        {{ app()->getLocale() === 'ar' ? 'كن أول من يشارك تجربته مع هذا المنتج ويمنحه تقييماً!' : 'Be the first to share your thoughts and rate this culinary piece.' }}
                                    </p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </section>

            <!-- Related Products Section -->
            @if ($relatedProducts->isNotEmpty())
                <div class="related-section" style="margin-top: 6rem;">
                    <div class="section-header">
                        <span
                            class="section-label">{{ app()->getLocale() === 'ar' ? 'قطع مكملة' : 'Curated Complements' }}</span>
                        <h2 class="section-title">
                            <span>{{ app()->getLocale() === 'ar' ? 'منتجات ذات ' : 'Related ' }}</span>
                            <em>{{ app()->getLocale() === 'ar' ? 'صلة' : 'Creations' }}</em>
                        </h2>
                    </div>

                    <div class="plp-products-grid grid-cols-3">
                        @foreach ($relatedProducts as $rp)
                            <x-product-card :product="$rp" />
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>

    <!-- Star Picker Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function setupStarPicker(containerId, inputId) {
                const container = document.getElementById(containerId);
                const input = document.getElementById(inputId);
                if (!container || !input) return;

                const btns = container.querySelectorAll('.star-pick-btn');

                function updateStars(val) {
                    btns.forEach(btn => {
                        const bVal = parseInt(btn.dataset.val, 10);
                        if (bVal <= val) {
                            btn.classList.add('active');
                        } else {
                            btn.classList.remove('active');
                        }
                    });
                }

                btns.forEach(btn => {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        const val = parseInt(this.dataset.val, 10);
                        input.value = val;
                        updateStars(val);
                    });

                    btn.addEventListener('mouseenter', function() {
                        const val = parseInt(this.dataset.val, 10);
                        updateStars(val);
                    });
                });

                container.addEventListener('mouseleave', function() {
                    updateStars(parseInt(input.value, 10) || 5);
                });
            }

            setupStarPicker('create-star-picker', 'create-rating-value');
            setupStarPicker('edit-star-picker', 'edit-rating-value');
        });
    </script>
@endsection
