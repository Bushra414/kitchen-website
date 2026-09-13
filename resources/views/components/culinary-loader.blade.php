@props([
    'id' => 'page-loader',
    'fullPage' => true,
    'text' => null,
    'subtext' => null,
    'size' => 'md', // sm, md, lg
])

@php
    $isRtl = app()->getLocale() === 'ar';
    $defaultText = $text ?? ($isRtl ? 'شركة عباده' : 'EBADAH COMPANY');
    $defaultSub = $subtext ?? ($isRtl ? 'جاري التحضير...' : 'Culinary Art in Progress...');
@endphp

<div id="{{ $id }}" class="culinary-loader-overlay {{ $fullPage ? 'full-page-loader' : 'inline-loader' }} loader-size-{{ $size }}" aria-label="{{ $defaultSub }}" role="status">
    <div class="culinary-pot-wrapper">
        
        <!-- Gentle Steam Wisps -->
        <div class="pot-steam-container">
            <span class="pot-steam-wisp wisp-1"></span>
            <span class="pot-steam-wisp wisp-2"></span>
            <span class="pot-steam-wisp wisp-3"></span>
        </div>

        <!-- Transparent Pot SVG with Stirring Liquid -->
        <svg class="transparent-pot-svg" viewBox="0 0 120 100" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <!-- Liquid Gradient (Rich Brand Crimson & Amber Broth) -->
                <linearGradient id="loaderLiquidGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#f42b35" stop-opacity="0.88" />
                    <stop offset="55%" stop-color="#dc2626" stop-opacity="0.92" />
                    <stop offset="100%" stop-color="#991b1b" stop-opacity="0.96" />
                </linearGradient>

                <!-- Liquid Surface Highlight -->
                <linearGradient id="liquidSurfaceGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#fb7185" stop-opacity="0.8" />
                    <stop offset="50%" stop-color="#fca5a5" stop-opacity="0.95" />
                    <stop offset="100%" stop-color="#fb7185" stop-opacity="0.8" />
                </linearGradient>
                
                <!-- Pot Interior Clip Path -->
                <clipPath id="potInteriorClip">
                    <path d="M 23,38 L 26,79 C 27,89 36,94 60,94 C 84,94 93,89 94,79 L 97,38 Z" />
                </clipPath>

                <!-- Glass Reflection Highlight Gradient -->
                <linearGradient id="potGlassReflect" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#ffffff" stop-opacity="0.6" />
                    <stop offset="20%" stop-color="#ffffff" stop-opacity="0.15" />
                    <stop offset="80%" stop-color="#ffffff" stop-opacity="0.1" />
                    <stop offset="100%" stop-color="#ffffff" stop-opacity="0.5" />
                </linearGradient>

                <!-- Metallic Gold Rim Gradient -->
                <linearGradient id="potGoldRim" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#d97706" />
                    <stop offset="50%" stop-color="#fbbf24" />
                    <stop offset="100%" stop-color="#d97706" />
                </linearGradient>
            </defs>

            <!-- Back Rim of Transparent Glass Pot -->
            <ellipse cx="60" cy="38" rx="37" ry="8" fill="rgba(255,255,255,0.05)" stroke="rgba(255,255,255,0.2)" stroke-width="1.5" />

            <!-- Stirring Liquid Interior (Clipped inside the transparent pot contour) -->
            <g clip-path="url(#potInteriorClip)">
                <!-- Base Liquid Chamber -->
                <rect x="18" y="42" width="84" height="56" fill="url(#loaderLiquidGrad)" />
                
                <!-- Swirling Meniscus / Liquid Surface Wave -->
                <g class="stir-liquid-vortex">
                    <ellipse class="liquid-top-surface" cx="60" cy="48" rx="35" ry="7" fill="url(#liquidSurfaceGrad)" />
                    <path class="vortex-wave" d="M 23,48 Q 42,44 60,48 T 97,48 L 97,96 L 23,96 Z" fill="url(#loaderLiquidGrad)" />
                </g>

                <!-- Simmering Micro Bubbles -->
                <circle class="simmer-bubble sb-1" cx="44" cy="68" r="2.2" fill="rgba(255,255,255,0.65)" />
                <circle class="simmer-bubble sb-2" cx="72" cy="74" r="1.8" fill="rgba(255,255,255,0.55)" />
                <circle class="simmer-bubble sb-3" cx="58" cy="82" r="1.4" fill="rgba(255,255,255,0.45)" />
            </g>

            <!-- Stirring Ladle / Wooden Spoon (Orbital Stirring Animation) -->
            <g class="stirring-ladle-anim">
                <!-- Spoon Stem -->
                <path d="M 76,8 L 59,54" stroke="#fef08a" stroke-width="3" stroke-linecap="round" />
                <path d="M 76,8 L 59,54" stroke="#d97706" stroke-width="1.5" stroke-linecap="round" />
                <!-- Spoon Head In Liquid -->
                <ellipse cx="58" cy="56" rx="7.5" ry="4.5" fill="#b45309" stroke="#fde047" stroke-width="1.2" transform="rotate(-18 58 56)" />
            </g>

            <!-- Transparent Glass Handles -->
            <!-- Left Pot Handle -->
            <path d="M 23,46 C 11,46 7,54 7,60 C 7,66 11,74 23,74" stroke="rgba(255,255,255,0.65)" stroke-width="2.5" stroke-linecap="round" fill="none" />
            <path d="M 23,49 C 14,49 10,54 10,60 C 10,65 14,71 23,71" stroke="rgba(244,43,53,0.35)" stroke-width="1" fill="none" />

            <!-- Right Pot Handle -->
            <path d="M 97,46 C 109,46 113,54 113,60 C 113,66 109,74 97,74" stroke="rgba(255,255,255,0.65)" stroke-width="2.5" stroke-linecap="round" fill="none" />
            <path d="M 97,49 C 106,49 110,54 110,60 C 110,65 106,71 97,71" stroke="rgba(244,43,53,0.35)" stroke-width="1" fill="none" />

            <!-- Transparent Pot Glass Body Outlines & Reflections -->
            <path d="M 23,38 L 26,79 C 27,89 36,94 60,94 C 84,94 93,89 94,79 L 97,38" 
                  stroke="url(#potGlassReflect)" stroke-width="2.5" stroke-linejoin="round" fill="rgba(255,255,255,0.03)" />
            
            <!-- Glass Highlight Streak -->
            <path d="M 29,42 L 32,76 C 33,83 38,87 49,89" stroke="rgba(255,255,255,0.45)" stroke-width="1.5" stroke-linecap="round" fill="none" />

            <!-- Golden Metallic Rim -->
            <ellipse cx="60" cy="38" rx="37" ry="8" stroke="url(#potGoldRim)" stroke-width="2.5" fill="none" />
        </svg>

        <!-- Brand Loading Typography -->
        <div class="loader-typography">
            <span class="loader-brand-title">{{ $defaultText }}</span>
            <div class="loader-dots-pulse">
                <span>{{ $defaultSub }}</span>
            </div>
        </div>

    </div>
</div>
