@extends('errors.layout')

@section('title', app()->getLocale() === 'ar' ? 'انتهت صلاحية الجلسة' : 'Session Expired')
@section('code', '419')
@section('headline', app()->getLocale() === 'ar' ? 'انتهت صلاحية الجلسة' : 'Security Token Expired')
@section('message', app()->getLocale() === 'ar' ? 'انتهت صلاحية رمز الأمان لجلسة العمل الحالية نظراً لعدم النشاط. يرجى تحديث الصفحة والمحاولة مرة أخرى.' : 'Your secure form token has timed out due to inactivity. Please refresh the page and try your submission again.')

@section('icon')
<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="12" cy="12" r="10"/>
    <polyline points="12 6 12 12 16 14"/>
</svg>
@endsection
