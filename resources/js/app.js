import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from '@studio-freight/lenis';

gsap.registerPlugin(ScrollTrigger);

/* ============================================================
   1. LENIS SMOOTH SCROLL
   ============================================================ */
let lenis = null;
try {
  lenis = new Lenis({
    duration: 1.05,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    orientation: 'vertical',
    gestureOrientation: 'vertical',
    smoothWheel: true,
    syncTouch: false,
    touchMultiplier: 1.2,
  });

  lenis.on('scroll', ScrollTrigger.update);
  gsap.ticker.add((time) => {
    lenis.raf(time * 1000);
  });
  gsap.ticker.lagSmoothing(0);
} catch (e) {
  console.warn('Lenis scroll initialized in fallback mode');
}

// Smooth Anchor Link Scrolling
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', (e) => {
    const href = anchor.getAttribute('href');
    if (!href || href === '#' || href === '#!') return;
    const target = document.querySelector(href);
    if (target) {
      e.preventDefault();
      if (lenis) {
        lenis.scrollTo(target, {
          offset: window.innerWidth < 768 ? -56 : -70,
          duration: 1.1,
        });
      } else {
        target.scrollIntoView({ behavior: 'smooth' });
      }
      if (typeof closeMobileNav === 'function') {
        closeMobileNav();
      }
    }
  });
});

/* ============================================================
   2. I18N BILINGUAL LOCALIZATION (ENGLISH & ARABIC)
   ============================================================ */
export const I18N = {
  en: {
    // Navigation & Drawer
    nav_home: 'Home',
    nav_catalog: 'Kitchenware Catalog ✦',
    nav_atelier: 'Artisan Atelier',
    nav_categories: 'Categories',
    nav_curated: 'Curated Shop',
    nav_story: 'The Story',
    nav_cookware: 'Cookware',
    nav_storage: 'Storage',
    nav_sale: 'Sale %',
    nav_view_bag: 'View Shopping Bag',
    nav_saved_favs: 'Saved Favorites',
    menu_btn_label: 'Menu',
    menu_quick_actions: 'Quick Access',
    drawer_lang_label: 'Language / اللغة',
    drawer_nav_label: 'Culinary Catalog',
    drawer_shipping_perk: '🚚 Free express shipping over EGP 1,000 in Egypt',
    search_placeholder: 'Search cookware, ladles, storage jars, brands...',
    search_hint: '/',
    skip_link: 'Skip to main content',

    // Hero Section
    hero_badge: 'Est. 2018 · Haute Cuisine & Culinary Arts',
    hero_title_1: 'Crafted for the table.',
    hero_title_2: 'Engineered for life.',
    hero_sub: 'Discover heirloom cookware, hand-thrown ceramics, and culinary objects designed with quiet Parisian restraint, thermal science, and uncompromising durability.',
    hero_cta_atelier: 'Explore Atelier Showcase',
    hero_cta_shop: 'Explore Curated Shop',
    hero_stat_1_val: '100',
    hero_stat_1_unit: 'yr',
    hero_stat_1_lbl: 'Heirloom Guarantee',
    hero_stat_2_val: '5.5',
    hero_stat_2_unit: 'L',
    hero_stat_2_lbl: 'Enameled Dutch Capacity',
    hero_stat_3_val: '4.9',
    hero_stat_3_unit: '★',
    hero_stat_3_lbl: '2,800+ Verified Cooks',
    hero_featured_tag: 'Featured Masterpiece',
    hero_featured_title: 'Cast Iron Dutch Oven',
    hero_featured_sub: 'Triple-vitrified French mineral enamel',
    hero_guarantee: '🔒 100-Year Hearth Warranty',

    // Atelier Section
    atelier_label: 'Interactive Atelier',
    atelier_title_1: 'Inspect Craftsmanship in ',
    atelier_title_2: 'Detail',
    atelier_desc: 'Explore hand-thrown glazes, precision metallurgy, and technical specifications with interactive finish previews and tactile inspection.',
    atelier_zoom_hint: 'Hover / Drag to Inspect Texture',
    atelier_swatch_label: 'Finish Selected:',
    atelier_btn_add: 'Add Atelier Edition to Bag',
    atelier_btn_specs: 'Full Catalog ✦',

    // Categories Section
    categories_label: 'Curated Divisions',
    categories_title_1: 'The Culinary ',
    categories_title_2: 'Collection',
    categories_desc: 'Organized by discipline. Each object engineered for professional performance and tabletop elegance.',
    cat_cookware_title: 'Heirloom Cookware',
    cat_cookware_sub: 'Dutch Ovens · Tri-Ply Skillets · Braisers',
    cat_ceramics_title: 'Artisanal Ceramics',
    cat_ceramics_sub: 'Reactive Stoneware · Pour-Over Bowls',
    cat_cutlery_title: 'Cutlery & Tools',
    cat_cutlery_sub: 'Damascus Steel · Walnut Prep Utensils',
    cat_tableware_title: 'Tableware & Glass',
    cat_tableware_sub: 'Mouth-Blown Carafes · Storage Jars',

    // Curated Section
    curated_label: 'Studio Releases',
    curated_title_1: 'Curated ',
    curated_title_2: 'Shop',
    curated_desc: 'Limited small-batch drops and signature foundations for the discerning home chef.',
    tab_all: 'All Pieces',
    tab_cookware: 'Cookware',
    tab_ceramics: 'Ceramics',
    tab_tools: 'Tools & Knives',
    tab_tableware: 'Tableware',

    // Story Section
    story_label: 'Foundry & Provenance',
    story_title_1: 'Built with Uncompromising ',
    story_title_2: 'Patience',
    story_p1: 'Founded in 2018, Maison & Co. was established with a singular conviction: kitchen objects should outlive trends, resist engineered obsolescence, and gain beauty through daily hearthside use.',
    story_p2: 'From our sand-casting foundries in northern France to third-generation potters in Kyoto, we marry artisanal metallurgy with modern thermodynamic engineering.',
    story_badge_1: '100% Recycled Iron Core',
    story_badge_2: 'Non-Toxic Vitreous Enamel',
    story_badge_3: 'Lifetime Transferable Warranty',

    // Testimonials
    test_label: 'Culinary Acclaim',
    test_title_1: 'Endorsed by ',
    test_title_2: 'Masters',
    test_desc: 'Trusted by Michelin-starred kitchens and devoted home gastronomists worldwide.',

    // PLP Products Page
    breadcrumb_home: 'Home',
    breadcrumb_products: 'Products',
    breadcrumb_current: 'Kitchenware & Kitchen Accessories',
    plp_hero_title: 'Kitchenware & Kitchen Accessories',
    plp_hero_desc: 'Explore our curated selection of professional-grade cookware, artisanal food storage jars, ergonomic prep utensils, high-performance baking molds, and clever countertop organizing solutions designed for everyday culinary mastery.',
    subcat_all: 'All Items',
    subcat_cookware: 'Cookware',
    subcat_bakeware: 'Bakeware',
    subcat_storage: 'Food Storage',
    subcat_utensils: 'Tools & Utensils',
    subcat_organising: 'Kitchen Organising',
    subcat_cleaning: 'Dish Washing',
    btn_filters: 'Filters',
    showing_prefix: 'Showing',
    showing_suffix: 'products',
    sort_by_label: 'Sort By:',
    sort_relevance: 'Relevance (Featured)',
    sort_newest: 'Newest Arrivals',
    sort_price_asc: 'Price: Low to High',
    sort_price_desc: 'Price: High to Low',
    sort_rating: 'Highest Rated',
    sort_discount: 'Biggest Discount %',
    applied_filters_label: 'Applied Filters:',
    clear_all: 'Clear All',
    refine_selection: 'Refine Selection',
    reset_all: 'Reset All',
    filter_category: 'Product Category',
    filter_material: 'Primary Material',
    filter_price_egp: 'Price Range (EGP)',
    price_under_500: 'Under 500',
    price_500_1500: '500 – 1.5k',
    price_1500_5000: '1.5k – 5k',
    price_5000_plus: '5k+',
    filter_discount_group: 'Special Offers & Discounts',
    filter_sale_only: 'On Sale Items Only',
    filter_disc_20: '20% Off or More',
    filter_disc_40: '40% Off or More',
    filter_brand_group: 'Brand',
    filter_avail_group: 'Availability & Rating',
    filter_instock_only: 'In Stock Only',
    filter_rating_48: '★ 4.8 & Above',
    btn_quick_view: 'Quick View',
    btn_add_plus: 'Add +',
    btn_add_cart: 'Add to Shopping Bag',
    empty_title: 'No products match your current filters',
    empty_desc: 'Try resetting some of your selected materials, price ranges, or categories to explore our full kitchen catalog.',
    empty_reset_btn: 'Reset All Filters',
    mobile_filter_title: 'Filter Catalog',
    mobile_filter_apply: 'Apply Filters',

    // Quick View Modal
    brand_prefix: 'Brand:',
    material_prefix: 'Material:',
    stock_in: 'In Stock — Ready for Next-Day Dispatch in Egypt',
    perk_genuine: '🔒 100% Genuine Certified',
    perk_returns: '✦ 30-Day Hassle-Free Returns',

    // Wishlist Drawer
    wishlist_title: 'Saved Wishlist',
    wishlist_empty_title: 'Your wishlist is empty',
    wishlist_empty_desc: 'Save your favorite culinary pieces to purchase later.',
    wishlist_move_all: 'Move All In-Stock to Bag',

    // Cart Drawer
    cart_title: 'Shopping Bag',
    cart_shipping_needed: 'Add EGP 1,000.00 for complimentary express shipping in Egypt',
    cart_shipping_free: '🎉 You have unlocked complimentary express shipping in Egypt!',
    cart_empty_title: 'Your shopping bag is empty',
    cart_empty_desc: 'Discover our heirloom cookware and add culinary essentials.',
    cart_subtotal: 'Subtotal',
    cart_checkout: 'Proceed to Checkout',
    cart_security_1: '🔒 256-Bit SSL Encryption',
    cart_security_2: '✦ 30-Day Returns',

    // Footer
    footer_journal: 'The Maison Journal',
    footer_club_title: 'Join the Culinary Club',
    footer_club_desc: 'Receive private studio release dates, chef interviews, and seasonal recipes. Enjoy 10% off your first kitchenware order.',
    footer_email_placeholder: 'Enter your email address',
    footer_subscribe_btn: 'Subscribe',
    footer_cs_title: 'Customer Service',
    footer_contact: 'Contact Us',
    footer_shipping_info: 'Shipping Information (Egypt)',
    footer_returns_info: 'Returns & Refunds',
    footer_track: 'Track Your Order',
    footer_help: 'Help Desk',
    footer_shopping_title: 'Shopping',
    footer_company_title: 'Company',
    footer_about: 'About Maison & Co.',
    footer_provenance: 'Our Foundries & Provenance',
    footer_showrooms: 'Showrooms in Cairo & Alexandria',
    footer_privacy: 'Privacy Policy',
    footer_terms: 'Terms & Conditions',
    footer_safe_title: 'Safe & Secure',
    footer_safe_desc: 'We accept Visa, Mastercard, Meeza, and Cash on Delivery across all Egypt governorates.',
    footer_copyright: '© Maison & Co. Kitchenware & Culinary Arts. All rights reserved.',
    footer_currency: 'Currency:',
    footer_egp: 'EGP (Egyptian Pound)',
    footer_region: '📍 Egypt & Middle East',

    // Currency & Toasts
    currency_label: 'EGP',
    toast_added_cart: 'Added to Shopping Bag',
    toast_saved_wishlist: 'Saved to Wishlist',
    toast_removed_wishlist: 'Removed from Wishlist',
    toast_theme_dark: 'Obsidian Atelier mode enabled',
    toast_theme_light: 'Alabaster Linen mode enabled',
    toast_lang_switched: 'Language switched to English',
  },

  ar: {
    // Navigation & Drawer
    nav_home: 'الرئيسية',
    nav_catalog: 'كتالوج المطبخ ✦',
    nav_atelier: 'استوديو الحِرفية',
    nav_categories: 'الأقسام',
    nav_curated: 'المتجر المختار',
    nav_story: 'قصتنا',
    nav_cookware: 'أواني الطهي',
    nav_storage: 'التخزين',
    nav_sale: 'العروض %',
    nav_view_bag: 'عرض حقيبة التسوق',
    nav_saved_favs: 'المفضلة المحفوظة',
    menu_btn_label: 'القائمة',
    menu_quick_actions: 'الوصول السريع',
    drawer_lang_label: 'اللغة / Language',
    drawer_nav_label: 'الكتالوج والأقسام',
    drawer_shipping_perk: '🚚 شحن سريع مجاني للطلبات فوق ١,٠٠٠ جنيه بمصر',
    search_placeholder: 'ابحث عن أواني، ملاعق، برطمانات تخزين، ماركات...',
    search_hint: '/',
    skip_link: 'التخطي إلى المحتوى الرئيسي',

    // Hero Section
    hero_badge: 'تأسست ٢٠١٨ · فنون الطهي والأدوات الراقية',
    hero_title_1: 'صُنعت للمائدة.',
    hero_title_2: 'صُممت لتدوم مدى الحياة.',
    hero_sub: 'اكتشف أواني طهي متوارثة، خزف يدوي، وأدوات مطبخ صُممت بدقة باريسية وهندسة حرارية مع متانة لا تقبل المساومة.',
    hero_cta_atelier: 'استكشف معرض الاستوديو',
    hero_cta_shop: 'تصفح المتجر المختار',
    hero_stat_1_val: '١٠٠',
    hero_stat_1_unit: 'عام',
    hero_stat_1_lbl: 'ضمان متوارث',
    hero_stat_2_val: '٥.٥',
    hero_stat_2_unit: 'لتر',
    hero_stat_2_lbl: 'سعة حلة الزهر المطلية',
    hero_stat_3_val: '٤.٩',
    hero_stat_3_unit: '★',
    hero_stat_3_lbl: 'أكثر من ٢,٨٠٠ طاهٍ موثق',
    hero_featured_tag: 'التحفة المميزة',
    hero_featured_title: 'حلة حديد زهر فرنسية',
    hero_featured_sub: 'مينا معدنية فرنسية ثلاثية الطبقات',
    hero_guarantee: '🔒 ضمان ١٠٠ عام على الموقد',

    // Atelier Section
    atelier_label: 'الاستوديو التفاعلي',
    atelier_title_1: 'افحص دقة الصنع ',
    atelier_title_2: 'بالتفصيل',
    atelier_desc: 'استكشف الطلاءات الخزفية اليدوية، والمعادن المصقولة بدقة والمواصفات الفنية مع معاينات تفاعلية للمسات النهائية.',
    atelier_zoom_hint: 'مرر أو اسحب لفحص الملمس والتفاصيل',
    atelier_swatch_label: 'اللون المختار:',
    atelier_btn_add: 'أضف إصدار الاستوديو للحقيبة',
    atelier_btn_specs: 'الكتالوج الكامل ✦',

    // Categories Section
    categories_label: 'الأقسام المختارة',
    categories_title_1: 'مجموعة المطبخ ',
    categories_title_2: 'الكاملة',
    categories_desc: 'مقسمة حسب الاستخدام. كل قطعة صُممت لتحقيق أداء احترافي وأناقة متناهية على مائدتك.',
    cat_cookware_title: 'أواني الطهي الفاخرة',
    cat_cookware_sub: 'حلل حديد زهر · طاسات ثلاثية الطبقات · أواني تحمير',
    cat_ceramics_title: 'الخزف الحرفي',
    cat_ceramics_sub: 'أواني فخارية لامعة · أطقم تقديم القهوة',
    cat_cutlery_title: 'السكاكين والأدوات',
    cat_cutlery_sub: 'صلب دمشقي · أدوات تقطيع من خشب الجوز',
    cat_tableware_title: 'أدوات المائدة والزجاج',
    cat_tableware_sub: 'أباريق زجاجية منفوخة يدوياً · برطمانات تخزين',

    // Curated Section
    curated_label: 'إصدارات الاستوديو',
    curated_title_1: 'المتجر ',
    curated_title_2: 'المختار',
    curated_desc: 'إصدارات محدودة وقطع أساسية منتقاة بعناية لعشاق فن الطهي المنزلي الرفيع.',
    tab_all: 'جميع القطع',
    tab_cookware: 'أواني الطهي',
    tab_ceramics: 'الخزف والفخار',
    tab_tools: 'السكاكين والأدوات',
    tab_tableware: 'أدوات المائدة',

    // Story Section
    story_label: 'المسابك والأصل',
    story_title_1: 'صُنعت بصبر وحرفية ',
    story_title_2: 'لا تضاهى',
    story_p1: 'تأسست ميزون آند كو عام ٢٠١٨ بقناعة راسخة: يجب أن تدوم أدوات المطبخ لأجيال وتزداد جمالاً مع كل استخدام على موقدك.',
    story_p2: 'من مسابك صب الرمل في شمال فرنسا إلى أمهر صانعي الفخار في كيوتو، نجمع بين عراقة التعدين وأحدث معايير الهندسة الحرارية.',
    story_badge_1: 'قلب حديد معاد تدويره ١٠٠٪',
    story_badge_2: 'مينا زجاجية نقية خالية من السموم',
    story_badge_3: 'ضمان شامل مدى الحياة قابل للنقل',

    // Testimonials
    test_label: 'آراء الخبراء',
    test_title_1: 'بشهادة كبار ',
    test_title_2: 'الطهاة',
    test_desc: 'تحظى بثقة مطاعم ميشلان وهواة الطهي الأكثر تطلباً في جميع أنحاء العالم.',

    // PLP Products Page
    breadcrumb_home: 'الرئيسية',
    breadcrumb_products: 'المنتجات',
    breadcrumb_current: 'أدوات المطبخ والإكسسوارات',
    plp_hero_title: 'أدوات المطبخ والإكسسوارات',
    plp_hero_desc: 'استكشف تشكيلتنا المختارة من أواني الطهي الاحترافية، برطمانات حفظ الأطعمة، أدوات التحضير المريحة، قوالب الخَبز عالية الأداء، وحلول تنظيم أسطح المطبخ العصرية.',
    subcat_all: 'جميع المنتجات',
    subcat_cookware: 'أواني الطهي',
    subcat_bakeware: 'أدوات الخَبز',
    subcat_storage: 'تخزين الطعام',
    subcat_utensils: 'الأدوات والملاعق',
    subcat_organising: 'تنظيم المطبخ',
    subcat_cleaning: 'غسيل الأطباق',
    btn_filters: 'تصفية المنتجات',
    showing_prefix: 'عرض',
    showing_suffix: 'منتج',
    sort_by_label: 'ترتيب حسب:',
    sort_relevance: 'الملاءمة (المميز)',
    sort_newest: 'الأحدث وصولاً',
    sort_price_asc: 'السعر: من الأقل للأعلى',
    sort_price_desc: 'السعر: من الأعلى للأقل',
    sort_rating: 'الأعلى تقييماً',
    sort_discount: 'أكبر نسبة خصم %',
    applied_filters_label: 'الفلاتر المطبقة:',
    clear_all: 'مسح الكل',
    refine_selection: 'تصفية النتائج',
    reset_all: 'إعادة ضبط الكل',
    filter_category: 'فئة المنتج',
    filter_material: 'المادة الأساسية',
    filter_price_egp: 'نطاق السعر (جنيه)',
    price_under_500: 'أقل من ٥٠٠',
    price_500_1500: '٥٠٠ – ١.٥ ألف',
    price_1500_5000: '١.٥ ألف – ٥ آلاف',
    price_5000_plus: '٥ آلاف+',
    filter_discount_group: 'العروض والخصومات الخاصة',
    filter_sale_only: 'القطع المخفضة فقط',
    filter_disc_20: 'خصم ٢٠٪ فأكثر',
    filter_disc_40: 'خصم ٤٠٪ فأكثر',
    filter_brand_group: 'العلامة التجارية',
    filter_avail_group: 'التوفر والتقييم',
    filter_instock_only: 'المتوفر في المخزن فقط',
    filter_rating_48: '★ ٤.٨ فأعلى',
    btn_quick_view: 'نظرة سريعة',
    btn_add_plus: 'أضف +',
    btn_add_cart: 'أضف إلى حقيبة التسوق',
    empty_title: 'لا توجد منتجات تطابق اختياراتك الحالية',
    empty_desc: 'يرجى تجربة إعادة ضبط بعض المواد أو الأسعار أو الفئات المختارة لاستعراض كتالوج المطبخ بالكامل.',
    empty_reset_btn: 'إعادة ضبط جميع الفلاتر',
    mobile_filter_title: 'تصفية الكتالوج',
    mobile_filter_apply: 'تطبيق الفلاتر',

    // Quick View Modal
    brand_prefix: 'العلامة التجارية:',
    material_prefix: 'المادة:',
    stock_in: 'متوفر بالمخزن — جاهز للشحن السريع خلال ٢٤-٤٨ ساعة في مصر',
    perk_genuine: '🔒 منتج أصلي ومضمون ١٠٠٪',
    perk_returns: '✦ إرجاع واستبدال مجاني خلال ٣٠ يوماً',

    // Wishlist Drawer
    wishlist_title: 'قائمة المفضلة',
    wishlist_empty_title: 'قائمة المفضلة فارغة',
    wishlist_empty_desc: 'احفظ قطعك المطبخية المفضلة لشرائها في وقت لاحق.',
    wishlist_move_all: 'نقل جميع المتوفر للحقيبة',

    // Cart Drawer
    cart_title: 'حقيبة التسوق',
    cart_shipping_needed: 'أضف ١,٠٠٠ جنيه للحصول على شحن سريع مجاني داخل مصر',
    cart_shipping_free: '🎉 تهانينا! حصلت على شحن سريع مجاني لكافة محافظات مصر',
    cart_empty_title: 'حقيبة التسوق فارغة',
    cart_empty_desc: 'استكشف أوانينا الفاخرة وأضف مستلزمات الطهي لحقيبتك.',
    cart_subtotal: 'المجموع الفرعي',
    cart_checkout: 'متابعة الدفع بأمان',
    cart_security_1: '🔒 تشفير بنكي آمن SSL ٢٥٦-بت',
    cart_security_2: '✦ إرجاع مجاني لمدة ٣٠ يوماً',

    // Footer
    footer_journal: 'مجلة ميزون',
    footer_club_title: 'انضم لنادي عشاق الطهي',
    footer_club_desc: 'احصل على مواعيد الإطلاقات الحصرية ومقابلات الطهاة ووصفات موسمية. استمتع بخصم ١٠٪ على طلبك الأول.',
    footer_email_placeholder: 'أدخل بريدك الإلكتروني',
    footer_subscribe_btn: 'اشتراك',
    footer_cs_title: 'خدمة العملاء',
    footer_contact: 'اتصل بنا',
    footer_shipping_info: 'معلومات الشحن والتوصيل (مصر)',
    footer_returns_info: 'الإرجاع والاستبدال',
    footer_track: 'تتبع طلبك',
    footer_help: 'مركز المساعدة',
    footer_shopping_title: 'التسوق والأقسام',
    footer_company_title: 'عن ميزون',
    footer_about: 'عن ميزون آند كو',
    footer_provenance: 'مسابكنا وعراقة الصنع',
    footer_showrooms: 'صالات العرض في القاهرة والإسكندرية',
    footer_privacy: 'سياسة الخصوصية',
    footer_terms: 'الشروط والأحكام',
    footer_safe_title: 'دفع آمن ومضمون',
    footer_safe_desc: 'نقبل بطاقات فيزا، ماستركارد، ميزة والدفع نقداً عند الاستلام في كافة محافظات مصر.',
    footer_copyright: '© ميزون آند كو لفنون الطهي وأدوات المطبخ. جميع الحقوق محفوظة.',
    footer_currency: 'العملة:',
    footer_egp: 'جنيه مصري (EGP)',
    footer_region: '📍 مصر والشرق الأوسط',

    // Currency & Toasts
    currency_label: 'ج.م',
    toast_added_cart: 'تمت الإضافة إلى حقيبة التسوق',
    toast_saved_wishlist: 'تم الحفظ في المفضلة',
    toast_removed_wishlist: 'تمت الإزالة من المفضلة',
    toast_theme_dark: 'تم تفعيل وضع الأوبسيديان الداكن',
    toast_theme_light: 'تم تفعيل وضع الألاباستر الفاتح',
    toast_lang_switched: 'تم تحويل اللغة إلى العربية',
  }
};

