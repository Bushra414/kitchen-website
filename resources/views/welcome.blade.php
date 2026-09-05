@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'ميزون آند كو — أدوات المطبخ وفنون الطهي الراقية' : 'Maison & Co. — Haute Cuisine & Culinary Arts')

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
                        <span>{{ app()->getLocale() === 'ar' ? 'صُنعت للمائدة.' : 'Crafted for the table.' }}</span><br>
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
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                        </a>
                        <a href="#categories" class="btn btn-secondary btn-lg">
                            <span>{{ app()->getLocale() === 'ar' ? 'استكشف الأقسام المختارة' : 'Explore Curated Divisions' }}</span>
                        </a>
                    </div>

                    <div class="hero-stats stagger-group">
                        <div>
                            <div class="hero-stat-num"><span class="tabular">100</span><span>yr</span></div>
                            <div class="hero-stat-label">{{ app()->getLocale() === 'ar' ? 'ضمان الموقد العريق' : 'Heirloom Guarantee' }}</div>
                        </div>
                        <div>
                            <div class="hero-stat-num"><span class="tabular">{{ $totalProductCount }}</span><span>✦</span></div>
                            <div class="hero-stat-label">{{ app()->getLocale() === 'ar' ? 'قطعة مطبخية فاخرة' : 'Curated Essentials' }}</div>
                        </div>
                        <div>
                            <div class="hero-stat-num"><span class="tabular">4.9</span><span>★</span></div>
                            <div class="hero-stat-label">{{ app()->getLocale() === 'ar' ? 'تقييم كبار الطهاة' : 'Master Chef Rating' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Right: Layered Haute Cuisine Visual Composition -->
                <div class="hero-visual-card reveal-scale">
                    <div class="hero-img-wrap hover-lift">
                        <img src="https://images.unsplash.com/photo-1584990347449-39b56f8f537b?auto=format&fit=crop&w=1200&q=85" alt="Artisanal French Dutch Oven on kitchen hearth" class="hero-main-img" fetchpriority="high">
                        <div class="hero-img-overlay"></div>

                        <!-- Floating Spec Card -->
                        <div class="hero-floating-card">
                            <div class="hero-floating-icon">✦</div>
                            <div>
                                <div style="font-family: var(--font-mono); font-size: 0.6875rem; color: var(--gold); text-transform: uppercase;">{{ app()->getLocale() === 'ar' ? 'التحفة المميزة' : 'Featured Masterpiece' }}</div>
                                <h3 style="font-family: var(--font-display); font-size: 1.125rem; font-weight: 600; color: var(--ink); margin-bottom: 0.125rem;">{{ app()->getLocale() === 'ar' ? 'حلة حديد زهر فرنسية ٢٨ سم' : 'Cast Iron Dutch Oven 28cm' }}</h3>
                                <p style="font-size: 0.75rem; color: var(--ink-3); margin: 0;">{{ app()->getLocale() === 'ar' ? 'مينا معدنية نقية ثلاثية الطبقات' : 'Triple-vitrified French mineral enamel' }}</p>
                            </div>
                        </div>

                        <!-- Floating Guarantee Badge -->
                        <div class="hero-guarantee-pill">
                            <span>🔒 {{ app()->getLocale() === 'ar' ? 'شحن سريع مجاني فوق ١,٠٠٠ ج.م' : 'Express Dispatch Across Egypt' }}</span>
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
                <span class="section-label">{{ app()->getLocale() === 'ar' ? 'الأقسام المختارة' : 'Curated Divisions' }}</span>
                <h2 class="section-title">
                    <span>{{ app()->getLocale() === 'ar' ? 'مجموعة المطبخ ' : 'The Culinary ' }}</span>
                    <em>{{ app()->getLocale() === 'ar' ? 'الكاملة' : 'Collection' }}</em>
                </h2>
                <p class="section-desc">{{ app()->getLocale() === 'ar' ? 'مقسمة حسب الاستخدام وتخصصات الطهي. كل قطعة صُممت لتحقيق أداء استثنائي وأناقة متناهية.' : 'Organized by culinary discipline. Each object engineered for professional performance and tabletop elegance.' }}</p>
            </div>

            <div class="categories-bento stagger-group">
                @php
                    $bentoLayoutClasses = ['bento-large', 'bento-medium', 'bento-small', 'bento-small', 'bento-medium', 'bento-large'];
                @endphp
                @foreach($categories as $idx => $cat)
                    <a href="{{ loc_route('products.index', ['cat' => $cat->slug]) }}" class="bento-card {{ $bentoLayoutClasses[$idx % count($bentoLayoutClasses)] }} hover-lift" aria-label="{{ $cat->name }}">
                        <img src="{{ $cat->image ?? 'https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $cat->name }}" class="bento-card-bg" loading="lazy">
                        <div class="bento-card-gradient"></div>
                        <div class="bento-card-content">
                            @if($cat->badge)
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
                    <span class="section-label">{{ app()->getLocale() === 'ar' ? 'إصدارات الاستوديو' : 'Studio Releases' }}</span>
                    <h2 class="section-title">
                        <span>{{ app()->getLocale() === 'ar' ? 'المتجر ' : 'Curated ' }}</span>
                        <em>{{ app()->getLocale() === 'ar' ? 'المختار' : 'Shop' }}</em>
                    </h2>
                </div>

                <!-- Category Quick Links -->
                <div class="curated-filter-tabs" role="tablist">
                    <a href="{{ loc_route('products.index') }}" class="curated-filter-tab active">{{ app()->getLocale() === 'ar' ? 'جميع القطع' : 'All Pieces' }}</a>
                    @foreach($categories->take(3) as $cat)
                        <a href="{{ loc_route('products.index', ['cat' => $cat->slug]) }}" class="curated-filter-tab">{{ $cat->name }}</a>
                    @endforeach
                </div>
            </div>

            <!-- Dynamic Product Grid from Database -->
            <div class="curated-products-grid">
                @foreach($featuredProducts as $fp)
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
                    <span class="section-label">{{ app()->getLocale() === 'ar' ? 'المسابك والأصل' : 'Foundry & Provenance' }}</span>
                    <h2 class="section-title">
                        <span>{{ app()->getLocale() === 'ar' ? 'صُنعت بصبر وحرفية ' : 'Built with Uncompromising ' }}</span>
                        <em>{{ app()->getLocale() === 'ar' ? 'لا تضاهى' : 'Patience' }}</em>
                    </h2>
                    <p class="story-lead">
                        {{ app()->getLocale() === 'ar' 
                            ? 'تأسست ميزون آند كو عام ٢٠١٨ بقناعة راسخة: يجب أن تدوم أدوات المطبخ لأجيال، وتقاوم النزعة الاستهلاكية السريعة، وتزداد جمالاً مع كل استخدام على موقدك.' 
                            : 'Founded in 2018, Maison & Co. was established with a singular conviction: kitchen objects should outlive trends, resist engineered obsolescence, and gain beauty through daily hearthside use.' }}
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
                        <img src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=1000&q=80" alt="Artisan iron casting at foundry workshop" class="story-main-img" loading="lazy">
                        <div class="story-img-overlay"></div>
                        
                        <!-- Floating Workshop Stat Badge -->
                        <div class="story-floating-badge">
                            <span class="story-badge-num tabular">12</span>
                            <span class="story-badge-txt">{{ app()->getLocale() === 'ar' ? 'سنوات تدريب حرفي لكل معلم مسبك' : 'Years Artisan Apprenticeship per Foundry Master' }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ====================================================
         6. CHEF & CRITIC TESTIMONIALS
         ==================================================== -->
    <section id="testimonials" class="section section-alt" aria-label="Chef and Customer Reviews">
        <div class="container">

            <div class="section-header reveal-up">
                <span class="section-label">{{ app()->getLocale() === 'ar' ? 'آراء الخبراء' : 'Culinary Acclaim' }}</span>
                <h2 class="section-title">
                    <span>{{ app()->getLocale() === 'ar' ? 'بشهادة كبار ' : 'Endorsed by ' }}</span>
                    <em>{{ app()->getLocale() === 'ar' ? 'الطهاة' : 'Masters' }}</em>
                </h2>
                <p class="section-desc">{{ app()->getLocale() === 'ar' ? 'تحظى بثقة مطابخ ميشلان وهواة الطهي الأكثر تطلباً في مصر والشرق الأوسط.' : 'Trusted by Michelin-starred kitchens and devoted gastronomists worldwide.' }}</p>
            </div>

            <div class="testimonials-grid stagger-group">

                <article class="testimonial-card hover-lift">
                    <div class="testimonial-stars stars-gold">★★★★★</div>
                    <blockquote class="testimonial-quote">
                        "The heat distribution on the Dutch Oven rivaled every century-old piece in my brigade. It retains moisture with surgical precision."
                    </blockquote>
                    <div class="testimonial-author">
                        <img src="https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&w=120&q=80" alt="Chef Laurent Vasseur" class="testimonial-avatar" loading="lazy">
                        <div>
                            <h4 class="testimonial-name">Chef Laurent Vasseur</h4>
                            <span class="testimonial-role">Executive Chef, Le Chêne · 2 Michelin Stars</span>
                        </div>
                    </div>
                </article>

                <article class="testimonial-card hover-lift">
                    <div class="testimonial-stars stars-gold">★★★★★</div>
                    <blockquote class="testimonial-quote">
                        "The reactive glaze serving bowls and airtight jars elevate ordinary dining into an intimate aesthetic celebration. Truly heirloom craftsmanship."
                    </blockquote>
                    <div class="testimonial-author">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80" alt="Camille Durand" class="testimonial-avatar" loading="lazy">
                        <div>
                            <h4 class="testimonial-name">Camille Durand</h4>
                            <span class="testimonial-role">Culinary Author & Food Stylist, Paris</span>
                        </div>
                    </div>
                </article>

                <article class="testimonial-card hover-lift">
                    <div class="testimonial-stars stars-gold">★★★★★</div>
                    <blockquote class="testimonial-quote">
                        "Finally, cookware that does not design for planned obsolescence. The Tri-Ply Skillet and Damascus knives are practically indestructible."
                    </blockquote>
                    <div class="testimonial-author">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=120&q=80" alt="Marcus Thorne" class="testimonial-avatar" loading="lazy">
                        <div>
                            <h4 class="testimonial-name">Marcus Thorne</h4>
                            <span class="testimonial-role">Restaurateur & Artisan Baker, London</span>
                        </div>
                    </div>
                </article>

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
