@extends('errors.layout')

@section('title', app()->getLocale() === 'ar' ? 'طلبات كثيرة جداً' : 'Too Many Requests')
@section('code', '429')
@section('headline', app()->getLocale() === 'ar' ? 'تم تجاوز الحد المسموح' : 'Rate Limit Exceeded')
@section('message', app()->getLocale() === 'ar' ? 'لقد قمت بإرسال عدد كبير من الطلبات في فترة قصيرة. يرجى الانتظار لبضع ثوانٍ ثم إعادة المحاولة.' : 'We have detected a high frequency of requests from your connection. Please pause for a moment before refreshing.')

@section('icon')
<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
</svg>
@endsection