let currentLang = localStorage.getItem('maison_lang') || 'en';

export function getTranslation(key) {
  return I18N[currentLang]?.[key] || I18N['en']?.[key] || key;
}
export const t = getTranslation;

export function setLanguage(lang) {
  if (lang !== 'en' && lang !== 'ar') lang = 'en';
  currentLang = lang;
  localStorage.setItem('maison_lang', lang);

  document.documentElement.lang = lang;
  document.documentElement.dir = (lang === 'ar' ? 'rtl' : 'ltr');

  // Update Page Title
  document.title = lang === 'ar'
    ? 'ميزون آند كو — أدوات المطبخ وفنون الطهي الراقية'
    : 'Maison & Co. — Haute Cuisine & Culinary Arts';

  // Update text nodes with data-i18n
  document.querySelectorAll('[data-i18n]').forEach(el => {
    const key = el.getAttribute('data-i18n');
    const text = t(key);
    if (text) el.textContent = text;
  });

  // Update placeholders
  document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
    const key = el.getAttribute('data-i18n-placeholder');
    const text = t(key);
    if (text) el.setAttribute('placeholder', text);
  });

  // Update aria-labels
  document.querySelectorAll('[data-i18n-aria]').forEach(el => {
    const key = el.getAttribute('data-i18n-aria');
    const text = t(key);
    if (text) el.setAttribute('aria-label', text);
  });

  // Update Language Toggle Button States (Navbar & Drawer)
  document.querySelectorAll('.lang-toggle-btn').forEach(btn => {
    const enSpan = btn.querySelector('.lang-en');
    const arSpan = btn.querySelector('.lang-ar');
    if (enSpan && arSpan) {
      enSpan.classList.toggle('lang-active', lang === 'en');
      arSpan.classList.toggle('lang-active', lang === 'ar');
    }
  });

  // Update Dedicated Drawer Language Pills
  document.querySelectorAll('.drawer-lang-pill').forEach(pill => {
    const pLang = pill.dataset.lang;
    pill.classList.toggle('lang-active', pLang === lang);
  });

  // Refresh active components
  if (typeof filterAndRenderCatalog === 'function') {
    filterAndRenderCatalog();
  }
  if (typeof renderCart === 'function') {
    renderCart();
  }
  if (typeof renderWishlist === 'function') {
    renderWishlist();
  }
  if (typeof renderAtelierProduct === 'function') {
    renderAtelierProduct(activeViewerIndex);
  }
  if (typeof renderCuratedShop === 'function') {
    renderCuratedShop();
  }
}

// Language Switcher Button Event Handlers
document.querySelectorAll('.lang-toggle-btn').forEach(btn => {
  btn.addEventListener('click', (e) => {
    e.preventDefault();
    const nextLang = currentLang === 'en' ? 'ar' : 'en';
    setLanguage(nextLang);
    showToast(t('toast_lang_switched'));
  });
});

document.querySelectorAll('.drawer-lang-pill').forEach(pill => {
  pill.addEventListener('click', (e) => {
    e.preventDefault();
    const chosenLang = pill.dataset.lang;
    if (chosenLang && chosenLang !== currentLang) {
      setLanguage(chosenLang);
      showToast(t('toast_lang_switched'));
    }
  });
});

/* ============================================================
   3. THEME CONTROLLER (LIGHT / DARK)
   ============================================================ */
const root = document.documentElement;
const themeToggle = document.getElementById('theme-toggle');
let isDark = localStorage.getItem('theme') === 'dark' ||
  (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches);

function applyTheme(dark) {
  root.setAttribute('data-theme', dark ? 'dark' : 'light');
  localStorage.setItem('theme', dark ? 'dark' : 'light');
  isDark = dark;
}
applyTheme(isDark);

themeToggle?.addEventListener('click', () => {
  applyTheme(!isDark);
  showToast(isDark ? t('toast_theme_dark') : t('toast_theme_light'));
});

/* ============================================================
   4. TOAST NOTIFICATION ENGINE
   ============================================================ */
const toastContainer = document.getElementById('toast-container');

export function showToast(message, icon = '✦') {
  if (!toastContainer) return;
  const toast = document.createElement('div');
  toast.className = 'toast-pill';
  toast.innerHTML = `<span style="color: var(--gold);">${icon}</span> <span>${message}</span>`;
  toastContainer.appendChild(toast);

  setTimeout(() => {
    toast.style.transition = 'opacity 0.3s, transform 0.3s';
    toast.style.opacity = '0';
    toast.style.transform = 'translateY(10px) scale(0.95)';
    setTimeout(() => toast.remove(), 300);
  }, 2800);
}

/* ============================================================
   5. COMPLETE 24-PRODUCT CATALOG DATA (BILINGUAL EN & AR)
   ============================================================ */
