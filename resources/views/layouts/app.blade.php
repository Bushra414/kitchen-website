<!DOCTYPE html>
<html lang="{{ LaravelLocalization::getCurrentLocale() }}" dir="{{ LaravelLocalization::getCurrentLocaleDirection() }}"
    data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Ebadah Company — Heirloom cookware, artisan tableware, and culinary essentials designed with quiet restraint and uncompromising durability in Egypt.')">
    <meta property="og:title" content="@yield('title', 'Ebadah Company - Haute Cuisine & Culinary Arts')">
    <meta property="og:description" content="@yield('meta_description', 'Discover heirloom cookware, artisan tableware, and kitchen objects crafted to outlast trends.')">
    <meta name="theme-color" content="#141312">
    <link rel="icon" href="{{ asset('fav.jpg') }}" style="border-radius: 20%;">

    <title>@yield('title', 'Ebadah Company - Haute Cuisine & Culinary Arts')</title>

    <!-- Google Fonts: Cormorant Garamond, Plus Jakarta Sans, DM Mono, Cairo, Amiri (Arabic) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&family=Cairo+Play:wght@300;400;500;600;700;800;900&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500;1,600&family=DM+Mono:wght@400;500&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        window.EBADAH_AUTH = window.MAISON_AUTH = {
            isAuthenticated: {{ auth()->check() ? 'true' : 'false' }},
            isAdmin: {{ auth()->check() && auth()->user()->isAdmin() ? 'true' : 'false' }},
            isNewUser: {{ auth()->check() && !auth()->user()->isAdmin() && session('new_user_registered', false) ? 'true' : 'false' }},
            loginUrl: '{{ loc_route('login') }}',
            searchUrl: '{{ loc_route('search') }}',
            locale: '{{ LaravelLocalization::getCurrentLocale() }}'
        };
    </script>
    @if(session('clear_client_cart') || !auth()->check())
    <script>
        try {
            localStorage.removeItem('ebadah_cart');
            localStorage.removeItem('maison_cart');
        } catch(e) {}
    </script>
    @endif
    @stack('styles')
</head>

