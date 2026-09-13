@extends('layouts.app')

@php
    $isAr = app()->getLocale() === 'ar' || request()->is('ar') || request()->is('ar/*');
    $otherLocale = $isAr ? 'en' : 'ar';
@endphp

@section('title', $isAr ? 'إنشاء حساب جديد — شركة عباده للأجهزة الكهربائية وأدوات المطبخ' : 'Create Account — Ebadah Company Haute Cuisine')
@section('meta_description', $isAr ? 'أنشئ حسابك في شركة عباده لتتبع مشترياتك وحفظ عناوين الشحن والتمتع بمزايا نادي الطهي.' : 'Create an account to track culinary purchases, save shipping destinations, and enjoy club benefits.')

@section('content')
    <div class="auth-page">

        <!-- Top Navigation Bar (Back link, Language Switcher) -->
        <div class="auth-top-nav reveal-up" style="max-width: 560px;">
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
        <div class="auth-card reveal-up" style="max-width: 560px;">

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
                <div class="auth-label">
                    <span>{{ $isAr ? '✦ انضم إلى شركة عباده' : '✦ Join Ebadah Company' }}</span>
                </div>
                <h1 class="auth-title">{{ $isAr ? 'إنشاء حساب عميل جديد' : 'Create Customer Account' }}</h1>
                <p class="auth-sub">
                    {{ $isAr ? 'أنشئ حسابك لتتبع مشترياتك، وحفظ عناوين الشحن، وتلقي إشعارات الطلبات الفورية.' : 'Create an account to track orders, manage addresses, and receive instant push notifications.' }}
                </p>
            </div>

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
            <form method="POST" action="{{ loc_route('register.post') }}" class="auth-form" novalidate>
                @csrf

                <!-- Name & Username Row -->
                <div class="form-row">
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="name" style="font-weight: 600; font-size: 0.84375rem; color: var(--ink); margin-bottom: 0.4rem; display: block;">
                            {{ $isAr ? 'الاسم الكامل' : 'Full Name' }} <span style="color: var(--terracotta);">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-input"
                            required autofocus placeholder="{{ $isAr ? 'مثال: طارق الجمال' : 'e.g. Tarek El-Gammal' }}" autocomplete="name">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="username" style="font-weight: 600; font-size: 0.84375rem; color: var(--ink); margin-bottom: 0.4rem; display: block;">
                            {{ $isAr ? 'اسم المستخدم' : 'Username' }} <span style="color: var(--terracotta);">*</span>
                        </label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" class="form-input"
                            required placeholder="{{ $isAr ? 'tarek_gammal' : 'tarek_gammal' }}" autocomplete="username">
                    </div>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label class="form-label" for="email" style="font-weight: 600; font-size: 0.84375rem; color: var(--ink); margin-bottom: 0.4rem; display: block;">
                        {{ $isAr ? 'البريد الإلكتروني' : 'Email Address' }} <span style="color: var(--terracotta);">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-input"
                        required placeholder="{{ $isAr ? 'tarek@example.com' : 'tarek@example.com' }}" autocomplete="email">
                </div>

                <!-- Password & Confirmation Row -->
                <div class="form-row">
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="password" style="font-weight: 600; font-size: 0.84375rem; color: var(--ink); margin-bottom: 0.4rem; display: block;">
                            {{ $isAr ? 'كلمة المرور (٨ أحرف+)' : 'Password (8+ chars)' }} <span style="color: var(--terracotta);">*</span>
                        </label>
                        <input type="password" id="password" name="password" class="form-input" required
                            placeholder="••••••••" autocomplete="new-password">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="password_confirmation" style="font-weight: 600; font-size: 0.84375rem; color: var(--ink); margin-bottom: 0.4rem; display: block;">
                            {{ $isAr ? 'تأكيد كلمة المرور' : 'Confirm Password' }} <span style="color: var(--terracotta);">*</span>
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="form-input" required placeholder="••••••••" autocomplete="new-password">
                    </div>
                </div>

                <!-- Phone & City Row -->
                <div class="form-row">
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="phone" style="font-weight: 600; font-size: 0.84375rem; color: var(--ink); margin-bottom: 0.4rem; display: block;">
                            {{ $isAr ? 'رقم الهاتف' : 'Mobile Phone' }}
                        </label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                            class="form-input" placeholder="{{ $isAr ? '01000000000' : '+20 100 000 0000' }}" autocomplete="tel">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="city" style="font-weight: 600; font-size: 0.84375rem; color: var(--ink); margin-bottom: 0.4rem; display: block;">
                            {{ $isAr ? 'المدينة / المحافظة' : 'City' }}
                        </label>
                        <input type="text" id="city" name="city" value="{{ old('city', $isAr ? 'القاهرة' : 'Cairo') }}"
                            class="form-input" placeholder="{{ $isAr ? 'القاهرة' : 'Cairo' }}">
                    </div>
                </div>

                <!-- Address -->
                <div class="form-group">
                    <label class="form-label" for="address" style="font-weight: 600; font-size: 0.84375rem; color: var(--ink); margin-bottom: 0.4rem; display: block;">
                        {{ $isAr ? 'عنوان التوصيل الافتراضي' : 'Default Delivery Address' }}
                    </label>
                    <input type="text" id="address" name="address" value="{{ old('address') }}" class="form-input"
                        placeholder="{{ $isAr ? 'الشارع، رقم البناية، المنطقة...' : 'Street, Building, Area...' }}">
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary auth-btn-submit" style="margin-top: 0.5rem;">
                    <span>{{ $isAr ? 'إنشاء الحساب والتسجيل' : 'Register & Create Account' }}</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="{{ $isAr ? 'transform: rotate(180deg);' : '' }}">
                        <path d="M5 12h14m-7-7 7 7-7 7" />
                    </svg>
                </button>
            </form>

            <!-- Footer: Login Link -->
            <div class="auth-footer-nav">
                <span>{{ $isAr ? 'لديك حساب بالفعل في شركة عباده؟' : 'Already have an account with Ebadah?' }}</span>
                <a href="{{ loc_route('login') }}" class="auth-footer-link">
                    {{ $isAr ? 'تسجيل الدخول' : 'Sign In' }}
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
                <span>✨</span>
                <span>{{ $isAr ? 'مزايا حصرية للعملاء' : 'Exclusive Culinary Privileges' }}</span>
            </span>
            <span class="auth-trust-item">
                <span>🛡️</span>
                <span>{{ $isAr ? 'شركة عباده المعتمدة' : 'Verified Ebadah Portal' }}</span>
            </span>
        </div>

    </div>
@endsection
