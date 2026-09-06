<?php

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
    $this->admin = User::factory()->create();
    $this->admin->assignRole($role);
});

test('english storefront routes return 200 ok', function () {
    $response = $this->get('/');
    $response->assertStatus(200);
    $response->assertSee('dir="ltr"', false);

    $response = $this->get('/products');
    $response->assertStatus(200);
    $response->assertSee('Kitchenware & Kitchen Accessories');
    $response->assertSee('/ar/products');
});

test('arabic storefront routes return 200 ok and render rtl', function () {
    $response = $this->get('/ar');
    $response->assertStatus(200);
    $response->assertSee('dir="rtl"', false);

    $response = $this->get('/ar/products');
    $response->assertStatus(200);
    $response->assertSee('dir="rtl"', false);
    $response->assertSee('أدوات المطبخ والإكسسوارات');
    $response->assertSee('/products');
});

test('product detail page works in both english and arabic routes', function () {
    $product = Product::create([
        'name_en' => 'Test Chef Knife',
        'name_ar' => 'سكين شيف تجريبي',
        'slug' => 'test-chef-knife',
        'sku' => 'TEST-001',
        'price' => 500,
        'stock' => 10,
        'is_active' => true,
    ]);

    $responseEn = $this->get("/products/{$product->slug}");
    $responseEn->assertStatus(200);
    $responseEn->assertSee('dir="ltr"', false);

    $responseAr = $this->get("/ar/products/{$product->slug}");
    $responseAr->assertStatus(200);
    $responseAr->assertSee('dir="rtl"', false);
});

test('admin panel inherits storefront session locale when user switches to arabic', function () {
    // 1. Visit Arabic storefront -> sets session(['locale' => 'ar'])
    $storefrontResponse = $this->get('/ar/products');
    $storefrontResponse->assertStatus(200);
    $storefrontResponse->assertSessionHas('locale', 'ar');

    // 2. Visit admin dashboard with that session -> renders RTL and Arabic chrome
    $adminResponse = $this->actingAs($this->admin)
        ->withSession(['locale' => 'ar'])
        ->get(route('admin.dashboard'));

    $adminResponse->assertStatus(200);
    $adminResponse->assertSee('dir="rtl"', false);
    $adminResponse->assertSee('لوحة التحكم');
    $adminResponse->assertSee('إدارة المتجر');
    $adminResponse->assertSee('المنتجات');
    $adminResponse->assertSee('الأقسام والفئات');
    $adminResponse->assertSee('الطلبات والمبيعات');
});

test('admin panel displays in english when user is on english storefront', function () {
    $storefrontResponse = $this->get('/products');
    $storefrontResponse->assertStatus(200);
    $storefrontResponse->assertSessionHas('locale', 'en');

    $adminResponse = $this->actingAs($this->admin)
        ->withSession(['locale' => 'en'])
        ->get(route('admin.dashboard'));

    $adminResponse->assertStatus(200);
    $adminResponse->assertSee('dir="ltr"', false);
    $adminResponse->assertSee('Dashboard');
    $adminResponse->assertSee('STORE CONTROL');
    $adminResponse->assertSee('Products');
    $adminResponse->assertSee('Categories');
});

test('admin products, categories, deals, promotions and orders localize to arabic', function () {
    $routes = [
        route('admin.products.index') => 'كتالوج المنتجات',
        route('admin.categories.index') => 'أقسام المتجر المختارة',
        route('admin.deals.index') => 'حملات العروض والخصومات',
        route('admin.promotions.index') => 'العروض وأكواد الخصم',
        route('admin.orders.index') => 'طلبات العملاء',
        route('admin.notifications.index') => 'تنبيهات نظام المتجر',
    ];

    foreach ($routes as $route => $expectedArabicText) {
        $response = $this->actingAs($this->admin)
            ->withSession(['locale' => 'ar'])
            ->get($route);

        $response->assertStatus(200);
        $response->assertSee('dir="rtl"', false);
        $response->assertSee($expectedArabicText);
    }
});

test('admin set-locale route switches session locale and redirects back', function () {
    $responseAr = $this->actingAs($this->admin)->get(route('admin.set-locale', 'ar'));
    $responseAr->assertStatus(302);
    $responseAr->assertSessionHas('locale', 'ar');

    $responseEn = $this->actingAs($this->admin)->get(route('admin.set-locale', 'en'));
    $responseEn->assertStatus(302);
    $responseEn->assertSessionHas('locale', 'en');
});
