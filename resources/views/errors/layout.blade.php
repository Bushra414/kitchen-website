<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Error') — Ebadah Company</title>

    <!-- Theme Initializer -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('maison_theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const theme = savedTheme ? savedTheme : (prefersDark ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Cormorant+Garamond:wght@600;700&family=DM+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --error-bg: oklch(98.5% 0.003 85);
            --error-surface: oklch(100% 0 0);
            --error-ink: oklch(12% 0.004 85);
            --error-ink-muted: oklch(49% 0.004 85);
            --error-gold: oklch(55% 0.22 25);
            --error-gold-glow: oklch(55% 0.22 25 / 0.18);
            --error-border: oklch(89% 0.005 85);
            --error-font-display: 'Cormorant Garamond', Georgia, serif;
            --error-font-sans: 'Plus Jakarta Sans', system-ui, sans-serif;
            --error-font-mono: 'DM Mono', monospace;
        }

        [data-theme="dark"] {
            --error-bg: oklch(12% 0.004 85);
            --error-surface: oklch(14.5% 0.004 85);
            --error-ink: oklch(98.5% 0.003 85);
            --error-ink-muted: oklch(70% 0.006 85);
            --error-gold: oklch(55% 0.22 25);
            --error-gold-glow: oklch(55% 0.22 25 / 0.25);
            --error-border: oklch(22% 0.005 85);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--error-font-sans);
            background-color: var(--error-bg);
            color: var(--error-ink);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow-x: hidden;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .error-header {
            padding: 1.5rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--error-border);
        }

        .error-brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            color: var(--error-ink);
            font-family: var(--error-font-display);
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .error-brand span.highlight {
            color: var(--error-gold);
        }

        .error-brand-badge {
            font-family: var(--error-font-mono);
            font-size: 0.65rem;
            padding: 0.2rem 0.5rem;
            border-radius: 9999px;
            background: var(--error-gold-glow);
            color: var(--error-gold);
            font-weight: 600;
            letter-spacing: 0.05em;
        }

        .error-actions-top {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .theme-btn {
            background: var(--error-surface);
            border: 1px solid var(--error-border);
            color: var(--error-ink);
            padding: 0.5rem 0.75rem;
            border-radius: 0.5rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8125rem;
            font-family: var(--error-font-sans);
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .theme-btn:hover {
            border-color: var(--error-gold);
        }

        .error-main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 1.5rem;
            position: relative;
        }

        .error-background-glow {
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, var(--error-gold-glow) 0%, transparent 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
            z-index: 0;
        }

        .error-card {
            position: relative;
            z-index: 1;
            background: var(--error-surface);
            border: 1px solid var(--error-border);
            border-radius: 1.25rem;
            padding: 3rem 2.5rem;
            max-width: 580px;
            width: 100%;
            text-align: center;
            box-shadow: 0 20px 50px -10px oklch(0% 0 0 / 0.1);
        }

        .error-code-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-family: var(--error-font-mono);
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--error-gold);
            background: var(--error-gold-glow);
            padding: 0.35rem 1rem;
            border-radius: 9999px;
            margin-bottom: 1.5rem;
            letter-spacing: 0.05em;
            border: 1px solid var(--error-gold);
        }

        .error-icon-wrapper {
            width: 80px;
            height: 80px;
            border-radius: 1.25rem;
            background: var(--error-gold-glow);
            color: var(--error-gold);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .error-title {
            font-family: var(--error-font-display);
            font-size: 2.25rem;
            line-height: 1.15;
            font-weight: 700;
            margin-bottom: 0.75rem;
            color: var(--error-ink);
        }

        .error-description {
            font-size: 0.9375rem;
            line-height: 1.6;
            color: var(--error-ink-muted);
            margin-bottom: 2rem;
            max-width: 440px;
            margin-inline: auto;
        }

        .error-buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.875rem;
            flex-wrap: wrap;
        }

        .btn-error-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: var(--error-gold);
            color: #FFFFFF;
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            text-decoration: none;
            transition: opacity 0.2s ease, transform 0.2s ease;
            box-shadow: 0 4px 14px var(--error-gold-glow);
        }

        .btn-error-primary:hover {
            opacity: 0.92;
            transform: translateY(-1px);
        }

        .btn-error-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: transparent;
            color: var(--error-ink);
            border: 1px solid var(--error-border);
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.75rem 1.25rem;
            border-radius: 0.5rem;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-error-secondary:hover {
            background: var(--error-border);
        }

        .error-footer {
            padding: 1.5rem 2rem;
            text-align: center;
            font-size: 0.8125rem;
            color: var(--error-ink-muted);
            border-top: 1px solid var(--error-border);
        }
    </style>
