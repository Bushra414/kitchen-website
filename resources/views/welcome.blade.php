@extends('layouts.app')

@section('title',
    app()->getLocale() === 'ar'
    ? ' عباده شركة ذات مسئولية محدودة — أدوات المطبخ وفنون الطهي الراقيةشركة
    ذات مسئولية محدودة '
    : 'Ebadah Company - Haute Cuisine & Culinary Arts')

@section('content')

    <!-- ====================================================
                 1. HERO SECTION (EDITORIAL SPLIT & HAPTIC COMPOSITION)
                 ==================================================== -->
    <section id="hero" class="hero" aria-label="Haute Cuisine & Culinary Arts">
        <div class="container">
            <div class="hero-grid">

                <!-- Left: Editorial Headline & Actions -->
                <div class="hero-content reveal-up">
                    <div class="hero-badge">
                        <span class="dot"></span>
                        <span>{{ app()->getLocale() === 'ar' ? 'تأسست ٢٠١٨ · فنون الطهي وأدوات المطبخ الراقية' : 'Est. 2018 · Haute Cuisine & Culinary Arts' }}</span>
                    </div>

                    <h1 class="hero-title">
                        <span>{{ app()->getLocale() === 'ar' ? 'صُنعت للمائدة.' : 'Crafted for the table.' }}</span>
                        <em>{{ app()->getLocale() === 'ar' ? 'وهُندست لتدوم مدى الحياة.' : 'Engineered for life.' }}</em>
                    </h1>

                    <p class="hero-sub">
                        {{ app()->getLocale() === 'ar'
                            ? 'اكتشف أواني الطهي الفاخرة، الخزف الحرفي، وأدوات المطبخ المصممة بأناقة فرنسية راقية وعلم ديناميكا حرارية لتدوم أجيالاً.'
                            : 'Discover heirloom cookware, artisanal food storage, and culinary essentials designed with quiet Parisian restraint, thermal science, and uncompromising durability.' }}
                    </p>

                    <div class="hero-ctas">
                        <a href="{{ loc_route('products.index') }}" class="btn btn-primary btn-lg">
                            <span>{{ app()->getLocale() === 'ar' ? 'استكشف كتالوج المطبخ ✦' : 'Explore Kitchenware Catalog ✦' }}</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14m-7-7 7 7-7 7" />
                            </svg>
                        </a>
                        <a href="#categories" class="btn btn-secondary btn-lg">
                            <span>{{ app()->getLocale() === 'ar' ? 'استكشف الأقسام المختارة' : 'Explore Curated Divisions' }}</span>
                        </a>
                    </div>

                    <div class="hero-stats stagger-group">
                        <div>
                            <div class="hero-stat-num"><span class="tabular">100</span><span>yr</span></div>
                            <div class="hero-stat-label">
                                {{ app()->getLocale() === 'ar' ? 'ضمان الموقد العريق' : 'Heirloom Guarantee' }}</div>
                        </div>
                        <div>
                            <div class="hero-stat-num"><span class="tabular">{{ $totalProductCount }}</span><span>✦</span>
                            </div>
                            <div class="hero-stat-label">
                                {{ app()->getLocale() === 'ar' ? 'قطعة مطبخية فاخرة' : 'Curated Essentials' }}</div>
                        </div>
                        <div>
                            <div class="hero-stat-num"><span class="tabular">4.9</span><span>★</span></div>
                            <div class="hero-stat-label">
                                {{ app()->getLocale() === 'ar' ? 'تقييم كبار الطهاة' : 'Master Chef Rating' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Right: Layered Haute Cuisine Visual Composition -->
                <div class="hero-visual-card reveal-scale">
                    <div class="hero-img-wrap hover-lift">
                        <img src="https://cdn.sanity.io/images/fr9flhkd/main/0a4e2d29a6f3441a0d7d661fe8d9f99b4a910cfe-1500x1500.jpg?auto=format&q=75&w=3840"
                            alt="Artisanal French Dutch Oven on kitchen hearth" class="hero-main-img" fetchpriority="high">
                        <div class="hero-img-overlay"></div>

                        <!-- Floating Spec Card -->
                        <div class="hero-floating-card">
                            <div class="hero-floating-icon">✦</div>
                            <div>
                                <div
                                    style="font-family: var(--font-mono); font-size: 0.6875rem; color: var(--gold); text-transform: uppercase;">
                                    {{ app()->getLocale() === 'ar' ? 'التحفة المميزة' : 'Featured Masterpiece' }}</div>
                                <h3
                                    style="font-family: var(--font-display); font-size: 1.125rem; font-weight: 600; color: var(--ink); margin-bottom: 0.125rem;">
                                    {{ app()->getLocale() === 'ar' ? 'حلة حديد زهر فرنسية ٢٨ سم' : 'Cast Iron Dutch Oven 28cm' }}
                                </h3>
                                <p style="font-size: 0.75rem; color: var(--ink-3); margin: 0;">
                                    {{ app()->getLocale() === 'ar' ? 'مينا معدنية نقية ثلاثية الطبقات' : 'Triple-vitrified French mineral enamel' }}
                                </p>
                            </div>
                        </div>

                        <!-- Floating Guarantee Badge -->
                        <div class="hero-guarantee-pill">
                            <span>🔒
                                {{ app()->getLocale() === 'ar' ? 'شحن سريع مجاني فوق ١,٠٠٠ ج.م' : 'Express Dispatch Across Egypt' }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ====================================================
                 2. CURATED DIVISIONS / CATEGORIES (ASYMMETRIC BENTO)
                 ==================================================== -->
    <section id="categories" class="section" aria-label="Curated Kitchen Categories">
        <div class="container">

            <div class="section-header reveal-up">
                <span
                    class="section-label">{{ app()->getLocale() === 'ar' ? 'الأقسام المختارة' : 'Curated Divisions' }}</span>
                <h2 class="section-title">
                    <span>{{ app()->getLocale() === 'ar' ? 'مجموعة المطبخ ' : 'The Culinary ' }}</span>
                    <em>{{ app()->getLocale() === 'ar' ? 'الكاملة' : 'Collection' }}</em>
                </h2>
                <p class="section-desc">
                    {{ app()->getLocale() === 'ar' ? 'مقسمة حسب الاستخدام وتخصصات الطهي. كل قطعة صُممت لتحقيق أداء استثنائي وأناقة متناهية.' : 'Organized by culinary discipline. Each object engineered for professional performance and tabletop elegance.' }}
                </p>
            </div>

            <div class="categories-bento stagger-group">
                @php
                    $bentoLayoutClasses = [
                        'bento-large',
                        'bento-medium',
                        'bento-small',
                        'bento-small',
                        'bento-medium',
                        'bento-large',
                    ];
                @endphp
                @foreach ($categories as $idx => $cat)
                    <a href="{{ loc_route('products.index', ['cat' => $cat->slug]) }}"
                        class="bento-card {{ $bentoLayoutClasses[$idx % count($bentoLayoutClasses)] }} hover-lift"
                        aria-label="{{ $cat->name }}">
                        <img src="{{ $cat->image ?? 'https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=800&q=80' }}"
                            alt="{{ $cat->name }}" class="bento-card-bg" loading="lazy">
                        <div class="bento-card-gradient"></div>
                        <div class="bento-card-content">
                            @if ($cat->badge)
                                <span class="bento-badge">{{ $cat->badge }}</span>
                            @endif
                            <h3 class="bento-card-title">{{ $cat->name }}</h3>
                            <p class="bento-card-desc">{{ $cat->description }}</p>
                            <span class="bento-card-arrow">→</span>
                        </div>
                    </a>
                @endforeach
            </div>

        </div>
    </section>

    <!-- ====================================================
                 4. CURATED SHOP SECTION (DYNAMIC RELEASES GRID)
                 ==================================================== -->
    <section id="featured" class="section section-alt" aria-label="Curated Studio Shop">
        <div class="container">

            <div class="curated-header-flex reveal-up">
                <div>
                    <span
                        class="section-label">{{ app()->getLocale() === 'ar' ? 'إصدارات الاستوديو' : 'Studio Releases' }}</span>
                    <h2 class="section-title">
                        <span>{{ app()->getLocale() === 'ar' ? 'المتجر ' : 'Curated ' }}</span>
                        <em>{{ app()->getLocale() === 'ar' ? 'المختار' : 'Shop' }}</em>
                    </h2>
                </div>

                <!-- Category Quick Links -->
                <div class="curated-filter-tabs" role="tablist">
                    <a href="{{ loc_route('products.index') }}"
                        class="curated-filter-tab active">{{ app()->getLocale() === 'ar' ? 'جميع القطع' : 'All Pieces' }}</a>
                    @foreach ($categories->take(3) as $cat)
                        <a href="{{ loc_route('products.index', ['cat' => $cat->slug]) }}"
                            class="curated-filter-tab">{{ $cat->name }}</a>
                    @endforeach
                </div>
            </div>

            <!-- Dynamic Product Grid from Database -->
            <div class="curated-products-grid">
                @foreach ($featuredProducts as $fp)
                    <x-product-card :product="$fp" />
                @endforeach
            </div>

            <!-- Explore All Catalog Link -->
            <div style="text-align: center; margin-top: 3.5rem;" class="reveal-up">
                <a href="{{ loc_route('products.index') }}" class="btn btn-primary btn-lg">
                    <span>{{ app()->getLocale() === 'ar' ? "استكشف كتالوج المطبخ الكامل ({$totalProductCount} قطعة) ✦" : "Explore Full Kitchenware Catalog ({$totalProductCount} Pieces) ✦" }}</span>
                </a>
            </div>

        </div>
    </section>

    <!-- ====================================================
                 5. PROVENANCE & FOUNDRY HERITAGE STORY
                 ==================================================== -->
    <section id="story" class="section" aria-label="Provenance and Craftsmanship Story">
        <div class="container">
            <div class="story-grid">

                <!-- Left: Editorial Brand Narrative -->
                <div class="story-content reveal-left">
                    <span
                        class="section-label">{{ app()->getLocale() === 'ar' ? 'المسابك والأصل' : 'Foundry & Provenance' }}</span>
                    <h2 class="section-title">
                        <span>{{ app()->getLocale() === 'ar' ? 'صُنعت بصبر وحرفية ' : 'Built with Uncompromising ' }}</span>
                        <em>{{ app()->getLocale() === 'ar' ? 'لا تضاهى' : 'Patience' }}</em>
                    </h2>
                    <p class="story-lead">
                        {{ app()->getLocale() === 'ar'
                            ? 'تأسست شركة عباده للأجهزة الكهربائية عام ٢٠١٨ بقناعة راسخة: يجب أن تدوم أدوات المطبخ لأجيال، وتقاوم النزعة الاستهلاكية السريعة، وتزداد جمالاً مع كل استخدام على موقدك.'
                            : 'Founded in 2018, Ebadah Company was established with a singular conviction: kitchen objects should outlive trends, resist engineered obsolescence, and gain beauty through daily hearthside use.' }}
                    </p>
                    <p class="story-p">
                        {{ app()->getLocale() === 'ar'
                            ? 'من مسابك صب الرمل العريقة في شمال فرنسا إلى مشاغل الخزف الحرفية، نجمع بين عراقة التعدين وأحدث معايير الهندسة الحرارية المتقدمة.'
                            : 'From our sand-casting foundries in northern France to third-generation artisans in Kyoto, we marry artisanal metallurgy with modern thermodynamic engineering.' }}
                    </p>

                    <div class="story-badges-list stagger-group">
                        <div class="story-badge-item">
                            <div class="story-badge-icon">✓</div>
                            <span>{{ app()->getLocale() === 'ar' ? 'قلب حديد معاد تدويره ١٠٠٪' : '100% Recycled Iron Core' }}</span>
                        </div>
                        <div class="story-badge-item">
                            <div class="story-badge-icon">✓</div>
                            <span>{{ app()->getLocale() === 'ar' ? 'مينا زجاجية نقية خالية من الرصاص والسموم' : 'Non-Toxic Vitreous Mineral Enamel' }}</span>
                        </div>
                        <div class="story-badge-item">
                            <div class="story-badge-icon">✓</div>
                            <span>{{ app()->getLocale() === 'ar' ? 'ضمان شامل مدى الحياة على الموقد' : 'Lifetime Hearth Guarantee' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Workshop Still Photography Composition -->
                <div class="story-media reveal-right">
                    <div class="story-img-card hover-lift">
                        <img src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=1000&q=80"
                            alt="Artisan iron casting at foundry workshop" class="story-main-img" loading="lazy">
                        <div class="story-img-overlay"></div>

                        <!-- Floating Workshop Stat Badge -->
                        <div class="story-floating-badge">
                            <span class="story-badge-num tabular">12</span>
                            <span
                                class="story-badge-txt">{{ app()->getLocale() === 'ar' ? 'سنوات تدريب حرفي لكل معلم مسبك' : 'Years Artisan Apprenticeship per Foundry Master' }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ====================================================
         6. FLAGSHIP BOUTIQUE & SHOWROOM LOCATION
         ==================================================== -->
    <section id="location" class="section section-alt" aria-label="{{ app()->getLocale() === 'ar' ? 'صالة العرض والموقع' : 'Store Location & Showroom' }}">
        <div class="container">

            <div class="section-header reveal-up">
                <span class="section-label">{{ app()->getLocale() === 'ar' ? 'معرضنا وصالة العرض' : 'Flagship Boutique & Showroom' }}</span>
                <h2 class="section-title">
                    <span>{{ app()->getLocale() === 'ar' ? 'تفضل بزيارة ' : 'Experience Our ' }}</span>
                    <em>{{ app()->getLocale() === 'ar' ? 'صالة العرض' : 'Flagship Store' }}</em>
                </h2>
                <p class="section-desc">
                    {{ app()->getLocale() === 'ar'
                        ? 'عايش تجربة طهي راقية والمس جودة أواني الطهي، السكاكين الفولاذية، وحلول تنظيم المطبخ بنفسك بصحبة مستشارينا المتخصصين.'
                        : 'Immerse yourself in our curated culinary universe. Test tactile heat response, feel balanced artisan knives, and consult with our kitchen specialists in person.' }}
                </p>
            </div>

            <div class="showroom-grid stagger-group">

                <!-- Left: Showroom Info & Concierge Card -->
                <div class="showroom-card showroom-info-card hover-lift">
                    
                    <!-- Header with status badge -->
                    <div class="showroom-header">
                        <div class="showroom-status-badge">
                            <span class="status-dot-pulse" aria-hidden="true"></span>
                            <span class="status-badge-text">
                                {{ app()->getLocale() === 'ar' ? 'مفتوح لاستقبالكم يومياً • ١٠:٠٠ ص – ١٠:٠٠ م' : 'Open Daily for Visitors • 10:00 AM – 10:00 PM' }}
                            </span>
                        </div>
                        <span class="showroom-city-tag">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            {{ app()->getLocale() === 'ar' ? 'حمام التلات، الجمالية، القاهرة' : 'Hamam El-Talat, El-Gamaleya, Cairo' }}
                        </span>
                    </div>

                    <!-- Address & Location Title -->
                    <div class="showroom-location-meta">
                        <h3 class="showroom-branch-name">
                            {{ app()->getLocale() === 'ar' ? 'معرض شركة عباده — حمام التلات' : 'Ebadah Company Store — Hamam El-Talat' }}
                        </h3>
                        <p class="showroom-address-text">
                            <svg class="showroom-pin-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            <span>
                                {{ app()->getLocale() === 'ar'
                                    ? '٧ حمام التلات، سنتر آل كامل، محل الصعيدي، الجمالية، محافظة القاهرة 4331001.'
                                    : '7 Hamam El-Talat, Al Kamel Center, El Saidy Shop, El-Gamaleya, Cairo Governorate 4331001.' }}
                            </span>
                        </p>
                    </div>

                    <!-- Meta Details: Hours & Contact -->
                    <div class="showroom-meta-box">
                        <div class="showroom-meta-item">
                            <div class="showroom-meta-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <div>
                                <span class="showroom-meta-label">{{ app()->getLocale() === 'ar' ? 'ساعات العمل' : 'Opening Hours' }}</span>
                                <span class="showroom-meta-val">{{ app()->getLocale() === 'ar' ? 'السبت – الجمعة: ١٠:٠٠ ص – ١٠:٠٠ م' : 'Sat – Fri: 10:00 AM – 10:00 PM' }}</span>
                            </div>
                        </div>

                        <div class="showroom-meta-item">
                            <div class="showroom-meta-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </div>
                            <div>
                                <span class="showroom-meta-label">{{ app()->getLocale() === 'ar' ? 'خدمة العملاء والحجوزات' : 'Concierge & Direct Line' }}</span>
                                <span class="showroom-meta-val tabular" dir="ltr"><a href="tel:+201008924140">+20 100 892 4140</a></span>
                            </div>
                        </div>
                    </div>

                    <!-- Boutique Features -->
                    <div class="showroom-features-list">
                        <div class="showroom-feature-item">
                            <span class="feature-icon-badge">🍳</span>
                            <div class="feature-text-wrap">
                                <strong>{{ app()->getLocale() === 'ar' ? 'مطبخ تجارب تفاعلي' : 'Live Induction Testing Kitchen' }}</strong>
                                <p>{{ app()->getLocale() === 'ar' ? 'اختبر توزيع الحرارة واستجابة أواني الطهي على الحث المباشر واللهب قبل الشراء.' : 'Experience induction & flame thermal response hands-on before choosing.' }}</p>
                            </div>
                        </div>

                        <div class="showroom-feature-item">
                            <span class="feature-icon-badge">🔪</span>
                            <div class="feature-text-wrap">
                                <strong>{{ app()->getLocale() === 'ar' ? 'ركن شحذ وصيانة السكاكين' : 'Artisan Knife Sharpening Bar' }}</strong>
                                <p>{{ app()->getLocale() === 'ar' ? 'خدمة صيانة وشحذ احترافية على أحجار الماء اليابانية لعملائنا الكرام.' : 'Complimentary blade maintenance and sharpening on authentic water stones.' }}</p>
                            </div>
                        </div>

                        <div class="showroom-feature-item">
                            <span class="feature-icon-badge">✦</span>
                            <div class="feature-text-wrap">
                                <strong>{{ app()->getLocale() === 'ar' ? 'استشارات تجهيز المطابخ الفاخرة' : 'Bespoke Registry & Kitchen Planning' }}</strong>
                                <p>{{ app()->getLocale() === 'ar' ? 'جلسات استشارية خاصة لاختيار أطقم الطهي وتجهيزات القصور ومطابخ الطهاة.' : 'Private consultations for culinary bridal registries and luxury residential villas.' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="showroom-actions">
                        <a href="https://maps.google.com/?q=7+Hamam+El+Talat+El+Gamaleya+Cairo+Governorate+4331001" target="_blank" rel="noopener noreferrer" class="btn btn-primary showroom-action-btn">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
                            <span>{{ app()->getLocale() === 'ar' ? 'الاتجاهات عبر خرائط جوجل' : 'Get Directions via Google Maps' }}</span>
                            <span class="btn-arrow" aria-hidden="true">↗</span>
                        </a>
                        <a href="https://wa.me/201008924140?text={{ urlencode(app()->getLocale() === 'ar' ? 'مرحباً، أود الاستفسار عن زيارة معرض شركة عباده في حمام التلات (سنتر آل كامل - محل الصعيدي).' : 'Hello, I would like to inquire about visiting Ebadah Company store at Hamam El-Talat (Al Kamel Center - El Saidy).') }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline showroom-action-btn">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                            <span>{{ app()->getLocale() === 'ar' ? 'تواصل عبر واتساب' : 'WhatsApp Concierge' }}</span>
                        </a>
                    </div>

                </div>

                <!-- Right: Interactive Map & Showroom Visuals -->
                <div class="showroom-card showroom-map-card hover-lift">
                    
                    <!-- Map Wrapper -->
                    <div class="showroom-map-wrap">
                        <iframe 
                            class="showroom-map-iframe"
                            title="{{ app()->getLocale() === 'ar' ? 'خريطة موقع معرض شركة عباده' : 'Ebadah Company Showroom Location Map' }}"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3453.5898326497777!2d31.253364975345068!3d30.048623074921515!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x145841198bfa17bd%3A0x4f41b49584c05f4c!2z2K3Zhdin2YUg2KfZhNiq2YTYp9iqINin2YTYtdi52YrYr9mK!5e0!3m2!1sen!2seg!4v1788644833895!5m2!1sen!2seg"
                            width="100%" 
                            height="340" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                        
                        <!-- Floating Glass Badge on Map -->
                        <div class="showroom-map-pill">
                            <span class="pill-dot">✦</span>
                            <div class="pill-text">
                                <strong>{{ app()->getLocale() === 'ar' ? 'صالة العرض والفرع الرئيسي' : 'Flagship Store & Center' }}</strong>
                                <small>{{ app()->getLocale() === 'ar' ? 'حمام التلات • سنتر آل كامل (محل الصعيدي)' : 'Hamam El-Talat • Al Kamel Center (El Saidy)' }}</small>
                            </div>
                        </div>
                    </div>

                    <!-- Atmospheric Showroom Gallery Preview -->
                    <div class="showroom-gallery-sec">
                        <div class="showroom-gallery-title-row">
                            <span class="showroom-gallery-label">{{ app()->getLocale() === 'ar' ? 'أجواء صالة العرض' : 'Boutique Atmosphere' }}</span>
                            <span class="showroom-gallery-sub">{{ app()->getLocale() === 'ar' ? 'أكثر من ٥٠٠+ قطعة معروضة' : '500+ Curated Pieces on Display' }}</span>
                        </div>
                        <div class="showroom-gallery-grid">
                            <div class="showroom-gallery-item">
                                <img src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=600&q=80" alt="Showroom Cookware Display" loading="lazy">
                                <span class="gallery-caption">{{ app()->getLocale() === 'ar' ? 'أطقم الطهي' : 'Cookware Gallery' }}</span>
                            </div>
                            <div class="showroom-gallery-item">
                                <img src="https://images.unsplash.com/photo-1593618998160-e34014e67546?auto=format&fit=crop&w=600&q=80" alt="Knife & Cutlery Atelier" loading="lazy">
                                <span class="gallery-caption">{{ app()->getLocale() === 'ar' ? 'السكاكين الحرفية' : 'Cutlery & Tools' }}</span>
                            </div>
                            <div class="showroom-gallery-item">
                                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=600&q=80" alt="Storage & Food Organization" loading="lazy">
                                <span class="gallery-caption">{{ app()->getLocale() === 'ar' ? 'حلول التخزين' : 'Storage Atelier' }}</span>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>

@endsection

@push('scripts')
    <script>
        // Atelier products data embedded for instant interactive switching
        window.ATELIER_PRODUCTS = @json($atelierProducts);
    </script>
@endpush