export const PRODUCTS = [
  // 1. Cookware (5 Items)
  {
    id: 'heritage-dutch-oven',
    name: 'Heritage Cast Iron Dutch Oven (28cm / 5.5L)',
    nameAr: 'حلة حديد زهر فرنسية كلاسيكية (٢٨ سم / ٥.٥ لتر)',
    category: 'Cookware',
    categoryAr: 'أواني الطهي',
    subcategory: 'cookware',
    material: 'Cast Iron',
    materialAr: 'حديد زهر',
    brand: 'Maison & Co.',
    price: 4250,
    oldPrice: 4990,
    rating: 4.9,
    reviews: 184,
    badge: 'Premium',
    badgeAr: 'فاخر',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1585837575652-267c041d77d4?auto=format&fit=crop&w=700&q=80',
    desc: 'Triple-enameled vitreous interior with heavy cast iron core. Self-basting lid rings circulate moisture continuously for artisanal braises.',
    descAr: 'قلب حديد زهر ثقيل مطلي بثلاث طبقات من المينا الزجاجية. نتوءات الغطاء تعيد توزيع الرطوبة تلقائياً لطهي ونضج لا مثيل له.',
  },
  {
    id: 'illa-induction-set',
    name: 'Illa Olivilla 9-Piece Non-Stick Induction Set',
    nameAr: 'طقم أواني غير لاصقة للحث ٩ قطع من إيلا أوليفيلا',
    category: 'Cookware',
    categoryAr: 'أواني الطهي',
    subcategory: 'cookware',
    material: 'Stainless Steel',
    materialAr: 'ستانلس ستيل',
    brand: 'Illa Olivilla',
    price: 12999,
    oldPrice: 15500,
    rating: 5.0,
    reviews: 43,
    badge: 'Premium',
    badgeAr: 'فاخر',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=700&q=80',
    desc: 'Made in Italy. Patented water-based olive oil non-stick coating with induction-ready stainless steel encapsulated bases and glass aroma lids.',
    descAr: 'صناعة إيطالية فاخرة. طلاء زيتي مائي غير لاصق حاصل على براءة اختراع مع قواعد ستانلس ستيل متوافقة مع الحث وأغطية زجاجية عطرية.',
  },
  {
    id: 'triply-skillet',
    name: 'MasterClass Tri-Ply Stainless Steel Skillet (28cm)',
    nameAr: 'طاسة ستانلس ستيل ثلاثية الطبقات (٢٨ سم)',
    category: 'Cookware',
    categoryAr: 'أواني الطهي',
    subcategory: 'cookware',
    material: 'Stainless Steel',
    materialAr: 'ستانلس ستيل',
    brand: 'MasterClass',
    price: 2490,
    oldPrice: null,
    rating: 4.8,
    reviews: 112,
    badge: 'Bestseller',
    badgeAr: 'الأكثر مبيعاً',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=700&q=80',
    desc: 'Triple-layer 18/10 stainless alloy with encapsulated aluminum core. Delivers instant heat distribution and high-temperature searing.',
    descAr: 'سبيكة ثلاثية من صلب 18/10 المقاوم للصدأ مع قلب ألومنيوم موزع للحرارة لتحمير عالي الكفاءة بدون نقاط ساخنة.',
  },
  {
    id: 'cast-iron-grill-pan',
    name: 'Square Ribbed Cast Iron Grill Pan with Spouts (26cm)',
    nameAr: 'طاسة شواء حديد زهر مضلعة مع فوهات سكب (٢٦ سم)',
    category: 'Cookware',
    categoryAr: 'أواني الطهي',
    subcategory: 'cookware',
    material: 'Cast Iron',
    materialAr: 'حديد زهر',
    brand: 'Maison & Co.',
    price: 2150,
    oldPrice: null,
    rating: 4.9,
    reviews: 95,
    badge: 'Bestseller',
    badgeAr: 'الأكثر مبيعاً',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1527515637462-cff94eecc1ac?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1585837575652-267c041d77d4?auto=format&fit=crop&w=700&q=80',
    desc: 'Deep sear ridges elevate meats from fat runoff. Double pouring spouts on either side for drip-free fat disposal.',
    descAr: 'حواف شواء عميقة لعلامات شواء مثالية وعزل الدهون. فوهتان جانبيتان لتصريف السوائل والدهون بدون انسكاب.',
  },
  {
    id: 'carbon-steel-wok',
    name: 'Hand-Hammered Carbon Steel Cantonese Wok (34cm)',
    nameAr: 'مقلاة ووك صلب كربوني مطروقة يدوياً (٣٤ سم)',
    category: 'Cookware',
    categoryAr: 'أواني الطهي',
    subcategory: 'cookware',
    material: 'Carbon Steel',
    materialAr: 'صلب كربوني',
    brand: 'Maison & Co.',
    price: 1850,
    oldPrice: 2200,
    rating: 4.9,
    reviews: 79,
    badge: 'Bestseller',
    badgeAr: 'الأكثر مبيعاً',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1514986888952-8cd320577b68?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=700&q=80',
    desc: 'Heavy-gauge commercial grade carbon steel with solid beech helper handle. Rapid heat absorption produces authentic wok hei char.',
    descAr: 'صلب كربوني متين بجودة تجارية مع مقبض خشب زان مريح. استجابة فائقة للحرارة لطهي سريع ونكهات تفحم أصلية.',
  },

  // 2. Bakeware (4 Items)
  {
    id: 'silicone-baking-mat',
    name: 'Non-Stick Silicone Pastry & Macaron Baking Mat',
    nameAr: 'بساط خبز سيليكون غير لاصق للماكرون والمعجنات',
    category: 'Bakeware',
    categoryAr: 'أدوات الخَبز',
    subcategory: 'bakeware',
    material: 'Silicone',
    materialAr: 'سيليكون',
    brand: 'MasterClass',
    price: 260,
    oldPrice: 320,
    rating: 4.8,
    reviews: 161,
    badge: 'Best Price',
    badgeAr: 'أفضل سعر',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=700&q=80',
    desc: 'Fiberglass core mesh coated with food-safe silicone. Eliminates parchment paper waste and withstands temperatures from -40°C to 250°C.',
    descAr: 'شبكة ألياف زجاجية مغلفة بالسيليكون الآمن غذائياً. يغنيك عن ورق الزبدة ويتحمل حرارة من -٤٠ وحتى ٢٥٠ درجة مئوية.',
  },
  {
    id: 'stoneware-pie-dish',
    name: 'Fluted Stoneware Deep Dish Quiche & Pie Pan (28cm)',
    nameAr: 'قالب فطائر وتارت فخاري متموج عميق (٢٨ سم)',
    category: 'Bakeware',
    categoryAr: 'أدوات الخَبز',
    subcategory: 'bakeware',
    material: 'Ceramic & Stoneware',
    materialAr: 'خزف وسيراميك',
    brand: 'Nordic Studio',
    price: 690,
    oldPrice: 850,
    rating: 4.9,
    reviews: 63,
    badge: 'Sale',
    badgeAr: 'خصم',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1589367920969-ab8e050bbb04?auto=format&fit=crop&w=700&q=80',
    desc: 'Thick ceramic walls diffuse oven heat gently for crispy crusts without scorched rims. Beautiful for oven-to-table presentation.',
    descAr: 'جدران فخارية سميكة توزع حرارة الفرن بلطف لخبز مقرمش ومتجانس. مثالي للتقديم المباشر من الفرن إلى المائدة.',
  },
  {
    id: 'nonstick-loaf-pan',
    name: 'Heavy-Gauge Aluminized Steel Loaf & Brioche Pan',
    nameAr: 'قالب خبز وتوست من الصلب المؤلمن غير اللاصق',
    category: 'Bakeware',
    categoryAr: 'أدوات الخَبز',
    subcategory: 'bakeware',
    material: 'Stainless Steel',
    materialAr: 'ستانلس ستيل',
    brand: 'MasterClass',
    price: 490,
    oldPrice: null,
    rating: 4.8,
    reviews: 84,
    badge: 'Popular',
    badgeAr: 'شائع',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1586985289688-ca3cf47d3e6e?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=700&q=80',
    desc: 'Corrugated surface design facilitates air circulation for quick release and beautifully browned artisanal bread loaves.',
    descAr: 'سطح مموج يسهل تدفق الهواء لتحمير متساوٍ وسهولة إخراج المخبوزات وقوالب التوست.',
  },
  {
    id: 'perforated-baking-sheet',
    name: 'Commercial Perforated Aluminum Baking Sheet (40x30cm)',
    nameAr: 'صينية خبز ألومنيوم مثقبة للمعجنات والكرواسون',
    category: 'Bakeware',
    categoryAr: 'أدوات الخَبز',
    subcategory: 'bakeware',
    material: 'Stainless Steel',
    materialAr: 'ستانلس ستيل',
    brand: 'MasterClass',
    price: 420,
    oldPrice: 520,
    rating: 4.7,
    reviews: 58,
    badge: 'Sale',
    badgeAr: 'خصم',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=700&q=80',
    desc: 'Micro-perforated design allows bottom crust steam release for exceptionally flaky pastry bottoms and pizza crusts.',
    descAr: 'ثقوب دقيقة تسمح بتصريف البخار السفلي للحصول على قاعدة مقرمشة للمعجنات والبيتزا.',
  },

  // 3. Food Storage (4 Items)
  {
    id: 'anisa-jars',
    name: 'Anisa 3-Piece Borosilicate Jar Set with Acacia Lids',
    nameAr: 'طقم ٣ برطمانات زجاج بوروسيليكات مع أغطية أكاسيا',
    category: 'Food Storage',
    categoryAr: 'تخزين الطعام',
    subcategory: 'storage',
    material: 'Borosilicate Glass',
    materialAr: 'زجاج بوروسيليكات',
    brand: 'Anisa',
    price: 1099,
    oldPrice: 1350,
    rating: 4.9,
    reviews: 88,
    badge: 'Bestseller',
    badgeAr: 'الأكثر مبيعاً',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1574634534894-89d7576c8259?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=700&q=80',
    desc: 'Airtight silicone gasket seals with natural acacia wood lids. High thermal shock-resistant borosilicate for grains, coffee, and spices.',
    descAr: 'حلقات سيليكون محكمة الإغلاق مع أغطية من خشب الأكاسيا الطبيعي. زجاج بوروسيليكات مقاوم للصدمات الحرارية للحبوب والقهوة والتوابل.',
  },
  {
    id: 'airtight-cereal-containers',
    name: 'Stackable Acrylic Pantry Dry Food Dispensers (Set of 4)',
    nameAr: 'طقم ٤ علب تخزين وحفظ أطعمة شفافة قابلة للتكديس',
    category: 'Food Storage',
    categoryAr: 'تخزين الطعام',
    subcategory: 'storage',
    material: 'Plastic & Acrylic',
    materialAr: 'بلاستيك وأكريليك',
    brand: 'Anisa',
    price: 940,
    oldPrice: 1150,
    rating: 4.8,
    reviews: 104,
    badge: 'Sale',
    badgeAr: 'خصم',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1574634534894-89d7576c8259?auto=format&fit=crop&w=700&q=80',
    desc: 'BPA-free crystal clear acrylic containers with one-touch latch lock lids. Stackable modular design maximizes pantry shelf real estate.',
    descAr: 'علب أكريليك شفافة خالية من مادة BPA مع أقفال إغلاق محكمة بلمسة واحدة. تصميم معياري لتوفير مساحة أرفف المؤن.',
  },
  {
    id: 'oil-vinegar-cruet',
    name: 'Precision Drip-Free Stainless & Glass Oil Cruet (500ml)',
    nameAr: 'إبريق زجاجي مع غطاء ستانلس لصب الزيت بدون تنقيط (٥٠٠ مل)',
    category: 'Food Storage',
    categoryAr: 'تخزين الطعام',
    subcategory: 'storage',
    material: 'Borosilicate Glass',
    materialAr: 'زجاج بوروسيليكات',
    brand: 'Maison & Co.',
    price: 360,
    oldPrice: null,
    rating: 4.9,
    reviews: 118,
    badge: 'Popular',
    badgeAr: 'شائع',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1574634534894-89d7576c8259?auto=format&fit=crop&w=700&q=80',
    desc: 'Gravity-lid opens automatically upon tilting. UV-tinted borosilicate body protects olive oil freshness from oxidation.',
    descAr: 'غطاء ذكي يفتح تلقائياً عند الإمالة. زجاج عازل يحمي زيت الزيتون والخل من التأكسد والضوء.',
  },
  {
    id: 'bento-lunch-box',
    name: 'Leakproof Stainless Steel Dual-Compartment Bento Box',
    nameAr: 'لانش بوكس ستانلس ستيل محكم الإغلاق مزدوج التقسيم',
    category: 'Food Storage',
    categoryAr: 'تخزين الطعام',
    subcategory: 'storage',
    material: 'Stainless Steel',
    materialAr: 'ستانلس ستيل',
    brand: 'MasterClass',
    price: 580,
    oldPrice: 690,
    rating: 4.8,
    reviews: 73,
    badge: 'Sale',
    badgeAr: 'خصم',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1543339308-43e59d6b73a6?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=700&q=80',
    desc: 'Food-grade 304 stainless base with silicone leakproof divider clips. Dishwasher and oven safe (without lid).',
    descAr: 'قاعدة ستانلس ستيل غذائي 304 مع فواصل سيليكون مانعة للتسرب تماماً. آمنة في غسالة الأطباق.',
  },

  // 4. Kitchen Tools & Utensils (5 Items)
  {
    id: 'ladle-ss',
    name: 'Stainless Steel Deep Soup Ladle',
    nameAr: 'مغرفة شوربة عميقة من الستانلس ستيل',
    category: 'Kitchen Tools & Utensils',
    categoryAr: 'الأدوات والملاعق',
    subcategory: 'utensils',
    material: 'Stainless Steel',
    materialAr: 'ستانلس ستيل',
    brand: 'MasterClass',
    price: 175,
    oldPrice: null,
    rating: 4.8,
    reviews: 94,
    badge: 'Best Price',
    badgeAr: 'أفضل سعر',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1590794056226-79ef3a8147e1?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1588854337236-6889d631faa8?auto=format&fit=crop&w=700&q=80',
    desc: 'Ergonomic 304 food-grade stainless steel ladle with stay-cool heat-resistant handle and hanging loop. Ideal for hot soups, gravies, and stews.',
    descAr: 'مغرفة مريحة مصنوعة من صلب 304 المقاوم للصدأ والمطابق للمواصفات الغذائية مع مقبض عازل للحرارة وحلقة تعليق. مثالية للحساء والصلصات الساخنة.',
  },
  {
    id: 'bamboo-board',
    name: 'Bamboo Rectangular Cutting Board',
    nameAr: 'لوح تقطيع مستطيل من الخيزران الطبيعي',
    category: 'Kitchen Tools & Utensils',
    categoryAr: 'الأدوات والملاعق',
    subcategory: 'utensils',
    material: 'Bamboo & Wood',
    materialAr: 'خشب وخيزران',
    brand: 'Maison & Co.',
    price: 149,
    oldPrice: 199,
    rating: 4.9,
    reviews: 142,
    badge: 'Sale',
    badgeAr: 'خصم',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1588854337236-6889d631faa8?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=700&q=80',
    desc: 'Organic antimicrobial bamboo chopping surface with perimeter juice groove and side thumb grip handles (38×26cm).',
    descAr: 'سطح تقطيع من خيزران عضوي مضاد للبكتيريا مزود بمجرى جانبي للسوائل ومقابض أصابع مريحة (٣٨×٢٦ سم).',
  },
  {
    id: 'wood-utensil-set',
    name: 'Teak Wood Kitchen Utensil Set (6 Handcrafted Pieces)',
    nameAr: 'طقم أدوات مطبخ من خشب التيك الحرفي (٦ قطع)',
    category: 'Kitchen Tools & Utensils',
    categoryAr: 'الأدوات والملاعق',
    subcategory: 'utensils',
    material: 'Bamboo & Wood',
    materialAr: 'خشب وخيزران',
    brand: 'Maison & Co.',
    price: 790,
    oldPrice: null,
    rating: 4.9,
    reviews: 130,
    badge: 'Popular',
    badgeAr: 'شائع',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1588854337236-6889d631faa8?auto=format&fit=crop&w=700&q=80',
    desc: 'Carved from single pieces of natural teak hardwood. Gentle on non-stick surfaces, non-scratch, and naturally oil-rich.',
    descAr: 'منحوتة من قطع كاملة من خشب التيك الصلب. لطيفة على الأواني غير اللاصقة، خالية من الخدوش وغنية بالزيوت الطبيعية.',
  },
  {
    id: 'damascus-santoku-knife',
    name: 'VG-10 Damascus Steel Santoku Chef Knife (18cm)',
    nameAr: 'سكين سانتوكو صلب دمشقي ٦٧ طبقة بمقبض جوز (١٨ سم)',
    category: 'Kitchen Tools & Utensils',
    categoryAr: 'الأدوات والملاعق',
    subcategory: 'utensils',
    material: 'Stainless Steel',
    materialAr: 'ستانلس ستيل',
    brand: 'Maison & Co.',
    price: 2650,
    oldPrice: 3100,
    rating: 5.0,
    reviews: 67,
    badge: 'Premium',
    badgeAr: 'فاخر',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1593618998160-e34014e67546?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1588854337236-6889d631faa8?auto=format&fit=crop&w=700&q=80',
    desc: '67-layer hammered Damascus blade with high-carbon VG-10 core. Finished with ergonomic stabilized walnut bolster handle.',
    descAr: 'نصل دمشقي مطروق ٦٧ طبقة مع قلب VG-10 فائق الحدة. مقبض من خشب الجوز المعالج لتحكم استثنائي وتوازن مثالي.',
  },
  {
    id: 'measuring-spoons-ss',
    name: 'Heavy Stainless Steel Nesting Measuring Spoons Set',
    nameAr: 'طقم ملاعق معيارية متداخلة من الستانلس ستيل الثقيل',
    category: 'Kitchen Tools & Utensils',
    categoryAr: 'الأدوات والملاعق',
    subcategory: 'utensils',
    material: 'Stainless Steel',
    materialAr: 'ستانلس ستيل',
    brand: 'MasterClass',
    price: 290,
    oldPrice: null,
    rating: 4.8,
    reviews: 91,
    badge: 'Best Price',
    badgeAr: 'أفضل سعر',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1590794056226-79ef3a8147e1?auto=format&fit=crop&w=700&q=80',
    desc: 'Deep cupped engraved metric and imperial measures with removable D-ring clasp. Never fades or bends.',
    descAr: 'ملاعق معيارية محفورة بالمليمتر والملعقة مع حلقة قفل قابلة للفك. مقاومة للالتواء ولا تفقد علاماتها مع الغسيل.',
  },

  // 5. Kitchen Organising (3 Items)
  {
    id: 'marvel-stand',
    name: 'Marvel Cross-Functional Kitchen Baker & Appliance Stand',
    nameAr: 'وحدة تنظيم وتخزين الأجهزة وأدوات الخَبز من مارفل',
    category: 'Kitchen Organising',
    categoryAr: 'تنظيم المطبخ',
    subcategory: 'organising',
    material: 'Stainless Steel',
    materialAr: 'ستانلس ستيل',
    brand: 'Marvel',
    price: 8199,
    oldPrice: null,
    rating: 4.8,
    reviews: 31,
    badge: 'New',
    badgeAr: 'جديد',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1588854337236-6889d631faa8?auto=format&fit=crop&w=700&q=80',
    desc: 'Heavy industrial steel frame with solid rustic walnut shelving. Features microwave dock, 6 utensil hooks, and spice basket rack.',
    descAr: 'هيكل صلب صناعي متين مع أرفف من خشب الجوز الريفي. يضم منصة للميكروويف، ٦ خطافات للملاعق، وسلة جانبية للتوابل.',
  },
  {
    id: 'morus-bin',
    name: 'Morus Kitchen Hanging Waste & Prep Bin (9L)',
    nameAr: 'صندوق نفايات وتحضير معلق للمطبخ من موروس (٩ لتر)',
    category: 'Kitchen Organising',
    categoryAr: 'تنظيم المطبخ',
    subcategory: 'organising',
    material: 'Plastic & Acrylic',
    materialAr: 'بلاستيك وأكريليك',
    brand: 'Morus',
    price: 119,
    oldPrice: null,
    rating: 4.7,
    reviews: 65,
    badge: 'Best Price',
    badgeAr: 'أفضل سعر',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=700&q=80',
    desc: 'Cabinet door hanging prep bin with dual-action slide top lid. Keep prep surfaces clear while chopping vegetables and gathering peelings.',
    descAr: 'سلة تعليق على أبواب الخزائن مع غطاء انزلاقي ثنائي الحركة. تحافظ على نظافة أسطح التحضير أثناء تقطيع الخضروات وجمع القشور.',
  },
  {
    id: 'tiered-spice-rack',
    name: 'Expandable 3-Tier Bamboo & Steel Countertop Spice Rack',
    nameAr: 'رف توابل مدرج قابل للتمدد من الخيزران والصلب',
    category: 'Kitchen Organising',
    categoryAr: 'تنظيم المطبخ',
    subcategory: 'organising',
    material: 'Bamboo & Wood',
    materialAr: 'خشب وخيزران',
    brand: 'Maison & Co.',
    price: 590,
    oldPrice: 720,
    rating: 4.9,
    reviews: 92,
    badge: 'Sale',
    badgeAr: 'خصم',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1574634534894-89d7576c8259?auto=format&fit=crop&w=700&q=80',
    desc: 'Step-tiered visibility for up to 24 standard spice jars. Expands from 30cm to 55cm to fit varying kitchen cupboard dimensions.',
    descAr: 'تصميم مدرج يتيح رؤية واضحة لأكثر من ٢٤ برطمان توابل. يتمدد من ٣٠ إلى ٥٥ سم ليلائم مختلف مساحات الخزائن.',
  },

  // 6. Dish Washing & Accessories (3 Items)
  {
    id: 'sink-caddy',
    name: 'Stainless Sink Sponge Caddy with Removable Drip Tray',
    nameAr: 'حامل إسفنج وأدوات الحوض من الستانلس ستيل مع صينية تنقيط',
    category: 'Dish Washing & Accessories',
    categoryAr: 'غسيل الأطباق',
    subcategory: 'cleaning',
    material: 'Stainless Steel',
    materialAr: 'ستانلس ستيل',
    brand: 'Morus',
    price: 380,
    oldPrice: null,
    rating: 4.7,
    reviews: 81,
    badge: 'New',
    badgeAr: 'جديد',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1588854337236-6889d631faa8?auto=format&fit=crop&w=700&q=80',
    desc: 'Rustproof 304 stainless steel sink organizer with partitioned dish soap dock, sponge rail, and angled drain spout.',
    descAr: 'منظم حوض مقاوم للصدأ من صلب 304 مع قسم لصابون الأطباق، ومكان للإسفنج، ومصرف مائل لتصريف المياه تلقائياً.',
  },
  {
    id: 'silicone-dish-mat',
    name: 'Heat-Resistant Silicone Ribbed Dish Drying Mat (45x40cm)',
    nameAr: 'مفرش تجفيف أطباق سيليكون مضلع ومقاوم للحرارة',
    category: 'Dish Washing & Accessories',
    categoryAr: 'غسيل الأطباق',
    subcategory: 'cleaning',
    material: 'Silicone',
    materialAr: 'سيليكون',
    brand: 'Morus',
    price: 290,
    oldPrice: 350,
    rating: 4.8,
    reviews: 114,
    badge: 'Sale',
    badgeAr: 'خصم',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1603199506016-b9e594b5931a?auto=format&fit=crop&w=700&q=80',
    desc: 'Deep water retention ridges elevate glassware for rapid airflow drying. Doubles as heat trivet up to 230°C.',
    descAr: 'حواف بارزة ترفع الأكواب والأطباق لتهوية سريعة وتجفيف فائق. تستخدم أيضاً كعازل حراري للأواني الساخنة حتى ٢٣٠ درجة.',
  },
  {
    id: 'natural-fiber-brush-set',
    name: 'Artisan Beechwood & Tampico Fiber Pot Scrubber Set',
    nameAr: 'طقم فرش تنظيف أواني من خشب الزان وألياف التامبيكو الطبيعية',
    category: 'Dish Washing & Accessories',
    categoryAr: 'غسيل الأطباق',
    subcategory: 'cleaning',
    material: 'Bamboo & Wood',
    materialAr: 'خشب وخيزران',
    brand: 'Maison & Co.',
    price: 240,
    oldPrice: null,
    rating: 4.9,
    reviews: 86,
    badge: 'Best Price',
    badgeAr: 'أفضل سعر',
    inStock: true,
    img: 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=700&q=80',
    secondaryImg: 'https://images.unsplash.com/photo-1588854337236-6889d631faa8?auto=format&fit=crop&w=700&q=80',
    desc: 'Zero-plastic natural scrubbers with untreated German beechwood handles. Tough on baked residue, gentle on enameled cast iron.',
    descAr: 'فرش تنظيف طبيعية بدون بلاستيك بمقابض خشب زان ألماني. تزيل الرواسب العنيدة بلطف دون خدش المينا أو أواني الزهر.',
  }
];

