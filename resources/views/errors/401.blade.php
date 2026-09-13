@extends('errors.layout')

@section('title', app()->getLocale() === 'ar' ? 'تسجيل الدخول مطلوب' : 'Authentication Required')
@section('code', '401')
@section('headline', app()->getLocale() === 'ar' ? 'جلسة غير مصرح بها' : 'Identity Verification Required')
@section('message', app()->getLocale() === 'ar' ? 'يرجى تسجيل الدخول إلى حسابك للمتابعة والوصول إلى هذا المحتوى.' : 'Please sign in to your verified account to access this private culinary space.')

@section('icon')
<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
    <circle cx="12" cy="7" r="4"/>
</svg>
@endsection
