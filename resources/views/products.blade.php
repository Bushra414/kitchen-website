<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Shop Kitchenware & Kitchen Accessories — Discover premium cookware, bakeware, food storage, kitchen utensils, and organizing solutions in Egypt.">
    <meta property="og:title" content="Kitchenware & Kitchen Accessories — Maison & Co.">
    <meta property="og:description" content="Browse our curated catalog of heirloom cookware, kitchen organization, storage jars, and tools.">
    <meta name="theme-color" content="#141312">

    <title>Kitchenware &amp; Kitchen Accessories — Maison &amp; Co.</title>

    <!-- Google Fonts: Cormorant Garamond, Plus Jakarta Sans, DM Mono, Cairo, Amiri (Arabic) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cairo:wght@300;400;500;600;700;800&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500;1,600&family=DM+Mono:wght@400;500&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="plp-page">

    <!-- Subtle Film Grain Overlay for Organic Texture -->
    <div class="noise-overlay" aria-hidden="true"></div>

    <!-- Accessible Skip to Content Link -->
    <a class="skip-link" href="#main-catalog" data-i18n="skip_link">Skip to product catalog</a>

    <!-- ========================================================
         1. E-COMMERCE HEADER (CLEAN STICKY NAV)
         ======================================================== -->
    <header class="plp-header-wrapper">
        <nav id="navbar" class="navbar plp-navbar" role="navigation" aria-label="Main navigation">
            <div class="navbar-inner">

                <!-- Logo -->
                <a href="/" class="nav-brand" aria-label="Maison & Co. — Home">
                    Maison <span style="color: var(--gold);">&amp;</span> Co.
                </a>

                <!-- Desktop Navigation Links -->
                <ul class="nav-links" role="list">
                    <li><a href="/" class="nav-link" data-i18n="nav_home">Home</a></li>
                    <li><a href="/products" class="nav-link active" data-i18n="breadcrumb_current">Kitchenware</a></li>
                    <li><a href="/products?cat=cookware" class="nav-link" data-i18n="subcat_cookware">Cookware</a></li>
                    <li><a href="/products?cat=storage" class="nav-link" data-i18n="subcat_storage">Storage</a></li>
                    <li><a href="/products?sale=1" class="nav-link nav-link-sale" data-i18n="nav_sale">Sale %</a></li>
                </ul>

                <!-- Nav Actions: Theme Toggle & Luxury Burger Menu Button -->
                <div class="nav-actions">
                    <!-- Theme Toggle -->
                    <button class="btn-icon" id="theme-toggle" aria-label="Toggle Obsidian Atelier mode" title="Toggle dark / light mode">
                        <svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41M18.66 5.34l-1.41 1.41"/>
                        </svg>
                    </button>

                    <!-- Burger Menu Button (Houses Search, Language, Wishlist & Shopping Bag) -->
                    <button class="menu-btn" id="menu-toggle" aria-label="Toggle menu" aria-expanded="false" aria-controls="mobile-nav" title="Open Navigation &amp; Commerce Menu">
                        <span class="menu-icon-wrap" aria-hidden="true">
                            <span class="menu-bar"></span>
                            <span class="menu-bar"></span>
                        </span>
                        <span class="menu-btn-label" data-i18n="menu_btn_label">Menu</span>
                        <span class="menu-activity-dot" id="menu-activity-dot" style="display: none;" aria-hidden="true"></span>
                    </button>
                </div>

            </div>
        </nav>
    </header>

    <!-- ========================================================
         LUXURY OFF-CANVAS BURGER MENU DRAWER
         (Search, Language Toggle, Wishlist, Shopping Bag & Navigation)
         ======================================================== -->
    <div id="mobile-nav-backdrop" class="modal-backdrop burger-drawer-backdrop" aria-hidden="true">
        <aside id="mobile-nav" class="mobile-nav burger-drawer" role="dialog" aria-modal="true" aria-label="Navigation &amp; Commerce Menu">
            
            <!-- Drawer Header -->
            <div class="drawer-header">
                <a href="/" class="nav-brand" aria-label="Maison & Co.">
                    Maison <span style="color: var(--gold);">&amp;</span> Co.
                </a>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <button class="btn-icon" id="drawer-theme-toggle" aria-label="Toggle Obsidian Atelier mode" title="Toggle dark / light mode">
                        <svg class="icon-sun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41M18.66 5.34l-1.41 1.41"/>
                        </svg>
                    </button>
                    <button class="btn-icon drawer-close-btn" id="menu-close-btn" aria-label="Close menu" title="Close menu">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <!-- Drawer Scrollable Body -->
            <div class="drawer-body">

                <!-- 1. INTEGRATED SEARCH BAR -->
                <div class="drawer-section drawer-search-section">
                    <div class="drawer-search-box">
                        <svg class="drawer-search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                        </svg>
                        <input type="text" id="drawer-search-input" placeholder="Search cookware, ladles, storage jars, brands..." data-i18n-placeholder="search_placeholder" autocomplete="off" aria-label="Search collection">
                        <button type="button" class="drawer-search-trigger search-open-btn" aria-label="Open full live search" title="Open full search">
                            <span class="search-kbd-hint">/</span>
                        </button>
                    </div>
                </div>

                <!-- 2. QUICK ACTIONS: SHOPPING BAG & WISHLIST TILES -->
                <div class="drawer-section">
                    <span class="drawer-section-label" data-i18n="menu_quick_actions">Quick Access</span>
                    <div class="drawer-actions-grid">
                        <!-- Shopping Bag Card -->
                        <button type="button" class="drawer-action-card cart-open-btn" id="drawer-cart-trigger" aria-label="Shopping Bag">
                            <div class="drawer-card-icon-wrap">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>
                                </svg>
                                <span class="drawer-count-badge" id="menu-cart-count" style="display: none;">0</span>
                            </div>
                            <div class="drawer-card-content">
                                <span class="drawer-card-title" data-i18n="cart_title">Shopping Bag</span>
                                <span class="drawer-card-sub tabular" id="menu-cart-subtotal">EGP 0</span>
                            </div>
                            <svg class="drawer-card-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                        </button>

                        <!-- Wishlist Card -->
                        <button type="button" class="drawer-action-card wishlist-open-btn" id="drawer-wishlist-trigger" aria-label="Saved Wishlist">
                            <div class="drawer-card-icon-wrap">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                                </svg>
                                <span class="drawer-count-badge" id="menu-wishlist-count" style="display: none;">0</span>
                            </div>
                            <div class="drawer-card-content">
                                <span class="drawer-card-title" data-i18n="wishlist_title">Saved Wishlist</span>
                                <span class="drawer-card-sub" data-i18n="nav_saved_favs">Saved Favorites</span>
                            </div>
                            <svg class="drawer-card-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                        </button>
                    </div>
                </div>

                <!-- 3. DEDICATED LANGUAGE SWITCHER -->
                <div class="drawer-section">
                    <span class="drawer-section-label" data-i18n="drawer_lang_label">Language / اللغة</span>
                    <div class="drawer-lang-selector" role="group" aria-label="Switch Language / تغيير اللغة">
                        <button type="button" class="drawer-lang-pill lang-en lang-active" data-lang="en">
                            <span class="lang-code">EN</span>
                            <span>English</span>
                        </button>
                        <button type="button" class="drawer-lang-pill lang-ar" data-lang="ar">
                            <span class="lang-code">عربي</span>
                            <span>العربية</span>
                        </button>
                    </div>
                </div>

                <!-- 4. NAVIGATION CATEGORIES -->
                <div class="drawer-section drawer-nav-section">
                    <span class="drawer-section-label" data-i18n="drawer_nav_label">Culinary Catalog</span>
                    <ul class="drawer-links-list" role="list">
                        <li>
                            <a href="/" class="drawer-nav-item">
                                <span class="drawer-nav-item-title" data-i18n="nav_home">Home</span>
                            </a>
                        </li>
                        <li>
                            <a href="/products" class="drawer-nav-item active">
                                <span class="drawer-nav-item-title" data-i18n="breadcrumb_current">All Kitchenware</span>
                                <span class="drawer-item-pill">24</span>
                            </a>
                        </li>
                        <li>
                            <a href="/products?cat=cookware" class="drawer-nav-item">
                                <span class="drawer-nav-item-title" data-i18n="subcat_cookware">Cookware &amp; Pots</span>
                            </a>
                        </li>
                        <li>
                            <a href="/products?cat=bakeware" class="drawer-nav-item">
                                <span class="drawer-nav-item-title" data-i18n="subcat_bakeware">Bakeware &amp; Molds</span>
                            </a>
                        </li>
                        <li>
                            <a href="/products?cat=storage" class="drawer-nav-item">
                                <span class="drawer-nav-item-title" data-i18n="subcat_storage">Food Storage &amp; Jars</span>
                            </a>
                        </li>
                        <li>
                            <a href="/products?cat=utensils" class="drawer-nav-item">
                                <span class="drawer-nav-item-title" data-i18n="subcat_utensils">Tools &amp; Utensils</span>
                            </a>
                        </li>
                        <li>
                            <a href="/products?cat=organising" class="drawer-nav-item">
                                <span class="drawer-nav-item-title" data-i18n="subcat_organising">Kitchen Organising</span>
                            </a>
                        </li>
                        <li>
                            <a href="/products?cat=cleaning" class="drawer-nav-item">
                                <span class="drawer-nav-item-title" data-i18n="subcat_cleaning">Dish Washing</span>
                            </a>
                        </li>
                        <li>
                            <a href="/products?sale=1" class="drawer-nav-item nav-item-sale">
                                <span class="drawer-nav-item-title" data-i18n="nav_sale">Special Offers &amp; Sale %</span>
                                <span class="drawer-sale-badge">Sale %</span>
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Drawer Footer -->
            <div class="drawer-footer">
                <div class="drawer-perks-row">
                    <span data-i18n="drawer_shipping_perk">🚚 Free express shipping over EGP 1,000 in Egypt</span>
                    <span data-i18n="perk_returns">✦ 30-Day Hassle-Free Returns</span>
                </div>
                <div class="drawer-region-tag">
                    <span data-i18n="footer_region">📍 Egypt &amp; Middle East</span>
                    <span>·</span>
                    <span class="tabular">EGP (جنيه)</span>
                </div>
            </div>

        </aside>
    </div>

    <!-- ========================================================
         MAIN CONTENT AREA
         ======================================================== -->
    <main id="main-catalog" class="plp-main">
        <div class="container">

            <!-- 2. BREADCRUMB -->
            <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                <ol class="breadcrumb-list">
                    <li><a href="/" class="breadcrumb-link" data-i18n="breadcrumb_home">Home</a></li>
                    <li class="breadcrumb-separator">/</li>
                    <li class="breadcrumb-current" aria-current="page" data-i18n="breadcrumb_current">Kitchenware &amp; Kitchen Accessories</li>
                </ol>
            </nav>

            <!-- 3. CATEGORY INTRODUCTION -->
            <section class="category-hero" aria-label="Category Overview">
                <div class="category-hero-content">
                    <div class="category-title-row">
                        <h1 class="category-main-title" data-i18n="plp_hero_title">Kitchenware &amp; Kitchen Accessories</h1>
                        <span class="category-count-pill" id="total-count-badge">24 Products</span>
                    </div>
                    <p class="category-hero-desc" data-i18n="plp_hero_desc">
                        Explore our curated selection of professional-grade cookware, artisanal food storage jars, ergonomic prep utensils, high-performance baking molds, and clever countertop organizing solutions designed for everyday culinary mastery.
                    </p>
                </div>
            </section>

            <!-- 4. KITCHEN SUBCATEGORY SELECTOR (HORIZONTAL CAROUSEL) -->
            <section class="subcategories-section" aria-label="Subcategory filter">
                <div class="subcategories-track" id="subcategory-track" role="tablist">
                    <!-- All Subcategories Pill -->
                    <button class="subcategory-pill active" data-subcategory="all" role="tab" aria-selected="true">
                        <div class="subcat-img-box">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
                        </div>
                        <div class="subcat-text">
                            <span class="subcat-name" data-i18n="subcat_all">All Items</span>
                            <span class="subcat-count" id="count-all">24</span>
                        </div>
                    </button>

                    <!-- 1. Cookware -->
                    <button class="subcategory-pill" data-subcategory="cookware" role="tab" aria-selected="false">
                        <div class="subcat-img-box">
                            <img src="https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=150&q=80" alt="Cookware" loading="lazy">
                        </div>
                        <div class="subcat-text">
                            <span class="subcat-name" data-i18n="subcat_cookware">Cookware</span>
                            <span class="subcat-count" id="count-cookware">5</span>
                        </div>
                    </button>

                    <!-- 2. Bakeware -->
                    <button class="subcategory-pill" data-subcategory="bakeware" role="tab" aria-selected="false">
                        <div class="subcat-img-box">
                            <img src="https://images.unsplash.com/photo-1590794056226-79ef3a8147e1?auto=format&fit=crop&w=150&q=80" alt="Bakeware" loading="lazy">
                        </div>
                        <div class="subcat-text">
                            <span class="subcat-name" data-i18n="subcat_bakeware">Bakeware</span>
                            <span class="subcat-count" id="count-bakeware">4</span>
                        </div>
                    </button>

                    <!-- 3. Food Storage -->
                    <button class="subcategory-pill" data-subcategory="storage" role="tab" aria-selected="false">
                        <div class="subcat-img-box">
                            <img src="https://images.unsplash.com/photo-1574634534894-89d7576c8259?auto=format&fit=crop&w=150&q=80" alt="Food Storage" loading="lazy">
                        </div>
                        <div class="subcat-text">
                            <span class="subcat-name" data-i18n="subcat_storage">Food Storage</span>
                            <span class="subcat-count" id="count-storage">4</span>
                        </div>
                    </button>

                    <!-- 4. Kitchen Tools & Utensils -->
                    <button class="subcategory-pill" data-subcategory="utensils" role="tab" aria-selected="false">
                        <div class="subcat-img-box">
                            <img src="https://images.unsplash.com/photo-1588854337236-6889d631faa8?auto=format&fit=crop&w=150&q=80" alt="Kitchen Tools & Utensils" loading="lazy">
                        </div>
                        <div class="subcat-text">
                            <span class="subcat-name" data-i18n="subcat_utensils">Tools &amp; Utensils</span>
                            <span class="subcat-count" id="count-utensils">5</span>
                        </div>
                    </button>

                    <!-- 5. Kitchen Organising -->
                    <button class="subcategory-pill" data-subcategory="organising" role="tab" aria-selected="false">
                        <div class="subcat-img-box">
                            <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=150&q=80" alt="Kitchen Organising" loading="lazy">
                        </div>
                        <div class="subcat-text">
                            <span class="subcat-name" data-i18n="subcat_organising">Kitchen Organising</span>
                            <span class="subcat-count" id="count-organising">3</span>
                        </div>
                    </button>

                    <!-- 6. Dish Washing & Accessories -->
                    <button class="subcategory-pill" data-subcategory="cleaning" role="tab" aria-selected="false">
                        <div class="subcat-img-box">
                            <img src="https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=150&q=80" alt="Dish Washing & Accessories" loading="lazy">
                        </div>
                        <div class="subcat-text">
                            <span class="subcat-name" data-i18n="subcat_cleaning">Dish Washing</span>
                            <span class="subcat-count" id="count-cleaning">3</span>
                        </div>
                    </button>
                </div>
            </section>

            <!-- ====================================================
                 CATALOG CONTROLS BAR (SORT, FILTER TRIGGER, VIEW SWITCHER)
                 ==================================================== -->
            <div class="catalog-controls-bar">
                <div class="controls-left">
                    <!-- Mobile Filter Drawer Trigger -->
                    <button class="btn btn-secondary filter-drawer-trigger-btn" id="mobile-filter-open-btn" aria-label="Open filter sidebar">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="21" x2="14" y1="4" y2="4"/><line x1="10" x2="3" y1="4" y2="4"/><line x1="21" x2="12" y1="12" y2="12"/><line x1="8" x2="3" y1="12" y2="12"/><line x1="21" x2="16" y1="20" y2="20"/><line x1="12" x2="3" y1="20" y2="20"/><line x1="14" x2="14" y1="2" y2="6"/><line x1="8" x2="8" y1="10" y2="14"/><line x1="16" x2="16" y1="18" y2="22"/></svg>
                        <span data-i18n="btn_filters">Filters</span>
                        <span class="filter-count-badge" id="active-filters-count" style="display: none;">0</span>
                    </button>

                    <!-- Product Count Summary -->
                    <span class="product-results-summary" id="product-results-summary">
                        Showing <strong id="visible-count-label">24</strong> products
                    </span>
                </div>

                <div class="controls-right">
                    <!-- Grid Density Switcher (Desktop: 3 wide columns vs 2 ultra-wide columns) -->
                    <div class="density-switcher" aria-label="Grid layout density">
                        <button class="density-btn active" data-grid="3" title="3 spacious columns grid" aria-label="3 columns">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="3" width="5" height="18" rx="1"/><rect x="10" y="3" width="5" height="18" rx="1"/><rect x="17" y="3" width="5" height="18" rx="1"/></svg>
                        </button>
                        <button class="density-btn" data-grid="2" title="2 ultra-wide columns grid" aria-label="2 columns">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="3" width="8" height="18" rx="1"/><rect x="13" y="3" width="8" height="18" rx="1"/></svg>
                        </button>
                    </div>

                    <!-- 7. SORTING DROPDOWN -->
                    <div class="sort-select-wrapper">
                        <label for="catalog-sort-select" class="sort-label" data-i18n="sort_by_label">Sort By:</label>
                        <div class="custom-select-box">
                            <select id="catalog-sort-select" class="sort-select" aria-label="Sort product catalog">
                                <option value="relevance" selected data-i18n="sort_relevance">Relevance (Featured)</option>
                                <option value="newest" data-i18n="sort_newest">Newest Arrivals</option>
                                <option value="price-asc" data-i18n="sort_price_asc">Price: Low to High</option>
                                <option value="price-desc" data-i18n="sort_price_desc">Price: High to Low</option>
                                <option value="rating" data-i18n="sort_rating">Highest Rated</option>
                                <option value="discount" data-i18n="sort_discount">Biggest Discount %</option>
                            </select>
                            <svg class="select-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Filter Chips Tag Bar -->
            <div class="active-chips-bar" id="active-chips-bar" style="display: none;">
                <span class="active-chips-label" data-i18n="applied_filters_label">Applied Filters:</span>
                <div class="chips-list" id="chips-list">
                    <!-- Dynamically populated tags -->
                </div>
                <button class="clear-all-chips-btn" id="clear-all-chips-btn" data-i18n="clear_all">Clear All</button>
            </div>

            <!-- ====================================================
                 CATALOG LAYOUT (STICKY SIDEBAR FILTERS + WIDE PRODUCT GRID)
                 ==================================================== -->
            <div class="catalog-layout">

                <!-- 6. DESKTOP STICKY FILTER SIDEBAR -->
                <aside class="desktop-filter-sidebar" id="desktop-filter-sidebar" aria-label="Product filters">
                    <div class="sidebar-sticky-inner">

                        <div class="sidebar-header">
                            <h3 class="sidebar-title">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="21" x2="14" y1="4" y2="4"/><line x1="10" x2="3" y1="4" y2="4"/><line x1="21" x2="12" y1="12" y2="12"/><line x1="8" x2="3" y1="12" y2="12"/><line x1="21" x2="16" y1="20" y2="20"/><line x1="12" x2="3" y1="20" y2="20"/></svg>
                                <span data-i18n="refine_selection">Refine Selection</span>
                            </h3>
                            <button class="reset-filters-link" id="sidebar-reset-btn" data-i18n="reset_all">Reset All</button>
                        </div>

                        <!-- Filter Group 1: Subcategory -->
                        <div class="filter-group">
                            <h4 class="filter-group-title" data-i18n="filter_category">Product Category</h4>
                            <div class="filter-options-list">
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-cat" value="cookware" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name" data-i18n="subcat_cookware">Cookware &amp; Pots</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-cat" value="bakeware" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name" data-i18n="subcat_bakeware">Bakeware</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-cat" value="storage" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name" data-i18n="subcat_storage">Food Storage</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-cat" value="utensils" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name" data-i18n="subcat_utensils">Tools &amp; Utensils</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-cat" value="organising" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name" data-i18n="subcat_organising">Kitchen Organising</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-cat" value="cleaning" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name" data-i18n="subcat_cleaning">Dish Washing</span>
                                </label>
                            </div>
                        </div>

                        <!-- Filter Group 2: Primary Material -->
                        <div class="filter-group">
                            <h4 class="filter-group-title" data-i18n="filter_material">Primary Material</h4>
                            <div class="filter-options-list">
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-material" value="Stainless Steel" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name">Stainless Steel / ستانلس</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-material" value="Cast Iron" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name">Cast Iron / حديد زهر</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-material" value="Bamboo & Wood" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name">Bamboo &amp; Wood / خشب</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-material" value="Ceramic & Stoneware" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name">Ceramic &amp; Stoneware / فخار</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-material" value="Borosilicate Glass" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name">Borosilicate Glass / زجاج</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-material" value="Silicone" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name">Silicone / سيليكون</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-material" value="Carbon Steel" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name">Carbon Steel / صلب كربوني</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-material" value="Plastic & Acrylic" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name">Plastic &amp; Acrylic / أكريليك</span>
                                </label>
                            </div>
                        </div>

                        <!-- Filter Group 3: Price Range (EGP) -->
                        <div class="filter-group">
                            <h4 class="filter-group-title" data-i18n="filter_price_egp">Price Range (EGP)</h4>
                            <div class="price-tier-buttons">
                                <button type="button" class="price-tier-pill" data-min="0" data-max="500" data-i18n="price_under_500">Under 500</button>
                                <button type="button" class="price-tier-pill" data-min="500" data-max="1500" data-i18n="price_500_1500">500 – 1.5k</button>
                                <button type="button" class="price-tier-pill" data-min="1500" data-max="5000" data-i18n="price_1500_5000">1.5k – 5k</button>
                                <button type="button" class="price-tier-pill" data-min="5000" data-max="20000" data-i18n="price_5000_plus">5k+</button>
                            </div>
                            <div class="price-inputs-row">
                                <div class="price-input-box">
                                    <span class="currency-prefix" data-i18n="currency_label">EGP</span>
                                    <input type="number" id="price-min-input" placeholder="0" min="0" max="20000" class="price-field" aria-label="Minimum price">
                                </div>
                                <span style="color: var(--ink-3);">–</span>
                                <div class="price-input-box">
                                    <span class="currency-prefix" data-i18n="currency_label">EGP</span>
                                    <input type="number" id="price-max-input" placeholder="15000" min="0" max="20000" class="price-field" aria-label="Maximum price">
                                </div>
                            </div>
                        </div>

                        <!-- Filter Group 4: Discount Range -->
                        <div class="filter-group">
                            <h4 class="filter-group-title" data-i18n="filter_discount_group">Special Offers &amp; Discounts</h4>
                            <div class="filter-options-list">
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-discount" value="sale" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name" data-i18n="filter_sale_only">On Sale Items Only</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-discount" value="20" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name" data-i18n="filter_disc_20">20% Off or More</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-discount" value="40" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name" data-i18n="filter_disc_40">40% Off or More</span>
                                </label>
                            </div>
                        </div>

                        <!-- Filter Group 5: Brand -->
                        <div class="filter-group">
                            <h4 class="filter-group-title" data-i18n="filter_brand_group">Brand</h4>
                            <div class="filter-options-list">
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-brand" value="Maison & Co." class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name">Maison &amp; Co.</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-brand" value="Illa Olivilla" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name">Illa Olivilla</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-brand" value="MasterClass" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name">MasterClass</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-brand" value="Anisa" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name">Anisa</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-brand" value="Morus" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name">Morus</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-brand" value="Marvel" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name">Marvel</span>
                                </label>
                            </div>
                        </div>

                        <!-- Filter Group 6: Availability & Rating -->
                        <div class="filter-group">
                            <h4 class="filter-group-title" data-i18n="filter_avail_group">Availability &amp; Rating</h4>
                            <div class="filter-options-list">
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-instock" value="1" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name" data-i18n="filter_instock_only">In Stock Only</span>
                                </label>
                                <label class="filter-checkbox-label">
                                    <input type="checkbox" name="filter-rating" value="4.8" class="filter-input">
                                    <span class="custom-checkbox"></span>
                                    <span class="filter-opt-name" data-i18n="filter_rating_48">★ 4.8 &amp; Above</span>
                                </label>
                            </div>
                        </div>

                    </div>
                </aside>

                <!-- 5. MAIN PRODUCT CATALOG GRID (SPACIOUS WIDE CARDS) -->
                <div class="catalog-grid-area">

                    <!-- Products Grid Container (Default 3 Wide Columns) -->
                    <div class="plp-products-grid grid-cols-3" id="products-grid" role="region" aria-live="polite">
                        <!-- Populated dynamically by JavaScript -->
                    </div>

                    <!-- Empty State View -->
                    <div class="catalog-empty-state" id="catalog-empty-state" style="display: none;">
                        <div class="empty-state-icon">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" x2="16.65" y1="21" y2="16.65"/><line x1="8" x2="14" y1="11" y2="11"/></svg>
                        </div>
                        <h3 class="empty-state-title" data-i18n="empty_title">No products match your current filters</h3>
                        <p class="empty-state-desc" data-i18n="empty_desc">Try resetting some of your selected materials, price ranges, or categories to explore our full kitchen catalog.</p>
                        <button class="btn btn-primary" id="empty-state-reset-btn" data-i18n="empty_reset_btn">Reset All Filters</button>
                    </div>

                    <!-- 8. PRODUCT PAGINATION -->
                    <nav class="catalog-pagination-wrapper" id="pagination-wrapper" aria-label="Catalog pages">
                        <div class="pagination-controls" id="pagination-controls">
                            <!-- Populated dynamically by JavaScript -->
                        </div>
                    </nav>

                </div>

            </div>

        </div>
    </main>

    <!-- ========================================================
         QUICK VIEW MODAL
         ======================================================== -->
    <div id="quick-view-backdrop" class="modal-backdrop" aria-hidden="true">
        <div class="quick-view-modal" role="dialog" aria-modal="true" aria-label="Product quick view">
            <button class="btn-icon modal-close-btn" id="quick-view-close" aria-label="Close modal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>

            <div class="quick-view-grid">
                <!-- Product Gallery Viewport -->
                <div class="quick-view-media">
                    <img id="qv-img-main" src="" alt="" class="quick-view-main-img">
                    <span id="qv-badge" class="product-tag"></span>
                </div>

                <!-- Product Details -->
                <div class="quick-view-info">
                    <span id="qv-category" class="product-card-cat"></span>
                    <h2 id="qv-title" class="quick-view-title"></h2>
                    <div class="quick-view-brand-row">
                        <span><span data-i18n="brand_prefix">Brand:</span> <strong id="qv-brand" style="color: var(--ink);"></strong></span>
                        <span>·</span>
                        <span><span data-i18n="material_prefix">Material:</span> <strong id="qv-material" style="color: var(--ink);"></strong></span>
                    </div>

                    <div class="quick-view-rating-row">
                        <span class="stars-gold" id="qv-stars">★★★★★</span>
                        <span id="qv-rating-text" style="font-size: 0.8125rem; color: var(--ink-2);"></span>
                    </div>

                    <div class="quick-view-price-row">
                        <span id="qv-price-curr" class="quick-view-price tabular"></span>
                        <span id="qv-price-old" class="product-price-old tabular"></span>
                        <span id="qv-discount-pill" class="discount-pill"></span>
                    </div>

                    <p id="qv-desc" class="quick-view-desc"></p>

                    <div class="quick-view-stock-badge">
                        <span class="stock-dot"></span>
                        <span data-i18n="stock_in">In Stock — Ready for Next-Day Dispatch in Egypt</span>
                    </div>

                    <div class="quick-view-actions">
                        <div class="qty-counter-box">
                            <button class="qty-btn" id="qv-qty-dec">−</button>
                            <span class="qty-num" id="qv-qty-val">1</span>
                            <button class="qty-btn" id="qv-qty-inc">+</button>
                        </div>
                        <button class="btn btn-primary btn-lg" id="qv-add-cart-btn" style="flex: 1;">
                            <span data-i18n="btn_add_cart">Add to Shopping Bag</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        </button>
                        <button class="btn-icon" id="qv-wishlist-btn" aria-label="Save to Wishlist" style="width: 3rem; height: 3rem;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                        </button>
                    </div>

                    <div class="quick-view-perks">
                        <span data-i18n="perk_genuine">🔒 100% Genuine Certified</span>
                        <span data-i18n="perk_returns">✦ 30-Day Hassle-Free Returns</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================
         MOBILE FILTER SLIDE-IN SHEET
         ======================================================== -->
    <div id="mobile-filter-backdrop" class="modal-backdrop" aria-hidden="true">
        <aside class="mobile-filter-drawer" role="dialog" aria-modal="true" aria-label="Filter products">
            <div class="mobile-filter-header">
                <h3 style="font-size: 1.25rem; font-weight: 600;" data-i18n="mobile_filter_title">Filter Catalog</h3>
                <button class="btn-icon" id="mobile-filter-close-btn" aria-label="Close filters">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="mobile-filter-body" id="mobile-filter-body">
                <!-- Cloned / synced dynamically by JS -->
            </div>

            <div class="mobile-filter-footer">
                <button class="btn btn-outline" id="mobile-filter-clear-btn" style="flex: 1;" data-i18n="clear_all">Clear All</button>
                <button class="btn btn-primary" id="mobile-filter-apply-btn" style="flex: 1.5;"><span data-i18n="mobile_filter_apply">Apply Filters</span> (<span id="mobile-filter-apply-count">24</span>)</button>
            </div>
        </aside>
    </div>

    <!-- ========================================================
         WISHLIST SLIDE-OVER DRAWER
         ======================================================== -->
    <div id="wishlist-drawer-backdrop" class="cart-drawer-backdrop" aria-hidden="true">
        <aside id="wishlist-drawer" class="cart-drawer" role="dialog" aria-label="Your saved wishlist">
            <div class="cart-drawer-header">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--gold);"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                    <h3 class="cart-drawer-title" data-i18n="wishlist_title">Saved Wishlist</h3>
                </div>
                <button id="wishlist-close-btn" class="btn-icon" style="width: 2.25rem; height: 2.25rem;" aria-label="Close wishlist">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="cart-items-list" id="wishlist-items-list">
                <!-- Dynamically injected via JavaScript -->
            </div>

            <div class="cart-drawer-footer">
                <button class="btn btn-primary btn-lg" style="width: 100%;" id="wishlist-add-all-btn">
                    <span data-i18n="wishlist_move_all">Move All In-Stock to Bag</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                </button>
            </div>
        </aside>
    </div>

    <!-- ========================================================
         SLIDE-OVER CART DRAWER
         ======================================================== -->
    <div id="cart-drawer-backdrop" class="cart-drawer-backdrop" aria-hidden="true">
        <aside id="cart-drawer" class="cart-drawer" role="dialog" aria-label="Your shopping bag">

            <div class="cart-drawer-header">
                <h3 class="cart-drawer-title" data-i18n="cart_title">Shopping Bag</h3>
                <button id="cart-close-btn" class="btn-icon" style="width: 2.25rem; height: 2.25rem;" aria-label="Close bag">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Free Shipping Progress -->
            <div class="cart-free-shipping">
                <div id="cart-threshold-notice" data-i18n="cart_shipping_needed">Add EGP 1,000.00 for complimentary express shipping in Egypt</div>
                <div class="cart-shipping-bar">
                    <div id="cart-shipping-fill" class="cart-shipping-fill" style="width: 0%;"></div>
                </div>
            </div>

            <!-- Items List -->
            <div class="cart-items-list" id="cart-items-list">
                <!-- Dynamically injected via JavaScript -->
            </div>

            <!-- Drawer Footer -->
            <div class="cart-drawer-footer">
                <div class="cart-subtotal-row">
                    <span data-i18n="cart_subtotal">Subtotal</span>
                    <span class="cart-subtotal-amount tabular" id="cart-subtotal">EGP 0</span>
                </div>
                <button class="btn btn-primary btn-lg" style="width: 100%;" onclick="alert('Proceeding to secure checkout.');">
                    <span data-i18n="cart_checkout">Proceed to Checkout</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                </button>
                <div style="display: flex; justify-content: center; gap: 1.5rem; margin-top: 1rem; font-size: 0.75rem; color: var(--ink-3);">
                    <span data-i18n="cart_security_1">🔒 256-Bit SSL Encryption</span>
                    <span data-i18n="cart_security_2">✦ 30-Day Returns</span>
                </div>
            </div>

        </aside>
    </div>

    <!-- ========================================================
         LIVE SEARCH MODAL OVERLAY
         ======================================================== -->
    <div id="search-modal-backdrop" class="search-modal-backdrop" aria-hidden="true" role="dialog" aria-label="Search culinary collection">
        <div class="search-modal">
            <div class="search-input-wrap">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--gold);"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                <input type="text" id="search-input" class="search-input" placeholder="Search cookware, ladles, storage jars, brands..." data-i18n-placeholder="search_placeholder" autocomplete="off">
                <button id="search-close-btn" class="btn-icon" style="width: 2rem; height: 2rem;" aria-label="Close search">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>
            <div id="search-results-box" class="search-results-box">
                <!-- Search results rendered dynamically -->
            </div>
        </div>
    </div>

    <!-- ========================================================
         TOAST CONTAINER
         ======================================================== -->
    <div id="toast-container" class="toast-container" aria-live="polite"></div>

    <!-- ========================================================
         14. E-COMMERCE FOOTER
         ======================================================== -->
    <footer class="footer" role="contentinfo">
        <div class="container">

            <!-- Newsletter Signup Block -->
            <div class="footer-newsletter-box">
                <div>
                    <span style="font-family: var(--font-mono); font-size: 0.75rem; color: var(--gold-light); text-transform: uppercase; letter-spacing: 0.15em;" data-i18n="footer_journal">The Maison Journal</span>
                    <h3 style="font-size: 1.75rem; margin-top: 0.25rem; color: #fff;" data-i18n="footer_club_title">Join the Culinary Club</h3>
                    <p style="color: var(--ink-on-dark-2); font-size: 0.875rem; margin-top: 0.25rem;" data-i18n="footer_club_desc">Receive private studio release dates, chef interviews, and seasonal recipes. Enjoy 10% off your first kitchenware order.</p>
                </div>
                <form class="newsletter-form" style="display: flex; gap: 0.75rem; width: 100%;">
                    <input type="email" placeholder="Enter your email address" data-i18n-placeholder="footer_email_placeholder" required style="flex: 1; padding: 0.875rem 1.25rem; border-radius: 9999px; border: 1px solid oklch(30% 0.01 65); background: oklch(14% 0.008 65); color: #fff; outline: none; font-size: 0.875rem;">
                    <button type="submit" class="btn btn-primary btn-sm" data-i18n="footer_subscribe_btn">Subscribe</button>
                </form>
            </div>

            <!-- Footer Links Columns -->
            <div class="footer-grid">

                <!-- Col 1: Customer Service -->
                <div>
                    <h4 class="footer-col-title" data-i18n="footer_cs_title">Customer Service</h4>
                    <ul class="footer-links">
                        <li><a href="mailto:support@maisonandco.com" class="footer-link" data-i18n="footer_contact">Contact Us</a></li>
                        <li><a href="mailto:support@maisonandco.com" class="footer-link" data-i18n="footer_shipping_info">Shipping Information (Egypt)</a></li>
                        <li><a href="mailto:support@maisonandco.com" class="footer-link" data-i18n="footer_returns_info">Returns &amp; Refunds</a></li>
                        <li><a href="mailto:support@maisonandco.com" class="footer-link" data-i18n="footer_track">Track Your Order</a></li>
                        <li><a href="mailto:support@maisonandco.com" class="footer-link" data-i18n="footer_help">Help Desk</a></li>
                    </ul>
                </div>

                <!-- Col 2: Shopping Categories -->
                <div>
                    <h4 class="footer-col-title" data-i18n="footer_shopping_title">Shopping</h4>
                    <ul class="footer-links">
                        <li><a href="/products?cat=cookware" class="footer-link" data-i18n="subcat_cookware">Cookware &amp; Pots</a></li>
                        <li><a href="/products?cat=bakeware" class="footer-link" data-i18n="subcat_bakeware">Bakeware &amp; Molds</a></li>
                        <li><a href="/products?cat=storage" class="footer-link" data-i18n="subcat_storage">Food Storage &amp; Jars</a></li>
                        <li><a href="/products?cat=utensils" class="footer-link" data-i18n="subcat_utensils">Kitchen Utensils &amp; Boards</a></li>
                        <li><a href="/products?cat=organising" class="footer-link" data-i18n="subcat_organising">Organising Stands &amp; Racks</a></li>
                    </ul>
                </div>

                <!-- Col 3: Company -->
                <div>
                    <h4 class="footer-col-title" data-i18n="footer_company_title">Company</h4>
                    <ul class="footer-links">
                        <li><a href="/" class="footer-link" data-i18n="footer_about">About Maison &amp; Co.</a></li>
                        <li><a href="/" class="footer-link" data-i18n="footer_provenance">Our Foundries &amp; Provenance</a></li>
                        <li><a href="/" class="footer-link" data-i18n="footer_showrooms">Showrooms in Cairo &amp; Alexandria</a></li>
                        <li><a href="/" class="footer-link" data-i18n="footer_privacy">Privacy Policy</a></li>
                        <li><a href="/" class="footer-link" data-i18n="footer_terms">Terms &amp; Conditions</a></li>
                    </ul>
                </div>

                <!-- Col 4: Trust & Payment -->
                <div>
                    <h4 class="footer-col-title" data-i18n="footer_safe_title">Safe &amp; Secure</h4>
                    <p style="font-size: 0.8125rem; color: var(--ink-on-dark-2); line-height: 1.6; margin-bottom: 1rem;" data-i18n="footer_safe_desc">
                        We accept Visa, Mastercard, Meeza, and Cash on Delivery across all Egypt governorates.
                    </p>
                    <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                        <span class="payment-badge">💳 Visa / MC</span>
                        <span class="payment-badge">🇪🇬 Meeza</span>
                        <span class="payment-badge">💵 Cash On Delivery</span>
                    </div>
                </div>

            </div>

            <!-- Bottom Copyright & Currency -->
            <div class="footer-bottom-bar">
                <div data-i18n="footer_copyright">&copy; {{ date('Y') }} Maison &amp; Co. Kitchenware &amp; Culinary Arts. All rights reserved.</div>
                <div style="display: flex; gap: 1.5rem; align-items: center;">
                    <span><span data-i18n="footer_currency">Currency:</span> <strong data-i18n="footer_egp">EGP (Egyptian Pound)</strong></span>
                    <span data-i18n="footer_region">📍 Egypt &amp; Middle East</span>
                </div>
            </div>

        </div>
    </footer>

</body>
</html>
