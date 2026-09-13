@extends('errors.layout')

@section('title', app()->getLocale() === 'ar' ? 'الوصول محظور' : 'Access Restricted')
@section('code', '403')
@section('headline', app()->getLocale() === 'ar' ? 'صلاحيات غير كافية' : 'Restricted Sanctuary')
@section('message', app()->getLocale() === 'ar' ? 'ليس لديك الصلاحيات الكافية للوصول إلى هذا القسم الإداري أو المورد المطلوب.' : 'Access to this executive chamber requires elevated managerial or administrative credentials.')

@section('icon')
<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
</svg>
@endsection
