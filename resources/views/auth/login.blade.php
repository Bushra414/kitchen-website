@extends('layouts.app')

@php
    $isAr = app()->getLocale() === 'ar' || request()->is('ar') || request()->is('ar/*');
    $otherLocale = $isAr ? 'en' : 'ar';
@endphp

@section('title', $isAr ? 'تسجيل الدخول — شركة عباده للأجهزة الكهربائية وأدوات المطبخ' : 'Sign In — Ebadah Company Haute Cuisine')
@section('meta_description', $isAr ? 'تسجيل الدخول إلى حسابك في شركة عباده لمتابعة شحنات أواني الطهي وأجهزة المطبخ الفاخرة.' : 'Sign in to your Ebadah account to track culinary orders and shipments.')

@section('content')
    <div class="auth-page">

        <!-- Top Navigation Bar (Back link, Language Switcher, Theme Toggle) -->
        <div class="auth-top-nav reveal-up">
            <a href="{{ loc_route('home') }}" class="auth-back-link" title="{{ $isAr ? 'العودة للمتجر الرئيسي' : 'Return to Store' }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="{{ $isAr ? 'transform: rotate(180deg);' : '' }}">
                    <path d="M19 12H5M12 19l-7-7 7-7" />
                </svg>
                <span>{{ $isAr ? 'العودة للمتجر' : 'Back to Store' }}</span>
            </a>

            <div class="auth-top-controls">
                <!-- Theme Toggle -->
                <button class="btn-icon theme-toggle-btn" id="theme-toggle" aria-label="Toggle Theme"
                    title="{{ $isAr ? 'تبديل المظهر الداكن / الفاتح' : 'Toggle dark / light mode' }}"
                    style="background: var(--surface); border: 1px solid var(--border); width: 34px; height: 34px;">
                    <svg class="theme-icon-sun" width="16" height="16" viewBox="0 0 24 24"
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
                    <svg class="theme-icon-moon" width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                    </svg>
                </button>

                <!-- Direct Language Switcher -->
                <div class="lang-switch-wrap">
                    <a href="{{ localized_url($otherLocale) }}" class="lang-toggle-btn"
                        aria-label="Switch Language" title="{{ $isAr ? 'Switch to English' : 'التحويل إلى اللغة العربية' }}">
                        <span class="lang-en {{ !$isAr ? 'lang-active' : '' }}">EN</span>
                        <span class="lang-sep">/</span>
                        <span class="lang-ar {{ $isAr ? 'lang-active' : '' }}">عربي</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Auth Card -->
        <div class="auth-card reveal-up">

            <!-- Brand Logo -->
            <div class="auth-logo-wrap">
                <a href="{{ loc_route('home') }}" aria-label="Ebadah Company">
                    @if ($isAr)
                        <img src="{{ asset('logo.jpg') }}" class="auth-logo-img" alt="شركة عباده للأجهزة الكهربائية">
                    @else
                        <img src="{{ asset('logo-en.jpg') }}" class="auth-logo-img" alt="Ebadah Company — Kitchen Appliances">
                    @endif
                </a>
            </div>

            <!-- Header -->
            <div class="auth-header">

                <h1 class="auth-title">{{ $isAr ? 'تسجيل الدخول' : 'Sign In' }}</h1>

            </div>

            <!-- Flash Error Alert -->
            @if (session('error'))
                <div class="alert alert-danger" style="margin-bottom: 1.25rem; padding: 0.875rem 1.125rem; border-radius: 0.75rem; background: oklch(62% 0.16 45 / 0.12); border: 1px solid var(--terracotta); color: var(--terracotta); font-size: 0.84375rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span>⚠️</span>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            <!-- Flash Info Alert -->
            @if (session('info'))
                <div class="alert alert-info" style="margin-bottom: 1.25rem; padding: 0.875rem 1.125rem; border-radius: 0.75rem; background: oklch(68% 0.14 75 / 0.12); border: 1px solid var(--gold); color: var(--gold); font-size: 0.84375rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span>✦</span>
                    <div>{{ session('info') }}</div>
                </div>
            @endif

            <!-- Flash Success Alert -->
            @if (session('success'))
                <div class="alert alert-success" style="margin-bottom: 1.25rem; padding: 0.875rem 1.125rem; border-radius: 0.75rem; background: rgba(34, 197, 94, 0.12); border: 1px solid rgba(34, 197, 94, 0.3); color: #22c55e; font-size: 0.84375rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span>✓</span>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 1.25rem; padding: 0.875rem 1.125rem; border-radius: 0.75rem; background: oklch(62% 0.16 45 / 0.12); border: 1px solid var(--terracotta); color: var(--terracotta); font-size: 0.84375rem;">
                    @foreach ($errors->all() as $err)
                        <div style="display: flex; align-items: center; gap: 0.4rem;">
                            <span>•</span>
                            <span>{{ $err }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ loc_route('login.post') }}" class="auth-form" novalidate>
                @csrf

                <!-- Username or Email -->
                <div class="form-group">
                    <label class="form-label" for="username" style="font-weight: 600; font-size: 0.84375rem; color: var(--ink); margin-bottom: 0.4rem; display: block;">
                        {{ $isAr ? 'اسم المستخدم أو البريد الإلكتروني' : 'Username or Email' }}
                        <span style="color: var(--terracotta);">*</span>
                    </label>
                    <div class="auth-input-wrap">
                        <input type="text" id="username" name="username" value="{{ old('username') }}" class="form-input"
                            required autofocus placeholder="{{ $isAr ? 'اسم المستخدم أو البريد الإلكتروني' : 'Enter username or email' }}"
                            autocomplete="username">
                        <span class="auth-input-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <circle cx="12" cy="8" r="5" />
                                <path d="M20 21a8 8 0 1 0-16 0" />
                            </svg>
                        </span>
                    </div>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.4rem;">
                        <label class="form-label" for="password" style="font-weight: 600; font-size: 0.84375rem; color: var(--ink); margin: 0;">
                            {{ $isAr ? 'كلمة المرور' : 'Password' }}
                            <span style="color: var(--terracotta);">*</span>
                        </label>
                    </div>
                    <div class="auth-input-wrap">
                        <input type="password" id="password" name="password" class="form-input" required
                            placeholder="••••••••" autocomplete="current-password">
                        <span class="auth-input-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                        </span>
                        <button type="button" class="auth-pwd-toggle" id="btn-toggle-pwd" aria-label="{{ $isAr ? 'إظهار كلمة المرور' : 'Toggle password visibility' }}" title="{{ $isAr ? 'إظهار / إخفاء كلمة المرور' : 'Toggle password' }}" onclick="togglePasswordVisibility()">
                            <svg id="pwd-icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg id="pwd-icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="display: none;">
                                <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24" />
                                <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68" />
                                <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61" />
                                <line x1="2" y1="2" x2="22" y2="22" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div style="display: flex; align-items: center; justify-content: space-between; font-size: 0.8125rem; flex-wrap: wrap; gap: 0.5rem;">
                    <label class="filter-checkbox-label" style="cursor: pointer; margin: 0; display: inline-flex; align-items: center; gap: 0.45rem;">
                        <input type="checkbox" name="remember" class="filter-input" value="1" style="accent-color: var(--gold); width: 16px; height: 16px; cursor: pointer;">
                        <span class="filter-opt-name" style="color: var(--ink-2); font-weight: 500;">
                            {{ $isAr ? 'تذكر تسجيل دخولي' : 'Remember me' }}
                        </span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary auth-btn-submit">
                    <span>{{ $isAr ? 'دخول إلى الحساب' : 'Sign In to Account' }}</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="{{ $isAr ? 'transform: rotate(180deg);' : '' }}">
                        <path d="M5 12h14m-7-7 7 7-7 7" />
                    </svg>
                </button>
            </form>

            <!-- Quick Autofill Demo Credentials -->
            <div class="auth-quick-creds">
                <div class="auth-quick-creds-title">
                    {{ $isAr ? 'بيانات الدخول السريع التجريبية' : 'Quick Demo Credentials' }}
                </div>
                <div class="auth-quick-creds-grid">
                    <button type="button" class="auth-quick-btn" onclick="fillCredentials('owner', 'password')">
                        <span class="auth-quick-role">👨‍💼 {{ $isAr ? 'مدير المتجر' : 'Store Admin' }}</span>
                        <span class="auth-quick-val">user: owner / pass</span>
                    </button>
                    <button type="button" class="auth-quick-btn" onclick="fillCredentials('customer', 'password')">
                        <span class="auth-quick-role">👤 {{ $isAr ? 'حساب عميل' : 'Customer Client' }}</span>
                        <span class="auth-quick-val">user: customer / pass</span>
                    </button>
                </div>
            </div>

            <!-- Footer: Register Link -->
            <div class="auth-footer-nav">
                <span>{{ $isAr ? 'ليس لديك حساب بعد في شركة عباده؟' : "Don't have an account with Ebadah yet?" }}</span>
                <a href="{{ loc_route('register') }}" class="auth-footer-link">
                    {{ $isAr ? 'إنشاء حساب جديد' : 'Create an Account' }}
                    <span style="display: inline-block; {{ $isAr ? 'transform: rotate(180deg);' : '' }}">→</span>
                </a>
            </div>

        </div>

        <!-- Trust Badges -->
        <div class="auth-trust-badges reveal-up">
            <span class="auth-trust-item">
                <span>🔒</span>
                <span>{{ $isAr ? 'تشفير آمن للبيانات 256-Bit SSL' : '256-Bit SSL Secure Encryption' }}</span>
            </span>
            <span class="auth-trust-item">
                <span>⚡</span>
                <span>{{ $isAr ? 'بوابة دخول فورية' : 'Instant Direct Access' }}</span>
            </span>
            <span class="auth-trust-item">
                <span>🛡️</span>
                <span>{{ $isAr ? 'شركة عباده المعتمدة' : 'Verified Ebadah Portal' }}</span>
            </span>
        </div>

    </div>

    <!-- Interactive Client Scripts -->
    <script>
        function togglePasswordVisibility() {
            const pwdInput = document.getElementById('password');
            const eyeIcon = document.getElementById('pwd-icon-eye');
            const eyeOffIcon = document.getElementById('pwd-icon-eye-off');
            
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                eyeIcon.style.display = 'none';
                eyeOffIcon.style.display = 'block';
            } else {
                pwdInput.type = 'password';
                eyeIcon.style.display = 'block';
                eyeOffIcon.style.display = 'none';
            }
        }

        function fillCredentials(username, password) {
            const u = document.getElementById('username');
            const p = document.getElementById('password');
            if (u && p) {
                u.value = username;
                p.value = password;
                
                // Add subtle focus animation
                u.focus();
                window.gooeyToast?.info(
                    document.documentElement.lang === 'ar' 
                        ? 'تم ملء بيانات الدخول التجريبية بنجاح!' 
                        : 'Demo credentials populated!'
                );
            }
        }
    </script>
@endsection
