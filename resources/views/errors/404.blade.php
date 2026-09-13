@extends('errors.layout')

@section('title', app()->getLocale() === 'ar' ? 'الصفحة غير موجودة' : 'Page Not Found')
@section('code', '404')
@section('headline', app()->getLocale() === 'ar' ? 'الصفحة غير موجودة' : 'Culinary Artifact Not Found')
@section('message', app()->getLocale() === 'ar' ? 'عذراً، الرابط الذي تحاول الوصول إليه غير موجود أو تم نقله إلى قسم آخر.' : 'The culinary masterpiece or collection you are seeking appears to have been relocated or is no longer available.')

@section('icon')
<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="12" cy="12" r="10"/>
    <line x1="12" y1="8" x2="12" y2="12"/>
    <line x1="12" y1="16" x2="12.01" y2="16"/>
</svg>
@endsection
