@extends('layouts.app')

@php
    $isArabic = app()->getLocale() === 'ar';
    $pageTitle = $q !== ''
        ? ($isArabic ? "نتائج البحث عن \"{$q}\" — شركة عباده" : "Search Results for \"{$q}\" — Ebada Company")
        : ($isArabic ? "البحث في المنتجات — شركة عباده" : "Search Culinary Collection — Ebada Company");
@endphp

@section('title', $pageTitle)
@section('body_class', 'search-results-page plp-page')

@section('content')

    <div class="plp-main search-main-wrapper">
        <div class="container">

            <!-- 1. BREADCRUMB -->
            <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                <ol class="breadcrumb-list">
                    <li>
                        <a href="{{ loc_route('home') }}" class="breadcrumb-link">{{ $isArabic ? 'الرئيسية' : 'Home' }}</a>
                    </li>
                    <li class="breadcrumb-separator">/</li>
                    <li>
                        <a href="{{ loc_route('search') }}" class="breadcrumb-link">{{ $isArabic ? 'البحث' : 'Search' }}</a>
                    </li>
                    @if($q !== '')
                        <li class="breadcrumb-separator">/</li>
                        <li class="breadcrumb-current" aria-current="page">"{{ $q }}"</li>
                    @endif
                </ol>
            </nav>

            <!-- 2. SEARCH HERO & INPUT SECTION -->
            <section class="search-hero-section" aria-label="Search Bar">
                <div class="search-hero-inner">
                    <form method="GET" action="{{ loc_route('search') }}" class="search-page-form" id="search-page-form">
                        <div class="search-hero-input-wrap">
                            <svg class="search-hero-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.35-4.35" />
                            </svg>
                            <input
                                type="text"
                                name="q"
                                value="{{ $q }}"
                                class="search-hero-input"
                                id="search-page-input"
                                placeholder="{{ $isArabic ? 'ابحث عن أواني الطهي، السكاكين، الزجاج، أدوات المطبخ...' : 'Search cookware, knives, storage jars, kitchenware...' }}"
                                autocomplete="off"
                                autofocus
                            >
                            @if($q !== '')
                                <a href="{{ loc_route('search') }}" class="search-hero-clear-btn" title="{{ $isArabic ? 'مسح البحث' : 'Clear search' }}" aria-label="Clear">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M18 6 6 18M6 6l12 12" />
                                    </svg>
                                </a>
                            @endif
                            <button type="submit" class="btn btn-primary search-hero-submit-btn">
                                <span>{{ $isArabic ? 'بحث' : 'Search' }}</span>
                            </button>
                        </div>
                    </form>

                    <!-- Popular / Quick Search Pills -->
                    <div class="search-quick-tags-wrap">
                        <span class="search-quick-tags-label">{{ $isArabic ? 'الأكثر بحثاً:' : 'Popular searches:' }}</span>
                        <div class="search-quick-tags-list">
                            @foreach($popularSearches as $tag)
                                <a href="{{ loc_route('search', ['q' => $tag['q']]) }}" class="search-tag-pill {{ $q === $tag['q'] ? 'active' : '' }}">
                                    {{ $isArabic ? $tag['ar'] : $tag['en'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <!-- 3. CONTROLS & METRICS BAR -->
            <div class="catalog-controls-bar search-controls-bar">
                <div class="controls-left">
                    <!-- Mobile Filter Trigger -->
                    <button type="button" class="btn btn-secondary filter-drawer-trigger-btn" id="mobile-filter-open-btn" aria-label="Open filter sidebar">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="21" x2="14" y1="4" y2="4"/><line x1="10" x2="3" y1="4" y2="4"/><line x1="21" x2="12" y1="12" y2="12"/><line x1="8" x2="3" y1="12" y2="12"/><line x1="21" x2="16" y1="20" y2="20"/><line x1="12" x2="3" y1="20" y2="20"/><line x1="14" x2="14" y1="2" y2="6"/><line x1="8" x2="8" y1="10" y2="14"/><line x1="16" x2="16" y1="18" y2="22"/></svg>
                        <span>{{ $isArabic ? 'تصفية النتائج' : 'Filters' }}</span>
                        @php
                            $activeFiltersCount = 0;
                            if (request('cat')) $activeFiltersCount++;
                            if (request('material')) $activeFiltersCount += count((array)request('material'));
                            if (request('brand')) $activeFiltersCount += count((array)request('brand'));
                            if (request('min_price') || request('max_price')) $activeFiltersCount++;
                            if (request()->boolean('sale')) $activeFiltersCount++;
                            if (request()->boolean('in_stock')) $activeFiltersCount++;
                            if (request('rating')) $activeFiltersCount++;
                        @endphp
                        @if($activeFiltersCount > 0)
                            <span class="filter-count-badge" style="display: inline-flex;">{{ $activeFiltersCount }}</span>
                        @endif
                    </button>

                    <!-- Results Summary Metric -->
                    <div class="search-results-summary-box">
                        @if($q !== '')
                            <span class="product-results-summary">
                                {{ $isArabic ? 'تم العثور على' : 'Found' }}
                                <strong class="search-count-highlight">{{ $products->total() }}</strong>
                                {{ $isArabic ? 'نتيجة بحث عن' : 'results for' }}
                                <span class="search-term-badge">"{{ $q }}"</span>
                            </span>
                        @else
                            <span class="product-results-summary">
                                {{ $isArabic ? 'عرض' : 'Showing' }}
                                <strong class="search-count-highlight">{{ $products->total() }}</strong>
                                {{ $isArabic ? 'منتج من أجهزة وأدوات المطبخ' : 'kitchen items' }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="controls-right">
                    <!-- Grid Density Switcher -->
                    <div class="density-switcher" aria-label="Grid layout density">
                        <button type="button" class="density-btn active" data-grid="3" title="3 columns grid" aria-label="3 columns">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="3" width="5" height="18" rx="1"/><rect x="10" y="3" width="5" height="18" rx="1"/><rect x="17" y="3" width="5" height="18" rx="1"/></svg>
                        </button>
                        <button type="button" class="density-btn" data-grid="2" title="2 wide columns grid" aria-label="2 columns">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="3" width="8" height="18" rx="1"/><rect x="13" y="3" width="8" height="18" rx="1"/></svg>
                        </button>
                    </div>

                    <!-- Sorting Dropdown -->
                    <form method="GET" action="{{ loc_route('search') }}" id="search-sort-form" class="sort-select-wrapper">
                        @foreach(request()->except(['sort', 'page']) as $k => $v)
                            @if(is_array($v))
                                @foreach($v as $subV)
                                    <input type="hidden" name="{{ $k }}[]" value="{{ $subV }}">
                                @endforeach
                            @else
                                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                            @endif
                        @endforeach
                        <label for="search-sort-select" class="sort-label">{{ $isArabic ? 'ترتيب حسب:' : 'Sort By:' }}</label>
                        <div class="custom-select-box">
                            <select name="sort" id="search-sort-select" class="sort-select" onchange="this.form.submit()">
                                <option value="relevance" {{ request('sort') === 'relevance' ? 'selected' : '' }}>{{ $isArabic ? 'الملاءمة (المميز)' : 'Relevance (Featured)' }}</option>
                                <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>{{ $isArabic ? 'الأحدث وصولاً' : 'Newest Arrivals' }}</option>
                                <option value="price-asc" {{ request('sort') === 'price-asc' ? 'selected' : '' }}>{{ $isArabic ? 'السعر: من الأقل للأعلى' : 'Price: Low to High' }}</option>
                                <option value="price-desc" {{ request('sort') === 'price-desc' ? 'selected' : '' }}>{{ $isArabic ? 'السعر: من الأعلى للأقل' : 'Price: High to Low' }}</option>
                                <option value="rating" {{ request('sort') === 'rating' ? 'selected' : '' }}>{{ $isArabic ? 'الأعلى تقييماً' : 'Highest Rated' }}</option>
                                <option value="discount" {{ request('sort') === 'discount' ? 'selected' : '' }}>{{ $isArabic ? 'أكبر نسبة خصم %' : 'Biggest Discount %' }}</option>
                            </select>
                            <svg class="select-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                        </div>
                    </form>
                </div>
            </div>

            <!-- 4. ACTIVE APPLIED FILTER PILLS (IF ANY) -->
            @if($activeFiltersCount > 0)
                <div class="active-filter-chips-bar">
                    <span class="active-filter-chips-label">{{ $isArabic ? 'الفلاتر المطبقة:' : 'Active filters:' }}</span>
                    <div class="active-filter-chips-list">
                        @if(request('cat'))
                            @php
                                $matchedCat = $categories->firstWhere('slug', request('cat'));
                            @endphp
                            <a href="{{ loc_route('search', request()->except(['cat', 'page'])) }}" class="filter-chip">
                                <span>{{ $matchedCat?->name ?? request('cat') }}</span>
                                <span class="chip-remove">&times;</span>
                            </a>
                        @endif

                        @if(request('material'))
                            @foreach((array)request('material') as $mat)
                                <a href="{{ loc_route('search', array_merge(request()->except('page'), ['material' => array_diff((array)request('material'), [$mat])])) }}" class="filter-chip">
                                    <span>{{ $mat }}</span>
                                    <span class="chip-remove">&times;</span>
                                </a>
                            @endforeach
                        @endif

                        @if(request('min_price') || request('max_price'))
                            <a href="{{ loc_route('search', request()->except(['min_price', 'max_price', 'page'])) }}" class="filter-chip">
                                <span>EGP {{ request('min_price', 0) }} – {{ request('max_price', '∞') }}</span>
                                <span class="chip-remove">&times;</span>
                            </a>
                        @endif

                        @if(request()->boolean('sale'))
                            <a href="{{ loc_route('search', request()->except(['sale', 'page'])) }}" class="filter-chip">
                                <span>{{ $isArabic ? 'عروض التخفيضات' : 'On Sale' }}</span>
                                <span class="chip-remove">&times;</span>
                            </a>
                        @endif

                        @if(request()->boolean('in_stock'))
                            <a href="{{ loc_route('search', request()->except(['in_stock', 'page'])) }}" class="filter-chip">
                                <span>{{ $isArabic ? 'متوفر بالمخزن' : 'In Stock' }}</span>
                                <span class="chip-remove">&times;</span>
                            </a>
                        @endif

                        <a href="{{ loc_route('search', ['q' => $q]) }}" class="filter-chip filter-chip-clear-all">
                            {{ $isArabic ? 'إزالة جميع الفلاتر' : 'Clear all' }}
                        </a>
                    </div>
                </div>
            @endif

            <!-- 5. MAIN CATALOG & RESULTS LAYOUT -->
            <div class="catalog-layout">

                <!-- Desktop Sticky Filter Sidebar -->
                <aside class="desktop-filter-sidebar" id="desktop-filter-sidebar" aria-label="Search filters">
                    <form method="GET" action="{{ loc_route('search') }}" id="sidebar-filter-form" class="sidebar-sticky-inner" data-lenis-prevent>
                        <!-- Keep Query across filter submissions -->
                        <input type="hidden" name="q" value="{{ $q }}">
                        @if(request('sort'))
                            <input type="hidden" name="sort" value="{{ request('sort') }}">
                        @endif

                        <div class="sidebar-header">
                            <h3 class="sidebar-title">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="21" x2="14" y1="4" y2="4"/><line x1="10" x2="3" y1="4" y2="4"/><line x1="21" x2="12" y1="12" y2="12"/><line x1="8" x2="3" y1="12" y2="12"/><line x1="21" x2="16" y1="20" y2="20"/><line x1="12" x2="3" y1="20" y2="20"/><line x1="14" x2="14" y1="2" y2="6"/><line x1="8" x2="8" y1="10" y2="14"/><line x1="16" x2="16" y1="18" y2="22"/></svg>
                                <span>{{ $isArabic ? 'تصفية النتائج' : 'Refine Results' }}</span>
                            </h3>
                            <a href="{{ loc_route('search', ['q' => $q]) }}" class="reset-filters-link">{{ $isArabic ? 'إعادة ضبط' : 'Reset All' }}</a>
                        </div>

                        <!-- Filter 1: Category -->
                        <div class="filter-group">
                            <h4 class="filter-group-title">{{ $isArabic ? 'فئة المنتج' : 'Product Category' }}</h4>
                            <div class="filter-options-list">
                                <label class="filter-checkbox-label">
                                    <input type="radio" name="cat" value="" class="filter-input" {{ !request('cat') ? 'checked' : '' }} onchange="this.form.submit()">
                                    <span class="custom-radio"></span>
                                    <span class="filter-opt-name">{{ $isArabic ? 'جميع الفئات' : 'All Categories' }}</span>
                                    <span class="filter-opt-count">({{ $totalCatalogCount }})</span>
                                </label>
                                @foreach($categories as $c)
                                    <label class="filter-checkbox-label">
                                        <input type="radio" name="cat" value="{{ $c->slug }}" class="filter-input" {{ request('cat') === $c->slug ? 'checked' : '' }} onchange="this.form.submit()">
                                        <span class="custom-radio"></span>
                                        <span class="filter-opt-name">{{ $c->name }}</span>
                                        <span class="filter-opt-count">({{ $c->products_count }})</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Filter 2: Primary Material -->
                        <div class="filter-group">
                            <h4 class="filter-group-title">{{ $isArabic ? 'المادة الأساسية' : 'Primary Material' }}</h4>
                            <div class="filter-options-list">
                                @php
                                    $materialsList = [
                                        'Cast Iron' => ['en' => 'Cast Iron', 'ar' => 'حديد زهر'],
                                        'Stainless Steel' => ['en' => 'Stainless Steel', 'ar' => 'استانلس ستيل'],
                                        'Granite' => ['en' => 'Granite & Nonstick', 'ar' => 'جرانيت وسيراميك'],
                                        'Borosilicate Glass' => ['en' => 'Borosilicate Glass', 'ar' => 'زجاج بوروسيليكات'],
                                        'Bamboo & Wood' => ['en' => 'Bamboo & Wood', 'ar' => 'بامبو وخشب طبيعي'],
                                        'Silicone' => ['en' => 'Silicone', 'ar' => 'سيليكون حراري'],
                                    ];
                                    $selectedMaterials = (array)request('material', []);
                                @endphp
                                @foreach($materialsList as $matKey => $matNames)
                                    <label class="filter-checkbox-label">
                                        <input type="checkbox" name="material[]" value="{{ $matKey }}" class="filter-input" {{ in_array($matKey, $selectedMaterials) ? 'checked' : '' }} onchange="this.form.submit()">
                                        <span class="custom-checkbox"></span>
                                        <span class="filter-opt-name">{{ $isArabic ? $matNames['ar'] : $matNames['en'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Filter 3: Price Range -->
                        <div class="filter-group">
                            <h4 class="filter-group-title">{{ $isArabic ? 'نطاق السعر (ج.م)' : 'Price Range (EGP)' }}</h4>
                            <div class="price-inputs-row">
                                <div class="price-input-box">
                                    <span class="currency-prefix">EGP</span>
                                    <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="0" min="0" class="price-field" aria-label="Min price">
                                </div>
                                <span style="color: var(--ink-3);">–</span>
                                <div class="price-input-box">
                                    <span class="currency-prefix">EGP</span>
                                    <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="15000" min="0" class="price-field" aria-label="Max price">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-secondary btn-sm" style="width: 100%; margin-top: 0.75rem;">{{ $isArabic ? 'تطبيق السعر' : 'Apply Price' }}</button>
                        </div>

                        <!-- Filter 4: Offers & Stock -->
                        <div class="filter-group">
                            <h4 class="filter-group-title">{{ $isArabic ? 'التوفر والعروض' : 'Offers & Stock' }}</h4>
                            <div class="filter-options-list">
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="sale" value="1" class="filter-input" {{ request()->boolean('sale') ? 'checked' : '' }} onchange="this.form.submit()">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name">{{ $isArabic ? 'القطع المخفضة فقط %' : 'On Sale Items Only %' }}</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="in_stock" value="1" class="filter-input" {{ request()->boolean('in_stock') ? 'checked' : '' }} onchange="this.form.submit()">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name">{{ $isArabic ? 'المتوفر في المخزن فقط' : 'In Stock Only' }}</span>
                                </label>
                            </div>
                        </div>

                    </form>
                </aside>

                <!-- Main Products Grid Area -->
                <div class="catalog-grid-area">
                    @if($products->count() > 0)
                        <div class="plp-products-grid grid-cols-3" id="products-grid" role="region" aria-live="polite">
                            @foreach($products as $product)
                                <x-product-card :product="$product" />
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($products->hasPages())
                            <div class="catalog-pagination-wrapper">
                                {{ $products->links() }}
                            </div>
                        @endif
                    @else
                        <!-- LUXURY EMPTY STATE -->
                        <div class="search-empty-state-box">
                            <div class="search-empty-icon-wrap">
                                <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <circle cx="11" cy="11" r="8" />
                                    <path d="m21 21-4.35-4.35" />
                                    <line x1="8" y1="11" x2="14" y2="11" stroke-linecap="round" />
                                </svg>
                            </div>

                            <h3 class="search-empty-title">
                                @if($q !== '')
                                    {{ $isArabic ? "لم نتمكن من العثور على نتائج تطابق \"{$q}\"" : "No products found matching \"{$q}\"" }}
                                @else
                                    {{ $isArabic ? "ابدأ بالبحث عن منتجاتك المفضلة" : "Start searching for your culinary essentials" }}
                                @endif
                            </h3>

                            <p class="search-empty-desc">
                                {{ $isArabic
                                    ? 'تأكد من كتابة الكلمات بشكل صحيح، أو جرّب البحث بمصطلحات أكثر شمولاً مثل: جرانيت، سكاكين، زجاج، أو أواني طهي.'
                                    : 'Check for typos or spelling errors, try broader keywords like "knife", "granite", "pot", or "glass", or remove some active filters.' }}
                            </p>

                            <div class="search-empty-actions">
                                <a href="{{ loc_route('products.index') }}" class="btn btn-primary">
                                    {{ $isArabic ? 'استعراض كتالوج المنتجات بالكامل' : 'Explore All Kitchenware' }}
                                </a>
                                @if($q !== '' || $activeFiltersCount > 0)
                                    <a href="{{ loc_route('search') }}" class="btn btn-secondary">
                                        {{ $isArabic ? 'إعادة ضبط البحث' : 'Reset Search' }}
                                    </a>
                                @endif
                            </div>

                            <!-- Recommended Fallback Products -->
                            @if($suggestedProducts->isNotEmpty())
                                <div class="search-suggestions-container">
                                    <div class="search-suggestions-header">
                                        <h4 class="search-suggestions-title">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" style="color: var(--gold);"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                            <span>{{ $isArabic ? 'منتجات مميزة ومختارة قد تنال إعجابك' : 'Featured Culinary Selections You May Like' }}</span>
                                        </h4>
                                    </div>
                                    <div class="plp-products-grid grid-cols-3 search-fallback-grid">
                                        @foreach($suggestedProducts as $product)
                                            <x-product-card :product="$product" />
                                        @endforeach
                                    </div>
                                </div>
                            @endif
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
                <h3 style="font-size: 1.25rem; font-weight: 600;">{{ $isArabic ? 'تصفية نتائج البحث' : 'Filter Search Results' }}</h3>
                <button class="btn-icon" id="mobile-filter-close-btn" aria-label="Close filters">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="mobile-filter-body" id="mobile-filter-body" data-lenis-prevent>
                <!-- Cloned via JS for seamless sync with sidebar form -->
            </div>
        </aside>
    </div>

@endsection
