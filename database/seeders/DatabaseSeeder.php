<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Roles & Permissions (Spatie)
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $customerRole = Role::firstOrCreate(['name' => 'customer']);

        // 2. Super Administrator User (owner) & Regular Administrator User (admin)
        $owner = User::firstOrCreate(
            ['email' => 'owner@ebadah.com'],
            [
                'name' => 'Ebadah Owner',
                'username' => 'owner',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        $owner->update(['username' => 'owner']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@ebadah.com'],
            [
                'name' => 'Ebadah Administrator',
                'username' => 'admin',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        $customer = User::firstOrCreate(
            ['email' => 'customer@ebadah.com'],
            [
                'name' => 'Ebadah Customer',
                'username' => 'customer',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        $customer->update(['username' => 'customer']);

        $admin->update(['username' => 'admin']);

        $owner->syncRoles([$adminRole]);
        $admin->syncRoles([$superAdminRole]);

        // 3. Categories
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

        foreach ($categoriesData as $c) {
            Category::updateOrCreate(['slug' => $c['slug']], $c);
        }

        // 4. Products (5 Curated Items)
        $cookware = Category::where('slug', 'cookware')->first();
        $utensils = Category::where('slug', 'utensils')->first();
        $bakeware = Category::where('slug', 'bakeware')->first();
        $storage = Category::where('slug', 'storage')->first();
        $organising = Category::where('slug', 'organising')->first();

        $productsData = [
            [
                'category_id' => $cookware?->id,
                'slug' => 'enameled-cast-iron-dutch-oven-5-5qt',
                'name_en' => 'Signature Enameled Cast Iron Dutch Oven (5.5 Qt)',
                'name_ar' => 'حلة طهي بيضاوية حديد زهر مطلي بالمينا (5.5 لتر)',
                'description_en' => 'Hand-crafted with premium cast iron and shock-resistant enamel. Superior heat retention and moisture-locking lid engineered for slow-cooked stews, artisan sourdough, and tender roasts.',
                'description_ar' => 'صُنعت يدوياً بأعلى معايير الجودة من الحديد الزهر الفاخر والمينا المقاومة للحرارة العالية. احتباس حراري فائق وغطاء محكم لحفظ السوائل والنكهات للطواجن والمخبوزات واللحوم.',
                'purchase_price' => 2800.00,
                'sale_price' => 3850.00,
                'material_en' => 'Enameled Cast Iron',
                'material_ar' => 'حديد زهر مطلي بالمينا',
                'brand_en' => 'Maison Culinaria',
                'brand_ar' => 'ميزون كوليناريا',
                'badge_en' => 'Best Seller',
                'badge_ar' => 'الأكثر مبيعاً',
                'image' => 'https://images.unsplash.com/photo-1584990347449-397262078eb1?auto=format&fit=crop&w=800&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1584990347449-397262078eb1?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=800&q=80',
                ],
                'specs' => [
                    'Capacity' => '5.5 Liters / 5.8 Qt',
                    'Induction Safe' => 'Yes',
                    'Oven Safe' => 'Up to 260°C / 500°F',
                    'Warranty' => 'Lifetime Warranty',
                ],
                'stock' => 18,
                'rating' => 0.0,
                'review_count' => 42,
                'is_featured' => true,
                'is_atelier' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $utensils?->id,
                'slug' => 'damascus-steel-artisan-chef-knife-8-inch',
                'name_en' => '67-Layer Damascus Steel Artisan Chef Knife (8")',
                'name_ar' => 'سكين شيف ياباني صلب دمشقي ٦٧ طبقة (8 بوصة)',
                'description_en' => 'Forged with high-carbon VG-10 Japanese core steel wrapped in 67 layers of Damascus steel. Ultra-sharp 15-degree double-bevel edge with ergonomic pakkawood handle for razor-sharp precision.',
                'description_ar' => 'مصنوع يدوياً بقلب من صلب VG-10 الياباني محاط بـ ٦٧ طبقة من الصلب الدمشقي المقاوم للصدأ. شفرة حادة للغاية بزاوية 15 درجة ومقبض مريح من خشب الباكا لتوازن ودقة استثنائية.',
                'purchase_price' => 1200.00,
                'sale_price' => 1850.00,
                'material_en' => 'VG-10 Damascus Steel & Pakkawood',
                'material_ar' => 'صلب دمشقي VG-10 وخشب الباكا',
                'brand_en' => 'Kurogane Craft',
                'brand_ar' => 'كوروجاني كرافت',
                'badge_en' => 'Artisan',
                'badge_ar' => 'حرفي',
                'image' => 'https://images.unsplash.com/photo-1593618998160-e34014e67546?auto=format&fit=crop&w=800&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1593618998160-e34014e67546?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1588854337236-6889d631faa8?auto=format&fit=crop&w=800&q=80',
                ],
                'specs' => [
                    'Blade Length' => '8 Inches / 20 cm',
                    'Steel Hardness' => '60±2 HRC',
                    'Handle' => 'Ergonomic Pakkawood',
                    'Bevel' => '15° Double Edge',
                ],
                'stock' => 25,
                'rating' => 0.0,
                'review_count' => 38,
                'is_featured' => true,
                'is_atelier' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $bakeware?->id,
                'slug' => 'french-fluted-ceramic-tart-quiche-dish',
                'name_en' => 'French Fluted Ceramic Tart & Quiche Baking Dish',
                'name_ar' => 'طبق خَبز تارت وفطائر سيراميك فرنسي مموج',
                'description_en' => 'High-fired stoneware with scratch-resistant glaze that distributes heat evenly for golden, crispy crusts. Safe for oven, microwave, freezer, and effortless dishwasher cleaning.',
                'description_ar' => 'فخار حجري عالي الحرق بطبقة طلاء زجاجية مقاومة للخدش تضمن توزيعاً مثالياً للحرارة لقرمشة متساوية. آمن في الفرن والمايكرويف وغسالة الأطباق.',
                'purchase_price' => 550.00,
                'sale_price' => 890.00,
                'material_en' => 'High-Fired Ceramic Stoneware',
                'material_ar' => 'سيراميك وفخار حجري نقي',
                'brand_en' => 'Atelier Provence',
                'brand_ar' => 'أتيليه بروفانس',
                'badge_en' => 'Heirloom',
                'badge_ar' => 'عريق',
                'image' => 'https://images.unsplash.com/photo-1590794056226-79ef3a8147e1?auto=format&fit=crop&w=800&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1590794056226-79ef3a8147e1?auto=format&fit=crop&w=800&q=80',
                ],
                'specs' => [
                    'Diameter' => '28 cm / 11 Inches',
                    'Depth' => '4.5 cm',
                    'Heat Resistance' => 'Up to 250°C',
                    'Coating' => 'Non-toxic Glaze',
                ],
                'stock' => 14,
                'rating' => 0.0,
                'review_count' => 19,
                'is_featured' => true,
                'is_atelier' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $storage?->id,
                'slug' => 'airtight-borosilicate-glass-canister-set-4-piece',
                'name_en' => 'Airtight Borosilicate Glass Canister Set (4-Piece)',
                'name_ar' => 'طقم برطمانات زجاج بوروسيليكات محكمة بأغطية أكاسيا (٤ قطع)',
                'description_en' => 'Ultra-clear borosilicate glass containers with food-grade silicone seals and natural acacia wood lids. Keeps spices, pasta, coffee beans, and dry staples fresh and beautifully organized.',
                'description_ar' => 'مجموعة برطمانات زجاجية نقية مقاومة للحرارة مع أغطية من خشب الأكاسيا الطبيعي وسدادات سيليكون عازلة للهواء. مثالية لحفظ القهوة، التوابل، والبقوليات.',
                'purchase_price' => 680.00,
                'sale_price' => 1350.00,
                'material_en' => 'Borosilicate Glass & Acacia Wood',
                'material_ar' => 'زجاج بوروسيليكات وخشب أكاسيا طبيعي',
                'brand_en' => 'Maison Pure',
                'brand_ar' => 'ميزون بيور',
                'badge_en' => 'Airtight',
                'badge_ar' => 'محكم الغلق',
                'image' => 'https://images.unsplash.com/photo-1574634534894-89d7576c8259?auto=format&fit=crop&w=800&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1574634534894-89d7576c8259?auto=format&fit=crop&w=800&q=80',
                ],
                'specs' => [
                    'Set Includes' => '450ml, 750ml, 1200ml, 1800ml',
                    'Seal' => 'Food-grade Silicone Ring',
                    'BPA Free' => '100% Non-toxic',
                    'Glass Type' => 'Thermal Shock Borosilicate',
                ],
                'stock' => 30,
                'rating' => 0.0,
                'review_count' => 27,
                'is_featured' => true,
                'is_atelier' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $organising?->id,
                'slug' => 'expandable-carbon-steel-spice-rack-organizer',
                'name_en' => 'Expandable Heavy-Duty Carbon Steel Tiered Spice Rack',
                'name_ar' => 'منظم توابل مدرج قابل للتمدد من صلب الكربون الثقيل',
                'description_en' => 'Multi-tier step shelf organizer crafted from powder-coated matte black carbon steel. Expands horizontally from 30cm to 60cm to double your countertop or pantry storage space.',
                'description_ar' => 'رف تنظيم مدرج متعدد الطبقات مصنوع من صلب الكربون المطلي بمقاوم الصدأ غير اللامع. يتمدد أفقياً من ٣٠ سم حتى ٦٠ سم ليوفر أقصى استغلال للمساحة في الخزائن والمطبخ.',
                'purchase_price' => 400.00,
                'sale_price' => 699.00,
                'material_en' => 'Powder-Coated Carbon Steel',
                'material_ar' => 'صلب كربوني مطلي حرارياً',
                'brand_en' => 'Ebadah Pro',
                'brand_ar' => 'عباده برو',
                'badge_en' => 'Space Saver',
                'badge_ar' => 'توفير مساحة',
                'image' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=800&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=800&q=80',
                ],
                'specs' => [
                    'Dimensions' => '30-60 cm (W) x 24 cm (D) x 15 cm (H)',
                    'Material' => 'Reinforced Steel',
                    'Finish' => 'Matte Rust-Proof Black',
                    'Capacity' => 'Holds up to 24 Jars',
                ],
                'stock' => 22,
                'rating' => 0.0,
                'review_count' => 15,
                'is_featured' => true,
                'is_atelier' => true,
                'is_active' => true,
            ],
        ];

        foreach ($productsData as $p) {
            \App\Models\Product::updateOrCreate(['slug' => $p['slug']], $p);
        }

        // 5. Seed Active Promotions
        $promotionsData = [
            [
                'code' => 'CHEF10',
                'title_en' => 'Master Chef Welcome Privilege',
                'title_ar' => 'امتياز الشيف الترحيبي',
                'subtitle_en' => 'Enjoy 10% off your entire culinary order at checkout.',
                'subtitle_ar' => 'استمتع بخصم ١٠% على إجمالي حقيبة التسوق عند الدفع.',
                'discount_percent' => 10,
                'starts_at' => now()->subDay(),
                'ends_at' => now()->addMonths(3),
                'is_active' => true,
            ],
            [
                'code' => 'WELCOME15',
                'title_en' => 'Grand Atelier Opening Discount',
                'title_ar' => 'خصم افتتاح الأتيليه الخاص',
                'subtitle_en' => 'Exclusive 15% discount code on artisanal culinary pieces.',
                'subtitle_ar' => 'كود خصم حصري ١٥% على كافة قطع المطبخ الفاخرة.',
                'discount_percent' => 15,
                'starts_at' => now()->subDay(),
                'ends_at' => now()->addMonths(6),
                'is_active' => true,
            ],
        ];

        foreach ($promotionsData as $promo) {
            \App\Models\Promotion::updateOrCreate(['code' => $promo['code']], $promo);
        }

        // 6. Seed Shipping Rates & Delivery Settings
        \App\Models\Setting::set('default_shipping_fee', '75.00');
        \App\Models\Setting::set('free_shipping_threshold', '1000.00');
        \App\Models\Setting::set('enable_free_shipping', '1');
        \App\Services\ShippingService::seedDefaultsIfEmpty();
    }
}

