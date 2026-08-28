<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Maison & Co. — Heirloom cookware, artisan tableware, and culinary essentials designed with quiet restraint and uncompromising durability.">
    <meta property="og:title" content="Maison & Co. — Haute Cuisine & Culinary Arts">
    <meta property="og:description" content="Discover heirloom cookware, artisan tableware, and kitchen objects crafted to outlast trends.">
    <meta name="theme-color" content="#141312">

    <title>Maison &amp; Co. — Haute Cuisine &amp; Culinary Arts</title>

    <!-- Google Fonts: Cormorant Garamond, Plus Jakarta Sans, DM Mono, Cairo, Amiri (Arabic) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cairo:wght@300;400;500;600;700;800&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500;1,600&family=DM+Mono:wght@400;500&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <!-- Subtle Film Grain Overlay for Organic Texture -->
    <div class="noise-overlay" aria-hidden="true"></div>

    <!-- Accessible Skip to Content Link -->
    <a class="skip-link" href="#main" data-i18n="skip_link">Skip to main content</a>

    <!-- ========================================================
         NAVIGATION
         ======================================================== -->
    <header>
        <nav id="navbar" class="navbar" role="navigation" aria-label="Main navigation">
            <div class="navbar-inner">

                <!-- Logo -->
                <a href="/" class="nav-brand" aria-label="Maison & Co. — Home">
                    Maison <span style="color: var(--gold);">&amp;</span> Co.
                </a>

                <!-- Desktop Links -->
                <ul class="nav-links" role="list">
                    <li><a href="/" class="nav-link active" data-i18n="nav_home">Home</a></li>
                    <li><a href="/products" class="nav-link" style="color: var(--gold); font-weight: 600;" data-i18n="nav_catalog">Kitchenware Catalog ✦</a></li>
                    <li><a href="#product-viewer" class="nav-link" data-i18n="nav_atelier">Artisan Atelier</a></li>
                    <li><a href="#categories" class="nav-link" data-i18n="nav_categories">Categories</a></li>
                    <li><a href="#featured" class="nav-link" data-i18n="nav_curated">Curated Shop</a></li>
                    <li><a href="#story" class="nav-link" data-i18n="nav_story">The Story</a></li>
                </ul>

                <!-- Nav Actions: Theme Toggle & Burger Menu Button -->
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

                <!-- 4. NAVIGATION LINKS -->
                <div class="drawer-section drawer-nav-section">
                    <span class="drawer-section-label" data-i18n="drawer_nav_label">Culinary Catalog</span>
                    <ul class="drawer-links-list" role="list">
                        <li>
                            <a href="/" class="drawer-nav-item active">
                                <span class="drawer-nav-item-title" data-i18n="nav_home">Home</span>
                            </a>
                        </li>
                        <li>
                            <a href="/products" class="drawer-nav-item">
                                <span class="drawer-nav-item-title" data-i18n="nav_catalog">Kitchenware Catalog ✦</span>
                                <span class="drawer-item-pill">24</span>
                            </a>
                        </li>
                        <li>
                            <a href="#product-viewer" class="drawer-nav-item">
                                <span class="drawer-nav-item-title" data-i18n="nav_atelier">Artisan Atelier</span>
                            </a>
                        </li>
                        <li>
                            <a href="#categories" class="drawer-nav-item">
                                <span class="drawer-nav-item-title" data-i18n="nav_categories">Categories</span>
                            </a>
                        </li>
                        <li>
                            <a href="#featured" class="drawer-nav-item">
                                <span class="drawer-nav-item-title" data-i18n="nav_curated">Curated Shop</span>
                            </a>
                        </li>
                        <li>
                            <a href="#story" class="drawer-nav-item">
                                <span class="drawer-nav-item-title" data-i18n="nav_story">The Story</span>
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
         MAIN CONTENT
         ======================================================== -->
    <main id="main">

        <!-- ====================================================
             1. HERO SECTION (EDITORIAL SPLIT WITH SCROLL ANIMATIONS)
             ==================================================== -->
        <section id="hero" class="hero" aria-label="Hero — Haute Cuisine & Culinary Arts">
            <div class="container">
                <div class="hero-grid">

                    <!-- Left: Editorial Headline & Actions -->
                    <div class="hero-content reveal-up">
                        <div class="hero-badge">
                            <span class="dot"></span>
                            <span data-i18n="hero_badge">Est. 2018 &nbsp;·&nbsp; Haute Cuisine &amp; Culinary Arts</span>
                        </div>

                        <h1 class="hero-title">
                            <span data-i18n="hero_title_1">Crafted for the table.</span><br>
                            <em data-i18n="hero_title_2">Engineered for life.</em>
                        </h1>

                        <p class="hero-sub" data-i18n="hero_sub">
                            Discover heirloom cookware, hand-thrown ceramics, and culinary objects
                            designed with quiet Parisian restraint, thermal science, and uncompromising durability.
                        </p>

                        <div class="hero-ctas">
                            <a href="#product-viewer" class="btn btn-primary btn-lg">
                                <span data-i18n="hero_cta_atelier">Explore Atelier Showcase</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                            </a>
                            <a href="#featured" class="btn btn-secondary btn-lg">
                                <span data-i18n="hero_cta_shop">Explore Curated Shop</span>
                            </a>
                        </div>

                        <div class="hero-stats stagger-group is-revealed">
                            <div>
                                <div class="hero-stat-num"><span class="stat-counter" data-target="100">100</span><span data-i18n="hero_stat_1_unit">yr</span></div>
                                <div class="hero-stat-label" data-i18n="hero_stat_1_lbl">Heirloom Guarantee</div>
                            </div>
                            <div>
                                <div class="hero-stat-num"><span class="stat-counter" data-target="5.5" data-decimals="1">5.5</span><span data-i18n="hero_stat_2_unit">L</span></div>
                                <div class="hero-stat-label" data-i18n="hero_stat_2_lbl">Enameled Dutch Capacity</div>
                            </div>
                            <div>
                                <div class="hero-stat-num"><span class="stat-counter" data-target="4.9" data-decimals="1">4.9</span><span data-i18n="hero_stat_3_unit">★</span></div>
                                <div class="hero-stat-label" data-i18n="hero_stat_3_lbl">2,800+ Verified Cooks</div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Layered Haute Cuisine Visual Composition -->
                    <div class="hero-visual-card reveal-scale">
                        <div class="hero-img-wrap hover-lift">
                            <img src="https://images.unsplash.com/photo-1584990347449-39b56f8f537b?auto=format&fit=crop&w=1200&q=85" alt="Artisanal French Dutch Oven on kitchen hearth" class="hero-main-img" fetchpriority="high">
                            <div class="hero-img-overlay"></div>

                            <!-- Floating Spec Card -->
                            <div class="hero-floating-card">
                                <div class="hero-floating-icon">✦</div>
                                <div>
                                    <div style="font-family: var(--font-mono); font-size: 0.6875rem; color: var(--gold); text-transform: uppercase;" data-i18n="hero_featured_tag">Featured Masterpiece</div>
                                    <h3 style="font-family: var(--font-display); font-size: 1.125rem; font-weight: 600; color: var(--ink); margin-bottom: 0.125rem;" data-i18n="hero_featured_title">Cast Iron Dutch Oven</h3>
                                    <p style="font-size: 0.75rem; color: var(--ink-3); margin: 0;" data-i18n="hero_featured_sub">Triple-vitrified French mineral enamel</p>
                                </div>
                            </div>

                            <!-- Floating Badge Pill -->
                            <div class="hero-guarantee-pill">
                                <span data-i18n="hero_guarantee">🔒 100-Year Hearth Warranty</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ====================================================
             2. INTERACTIVE STUDIO PRODUCT ATELIER & SWATCHES
             ==================================================== -->
        <section id="product-viewer" class="section section-alt" aria-label="Interactive Product Atelier">
            <div class="container">

                <div class="section-header reveal-up">
                    <span class="section-label" data-i18n="atelier_label">Interactive Atelier</span>
                    <h2 class="section-title"><span data-i18n="atelier_title_1">Inspect Craftsmanship in </span><em data-i18n="atelier_title_2">Detail</em></h2>
                    <p class="section-desc" data-i18n="atelier_desc">Explore hand-thrown glazes, precision metallurgy, and technical specifications with interactive finish previews and tactile inspection.</p>
                </div>

                <div class="viewer-wrap reveal-up">

                    <!-- Left: Studio Image Viewport with Hover Zoom Lens -->
                    <div class="viewer-canvas-container hover-lift" id="viewer-img-container" aria-label="Product Studio Viewport — Hover or drag to inspect detail">
                        <img id="viewer-active-img" src="https://images.unsplash.com/photo-1584990347449-39b56f8f537b?auto=format&fit=crop&w=1200&q=85" alt="Heritage Cast Iron Dutch Oven" class="viewer-photo" loading="lazy">
                        
                        <div class="viewer-badge-360">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                            <span data-i18n="atelier_zoom_hint">Hover / Drag to Inspect Texture</span>
                        </div>
                    </div>

                    <!-- Right: Product Specifications & Customization Panel -->
                    <div class="viewer-info-panel">

                        <!-- Product Model Switcher Tabs -->
                        <div class="viewer-nav-tabs" role="tablist" aria-label="Select product model">
                            <button class="viewer-tab-btn active" role="tab" aria-selected="true">Dutch Oven</button>
                            <button class="viewer-tab-btn" role="tab" aria-selected="false">Serving Bowl</button>
                            <button class="viewer-tab-btn" role="tab" aria-selected="false">Pour-Over Set</button>
                        </div>

                        <!-- Provenance Badges -->
                        <div class="viewer-badges-group" id="viewer-badges-group">
                            <span class="viewer-pill-badge"><span class="dot"></span><span>French Foundry</span></span>
                            <span class="viewer-pill-badge"><span class="dot"></span><span>Lifetime Warranty</span></span>
                        </div>

                        <span class="viewer-info-cat" id="viewer-info-cat">Heirloom Cookware</span>
                        <h3 class="viewer-info-title" id="viewer-info-title">Heritage Cast Iron Dutch Oven</h3>
                        <p class="viewer-info-desc" id="viewer-info-desc">
                            Triple-enameled interior with heavy cast iron core. Yields impeccable moisture retention for artisanal sourdough, slow braises, and heirloom stews.
                        </p>

                        <!-- Live Material / Color Swatches -->
                        <div class="viewer-swatches">
                            <div class="viewer-swatch-label">
                                <span data-i18n="atelier_swatch_label">Finish Selected:</span> <span id="viewer-active-swatch-name">Matte Obsidian</span>
                            </div>
                            <div class="swatch-group" id="viewer-swatches-group">
                                <!-- Generated dynamically via JavaScript -->
                            </div>
                            <p class="viewer-swatch-detail" id="viewer-swatch-detail">
                                Deep vitreous matte black enamel with cast bronze aroma knob.
                            </p>
                        </div>

                        <!-- Technical Specs Grid -->
                        <div class="viewer-specs-grid" id="viewer-specs-grid">
                            <!-- Populated via JavaScript -->
                        </div>

                        <!-- Action Bar -->
                        <div class="viewer-actions-row">
                            <button class="btn btn-primary btn-lg" id="viewer-add-cart-btn" style="flex: 1;">
                                <span data-i18n="atelier_btn_add">Add Atelier Edition to Bag</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                            </button>
                            <a href="/products" class="btn btn-secondary" style="flex-shrink: 0;" data-i18n="atelier_btn_specs">
                                Full Catalog ✦
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </section>

        <!-- ====================================================
             3. CURATED DIVISIONS / CATEGORIES (BENTO GRID)
             ==================================================== -->
        <section id="categories" class="section" aria-label="Curated Kitchen Categories">
            <div class="container">

                <div class="section-header reveal-up">
                    <span class="section-label" data-i18n="categories_label">Curated Divisions</span>
                    <h2 class="section-title"><span data-i18n="categories_title_1">The Culinary </span><em data-i18n="categories_title_2">Collection</em></h2>
                    <p class="section-desc" data-i18n="categories_desc">Organized by discipline. Each object engineered for professional performance and tabletop elegance.</p>
                </div>

                <div class="categories-bento stagger-group">

                    <!-- Bento Item 1: Large Featured Cookware Card -->
                    <a href="/products?cat=cookware" class="bento-card bento-large hover-lift" aria-label="Explore Heirloom Cookware">
                        <img src="https://images.unsplash.com/photo-1584990347449-39b56f8f537b?auto=format&fit=crop&w=1000&q=80" alt="Heirloom Cookware" class="bento-card-bg" loading="lazy">
                        <div class="bento-card-gradient"></div>
                        <div class="bento-card-content">
                            <span class="bento-card-num">01 / DIVISION</span>
                            <h3 class="bento-card-title" data-i18n="cat_cookware_title">Heirloom Cookware</h3>
                            <p class="bento-card-desc" data-i18n="cat_cookware_sub">Dutch Ovens · Tri-Ply Skillets · Braisers</p>
                            <span class="bento-card-arrow">→</span>
                        </div>
                    </a>

                    <!-- Bento Item 2: Artisanal Ceramics Card -->
                    <a href="/products?cat=bakeware" class="bento-card bento-medium hover-lift" aria-label="Explore Artisanal Ceramics">
                        <img src="https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=800&q=80" alt="Handcrafted Ceramics" class="bento-card-bg" loading="lazy">
                        <div class="bento-card-gradient"></div>
                        <div class="bento-card-content">
                            <span class="bento-card-num">02 / DIVISION</span>
                            <h3 class="bento-card-title" data-i18n="cat_ceramics_title">Artisanal Ceramics</h3>
                            <p class="bento-card-desc" data-i18n="cat_ceramics_sub">Reactive Stoneware · Pour-Over Bowls</p>
                            <span class="bento-card-arrow">→</span>
                        </div>
                    </a>

                    <!-- Bento Item 3: Cutlery & Tools -->
                    <a href="/products?cat=utensils" class="bento-card bento-small hover-lift" aria-label="Explore Cutlery and Prep Tools">
                        <img src="https://images.unsplash.com/photo-1588854337236-6889d631faa8?auto=format&fit=crop&w=800&q=80" alt="Cutlery and Prep Utensils" class="bento-card-bg" loading="lazy">
                        <div class="bento-card-gradient"></div>
                        <div class="bento-card-content">
                            <span class="bento-card-num">03 / DIVISION</span>
                            <h3 class="bento-card-title" data-i18n="cat_cutlery_title">Cutlery &amp; Tools</h3>
                            <p class="bento-card-desc" data-i18n="cat_cutlery_sub">Damascus Steel · Walnut Prep Utensils</p>
                            <span class="bento-card-arrow">→</span>
                        </div>
                    </a>

                    <!-- Bento Item 4: Tableware & Glassware -->
                    <a href="/products?cat=storage" class="bento-card bento-small hover-lift" aria-label="Explore Tableware and Glassware">
                        <img src="https://images.unsplash.com/photo-1574634534894-89d7576c8259?auto=format&fit=crop&w=800&q=80" alt="Tableware & Glassware" class="bento-card-bg" loading="lazy">
                        <div class="bento-card-gradient"></div>
                        <div class="bento-card-content">
                            <span class="bento-card-num">04 / DIVISION</span>
                            <h3 class="bento-card-title" data-i18n="cat_tableware_title">Tableware &amp; Glass</h3>
                            <p class="bento-card-desc" data-i18n="cat_tableware_sub">Mouth-Blown Carafes · Storage Jars</p>
                            <span class="bento-card-arrow">→</span>
                        </div>
                    </a>

                </div>

            </div>
        </section>

        <!-- ====================================================
             4. CURATED SHOP SECTION (DYNAMIC RELEASES GRID)
             ==================================================== -->
        <section id="featured" class="section section-alt" aria-label="Curated Studio Shop">
            <div class="container">

                <div class="curated-header-flex reveal-up">
                    <div>
                        <span class="section-label" data-i18n="curated_label">Studio Releases</span>
                        <h2 class="section-title"><span data-i18n="curated_title_1">Curated </span><em data-i18n="curated_title_2">Shop</em></h2>
                    </div>

                    <!-- Category Filter Tabs -->
                    <div class="curated-filter-tabs" role="tablist" aria-label="Filter shop releases">
                        <button class="curated-filter-tab active" data-tab="all" role="tab" aria-selected="true" data-i18n="tab_all">All Pieces</button>
                        <button class="curated-filter-tab" data-tab="cookware" role="tab" aria-selected="false" data-i18n="tab_cookware">Cookware</button>
                        <button class="curated-filter-tab" data-tab="ceramics" role="tab" aria-selected="false" data-i18n="tab_ceramics">Ceramics</button>
                        <button class="curated-filter-tab" data-tab="tools" role="tab" aria-selected="false" data-i18n="tab_tools">Tools &amp; Knives</button>
                    </div>
                </div>

                <!-- Product Grid Container -->
                <div class="curated-products-grid" id="curated-products-grid">
                    <!-- Populated dynamically via JavaScript -->
                </div>

                <!-- Explore All Catalog Link -->
                <div style="text-align: center; margin-top: 3.5rem;" class="reveal-up">
                    <a href="/products" class="btn btn-primary btn-lg">
                        <span data-i18n="nav_catalog">Explore Full Kitchenware Catalog (24 Pieces) ✦</span>
                    </a>
                </div>

            </div>
        </section>

        <!-- ====================================================
             5. PROVENANCE & FOUNDRY HERITAGE STORY
             ==================================================== -->
        <section id="story" class="section" aria-label="Provenance and Craftsmanship Story">
            <div class="container">
                <div class="story-grid">

                    <!-- Left: Editorial Brand Narrative -->
                    <div class="story-content reveal-left">
                        <span class="section-label" data-i18n="story_label">Foundry &amp; Provenance</span>
                        <h2 class="section-title"><span data-i18n="story_title_1">Built with Uncompromising </span><em data-i18n="story_title_2">Patience</em></h2>
                        <p class="story-lead" data-i18n="story_p1">
                            Founded in 2018, Maison &amp; Co. was established with a singular conviction: kitchen objects should outlive trends, resist engineered obsolescence, and gain beauty through daily hearthside use.
                        </p>
                        <p class="story-p" data-i18n="story_p2">
                            From our sand-casting foundries in northern France to third-generation potters in Kyoto, we marry artisanal metallurgy with modern thermodynamic engineering.
                        </p>

                        <div class="story-badges-list stagger-group">
                            <div class="story-badge-item">
                                <div class="story-badge-icon">✓</div>
                                <span data-i18n="story_badge_1">100% Recycled Iron Core</span>
                            </div>
                            <div class="story-badge-item">
                                <div class="story-badge-icon">✓</div>
                                <span data-i18n="story_badge_2">Non-Toxic Vitreous Enamel</span>
                            </div>
                            <div class="story-badge-item">
                                <div class="story-badge-icon">✓</div>
                                <span data-i18n="story_badge_3">Lifetime Transferable Warranty</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Workshop Still Photography Composition -->
                    <div class="story-media reveal-right">
                        <div class="story-img-card hover-lift">
                            <img src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=1000&q=80" alt="Artisan iron casting at foundry workshop" class="story-main-img" loading="lazy">
                            <div class="story-img-overlay"></div>
                            
                            <!-- Floating Workshop Stat Badge -->
                            <div class="story-floating-badge">
                                <span class="story-badge-num stat-counter" data-target="12">12</span>
                                <span class="story-badge-txt">Years Artisan Apprenticeship per Foundry Master</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ====================================================
             6. CHEF & CRITIC TESTIMONIALS CAROUSEL
             ==================================================== -->
        <section id="testimonials" class="section section-alt" aria-label="Chef and Customer Reviews">
            <div class="container">

                <div class="section-header reveal-up">
                    <span class="section-label" data-i18n="test_label">Culinary Acclaim</span>
                    <h2 class="section-title"><span data-i18n="test_title_1">Endorsed by </span><em data-i18n="test_title_2">Masters</em></h2>
                    <p class="section-desc" data-i18n="test_desc">Trusted by Michelin-starred kitchens and devoted home gastronomists worldwide.</p>
                </div>

                <div class="testimonials-grid stagger-group">

                    <!-- Testimonial 1 -->
                    <article class="testimonial-card hover-lift">
                        <div class="testimonial-stars stars-gold">★★★★★</div>
                        <blockquote class="testimonial-quote">
                            "The heat distribution on the Dutch Oven rivaled every century-old piece in my brigade. It retains moisture with surgical precision."
                        </blockquote>
                        <div class="testimonial-author">
                            <img src="https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&w=120&q=80" alt="Chef Laurent Vasseur" class="testimonial-avatar" loading="lazy">
                            <div>
                                <h4 class="testimonial-name">Chef Laurent Vasseur</h4>
                                <span class="testimonial-role">Executive Chef, Le Chêne · 2 Michelin Stars</span>
                            </div>
                        </div>
                    </article>

                    <!-- Testimonial 2 -->
                    <article class="testimonial-card hover-lift">
                        <div class="testimonial-stars stars-gold">★★★★★</div>
                        <blockquote class="testimonial-quote">
                            "The reactive glaze serving bowls elevate ordinary weeknight dining into an intimate aesthetic celebration. Truly heirloom craftsmanship."
                        </blockquote>
                        <div class="testimonial-author">
                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80" alt="Camille Durand" class="testimonial-avatar" loading="lazy">
                            <div>
                                <h4 class="testimonial-name">Camille Durand</h4>
                                <span class="testimonial-role">Culinary Author &amp; Food Stylist, Paris</span>
                            </div>
                        </div>
                    </article>

                    <!-- Testimonial 3 -->
                    <article class="testimonial-card hover-lift">
                        <div class="testimonial-stars stars-gold">★★★★★</div>
                        <blockquote class="testimonial-quote">
                            "Finally, a cookware company that doesn't design for planned obsolescence. The Tri-Ply Skillet is practically indestructible."
                        </blockquote>
                        <div class="testimonial-author">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=120&q=80" alt="Marcus Thorne" class="testimonial-avatar" loading="lazy">
                            <div>
                                <h4 class="testimonial-name">Marcus Thorne</h4>
                                <span class="testimonial-role">Restaurateur &amp; Artisan Baker, London</span>
                            </div>
                        </div>
                    </article>

                </div>

            </div>
        </section>

    </main>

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
         QUICK VIEW MODAL
         ======================================================== -->
    <div id="quick-view-backdrop" class="modal-backdrop" aria-hidden="true">
        <div class="quick-view-modal" role="dialog" aria-modal="true" aria-label="Product quick view">
            <button class="btn-icon modal-close-btn" id="quick-view-close" aria-label="Close modal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>

            <div class="quick-view-grid">
                <div class="quick-view-media">
                    <img id="qv-img-main" src="" alt="" class="quick-view-main-img">
                    <span id="qv-badge" class="product-tag"></span>
                </div>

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
         TOAST CONTAINER
         ======================================================== -->
    <div id="toast-container" class="toast-container" aria-live="polite"></div>

    <!-- ========================================================
         FOOTER
         ======================================================== -->
    <footer class="footer" role="contentinfo">
        <div class="container">

            <!-- Newsletter Signup Block -->
            <div class="footer-newsletter-box reveal-up">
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
            <div class="footer-grid stagger-group">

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
                        <li><a href="/products?cat=cookware" class="footer-link" data-i18n="cat_cookware_title">Cookware &amp; Pots</a></li>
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
