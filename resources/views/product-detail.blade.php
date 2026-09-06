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
                        <span class="product-sku-tag tabular">SKU: {{ $product->sku }}</span>
                    </div>

                    <h1 class="detail-title">{{ $product->name }}</h1>

                    <div class="detail-specs-bar">
                        <a href="#reviews" class="detail-rating-wrap" style="text-decoration: none; color: inherit; display: inline-flex; align-items: center; gap: 0.35rem;">
                            <span class="stars-gold">
                                @for($i = 1; $i <= 5; $i++)
                                    <span style="color: {{ $i <= round($product->rating) ? '#f59e0b' : 'var(--border)' }};">★</span>
                                @endfor
                            </span>
                            <span class="detail-rating-text tabular">
                                <strong>{{ number_format($product->rating, 1) }}</strong>
                                ({{ $product->review_count }} {{ app()->getLocale() === 'ar' ? 'تقييم' : 'reviews' }})
                            </span>
                        </a>
                        <span>·</span>
                        <span>{{ app()->getLocale() === 'ar' ? 'الماركة:' : 'Brand:' }}
                            <strong>{{ $product->brand }}</strong></span>
                        <span>·</span>
                        <span>{{ app()->getLocale() === 'ar' ? 'المادة:' : 'Material:' }}
                            <strong>{{ $product->material }}</strong></span>
                    </div>

                    <!-- Price Row -->
                    <div class="detail-price-box">
                        <span class="detail-price-curr tabular">EGP
                            {{ number_format($product->effective_price, 2) }}</span>
                        @if ($product->is_on_sale)
                            <span class="product-price-old tabular">EGP {{ number_format($product->price, 2) }}</span>
                            <span class="discount-pill">{{ app()->getLocale() === 'ar' ? 'وفر' : 'Save' }} EGP
                                {{ number_format($product->price - $product->sale_price, 0) }}</span>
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
                    @if (!empty($product->specs) && is_array($product->specs))
                        <div class="detail-specs-table-wrap">
                            <h4 class="specs-table-title">
                                {{ app()->getLocale() === 'ar' ? 'المواصفات الفنية' : 'Technical Specifications' }}</h4>
                            <table class="specs-table">
                                <tbody>
                                    @foreach ($product->specs as $spec)
                                        <tr>
                                            <td class="spec-key">
                                                {{ app()->getLocale() === 'ar' ? $spec['key_ar'] ?? $spec['key_en'] : $spec['key_en'] ?? $spec['key_ar'] }}
                                            </td>
                                            <td class="spec-val tabular">
                                                {{ app()->getLocale() === 'ar' ? $spec['val_ar'] ?? $spec['val_en'] : $spec['val_en'] ?? $spec['val_ar'] }}
                                            </td>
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
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14m-7-7 7 7-7 7" />
                                </svg>
                            </button>

                            <button type="button" class="btn-icon card-wishlist-toggle" data-id="{{ $product->id }}"
                                aria-label="Save to Wishlist" style="width: 52px; height: 52px; flex-shrink: 0;">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5">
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
                    <span class="section-label">{{ app()->getLocale() === 'ar' ? 'آراء وتقييمات العملاء' : 'Client Reviews & Ratings' }}</span>
                    <h2 class="section-title">
                        <span>{{ app()->getLocale() === 'ar' ? 'تجارب ' : 'Customer ' }}</span>
                        <em>{{ app()->getLocale() === 'ar' ? 'المشترين والعملاء' : 'Experiences' }}</em>
                    </h2>
                </div>

                @if(session('review_success'))
                    <div class="alert alert-success" style="margin-bottom: 2rem; padding: 1rem 1.25rem; border-radius: var(--radius-md); background: oklch(68% 0.14 75 / 0.15); border: 1px solid var(--gold); color: var(--ink); font-size: 0.9375rem; display: flex; align-items: center; gap: 0.75rem;">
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
                                        @for($i = 1; $i <= 5; $i++)
                                            <span style="color: {{ $i <= round($product->rating) ? '#f59e0b' : 'var(--border)' }};">★</span>
                                        @endfor
                                    </div>
                                    <div class="reviews-total-subtext">
                                        {{ app()->getLocale() === 'ar' ? "بناءً على {$product->review_count} تقييم" : "Based on {$product->review_count} ratings" }}
                                    </div>
                                </div>
                            </div>

                            <!-- Rating Breakdown Bars -->
                            <div class="reviews-breakdown-list">
                                @foreach($ratingBreakdown as $star => $stat)
                                    <div class="breakdown-row">
                                        <div class="breakdown-label tabular">
                                            <span>{{ $star }}</span>
                                            <span style="color: #f59e0b;">★</span>
                                        </div>
                                        <div class="breakdown-bar-track">
                                            <div class="breakdown-bar-fill" style="width: {{ $stat['percentage'] }}%;"></div>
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
                            @if(auth()->check())
                                @if($userReview)
                                    <!-- User Already Reviewed State -->
                                    <div class="user-existing-review-box">
                                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 0.5rem; margin-bottom: 0.75rem;">
                                            <div>
                                                <div style="font-size: 0.8125rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--gold);">
                                                    {{ app()->getLocale() === 'ar' ? 'تقييمك السابق' : 'Your Rating' }}
                                                </div>
                                                <div class="stars-gold" style="font-size: 1.125rem; margin-top: 0.25rem;">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <span style="color: {{ $i <= $userReview->rating ? '#f59e0b' : 'var(--border)' }};">★</span>
                                                    @endfor
                                                </div>
                                            </div>
                                            @if($userReview->is_verified_purchase)
                                                <span class="badge badge-verified">
                                                    ✓ {{ app()->getLocale() === 'ar' ? 'مشترٍ موثق' : 'Verified Purchase' }}
                                                </span>
                                            @endif
                                        </div>

                                        @if($userReview->title)
                                            <div style="font-weight: 600; font-size: 0.9375rem; color: var(--ink); margin-bottom: 0.35rem;">
                                                {{ $userReview->title }}
                                            </div>
                                        @endif
                                        @if($userReview->comment)
                                            <p style="font-size: 0.875rem; color: var(--ink-2); line-height: 1.5; margin: 0 0 1rem 0;">
                                                {{ $userReview->comment }}
                                            </p>
                                        @endif

                                        <div style="display: flex; gap: 0.75rem; align-items: center; border-top: 1px solid var(--border-subtle); padding-top: 0.75rem;">
                                            <button type="button" class="btn btn-secondary btn-sm" onclick="document.getElementById('edit-review-form-wrap').style.display = document.getElementById('edit-review-form-wrap').style.display === 'none' ? 'block' : 'none';">
                                                <span>{{ app()->getLocale() === 'ar' ? 'تعديل تقييمك' : 'Edit Your Review' }}</span>
                                            </button>

                                            <form method="POST" action="{{ loc_route('reviews.destroy', $userReview->id) }}" onsubmit="return confirm('{{ app()->getLocale() === 'ar' ? 'هل أنت متأكد من رغبتك في حذف هذا التقييم؟' : 'Are you sure you want to delete this review?' }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-ghost btn-sm" style="color: #ef4444;">
                                                    <span>{{ app()->getLocale() === 'ar' ? 'حذف' : 'Delete' }}</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <!-- Hidden Edit Form Wrapper -->
                                    <div id="edit-review-form-wrap" style="display: none; margin-top: 1.25rem; padding-top: 1.25rem; border-top: 1px dashed var(--border);">
                                        <h4 style="font-size: 1rem; font-weight: 600; color: var(--ink); margin-bottom: 1rem;">
                                            {{ app()->getLocale() === 'ar' ? 'تعديل التقييم والرأي' : 'Update Your Review' }}
                                        </h4>
                                        <form method="POST" action="{{ loc_route('reviews.update', $userReview->id) }}" class="review-submission-form">
                                            @csrf
                                            @method('PATCH')

                                            <div class="form-group" style="margin-bottom: 1.25rem;">
                                                <label class="form-label">
                                                    {{ app()->getLocale() === 'ar' ? 'تقييمك (من ١ إلى ٥ نجوم)' : 'Your Rating (1 to 5 Stars)' }}
                                                    <span style="color: #ef4444;">*</span>
                                                </label>
                                                <div class="interactive-star-picker" id="edit-star-picker">
                                                    <input type="hidden" name="rating" id="edit-rating-value" value="{{ old('rating', $userReview->rating) }}" required>
                                                    @for($s = 1; $s <= 5; $s++)
                                                        <button type="button" class="star-pick-btn {{ $s <= old('rating', $userReview->rating) ? 'active' : '' }}" data-val="{{ $s }}" aria-label="{{ $s }} stars">★</button>
                                                    @endfor
                                                </div>
                                            </div>

                                            <div class="form-group" style="margin-bottom: 1rem;">
                                                <label class="form-label" for="edit_review_title">
                                                    {{ app()->getLocale() === 'ar' ? 'عنوان الرأي (اختياري)' : 'Headline (Optional)' }}
                                                </label>
                                                <input type="text" id="edit_review_title" name="title" value="{{ old('title', $userReview->title) }}" class="form-input" placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: أداء مذهل وجودة استثنائية' : 'e.g. Exceptional precision and craftsmanship' }}">
                                            </div>

                                            <div class="form-group" style="margin-bottom: 1.25rem;">
                                                <label class="form-label" for="edit_review_comment">
                                                    {{ app()->getLocale() === 'ar' ? 'رأيك وتجربتك بالتفصيل (اختياري)' : 'Written Review (Optional)' }}
                                                </label>
                                                <textarea id="edit_review_comment" name="comment" rows="3" class="form-input" placeholder="{{ app()->getLocale() === 'ar' ? 'شاركنا بتجربتك مع هذا المنتج...' : 'Share what you liked or how it performed...' }}">{{ old('comment', $userReview->comment) }}</textarea>
                                            </div>

                                            <div style="display: flex; gap: 0.75rem;">
                                                <button type="submit" class="btn btn-primary btn-md" style="flex: 1;">
                                                    <span>{{ app()->getLocale() === 'ar' ? 'حفظ التعديلات' : 'Save Changes' }}</span>
                                                </button>
                                                <button type="button" class="btn btn-secondary btn-md" onclick="document.getElementById('edit-review-form-wrap').style.display = 'none';">
                                                    <span>{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}</span>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                @else
                                    <!-- New Review Form -->
                                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                                        <h4 style="margin: 0; font-size: 1.05rem; font-weight: 600; color: var(--ink);">
                                            {{ app()->getLocale() === 'ar' ? 'شاركنا برأيك وتقييمك' : 'Rate this Product' }}
                                        </h4>
                                        @if($hasPurchased)
                                            <span class="badge badge-verified" style="font-size: 0.75rem;">
                                                ✓ {{ app()->getLocale() === 'ar' ? 'مشترٍ موثق' : 'Verified Buyer' }}
                                            </span>
                                        @endif
                                    </div>

                                    <form method="POST" action="{{ loc_route('reviews.store', $product->id) }}" class="review-submission-form">
                                        @csrf
                                        <div class="form-group" style="margin-bottom: 1.25rem;">
                                            <label class="form-label">
                                                {{ app()->getLocale() === 'ar' ? 'اختر تقييمك' : 'Select Rating' }}
                                                <span style="color: #ef4444;">*</span>
                                            </label>
                                            <div class="interactive-star-picker" id="create-star-picker">
                                                <input type="hidden" name="rating" id="create-rating-value" value="{{ old('rating', 5) }}" required>
                                                @for($s = 1; $s <= 5; $s++)
                                                    <button type="button" class="star-pick-btn {{ $s <= old('rating', 5) ? 'active' : '' }}" data-val="{{ $s }}" aria-label="{{ $s }} stars">★</button>
                                                @endfor
                                            </div>
                                        </div>

                                        <div class="form-group" style="margin-bottom: 1rem;">
                                            <label class="form-label" for="new_review_title">
                                                {{ app()->getLocale() === 'ar' ? 'عنوان التقييم (اختياري)' : 'Headline (Optional)' }}
                                            </label>
                                            <input type="text" id="new_review_title" name="title" value="{{ old('title') }}" class="form-input" placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: أداء ممتاز وجودة راقية' : 'e.g. Masterful quality and balance' }}">
                                        </div>

                                        <div class="form-group" style="margin-bottom: 1.25rem;">
                                            <label class="form-label" for="new_review_comment">
                                                {{ app()->getLocale() === 'ar' ? 'تعليقك وتجربتك (اختياري)' : 'Your Review (Optional)' }}
                                            </label>
                                            <textarea id="new_review_comment" name="comment" rows="3" class="form-input" placeholder="{{ app()->getLocale() === 'ar' ? 'اكتب رأيك الصادق لمساعدة الآخرين...' : 'Share details of your experience with this creation...' }}">{{ old('comment') }}</textarea>
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-md" style="width: 100%; height: 46px;">
                                            <span>{{ app()->getLocale() === 'ar' ? 'إرسال التقييم' : 'Submit Review' }}</span>
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M5 12h14m-7-7 7 7-7 7" />
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            @else
                                <!-- Guest Box -->
                                <div style="text-align: center; padding: 1.5rem 1rem;">
                                    <div style="font-size: 2rem; color: var(--gold); margin-bottom: 0.5rem;">✦</div>
                                    <h4 style="font-size: 1.05rem; font-weight: 600; color: var(--ink); margin-bottom: 0.5rem;">
                                        {{ app()->getLocale() === 'ar' ? 'هل جربت هذا المنتج؟' : 'Have you tried this product?' }}
                                    </h4>
                                    <p style="font-size: 0.875rem; color: var(--ink-2); line-height: 1.5; margin-bottom: 1.25rem;">
                                        {{ app()->getLocale() === 'ar' ? 'سجّل دخولك لمشاركة رأيك وتجربتك وتقييم المنتج من ١ إلى ٥ نجوم.' : 'Sign in to share your experience and submit your 1 to 5 star rating.' }}
                                    </p>
                                    <a href="{{ loc_route('login') }}" class="btn btn-primary btn-md" style="width: 100%; height: 44px;">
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
                                <span style="font-size: 0.9375rem; color: var(--ink-3); font-weight: 400;" class="tabular">({{ $product->reviews->count() }})</span>
                            </h3>
                        </div>

                        <div class="reviews-feed">
                            @forelse($product->reviews as $rev)
                                <div class="review-item-card {{ auth()->check() && $rev->user_id === auth()->id() ? 'is-own-review' : '' }}">
                                    <div class="review-item-header">
                                        <div class="review-user-info">
                                            <div class="review-avatar">
                                                {{ strtoupper(mb_substr($rev->user?->name ?? 'Client', 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="review-user-name">
                                                    {{ $rev->user?->name ?? (app()->getLocale() === 'ar' ? 'عميل' : 'Verified Client') }}
                                                    @if(auth()->check() && $rev->user_id === auth()->id())
                                                        <span class="badge badge-own-review">{{ app()->getLocale() === 'ar' ? 'تقييمك' : 'You' }}</span>
                                                    @endif
                                                </div>
                                                <div class="review-date tabular">
                                                    {{ $rev->created_at->format('M d, Y') }} · {{ $rev->created_at->diffForHumans() }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="review-rating-badge">
                                            <div class="stars-gold" style="font-size: 0.9375rem;">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <span style="color: {{ $i <= $rev->rating ? '#f59e0b' : 'var(--border)' }};">★</span>
                                                @endfor
                                            </div>
                                            @if($rev->is_verified_purchase)
                                                <span class="badge badge-verified" style="margin-top: 0.25rem;">
                                                    ✓ {{ app()->getLocale() === 'ar' ? 'مشترٍ موثق' : 'Verified Purchase' }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    @if($rev->title)
                                        <h4 class="review-title">{{ $rev->title }}</h4>
                                    @endif

                                    @if($rev->comment)
                                        <p class="review-body">{{ $rev->comment }}</p>
                                    @endif
                                </div>
                            @empty
                                <div class="reviews-empty-state">
                                    <div style="font-size: 2.5rem; margin-bottom: 0.75rem; color: var(--gold);">✦</div>
                                    <h4 style="font-size: 1.125rem; font-weight: 600; color: var(--ink); margin-bottom: 0.5rem;">
                                        {{ app()->getLocale() === 'ar' ? 'لا توجد تقييمات لهذا المنتج بعد' : 'No Reviews Yet' }}
                                    </h4>
                                    <p style="font-size: 0.9375rem; color: var(--ink-2); max-width: 400px; margin: 0 auto 1.5rem auto; line-height: 1.5;">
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