export function getLocalizedProduct(p) {
  const isAr = currentLang === 'ar';
  return {
    ...p,
    displayName: isAr && p.nameAr ? p.nameAr : p.name,
    displayCategory: isAr && p.categoryAr ? p.categoryAr : p.category,
    displayMaterial: isAr && p.materialAr ? p.materialAr : p.material,
    displayDesc: isAr && p.descAr ? p.descAr : p.desc,
    displayBadge: isAr && p.badgeAr ? p.badgeAr : p.badge,
    displayPrice: `${t('currency_label')} ${p.price.toLocaleString(isAr ? 'ar-EG' : 'en-US')}`,
    displayOldPrice: p.oldPrice ? `${t('currency_label')} ${p.oldPrice.toLocaleString(isAr ? 'ar-EG' : 'en-US')}` : null,
  };
}

/* ============================================================
   6. CART STATE STORE & SLIDE-OVER DRAWER
   ============================================================ */
let cart = JSON.parse(localStorage.getItem('maison_cart') || '[]');

function saveCart() {
  localStorage.setItem('maison_cart', JSON.stringify(cart));
  renderCart();
  updateCartBadge();
}

export function updateCartBadge() {
  const badge = document.getElementById('cart-count-badge');
  const menuCartBadge = document.getElementById('menu-cart-count');
  const menuCartSubtotal = document.getElementById('menu-cart-subtotal');
  const isAr = currentLang === 'ar';

  const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
  const subtotal = cart.reduce((sum, item) => sum + (item.numPrice || 0) * item.qty, 0);

  if (badge) {
    badge.textContent = totalQty;
    badge.style.display = totalQty > 0 ? 'flex' : 'none';
  }
  if (menuCartBadge) {
    menuCartBadge.textContent = totalQty;
    menuCartBadge.style.display = totalQty > 0 ? 'flex' : 'none';
  }
  if (menuCartSubtotal) {
    menuCartSubtotal.textContent = totalQty > 0
      ? `${t('currency_label')} ${subtotal.toLocaleString(isAr ? 'ar-EG' : 'en-US')}`
      : `${t('currency_label')} 0`;
  }

  updateMenuActivityDot();
}

function updateMenuActivityDot() {
  const dot = document.getElementById('menu-activity-dot');
  if (!dot) return;
  const hasCart = cart && cart.some(i => i.qty > 0);
  const hasWishlist = wishlist && wishlist.length > 0;
  dot.style.display = (hasCart || hasWishlist) ? 'block' : 'none';
}

export function addToCart(product) {
  const existing = cart.find(i => i.id === product.id);
  if (existing) {
    existing.qty += (product.qty || 1);
  } else {
    cart.push({ ...product, qty: product.qty || 1 });
  }
  saveCart();
  openCart();
  showToast(`${t('toast_added_cart')}: ${product.name}`);
}

const cartBackdrop = document.getElementById('cart-drawer-backdrop');
const cartDrawer   = document.getElementById('cart-drawer');
const cartCloseBtn = document.getElementById('cart-close-btn');
const cartOpenBtns = document.querySelectorAll('.cart-open-btn');

function openCart() {
  cartBackdrop?.classList.add('open');
  cartDrawer?.classList.add('open');
  lenis?.stop();
}

function closeCart() {
  cartBackdrop?.classList.remove('open');
  cartDrawer?.classList.remove('open');
  lenis?.start();
}

cartOpenBtns.forEach(btn => btn.addEventListener('click', (e) => {
  e.preventDefault();
  openCart();
}));

cartCloseBtn?.addEventListener('click', closeCart);
cartBackdrop?.addEventListener('click', (e) => {
  if (e.target === cartBackdrop) closeCart();
});

