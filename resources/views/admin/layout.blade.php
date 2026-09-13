<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ebadah Company — Management Dashboard')</title>

    <!-- Theme Initializer: Prevent White Flash -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('maison_theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const theme = savedTheme ? savedTheme : (prefersDark ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>

    <!-- Google Fonts: Plus Jakarta Sans & DM Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Cormorant+Garamond:wght@600;700&family=DM+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Chart.js for data visualization -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <script>
        window.EBADAH_AUTH = window.MAISON_AUTH = {
            isAuthenticated: {{ auth()->check() ? 'true' : 'false' }},
            isAdmin: true,
            locale: '{{ app()->getLocale() }}'
        };
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>


<body class="admin-body" data-lenis-prevent>

    <!-- Culinary Transparent Pot Preloader -->
    <x-culinary-loader />

    <!-- Admin Shell Wrapper -->
    <div class="admin-shell" data-lenis-prevent>
        <!-- Sidebar Navigation -->
        <aside class="admin-sidebar" id="admin-sidebar">
            <div class="admin-sidebar-header">
                <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                    <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                        <span>{{ __('admin.brand') }}</span> <span style="color: var(--gold);">{{ __('admin.company') }}</span>
                        <span class="admin-badge">{{ __('admin.admin_badge') }}</span>
                    </a>
                    <button type="button" class="btn-icon admin-sidebar-close" id="admin-sidebar-close" aria-label="Close sidebar">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"/>
                            <line x1="6" y1="6" x2="18" y2="18"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Navigation Links List -->
            <nav class="admin-nav" data-lenis-prevent>
                <div class="admin-nav-section-title">{{ __('admin.nav.store_control') }}</div>

                <a href="{{ route('admin.dashboard') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <rect width="7" height="9" x="3" y="3" rx="1" />
                        <rect width="7" height="5" x="14" y="3" rx="1" />
                        <rect width="7" height="9" x="14" y="12" rx="1" />
                        <rect width="7" height="5" x="3" y="16" rx="1" />
                    </svg>
                    <span>{{ __('admin.nav.dashboard') }}</span>
                </a>

                <a href="{{ route('admin.products.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="m7.5 4.27 9 5.15" />
                        <path
                            d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                        <path d="m3.3 7 8.7 5 8.7-5" />
                        <path d="M12 22V12" />
                    </svg>
                    <span>{{ __('admin.nav.products') }}</span>
                </a>

                <a href="{{ route('admin.categories.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path
                            d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z" />
                    </svg>
                    <span>{{ __('admin.nav.categories') }}</span>
                </a>

                <a href="{{ route('admin.orders.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <circle cx="8" cy="21" r="1" />
                        <circle cx="19" cy="21" r="1" />
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                    </svg>
                    <span>{{ __('admin.nav.orders') }}</span>
                </a>

                <a href="{{ route('admin.shipping.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.shipping.*') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/>
                        <path d="M15 18H9"/>
                        <path d="M19 18h2a1 1 0 0 0 1-1v-5.5a1.5 1.5 0 0 0-.44-1.06L18.5 7.38A1.5 1.5 0 0 0 17.44 7H14"/>
                        <circle cx="17" cy="18" r="2"/>
                        <circle cx="7" cy="18" r="2"/>
                    </svg>
                    <span>{{ __('admin.nav.shipping') }}</span>
                </a>

                <a href="{{ route('admin.reports.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="20" x2="18" y2="10" />
                        <line x1="12" y1="20" x2="12" y2="4" />
                        <line x1="6" y1="20" x2="6" y2="14" />
                    </svg>
                    <span>{{ __('admin.nav.reports') }}</span>
                </a>

                <a href="{{ route('admin.reviews.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                    </svg>
                    <span>{{ __('admin.nav.reviews') }}</span>
                </a>

                <div class="admin-nav-section-title" style="margin-top: 1.5rem;">{{ __('admin.nav.marketing_deals') }}</div>

                <a href="{{ route('admin.deals.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.deals.*') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path
                            d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                    </svg>
                    <span>{{ __('admin.nav.deals') }}</span>
                </a>

                <a href="{{ route('admin.promotions.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.promotions.*') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="m2 9 3-3 3 3" />
                        <path d="M13 5h7a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-7" />
                        <path d="m22 15-3 3-3-3" />
                        <path d="M11 19H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h7" />
                    </svg>
                    <span>{{ __('admin.nav.promo_codes') }}</span>
                </a>

                @if(auth()->check() && auth()->user()->hasRole('super_admin'))
                    <div class="admin-nav-section-title" style="margin-top: 1.5rem;">{{ __('admin.nav.system_admin') }}</div>

                    <a href="{{ route('admin.users.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                        <span>{{ __('admin.nav.admin_users') }}</span>
                    </a>
                @endif

                <div class="admin-nav-section-title" style="margin-top: 1.5rem;">{{ __('admin.nav.quick_shortcuts') }}</div>

                <a href="{{ route('admin.set-locale', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="admin-nav-link" style="color: var(--gold);">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="2" y1="12" x2="22" y2="12"></line>
                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                    </svg>
                    <span>{{ app()->getLocale() === 'ar' ? 'English (EN)' : 'العربية (AR)' }}</span>
                </a>

                <a href="{{ loc_route('home') }}" target="_blank" class="admin-nav-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                        <polyline points="15 3 21 3 21 9" />
                        <line x1="10" y1="14" x2="21" y2="3" />
                    </svg>
                    <span>{{ __('admin.nav.live_storefront') }}</span>
                </a>
            </nav>

            <!-- Sidebar User Profile Footer -->
            <div class="admin-sidebar-footer">
                <div class="admin-user-info">
                    <div class="admin-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}</div>
                    <div style="overflow: hidden;">
                        <div
                            style="font-weight: 600; font-size: 0.875rem; white-space: nowrap; text-overflow: ellipsis; overflow: hidden; color: var(--ink);">
                            {{ auth()->user()->name }}</div>
                        <div style="font-size: 0.75rem; color: var(--gold);">
                            {{ auth()->user()->hasRole('super_admin') ? __('admin.super_administrator') : __('admin.administrator') }}
                        </div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-icon" title="{{ __('admin.sign_out') }}"
                        style="width: 2.25rem; height: 2.25rem; color: var(--ink-2);">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Mobile Sidebar Backdrop -->
        <div class="admin-sidebar-backdrop" id="admin-sidebar-backdrop"></div>

        <!-- Main Content Area -->
        <div class="admin-main" data-lenis-prevent>

            <!-- Top App Bar -->
            <header class="admin-topbar">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <button type="button" class="btn-icon admin-sidebar-toggle-btn" id="admin-sidebar-toggle" aria-label="{{ __('admin.toggle_sidebar') }}">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <line x1="3" y1="12" x2="21" y2="12" />
                            <line x1="3" y1="6" x2="21" y2="6" />
                            <line x1="3" y1="18" x2="21" y2="18" />
                        </svg>
                    </button>
                    <div class="admin-page-title">
                        <h2>@yield('page_title', __('admin.nav.dashboard'))</h2>
                    </div>
                </div>

                <div class="admin-topbar-actions">
                    <!-- Real-Time Push Notification Bell -->
                    <div class="admin-notif-wrapper" id="admin-notif-wrapper">
                        <button type="button" class="btn-icon admin-notif-btn" id="admin-notif-btn" aria-label="Notifications" title="Live Store Notifications" onclick="window.toggleAdminNotifPopover ? window.toggleAdminNotifPopover(event) : null">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                                <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                            </svg>
                            <span class="admin-notif-badge" id="admin-notif-badge">0</span>
                        </button>

                        <!-- Notification Floating Dropdown Panel -->
                        <div class="admin-notif-dropdown" id="admin-notif-dropdown">
                            <div class="admin-notif-header">
                                <div class="admin-notif-header-title">
                                    <span>{{ app()->getLocale() === 'ar' ? 'الإشعارات الفورية' : 'Live Notifications' }}</span>
                                    <span style="font-size: 0.75rem; color: var(--gold); font-weight: 700;">✦ FCM</span>
                                </div>
                                <div class="admin-notif-actions">
                                    <button type="button" class="admin-notif-action-btn" onclick="window.markAllNotificationsRead()">
                                        {{ app()->getLocale() === 'ar' ? 'تحديد الكل كمقروء' : 'Mark all read' }}
                                    </button>
                                </div>
                            </div>

                            <!-- Notification List Container -->
                            <div class="admin-notif-list" id="admin-notif-list">
                                <!-- Dynamic notifications rendered via FCM JS -->
                            </div>

                            <!-- Empty State -->
                            <div class="admin-notif-empty" id="admin-notif-empty">
                                <div style="font-size: 1.75rem; margin-bottom: 0.35rem;">🔔</div>
                                <div style="font-weight: 600; color: var(--ink); margin-bottom: 0.2rem;">
                                    {{ app()->getLocale() === 'ar' ? 'لا توجد إشعارات جديدة' : 'No new notifications' }}
                                </div>
                                <div style="font-size: 0.75rem; color: var(--ink-3);">
                                    {{ app()->getLocale() === 'ar' ? 'ستصلك التنبيهات الفورية فور تسجيل طلبات جديدة أو تقييمات' : 'Real-time alerts will appear here when orders or reviews arrive' }}
                                </div>
                            </div>

                            <!-- Footer Actions: Test Push & Permission Trigger -->
                            <div class="admin-notif-footer">
                                <button type="button" class="btn btn-secondary btn-sm fcm-enable-btn" onclick="window.requestNotificationPermission()" style="font-size: 0.75rem; padding: 0.3rem 0.6rem;">
                                    <span>🔔 {{ app()->getLocale() === 'ar' ? 'تفعيل إشعارات المتصفح' : 'Enable Desktop Push' }}</span>
                                </button>
                                <button type="button" class="btn btn-secondary btn-sm" onclick="window.sendTestNotification()" style="font-size: 0.75rem; padding: 0.3rem 0.6rem;">
                                    <span>🚀 {{ app()->getLocale() === 'ar' ? 'إرسال تجريبي' : 'Test Push' }}</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Language Toggle Switcher -->
                    <a href="{{ route('admin.set-locale', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" 
                        class="btn-icon admin-lang-btn" 
                        title="{{ __('admin.toggle_language') }}"
                        aria-label="{{ __('admin.toggle_language') }}">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="2" y1="12" x2="22" y2="12"></line>
                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                        </svg>
                        <span class="admin-lang-code">{{ __('admin.language_name') }}</span>
                    </a>

                    <!-- Light / Dark Mode Toggle Button -->
                    <button type="button" class="btn-icon" id="theme-toggle" aria-label="{{ __('admin.toggle_theme') }}"
                        title="{{ __('admin.toggle_theme') }}">
                        <!-- Sun icon for dark mode (click to switch to light) -->
                        <svg class="theme-icon-sun" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2">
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
                        <!-- Moon icon for light mode (click to switch to dark) -->
                        <svg class="theme-icon-moon" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                        </svg>
                    </button>

                    <!-- Live Store Link -->
                    <a href="{{ loc_route('home') }}" target="_blank" class="btn btn-secondary btn-sm admin-storefront-btn"
                        style="height: 38px;">
                        <span class="admin-storefront-btn-text">{{ __('admin.storefront') }}</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                            <polyline points="15 3 21 3 21 9" />
                            <line x1="10" y1="14" x2="21" y2="3" />
                        </svg>
                    </a>
                </div>
            </header>

            <!-- Page Body -->
            <div class="admin-content">
                @if (session('success'))
                    <div class="alert alert-success"
                        style="margin-bottom: 1.5rem; padding: 1rem 1.25rem; border-radius: 0.75rem; background: oklch(68% 0.14 75 / 0.15); border: 1px solid var(--gold); color: var(--ink); font-size: 0.875rem; display: flex; align-items: center; gap: 0.75rem;">
                        <span style="color: var(--gold); font-size: 1.125rem;">✦</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger"
                        style="margin-bottom: 1.5rem; padding: 1rem 1.25rem; border-radius: 0.75rem; background: oklch(62% 0.16 45 / 0.2); border: 1px solid var(--terracotta); color: var(--ink); font-size: 0.875rem; display: flex; align-items: center; gap: 0.75rem;">
                        <span style="color: var(--terracotta); font-size: 1.125rem;">⚠</span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('admin_content')
            </div>

        </div>

    </div>

    <!-- Goey Toast Container -->
    <div id="goey-toast-container" class="goey-toast-container" aria-live="polite"></div>

    <!-- Mobile Drawer & Admin Shell Controller -->
    <script>
        (function() {
            const sidebar = document.getElementById('admin-sidebar');
            const toggleBtn = document.getElementById('admin-sidebar-toggle');
            const closeBtn = document.getElementById('admin-sidebar-close');
            const backdrop = document.getElementById('admin-sidebar-backdrop');

            function openDrawer() {
                if (sidebar) sidebar.classList.add('drawer-open');
                if (backdrop) backdrop.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeDrawer() {
                if (sidebar) sidebar.classList.remove('drawer-open');
                if (backdrop) backdrop.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (sidebar && sidebar.classList.contains('drawer-open')) {
                        closeDrawer();
                    } else {
                        openDrawer();
                    }
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    closeDrawer();
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', function() {
                    closeDrawer();
                });
            }

            // Close on Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && sidebar && sidebar.classList.contains('drawer-open')) {
                    closeDrawer();
                }
            });

            // Close drawer when clicking a navigation link on mobile
            if (sidebar) {
                sidebar.querySelectorAll('.admin-nav-link').forEach(function(link) {
                    link.addEventListener('click', function() {
                        if (window.innerWidth < 1024) {
                            closeDrawer();
                        }
                    });
                });
            }

            // Reset drawer state on window resize if transitioning to desktop
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 1024 && sidebar && sidebar.classList.contains('drawer-open')) {
                    closeDrawer();
                }
            });
        })();
    </script>

    <!-- Admin AJAX DataTables Interceptor -->
    <script>
        (function() {
            let activeFetchController = null;

            function syncUIWithUrl(urlStr) {
                try {
                    const parsedUrl = new URL(urlStr, window.location.origin);
                    const params = parsedUrl.searchParams;

                    // Sync filter form inputs
                    const form = document.querySelector('.admin-datatable-form');
                    if (form) {
                        form.querySelectorAll('input:not([type="submit"]):not([type="button"]):not([type="hidden"])').forEach(input => {
                            if (input.name) {
                                input.value = params.get(input.name) || '';
                            }
                        });

                        form.querySelectorAll('select').forEach(select => {
                            if (select.name) {
                                const val = params.get(select.name) || '';
                                select.value = val;
                            }
                        });

                        const hiddenStatus = form.querySelector('input[name="status"]');
                        if (hiddenStatus) {
                            hiddenStatus.value = params.get('status') || '';
                        }
                    }

                    // Sync status tabs (e.g. Orders page)
                    const currentStatus = params.get('status') || '';
                    document.querySelectorAll('[data-ajax-nav="true"]').forEach(tab => {
                        const tabStatus = tab.dataset.status || '';
                        if (tabStatus === currentStatus) {
                            tab.classList.remove('btn-secondary');
                            tab.classList.add('btn-primary');
                        } else {
                            tab.classList.remove('btn-primary');
                            tab.classList.add('btn-secondary');
                        }
                    });

                    // Sync reset button visibility
                    const resetBtn = document.querySelector('.admin-reset-btn');
                    if (resetBtn) {
                        let hasFilter = false;
                        for (const [k, v] of params.entries()) {
                            if (k !== 'page' && v.trim() !== '') {
                                hasFilter = true;
                                break;
                            }
                        }
                        resetBtn.style.display = hasFilter ? '' : 'none';
                    }
                } catch (err) {
                    console.error('Error syncing UI state:', err);
                }
            }

            async function fetchDataTable(url, pushState = true, scrollToTop = false) {
                const container = document.getElementById('admin-table-container');
                if (!container) return;

                if (activeFetchController) {
                    activeFetchController.abort();
                }
                activeFetchController = new AbortController();

                container.style.transition = 'opacity 0.15s ease';
                container.style.opacity = '0.4';
                container.style.pointerEvents = 'none';

                try {
                    const response = await fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        signal: activeFetchController.signal
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();

                    if (data.html !== undefined) {
                        container.innerHTML = data.html;
                    }

                    if (data.total !== undefined) {
                        const countPill = document.getElementById('admin-count-pill');
                        if (countPill) {
                            countPill.textContent = data.total;
                        }
                    }

                    if (pushState) {
                        window.history.pushState({ ajaxDataTable: true, url: url }, '', url);
                    }

                    syncUIWithUrl(url);

                    if (scrollToTop) {
                        const rect = container.getBoundingClientRect();
                        if (rect.top < 0) {
                            container.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                    }
                } catch (error) {
                    if (error.name !== 'AbortError') {
                        console.warn('AJAX DataTable update failed, performing full page load:', error);
                        window.location.href = url;
                    }
                } finally {
                    container.style.opacity = '1';
                    container.style.pointerEvents = 'auto';
                }
            }

            // 1. Intercept Filter & Search form submissions
            document.addEventListener('submit', function(e) {
                const form = e.target.closest('.admin-datatable-form');
                if (!form) return;

                e.preventDefault();
                const formData = new FormData(form);
                const params = new URLSearchParams();

                for (const [key, value] of formData.entries()) {
                    if (value !== null && String(value).trim() !== '') {
                        params.append(key, String(value).trim());
                    }
                }

                const baseUrl = form.getAttribute('action') || window.location.pathname;
                const queryString = params.toString();
                const targetUrl = queryString ? `${baseUrl}?${queryString}` : baseUrl;

                fetchDataTable(targetUrl, true, false);
            });

            // 2. Intercept changes on selects inside .admin-datatable-form
            document.addEventListener('change', function(e) {
                const select = e.target.closest('.admin-datatable-form select');
                if (select && select.form) {
                    if (select.form.requestSubmit) {
                        select.form.requestSubmit();
                    } else {
                        select.form.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
                    }
                }
            });

            // 3. Intercept clicks (Pagination, Status Tabs, Reset Buttons)
            document.addEventListener('click', function(e) {
                // Check if inside container pagination links
                const paginationLink = e.target.closest('#admin-table-container nav a, #admin-table-container .pagination a, #admin-table-container a[rel="prev"], #admin-table-container a[rel="next"]');
                if (paginationLink && paginationLink.href) {
                    const href = paginationLink.getAttribute('href');
                    if (href && !href.startsWith('#') && !href.startsWith('javascript:')) {
                        e.preventDefault();
                        fetchDataTable(paginationLink.href, true, true);
                        return;
                    }
                }

                // Check status tab pill links
                const tabLink = e.target.closest('[data-ajax-nav="true"]');
                if (tabLink && tabLink.href) {
                    const href = tabLink.href;
                    if (href && !href.startsWith('#') && !href.startsWith('javascript:')) {
                        e.preventDefault();
                        fetchDataTable(tabLink.href, true, false);
                        return;
                    }
                }

                // Check reset button
                const resetLink = e.target.closest('.admin-reset-btn');
                if (resetLink && resetLink.href) {
                    const href = resetLink.getAttribute('href');
                    if (href && !href.startsWith('#') && !href.startsWith('javascript:')) {
                        e.preventDefault();
                        const form = document.querySelector('.admin-datatable-form');
                        if (form) {
                            form.reset();
                            form.querySelectorAll('input:not([type="submit"]):not([type="button"])').forEach(i => i.value = '');
                            form.querySelectorAll('select').forEach(s => s.selectedIndex = 0);
                        }
                        fetchDataTable(resetLink.href, true, false);
                        return;
                    }
                }
            });

            // 4. Handle Browser Back & Forward (Popstate)
            window.addEventListener('popstate', function() {
                if (document.getElementById('admin-table-container')) {
                    fetchDataTable(window.location.href, false, false);
                }
            });
        })();
    </script>

    @stack('scripts')
</body>

</html>

