@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'تسجيل الدخول — شركة عباده للأجهزة الكهربائية' : 'Sign In — Ebadah
    Company')

@section('content')
    <div class="auth-page section">
        <div class="container" style="max-width: 480px;">

            <div class="auth-card reveal-up">

                <div class="auth-header">
                    <span class="section-label"
                        style="justify-content: center; margin-bottom: 0.25rem;">{{ app()->getLocale() === 'ar' ? 'بوابة العملاء والإدارة' : 'Client & Atelier Access' }}</span>
                    <h1 class="auth-title">{{ app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Sign In' }}</h1>
                    <p class="auth-sub">
                        {{ app()->getLocale() === 'ar' ? 'أدخل بريدك الإلكتروني وكلمة المرور لمتابعة طلباتك أو إدارة المتجر.' : 'Enter your credentials to access your orders or manage store operations.' }}
                    </p>
                </div>

                @if (session('error'))
                    <div class="alert alert-danger"
                        style="margin-bottom: 1.5rem; padding: 0.875rem 1.25rem; border-radius: 0.75rem; background: oklch(62% 0.16 45 / 0.15); border: 1px solid var(--terracotta); color: var(--terracotta); font-size: 0.875rem;">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('info'))
                    <div class="alert alert-info"
                        style="margin-bottom: 1.5rem; padding: 0.875rem 1.25rem; border-radius: 0.75rem; background: oklch(68% 0.14 75 / 0.15); border: 1px solid var(--gold); color: var(--gold); font-size: 0.875rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span>✦</span>
                        <span>{{ session('info') }}</span>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success"
                        style="margin-bottom: 1.5rem; padding: 0.875rem 1.25rem; border-radius: 0.75rem; background: oklch(68% 0.14 75 / 0.15); border: 1px solid var(--gold); color: var(--ink); font-size: 0.875rem;">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger"
                        style="margin-bottom: 1.5rem; padding: 0.875rem 1.25rem; border-radius: 0.75rem; background: oklch(62% 0.16 45 / 0.15); border: 1px solid var(--terracotta); color: var(--terracotta); font-size: 0.875rem;">
                        @foreach ($errors->all() as $err)
                            <div>• {{ $err }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" class="auth-form">
                    @csrf

                    <div class="form-group">
                        <label class="form-label"
                            for="email">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email Address' }}</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-input"
                            required autofocus placeholder="admin@ebadah.com or customer@ebadah.com">
                    </div>

                    <div class="form-group">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <label class="form-label"
                                for="password">{{ app()->getLocale() === 'ar' ? 'كلمة المرور' : 'Password' }}</label>
                        </div>
                        <input type="password" id="password" name="password" class="form-input" required
                            placeholder="••••••••">
                    </div>

                    <div
                        style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; font-size: 0.875rem;">
                        <label class="filter-checkbox-label" style="cursor: pointer; margin: 0;">
                            <input type="checkbox" name="remember" class="filter-input" value="1">
                            <span class="custom-checkbox"></span>
                            <span
                                class="filter-opt-name">{{ app()->getLocale() === 'ar' ? 'تذكر تسجيل دخولي' : 'Remember me' }}</span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; height: 50px;">
                        <span>{{ app()->getLocale() === 'ar' ? 'دخول إلى الحساب' : 'Sign In' }}</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M5 12h14m-7-7 7 7-7 7" />
                        </svg>
                    </button>
                </form>

                <!-- Quick Demo Credentials Tile -->
                <div
                    style="margin-top: 2rem; padding: 1rem; border-radius: 0.75rem; background: var(--bg-alt); border: 1px dashed var(--border); font-size: 0.8125rem;">
                    <div style="font-weight: 600; color: var(--gold); margin-bottom: 0.5rem;">✦ Quick Demo Accounts:</div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem;">
                        <span><strong>Admin:</strong> <code>admin@ebadah.com</code></span>
                        <span>Pass: <code>password123</code></span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span><strong>Customer:</strong> <code>customer@ebadah.com</code></span>
                        <span>Pass: <code>password123</code></span>
                    </div>
                </div>

                <div class="auth-footer"
                    style="text-align: center; margin-top: 1.5rem; font-size: 0.875rem; color: var(--ink-3);">
                    {{ app()->getLocale() === 'ar' ? 'ليس لديك حساب بعد؟' : "Don't have an account yet?" }}
                    <a href="{{ route('register') }}"
                        style="color: var(--gold); font-weight: 600; text-decoration: underline; margin-left: 0.25rem;">
                        {{ app()->getLocale() === 'ar' ? 'إنشاء حساب جديد' : 'Create Account' }}
                    </a>
                </div>

            </div>

        </div>
    </div>
@endsection
