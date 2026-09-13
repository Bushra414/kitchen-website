@extends('errors.layout')

@section('title', app()->getLocale() === 'ar' ? 'الخدمة غير متوفرة حالياً' : 'Service Unavailable')
@section('code', '503')
@section('headline', app()->getLocale() === 'ar' ? 'أعمال صيانة وتحديث' : 'Atelier Maintenance in Progress')
@section('message', app()->getLocale() === 'ar' ? 'نقوم حالياً بإجراء تحديثات وتحسينات لتقديم تجربة تسوق أفضل. سنعود للعمل قريباً جداً.' : 'We are currently performing essential catalog enhancements and system maintenance. We will be back online shortly.')

@section('icon')
<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
</svg>
@endsection
