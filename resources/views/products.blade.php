@extends('layouts.app')

@section('title',
    app()->getLocale() === 'ar'
    ? 'أدوات المطبخ والإكسسوارات — شركة عباده للأجهزة الكهربائية'
    : 'Kitchenware & Kitchen
    Accessories — Ebadah Company')
@section('body_class', 'plp-page')

@section('content')

    <div class="plp-main">
        <div class="container">

            <!-- 1. BREADCRUMB -->
            <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                <ol class="breadcrumb-list">
                    <li><a href="{{ loc_route('home') }}"
                            class="breadcrumb-link">{{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home' }}</a></li>
                    <li class="breadcrumb-separator">/</li>
                    <li class="breadcrumb-current" aria-current="page">
                        {{ app()->getLocale() === 'ar' ? 'أدوات المطبخ والإكسسوارات' : 'Kitchenware & Kitchen Accessories' }}
                    </li>
                </ol>
            </nav>

            <!-- 2. CATEGORY INTRODUCTION -->
            <section class="category-hero" aria-label="Category Overview">
                <div class="category-hero-content">
                    <div class="category-title-row">
                        <h1 class="category-main-title">
                            {{ app()->getLocale() === 'ar' ? 'أدوات المطبخ والإكسسوارات' : 'Kitchenware & Kitchen Accessories' }}
                        </h1>
                        <span class="category-count-pill" id="total-count-badge">{{ $products->total() }}
                            {{ app()->getLocale() === 'ar' ? 'منتج' : 'Products' }}</span>
                    </div>
                    <p class="category-hero-desc">
                        {{ app()->getLocale() === 'ar'
                            ? 'استكشف تشكيلتنا المختارة من أواني الطهي الاحترافية، برطمانات حفظ الأطعمة من زجاج البوروسيليكات، أدوات التحضير المريحة، قوالب الخَبز، وحلول تنظيم أسطح المطبخ العصرية.'
                            : 'Explore our curated selection of professional-grade cookware, artisanal food storage jars, ergonomic prep utensils, high-performance baking molds, and clever countertop organizing solutions.' }}
                    </p>
                </div>
            </section>

            <!-- 3. KITCHEN SUBCATEGORY SELECTOR -->
            <section class="subcategories-section" aria-label="Subcategory filter">
                <div class="subcategories-track" id="subcategory-track" role="tablist" data-lenis-prevent>
                    <!-- All Items Pill -->
                    <a href="{{ loc_route('products.index') }}"
                        class="subcategory-pill {{ !request('cat') ? 'active' : '' }}" role="tab">
                        <div class="subcat-img-box">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <rect width="7" height="7" x="3" y="3" rx="1" />
                                <rect width="7" height="7" x="14" y="3" rx="1" />
                                <rect width="7" height="7" x="14" y="14" rx="1" />
                                <rect width="7" height="7" x="3" y="14" rx="1" />
                            </svg>
                        </div>
                        <div class="subcat-text">
                            <span class="subcat-name">{{ app()->getLocale() === 'ar' ? 'جميع القطع' : 'All Items' }}</span>
                            <span class="subcat-count">{{ $totalProductsCount }}</span>
                        </div>
                    </a>

                    <!-- Category Pills -->
                    @foreach ($categories as $c)
                        <a href="{{ loc_route('products.index', ['cat' => $c->slug]) }}"
                            class="subcategory-pill {{ request('cat') === $c->slug ? 'active' : '' }}" role="tab">
                            <div class="subcat-img-box">
                                <img src="{{ $c->image ?? 'https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=150&q=80' }}"
                                    alt="{{ $c->name }}" loading="lazy">
                            </div>
                            <div class="subcat-text">
                                <span class="subcat-name">{{ $c->name }}</span>
                                <span class="subcat-count">{{ $c->products_count }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>

            <!-- 4. CONTROLS BAR -->
            <div class="catalog-controls-bar">
                <div class="controls-left">
                    <!-- Mobile Filter Drawer Trigger -->
                    <button type="button" class="btn btn-secondary filter-drawer-trigger-btn" id="mobile-filter-open-btn"
                        aria-label="Open filter sidebar">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <line x1="21" x2="14" y1="4" y2="4" />
                            <line x1="10" x2="3" y1="4" y2="4" />
                            <line x1="21" x2="12" y1="12" y2="12" />
                            <line x1="8" x2="3" y1="12" y2="12" />
                            <line x1="21" x2="16" y1="20" y2="20" />
                            <line x1="12" x2="3" y1="20" y2="20" />
                            <line x1="14" x2="14" y1="2" y2="6" />
                            <line x1="8" x2="8" y1="10" y2="14" />
                            <line x1="16" x2="16" y1="18" y2="22" />
                        </svg>
                        <span>{{ app()->getLocale() === 'ar' ? 'تصفية النتائج' : 'Filters' }}</span>
                        <span class="filter-count-badge" id="active-filters-count" style="display: none;">0</span>
                    </button>

                    <!-- Product Count Summary -->
                    <span class="product-results-summary" id="product-results-summary">
                        {{ app()->getLocale() === 'ar' ? 'عرض' : 'Showing' }} <strong
                            id="visible-count-label">{{ $products->count() }}</strong>
                        {{ app()->getLocale() === 'ar' ? "من إجمالي {$products->total()} منتج" : "of {$products->total()} products" }}
                    </span>
                </div>

                <div class="controls-right">
                    <!-- Grid Density Switcher (Desktop) -->
                    <div class="density-switcher" aria-label="Grid layout density">
                        <button type="button" class="density-btn active" data-grid="3" title="3 columns grid"
                            aria-label="3 columns">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <rect x="3" y="3" width="5" height="18" rx="1" />
                                <rect x="10" y="3" width="5" height="18" rx="1" />
                                <rect x="17" y="3" width="5" height="18" rx="1" />
                            </svg>
                        </button>
                        <button type="button" class="density-btn" data-grid="2" title="2 wide columns grid"
                            aria-label="2 columns">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <rect x="3" y="3" width="8" height="18" rx="1" />
                                <rect x="13" y="3" width="8" height="18" rx="1" />
                            </svg>
                        </button>
                    </div>

                    <!-- Sorting Dropdown -->
                    <form method="GET" action="{{ loc_route('products.index') }}" id="sort-form"
                        class="sort-select-wrapper">
                        @foreach (request()->except(['sort', 'page']) as $k => $v)
                            @if (is_array($v))
                                @foreach ($v as $subV)
                                    <input type="hidden" name="{{ $k }}[]" value="{{ $subV }}">
                                @endforeach
                            @else
                                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                            @endif
                        @endforeach
                        <label for="catalog-sort-select"
                            class="sort-label">{{ app()->getLocale() === 'ar' ? 'ترتيب حسب:' : 'Sort By:' }}</label>
                        <div class="custom-select-box">
                            <select name="sort" id="catalog-sort-select" class="sort-select"
                                onchange="this.form.submit()">
                                <option value="relevance" {{ request('sort') === 'relevance' ? 'selected' : '' }}>
                                    {{ app()->getLocale() === 'ar' ? 'الملاءمة (المميز)' : 'Relevance (Featured)' }}
                                </option>
                                <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>
                                    {{ app()->getLocale() === 'ar' ? 'الأحدث وصولاً' : 'Newest Arrivals' }}</option>
                                <option value="price-asc" {{ request('sort') === 'price-asc' ? 'selected' : '' }}>
                                    {{ app()->getLocale() === 'ar' ? 'السعر: من الأقل للأعلى' : 'Price: Low to High' }}
                                </option>
                                <option value="price-desc" {{ request('sort') === 'price-desc' ? 'selected' : '' }}>
                                    {{ app()->getLocale() === 'ar' ? 'السعر: من الأعلى للأقل' : 'Price: High to Low' }}
                                </option>
                                <option value="rating" {{ request('sort') === 'rating' ? 'selected' : '' }}>
                                    {{ app()->getLocale() === 'ar' ? 'الأعلى تقييماً' : 'Highest Rated' }}</option>
                                <option value="discount" {{ request('sort') === 'discount' ? 'selected' : '' }}>
                                    {{ app()->getLocale() === 'ar' ? 'أكبر نسبة خصم %' : 'Biggest Discount %' }}</option>
                            </select>
                            <svg class="select-chevron" width="14" height="14" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </div>
                    </form>
                </div>
            </div>

            <!-- 5. MAIN CATALOG LAYOUT (STICKY SIDEBAR + PRODUCTS GRID) -->
            <div class="catalog-layout">

                <!-- Desktop Sticky Filter Sidebar -->
                <aside class="desktop-filter-sidebar" id="desktop-filter-sidebar" aria-label="Product filters">
                    <form method="GET" action="{{ loc_route('products.index') }}" id="sidebar-filter-form"
                        class="sidebar-sticky-inner" data-lenis-prevent>

                        <div class="sidebar-header">
                            <h3 class="sidebar-title">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <line x1="21" x2="14" y1="4" y2="4" />
                                    <line x1="10" x2="3" y1="4" y2="4" />
                                    <line x1="21" x2="12" y1="12" y2="12" />
                                    <line x1="8" x2="3" y1="12" y2="12" />
                                    <line x1="21" x2="16" y1="20" y2="20" />
                                    <line x1="12" x2="3" y1="20" y2="20" />
                                    <line x1="14" x2="14" y1="2" y2="6" />
                                    <line x1="8" x2="8" y1="10" y2="14" />
                                    <line x1="16" x2="16" y1="18" y2="22" />
                                </svg>
                                <span>{{ app()->getLocale() === 'ar' ? 'تصفية النتائج' : 'Refine Selection' }}</span>
                            </h3>
                            <a href="{{ loc_route('products.index') }}"
                                class="reset-filters-link">{{ app()->getLocale() === 'ar' ? 'إعادة ضبط' : 'Reset All' }}</a>
                        </div>

                        <!-- Filter 1: Category -->
                        <div class="filter-group">
                            <h4 class="filter-group-title">
                                {{ app()->getLocale() === 'ar' ? 'فئة المنتج' : 'Product Category' }}</h4>
                            <div class="filter-options-list">
                                @foreach ($categories as $c)
                                    <label class="filter-checkbox-label">
                                        <input type="radio" name="cat" value="{{ $c->slug }}"
                                            class="filter-input" {{ request('cat') === $c->slug ? 'checked' : '' }}
                                            onchange="this.form.submit()">
                                        <span class="custom-radio"></span>
                                        <span class="filter-opt-name">{{ $c->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Filter 2: Primary Material -->
                        <div class="filter-group">
                            <h4 class="filter-group-title">
                                {{ app()->getLocale() === 'ar' ? 'المادة الأساسية' : 'Primary Material' }}</h4>
                            <div class="filter-options-list">
                                @php
                                    $materials = [
                                        'Cast Iron',
                                        'Stainless Steel',
                                        'Bamboo & Wood',
                                        'Ceramic & Stoneware',
                                        'Borosilicate Glass',
                                        'Silicone',
                                        'Carbon Steel',
                                        'Plastic & Acrylic',
                                    ];
                                    $selectedMaterials = (array) request('material', []);
                                @endphp
                                @foreach ($materials as $mat)
                                    <label class="filter-checkbox-label">
                                        <input type="checkbox" name="material[]" value="{{ $mat }}"
                                            class="filter-input" {{ in_array($mat, $selectedMaterials) ? 'checked' : '' }}
                                            onchange="this.form.submit()">
                                        <span class="custom-checkbox"></span>
                                        <span class="filter-opt-name">{{ $mat }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Filter 3: Price Range -->
                        <div class="filter-group">
                            <h4 class="filter-group-title">
                                {{ app()->getLocale() === 'ar' ? 'نطاق السعر (ج.م)' : 'Price Range (EGP)' }}</h4>
                            <div class="price-inputs-row">
                                <div class="price-input-box">
                                    <span class="currency-prefix">EGP</span>
                                    <input type="number" name="min_price" value="{{ request('min_price') }}"
                                        placeholder="0" min="0" class="price-field" aria-label="Min price">
                                </div>
                                <span style="color: var(--ink-3);">–</span>
                                <div class="price-input-box">
                                    <span class="currency-prefix">EGP</span>
                                    <input type="number" name="max_price" value="{{ request('max_price') }}"
                                        placeholder="15000" min="0" class="price-field" aria-label="Max price">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-secondary btn-sm"
                                style="width: 100%; margin-top: 0.75rem;">{{ app()->getLocale() === 'ar' ? 'تطبيق السعر' : 'Apply Price' }}</button>
                        </div>

                        <!-- Filter 4: Offers & Stock -->
                        <div class="filter-group">
                            <h4 class="filter-group-title">
                                {{ app()->getLocale() === 'ar' ? 'التوفر والعروض' : 'Offers & Stock' }}</h4>
                            <div class="filter-options-list">
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="sale" value="1" class="filter-input"
                                        {{ request()->boolean('sale') ? 'checked' : '' }} onchange="this.form.submit()">
                                    <span class="custom-checkbox"></span>
                                    <span
                                        class="filter-opt-name">{{ app()->getLocale() === 'ar' ? 'القطع المخفضة فقط %' : 'On Sale Items Only %' }}</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="in_stock" value="1" class="filter-input"
                                        {{ request()->boolean('in_stock') ? 'checked' : '' }}
                                        onchange="this.form.submit()">
                                    <span class="custom-checkbox"></span>
                                    <span
                                        class="filter-opt-name">{{ app()->getLocale() === 'ar' ? 'المتوفر في المخزن فقط' : 'In Stock Only' }}</span>
                                </label>
                            </div>
                        </div>

                    </form>
                </aside>

                <!-- Main Products Grid Area -->
                <div class="catalog-grid-area">
                    <div class="plp-products-grid grid-cols-3" id="products-grid" role="region" aria-live="polite">
                        <x-product-grid-items :products="$products" />
                    </div>

                    <!-- Pagination -->
                    @if ($products->hasPages())
                        <div class="catalog-pagination-wrapper">
                            {{ $products->links() }}
                        </div>
                    @endif
                </div>

            </div>

        </div>
    </div>

    <!-- Mobile Filter Slide-in Sheet -->
    <div id="mobile-filter-backdrop" class="modal-backdrop" aria-hidden="true">
        <aside class="mobile-filter-drawer" role="dialog" aria-modal="true" aria-label="Filter products">
            <div class="mobile-filter-header">
                <h3 style="font-size: 1.25rem; font-weight: 600;">
                    {{ app()->getLocale() === 'ar' ? 'تصفية المنتجات' : 'Filter Catalog' }}</h3>
                <button class="btn-icon" id="mobile-filter-close-btn" aria-label="Close filters">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="mobile-filter-body" id="mobile-filter-body" data-lenis-prevent>
                <!-- Cloned via JS for seamless sync -->
            </div>
        </aside>
    </div>

@endsection
