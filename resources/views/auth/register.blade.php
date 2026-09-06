@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'إنشاء حساب جديد — شركة عباده للأجهزة الكهربائية' : 'Create Account —
    Ebadah Company')

@section('content')
    <div class="auth-page section">
        <div class="container" style="max-width: 520px;">

            <div class="auth-card reveal-up">

                <div class="auth-header">
                    <span class="section-label"
                        style="justify-content: center; margin-bottom: 0.25rem;">{{ app()->getLocale() === 'ar' ? 'انضم إلى شركة عباده' : 'Join Ebadah Company' }}</span>
                    <h1 class="auth-title">{{ app()->getLocale() === 'ar' ? 'إنشاء حساب عميل' : 'Create Account' }}</h1>
                    <p class="auth-sub">
                        {{ app()->getLocale() === 'ar' ? 'أنشئ حسابك لتتبع مشترياتك، وحفظ عناوين الشحن، والاستمتاع بمزايا نادي الطهي.' : 'Create an account to track purchases, save shipping destinations, and enjoy culinary club benefits.' }}
                    </p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger"
                        style="margin-bottom: 1.5rem; padding: 0.875rem 1.25rem; border-radius: 0.75rem; background: oklch(62% 0.16 45 / 0.15); border: 1px solid var(--terracotta); color: var(--terracotta); font-size: 0.875rem;">
                        @foreach ($errors->all() as $err)
                            <div>• {{ $err }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register.post') }}" class="auth-form">
                    @csrf

                    <div class="form-group">
                        <label class="form-label"
                            for="name">{{ app()->getLocale() === 'ar' ? 'الاسم الكامل *' : 'Full Name *' }}</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-input"
                            required autofocus placeholder="Tarek El-Gammal">
                    </div>

                    <div class="form-group">
                        <label class="form-label"
                            for="email">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني *' : 'Email Address *' }}</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-input"
                            required placeholder="tarek@example.com">
                    </div>

                    <div class="form-row">
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label"
                                for="password">{{ app()->getLocale() === 'ar' ? 'كلمة المرور (٨ أحرف+) *' : 'Password (8+ chars) *' }}</label>
                            <input type="password" id="password" name="password" class="form-input" required
                                placeholder="••••••••">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label"
                                for="password_confirmation">{{ app()->getLocale() === 'ar' ? 'تأكيد كلمة المرور *' : 'Confirm Password *' }}</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="form-input" required placeholder="••••••••">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label"
                                for="phone">{{ app()->getLocale() === 'ar' ? 'رقم الهاتف' : 'Mobile Phone' }}</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                class="form-input" placeholder="+20 10 ...">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label"
                                for="city">{{ app()->getLocale() === 'ar' ? 'المدينة' : 'City' }}</label>
                            <input type="text" id="city" name="city" value="{{ old('city', 'Cairo') }}"
                                class="form-input" placeholder="Cairo">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label"
                            for="address">{{ app()->getLocale() === 'ar' ? 'عنوان التوصيل الافتراضي' : 'Default Delivery Address' }}</label>
                        <input type="text" id="address" name="address" value="{{ old('address') }}" class="form-input"
                            placeholder="Street, Building, Area">
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg"
                        style="width: 100%; height: 50px; margin-top: 0.5rem;">
                        <span>{{ app()->getLocale() === 'ar' ? 'تسجيل وإنشاء الحساب' : 'Register & Create Account' }}</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M5 12h14m-7-7 7 7-7 7" />
                        </svg>
                    </button>
                </form>

                <div class="auth-footer"
                    style="text-align: center; margin-top: 1.5rem; font-size: 0.875rem; color: var(--ink-3);">
                    {{ app()->getLocale() === 'ar' ? 'لديك حساب بالفعل؟' : 'Already have an account?' }}
                    <a href="{{ route('login') }}"
                        style="color: var(--gold); font-weight: 600; text-decoration: underline; margin-left: 0.25rem;">
                        {{ app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Sign In' }}
                    </a>
                </div>

            </div>

        </div>
    </div>
@endsection
