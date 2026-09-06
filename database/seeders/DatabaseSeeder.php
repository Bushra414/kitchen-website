<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\Category;
use App\Models\Deal;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Roles & Permissions (Spatie)
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $customerRole = Role::firstOrCreate(['name' => 'customer']);

        // 2. Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@ebadah.com'],
            [
                'name' => 'Ebadah Administrator',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles([$adminRole]);

        User::firstOrCreate(
            ['email' => 'admin@maison.com'],
            [
                'name' => 'Ebadah Administrator',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        )->syncRoles([$adminRole]);

        // 3. Customer Demo User
        $customer = User::firstOrCreate(
            ['email' => 'customer@ebadah.com'],
            [
                'name' => 'Tarek El-Gammal',
                'password' => Hash::make('password123'),
                'phone' => '+201012345678',
                'address' => 'Villa 14, Palm Hills, 6th of October',
                'city' => 'Giza',
                'email_verified_at' => now(),
            ]
        );
        $customer->syncRoles([$customerRole]);

        User::firstOrCreate(
            ['email' => 'customer@maison.com'],
            [
                'name' => 'Tarek El-Gammal',
                'password' => Hash::make('password123'),
                'phone' => '+201012345678',
                'address' => 'Villa 14, Palm Hills, 6th of October',
                'city' => 'Giza',
                'email_verified_at' => now(),
            ]
        )->syncRoles([$customerRole]);

        // 4. Categories
        $categoriesData = [
            [
                'slug' => 'cookware',
                'name_en' => 'Cookware & Pots',
                'name_ar' => 'أواني الطهي والحلل',
                'description_en' => 'Heirloom cast iron Dutch ovens, tri-ply stainless skillets, and hand-hammered carbon steel woks.',
                'description_ar' => 'حلل حديد زهر فرنسية عريقة، طاسات ستانلس ستيل ثلاثية الطبقات، ومقالي ووك مطروقة يدوياً.',
                'image' => 'https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=600&q=80',
                'badge_en' => 'Heirloom',
                'badge_ar' => 'عريق',
                'sort_order' => 1,
            ],
            [
                'slug' => 'bakeware',
                'name_en' => 'Bakeware & Molds',
                'name_ar' => 'أدوات الخَبز والقوالب',
                'description_en' => 'Fluted stoneware pie dishes, aluminized brioche loaf pans, and micro-perforated pastry sheets.',
                'description_ar' => 'قوالب فطائر فخارية عميقة، صواني توست مؤلمنة، وألواح خبز معجنات دقيقة التثقيب.',
                'image' => 'https://images.unsplash.com/photo-1590794056226-79ef3a8147e1?auto=format&fit=crop&w=600&q=80',
                'badge_en' => 'Artisanal',
                'badge_ar' => 'حرفي',
                'sort_order' => 2,
            ],
            [
                'slug' => 'storage',
                'name_en' => 'Food Storage & Jars',
                'name_ar' => 'تخزين الطعام والبرطمانات',
                'description_en' => 'Thermal shock-resistant borosilicate jars with acacia lids, stackable modular canisters, and UV cruets.',
                'description_ar' => 'برطمانات زجاجية بأغطية أكاسيا محكمة، علب تخزين شفافة قابلة للتكديس، وأباريق زيت واقية من الأشعة.',
                'image' => 'https://images.unsplash.com/photo-1574634534894-89d7576c8259?auto=format&fit=crop&w=600&q=80',
                'badge_en' => 'Airtight',
                'badge_ar' => 'محكم',
                'sort_order' => 3,
            ],
            [
                'slug' => 'utensils',
                'name_en' => 'Tools & Utensils',
                'name_ar' => 'السكاكين والأدوات والملاعق',
                'description_en' => '67-layer Damascus santoku knives, single-piece teak spatulas, organic bamboo boards, and heavy stainless ladles.',
                'description_ar' => 'سكاكين صلب دمشقي ٦٧ طبقة، أدوات تقليب من خشب التيك، ألواح خيزران طبيعية، ومغارف حساء من الصلب 304.',
                'image' => 'https://images.unsplash.com/photo-1588854337236-6889d631faa8?auto=format&fit=crop&w=600&q=80',
                'badge_en' => 'Precision',
                'badge_ar' => 'دقيق',
                'sort_order' => 4,
            ],
            [
                'slug' => 'organising',
                'name_en' => 'Kitchen Organising',
                'name_ar' => 'تنظيم وترتيب المطبخ',
                'description_en' => 'Industrial steel microwave and appliance baker stands, hanging prep waste bins, and expandable tiered spice racks.',
                'description_ar' => 'وحدات تنظيم وتخزين الأجهزة وأدوات الخَبز، سلال نفايات معلقة للتحضير، ورفوف توابل مدرجة قابلة للتمدد.',
                'image' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=600&q=80',
                'badge_en' => 'Space Saver',
                'badge_ar' => 'توفير مساحة',
                'sort_order' => 5,
            ],
            [
                'slug' => 'cleaning',
                'name_en' => 'Dish Washing & Accessories',
                'name_ar' => 'غسيل الأطباق وملحقات الحوض',
                'description_en' => 'Rust-proof stainless steel sponge caddies with drip trays, silicone bottle brushes, and quick-dry dish mats.',
                'description_ar' => 'حوامل إسفنج ستانلس ستيل مقاومة للصدأ مع صواني تصريف، فُرش زجاجات سيليكون، وبسط تجفيف أطباق سريعة.',
                'image' => 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=600&q=80',
                'badge_en' => 'Hygiene',
                'badge_ar' => 'نظافة',
                'sort_order' => 6,
            ],
        ];

        $categoryModels = [];
        foreach ($categoriesData as $c) {
            $categoryModels[$c['slug']] = Category::updateOrCreate(['slug' => $c['slug']], $c);
        }

        // 5. Products (All 24 Complete Masterpieces)
        $productsData = [
            // 1. Cookware (5 Items)
            [
                'category_slug' => 'cookware',
                'sku' => 'MC-CO-001',
                'slug' => 'heritage-cast-iron-dutch-oven-28cm',
                'name_en' => 'Heritage Cast Iron Dutch Oven (28cm / 5.5L)',
                'name_ar' => 'حلة حديد زهر فرنسية كلاسيكية (٢٨ سم / ٥.٥ لتر)',
                'material_en' => 'Cast Iron',
                'material_ar' => 'حديد زهر',
                'brand_en' => 'Ebadah Company',
                'brand_ar' => 'شركة عباده للأجهزة الكهربائية',
                'price' => 4250.00,
                'sale_price' => 3825.00,
                'stock' => 14,
                'rating' => 4.9,
                'review_count' => 184,
                'badge_en' => 'Heirloom Edition',
                'badge_ar' => 'إصدار عريق',
                'is_featured' => true,
                'is_atelier' => true,
                'image' => 'https://images.unsplash.com/photo-1584990347449-39b56f8f537b?auto=format&fit=crop&w=1000&q=85',
                'gallery' => [
                    'https://images.unsplash.com/photo-1584990347449-39b56f8f537b?auto=format&fit=crop&w=1000&q=85',
                    'https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=1000&q=85',
                    'https://images.unsplash.com/photo-1585837575652-267c041d77d4?auto=format&fit=crop&w=1000&q=85',
                ],
                'specs' => [
                    ['key_en' => 'Capacity', 'key_ar' => 'السعة', 'val_en' => '5.5 Liters (6 Quarts)', 'val_ar' => '٥.٥ لتر'],
                    ['key_en' => 'Diameter', 'key_ar' => 'القطر', 'val_en' => '28 cm (11 inches)', 'val_ar' => '٢٨ سم'],
                    ['key_en' => 'Weight', 'key_ar' => 'الوزن', 'val_en' => '5.8 kg with lid', 'val_ar' => '٥.٨ كجم مع الغطاء'],
                    ['key_en' => 'Oven Safe', 'key_ar' => 'تحمل حرارة الفرن', 'val_en' => 'Up to 260°C / 500°F', 'val_ar' => 'حتى ٢٦٠ درجة مئوية'],
                    ['key_en' => 'Warranty', 'key_ar' => 'الضمان', 'val_en' => '100-Year Hearth Warranty', 'val_ar' => 'ضمان ١٠٠ عام على الموقد'],
                ],
                'description_en' => 'Triple-enameled vitreous interior with heavy cast iron core. Self-basting lid rings circulate moisture continuously for artisanal sourdough, slow braises, and heirloom stews.',
                'description_ar' => 'قلب حديد زهر ثقيل مطلي بثلاث طبقات من المينا الزجاجية النقية. نتوءات الغطاء تعيد توزيع الرطوبة تلقائياً لطهي ونضج لا مثيل له لخبز الساوردو واليخنات الفاخرة.',
            ],
            [
                'category_slug' => 'cookware',
                'sku' => 'MC-CO-002',
                'slug' => 'illa-olivilla-9-piece-induction-set',
                'name_en' => 'Illa Olivilla 9-Piece Non-Stick Induction Set',
                'name_ar' => 'طقم أواني غير لاصقة للحث ٩ قطع من إيلا أوليفيلا',
                'material_en' => 'Stainless Steel',
                'material_ar' => 'ستانلس ستيل',
                'brand_en' => 'Illa Olivilla',
                'brand_ar' => 'إيلا أوليفيلا',
                'price' => 12999.00,
                'sale_price' => 11499.00,
                'stock' => 6,
                'rating' => 5.0,
                'review_count' => 43,
                'badge_en' => 'Made in Italy',
                'badge_ar' => 'صنع في إيطاليا',
                'is_featured' => true,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=1000&q=85',
                'gallery' => [
                    'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=1000&q=85',
                    'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=1000&q=85',
                ],
                'specs' => [
                    ['key_en' => 'Pieces Included', 'key_ar' => 'عدد القطع', 'val_en' => '9 Pieces with Glass Lids', 'val_ar' => '٩ قطع بأغطية زجاجية'],
                    ['key_en' => 'Origin', 'key_ar' => 'بلد المنشأ', 'val_en' => '100% Made in Italy', 'val_ar' => 'إيطاليا ١٠٠٪'],
                    ['key_en' => 'Coating', 'key_ar' => 'نوع الطلاء', 'val_en' => 'Patented Olive Oil Mineral Coating', 'val_ar' => 'طلاء زيتي مائي غير لاصق'],
                ],
                'description_en' => 'Made in Italy. Patented water-based olive oil non-stick coating with induction-ready stainless steel encapsulated bases and glass aroma lids.',
                'description_ar' => 'صناعة إيطالية فاخرة. طلاء زيتي مائي غير لاصق حاصل على براءة اختراع مع قواعد ستانلس ستيل متوافقة مع الحث وأغطية زجاجية عطرية.',
            ],
            [
                'category_slug' => 'cookware',
                'sku' => 'MC-CO-003',
                'slug' => 'tri-ply-stainless-steel-skillet-28cm',
                'name_en' => 'MasterClass Tri-Ply Stainless Steel Skillet (28cm)',
                'name_ar' => 'طاسة ستانلس ستيل ثلاثية الطبقات (٢٨ سم)',
                'material_en' => 'Stainless Steel',
                'material_ar' => 'ستانلس ستيل',
                'brand_en' => 'MasterClass',
                'brand_ar' => 'ماستر كلاس',
                'price' => 2490.00,
                'sale_price' => null,
                'stock' => 22,
                'rating' => 4.8,
                'review_count' => 112,
                'badge_en' => 'Chef Grade',
                'badge_ar' => 'درجة احترافية',
                'is_featured' => true,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=1000&q=85',
                'gallery' => [
                    'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=1000&q=85',
                ],
                'specs' => [
                    ['key_en' => 'Core', 'key_ar' => 'القلب الداخلي', 'val_en' => 'Encapsulated Heavy Aluminum Core', 'val_ar' => 'ألومنيوم موصل للحرارة'],
                    ['key_en' => 'Alloy', 'key_ar' => 'نوع السبيكة', 'val_en' => '18/10 Surgical Stainless Steel', 'val_ar' => 'ستانلس ستيل 18/10 طبي'],
                ],
                'description_en' => 'Triple-layer 18/10 stainless alloy with encapsulated aluminum core. Delivers instant heat distribution and high-temperature searing.',
                'description_ar' => 'سبيكة ثلاثية من صلب 18/10 المقاوم للصدأ مع قلب ألومنيوم موزع للحرارة لتحمير عالي الكفاءة بدون نقاط ساخنة.',
            ],
            [
                'category_slug' => 'cookware',
                'sku' => 'MC-CO-004',
                'slug' => 'square-ribbed-cast-iron-grill-pan-26cm',
                'name_en' => 'Square Ribbed Cast Iron Grill Pan with Spouts (26cm)',
                'name_ar' => 'طاسة شواء حديد زهر مضلعة مع فوهات سكب (٢٦ سم)',
                'material_en' => 'Cast Iron',
                'material_ar' => 'حديد زهر',
                'brand_en' => 'Ebadah Company',
                'brand_ar' => 'شركة عباده للأجهزة الكهربائية',
                'price' => 2150.00,
                'sale_price' => 1890.00,
                'stock' => 11,
                'rating' => 4.9,
                'review_count' => 95,
                'badge_en' => 'Bestseller',
                'badge_ar' => 'الأكثر مبيعاً',
                'is_featured' => false,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1527515637462-cff94eecc1ac?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1527515637462-cff94eecc1ac?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [
                    ['key_en' => 'Rib Depth', 'key_ar' => 'عمق التضليع', 'val_en' => '7mm Sear Ridges', 'val_ar' => '٧ مم لحبس العصارة'],
                ],
                'description_en' => 'Deep sear ridges elevate meats from fat runoff. Double pouring spouts on either side for drip-free fat disposal.',
                'description_ar' => 'حواف شواء عميقة لعلامات شواء مثالية وعزل الدهون. فوهتان جانبيتان لتصريف السوائل والدهون بدون انسكاب.',
            ],
            [
                'category_slug' => 'cookware',
                'sku' => 'MC-CO-005',
                'slug' => 'hand-hammered-carbon-steel-wok-34cm',
                'name_en' => 'Hand-Hammered Carbon Steel Cantonese Wok (34cm)',
                'name_ar' => 'مقلاة ووك صلب كربوني مطروقة يدوياً (٣٤ سم)',
                'material_en' => 'Carbon Steel',
                'material_ar' => 'صلب كربوني',
                'brand_en' => 'Ebadah Company',
                'brand_ar' => 'شركة عباده للأجهزة الكهربائية',
                'price' => 1850.00,
                'sale_price' => null,
                'stock' => 19,
                'rating' => 4.9,
                'review_count' => 79,
                'badge_en' => 'Authentic Wok Hei',
                'badge_ar' => 'طهي آسيوي أصيل',
                'is_featured' => false,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1514986888952-8cd320577b68?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1514986888952-8cd320577b68?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [
                    ['key_en' => 'Thickness', 'key_ar' => 'السُمك', 'val_en' => '1.8mm Hand-Hammered Steel', 'val_ar' => '١.٨ مم صلب مطروق يدوياً'],
                ],
                'description_en' => 'Heavy-gauge commercial grade carbon steel with solid beech helper handle. Rapid heat absorption produces authentic wok hei char.',
                'description_ar' => 'صلب كربوني متين بجودة تجارية مع مقبض خشب زان مريح. استجابة فائقة للحرارة لطهي سريع ونكهات تفحم أصلية.',
            ],

            // 2. Bakeware (4 Items)
            [
                'category_slug' => 'bakeware',
                'sku' => 'MC-BK-001',
                'slug' => 'silicone-pastry-macaron-baking-mat',
                'name_en' => 'Non-Stick Silicone Pastry & Macaron Baking Mat',
                'name_ar' => 'بساط خبز سيليكون غير لاصق للماكرون والمعجنات',
                'material_en' => 'Silicone',
                'material_ar' => 'سيليكون',
                'brand_en' => 'MasterClass',
                'brand_ar' => 'ماستر كلاس',
                'price' => 260.00,
                'sale_price' => 220.00,
                'stock' => 45,
                'rating' => 4.8,
                'review_count' => 161,
                'badge_en' => 'Best Value',
                'badge_ar' => 'أفضل قيمة',
                'is_featured' => false,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [
                    ['key_en' => 'Temp Range', 'key_ar' => 'نطاق الحرارة', 'val_en' => '-40°C to +250°C', 'val_ar' => 'من -٤٠ حتى +٢٥٠ درجة مئوية'],
                ],
                'description_en' => 'Fiberglass core mesh coated with food-safe silicone. Eliminates parchment paper waste and withstands temperatures from -40°C to 250°C.',
                'description_ar' => 'شبكة ألياف زجاجية مغلفة بالسيليكون الآمن غذائياً. يغنيك عن ورق الزبدة ويتحمل حرارة من -٤٠ وحتى ٢٥٠ درجة مئوية.',
            ],
            [
                'category_slug' => 'bakeware',
                'sku' => 'MC-BK-002',
                'slug' => 'fluted-stoneware-deep-pie-dish-28cm',
                'name_en' => 'Fluted Stoneware Deep Dish Quiche & Pie Pan (28cm)',
                'name_ar' => 'قالب فطائر وتارت فخاري متموج عميق (٢٨ سم)',
                'material_en' => 'Ceramic & Stoneware',
                'material_ar' => 'خزف وفخار',
                'brand_en' => 'Nordic Studio',
                'brand_ar' => 'نورديك ستوديو',
                'price' => 690.00,
                'sale_price' => 590.00,
                'stock' => 16,
                'rating' => 4.9,
                'review_count' => 63,
                'badge_en' => 'Hand-Glazed',
                'badge_ar' => 'مطلي يدوياً',
                'is_featured' => true,
                'is_atelier' => true,
                'image' => 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [
                    ['key_en' => 'Finish', 'key_ar' => 'الطلاء الخارجي', 'val_en' => 'Reactive Cream Mineral Glaze', 'val_ar' => 'طلاء معدني تفاعلي حراري'],
                ],
                'description_en' => 'Thick ceramic walls diffuse oven heat gently for crispy crusts without scorched rims. Beautiful for oven-to-table presentation.',
                'description_ar' => 'جدران فخارية سميكة توزع حرارة الفرن بلطف لخبز مقرمش ومتجانس. مثالي للتقديم المباشر من الفرن إلى المائدة.',
            ],
            [
                'category_slug' => 'bakeware',
                'sku' => 'MC-BK-003',
                'slug' => 'heavy-gauge-aluminized-steel-loaf-pan',
                'name_en' => 'Heavy-Gauge Aluminized Steel Loaf & Brioche Pan',
                'name_ar' => 'قالب خبز وتوست من الصلب المؤلمن غير اللاصق',
                'material_en' => 'Stainless Steel',
                'material_ar' => 'ستانلس ستيل',
                'brand_en' => 'MasterClass',
                'brand_ar' => 'ماستر كلاس',
                'price' => 490.00,
                'sale_price' => null,
                'stock' => 28,
                'rating' => 4.8,
                'review_count' => 84,
                'badge_en' => 'Commercial',
                'badge_ar' => 'تطبيقات تجارية',
                'is_featured' => false,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1586985289688-ca3cf47d3e6e?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1586985289688-ca3cf47d3e6e?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [],
                'description_en' => 'Corrugated surface design facilitates air circulation for quick release and beautifully browned artisanal bread loaves.',
                'description_ar' => 'سطح مموج يسهل تدفق الهواء لتحمير متساوٍ وسهولة إخراج المخبوزات وقوالب التوست.',
            ],
            [
                'category_slug' => 'bakeware',
                'sku' => 'MC-BK-004',
                'slug' => 'perforated-aluminum-baking-sheet-40x30cm',
                'name_en' => 'Commercial Perforated Aluminum Baking Sheet (40x30cm)',
                'name_ar' => 'صينية خبز ألومنيوم مثقبة للمعجنات والكرواسون',
                'material_en' => 'Stainless Steel',
                'material_ar' => 'ستانلس ستيل',
                'brand_en' => 'MasterClass',
                'brand_ar' => 'ماستر كلاس',
                'price' => 420.00,
                'sale_price' => 360.00,
                'stock' => 20,
                'rating' => 4.7,
                'review_count' => 58,
                'badge_en' => 'Sale',
                'badge_ar' => 'عرض خاص',
                'is_featured' => false,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [],
                'description_en' => 'Micro-perforated design allows bottom crust steam release for exceptionally flaky pastry bottoms and pizza crusts.',
                'description_ar' => 'ثقوب دقيقة تسمح بتصريف البخار السفلي للحصول على قاعدة مقرمشة للمعجنات والبيتزا.',
            ],

            // 3. Food Storage (4 Items)
            [
                'category_slug' => 'storage',
                'sku' => 'MC-ST-001',
                'slug' => 'anisa-borosilicate-jar-set-with-acacia-lids',
                'name_en' => 'Anisa 3-Piece Borosilicate Jar Set with Acacia Lids',
                'name_ar' => 'طقم ٣ برطمانات زجاج بوروسيليكات مع أغطية أكاسيا',
                'material_en' => 'Borosilicate Glass',
                'material_ar' => 'زجاج بوروسيليكات',
                'brand_en' => 'Anisa',
                'brand_ar' => 'أنيسة',
                'price' => 1099.00,
                'sale_price' => 949.00,
                'stock' => 34,
                'rating' => 4.9,
                'review_count' => 88,
                'badge_en' => 'Bestseller',
                'badge_ar' => 'الأكثر مبيعاً',
                'is_featured' => true,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1574634534894-89d7576c8259?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1574634534894-89d7576c8259?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [
                    ['key_en' => 'Sizes', 'key_ar' => 'الأحجام', 'val_en' => '500ml, 1000ml, 1800ml', 'val_ar' => '٥٠٠ مل، ١٠٠٠ مل، ١٨٠٠ مل'],
                ],
                'description_en' => 'Airtight silicone gasket seals with natural acacia wood lids. High thermal shock-resistant borosilicate for grains, coffee, and spices.',
                'description_ar' => 'حلقات سيليكون محكمة الإغلاق مع أغطية من خشب الأكاسيا الطبيعي. زجاج بوروسيليكات مقاوم للصدمات الحرارية للحبوب والقهوة والتوابل.',
            ],
            [
                'category_slug' => 'storage',
                'sku' => 'MC-ST-002',
                'slug' => 'stackable-acrylic-pantry-dry-food-dispensers',
                'name_en' => 'Stackable Acrylic Pantry Dry Food Dispensers (Set of 4)',
                'name_ar' => 'طقم ٤ علب تخزين وحفظ أطعمة شفافة قابلة للتكديس',
                'material_en' => 'Plastic & Acrylic',
                'material_ar' => 'بلاستيك وأكريليك',
                'brand_en' => 'Anisa',
                'brand_ar' => 'أنيسة',
                'price' => 940.00,
                'sale_price' => 799.00,
                'stock' => 25,
                'rating' => 4.8,
                'review_count' => 104,
                'badge_en' => 'Pantry Pack',
                'badge_ar' => 'طقم المؤن',
                'is_featured' => false,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [],
                'description_en' => 'BPA-free crystal clear acrylic containers with one-touch latch lock lids. Stackable modular design maximizes pantry shelf real estate.',
                'description_ar' => 'علب أكريليك شفافة خالية من مادة BPA مع أقفال إغلاق محكمة بلمسة واحدة. تصميم معياري لتوفير مساحة أرفف المؤن.',
            ],
            [
                'category_slug' => 'storage',
                'sku' => 'MC-ST-003',
                'slug' => 'precision-drip-free-stainless-glass-oil-cruet',
                'name_en' => 'Precision Drip-Free Stainless & Glass Oil Cruet (500ml)',
                'name_ar' => 'إبريق زجاجي مع غطاء ستانلس لصب الزيت بدون تنقيط (٥٠٠ مل)',
                'material_en' => 'Borosilicate Glass',
                'material_ar' => 'زجاج بوروسيليكات',
                'brand_en' => 'Ebadah Company',
                'brand_ar' => 'شركة عباده للأجهزة الكهربائية',
                'price' => 360.00,
                'sale_price' => null,
                'stock' => 40,
                'rating' => 4.9,
                'review_count' => 118,
                'badge_en' => 'Kitchen Favorite',
                'badge_ar' => 'المفضل لدى الطهاة',
                'is_featured' => false,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [],
                'description_en' => 'Gravity-lid opens automatically upon tilting. UV-tinted borosilicate body protects olive oil freshness from oxidation.',
                'description_ar' => 'غطاء ذكي يفتح تلقائياً عند الإمالة. زجاج عازل يحمي زيت الزيتون والخل من التأكسد والضوء.',
            ],
            [
                'category_slug' => 'storage',
                'sku' => 'MC-ST-004',
                'slug' => 'leakproof-stainless-steel-dual-bento-box',
                'name_en' => 'Leakproof Stainless Steel Dual-Compartment Bento Box',
                'name_ar' => 'لانش بوكس ستانلس ستيل محكم الإغلاق مزدوج التقسيم',
                'material_en' => 'Stainless Steel',
                'material_ar' => 'ستانلس ستيل',
                'brand_en' => 'MasterClass',
                'brand_ar' => 'ماستر كلاس',
                'price' => 580.00,
                'sale_price' => 490.00,
                'stock' => 30,
                'rating' => 4.8,
                'review_count' => 73,
                'badge_en' => 'Eco-Friendly',
                'badge_ar' => 'صديق للبيئة',
                'is_featured' => false,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1543339308-43e59d6b73a6?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1543339308-43e59d6b73a6?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [],
                'description_en' => 'Food-grade 304 stainless base with silicone leakproof divider clips. Dishwasher and oven safe (without lid).',
                'description_ar' => 'قاعدة ستانلس ستيل غذائي 304 مع فواصل سيليكون مانعة للتسرب تماماً. آمنة في غسالة الأطباق.',
            ],

            // 4. Tools & Utensils (5 Items)
            [
                'category_slug' => 'utensils',
                'sku' => 'MC-UT-001',
                'slug' => 'stainless-steel-deep-soup-ladle',
                'name_en' => 'Stainless Steel Deep Soup Ladle',
                'name_ar' => 'مغرفة شوربة عميقة من الستانلس ستيل',
                'material_en' => 'Stainless Steel',
                'material_ar' => 'ستانلس ستيل',
                'brand_en' => 'MasterClass',
                'brand_ar' => 'ماستر كلاس',
                'price' => 175.00,
                'sale_price' => null,
                'stock' => 50,
                'rating' => 4.8,
                'review_count' => 94,
                'badge_en' => 'Daily Essential',
                'badge_ar' => 'أساسي يومياً',
                'is_featured' => false,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1590794056226-79ef3a8147e1?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1590794056226-79ef3a8147e1?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [],
                'description_en' => 'Ergonomic 304 food-grade stainless steel ladle with stay-cool heat-resistant handle and hanging loop. Ideal for hot soups, gravies, and stews.',
                'description_ar' => 'مغرفة مريحة مصنوعة من صلب 304 المقاوم للصدأ والمطابق للمواصفات الغذائية مع مقبض عازل للحرارة وحلقة تعليق. مثالية للحساء والصلصات الساخنة.',
            ],
            [
                'category_slug' => 'utensils',
                'sku' => 'MC-UT-002',
                'slug' => 'bamboo-rectangular-cutting-board',
                'name_en' => 'Bamboo Rectangular Cutting Board',
                'name_ar' => 'لوح تقطيع مستطيل من الخيزران الطبيعي',
                'material_en' => 'Bamboo & Wood',
                'material_ar' => 'خشب وخيزران',
                'brand_en' => 'Ebadah Company',
                'brand_ar' => 'شركة عباده للأجهزة الكهربائية',
                'price' => 149.00,
                'sale_price' => null,
                'stock' => 60,
                'rating' => 4.9,
                'review_count' => 142,
                'badge_en' => 'Top Pick',
                'badge_ar' => 'اختيار مميز',
                'is_featured' => true,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1588854337236-6889d631faa8?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1588854337236-6889d631faa8?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [],
                'description_en' => 'Organic antimicrobial bamboo chopping surface with perimeter juice groove and side thumb grip handles (38×26cm).',
                'description_ar' => 'سطح تقطيع من خيزران عضوي مضاد للبكتيريا مزود بمجرى جانبي للسوائل ومقابض أصابع مريحة (٣٨×٢٦ سم).',
            ],
            [
                'category_slug' => 'utensils',
                'sku' => 'MC-UT-003',
                'slug' => 'teak-wood-kitchen-utensil-set-6-pieces',
                'name_en' => 'Teak Wood Kitchen Utensil Set (6 Handcrafted Pieces)',
                'name_ar' => 'طقم أدوات مطبخ من خشب التيك الحرفي (٦ قطع)',
                'material_en' => 'Bamboo & Wood',
                'material_ar' => 'خشب وخيزران',
                'brand_en' => 'Ebadah Company',
                'brand_ar' => 'شركة عباده للأجهزة الكهربائية',
                'price' => 790.00,
                'sale_price' => 690.00,
                'stock' => 24,
                'rating' => 4.9,
                'review_count' => 130,
                'badge_en' => 'Artisan Carved',
                'badge_ar' => 'منحوت يدوياً',
                'is_featured' => false,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [],
                'description_en' => 'Carved from single pieces of natural teak hardwood. Gentle on non-stick surfaces, non-scratch, and naturally oil-rich.',
                'description_ar' => 'منحوتة من قطع كاملة من خشب التيك الصلب. لطيفة على الأواني غير اللاصقة، خالية من الخدوش وغنية بالزيوت الطبيعية.',
            ],
            [
                'category_slug' => 'utensils',
                'sku' => 'MC-UT-004',
                'slug' => 'vg10-damascus-steel-santoku-knife-18cm',
                'name_en' => 'VG-10 Damascus Steel Santoku Chef Knife (18cm)',
                'name_ar' => 'سكين سانتوكو صلب دمشقي ٦٧ طبقة بمقبض جوز (١٨ سم)',
                'material_en' => 'Stainless Steel',
                'material_ar' => 'ستانلس ستيل',
                'brand_en' => 'Ebadah Company',
                'brand_ar' => 'شركة عباده للأجهزة الكهربائية',
                'price' => 2650.00,
                'sale_price' => 2350.00,
                'stock' => 8,
                'rating' => 5.0,
                'review_count' => 67,
                'badge_en' => 'Master Blade',
                'badge_ar' => 'نصل احترافي',
                'is_featured' => true,
                'is_atelier' => true,
                'image' => 'https://images.unsplash.com/photo-1593618998160-e34014e67546?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1593618998160-e34014e67546?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [
                    ['key_en' => 'Blade Layers', 'key_ar' => 'طبقات النصل', 'val_en' => '67 Layers Hammered Damascus', 'val_ar' => '٦٧ طبقة صلب دمشقي مطروق'],
                    ['key_en' => 'Core Steel', 'key_ar' => 'صلب القلب', 'val_en' => 'Japanese VG-10 Core (60±2 HRC)', 'val_ar' => 'صلب ياباني VG-10 فائق الصلادة'],
                ],
                'description_en' => '67-layer hammered Damascus blade with high-carbon VG-10 core. Finished with ergonomic stabilized walnut bolster handle.',
                'description_ar' => 'نصل دمشقي مطروق ٦٧ طبقة مع قلب VG-10 فائق الحدة. مقبض من خشب الجوز المعالج لتحكم استثنائي وتوازن مثالي.',
            ],
            [
                'category_slug' => 'utensils',
                'sku' => 'MC-UT-005',
                'slug' => 'heavy-stainless-measuring-spoons-set',
                'name_en' => 'Heavy Stainless Steel Nesting Measuring Spoons Set',
                'name_ar' => 'طقم ملاعق معيارية متداخلة من الستانلس ستيل الثقيل',
                'material_en' => 'Stainless Steel',
                'material_ar' => 'ستانلس ستيل',
                'brand_en' => 'MasterClass',
                'brand_ar' => 'ماستر كلاس',
                'price' => 290.00,
                'sale_price' => null,
                'stock' => 45,
                'rating' => 4.8,
                'review_count' => 91,
                'badge_en' => 'Precision',
                'badge_ar' => 'معياري',
                'is_featured' => false,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [],
                'description_en' => 'Deep cupped engraved metric and imperial measures with removable D-ring clasp. Never fades or bends.',
                'description_ar' => 'ملاعق معيارية محفورة بالمليمتر والملعقة مع حلقة قفل قابلة للفك. مقاومة للالتواء ولا تفقد علاماتها مع الغسيل.',
            ],

            // 5. Kitchen Organising (3 Items)
            [
                'category_slug' => 'organising',
                'sku' => 'MC-OR-001',
                'slug' => 'marvel-baker-appliance-stand',
                'name_en' => 'Marvel Cross-Functional Kitchen Baker & Appliance Stand',
                'name_ar' => 'وحدة تنظيم وتخزين الأجهزة وأدوات الخَبز من مارفل',
                'material_en' => 'Stainless Steel',
                'material_ar' => 'ستانلس ستيل',
                'brand_en' => 'Marvel',
                'brand_ar' => 'مارفل',
                'price' => 8199.00,
                'sale_price' => null,
                'stock' => 5,
                'rating' => 4.8,
                'review_count' => 31,
                'badge_en' => 'Furniture Grade',
                'badge_ar' => 'أثاث فاخر',
                'is_featured' => true,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [],
                'description_en' => 'Heavy industrial steel frame with solid rustic walnut shelving. Features microwave dock, 6 utensil hooks, and spice basket rack.',
                'description_ar' => 'هيكل صلب صناعي متين مع أرفف من خشب الجوز الريفي. يضم منصة للميكروويف، ٦ خطافات للملاعق، وسلة جانبية للتوابل.',
            ],
            [
                'category_slug' => 'organising',
                'sku' => 'MC-OR-002',
                'slug' => 'morus-kitchen-hanging-prep-waste-bin-9l',
                'name_en' => 'Morus Kitchen Hanging Waste & Prep Bin (9L)',
                'name_ar' => 'صندوق نفايات وتحضير معلق للمطبخ من موروس (٩ لتر)',
                'material_en' => 'Plastic & Acrylic',
                'material_ar' => 'بلاستيك وأكريليك',
                'brand_en' => 'Morus',
                'brand_ar' => 'موروس',
                'price' => 119.00,
                'sale_price' => null,
                'stock' => 50,
                'rating' => 4.7,
                'review_count' => 65,
                'badge_en' => 'Best Value',
                'badge_ar' => 'أفضل قيمة',
                'is_featured' => false,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [],
                'description_en' => 'Cabinet door hanging prep bin with dual-action slide top lid. Keep prep surfaces clear while chopping vegetables and gathering peelings.',
                'description_ar' => 'سلة تعليق على أبواب الخزائن مع غطاء انزلاقي ثنائي الحركة. تحافظ على نظافة أسطح التحضير أثناء تقطيع الخضروات وجمع القشور.',
            ],
            [
                'category_slug' => 'organising',
                'sku' => 'MC-OR-003',
                'slug' => 'expandable-3-tier-bamboo-steel-spice-rack',
                'name_en' => 'Expandable 3-Tier Bamboo & Steel Countertop Spice Rack',
                'name_ar' => 'رف توابل مدرج قابل للتمدد من الخيزران والصلب',
                'material_en' => 'Bamboo & Wood',
                'material_ar' => 'خشب وخيزران',
                'brand_en' => 'Ebadah Company',
                'brand_ar' => 'شركة عباده للأجهزة الكهربائية',
                'price' => 590.00,
                'sale_price' => 499.00,
                'stock' => 32,
                'rating' => 4.9,
                'review_count' => 92,
                'badge_en' => 'Expandable',
                'badge_ar' => 'قابل للتمدد',
                'is_featured' => false,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [],
                'description_en' => 'Step-tiered visibility for up to 24 standard spice jars. Expands from 30cm to 55cm to fit varying kitchen cupboard dimensions.',
                'description_ar' => 'تصميم مدرج يتيح رؤية واضحة لأكثر من ٢٤ برطمان توابل. يتمدد من ٣٠ إلى ٥٥ سم ليلائم مختلف مساحات الخزائن.',
            ],

            // 6. Dish Washing & Accessories (3 Items)
            [
                'category_slug' => 'cleaning',
                'sku' => 'MC-CL-001',
                'slug' => 'stainless-sink-sponge-caddy-drip-tray',
                'name_en' => 'Stainless Sink Sponge Caddy with Removable Drip Tray',
                'name_ar' => 'حامل إسفنج وأدوات الحوض من الستانلس ستيل مع صينية تنقيط',
                'material_en' => 'Stainless Steel',
                'material_ar' => 'ستانلس ستيل',
                'brand_en' => 'Morus',
                'brand_ar' => 'موروس',
                'price' => 380.00,
                'sale_price' => null,
                'stock' => 28,
                'rating' => 4.7,
                'review_count' => 81,
                'badge_en' => 'Rust-Proof',
                'badge_ar' => 'مقاوم للصدأ',
                'is_featured' => false,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [],
                'description_en' => 'Brushed 304 stainless steel sink organizer with slanted silicone drain spout that routes water directly into the basin.',
                'description_ar' => 'منظم حوض من صلب 304 المصقول المقاوم للصدأ مزود بمزراب سيليكون مائل يوجه المياه مباشرة لداخل الحوض.',
            ],
            [
                'category_slug' => 'cleaning',
                'sku' => 'MC-CL-002',
                'slug' => 'silicone-bottle-decanter-cleaning-brush',
                'name_en' => 'Long-Reach Flexible Silicone Bottle & Decanter Brush',
                'name_ar' => 'فرشاة سيليكون مرنة طويلة لتنظيف الزجاجات والأباريق',
                'material_en' => 'Silicone',
                'material_ar' => 'سيليكون',
                'brand_en' => 'MasterClass',
                'brand_ar' => 'ماستر كلاس',
                'price' => 195.00,
                'sale_price' => 165.00,
                'stock' => 42,
                'rating' => 4.8,
                'review_count' => 99,
                'badge_en' => 'Scratch-Free',
                'badge_ar' => 'خالية من الخدوش',
                'is_featured' => false,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [],
                'description_en' => 'Non-porous silicone bristles reach narrow carafe bases without absorbing foul odors or scratching delicate glassware.',
                'description_ar' => 'شعيرات سيليكون غير مسامية تصل إلى قيعان الأباريق الضيقة دون امتصاص الروائح ودون خدش الأواني الزجاجية الحساسة.',
            ],
            [
                'category_slug' => 'cleaning',
                'sku' => 'MC-CL-003',
                'slug' => 'quick-dry-diatomite-dish-drying-mat',
                'name_en' => 'Fast-Drying Diatomaceous Earth Mineral Dish Drying Mat',
                'name_ar' => 'بساط تجفيف أطباق فائق الامتصاص وسريع الجفاف',
                'material_en' => 'Ceramic & Stoneware',
                'material_ar' => 'خزف وسيراميك',
                'brand_en' => 'Ebadah Company',
                'brand_ar' => 'شركة عباده للأجهزة الكهربائية',
                'price' => 480.00,
                'sale_price' => null,
                'stock' => 33,
                'rating' => 4.9,
                'review_count' => 114,
                'badge_en' => 'Ultra Absorbent',
                'badge_ar' => 'فائق الامتصاص',
                'is_featured' => true,
                'is_atelier' => false,
                'image' => 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=1000&q=85',
                'gallery' => ['https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=1000&q=85'],
                'specs' => [],
                'description_en' => 'Natural porous mineral board evaporates moisture instantly, preventing countertop puddles and mildew formation.',
                'description_ar' => 'لوح معدني طبيعي مسامي يبخر الرطوبة في ثوانٍ معدودة، مانعاً تجمع المياه وتكون العفن على أسطح المطبخ.',
            ],
        ];

        $productModels = [];
        foreach ($productsData as $p) {
            $catSlug = $p['category_slug'];
            unset($p['category_slug']);
            $p['category_id'] = $categoryModels[$catSlug]->id ?? null;
            $productModels[] = Product::updateOrCreate(['sku' => $p['sku']], $p);
        }

        // 6. Deals
        $deal1 = Deal::updateOrCreate(
            ['title_en' => 'Foundry Heritage Week'],
            [
                'title_ar' => 'أسبوع العراقة والحرفية الفرنسية',
                'badge_en' => 'Limited Release',
                'badge_ar' => 'إصدار محدود',
                'description_en' => 'Special 10% privilege on all handcrafted cast iron cookware and Damascus cutlery.',
                'description_ar' => 'خصم خاص ١٠٪ على كافة أواني الحديد الزهر الفرنسية والسكاكين الدمشقية المصنوعة يدوياً.',
                'discount_type' => 'percentage',
                'discount_value' => 10.00,
                'starts_at' => now()->subDays(2),
                'ends_at' => now()->addDays(5),
                'is_active' => true,
            ]
        );

        if (!empty($productModels)) {
            $deal1->products()->sync([$productModels[0]->id, $productModels[1]->id, $productModels[13]->id]);
        }

        $deal2 = Deal::updateOrCreate(
            ['title_en' => 'Culinary Organization Suite'],
            [
                'title_ar' => 'باقة تنظيم وتجديد المطبخ',
                'badge_en' => 'Bundle & Save',
                'badge_ar' => 'وفر مع الباقة',
                'description_en' => 'Receive 15% off when equipping your pantry with Borosilicate glass sets & baker stands.',
                'description_ar' => 'احصل على خصم ١٥٪ عند تجهيز أرفف المؤن بأطقم البرطمانات الزجاجية ووحدات تنظيم الأجهزة.',
                'discount_type' => 'percentage',
                'discount_value' => 15.00,
                'starts_at' => now()->subDay(),
                'ends_at' => now()->addDays(10),
                'is_active' => true,
            ]
        );

        if (count($productModels) > 15) {
            $deal2->products()->sync([$productModels[9]->id, $productModels[14]->id]);
        }

        // 7. Promotions
        Promotion::updateOrCreate(
            ['code' => 'EBADAH10'],
            [
                'title_en' => 'Welcome to Ebadah Company',
                'title_ar' => 'مرحباً بك في شركة عباده للأجهزة الكهربائية',
                'subtitle_en' => 'Enjoy 10% privilege on your first heirloom kitchenware order.',
                'subtitle_ar' => 'استمتع بخصم ترحيبي ١٠٪ على أول طلب لك من أوانينا الفاخرة.',
                'discount_percent' => 10,
                'target_url' => '/products',
                'starts_at' => now()->subMonths(1),
                'ends_at' => now()->addYear(),
                'is_active' => true,
            ]
        );

        Promotion::updateOrCreate(
            ['code' => 'CAIROEXPRESS'],
            [
                'title_en' => 'Complimentary Express Dispatch in Egypt',
                'title_ar' => 'شحن سريع مجاني لكافة محافظات مصر',
                'subtitle_en' => 'On all orders exceeding EGP 1,000 across Greater Cairo, Alexandria & Governorates.',
                'subtitle_ar' => 'على كافة الطلبات التي تتجاوز قيمتها ١,٠٠٠ جنيه داخل القاهرة الكبرى والإسكندرية والمحافظات.',
                'discount_percent' => 0,
                'target_url' => '/products',
                'starts_at' => now()->subMonths(1),
                'ends_at' => now()->addYear(),
                'is_active' => true,
            ]
        );

        // 8. Sample Customer Orders for Dashboard KPIs
        $order1 = Order::updateOrCreate(
            ['order_number' => 'MC-2026-8801'],
            [
                'user_id' => $customer->id,
                'customer_name' => 'Tarek El-Gammal',
                'customer_email' => 'tarek@example.com',
                'customer_phone' => '+201012345678',
                'shipping_address' => 'Villa 14, Palm Hills Compound, 6th of October',
                'city' => '6th of October',
                'governorate' => 'Giza',
                'subtotal' => 6900.00,
                'discount' => 690.00,
                'shipping_fee' => 0.00,
                'total' => 6210.00,
                'payment_method' => 'card',
                'payment_status' => 'paid',
                'status' => 'processing',
                'notes' => 'Please call recipient before delivery.',
                'created_at' => now()->subHours(3),
            ]
        );

        OrderItem::updateOrCreate(
            ['order_id' => $order1->id, 'product_name_en' => 'Heritage Cast Iron Dutch Oven (28cm / 5.5L)'],
            [
                'product_id' => $productModels[0]->id ?? null,
                'product_name_ar' => 'حلة حديد زهر فرنسية كلاسيكية (٢٨ سم / ٥.٥ لتر)',
                'sku' => 'MC-CO-001',
                'price' => 4250.00,
                'quantity' => 1,
                'subtotal' => 4250.00,
                'image' => $productModels[0]->image ?? null,
            ]
        );

        OrderItem::updateOrCreate(
            ['order_id' => $order1->id, 'product_name_en' => 'VG-10 Damascus Steel Santoku Chef Knife (18cm)'],
            [
                'product_id' => $productModels[13]->id ?? null,
                'product_name_ar' => 'سكين سانتوكو صلب دمشقي ٦٧ طبقة بمقبض جوز (١٨ سم)',
                'sku' => 'MC-UT-004',
                'price' => 2650.00,
                'quantity' => 1,
                'subtotal' => 2650.00,
                'image' => $productModels[13]->image ?? null,
            ]
        );

        $order2 = Order::updateOrCreate(
            ['order_number' => 'MC-2026-8802'],
            [
                'user_id' => null,
                'customer_name' => 'Nourhan Mansour',
                'customer_email' => 'nourhan@gmail.com',
                'customer_phone' => '+201287654321',
                'shipping_address' => '24 Degla St, Maadi',
                'city' => 'Cairo',
                'governorate' => 'Cairo',
                'subtotal' => 2490.00,
                'discount' => 0.00,
                'shipping_fee' => 0.00,
                'total' => 2490.00,
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'status' => 'shipped',
                'notes' => 'Ring apartment 4B',
                'created_at' => now()->subDay(),
            ]
        );

        OrderItem::updateOrCreate(
            ['order_id' => $order2->id, 'product_name_en' => 'MasterClass Tri-Ply Stainless Steel Skillet (28cm)'],
            [
                'product_id' => $productModels[2]->id ?? null,
                'product_name_ar' => 'طاسة ستانلس ستيل ثلاثية الطبقات (٢٨ سم)',
                'sku' => 'MC-CO-003',
                'price' => 2490.00,
                'quantity' => 1,
                'subtotal' => 2490.00,
                'image' => $productModels[2]->image ?? null,
            ]
        );

        // 9. Notifications for Admin Center
        AppNotification::updateOrCreate(
            ['title_en' => 'New Order #MC-2026-8801 Placed'],
            [
                'title_ar' => 'طلب شراء جديد #MC-2026-8801',
                'type' => 'new_order',
                'message_en' => 'Customer Tarek El-Gammal placed an order for EGP 6,210.00 (Visa/Mastercard).',
                'message_ar' => 'قام العميل طارق الجمال بطلب شراء بقيمة ٦,٢١٠ جنيه (دفع ببطاقة بنكية).',
                'link' => '/admin/orders/' . $order1->id,
                'is_read' => false,
            ]
        );

        AppNotification::updateOrCreate(
            ['title_en' => 'Low Stock Warning: French Dutch Oven'],
            [
                'title_ar' => 'تنبيه مخزون منخفض: حلة حديد زهر فرنسية',
                'type' => 'low_stock',
                'message_en' => 'Heritage Cast Iron Dutch Oven (28cm) has 14 units remaining in inventory.',
                'message_ar' => 'تبقى ١٤ قطعة فقط في المخزن من حلة الحديد الزهر الفرنسية الكلاسيكية.',
                'link' => '/admin/products',
                'is_read' => false,
            ]
        );

        AppNotification::updateOrCreate(
            ['title_en' => 'Flash Deal Expiring in 48 Hours'],
            [
                'title_ar' => 'عرض العراقة الفرنسية ينتهي خلال ٤٨ ساعة',
                'type' => 'deal_expiring',
                'message_en' => 'Foundry Heritage Week promotion discount is scheduled to conclude soon.',
                'message_ar' => 'من المقرر انتهاء خصم أسبوع العراقة والحرفية الفرنسية قريباً.',
                'link' => '/admin/deals',
                'is_read' => true,
                'read_at' => now()->subHours(6),
            ]
        );

        // 10. Customer Reviews & Ratings
        $customer2 = User::firstOrCreate(
            ['email' => 'layla.mansour@gmail.com'],
            [
                'name' => 'Layla Mansour',
                'password' => Hash::make('password123'),
                'phone' => '+201098765432',
                'address' => 'Zamalek, Cairo',
                'city' => 'Cairo',
                'email_verified_at' => now(),
            ]
        );
        $customer2->assignRole('customer');

        $customer3 = User::firstOrCreate(
            ['email' => 'karim.fahmy@gmail.com'],
            [
                'name' => 'Karim Fahmy',
                'password' => Hash::make('password123'),
                'phone' => '+201112233445',
                'address' => 'New Cairo, 5th Settlement',
                'city' => 'Cairo',
                'email_verified_at' => now(),
            ]
        );
        $customer3->assignRole('customer');

        $customer4 = User::firstOrCreate(
            ['email' => 'nour.eldin@gmail.com'],
            [
                'name' => 'Nour El-Din',
                'password' => Hash::make('password123'),
                'phone' => '+201223344556',
                'address' => 'Mohandessin, Giza',
                'city' => 'Giza',
                'email_verified_at' => now(),
            ]
        );
        $customer4->assignRole('customer');

        // Seed Reviews on first few products
        if (!empty($productModels[0])) {
            \App\Models\ProductReview::updateOrCreate(
                ['user_id' => $customer->id, 'product_id' => $productModels[0]->id],
                [
                    'order_id' => $order1->id,
                    'rating' => 5,
                    'title' => 'Exceptional balance and sharpness',
                    'comment' => 'This is without question the finest chef knife I have ever owned. The Japanese VG-10 steel holds an incredible edge and makes kitchen prep a genuine pleasure.',
                    'is_verified_purchase' => true,
                    'created_at' => now()->subDays(12),
                ]
            );

            \App\Models\ProductReview::updateOrCreate(
                ['user_id' => $customer2->id, 'product_id' => $productModels[0]->id],
                [
                    'rating' => 5,
                    'title' => 'جودة لا تضاهى وتصميم فاخر جداً',
                    'comment' => 'السكين مريح جداً في اليد وتوازنه مثالي. الشفرة دمشقية حادة للغاية وسريعة في التقطيع الدقيق. تغليف ممتاز وتوصيل سريع.',
                    'is_verified_purchase' => true,
                    'created_at' => now()->subDays(5),
                ]
            );

            \App\Models\ProductReview::updateOrCreate(
                ['user_id' => $customer3->id, 'product_id' => $productModels[0]->id],
                [
                    'rating' => 4,
                    'title' => 'Very satisfied with the build quality',
                    'comment' => 'Solid construction and beautiful pakkawood handle. Highly recommended for culinary enthusiasts.',
                    'is_verified_purchase' => false,
                    'created_at' => now()->subDays(2),
                ]
            );
        }

        if (!empty($productModels[1])) {
            \App\Models\ProductReview::updateOrCreate(
                ['user_id' => $customer->id, 'product_id' => $productModels[1]->id],
                [
                    'order_id' => $order1->id,
                    'rating' => 5,
                    'title' => 'أفضل حلة حديد زهر للطهي البطيء',
                    'comment' => 'توزيع الحرارة منتظم للغاية والطلاء المينا ممتاز ولا يلتصق به الطعام. جودة عالمية تنافس الماركات الفرنسية الشهيرة.',
                    'is_verified_purchase' => true,
                    'created_at' => now()->subDays(8),
                ]
            );

            \App\Models\ProductReview::updateOrCreate(
                ['user_id' => $customer4->id, 'product_id' => $productModels[1]->id],
                [
                    'rating' => 5,
                    'title' => 'Heirloom quality piece',
                    'comment' => 'Heavy, robust and retains heat for hours. Perfect for sourdough bread baking and slow braised stews.',
                    'is_verified_purchase' => false,
                    'created_at' => now()->subDays(3),
                ]
            );
        }

        // Recalculate all products ratings
        foreach ($productModels as $p) {
            $p->recalculateRating();
        }
    }
}