export function renderCart() {
  const listEl = document.getElementById('cart-items-list');
  const subtotalEl = document.getElementById('cart-subtotal');
  const shippingFill = document.getElementById('cart-shipping-fill');
  const shippingNotice = document.getElementById('cart-threshold-notice');
  if (!listEl) return;

  if (cart.length === 0) {
    listEl.innerHTML = `
      <div style="text-align: center; padding: 4rem 1rem; color: var(--ink-3);">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="margin: 0 auto 1rem; opacity: 0.4;">
          <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>
        </svg>
        <p style="font-size: 1.125rem; font-family: var(--font-display); color: var(--ink); margin-bottom: 0.5rem;">${t('cart_empty_title')}</p>
        <p style="font-size: 0.875rem;">${t('cart_empty_desc')}</p>
      </div>
    `;
    if (subtotalEl) subtotalEl.textContent = `${t('currency_label')} 0`;
    if (shippingFill) shippingFill.style.width = '0%';
    if (shippingNotice) shippingNotice.textContent = t('cart_shipping_needed');
    return;
  }

  const isAr = currentLang === 'ar';
  const subtotal = cart.reduce((sum, item) => sum + (item.numPrice || 0) * item.qty, 0);

  if (subtotalEl) {
    subtotalEl.textContent = `${t('currency_label')} ${subtotal.toLocaleString(isAr ? 'ar-EG' : 'en-US')}`;
  }

  const freeShippingThreshold = 1000;
  if (shippingFill && shippingNotice) {
    const pct = Math.min(100, Math.round((subtotal / freeShippingThreshold) * 100));
    shippingFill.style.width = `${pct}%`;
    if (subtotal >= freeShippingThreshold) {
      shippingNotice.textContent = t('cart_shipping_free');
    } else {
      const remaining = freeShippingThreshold - subtotal;
      shippingNotice.textContent = isAr
        ? `أضف ${remaining.toLocaleString('ar-EG')} جنيه للحصول على شحن سريع مجاني داخل مصر`
        : `Add EGP ${remaining.toLocaleString()} for complimentary express shipping in Egypt`;
    }
  }

  listEl.innerHTML = cart.map(item => `
    <div class="cart-item">
      <img src="${item.img}" alt="${item.name}" class="cart-item-img">
      <div>
        <h4 class="cart-item-title">${item.name}</h4>
        <div style="font-size: 0.75rem; color: var(--ink-3); margin-top: 0.125rem;">${item.color || ''}</div>
        <div class="cart-item-price">${t('currency_label')} ${(item.numPrice || 0).toLocaleString(isAr ? 'ar-EG' : 'en-US')}</div>
        <div class="cart-item-qty">
          <button class="cart-qty-btn" data-action="dec" data-id="${item.id}" aria-label="Decrease quantity">−</button>
          <span style="font-family: var(--font-mono); font-size: 0.8125rem;">${item.qty}</span>
          <button class="cart-qty-btn" data-action="inc" data-id="${item.id}" aria-label="Increase quantity">+</button>
        </div>
      </div>
      <button class="cart-del-btn" data-action="del" data-id="${item.id}" aria-label="Remove item">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
      </button>
    </div>
  `).join('');

  listEl.querySelectorAll('[data-action]').forEach(btn => {
    btn.addEventListener('click', () => {
      const action = btn.dataset.action;
      const id = btn.dataset.id;
      const target = cart.find(i => i.id === id);
      if (!target) return;

      if (action === 'inc') {
        target.qty += 1;
      } else if (action === 'dec') {
        target.qty -= 1;
        if (target.qty <= 0) cart = cart.filter(i => i.id !== id);
      } else if (action === 'del') {
        cart = cart.filter(i => i.id !== id);
      }
      saveCart();
    });
  });
}
renderCart();
updateCartBadge();

/* ============================================================
   7. WISHLIST STATE STORE & SLIDE-OVER DRAWER
   ============================================================ */
let wishlist = JSON.parse(localStorage.getItem('maison_wishlist') || '[]');

function saveWishlist() {
  localStorage.setItem('maison_wishlist', JSON.stringify(wishlist));
  renderWishlist();
  updateWishlistBadge();
}

function updateWishlistBadge() {
  const badge = document.getElementById('wishlist-count-badge');
  const mobBadge = document.getElementById('mobile-wishlist-count');
  const menuWishBadge = document.getElementById('menu-wishlist-count');
  const total = wishlist.length;
  if (badge) {
    badge.textContent = total;
    badge.style.display = total > 0 ? 'flex' : 'none';
  }
  if (mobBadge) {
    mobBadge.textContent = total;
  }
  if (menuWishBadge) {
    menuWishBadge.textContent = total;
    menuWishBadge.style.display = total > 0 ? 'flex' : 'none';
  }
  updateMenuActivityDot();
}

export function toggleWishlist(prodId) {
  const prod = PRODUCTS.find(p => p.id === prodId);
  if (!prod) return;

  const loc = getLocalizedProduct(prod);
  const idx = wishlist.findIndex(w => w.id === prodId);
  if (idx > -1) {
    wishlist.splice(idx, 1);
    showToast(`${t('toast_removed_wishlist')}: ${loc.displayName}`);
  } else {
    wishlist.push(prod);
    showToast(`${t('toast_saved_wishlist')}: ${loc.displayName}`, '♥');
  }
  saveWishlist();
  updateWishlistButtons();
}

function updateWishlistButtons() {
  document.querySelectorAll('.card-wishlist-btn').forEach(btn => {
    const id = btn.dataset.productId;
    const isSaved = wishlist.some(w => w.id === id);
    btn.classList.toggle('active', isSaved);
    btn.setAttribute('aria-label', isSaved ? t('toast_removed_wishlist') : t('toast_saved_wishlist'));
  });
}

const wishlistBackdrop = document.getElementById('wishlist-drawer-backdrop');
const wishlistDrawer   = document.getElementById('wishlist-drawer');
const wishlistCloseBtn = document.getElementById('wishlist-close-btn');
const wishlistOpenBtns = document.querySelectorAll('.wishlist-open-btn');

function openWishlist() {
  wishlistBackdrop?.classList.add('open');
  wishlistDrawer?.classList.add('open');
  lenis?.stop();
}

function closeWishlist() {
  wishlistBackdrop?.classList.remove('open');
  wishlistDrawer?.classList.remove('open');
  lenis?.start();
}

wishlistOpenBtns.forEach(btn => btn.addEventListener('click', (e) => {
  e.preventDefault();
  openWishlist();
}));

wishlistCloseBtn?.addEventListener('click', closeWishlist);
wishlistBackdrop?.addEventListener('click', (e) => {
  if (e.target === wishlistBackdrop) closeWishlist();
});

export function renderWishlist() {
  const listEl = document.getElementById('wishlist-items-list');
  if (!listEl) return;

  if (wishlist.length === 0) {
    listEl.innerHTML = `
      <div style="text-align: center; padding: 4rem 1rem; color: var(--ink-3);">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="margin: 0 auto 1rem; opacity: 0.4;">
          <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
        </svg>
        <p style="font-size: 1.125rem; font-family: var(--font-display); color: var(--ink); margin-bottom: 0.5rem;">${t('wishlist_empty_title')}</p>
        <p style="font-size: 0.875rem;">${t('wishlist_empty_desc')}</p>
      </div>
    `;
    return;
  }

  const isAr = currentLang === 'ar';
  listEl.innerHTML = wishlist.map(item => {
    const loc = getLocalizedProduct(item);
    return `
      <div class="cart-item">
        <img src="${item.img}" alt="${loc.displayName}" class="cart-item-img">
        <div>
          <h4 class="cart-item-title">${loc.displayName}</h4>
          <div style="font-size: 0.75rem; color: var(--gold); font-family: var(--font-mono);">${loc.displayCategory}</div>
          <div class="cart-item-price">${loc.displayPrice}</div>
          <button class="btn btn-primary btn-sm wishlist-move-btn" data-move-id="${item.id}" style="margin-top: 0.5rem; padding: 0.25rem 0.75rem; font-size: 0.75rem;">
            ${t('btn_add_cart')}
          </button>
        </div>
        <button class="cart-del-btn" data-remove-wish-id="${item.id}" aria-label="Remove item">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
      </div>
    `;
  }).join('');

  listEl.querySelectorAll('[data-move-id]').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.moveId;
      const prod = PRODUCTS.find(p => p.id === id);
      if (prod) {
        addToCart({
          id: prod.id,
          name: currentLang === 'ar' && prod.nameAr ? prod.nameAr : prod.name,
          price: `${t('currency_label')} ${prod.price.toLocaleString(isAr ? 'ar-EG' : 'en-US')}`,
          numPrice: prod.price,
          color: currentLang === 'ar' && prod.materialAr ? prod.materialAr : prod.material,
          img: prod.img,
          qty: 1
        });
        wishlist = wishlist.filter(w => w.id !== id);
        saveWishlist();
      }
    });
  });

  listEl.querySelectorAll('[data-remove-wish-id]').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.removeWishId;
      wishlist = wishlist.filter(w => w.id !== id);
      saveWishlist();
      updateWishlistButtons();
    });
  });
}

document.getElementById('wishlist-add-all-btn')?.addEventListener('click', () => {
  if (wishlist.length === 0) return;
  const isAr = currentLang === 'ar';
  wishlist.forEach(prod => {
    addToCart({
      id: prod.id,
      name: isAr && prod.nameAr ? prod.nameAr : prod.name,
      price: `${t('currency_label')} ${prod.price.toLocaleString(isAr ? 'ar-EG' : 'en-US')}`,
      numPrice: prod.price,
      color: isAr && prod.materialAr ? prod.materialAr : prod.material,
      img: prod.img,
      qty: 1
    });
  });
  wishlist = [];
  saveWishlist();
  closeWishlist();
});

renderWishlist();
updateWishlistBadge();

/* ============================================================
   8. PRODUCT LISTING PAGE (PLP) CATALOG CONTROLLER
   ============================================================ */
const plpGridContainer = document.getElementById('products-grid');