<body class="@yield('body_class', '')">

    <!-- Culinary Transparent Pot Preloader -->
    <x-culinary-loader />

    @php
        $isAdmin = auth()->check() && auth()->user()->isAdmin();
        $currentLocale = LaravelLocalization::getCurrentLocale();
        $otherLocale = $currentLocale === 'ar' ? 'en' : 'ar';
    @endphp

    <!-- Subtle Film Grain Overlay for Organic Texture -->
    <div class="noise-overlay" aria-hidden="true"></div>

    <!-- Accessible Skip to Content Link -->
    <a class="skip-link"
        href="#main-content">{{ $currentLocale === 'ar' ? 'الانتقال للمحتوى الرئيسي' : 'Skip to main content' }}</a>

    <!-- ========================================================
         NAVIGATION
         ======================================================== -->
    
        <header class="site-header">
            <nav id="navbar" class="navbar" role="navigation" aria-label="Main navigation">
                <div class="navbar-inner">

                    <!-- Logo -->
                    <a href="{{ loc_route('home') }}" class="nav-brand" aria-label="Ebadah Company — Home">
                        @if ($currentLocale === 'ar')
                            <img src="{{ asset('logo.jpg') }}" class="nav-logo" alt="شركة عباده للأجهزة الكهربائية">
                        @else
                            <img src="{{ asset('logo-en.jpg') }}" class="nav-logo"
                                alt="Ebadah Company — Kitchen Appliances">
                        @endif
                    </a>

                    <!-- Desktop Links: Clean & Minimal -->
                    <ul class="nav-links" role="list">
                        <li><a href="{{ loc_route('products.index') }}"
                                class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">{{ $currentLocale === 'ar' ? 'الكتالوج' : 'Catalog' }}</a>
                        </li>
                        <li><a href="{{ loc_route('home') }}#categories"
                                class="nav-link">{{ $currentLocale === 'ar' ? 'الأقسام' : 'Divisions' }}</a></li>
                        <li><a href="{{ loc_route('home') }}#story"
                                class="nav-link">{{ $currentLocale === 'ar' ? 'قصتنا' : 'Story' }}</a></li>
                        <li><a href="{{ loc_route('home') }}#location"
                                class="nav-link">{{ $currentLocale === 'ar' ? 'معرضنا' : 'Showroom' }}</a></li>
                    </ul>

                    <!-- Nav Actions: Search, (Wishlist & Cart for Customers only), Language, Account, Theme -->
                    <div class="nav-actions">
                        <!-- Live Search Trigger -->
                        <button type="button" class="btn-icon search-open-btn" aria-label="Search"
                            title="{{ $currentLocale === 'ar' ? 'بحث' : 'Search' }} (/)">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.35-4.35" />
                            </svg>
                        </button>

                        @auth
                            @if (!$isAdmin)
                                <!-- Customer Wishlist Trigger -->
                                <button type="button" class="btn-icon wishlist-open-btn" id="nav-wishlist-trigger"
                                    aria-label="Wishlist" title="{{ $currentLocale === 'ar' ? 'المفضلة' : 'Wishlist' }}">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path
                                            d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                    </svg>
                                    <span class="nav-count-badge" id="nav-wishlist-count" style="display: none;">0</span>
                                </button>

                                <!-- Customer Cart Trigger -->
                                <button type="button" class="btn-icon cart-open-btn nav-cart-btn" id="nav-cart-trigger"
                                    aria-label="Shopping Bag"
                                    title="{{ $currentLocale === 'ar' ? 'حقيبة التسوق' : 'Shopping Bag' }}">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                                        <line x1="3" y1="6" x2="21" y2="6" />
                                        <path d="M16 10a4 4 0 0 1-8 0" />
                                    </svg>
                                    <span class="nav-count-badge" id="nav-cart-count" style="display: none;">0</span>
                                </button>
                            @endif
                        @endauth

                        <!-- Language Switcher -->
                        <div class="lang-switch-wrap">
                            <a href="{{ localized_url($otherLocale) }}" class="lang-toggle-btn"
                                aria-label="Switch Language" title="Switch Language / تغيير اللغة">
                                <span class="lang-en {{ $currentLocale === 'en' ? 'lang-active' : '' }}">EN</span>
                                <span class="lang-sep">/</span>
                                <span class="lang-ar {{ $currentLocale === 'ar' ? 'lang-active' : '' }}">عربي</span>
                            </a>
                        </div>

                        <!-- Customer Profile / Admin Link -->
                        @auth
                            @if ($isAdmin)
                                <a href="{{ route('admin.dashboard') }}" class="btn-icon nav-account-badge"
                                    title="Admin Dashboard">
                                    <span
                                        style="font-family: var(--font-mono); font-size: 0.75rem; font-weight: 700; color: var(--gold);">ADM</span>
                                </a>
                            @else
                                <!-- Customer Real-Time Notification Bell & Prompt Dropdown -->
                                <div class="nav-notif-wrapper customer-notif-wrapper" style="position: relative; display: inline-flex;">
                                    <button type="button" class="btn-icon customer-notif-btn" id="nav-customer-notif-btn"
                                        aria-label="{{ $currentLocale === 'ar' ? 'الإشعارات وتنبيهات الطلبات' : 'Notifications & Order Alerts' }}"
                                        title="{{ $currentLocale === 'ar' ? 'الإشعارات وتنبيهات الطلبات' : 'Notifications & Order Alerts' }}"
                                        onclick="window.toggleCustomerNotifPopover(event)">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                                            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                                        </svg>
                                        {{-- Pulsing gold dot indicator for pending push notification acceptance --}}
                                        <span id="nav-push-nudge-dot" class="nav-push-nudge-dot" style="display: none;" title="{{ $currentLocale === 'ar' ? 'تفعيل إشعارات الطلبات' : 'Enable Order Notifications' }}"></span>
                                        {{-- Live unread notification counter badge --}}
                                        <span class="customer-notif-badge" id="customer-notif-badge" style="display: none;">0</span>
                                    </button>

                                    <!-- Customer Notification Floating Dropdown Panel -->
                                    <div id="nav-push-nudge-popover" class="customer-notif-dropdown" role="dialog" aria-modal="false"
                                        aria-label="{{ $currentLocale === 'ar' ? 'الإشعارات وتنبيهات الطلبات' : 'Notifications & Order Alerts' }}">
                                        
                                        <!-- Header -->
                                        <div class="customer-notif-header">
                                            <div class="customer-notif-header-title">
                                                <span>{{ $currentLocale === 'ar' ? 'الإشعارات وتنبيهات الطلبات' : 'Order Alerts & Notifications' }}</span>
                                                <span style="font-size: 0.7rem; color: var(--gold); font-weight: 700;">✦ LIVE</span>
                                            </div>
                                            <div class="customer-notif-actions">
                                                <button type="button" class="customer-notif-action-btn" onclick="window.markAllNotificationsRead()">
                                                    {{ $currentLocale === 'ar' ? 'تحديد الكل كمقروء' : 'Mark all read' }}
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Push Notification Prompt Banner (Clean card limited to nav bar notification icon until accepted) -->
                                        <div id="nav-push-permission-card" class="customer-push-nudge-card" style="display: none;">
                                            <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
                                                <div class="customer-push-nudge-icon">
                                                    🔔
                                                </div>
                                                <div style="flex: 1; min-width: 0;">
                                                    <div style="font-weight: 700; font-size: 0.84rem; color: var(--ink); margin-bottom: 0.2rem; line-height: 1.3;">
                                                        {{ $currentLocale === 'ar' ? 'تفعيل إشعارات الطلبات الفورية' : 'Enable Real-Time Order Push Notifications' }}
                                                    </div>
                                                    <div style="font-size: 0.76rem; color: var(--ink-2); line-height: 1.45; margin-bottom: 0.65rem;">
                                                        {{ $currentLocale === 'ar' ? 'اعرف فوراً عند شحن وتوصيل طلبك. يمكنك التفعيل في أي وقت.' : 'Know instantly when your order ships, updates, or arrives. You can accept at any time.' }}
                                                    </div>
                                                    <button type="button" class="btn btn-primary btn-sm" style="width: 100%; font-size: 0.78rem; padding: 0.45rem 0.75rem; justify-content: center; gap: 0.4rem;" onclick="window.acceptPushFromNudge()">
                                                        <span>✓ {{ $currentLocale === 'ar' ? 'تفعيل الإشعارات الآن' : 'Enable Notifications' }}</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Dynamic Notifications List -->
                                        <div class="customer-notif-list" id="customer-notif-list">
                                            <!-- Dynamic notifications rendered via FCM JS -->
                                        </div>

                                        <!-- Empty State -->
                                        <div class="customer-notif-empty" id="customer-notif-empty" style="display: none;">
                                            <div style="font-size: 1.65rem; margin-bottom: 0.35rem;">📦</div>
                                            <div style="font-weight: 600; font-size: 0.85rem; color: var(--ink); margin-bottom: 0.2rem;">
                                                {{ $currentLocale === 'ar' ? 'لا توجد إشعارات جديدة' : 'No new notifications' }}
                                            </div>
                                            <div style="font-size: 0.75rem; color: var(--ink-3);">
                                                {{ $currentLocale === 'ar' ? 'ستصلك هنا تحديثات شحن ومتابعة طلباتك لحظة بلحظة' : 'Updates on order fulfillment and delivery tracking will appear here' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Customer Profile Link -->
                                <a href="{{ route('account') }}" class="btn-icon" id="nav-account-icon-link"
                                    title="{{ auth()->user()->name }} — {{ $currentLocale === 'ar' ? 'حسابي' : 'Account' }}">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.5">
                                        <circle cx="12" cy="8" r="5" />
                                        <path d="M20 21a8 8 0 1 0-16 0" />
                                    </svg>
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn-icon"
                                title="{{ $currentLocale === 'ar' ? 'تسجيل الدخول' : 'Sign In' }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.5">
                                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                                    <polyline points="10 17 15 12 10 7" />
                                    <line x1="15" y1="12" x2="3" y2="12" />
                                </svg>
                            </a>
                        @endauth


                        <!-- Theme Toggle -->
                        <button class="btn-icon theme-toggle-btn" id="theme-toggle" aria-label="Toggle Theme"
                            title="Toggle dark / light mode">
                            <svg class="theme-icon-sun" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5">
                                <circle cx="12" cy="12" r="4" />
                                <path d="M12 2v2" />
                                <path d="M12 20v2" />
                                <path d="m4.93 4.93 1.41 1.41" />
                                <path d="m17.66 17.66 1.41 1.41" />
                                <path d="M2 12h2" />
                                <path d="M20 12h2" />
                                <path d="m6.34 17.66-1.41 1.41" />
                                <path d="m19.07 4.93-1.41 1.41" />
                            </svg>
                            <svg class="theme-icon-moon" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                            </svg>
                        </button>

                        <!-- Mobile / Tablet Hamburger Menu Button -->
                        <button class="menu-btn" id="menu-toggle" aria-label="Toggle menu" aria-expanded="false"
                            aria-controls="mobile-nav" title="Menu">
                            <span class="menu-icon-wrap" aria-hidden="true">
                                <span class="menu-bar"></span>
                                <span class="menu-bar"></span>
                            </span>
                        </button>
                    </div>

                </div>
            </nav>
        </header>
   


    <!-- ========================================================
         OFF-CANVAS BURGER MENU DRAWER
         ======================================================== -->
    <div id="mobile-nav-backdrop" class="modal-backdrop burger-drawer-backdrop" aria-hidden="true">
        <aside id="mobile-nav" class="mobile-nav burger-drawer" role="dialog" aria-modal="true"
            aria-label="Navigation Menu">

            <!-- Drawer Header -->
            <div class="drawer-header">
                <a href="{{ loc_route('home') }}" class="nav-brand" aria-label="Ebadah Company — Home">
                    @if ($currentLocale === 'ar')
                        <img src="{{ asset('logo.jpg') }}" class="nav-logo" alt="شركة عباده للأجهزة الكهربائية" style="max-height: 40px; width: auto;">
                    @else
                        <img src="{{ asset('logo-en.jpg') }}" class="nav-logo" alt="Ebadah Company — Kitchen Appliances" style="max-height: 40px; width: auto;">
                    @endif
                </a>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <button class="btn-icon drawer-close-btn" id="menu-close-btn" aria-label="Close menu"
                        title="Close menu">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M18 6 6 18M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Drawer Scrollable Body -->
            <div class="drawer-body" data-lenis-prevent>

                <!-- Search Box -->
                <div class="drawer-section drawer-search-section">
                    <div class="drawer-search-box search-open-btn">
                        <svg class="drawer-search-icon" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.35-4.35" />
                        </svg>
                        <span
                            style="color: var(--ink-3); font-size: 0.875rem;">{{ app()->getLocale() === 'ar' ? 'ابحث في أواني الطهي، السكاكين، البرطمانات...' : 'Search cookware, knives, storage jars...' }}</span>
                    </div>
                </div>

                @auth
                    @if (!$isAdmin)
                        <!-- Quick Actions Grid (Customers Only) -->
                        <div class="drawer-section">
                            <span
                                class="drawer-section-label">{{ $currentLocale === 'ar' ? 'الوصول السريع' : 'Quick Access' }}</span>
                            <div class="drawer-actions-grid">
                                <button type="button" class="drawer-action-card cart-open-btn" id="drawer-cart-trigger">
                                    <div class="drawer-card-icon-wrap">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.5">
                                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                                            <line x1="3" y1="6" x2="21" y2="6" />
                                            <path d="M16 10a4 4 0 0 1-8 0" />
                                        </svg>
                                        <span class="drawer-count-badge" id="menu-cart-count"
                                            style="display: none;">0</span>
                                    </div>
                                    <div class="drawer-card-content">
                                        <span
                                            class="drawer-card-title">{{ $currentLocale === 'ar' ? 'حقيبة التسوق' : 'Shopping Bag' }}</span>
                                        <span class="drawer-card-sub tabular" id="menu-cart-subtotal">EGP 0</span>
                                    </div>
                                </button>

                                <button type="button" class="drawer-action-card wishlist-open-btn"
                                    id="drawer-wishlist-trigger">
                                    <div class="drawer-card-icon-wrap">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.5">
                                            <path
                                                d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                        </svg>
                                        <span class="drawer-count-badge" id="menu-wishlist-count"
                                            style="display: none;">0</span>
                                    </div>
                                    <div class="drawer-card-content">
                                        <span
                                            class="drawer-card-title">{{ $currentLocale === 'ar' ? 'المفضلة' : 'Saved Wishlist' }}</span>
                                        <span
                                            class="drawer-card-sub">{{ $currentLocale === 'ar' ? 'القطع المحفوظة' : 'Saved Pieces' }}</span>
                                    </div>
                                </button>
                            </div>
                        </div>
                    @else
                        <!-- Admin Quick Link in Drawer -->
                        <div class="drawer-section">
                            <span class="drawer-section-label">Administration</span>
                            <a href="{{ route('admin.dashboard') }}" class="drawer-nav-item"
                                style="background: var(--surface-2); border: 1px solid var(--border);">
                                <span style="font-weight: 600; color: var(--gold);">⚡ Management Dashboard</span>
                            </a>
                        </div>
                    @endif
                @else
                    <!-- Guest Membership Callout in Drawer -->
                    <div class="drawer-section">
                        <div
                            style="background: var(--surface-2); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 1rem;">
                            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.35rem;">
                                <span style="color: var(--gold); font-size: 1rem;">✦</span>
                                <span
                                    style="font-weight: 600; font-size: 0.875rem; color: var(--ink);">{{ $currentLocale === 'ar' ? 'عضوية شركة عباده للأجهزة الكهربائية' : 'Ebadah Company Atelier' }}</span>
                            </div>
                            <p
                                style="font-size: 0.8125rem; color: var(--ink-3); margin-bottom: 0.75rem; line-height: 1.45;">
                                {{ $currentLocale === 'ar' ? 'سجل الدخول لتفعيل حقيبة التسوق، وحفظ القطع في المفضلة، وإتمام الطلبات.' : 'Sign in to access your shopping bag, save wishlist pieces, and place orders.' }}
                            </p>
                            <a href="{{ loc_route('login') }}" class="btn btn-primary btn-sm" style="width: 100%;">
                                {{ $currentLocale === 'ar' ? 'تسجيل الدخول' : 'Sign In' }}
                            </a>
                        </div>
                    </div>
                @endauth

                <!-- Language Switcher Section -->
                <div class="drawer-section">
                    <span class="drawer-section-label">Language / اللغة</span>
                    <div class="drawer-lang-selector" role="group">
                        <a href="{{ localized_url('en') }}"
                            class="drawer-lang-pill {{ $currentLocale === 'en' ? 'lang-active' : '' }}">
                            <span class="lang-code">EN</span>
                            <span>English</span>
                        </a>
                        <a href="{{ localized_url('ar') }}"
                            class="drawer-lang-pill {{ $currentLocale === 'ar' ? 'lang-active' : '' }}">
                            <span class="lang-code">عربي</span>
                            <span>العربية</span>
                        </a>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="drawer-section drawer-nav-section">
                    <span
                        class="drawer-section-label">{{ $currentLocale === 'ar' ? 'الأقسام والصفحات' : 'Catalog & Pages' }}</span>
                    <ul class="drawer-links-list" role="list">
                        <li><a href="{{ loc_route('home') }}"
                                class="drawer-nav-item {{ request()->routeIs('home*') ? 'active' : '' }}"><span
                                    class="drawer-nav-item-title">{{ $currentLocale === 'ar' ? 'الرئيسية' : 'Home' }}</span></a>
                        </li>
                        <li><a href="{{ loc_route('products.index') }}"
                                class="drawer-nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}"><span
                                    class="drawer-nav-item-title">{{ $currentLocale === 'ar' ? 'كتالوج المطبخ الكامل ✦' : 'All Kitchenware ✦' }}</span></a>
                        </li>
                        <li><a href="{{ loc_route('products.index', ['cat' => 'cookware']) }}"
                                class="drawer-nav-item"><span
                                    class="drawer-nav-item-title">{{ $currentLocale === 'ar' ? 'أواني الطهي والحلل' : 'Cookware & Pots' }}</span></a>
                        </li>
                        <li><a href="{{ loc_route('products.index', ['cat' => 'bakeware']) }}"
                                class="drawer-nav-item"><span
                                    class="drawer-nav-item-title">{{ $currentLocale === 'ar' ? 'أدوات الخَبز والقوالب' : 'Bakeware & Molds' }}</span></a>
                        </li>
                        <li><a href="{{ loc_route('products.index', ['cat' => 'storage']) }}"
                                class="drawer-nav-item"><span
                                    class="drawer-nav-item-title">{{ $currentLocale === 'ar' ? 'برطمانات وتخزين الطعام' : 'Food Storage & Jars' }}</span></a>
                        </li>
                        <li><a href="{{ loc_route('products.index', ['cat' => 'utensils']) }}"
                                class="drawer-nav-item"><span
                                    class="drawer-nav-item-title">{{ $currentLocale === 'ar' ? 'السكاكين والأدوات' : 'Tools & Utensils' }}</span></a>
                        </li>
                        <li><a href="{{ loc_route('products.index', ['cat' => 'organising']) }}"
                                class="drawer-nav-item"><span
                                    class="drawer-nav-item-title">{{ $currentLocale === 'ar' ? 'تنظيم المطبخ' : 'Kitchen Organising' }}</span></a>
                        </li>
                        <li><a href="{{ loc_route('products.index', ['sale' => '1']) }}"
                                class="drawer-nav-item nav-item-sale"><span
                                    class="drawer-nav-item-title">{{ $currentLocale === 'ar' ? 'العروض والتخفيضات %' : 'Special Offers & Sale %' }}</span></a>
                        </li>
                        <li><a href="{{ loc_route('home') }}#location"
                                class="drawer-nav-item"><span
                                    class="drawer-nav-item-title">{{ $currentLocale === 'ar' ? 'صالة العرض والموقع' : 'Showroom & Store Location' }}</span></a>
                        </li>
                    </ul>
                </div>

                <!-- Account / Admin Links in Drawer -->
                <div class="drawer-section">
                    <span class="drawer-section-label">{{ $currentLocale === 'ar' ? 'حسابك' : 'Account' }}</span>
                    @auth
                        <div style="padding: 0.5rem 0;">
                            <div style="font-weight: 600; font-size: 0.9375rem; margin-bottom: 0.25rem;">
                                {{ auth()->user()->name }}</div>
                            <div style="font-size: 0.8125rem; color: var(--ink-3); margin-bottom: 0.75rem;">
                                {{ auth()->user()->email }}</div>
                            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                @if ($isAdmin)
                                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-sm">Admin
                                        Dashboard</a>
                                @else
                                    <a href="{{ loc_route('account') }}"
                                        class="btn btn-secondary btn-sm">{{ $currentLocale === 'ar' ? 'طلباتي وحسابي' : 'My Orders' }}</a>
                                @endif
                                <form method="POST" action="{{ loc_route('logout') }}" style="display: inline;">
                                    @csrf
                                    <button type="submit"
                                        class="btn btn-ghost btn-sm">{{ $currentLocale === 'ar' ? 'تسجيل الخروج' : 'Sign Out' }}</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem;">
                            <a href="{{ loc_route('login') }}" class="btn btn-primary btn-sm"
                                style="flex: 1;">{{ $currentLocale === 'ar' ? 'تسجيل الدخول' : 'Sign In' }}</a>
                            <a href="{{ loc_route('register') }}" class="btn btn-secondary btn-sm"
                                style="flex: 1;">{{ $currentLocale === 'ar' ? 'إنشاء حساب' : 'Create Account' }}</a>
                        </div>
                    @endauth
                </div>

            </div>

            <!-- Drawer Footer -->
            <div class="drawer-footer">
                <div class="drawer-perks-row">
                    <span>🚚
                        {{ $currentLocale === 'ar' ? 'شحن سريع مجاني للطلبات فوق ١,٠٠٠ ج.م' : 'Free express shipping over EGP 1,000 in Egypt' }}</span>
                    <span>✦
                        {{ $currentLocale === 'ar' ? 'إرجاع مجاني لمدة ٣٠ يوماً' : '30-Day Hassle-Free Returns' }}</span>
                </div>
            </div>

        </aside>
    </div>

    <!-- ========================================================
         MAIN CONTENT INJECTION
         ======================================================== -->
    <main id="main-content">
        @yield('content')
    </main>

    @if (auth()->check() && !$isAdmin)
        <!-- ========================================================
         WISHLIST SLIDE-OVER DRAWER (CUSTOMERS ONLY)
         ======================================================== -->
        <div id="wishlist-drawer-backdrop" class="cart-drawer-backdrop" aria-hidden="true">
            <aside id="wishlist-drawer" class="cart-drawer" role="dialog" aria-label="Saved Wishlist">
                <div class="cart-drawer-header">
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" style="color: var(--gold);">
                            <path
                                d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                        </svg>
                        <h3 class="cart-drawer-title">
                            {{ $currentLocale === 'ar' ? 'قائمة المفضلة' : 'Saved Wishlist' }}</h3>
                    </div>
                    <button id="wishlist-close-btn" class="btn-icon" aria-label="Close wishlist">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M18 6 6 18M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="cart-items-list" id="wishlist-items-list" data-lenis-prevent>
                    <!-- Populated dynamically via JS -->
                </div>

                <div class="cart-drawer-footer">
                    <button class="btn btn-primary btn-lg" style="width: 100%;" id="wishlist-add-all-btn">
                        <span>{{ $currentLocale === 'ar' ? 'نقل جميع المتوفر للحقيبة' : 'Move All In-Stock to Bag' }}</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M5 12h14m-7-7 7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </aside>
        </div>

        <!-- ========================================================
         SLIDE-OVER CART DRAWER (CUSTOMERS ONLY)
         ======================================================== -->
        <div id="cart-drawer-backdrop" class="cart-drawer-backdrop" aria-hidden="true">
            <aside id="cart-drawer" class="cart-drawer" role="dialog" aria-label="Shopping Bag">

                <div class="cart-drawer-header">
                    <h3 class="cart-drawer-title">{{ $currentLocale === 'ar' ? 'حقيبة التسوق' : 'Shopping Bag' }}</h3>
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <button type="button" class="btn btn-ghost btn-sm" id="cart-clear-all-btn" onclick="window.clearCart()" style="font-size: 0.75rem; color: #ef4444; border: 1px solid rgba(239,68,68,0.25); border-radius: 4px; padding: 0.2rem 0.5rem; display: none;" title="{{ $currentLocale === 'ar' ? 'إفراغ كافة محتويات الحقيبة' : 'Empty shopping bag' }}">
                            {{ $currentLocale === 'ar' ? 'إفراغ الحقيبة' : 'Clear Bag' }}
                        </button>
                        <button id="cart-close-btn" class="btn-icon" aria-label="Close bag">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M18 6 6 18M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Free Shipping Progress -->
                <div class="cart-free-shipping">
                    <div id="cart-threshold-notice">
                        {{ $currentLocale === 'ar' ? 'أضف ١,٠٠٠ ج.م للحصول على شحن سريع مجاني داخل مصر' : 'Add EGP 1,000.00 for complimentary express shipping in Egypt' }}
                    </div>
                    <div class="cart-shipping-bar">
                        <div id="cart-shipping-fill" class="cart-shipping-fill" style="width: 0%;"></div>
                    </div>
                </div>

                <!-- Items List -->
                <div class="cart-items-list" id="cart-items-list" data-lenis-prevent>
                    <!-- Dynamically injected via JavaScript -->
                </div>

                <!-- Drawer Footer -->
                <div class="cart-drawer-footer">
                    <div class="cart-subtotal-row">
                        <span>{{ $currentLocale === 'ar' ? 'المجموع الفرعي' : 'Subtotal' }}</span>
                        <span class="cart-subtotal-amount tabular" id="cart-subtotal">EGP 0</span>
                    </div>
                    <a href="{{ route('checkout') }}" class="btn btn-primary btn-lg" style="width: 100%;">
                        <span>{{ $currentLocale === 'ar' ? 'متابعة الدفع بأمان' : 'Proceed to Checkout' }}</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M5 12h14m-7-7 7 7-7 7" />
                        </svg>
                    </a>
                    <div
                        style="display: flex; justify-content: center; gap: 1.5rem; margin-top: 1rem; font-size: 0.75rem; color: var(--ink-3);">
                        <span>🔒 256-Bit SSL Encryption</span>
                        <span>✦ 30-Day Returns</span>
                    </div>
                </div>

            </aside>
        </div>
    @endif

    <!-- ========================================================
         LIVE SEARCH MODAL OVERLAY
         ======================================================== -->
    <div id="search-modal-backdrop" class="search-modal-backdrop" aria-hidden="true" role="dialog"
        aria-label="Search culinary collection">
        <div class="search-modal">
            <form method="GET" action="{{ loc_route('search') }}" class="search-input-wrap"
                id="search-modal-form">
                <button type="submit" class="search-submit-icon-btn"
                    aria-label="{{ $currentLocale === 'ar' ? 'بحث' : 'Search' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.35-4.35" />
                    </svg>
                </button>
                <input type="text" name="q" id="search-input" class="search-input"
                    placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث عن أواني الطهي، السكاكين، البرطمانات...' : 'Search cookware, knives, storage jars...' }}"
                    autocomplete="off">
                <button type="button" id="search-close-btn" class="btn-icon" aria-label="Close search">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
            </form>
            <div id="search-results-box" class="search-results-box" data-lenis-prevent>
                <!-- Populated dynamically via JS -->
            </div>
        </div>
    </div>

    <!-- ========================================================
         QUICK VIEW MODAL
         ======================================================== -->
    <div id="quick-view-backdrop" class="modal-backdrop" aria-hidden="true">
        <div class="quick-view-modal" role="dialog" aria-modal="true" aria-label="Product quick view" data-lenis-prevent>
            <button class="btn-icon modal-close-btn" id="quick-view-close" aria-label="Close modal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </button>

            <div class="quick-view-grid">
                <div class="quick-view-media">
                    <img id="qv-img-main" src="" alt="" class="quick-view-main-img">
                    <span id="qv-badge" class="product-tag" style="display: none;"></span>
                </div>

                <div class="quick-view-info">
                    <span id="qv-category" class="product-card-cat"></span>
                    <h2 id="qv-title" class="quick-view-title"></h2>
                    <div class="quick-view-brand-row">
                        <span><span>{{ app()->getLocale() === 'ar' ? 'العلامة التجارية:' : 'Brand:' }}</span> <strong
                                id="qv-brand" style="color: var(--ink);"></strong></span>
                        <span>·</span>
                        <span><span>{{ app()->getLocale() === 'ar' ? 'المادة:' : 'Material:' }}</span> <strong
                                id="qv-material" style="color: var(--ink);"></strong></span>
                    </div>

                    <div class="quick-view-rating-row">
                        <span class="stars-gold" id="qv-stars">★★★★★</span>
                        <span id="qv-rating-text" style="font-size: 0.8125rem; color: var(--ink-2);"></span>
                    </div>

                    <div class="quick-view-price-row">
                        <span id="qv-price-curr" class="quick-view-price tabular"></span>
                        <span id="qv-price-old" class="product-price-old tabular"></span>
                        <span id="qv-discount-pill" class="discount-pill" style="display: none;"></span>
                    </div>

                    <p id="qv-desc" class="quick-view-desc"></p>

                    <div class="quick-view-stock-badge">
                        <span class="stock-dot"></span>
                        <span>{{ app()->getLocale() === 'ar' ? 'متوفر بالمخزن — جاهز للشحن السريع في مصر' : 'In Stock — Ready for Express Dispatch in Egypt' }}</span>
                    </div>

                    @auth
                        @if (!$isAdmin)
                            <div class="quick-view-actions">
                                <div class="qty-counter-box">
                                    <button class="qty-btn" id="qv-qty-dec">−</button>
                                    <span class="qty-num" id="qv-qty-val">1</span>
                                    <button class="qty-btn" id="qv-qty-inc">+</button>
                                </div>
                                <button class="btn btn-primary btn-lg" id="qv-add-cart-btn" style="flex: 1;">
                                    <span>{{ app()->getLocale() === 'ar' ? 'أضف إلى حقيبة التسوق' : 'Add to Shopping Bag' }}</span>
                                </button>
                                <button class="btn-icon" id="qv-wishlist-btn" aria-label="Save to Wishlist"
                                    style="width: 3rem; height: 3rem;">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.5">
                                        <path
                                            d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                    </svg>
                                </button>
                            </div>
                        @else
                            <div class="quick-view-actions">
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-lg"
                                    style="flex: 1; text-align: center;">
                                    <span>⚡ Admin Management Portal</span>
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="quick-view-actions">
                            <a href="{{ loc_route('login') }}" class="btn btn-primary btn-lg"
                                style="flex: 1; text-align: center;">
                                <span>{{ app()->getLocale() === 'ar' ? 'تسجيل الدخول للشراء وحفظ المفضلة' : 'Sign In to Purchase & Save' }}</span>
                            </a>
                        </div>
                    @endauth

                    <div class="quick-view-perks">
                        <span>🔒 100% Genuine Certified</span>
                        <span>✦ 30-Day Hassle-Free Returns</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================
         GOEY TOAST CONTAINER & SVG BLOB FILTER
         ======================================================== -->
    <div id="goey-toast-container" class="goey-toast-container" aria-live="polite"></div>
    <svg style="position: absolute; width: 0; height: 0; pointer-events: none;" aria-hidden="true">
        <defs>
            <filter id="gooey-filter">
                <feGaussianBlur in="SourceGraphic" stdDeviation="6" result="blur" />
                <feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 19 -9"
                    result="goo" />
                <feComposite in="SourceGraphic" in2="goo" operator="atop" />
            </filter>
        </defs>
    </svg>

    <!-- ========================================================
         FOOTER
         ======================================================== -->
    <footer class="footer" role="contentinfo">
        <div class="container">



            <!-- Footer Links Columns -->
            <div class="footer-grid stagger-group">

                <!-- Col 1: Brand & Logo -->
                <div class="footer-brand-col">
                    <a href="{{ loc_route('home') }}" class="footer-brand" aria-label="Ebadah Company — Home">
                        @if ($currentLocale === 'ar')
                            <img src="{{ asset('logo.jpg') }}" class="footer-logo" alt="شركة عباده للأجهزة الكهربائية">
                        @else
                            <img src="{{ asset('logo-en.jpg') }}" class="footer-logo" alt="Ebadah Company — Kitchen Appliances">
                        @endif
                    </a>
                    <p class="footer-brand-desc">
                        {{ $currentLocale === 'ar'
                            ? 'شركة عباده للأجهزة الكهربائية وأدوات المطبخ — أواني طهي فاخرة، أدوات تحضير احترافية، وحلول تخزين طعام استثنائية مصممة بأناقة وجودة تدوم لأجيال.'
                            : 'Ebadah Company — Curated professional-grade cookware, artisanal food storage, prep cutlery, and contemporary kitchen solutions engineered for culinary excellence.' }}
                    </p>
                    <div style="display: flex; gap: 0.75rem; align-items: center; font-size: 0.8125rem; color: var(--ink-on-dark-2); flex-wrap: wrap;">
                        <span>✦ {{ $currentLocale === 'ar' ? 'جودة معتمدة' : 'Heirloom Quality' }}</span>
                        <span>•</span>
                        <span>🚚 {{ $currentLocale === 'ar' ? 'شحن سريع بمصر' : 'Express Delivery' }}</span>
                    </div>
                </div>

                <!-- Col 2: Customer Service -->
                <div>
                    <h4 class="footer-col-title">
                        {{ $currentLocale === 'ar' ? 'خدمة العملاء' : 'Customer Service' }}</h4>
                    <ul class="footer-links">
                        <li><a href="{{ loc_route('products.index') }}"
                                class="footer-link">{{ $currentLocale === 'ar' ? 'تصفح الكتالوج' : 'Browse Catalog' }}</a>
                        </li>
                        <li><a href="{{ route('checkout') }}"
                                class="footer-link">{{ $currentLocale === 'ar' ? 'الدفع الآمن' : 'Secure Checkout' }}</a>
                        </li>
                        <li><a href="{{ route('account') }}"
                                class="footer-link">{{ $currentLocale === 'ar' ? 'حسابي وطلباتي' : 'My Account & Orders' }}</a>
                        </li>
                        <li><a href="mailto:contact@ebadahcompany.com"
                                class="footer-link">{{ $currentLocale === 'ar' ? 'مكتب الاستفسارات' : 'Concierge Desk' }}</a>
                        </li>
                    </ul>
                </div>

                <!-- Col 3: Shopping Categories -->
                <div>
                    <h4 class="footer-col-title">
                        {{ $currentLocale === 'ar' ? 'الأقسام المختارة' : 'Curated Divisions' }}</h4>
                    <ul class="footer-links">
                        <li><a href="{{ loc_route('products.index', ['cat' => 'cookware']) }}"
                                class="footer-link">{{ $currentLocale === 'ar' ? 'أواني الطهي والحلل' : 'Cookware & Pots' }}</a>
                        </li>
                        <li><a href="{{ loc_route('products.index', ['cat' => 'bakeware']) }}"
                                class="footer-link">{{ $currentLocale === 'ar' ? 'أدوات الخَبز والقوالب' : 'Bakeware & Molds' }}</a>
                        </li>
                        <li><a href="{{ loc_route('products.index', ['cat' => 'storage']) }}"
                                class="footer-link">{{ $currentLocale === 'ar' ? 'برطمانات وتخزين الطعام' : 'Food Storage & Jars' }}</a>
                        </li>
                        <li><a href="{{ loc_route('products.index', ['cat' => 'utensils']) }}"
                                class="footer-link">{{ $currentLocale === 'ar' ? 'السكاكين والأدوات' : 'Tools & Utensils' }}</a>
                        </li>
                        <li><a href="{{ loc_route('products.index', ['cat' => 'organising']) }}"
                                class="footer-link">{{ $currentLocale === 'ar' ? 'تنظيم وترتيب المطبخ' : 'Kitchen Organising' }}</a>
                        </li>
                    </ul>
                </div>

                <!-- Col 4: Trust & Payment -->
                <div>
                    <h4 class="footer-col-title">
                        {{ $currentLocale === 'ar' ? 'دفع آمن وضمان كامل' : 'Safe & Certified' }}</h4>
                    <p
                        style="font-size: 0.8125rem; color: var(--ink-on-dark-2); line-height: 1.6; margin-bottom: 1rem;">
                        {{ $currentLocale === 'ar' ? 'نقبل الدفع ببطاقات فيزا، ماستركارد، ميزة والدفع نقداً عند الاستلام في كافة محافظات مصر.' : 'We accept Visa, Mastercard, Meeza, and Cash on Delivery across all Egyptian governorates.' }}
                    </p>
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1rem;">
                        <span class="payment-badge">💳 Visa / Mastercard</span>
                        <span class="payment-badge">🇪🇬 Meeza</span>
                        <span class="payment-badge">💵 Cash On Delivery</span>
                    </div>
                    <ul class="footer-links">
                        <li><a href="{{ loc_route('home') }}#location"
                                class="footer-link">{{ $currentLocale === 'ar' ? 'زيارة صالة العرض' : 'Visit Our Showroom' }}</a>
                        </li>
                        <li><a href="{{ loc_route('home') }}#story"
                                class="footer-link">{{ $currentLocale === 'ar' ? 'عن شركة عباده' : 'About Ebadah Company' }}</a>
                        </li>
                        <li><a href="{{ route('admin.dashboard') }}"
                                class="footer-link">{{ $currentLocale === 'ar' ? 'بوابة الإدارة' : 'Management Portal' }}</a>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Bottom Copyright & Currency -->
            <div class="footer-bottom-bar">
                <div>&copy; {{ date('Y') }} {{ app()->getLocale() === 'ar' ? 'شركة عباده للأجهزة الكهربائية وأدوات المطبخ. جميع الحقوق محفوظة.' : 'Ebadah Company Kitchenware & Appliances. All rights reserved.' }}
                </div>
                <div style="display: flex; gap: 1.5rem; align-items: center;">
                    <span>Currency: <strong class="tabular">EGP (جنيه)</strong></span>
                    <span>📍 Egypt &amp; Middle East</span>
                </div>
            </div>

        </div>
    </footer>

    @stack('scripts')
</body>

</html>