</head>
<body>

    <!-- Culinary Transparent Pot Preloader -->
    <x-culinary-loader />

    <!-- Header -->
    <header class="error-header">
        <a href="{{ url('/') }}" class="error-brand">
            <span>{{ app()->getLocale() === 'ar' ? 'شركة' : 'Ebadah' }}</span>
            <span class="highlight">{{ app()->getLocale() === 'ar' ? 'عباده' : 'Company' }}</span>
            <span class="error-brand-badge">{{ app()->getLocale() === 'ar' ? 'الأجهزة الفاخرة' : 'HAUTE CUISINE' }}</span>
        </a>

        <div class="error-actions-top">
            <button type="button" class="theme-btn" id="themeToggleBtn" aria-label="Toggle Theme">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="5"></circle>
                    <line x1="12" y1="1" x2="12" y2="3"></line>
                    <line x1="12" y1="21" x2="12" y2="23"></line>
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                    <line x1="1" y1="12" x2="3" y2="12"></line>
                    <line x1="21" y1="12" x2="23" y2="12"></line>
                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                    <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                </svg>
                <span>Theme</span>
            </button>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="error-main">
        <div class="error-background-glow"></div>

        <div class="error-card">
            <div class="error-code-badge">
                <span>ERROR @yield('code', '404')</span>
            </div>

            <div class="error-icon-wrapper">
                @yield('icon')
            </div>

            <h1 class="error-title">@yield('headline', 'Page Not Found')</h1>

            <p class="error-description">
                @yield('message', 'The requested page or resource could not be located in our culinary catalog.')
            </p>

            <div class="error-buttons">
                <a href="{{ url('/') }}" class="btn-error-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                    <span>{{ app()->getLocale() === 'ar' ? 'العودة للرئيسية' : 'Return to Home' }}</span>
                </a>

                <button type="button" onclick="window.history.length > 1 ? window.history.back() : window.location.href='{{ url('/') }}'" class="btn-error-secondary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="15 18 9 12 15 6"/>
                    </svg>
                    <span>{{ app()->getLocale() === 'ar' ? 'الصفحة السابقة' : 'Go Back' }}</span>
                </button>

                @if(auth()->check() && (auth()->user()->hasRole('admin') || auth()->user()->hasRole('super_admin')))
                    <a href="{{ route('admin.dashboard') }}" class="btn-error-secondary" style="border-color: var(--error-gold); color: var(--error-gold);">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect width="7" height="9" x="3" y="3" rx="1" />
                            <rect width="7" height="5" x="14" y="3" rx="1" />
                            <rect width="7" height="9" x="14" y="12" rx="1" />
                            <rect width="7" height="5" x="3" y="16" rx="1" />
                        </svg>
                        <span>{{ app()->getLocale() === 'ar' ? 'لوحة الإدارة' : 'Admin Panel' }}</span>
                    </a>
                @endif
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="error-footer">
        &copy; {{ date('Y') }} Ebadah Company Haute Cuisine & Culinary Arts. {{ app()->getLocale() === 'ar' ? 'جميع الحقوق محفوظة.' : 'All rights reserved.' }}
    </footer>

    <script>
        document.getElementById('themeToggleBtn')?.addEventListener('click', function() {
            const current = document.documentElement.getAttribute('data-theme') || 'light';
            const next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            localStorage.setItem('maison_theme', next);
        });
    </script>
</body>
</html>