if (plpGridContainer) {
  // PLP State
  const state = {
    category: 'all',
    materials: [],
    brands: [],
    minPrice: null,
    maxPrice: null,
    discountTypes: [],
    inStockOnly: false,
    minRating: null,
    searchQuery: '',
    sortBy: 'relevance',
    currentPage: 1,
    itemsPerPage: 12,
    density: 3,
  };

  // URL Query Params Parser
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get('cat')) {
    state.category = urlParams.get('cat');
  }
  if (urlParams.get('sale')) {
    state.discountTypes.push('sale');
  }
  if (urlParams.get('q')) {
    state.searchQuery = urlParams.get('q');
    const headerSearch = document.getElementById('header-search-input');
    if (headerSearch) headerSearch.value = state.searchQuery;
  }

  // Filter & Render Engine
  function filterAndRenderCatalog() {
    let results = [...PRODUCTS];

    // 1. Category Filter
    if (state.category !== 'all') {
      results = results.filter(p => p.subcategory === state.category);
    }

    // 2. Materials Filter
    if (state.materials.length > 0) {
      results = results.filter(p => state.materials.includes(p.material));
    }

    // 3. Brands Filter
    if (state.brands.length > 0) {
      results = results.filter(p => state.brands.includes(p.brand));
    }

    // 4. Price Range Filter
    if (state.minPrice !== null) {
      results = results.filter(p => p.price >= state.minPrice);
    }
    if (state.maxPrice !== null) {
      results = results.filter(p => p.price <= state.maxPrice);
    }

    // 5. Discount Types Filter
    if (state.discountTypes.includes('sale')) {
      results = results.filter(p => p.oldPrice !== null);
    }
    if (state.discountTypes.includes('20')) {
      results = results.filter(p => p.oldPrice && ((p.oldPrice - p.price) / p.oldPrice) >= 0.20);
    }
    if (state.discountTypes.includes('40')) {
      results = results.filter(p => p.oldPrice && ((p.oldPrice - p.price) / p.oldPrice) >= 0.40);
    }

    // 6. In-Stock Filter
    if (state.inStockOnly) {
      results = results.filter(p => p.inStock);
    }

    // 7. Rating Filter
    if (state.minRating !== null) {
      results = results.filter(p => p.rating >= state.minRating);
    }

    // 8. Search Query Filter
    if (state.searchQuery.trim() !== '') {
      const q = state.searchQuery.toLowerCase();
      results = results.filter(p =>
        p.name.toLowerCase().includes(q) ||
        (p.nameAr && p.nameAr.toLowerCase().includes(q)) ||
        p.category.toLowerCase().includes(q) ||
        (p.categoryAr && p.categoryAr.toLowerCase().includes(q)) ||
        p.material.toLowerCase().includes(q) ||
        (p.materialAr && p.materialAr.toLowerCase().includes(q)) ||
        p.brand.toLowerCase().includes(q) ||
        p.desc.toLowerCase().includes(q) ||
        (p.descAr && p.descAr.toLowerCase().includes(q))
      );
    }

    // 9. Sorting
    if (state.sortBy === 'price-asc') {
      results.sort((a, b) => a.price - b.price);
    } else if (state.sortBy === 'price-desc') {
      results.sort((a, b) => b.price - a.price);
    } else if (state.sortBy === 'newest') {
      results.sort((a, b) => (b.badge === 'New' ? 1 : 0) - (a.badge === 'New' ? 1 : 0));
    } else if (state.sortBy === 'rating') {
      results.sort((a, b) => b.rating - a.rating);
    } else if (state.sortBy === 'discount') {
      results.sort((a, b) => {
        const discA = a.oldPrice ? (a.oldPrice - a.price) / a.oldPrice : 0;
        const discB = b.oldPrice ? (b.oldPrice - b.price) / b.oldPrice : 0;
        return discB - discA;
      });
    }

    // Pagination calculations
    const totalItems = results.length;
    const totalPages = Math.ceil(totalItems / state.itemsPerPage) || 1;
    if (state.currentPage > totalPages) state.currentPage = 1;

    const startIdx = (state.currentPage - 1) * state.itemsPerPage;
    const pagedItems = results.slice(startIdx, startIdx + state.itemsPerPage);

    // Update Counts
    const isAr = currentLang === 'ar';
    const visibleCountLabel = document.getElementById('visible-count-label');
    const totalCountBadge = document.getElementById('total-count-badge');
    const mobApplyCount = document.getElementById('mobile-filter-apply-count');

    if (visibleCountLabel) {
      visibleCountLabel.textContent = isAr
        ? `${pagedItems.length.toLocaleString('ar-EG')} من ${totalItems.toLocaleString('ar-EG')}`
        : `${pagedItems.length} of ${totalItems}`;
    }
    if (totalCountBadge) {
      totalCountBadge.textContent = isAr
        ? `${totalItems.toLocaleString('ar-EG')} منتج`
        : `${totalItems} Products`;
    }
    if (mobApplyCount) mobApplyCount.textContent = totalItems.toLocaleString(isAr ? 'ar-EG' : 'en-US');

    // Render Grid Cards
    renderProductCards(pagedItems);

    // Render Pagination Controls
    renderPagination(totalPages);

    // Render Active Filter Chips
    renderActiveFilterChips();

    // Toggle Empty State
    const emptyState = document.getElementById('catalog-empty-state');
    if (emptyState) {
      emptyState.style.display = totalItems === 0 ? 'block' : 'none';
      plpGridContainer.style.display = totalItems === 0 ? 'none' : 'grid';
    }

    // Update subcategory pills
    updateSubcategoryPills();

    // Update wishlist heart states
    updateWishlistButtons();
  }

  function renderProductCards(items) {
    const isAr = currentLang === 'ar';
    plpGridContainer.innerHTML = items.map(p => {
      const loc = getLocalizedProduct(p);
      const discountPct = p.oldPrice ? Math.round(((p.oldPrice - p.price) / p.oldPrice) * 100) : 0;
      const isSaved = wishlist.some(w => w.id === p.id);

      return `
        <article class="product-card plp-card hover-lift" data-product-id="${p.id}">
          <div class="product-card-media">
            ${loc.displayBadge ? `<span class="product-tag tag-${p.badge.toLowerCase().replace(/\s+/g, '-')}">${loc.displayBadge}</span>` : ''}
            ${discountPct > 0 ? `<span class="discount-pill-top">−${discountPct}%</span>` : ''}
            
            <img src="${p.img}" alt="${loc.displayName}" class="product-card-img primary-img" loading="lazy" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=700&q=80';">
            ${p.secondaryImg ? `<img src="${p.secondaryImg}" alt="${loc.displayName}" class="product-card-img secondary-img" loading="lazy" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=700&q=80';">` : ''}

            <!-- Card Action Badges -->
            <button class="card-wishlist-btn ${isSaved ? 'active' : ''}" data-product-id="${p.id}" aria-label="${t('toast_saved_wishlist')}">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="${isSaved ? 'currentColor' : 'none'}" stroke="currentColor" stroke-width="1.5"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
            </button>

            <button class="card-quick-view-btn" data-quick-view="${p.id}" aria-label="${t('btn_quick_view')} ${loc.displayName}">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
              <span>${t('btn_quick_view')}</span>
            </button>
          </div>

          <div class="product-card-body">
            <div class="product-card-meta-row">
              <span class="product-card-cat">${loc.displayMaterial}</span>
              <div class="product-rating-stars">
                <span class="stars-gold">★</span>
                <span>${p.rating}</span>
                <span class="reviews-count">(${p.reviews})</span>
              </div>
            </div>

            <h3 class="product-card-title">${loc.displayName}</h3>

            <div class="product-card-footer">
              <div class="price-container">
                <span class="product-price tabular">${loc.displayPrice}</span>
                ${loc.displayOldPrice ? `<span class="product-price-old tabular">${loc.displayOldPrice}</span>` : ''}
              </div>
              <button class="btn btn-primary btn-sm plp-add-cart-btn" data-add-cart-id="${p.id}" aria-label="${t('btn_add_cart')}">
                <span>${t('btn_add_plus')}</span>
              </button>
            </div>
          </div>
        </article>
      `;
    }).join('');

    // Attach Event Listeners on newly rendered cards
    plpGridContainer.querySelectorAll('.plp-add-cart-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        const pId = btn.dataset.addCartId;
        const prod = PRODUCTS.find(p => p.id === pId);
        if (prod) {
          btn.classList.add('added');
          btn.innerHTML = `<span>✓</span>`;
          setTimeout(() => {
            btn.classList.remove('added');
            btn.innerHTML = `<span>${t('btn_add_plus')}</span>`;
          }, 1500);

          addToCart({
            id: prod.id,
            name: isAr && prod.nameAr ? prod.nameAr : prod.name,
            price: `${t('currency_label')} ${prod.price.toLocaleString(isAr ? 'ar-EG' : 'en-US')}`,
            numPrice: prod.price,
            color: isAr && prod.materialAr ? prod.materialAr : prod.material,
            img: prod.img,
            qty: 1
          });
        }
      });
    });

    plpGridContainer.querySelectorAll('.card-wishlist-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        toggleWishlist(btn.dataset.productId);
      });
    });

    plpGridContainer.querySelectorAll('[data-quick-view]').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        openQuickView(btn.dataset.quickView);
      });
    });
  }

  function renderPagination(totalPages) {
    const pagContainer = document.getElementById('pagination-controls');
    if (!pagContainer) return;

    if (totalPages <= 1) {
      pagContainer.innerHTML = '';
      return;
    }

    const isAr = currentLang === 'ar';
    let html = `
      <button class="pagination-arrow-btn ${state.currentPage === 1 ? 'disabled' : ''}" data-page="${state.currentPage - 1}" aria-label="Previous page">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="${isAr ? 'transform: rotate(180deg);' : ''}"><path d="M15 18l-6-6 6-6"/></svg>
      </button>
    `;

    for (let i = 1; i <= totalPages; i++) {
      html += `
        <button class="pagination-page-btn ${state.currentPage === i ? 'active' : ''}" data-page="${i}">
          ${i.toLocaleString(isAr ? 'ar-EG' : 'en-US')}
        </button>
      `;
    }

    html += `
      <button class="pagination-arrow-btn ${state.currentPage === totalPages ? 'disabled' : ''}" data-page="${state.currentPage + 1}" aria-label="Next page">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="${isAr ? 'transform: rotate(180deg);' : ''}"><path d="M9 18l6-6-6-6"/></svg>
      </button>
    `;

    pagContainer.innerHTML = html;

    pagContainer.querySelectorAll('button[data-page]').forEach(btn => {
      btn.addEventListener('click', () => {
        const page = parseInt(btn.dataset.page);
        if (page >= 1 && page <= totalPages && page !== state.currentPage) {
          state.currentPage = page;
          filterAndRenderCatalog();
          window.scrollTo({
            top: document.getElementById('products-grid').offsetTop - 120,
            behavior: 'smooth'
          });
        }
      });
    });
  }

  function renderActiveFilterChips() {
    const chipsBar = document.getElementById('active-chips-bar');
    const chipsList = document.getElementById('chips-list');
    if (!chipsBar || !chipsList) return;

    const chips = [];

    if (state.category !== 'all') {
      chips.push({ type: 'category', value: state.category, label: t(`subcat_${state.category}`) });
    }
    state.materials.forEach(mat => {
      chips.push({ type: 'material', value: mat, label: mat });
    });
    state.brands.forEach(br => {
      chips.push({ type: 'brand', value: br, label: br });
    });
    if (state.minPrice || state.maxPrice) {
      chips.push({
        type: 'price',
        value: 'custom',
        label: `${t('currency_label')} ${state.minPrice || 0} – ${state.maxPrice || '∞'}`
      });
    }
    state.discountTypes.forEach(d => {
      chips.push({ type: 'discount', value: d, label: d === 'sale' ? t('filter_sale_only') : `${d}%+` });
    });
    if (state.inStockOnly) {
      chips.push({ type: 'instock', value: '1', label: t('filter_instock_only') });
    }
    if (state.minRating) {
      chips.push({ type: 'rating', value: state.minRating, label: `★ ${state.minRating}+` });
    }

    // Active count badge
    const activeBadge = document.getElementById('active-filters-count');
    if (activeBadge) {
      activeBadge.textContent = chips.length;
      activeBadge.style.display = chips.length > 0 ? 'inline-flex' : 'none';
    }

    if (chips.length === 0) {
      chipsBar.style.display = 'none';
      return;
    }

    chipsBar.style.display = 'flex';
    chipsList.innerHTML = chips.map(c => `
      <span class="filter-chip">
        <span>${c.label}</span>
        <button class="chip-remove-btn" data-chip-type="${c.type}" data-chip-val="${c.value}">✕</button>
      </span>
    `).join('');

    chipsList.querySelectorAll('.chip-remove-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const type = btn.dataset.chipType;
        const val = btn.dataset.chipVal;

        if (type === 'category') state.category = 'all';
        if (type === 'material') state.materials = state.materials.filter(m => m !== val);
        if (type === 'brand') state.brands = state.brands.filter(b => b !== val);
        if (type === 'price') {
          state.minPrice = null;
          state.maxPrice = null;
          const minIn = document.getElementById('price-min-input');
          const maxIn = document.getElementById('price-max-input');
          if (minIn) minIn.value = '';
          if (maxIn) maxIn.value = '';
          document.querySelectorAll('.price-tier-pill').forEach(b => b.classList.remove('active'));
        }
        if (type === 'discount') state.discountTypes = state.discountTypes.filter(d => d !== val);
        if (type === 'instock') state.inStockOnly = false;
        if (type === 'rating') state.minRating = null;

        state.currentPage = 1;
        syncSidebarInputs();
        filterAndRenderCatalog();
      });
    });
  }

  function syncSidebarInputs() {
    document.querySelectorAll('input[name="filter-cat"]').forEach(input => {
      input.checked = state.category === input.value;
    });
    document.querySelectorAll('input[name="filter-material"]').forEach(input => {
      input.checked = state.materials.includes(input.value);
    });
    document.querySelectorAll('input[name="filter-brand"]').forEach(input => {
      input.checked = state.brands.includes(input.value);
    });
    document.querySelectorAll('input[name="filter-discount"]').forEach(input => {
      input.checked = state.discountTypes.includes(input.value);
    });
    document.querySelectorAll('input[name="filter-instock"]').forEach(input => {
      input.checked = state.inStockOnly;
    });
    document.querySelectorAll('input[name="filter-rating"]').forEach(input => {
      input.checked = state.minRating !== null;
    });
  }

  function handleFilterInputChange(e) {
    const input = e.target;
    const name = input.name;
    const val = input.value;

    if (name === 'filter-cat') {
      state.category = input.checked ? val : 'all';
    } else if (name === 'filter-material') {
      if (input.checked) state.materials.push(val);
      else state.materials = state.materials.filter(m => m !== val);
    } else if (name === 'filter-brand') {
      if (input.checked) state.brands.push(val);
      else state.brands = state.brands.filter(b => b !== val);
    } else if (name === 'filter-discount') {
      if (input.checked) state.discountTypes.push(val);
      else state.discountTypes = state.discountTypes.filter(d => d !== val);
    } else if (name === 'filter-instock') {
      state.inStockOnly = input.checked;
    } else if (name === 'filter-rating') {
      state.minRating = input.checked ? parseFloat(val) : null;
    }

    state.currentPage = 1;
    filterAndRenderCatalog();
  }

  document.querySelectorAll('.filter-input').forEach(input => {
    input.addEventListener('change', handleFilterInputChange);
  });

  // Reset Filters Handlers
  function resetAllFilters() {
    state.category = 'all';
    state.materials = [];
    state.brands = [];
    state.minPrice = null;
    state.maxPrice = null;
    state.discountTypes = [];
    state.inStockOnly = false;
    state.minRating = null;
    state.searchQuery = '';
    state.currentPage = 1;

    const minIn = document.getElementById('price-min-input');
    const maxIn = document.getElementById('price-max-input');
    const searchIn = document.getElementById('header-search-input');
    if (minIn) minIn.value = '';
    if (maxIn) maxIn.value = '';
    if (searchIn) searchIn.value = '';

    document.querySelectorAll('.price-tier-pill').forEach(b => b.classList.remove('active'));
    syncSidebarInputs();
    filterAndRenderCatalog();
  }

  document.getElementById('sidebar-reset-btn')?.addEventListener('click', resetAllFilters);
  document.getElementById('empty-state-reset-btn')?.addEventListener('click', resetAllFilters);
  document.getElementById('clear-all-chips-btn')?.addEventListener('click', resetAllFilters);
  document.getElementById('mobile-filter-clear-btn')?.addEventListener('click', resetAllFilters);

  // Price Tier Quick Buttons
  document.querySelectorAll('.price-tier-pill').forEach(btn => {
    btn.addEventListener('click', () => {
      const min = parseFloat(btn.dataset.min);
      const max = parseFloat(btn.dataset.max);
      const isActive = btn.classList.contains('active');

      document.querySelectorAll('.price-tier-pill').forEach(b => b.classList.remove('active'));

      if (!isActive) {
        btn.classList.add('active');
        state.minPrice = min;
        state.maxPrice = max;
        const minIn = document.getElementById('price-min-input');
        const maxIn = document.getElementById('price-max-input');
        if (minIn) minIn.value = min;
        if (maxIn) maxIn.value = max;
      } else {
        state.minPrice = null;
        state.maxPrice = null;
        const minIn = document.getElementById('price-min-input');
        const maxIn = document.getElementById('price-max-input');
        if (minIn) minIn.value = '';
        if (maxIn) maxIn.value = '';
      }

      state.currentPage = 1;
      filterAndRenderCatalog();
    });
  });

  // Custom Price Input Fields
  const priceMinInput = document.getElementById('price-min-input');
  const priceMaxInput = document.getElementById('price-max-input');

  function handlePriceInput() {
    state.minPrice = priceMinInput.value ? parseFloat(priceMinInput.value) : null;
    state.maxPrice = priceMaxInput.value ? parseFloat(priceMaxInput.value) : null;
    document.querySelectorAll('.price-tier-pill').forEach(b => b.classList.remove('active'));
    state.currentPage = 1;
    filterAndRenderCatalog();
  }

  priceMinInput?.addEventListener('input', handlePriceInput);
  priceMaxInput?.addEventListener('input', handlePriceInput);

  // Subcategory Horizontal Selector Buttons
  function updateSubcategoryPills() {
    document.querySelectorAll('.subcategory-pill').forEach(pill => {
      const cat = pill.dataset.subcategory;
      const isActive = state.category === cat;
      pill.classList.toggle('active', isActive);
      pill.setAttribute('aria-selected', isActive ? 'true' : 'false');
    });
  }

  document.querySelectorAll('.subcategory-pill').forEach(pill => {
    pill.addEventListener('click', () => {
      state.category = pill.dataset.subcategory;
      state.currentPage = 1;
      syncSidebarInputs();
      filterAndRenderCatalog();
    });
  });

  // Sort Dropdown
  const sortSelect = document.getElementById('catalog-sort-select');
  sortSelect?.addEventListener('change', (e) => {
    state.sortBy = e.target.value;
    state.currentPage = 1;
    filterAndRenderCatalog();
  });

  // Density Switcher (3 vs 2 wide columns)
  document.querySelectorAll('.density-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const density = parseInt(btn.dataset.grid);
      state.density = density;
      document.querySelectorAll('.density-btn').forEach(b => b.classList.toggle('active', b === btn));
      plpGridContainer.classList.toggle('grid-cols-3', density === 3);
      plpGridContainer.classList.toggle('grid-cols-2', density === 2);
    });
  });

  // Header Search Bar
  const headerSearchInput = document.getElementById('header-search-input');
  headerSearchInput?.addEventListener('input', (e) => {
    state.searchQuery = e.target.value;
    state.currentPage = 1;
    filterAndRenderCatalog();
  });

  // Initial Sync & Render
  syncSidebarInputs();
  filterAndRenderCatalog();
}

/* ============================================================
   9. QUICK VIEW MODAL CONTROLLER
   ============================================================ */
const qvBackdrop = document.getElementById('quick-view-backdrop');
const qvCloseBtn = document.getElementById('quick-view-close');
let currentQvProduct = null;
let currentQvQty = 1;

export function openQuickView(prodId) {
  const prod = PRODUCTS.find(p => p.id === prodId);
  if (!prod || !qvBackdrop) return;

  currentQvProduct = prod;
  currentQvQty = 1;
  const loc = getLocalizedProduct(prod);

  const qvImg = document.getElementById('qv-img-main');
  const qvBadge = document.getElementById('qv-badge');
  const qvCat = document.getElementById('qv-category');
  const qvTitle = document.getElementById('qv-title');
  const qvBrand = document.getElementById('qv-brand');
  const qvMat = document.getElementById('qv-material');
  const qvRating = document.getElementById('qv-rating-text');
  const qvPrice = document.getElementById('qv-price-curr');
  const qvOldPrice = document.getElementById('qv-price-old');
  const qvDiscPill = document.getElementById('qv-discount-pill');
  const qvDesc = document.getElementById('qv-desc');
  const qvQtyVal = document.getElementById('qv-qty-val');
  const qvWishlistBtn = document.getElementById('qv-wishlist-btn');

  if (qvImg) {
    qvImg.src = prod.img;
    qvImg.alt = loc.displayName;
    qvImg.onerror = () => {
      qvImg.src = 'https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=800&q=85';
    };
  }
  if (qvBadge) {
    qvBadge.textContent = loc.displayBadge || '';
    qvBadge.style.display = loc.displayBadge ? 'inline-block' : 'none';
  }
  if (qvCat) qvCat.textContent = loc.displayCategory;
  if (qvTitle) qvTitle.textContent = loc.displayName;
  if (qvBrand) qvBrand.textContent = prod.brand;
  if (qvMat) qvMat.textContent = loc.displayMaterial;
  if (qvRating) qvRating.textContent = `★ ${prod.rating} (${prod.reviews} ${currentLang === 'ar' ? 'تقييم موثق' : 'verified reviews'})`;
  if (qvPrice) qvPrice.textContent = loc.displayPrice;
  if (qvOldPrice) {
    qvOldPrice.textContent = loc.displayOldPrice || '';
    qvOldPrice.style.display = loc.displayOldPrice ? 'inline-block' : 'none';
  }
  if (qvDiscPill) {
    const pct = prod.oldPrice ? Math.round(((prod.oldPrice - prod.price) / prod.oldPrice) * 100) : 0;
    qvDiscPill.textContent = pct > 0 ? `−${pct}% ${currentLang === 'ar' ? 'خصم' : 'OFF'}` : '';
    qvDiscPill.style.display = pct > 0 ? 'inline-block' : 'none';
  }
  if (qvDesc) qvDesc.textContent = loc.displayDesc;
  if (qvQtyVal) qvQtyVal.textContent = '1';

  if (qvWishlistBtn) {
    const isSaved = wishlist.some(w => w.id === prod.id);
    qvWishlistBtn.classList.toggle('active', isSaved);
  }

  qvBackdrop.classList.add('open');
  lenis?.stop();
}

function closeQuickView() {
  qvBackdrop?.classList.remove('open');
  lenis?.start();
}

qvCloseBtn?.addEventListener('click', closeQuickView);
qvBackdrop?.addEventListener('click', (e) => {
  if (e.target === qvBackdrop) closeQuickView();
});

document.getElementById('qv-qty-inc')?.addEventListener('click', () => {
  currentQvQty += 1;
  const qvQtyVal = document.getElementById('qv-qty-val');
  if (qvQtyVal) qvQtyVal.textContent = currentQvQty;
});

document.getElementById('qv-qty-dec')?.addEventListener('click', () => {
  if (currentQvQty > 1) {
    currentQvQty -= 1;
    const qvQtyVal = document.getElementById('qv-qty-val');
    if (qvQtyVal) qvQtyVal.textContent = currentQvQty;
  }
});

document.getElementById('qv-add-cart-btn')?.addEventListener('click', () => {
  if (!currentQvProduct) return;
  const loc = getLocalizedProduct(currentQvProduct);
  addToCart({
    id: currentQvProduct.id,
    name: loc.displayName,
    price: loc.displayPrice,
    numPrice: currentQvProduct.price,
    color: loc.displayMaterial,
    img: currentQvProduct.img,
    qty: currentQvQty
  });
  closeQuickView();
});

document.getElementById('qv-wishlist-btn')?.addEventListener('click', () => {
  if (!currentQvProduct) return;
  toggleWishlist(currentQvProduct.id);
  const isSaved = wishlist.some(w => w.id === currentQvProduct.id);
  document.getElementById('qv-wishlist-btn')?.classList.toggle('active', isSaved);
});

/* ============================================================
   10. MOBILE FILTER SHEET DRAWER
   ============================================================ */
const mobFilterBackdrop = document.getElementById('mobile-filter-backdrop');
const mobFilterOpenBtn  = document.getElementById('mobile-filter-open-btn');
const mobFilterCloseBtn = document.getElementById('mobile-filter-close-btn');
const mobFilterApplyBtn = document.getElementById('mobile-filter-apply-btn');
const mobFilterBody     = document.getElementById('mobile-filter-body');
const deskSidebarInner  = document.querySelector('.sidebar-sticky-inner');

function openMobileFilterDrawer() {
  if (mobFilterBody && deskSidebarInner && mobFilterBody.children.length === 0) {
    const clone = deskSidebarInner.cloneNode(true);
    clone.querySelector('.sidebar-header')?.remove();
    mobFilterBody.appendChild(clone);

    mobFilterBody.querySelectorAll('.filter-input').forEach(inp => {
      inp.addEventListener('change', () => {
        const matchingDesktop = deskSidebarInner.querySelector(`input[name="${inp.name}"][value="${inp.value}"]`);
        if (matchingDesktop) {
          matchingDesktop.checked = inp.checked;
          matchingDesktop.dispatchEvent(new Event('change'));
        }
      });
    });
  }

  mobFilterBackdrop?.classList.add('open');
  lenis?.stop();
}

function closeMobileFilterDrawer() {
  mobFilterBackdrop?.classList.remove('open');
  lenis?.start();
}

mobFilterOpenBtn?.addEventListener('click', openMobileFilterDrawer);
mobFilterCloseBtn?.addEventListener('click', closeMobileFilterDrawer);
mobFilterApplyBtn?.addEventListener('click', closeMobileFilterDrawer);
mobFilterBackdrop?.addEventListener('click', (e) => {
  if (e.target === mobFilterBackdrop) closeMobileFilterDrawer();
});

/* ============================================================
   11. ATELIER INTERACTIVE VIEWER (ON HOME PAGE)
   ============================================================ */
const ATELIER_ITEMS = [
  {
    id: 'heritage-dutch-oven',
    name: 'Heritage Cast Iron Dutch Oven',
    nameAr: 'حلة حديد زهر فرنسية كلاسيكية',
    category: 'Heirloom Cookware',
    categoryAr: 'أواني طهي متوارثة',
    desc: 'Triple-enameled interior with heavy cast iron core. Yields impeccable moisture retention for artisanal sourdough, slow braises, and heirloom stews.',
    descAr: 'قلب حديد زهر ثقيل مطلي بثلاث طبقات من المينا الزجاجية. نتوءات الغطاء تعيد توزيع الرطوبة تلقائياً لطهي ونضج لا مثيل له.',
    img: 'https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=1200&q=85',
    price: 4250,
    badges: [
      { text: 'French Foundry', textAr: 'مسبك فرنسي' },
      { text: 'Lifetime Warranty', textAr: 'ضمان مدى الحياة' }
    ],
    swatches: [
      { name: 'Matte Obsidian', nameAr: 'أوبسيديان مطفأ', color: '#1a1918', desc: 'Deep vitreous matte black enamel with cast bronze aroma knob.' },
      { name: 'Warm Terracotta', nameAr: 'تيراكوتا دافئة', color: '#b2533e', desc: 'Earthy Tuscan clay gloss enamel resistant to thermal shock.' },
      { name: 'Sand Glaze', nameAr: 'رملي ناعم', color: '#d8cfc4', desc: 'Raw satin silica glaze with brushed stainless accent lid.' },
    ],
    specs: [
      { label: 'Capacity', labelAr: 'السعة', val: '5.5 Liters (6 Qt)', valAr: '٥.٥ لتر' },
      { label: 'Core', labelAr: 'المادة', val: 'Vitrified Cast Iron', valAr: 'حديد زهر مزجج' },
      { label: 'Max Heat', labelAr: 'الحرارة القصوى', val: '260°C / 500°F', valAr: '٢٦٠° مئوية' },
      { label: 'Induction', labelAr: 'التوافق', val: '100% Compatible', valAr: 'متوافق تماماً' },
    ]
  },
  {
    id: 'stoneware-bowl',
    name: 'Artisan Reactive Stoneware Serving Bowl',
    nameAr: 'وعاء تقديم فخاري بطلاء تفاعلي',
    category: 'Handcrafted Ceramics',
    categoryAr: 'خزف مصنوع يدوياً',
    desc: 'High-fired stoneware bowl with organic fluted rim and exposed raw sand foot ring. Accented with kiln-fired reactive glazes.',
    descAr: 'وعاء فخاري عالي الحرق مع حافة متموجة عصرية وقاعدة رملية مكشوفة بتشطيب يدوي فريد.',
    img: 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=1200&q=85',
    price: 850,
    badges: [
      { text: 'Kyoto Stoneware', textAr: 'خزف كيوتو' },
      { text: 'Hand-Glazed', textAr: 'طلاء يدوي' }
    ],
    swatches: [
      { name: 'Ember Clay', nameAr: 'طين بركاني', color: '#8c4f36', desc: 'Mineral rich iron-speckled glaze.' },
      { name: 'Smoky Sage', nameAr: 'رمادي حكيم', color: '#7a8b7b', desc: 'Velvety semi-matte botanic glaze.' },
    ],
    specs: [
      { label: 'Diameter', labelAr: 'القطر', val: '28 cm (11 in)', valAr: '٢٨ سم' },
      { label: 'Material', labelAr: 'المادة', val: 'Kyoto Stoneware', valAr: 'خزف كيوتو' },
      { label: 'Care', labelAr: 'العناية', val: 'Dishwasher Safe', valAr: 'آمن لغسالة الأطباق' },
      { label: 'Finish', labelAr: 'التشطيب', val: 'Kiln Reactive', valAr: 'حرق أفران تقليدي' },
    ]
  },
  {
    id: 'pour-over-set',
    name: 'Pour-Over Ceramic Dripper & Carafe Set',
    nameAr: 'طقم تقطير وتقديم القهوة الخزفي الفاخر',
    category: 'Coffee & Rituals',
    categoryAr: 'طقوس القهوة والشاي',
    desc: 'Calibrated 60-degree spiral rib cone designed for uniform extraction flow. Paired with ergonomic heat-retentive borosilicate vessel.',
    descAr: 'قمع تقطير بزاوية ٦٠ درجة مصمم لتدفق واستخلاص متوازن ومثالي للقهوة المختصة مع إبريق زجاجي حراري.',
    img: 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=1200&q=85',
    price: 1350,
    badges: [
      { text: 'Kyoto Artisan', textAr: 'صناعة يابانية' },
      { text: 'Thermal Glass', textAr: 'زجاج حراري' }
    ],
    swatches: [
      { name: 'Pure Chalk', nameAr: 'أبيض طباشيري', color: '#f0ede6', desc: 'Fine chalk stoneware finish.' },
      { name: 'Espresso Matte', nameAr: 'إسبريسو مطفأ', color: '#2d2420', desc: 'Tactile textured charcoal.' },
    ],
    specs: [
      { label: 'Capacity', labelAr: 'السعة', val: '800 ml (27 oz)', valAr: '٨٠٠ مل' },
      { label: 'Filter', labelAr: 'الفلتر', val: 'Standard V60 02', valAr: 'مقاس V60 قياسي' },
      { label: 'Thermal', labelAr: 'الحرارة', val: 'Double-walled', valAr: 'جدران مزدوجة' },
      { label: 'Origin', labelAr: 'المنشأ', val: 'Kyoto, Japan', valAr: 'كيوتو، اليابان' },
    ]
  }
];

let activeViewerIndex = 0;
let activeSwatchIndex = 0;

export function renderAtelierProduct(idx) {
  const item = ATELIER_ITEMS[idx];
  if (!item) return;
  activeViewerIndex = idx;
  const isAr = currentLang === 'ar';

  const titleEl = document.getElementById('viewer-info-title');
  const catEl = document.getElementById('viewer-info-cat');
  const descEl = document.getElementById('viewer-info-desc');
  const imgEl = document.getElementById('viewer-active-img');
  const swatchNameEl = document.getElementById('viewer-active-swatch-name');
  const swatchDetailEl = document.getElementById('viewer-swatch-detail');
  const swatchesGroup = document.getElementById('viewer-swatches-group');
  const specsGrid = document.getElementById('viewer-specs-grid');
  const badgesGroup = document.getElementById('viewer-badges-group');

  if (titleEl) titleEl.textContent = isAr && item.nameAr ? item.nameAr : item.name;
  if (catEl) catEl.textContent = isAr && item.categoryAr ? item.categoryAr : item.category;
  if (descEl) descEl.textContent = isAr && item.descAr ? item.descAr : item.desc;
  if (imgEl) {
    imgEl.src = item.img;
    imgEl.alt = isAr && item.nameAr ? item.nameAr : item.name;
    imgEl.onerror = () => {
      imgEl.src = 'https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=1200&q=85';
    };
  }

  // Render Badges
  if (badgesGroup && item.badges) {
    badgesGroup.innerHTML = item.badges.map(b => `
      <span class="viewer-pill-badge"><span class="dot"></span><span>${isAr && b.textAr ? b.textAr : b.text}</span></span>
    `).join('');
  }

  // Render Swatches
  if (swatchesGroup) {
    swatchesGroup.innerHTML = item.swatches.map((sw, sIdx) => `
      <button class="swatch-btn ${sIdx === activeSwatchIndex ? 'active' : ''}" data-swatch-idx="${sIdx}" title="${sw.name}" aria-label="${sw.name}">
        <span style="background-color: ${sw.color};"></span>
      </button>
    `).join('');

    const activeSwatch = item.swatches[activeSwatchIndex] || item.swatches[0];
    if (swatchNameEl) swatchNameEl.textContent = isAr && activeSwatch.nameAr ? activeSwatch.nameAr : activeSwatch.name;
    if (swatchDetailEl) swatchDetailEl.textContent = activeSwatch.desc;

    swatchesGroup.querySelectorAll('.swatch-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        activeSwatchIndex = parseInt(btn.dataset.swatchIdx);
        renderAtelierProduct(activeViewerIndex);
      });
    });
  }

  // Render Specs
  if (specsGrid) {
    specsGrid.innerHTML = item.specs.map(spec => `
      <div class="spec-item">
        <span class="spec-label">${isAr && spec.labelAr ? spec.labelAr : spec.label}</span>
        <span class="spec-value tabular">${isAr && spec.valAr ? spec.valAr : spec.val}</span>
      </div>
    `).join('');
  }
}

// Atelier Image Tactile Zoom Inspection
const viewerImgContainer = document.getElementById('viewer-img-container');
const viewerActiveImg = document.getElementById('viewer-active-img');

if (viewerImgContainer && viewerActiveImg) {
  viewerImgContainer.addEventListener('mousemove', (e) => {
    const rect = viewerImgContainer.getBoundingClientRect();
    const x = ((e.clientX - rect.left) / rect.width) * 100;
    const y = ((e.clientY - rect.top) / rect.height) * 100;
    viewerActiveImg.style.transformOrigin = `${x}% ${y}%`;
    viewerActiveImg.style.transform = 'scale(1.35)';
  });

  viewerImgContainer.addEventListener('mouseleave', () => {
    viewerActiveImg.style.transformOrigin = 'center center';
    viewerActiveImg.style.transform = 'scale(1)';
  });
}

// Atelier Tabs
document.querySelectorAll('.viewer-tab-btn').forEach((btn, idx) => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.viewer-tab-btn').forEach(b => {
      b.classList.remove('active');
      b.setAttribute('aria-selected', 'false');
    });
    btn.classList.add('active');
    btn.setAttribute('aria-selected', 'true');
    activeSwatchIndex = 0;
    renderAtelierProduct(idx % ATELIER_ITEMS.length);
  });
});

document.getElementById('viewer-add-cart-btn')?.addEventListener('click', () => {
  const currentItem = ATELIER_ITEMS[activeViewerIndex];
  if (!currentItem) return;
  const activeSwatch = currentItem.swatches[activeSwatchIndex] || currentItem.swatches[0];
  const isAr = currentLang === 'ar';
  addToCart({
    id: `${currentItem.id}-${activeSwatchIndex}`,
    name: `${isAr && currentItem.nameAr ? currentItem.nameAr : currentItem.name} (${isAr && activeSwatch.nameAr ? activeSwatch.nameAr : activeSwatch.name})`,
    price: `${t('currency_label')} ${currentItem.price.toLocaleString(isAr ? 'ar-EG' : 'en-US')}`,
    numPrice: currentItem.price,
    color: isAr && activeSwatch.nameAr ? activeSwatch.nameAr : activeSwatch.name,
    img: currentItem.img,
    qty: 1
  });
});

renderAtelierProduct(0);

/* ============================================================
   12. CURATED SHOP TAB SWITCHER (ON HOME PAGE)
   ============================================================ */
export function renderCuratedShop(activeTab = 'all') {
  const grid = document.getElementById('curated-products-grid');
  if (!grid) return;

  let items = [...PRODUCTS];
  if (activeTab === 'cookware') items = items.filter(p => p.subcategory === 'cookware');
  if (activeTab === 'ceramics') items = items.filter(p => p.subcategory === 'bakeware' || p.material === 'Ceramic & Stoneware');
  if (activeTab === 'tools') items = items.filter(p => p.subcategory === 'utensils');
  if (activeTab === 'tableware') items = items.filter(p => p.subcategory === 'storage' || p.subcategory === 'cleaning');

  items = items.slice(0, 6);
  const isAr = currentLang === 'ar';

  grid.innerHTML = items.map(p => {
    const loc = getLocalizedProduct(p);
    return `
      <article class="curated-card reveal-up hover-lift" data-product-id="${p.id}">
        <div class="curated-card-media" data-open-qv="${p.id}">
          ${loc.displayBadge ? `<span class="product-tag">${loc.displayBadge}</span>` : ''}
          <img src="${p.img}" alt="${loc.displayName}" class="curated-img" loading="lazy" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=700&q=80';">
          <button class="curated-add-btn" data-add-curated="${p.id}" aria-label="${t('btn_add_cart')}">
            <span>${t('btn_add_plus')}</span>
          </button>
        </div>
        <div class="curated-card-body">
          <div style="font-size: 0.75rem; color: var(--gold); font-family: var(--font-mono); text-transform: uppercase;">${loc.displayCategory}</div>
          <h3 class="curated-card-title" data-open-qv="${p.id}" style="cursor: pointer;">${loc.displayName}</h3>
          <div class="curated-card-footer">
            <span class="product-price tabular">${loc.displayPrice}</span>
            <div class="product-rating-stars">
              <span class="stars-gold">★</span>
              <span>${p.rating}</span>
            </div>
          </div>
        </div>
      </article>
    `;
  }).join('');

  grid.querySelectorAll('[data-add-curated]').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      const id = btn.dataset.addCurated;
      const prod = PRODUCTS.find(p => p.id === id);
      if (prod) {
        btn.innerHTML = `<span>✓</span>`;
        setTimeout(() => {
          btn.innerHTML = `<span>${t('btn_add_plus')}</span>`;
        }, 1500);

        addToCart({
          id: prod.id,
          name: isAr && prod.nameAr ? prod.nameAr : prod.name,
          price: `${t('currency_label')} ${prod.price.toLocaleString(isAr ? 'ar-EG' : 'en-US')}`,
          numPrice: prod.price,
          color: isAr && prod.materialAr ? prod.materialAr : prod.material,
          img: prod.img,
          qty: 1
        });
      }
    });
  });

  grid.querySelectorAll('[data-open-qv]').forEach(el => {
    el.addEventListener('click', (e) => {
      if (e.target.closest('[data-add-curated]')) return;
      const id = el.dataset.openQv;
      openQuickView(id);
    });
  });
}

document.querySelectorAll('.curated-filter-tab').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.curated-filter-tab').forEach(b => {
      b.classList.remove('active');
      b.setAttribute('aria-selected', 'false');
    });
    btn.classList.add('active');
    btn.setAttribute('aria-selected', 'true');
    renderCuratedShop(btn.dataset.tab);
  });
});
renderCuratedShop('all');

/* ============================================================
   13. SEARCH MODAL OVERLAY (KEYBOARD / CLICK)
   ============================================================ */
const searchModalBackdrop = document.getElementById('search-modal-backdrop');
const searchInput         = document.getElementById('search-input');
const searchCloseBtn      = document.getElementById('search-close-btn');
const searchResultsBox    = document.getElementById('search-results-box');
const searchOpenBtns      = document.querySelectorAll('.search-open-btn');

function openSearch() {
  searchModalBackdrop?.classList.add('open');
  setTimeout(() => searchInput?.focus(), 80);
  lenis?.stop();
  renderSearchResults('');
}

function closeSearch() {
  searchModalBackdrop?.classList.remove('open');
  if (searchInput) searchInput.value = '';
  lenis?.start();
}

searchOpenBtns.forEach(btn => btn.addEventListener('click', (e) => {
  e.preventDefault();
  openSearch();
}));

searchCloseBtn?.addEventListener('click', closeSearch);
searchModalBackdrop?.addEventListener('click', (e) => {
  if (e.target === searchModalBackdrop) closeSearch();
});

window.addEventListener('keydown', (e) => {
  if (e.key === '/' && !['INPUT', 'TEXTAREA'].includes(document.activeElement.tagName)) {
    e.preventDefault();
    openSearch();
  } else if (e.key === 'Escape') {
    closeSearch();
    closeQuickView();
    closeCart();
    closeWishlist();
  }
});

function renderSearchResults(q) {
  if (!searchResultsBox) return;
  const term = q.trim().toLowerCase();

  const results = term === ''
    ? PRODUCTS.slice(0, 6)
    : PRODUCTS.filter(p =>
        p.name.toLowerCase().includes(term) ||
        (p.nameAr && p.nameAr.toLowerCase().includes(term)) ||
        p.category.toLowerCase().includes(term) ||
        (p.categoryAr && p.categoryAr.toLowerCase().includes(term)) ||
        p.material.toLowerCase().includes(term) ||
        (p.materialAr && p.materialAr.toLowerCase().includes(term)) ||
        p.brand.toLowerCase().includes(term) ||
        p.desc.toLowerCase().includes(term) ||
        (p.descAr && p.descAr.toLowerCase().includes(term))
      );

  if (results.length === 0) {
    searchResultsBox.innerHTML = `
      <div style="padding: 2rem; text-align: center; color: var(--ink-3); font-size: 0.875rem;">
        ${t('empty_title')}
      </div>
    `;
    return;
  }

  searchResultsBox.innerHTML = results.map(item => {
    const loc = getLocalizedProduct(item);
    return `
      <div class="search-result-item" data-id="${item.id}">
        <img src="${item.img}" alt="${loc.displayName}" class="search-result-img">
        <div style="flex: 1;">
          <span style="font-family: var(--font-mono); font-size: 0.6875rem; color: var(--gold); text-transform: uppercase;">${loc.displayCategory}</span>
          <h4 style="font-size: 0.9375rem; font-weight: 500;">${loc.displayName}</h4>
        </div>
        <div class="tabular" style="font-weight: 600; color: var(--ink);">${loc.displayPrice}</div>
      </div>
    `;
  }).join('');

  searchResultsBox.querySelectorAll('.search-result-item').forEach(itemEl => {
    itemEl.addEventListener('click', () => {
      const id = itemEl.dataset.id;
      closeSearch();
      openQuickView(id);
    });
  });
}

searchInput?.addEventListener('input', (e) => {
  renderSearchResults(e.target.value);
});

/* ============================================================
   14. NAVBAR & LUXURY BURGER DRAWER CONTROLLER
   ============================================================ */
const navbar = document.getElementById('navbar');
function handleScroll() {
  if (window.scrollY > 30) {
    navbar?.classList.add('scrolled');
  } else {
    navbar?.classList.remove('scrolled');
  }
}
window.addEventListener('scroll', handleScroll, { passive: true });
handleScroll();

const menuBtn = document.getElementById('menu-toggle');
const mobNavBackdrop = document.getElementById('mobile-nav-backdrop');
const menuCloseBtn = document.getElementById('menu-close-btn');
const drawerThemeToggle = document.getElementById('drawer-theme-toggle');
const drawerSearchInput = document.getElementById('drawer-search-input');

export function openMobileNav() {
  menuBtn?.classList.add('open');
  menuBtn?.setAttribute('aria-expanded', 'true');
  mobNavBackdrop?.classList.add('open');
  mobNavBackdrop?.setAttribute('aria-hidden', 'false');
  lenis?.stop();
}

export function closeMobileNav() {
  menuBtn?.classList.remove('open');
  menuBtn?.setAttribute('aria-expanded', 'false');
  mobNavBackdrop?.classList.remove('open');
  mobNavBackdrop?.setAttribute('aria-hidden', 'true');
  lenis?.start();
}

menuBtn?.addEventListener('click', (e) => {
  e.preventDefault();
  e.stopPropagation();
  if (mobNavBackdrop?.classList.contains('open')) {
    closeMobileNav();
  } else {
    openMobileNav();
  }
});

menuCloseBtn?.addEventListener('click', (e) => {
  e.preventDefault();
  closeMobileNav();
});

mobNavBackdrop?.addEventListener('click', (e) => {
  if (e.target === mobNavBackdrop) {
    closeMobileNav();
  }
});

drawerThemeToggle?.addEventListener('click', () => {
  applyTheme(!isDark);
  showToast(isDark ? t('toast_theme_dark') : t('toast_theme_light'));
});

// Drawer Search Input Interaction
drawerSearchInput?.addEventListener('input', (e) => {
  const q = e.target.value;
  // If on PLP page with search input
  const headerSearch = document.getElementById('header-search-input');
  if (headerSearch) {
    headerSearch.value = q;
    headerSearch.dispatchEvent(new Event('input'));
  }
});

drawerSearchInput?.addEventListener('keydown', (e) => {
  if (e.key === 'Enter') {
    e.preventDefault();
    const q = drawerSearchInput.value.trim();
    if (q) {
      closeMobileNav();
      openSearch();
      const sInp = document.getElementById('search-input');
      if (sInp) {
        sInp.value = q;
        renderSearchResults(q);
      }
    }
  }
});

// Close burger drawer when opening Cart or Wishlist from drawer
document.getElementById('drawer-cart-trigger')?.addEventListener('click', () => {
  closeMobileNav();
});

document.getElementById('drawer-wishlist-trigger')?.addEventListener('click', () => {
  closeMobileNav();
});

// Close burger drawer on navigation link click
document.querySelectorAll('.drawer-nav-item').forEach(link => {
  link.addEventListener('click', () => {
    closeMobileNav();
  });
});

/* ============================================================
   15. HIGH-END SCROLL ANIMATIONS SYSTEM (OBSERVER & COUNTERS)
   ============================================================ */
export function initScrollAnimations() {
  const revealElements = document.querySelectorAll('.reveal-up, .reveal-fade, .reveal-scale, .reveal-left, .reveal-right, .stagger-group');
  
  if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-revealed');
          observer.unobserve(entry.target);
        }
      });
    }, {
      root: null,
      threshold: 0.12,
      rootMargin: '0px 0px -40px 0px'
    });

    revealElements.forEach(el => revealObserver.observe(el));
  } else {
    revealElements.forEach(el => el.classList.add('is-revealed'));
  }

  // Stat Counter Interpolation
  const statCounters = document.querySelectorAll('.stat-counter');
  if ('IntersectionObserver' in window) {
    const counterObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const el = entry.target;
          const target = parseFloat(el.dataset.target || el.textContent);
          const decimals = parseInt(el.dataset.decimals || '0');
          const duration = 1800;
          const startTime = performance.now();

          function updateCounter(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(1, elapsed / duration);
            const ease = 1 - Math.pow(1 - progress, 4);
            const currentVal = target * ease;

            el.textContent = currentLang === 'ar'
              ? currentVal.toLocaleString('ar-EG', { minimumFractionDigits: decimals, maximumFractionDigits: decimals })
              : currentVal.toLocaleString('en-US', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });

            if (progress < 1) {
              requestAnimationFrame(updateCounter);
            }
          }

          requestAnimationFrame(updateCounter);
          observer.unobserve(el);
        }
      });
    }, { threshold: 0.3 });

    statCounters.forEach(c => counterObserver.observe(c));
  }
}

// Initialize on page ready
document.addEventListener('DOMContentLoaded', () => {
  setLanguage(currentLang);
  initScrollAnimations();
});
